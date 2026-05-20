@extends('layouts.app')

@section('title', 'Detail Booking')

@section('content')
    @php
        $transaction = $booking->transaction;
        $txStatus = optional($transaction)->status;
        $canPay = $booking->status !== 'cancelled' && $txStatus === 'pending';
        $bookingStatusIcon = match ($booking->status) {
            'confirmed' => 'bi-check-circle',
            'cancelled' => 'bi-x-circle',
            default => 'bi-hourglass-split',
        };
        $txLabel = match ($txStatus) {
            'lunas' => 'LUNAS',
            'dibatalkan' => 'DIBATALKAN',
            'pending' => 'PENDING',
            default => '-',
        };

        // Kumpulkan semua nomor kursi untuk display ringkasan atas
        $daftarNomorKursi = $allBookings->pluck('seat.seat_number')->join(', ');
    @endphp

    <div class="surface p-4 p-lg-5 mb-4">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
            <div>
                <div class="text-uppercase small text-muted fw-semibold">Booking Group</div>
                <h1 class="h4 fw-bold mb-1">{{ $booking->booking_code }}</h1>
                <div class="text-muted small">{{ $booking->schedule->route->origin }} → {{ $booking->schedule->route->destination }}</div>
            </div>

            <div class="text-lg-end">
                <div class="status-pill {{ $booking->status }}">
                    <i class="bi {{ $bookingStatusIcon }}"></i>
                    {{ strtoupper($booking->status) }}
                </div>
                <div class="d-flex flex-wrap gap-2 mt-2 justify-content-lg-end">
                    @if ($canPay)
                        <a href="{{ route('bookings.payment', $booking) }}" class="btn btn-ghost"><i class="bi bi-credit-card me-1"></i> Pembayaran</a>
                    @endif
                    <a href="{{ route('bookings.ticket', $booking) }}" class="btn btn-brand"><i class="bi bi-ticket-perforated me-1"></i> E-ticket</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        {{-- KIRI: RINCIAN PERJALANAN ARMADA & DAFTAR KURSI MULTI-PASSENGER --}}
        <div class="col-lg-7">
            <div class="surface p-4 mb-3">
                <div class="text-uppercase small text-muted fw-semibold">Perjalanan</div>
                <div class="fw-bold mb-3">{{ $booking->schedule->bus->name }}</div>

                <div class="row g-3 mb-4">
                    <div class="col-6">
                        <div class="text-muted small">Rute</div>
                        <div class="fw-semibold">{{ $booking->schedule->route->origin }} → {{ $booking->schedule->route->destination }}</div>
                    </div>
                    <div class="col-6">
                        <div class="text-muted small">Total Kursi</div>
                        <div class="fw-semibold text-primary">{{ $daftarNomorKursi }} ({{ $allBookings->count() }} Kursi)</div>
                    </div>
                    <div class="col-6">
                        <div class="text-muted small">Tanggal Keberangkatan</div>
                        <div class="fw-semibold">{{ $booking->schedule->departure_date->format('d M Y') }}</div>
                    </div>
                    <div class="col-6">
                        <div class="text-muted small">Waktu (WIB)</div>
                        <div class="fw-semibold">{{ $booking->schedule->departure_time }} - {{ $booking->schedule->arrival_time }}</div>
                    </div>
                </div>
            </div>

            {{-- TABEL DAFTAR PENUMBANG DAN KURSINYA MASING-MASING --}}
            <div class="surface p-4">
                <div class="text-uppercase small text-muted fw-semibold mb-3">Daftar Penumpang & Kursi</div>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle bg-white mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center" style="width: 100px;">No. Kursi</th>
                                <th>Nama Penumpang</th>
                                <th>Kode Tiket Individu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($allBookings as $item)
                                <tr>
                                    <td class="text-center fw-bold text-danger bg-light fs-5">{{ $item->seat->seat_number }}</td>
                                    <td class="fw-semibold text-dark">{{ $item->passenger_name }}</td>
                                    <td class="text-muted small">{{ $item->booking_code }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- KANAN: KONTAK UTAMA & INFORMASI TRANSAKSI GABUNGAN --}}
        <div class="col-lg-5">
            <div class="surface p-4 mb-3">
                <div class="text-uppercase small text-muted fw-semibold">Kontak Utama Pemesan</div>
                <div class="fw-bold mb-3">{{ $booking->user->name ?? 'Pemesan Utama' }}</div>

                <div class="row g-2">
                    <div class="col-12">
                        <div class="text-muted small">No. Handphone</div>
                        <div class="fw-semibold">{{ $booking->passenger_phone }}</div>
                    </div>
                    <div class="col-12">
                        <div class="text-muted small">Email Konfirmasi</div>
                        <div class="fw-semibold">{{ $booking->passenger_email }}</div>
                    </div>
                    @if($booking->notes)
                        <div class="col-12 mt-2">
                            <div class="text-muted small">Catatan Tambahan</div>
                            <div class="p-2 border rounded bg-light small text-secondary">{{ $booking->notes }}</div>
                        </div>
                    @endif
                </div>
            </div>

            <div class="surface p-4">
                <div class="text-uppercase small text-muted fw-semibold">Total Pembayaran</div>
                <div class="d-flex justify-content-between align-items-center mt-2">
                    <div class="text-muted small">Status Verifikasi</div>
                    <span class="pill {{ $txStatus === 'lunas' ? 'pill-success' : ($txStatus === 'pending' ? 'pill-soft' : 'pill-muted') }}">{{ $txLabel }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center mt-2">
                    <div class="text-muted small">Nominal Keseluruhan</div>
                    <div class="fw-bold text-danger fs-5">Rp {{ number_format($transaction->amount ?? 0, 0, ',', '.') }}</div>
                </div>
                <div class="d-flex justify-content-between align-items-center mt-2">
                    <div class="text-muted small">Metode Bayar</div>
                    <div class="fw-semibold">{{ ($transaction->payment_method ?? '') === 'qris' ? 'QRIS' : 'Transfer Bank' }}</div>
                </div>

                <hr class="my-3">

                @if ($booking->status === 'cancelled')
                    <div class="text-muted small">Booking dibatalkan. Silakan cari jadwal lain.</div>
                    <div class="d-grid mt-3">
                        <a href="{{ route('search') }}" class="btn btn-ghost"><i class="bi bi-search me-1"></i> Cari jadwal</a>
                    </div>
                @elseif ($txStatus === 'lunas')
                    <div class="text-muted small">Pembayaran otomatis diverifikasi sistem. E-ticket siap digunakan.</div>
                    <div class="d-grid mt-3">
                        <a href="{{ route('bookings.ticket', $booking) }}" class="btn btn-brand"><i class="bi bi-ticket-perforated me-1"></i> Cetak Semua E-ticket</a>
                    </div>
                @elseif ($canPay)
                    <div class="text-muted small">Kirim bukti pembayaran agar transaksi otomatis diverifikasi oleh sistem.</div>
                    <div class="d-grid mt-3">
                        <a href="{{ route('bookings.payment', $booking) }}" class="btn btn-accent"><i class="bi bi-credit-card me-1"></i> Lanjut pembayaran</a>
                    </div>
                @else
                    <div class="text-muted small">Tiket dapat dibuka kapan saja dari halaman e-ticket.</div>
                    <div class="d-grid mt-3">
                        <a href="{{ route('bookings.ticket', $booking) }}" class="btn btn-ghost"><i class="bi bi-ticket-perforated me-1"></i> Buka e-ticket</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
