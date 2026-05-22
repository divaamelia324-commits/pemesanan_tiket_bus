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
     * MENYIMPAN DATA PESANAN BANYAK KURSI SEKALIGUS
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
            $paymentReference = 'TX-' . Str::upper(Str::random(8));
            $jumlahKursi = count($validated['seat_ids']);
            $totalHarga = $schedule->price * $jumlahKursi;

            $firstBooking = DB::transaction(function () use ($schedule, $validated, $paymentReference, $totalHarga) {

                $firstBooking = null;

                // 1. Loop membuat baris Booking per kursi dan mengunci statusnya
                foreach ($validated['seat_ids'] as $seatId) {

                    $seat = Seat::where('id', $seatId)
                        ->where('schedule_id', $schedule->id)
                        ->lockForUpdate()
                        ->firstOrFail();

                    if ($seat->status !== 'available') {
                        throw new \Exception('Salah satu kursi pilihan Anda sudah terisi, silakan pilih kursi lain.');
                    }

                    // KUNCI REVISI: Ambil nama berdasarkan ID Kursi yang tepat dari form array
                    if (is_array($validated['passenger_names']) && isset($validated['passenger_names'][$seatId])) {
                        $namaPenumpangKursi = $validated['passenger_names'][$seatId];
                    } else {
                        $namaPenumpangKursi = is_array($validated['passenger_names']) ? head($validated['passenger_names']) : $validated['passenger_names'];
                    }

                    $booking = Booking::create([
                        'booking_code' => 'BK-'.now()->format('Ymd').'-'.Str::upper(Str::random(6)),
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

                    if ($firstBooking === null) {
                        $firstBooking = $booking;
                    }
                }

                // 2. Buat record Transaksi tunggal mengikat total harga keseluruhan
                Transaction::create([
                    'booking_id' => $firstBooking->id,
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

        // KUNCI PERBAIKAN: Ambil semua kawan kursi yang dibeli barengan
        $allBookings = $booking->groupBookings()->with('seat')->get();

        // Kirim variabel $allBookings ke file blade payment
        return view('bookings.payment', compact('booking', 'allBookings'));
    }


    /**
     * PROSES KONFIRMASI UPLOAD BUKTI PEMBAYARAN (OTOMATIS LUNAS)
     */
    public function confirmPayment(Request $request, Booking $booking)
    {
        // Jika datang dari sistem otomatis kanan, gambar bukti tidak wajib (nullable)
        $request->validate([
            'payment_proof' => $request->has('is_automatic') ? ['nullable'] : ['required', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
        ]);

        try {
            $booking->load('transaction');
            $refNumber = $booking->transaction->reference_number ?? null;

            if (!$refNumber) {
                throw new \Exception('Data transaksi tidak valid.');
            }

            // Default nama file jika otomatis bypass
            $fileName = $booking->transaction->proof_path ?? 'auto_verified.png';

            // Jika user upload manual dari form kiri, simpan filenya
            if ($request->hasFile('payment_proof')) {
                $file = $request->file('payment_proof');
                $fileName = 'proof_' . $refNumber . '_' . time() . '.' . $file->getClientOriginalExtension();
                $file->storeAs('public/payment_proofs', $fileName);
            }

            DB::transaction(function () use ($refNumber, $fileName) {
                // 1. Set status transaksi menjadi 'lunas'
                Transaction::where('reference_number', $refNumber)->update([
                    'status' => 'lunas',
                    'proof_path' => $fileName,
                    'paid_at' => now()
                ]);

                // 2. Set status booking menjadi 'confirmed'
                Booking::whereHas('transaction', function($query) use ($refNumber) {
                    $query->where('reference_number', $refNumber);
                })->update([
                    'status' => 'confirmed'
                ]);

                // 3. Ubah status kursi menjadi 'booked' permanen
                $bookingIds = Booking::whereHas('transaction', function($query) use ($refNumber) {
                    $query->where('reference_number', $refNumber);
                })->pluck('id');

                \App\Models\Seat::whereIn('booking_id', $bookingIds)->update([
                    'status' => 'booked'
                ]);
            });

            // Jika request datang dari AJAX fetch, return response JSON sukses
            if ($request->expectsJson() || $request->has('is_automatic')) {
                return response()->json(['success' => true, 'message' => 'Database updated successfully.']);
            }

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

        // KUNCI SOLUSI: Menggunakan fungsi relasi groupBookings yang baru dibuat di model Booking.php
        $allBookings = $booking->groupBookings()->with('seat')->get();

        return view('bookings.show', compact('booking', 'allBookings'));
    }

    /**
     * MENAMPILKAN DAN MENCETAK E-TICKET (MENDUKUNG CETAK MASSAL PER ORANG)
     */
    public function ticket(Booking $booking): View
    {
        $booking->load(['schedule.route', 'schedule.bus', 'seat', 'transaction']);

        // Menyelaraskan pelacakan tiket cetak berdasarkan group waktu buat yang sama
        $tiketPilihan = $booking->groupBookings()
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
    /**
     * MENAMPILKAN DAFTAR RIWAYAT PEMESANAN USER LOGIN
     */
    public function history()
    {
        // Ambil data booking milik user yang login, urutkan dari yang paling baru
        $bookings = Booking::where('user_id', auth()->id())
            ->with(['schedule.route', 'schedule.bus', 'transaction'])
            ->latest()
            ->get()
            // Diubah: Kita filter unik berdasarkan 'menit dibuatnya' agar pesanan massal menyatu
            ->unique(function ($booking) {
                return $booking->created_at->format('Y-m-d H:i');
            });

        return view('bookings.index', compact('bookings'));
    }}
