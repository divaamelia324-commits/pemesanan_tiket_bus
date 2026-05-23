<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Schedule;
use App\Models\Seat;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BookingController extends Controller
{
    /**
     * MENAMPILKAN HALAMAN PEMILIHAN KURSI & FORM DATA PENUMPANG
     */
    public function create(Schedule $schedule): View
    {
        $schedule->load(['route', 'bus', 'seats.booking']);
        return view('bookings.create', compact('schedule'));
    }

    /**
     * MENYIMPAN DATA PESANAN BANYAK KURSI SEKALIGUS (FIXED UNIQUE & COMPATIBLE WITH OLD DB)
     */
    public function store(Request $request, Schedule $schedule): RedirectResponse
    {
        $validated = $request->validate([
            'seat_ids' => ['required', 'array', 'min:1'],
            'seat_ids.*' => ['exists:seats,id'],
            'passenger_names' => ['required', 'array'],
            'passenger_phone' => ['required', 'string', 'max:20'],
            'passenger_email' => ['required', 'email', 'max:255'],
            'notes' => ['nullable', 'string', 'max:500'],
            'payment_method' => ['required', 'in:bank_transfer,qris'],
        ]);

        try {
            // Membuat token acak unik untuk menyatukan rombongan pesanan ini
            $groupToken = Str::upper(Str::random(6));
            $paymentReference = 'TX-' . now()->format('Ymd') . '-' . $groupToken;
            $jumlahKursi = count($validated['seat_ids']);
            $totalHarga = $schedule->price * $jumlahKursi;

            $firstBooking = DB::transaction(function () use ($schedule, $validated, $paymentReference, $totalHarga, $groupToken) {

                $seatIds = $validated['seat_ids'];
                $firstBooking = null;

                // Loop membuat baris Booking per kursi
                foreach ($seatIds as $index => $seatId) {

                    $seat = Seat::where('id', $seatId)
                        ->where('schedule_id', $schedule->id)
                        ->lockForUpdate()
                        ->firstOrFail();

                    if ($seat->status !== 'available') {
                        throw new \Exception('Salah satu kursi pilihan Anda sudah terisi, silakan pilih kursi lain.');
                    }

                    // Menentukan nama penumpang yang sesuai dengan ID kursi
                    $namaPenumpangKursi = isset($validated['passenger_names'][$seatId]) 
                        ? $validated['passenger_names'][$seatId] 
                        : (is_array($validated['passenger_names']) ? head($validated['passenger_names']) : $validated['passenger_names']);

                    // KUNCI SOLUSI UNIQUE CONSTRAINT: Kode booking dipastikan berbeda sedikit di bagian belakang
                    // tapi memiliki token group yang sama di tengahnya agar mudah dicari berkelompok.
                    $uniqueBookingCode = 'BK-' . now()->format('Ymd') . '-' . $groupToken . ($index + 1);

                    $booking = Booking::create([
                        'booking_code' => $uniqueBookingCode,
                        'user_id' => Auth::id(),
                        'schedule_id' => $schedule->id,
                        'seat_id' => $seat->id,
                        'passenger_name' => $namaPenumpangKursi,
                        'passenger_phone' => $validated['passenger_phone'],
                        'passenger_email' => $validated['passenger_email'],
                        'notes' => $validated['notes'] ?? null,
                        'status' => 'pending',
                    ]);

                    $seat->update([
                        'status' => 'reserved',
                        'booking_id' => $booking->id,
                    ]);

                    // Mengamankan booking pertama sebagai perwakilan relasi di tabel transactions
                    if ($firstBooking === null) {
                        $firstBooking = $booking;
                    }
                }

                // Buat 1 data Transaksi tunggal yang mengikat total seluruh harga kursi rombongan
                Transaction::create([
                    'booking_id' => $firstBooking->id, // Mengikat ke booking perwakilan pertama
                    'payment_method' => $validated['payment_method'],
                    'amount' => $totalHarga,
                    'status' => 'pending',
                    'reference_number' => $paymentReference,
                ]);

                return $firstBooking;
            });

            return redirect()->route('bookings.payment', $firstBooking)
                ->with('success', 'Booking berhasil, silakan lakukan pembayaran sekaligus untuk ' . $jumlahKursi . ' kursi.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * MENAMPILKAN HALAMAN INTRUKSI PEMBAYARAN & UNGGAH BUKTI
     */
    public function payment(Booking $booking): View
    {
        $booking->load(['schedule.route', 'schedule.bus', 'seat', 'transaction']);

        abort_unless(
            Auth::check() && Auth::id() === $booking->user_id || Auth::guard('admin')->check(),
            403
        );

        // KUNCI PENCARIAN GRUP: Mengambil token grup dari bagian tengah kode booking yang aktif
        // Contoh: BK-20260523-DUUDP51 -> Tokennya adalah 'DUUDP5'
        $groupToken = explode('-', $booking->booking_code)[2] ?? '';
        $groupToken = substr($groupToken, 0, 6);

        $allBookings = Booking::where('booking_code', 'LIKE', "%-{$groupToken}%")
            ->with('seat')
            ->get();

        return view('bookings.payment', compact('booking', 'allBookings'));
    }


    /**
     * PROSES KONFIRMASI UPLOAD BUKTI PEMBAYARAN (OTOMATIS ALL CONFIRMED KURSIS)
     */
    public function confirmPayment(Request $request, Booking $booking)
    {
        try {
            $booking->load('transaction');
            $refNumber = $booking->transaction->reference_number ?? null;

            if (!$refNumber) {
                throw new \Exception('Data transaksi tidak valid.');
            }

            // Dapatkan kode token grup rombongan kursi dari string booking_code
            $groupToken = explode('-', $booking->booking_code)[2] ?? '';
            $groupToken = substr($groupToken, 0, 6);

            DB::transaction(function () use ($refNumber, $groupToken) {
                // 1. Set status transaksi menjadi lunas
                Transaction::where('reference_number', $refNumber)->update([
                    'status' => 'lunas',
                    'paid_at' => now()
                ]);

                // 2. Set status seluruh tiket rombongan kursi menjadi confirmed
                Booking::where('booking_code', 'LIKE', "%-{$groupToken}%")->update([
                    'status' => 'confirmed'
                ]);

                // 3. Set status seluruh nomor kursi di dalam bus menjadi booked
                $bookingIds = Booking::where('booking_code', 'LIKE', "%-{$groupToken}%")->pluck('id');
                \App\Models\Seat::whereIn('booking_id', $bookingIds)->update([
                    'status' => 'booked'
                ]);
            });

            return redirect()->route('bookings.show', $booking)
                ->with('success', 'Pembayaran Anda berhasil diverifikasi otomatis oleh sistem! Tiket Anda siap digunakan.');

        } catch (\Exception $e) {
            if ($request->expectsJson() || $request->has('is_automatic')) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
            }
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * MENAMPILKAN RINGKASAN DETAIL / RIWAYAT TIKET GABUNGAN
     */
    public function show(Booking $booking): View
    {
        $booking->load(['schedule.route', 'schedule.bus', 'seat', 'transaction', 'user']);

        abort_unless(
            Auth::check() && Auth::id() === $booking->user_id || Auth::guard('admin')->check(),
            403
        );

        $groupToken = explode('-', $booking->booking_code)[2] ?? '';
        $groupToken = substr($groupToken, 0, 6);

        $allBookings = Booking::where('booking_code', 'LIKE', "%-{$groupToken}%")
            ->with('seat')
            ->get();

        return view('bookings.show', compact('booking', 'allBookings'));
    }

    /**
     * MENAMPILKAN DAN MENCETAK E-TICKET (MENDUKUNG MULTI-PRINT BERDASARKAN FILE TICKET.BLADE.PHP ANDA)
     */
    public function ticket(Booking $booking): View
    {
        $booking->load(['schedule.route', 'schedule.bus', 'seat', 'transaction']);

        $groupToken = explode('-', $booking->booking_code)[2] ?? '';
        $groupToken = substr($groupToken, 0, 6);

        $tiketPilihan = Booking::where('booking_code', 'LIKE', "%-{$groupToken}%")
            ->with(['schedule.route', 'schedule.bus', 'seat', 'transaction'])
            ->get();

        return view('bookings.ticket', [
            'booking' => $booking,
            'tiketPilihan' => $tiketPilihan
        ]);
    }

    /**
     * MENAMPILKAN DAFTAR RIWAYAT PEMESANAN USER LOGIN
     */
    public function history()
    {
        $bookings = Booking::where('user_id', auth()->id())
            ->with(['schedule.route', 'schedule.bus', 'transaction'])
            ->latest()
            ->get();

        // KUNCI HALAMAN INDEX: Mengelompokkan list riwayat berdasarkan token grup di dalam kode booking.
        // Pilih perwakilan yang punya transaksi agar status lunas tidak hilang di UI.
        $bookings = $bookings
            ->groupBy(function ($item) {
                $groupToken = explode('-', $item->booking_code)[2] ?? '';
                return substr($groupToken, 0, 6);
            })
            ->map(function ($group) {
                return $group->firstWhere('transaction') ?? $group->first();
            })
            ->values();

        return view('bookings.index', compact('bookings'));
    }
}
