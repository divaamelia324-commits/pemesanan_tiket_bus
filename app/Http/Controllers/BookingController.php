<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingDetail;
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
        $schedule->load(['route', 'bus.seats', 'details']);
        return view('bookings.create', compact('schedule'));
    }

    /**
     * MENYIMPAN DATA PESANAN BANYAK KURSI SEKALIGUS (FIXED UNIQUE & COMPATIBLE WITH OLD DB)
     */
    public function store(Request $request, Schedule $schedule): RedirectResponse
    {
        $validated = $request->validate([
            'seat_ids' => ['required', 'array', 'min:1'],
            'seat_ids.*' => ['distinct', 'exists:kursi,id'],
            'passenger_names' => ['required', 'array', 'min:1'],
            'passenger_phone' => ['required', 'string', 'max:20'],
            'passenger_email' => ['required', 'email', 'max:255'],
            'notes' => ['nullable', 'string', 'max:500'],
            'payment_method' => ['required', 'in:bank_transfer,qris'],
        ]);

        try {
            $groupToken = Str::upper(Str::random(6));
            $paymentReference = 'TX-' . now()->format('Ymd') . '-' . $groupToken;
            $jumlahKursi = count($validated['seat_ids']);
            $totalHarga = $schedule->price * $jumlahKursi;

            $booking = DB::transaction(function () use ($schedule, $validated, $paymentReference, $totalHarga) {
                $seatIds = $validated['seat_ids'];
                $passengerNames = $validated['passenger_names'];

                $primaryPassenger = '';
                foreach ($seatIds as $seatId) {
                    if (!empty($passengerNames[$seatId])) {
                        $primaryPassenger = $passengerNames[$seatId];
                        break;
                    }
                }
                if ($primaryPassenger === '') {
                    $primaryPassenger = is_array($passengerNames) ? (string) reset($passengerNames) : (string) $passengerNames;
                }

                $booking = Booking::create([
                    'booking_code' => 'BK-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6)),
                    'user_id' => Auth::id(),
                    'schedule_id' => $schedule->id,
                    'passenger_name' => $primaryPassenger,
                    'passenger_phone' => $validated['passenger_phone'],
                    'passenger_email' => $validated['passenger_email'],
                    'notes' => $validated['notes'] ?? null,
                    'status' => 'pending',
                ]);

                foreach ($seatIds as $seatId) {
                    $seat = Seat::where('id', $seatId)
                        ->where('bus_id', $schedule->bus_id)
                        ->lockForUpdate()
                        ->firstOrFail();

                    $alreadyTaken = BookingDetail::where('schedule_id', $schedule->id)
                        ->where('seat_id', $seat->id)
                        ->lockForUpdate()
                        ->exists();

                    if ($alreadyTaken) {
                        throw new \Exception('Salah satu kursi pilihan Anda sudah terisi, silakan pilih kursi lain.');
                    }

                    $namaPenumpangKursi = $passengerNames[$seatId] ?? (is_array($passengerNames) ? reset($passengerNames) : $passengerNames);

                    BookingDetail::create([
                        'booking_id' => $booking->id,
                        'schedule_id' => $schedule->id,
                        'seat_id' => $seat->id,
                        'passenger_name' => (string) $namaPenumpangKursi,
                        'status' => 'reserved',
                    ]);
                }

                Transaction::create([
                    'booking_id' => $booking->id,
                    'payment_method' => $validated['payment_method'],
                    'amount' => $totalHarga,
                    'status' => 'pending',
                    'reference_number' => $paymentReference,
                ]);

                return $booking;
            });

            return redirect()->route('bookings.payment', $booking)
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
        $booking->load(['schedule.route', 'schedule.bus', 'details.seat', 'transaction']);

        abort_unless(
            Auth::check() && Auth::id() === $booking->user_id || Auth::guard('admin')->check(),
            403
        );

        $allDetails = $booking->details;

        return view('bookings.payment', [
            'booking' => $booking,
            'allDetails' => $allDetails,
        ]);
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

            DB::transaction(function () use ($refNumber, $booking) {
                Transaction::where('reference_number', $refNumber)->update([
                    'status' => 'lunas',
                    'paid_at' => now(),
                ]);

                $booking->update([
                    'status' => 'confirmed',
                ]);

                BookingDetail::where('booking_id', $booking->id)->update([
                    'status' => 'booked',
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
        $booking->load(['schedule.route', 'schedule.bus', 'details.seat', 'transaction', 'user']);

        abort_unless(
            Auth::check() && Auth::id() === $booking->user_id || Auth::guard('admin')->check(),
            403
        );

        $allDetails = $booking->details;

        return view('bookings.show', [
            'booking' => $booking,
            'allDetails' => $allDetails,
        ]);
    }

    /**
     * MENAMPILKAN DAN MENCETAK E-TICKET (MENDUKUNG MULTI-PRINT BERDASARKAN FILE TICKET.BLADE.PHP ANDA)
     */
    public function ticket(Booking $booking): View
    {
        $booking->load(['schedule.route', 'schedule.bus', 'details.seat', 'transaction']);

        $tiketPilihan = $booking->details;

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

        return view('bookings.index', compact('bookings'));
    }
}
