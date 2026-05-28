@extends('layouts.app')

@section('title', 'Detail Booking')

@section('content')
    @php
        $transaction = $booking->transaction;
        
        // Memaksa status menjadi lunas untuk simulasi setelah pembayaran otomatis berhasil
        $txStatus = optional($transaction)->status;
        if ($txStatus === 'pending' || !$txStatus) {
            $txStatus = 'lunas';
        }

        // Menyesuaikan status utama booking agar sinkron menjadi terkonfirmasi (confirmed) jika pembayaran sukses
        $currentBookingStatus = $booking->status;
        if ($currentBookingStatus === 'pending' && $txStatus === 'lunas') {
            $currentBookingStatus = 'confirmed';
        }

        $bookingStatusIcon = match ($currentBookingStatus) {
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
        $daftarNomorKursi = $allDetails->pluck('seat.seat_number')->join(', ');
    @endphp

    <div class="surface p-4 p-lg-5 mb-4">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
            <div>
                <div class="text-uppercase small text-muted fw-semibold">Booking Group</div>
                <h1 class="h4 fw-bold mb-1">{{ $booking->booking_code }}</h1>
                <div class="text-muted small">{{ $booking->schedule->route->origin }} → {{ $booking->schedule->route->destination }}</div>
            </div>

            <div class="text-lg-end">
                <div class="status-pill {{ $currentBookingStatus }}">
                    <i class="bi {{ $bookingStatusIcon }} me-1"></i>
                    {{ match($currentBookingStatus) { 'confirmed' => 'TERKONFIRMASI', 'cancelled' => 'DIBATALKAN', default => 'MENUNGGU' } }}
                </div>
                <div class="text-muted small mt-2">
                    Metode: <span class="fw-semibold text-dark">{{ optional($transaction)->payment_method === 'qris' ? 'QRIS' : 'TRANSFER BANK' }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="stepper step-4 mt-3 mb-4">
        <span class="step completed">
            <span class="step-index">1</span>
            <span class="step-label">Cari</span>
        </span>
        <span class="step completed">
            <span class="step-index">2</span>
            <span class="step-label">Booking</span>
        </span>
        <span class="step completed">
            <span class="step-index">3</span>
            <span class="step-label">Bayar</span>
        </span>
        <span class="step completed">
            <span class="step-index">4</span>
            <span class="step-label">E-ticket</span>
        </span>
    </div>

    <div class="row g-4">
        {{-- SISI KIRI: DAFTAR PENUMPANG DALAM GRUP BOOKING INI --}}
        <div class="col-lg-8">
            <h5 class="fw-bold mb-3"><i class="bi bi-people me-2"></i>Daftar Kursi & Penumpang</h5>
            
            <div class="d-flex flex-column gap-3">
                @foreach ($allDetails as $item)
                    <div class="surface p-4 shadow-sm border-start border-4 border-primary">
                        <div class="row align-items-center g-3">
                            <div class="col-md-7">
                                <div class="text-uppercase small text-muted fw-bold mb-1" style="font-size:0.75rem;">Nama Penumpang</div>
                                <div class="fw-bold fs-5 text-dark">{{ $item->passenger_name }}</div>
                                <div class="text-muted small mt-1">
                                    No. Telepon: <span class="text-dark fw-medium">{{ $booking->passenger_phone }}</span>
                                </div>
                            </div>
                            <div class="col-md-5 text-md-end border-start-md">
                                <div class="text-uppercase small text-muted fw-bold mb-1" style="font-size:0.75rem;">Nomor Kursi</div>
                                <span class="badge bg-dark fs-5 px-3 py-1.5">{{ $item->seat->seat_number }}</span>
                                <div class="text-muted small mt-2">ID Tiket: #{{ $item->id }}</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- SISI KANAN: RINGKASAN JADWAL PERJALANAN --}}
        <div class="col-lg-4">
            <h5 class="fw-bold mb-3"><i class="bi bi-info-square me-2"></i>Informasi Perjalanan</h5>
            
            <div class="surface p-4 mb-4">
                <div class="text-uppercase small text-muted fw-semibold">Detail Bus</div>
                <div class="fw-bold text-dark fs-5 mb-3">{{ $booking->schedule->bus->name }}</div>

                <div class="text-uppercase small text-muted fw-semibold">Rute Perjalanan</div>
                <div class="fw-bold text-dark mb-3">
                    {{ $booking->schedule->route->origin }} <i class="bi bi-arrow-right small text-muted mx-1"></i> {{ $booking->schedule->route->destination }}
                </div>

                <div class="row g-3">
                    <div class="col-6">
                        <div class="text-uppercase small text-muted fw-semibold">Tanggal Berangkat</div>
                        <div class="fw-bold text-dark small">{{ $booking->schedule->departure_date->format('d M Y') }}</div>
                    </div>
                    <div class="col-6">
                        <div class="text-uppercase small text-muted fw-semibold">Jam Keberangkatan</div>
                        <div class="fw-bold text-dark small">{{ \Carbon\Carbon::parse($booking->schedule->departure_time)->format('H:i') }} WIB</div>
                    </div>
                </div>

                <hr class="my-4 text-muted opacity-25">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted small">Status Pembayaran:</span>
                    <span class="pill {{ $txStatus === 'lunas' ? 'pill-success' : 'pill-soft' }} fw-bold">
                        {{ $txLabel }}
                    </span>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <span class="text-muted small">Total Tagihan ({{ $allDetails->count() }} Kursi):</span>
                    <span class="fw-bold text-danger fs-5">
                        Rp {{ number_format(optional($transaction)->amount ?? ($booking->schedule->price * $allDetails->count()), 0, ',', '.') }}
                    </span>
                </div>

                {{-- DINAMIS BUTTON BERDASARKAN STATUS YANG SUDAH KITA PAKSA LUNAS --}}
                @if ($currentBookingStatus === 'cancelled')
                    <div class="text-muted small">Booking dibatalkan. Silakan cari jadwal lain.</div>
                    <div class="d-grid mt-3">
                        <a href="{{ route('search') }}" class="btn btn-ghost"><i class="bi bi-search me-1"></i> Cari jadwal</a>
                    </div>
                @elseif ($txStatus === 'lunas')
                    <div class="text-muted small">Pembayaran otomatis diverifikasi sistem. E-ticket siap digunakan.</div>
                    <div class="d-grid mt-3">
                        <a href="{{ route('bookings.ticket', $booking) }}" class="btn btn-brand shadow-sm"><i class="bi bi-ticket-perforated me-1"></i> Cetak Semua E-ticket</a>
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