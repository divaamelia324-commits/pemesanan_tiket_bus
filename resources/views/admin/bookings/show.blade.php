@extends('layouts.admin')

@section('title', 'Detail Booking #' . $booking->booking_code)

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.bookings.index') }}" class="btn btn-sm btn-light border text-muted mb-3 no-print">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
    </a>
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1 class="page-title mb-0">Detail Reservasi</h1>
            <p class="text-muted">ID Booking: <span class="fw-bold text-primary">#{{ $booking->booking_code }}</span></p>
        </div>
        <div>
            {{-- Menggunakan logika warna yang stabil dengan label LUNAS --}}
            @php
                $statusColor = [
                    'pending'   => 'bg-warning text-dark',
                    'confirmed' => 'bg-success text-white',
                    'cancelled' => 'bg-danger text-white'
                ][$booking->status] ?? 'bg-secondary text-white';

                $bookingStatusLabel = [
                    'pending'   => 'MENUNGGU',
                    'confirmed' => 'LUNAS',
                    'cancelled' => 'DIBATALKAN',
                ][$booking->status] ?? strtoupper($booking->status);
            @endphp
            <span class="badge {{ $statusColor }} px-4 py-2 fs-6 shadow-sm">
                {{ $bookingStatusLabel }}
            </span>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-transparent border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0"><i class="bi bi-person-lines-fill me-2 text-primary"></i>Informasi Penumpang</h5>
            </div>
            <div class="card-body p-4">
                <div class="row g-4">
                    <div class="col-sm-6">
                        <label class="small text-muted d-block">Nama Lengkap</label>
                        <p class="fw-bold fs-5 mb-0">{{ $booking->passenger_name }}</p>
                    </div>
                    <div class="col-sm-6">
                        <label class="small text-muted d-block">Nomor Telepon</label>
                        <p class="fw-bold fs-5 mb-0">{{ $booking->passenger_phone }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0"><i class="bi bi-bus-front me-2 text-primary"></i>Detail Perjalanan</h5>
            </div>
            <div class="card-body p-4">
                {{-- Visual Rute --}}
                <div class="d-flex align-items-center mb-4 p-3 bg-light rounded-4">
                    <div class="text-center px-3">
                        <div class="h4 fw-bold mb-0">{{ $booking->schedule->route->origin }}</div>
                        <div class="small text-muted text-uppercase small">Asal</div>
                    </div>
                    <div class="flex-grow-1 text-center position-relative">
                        <hr class="border-secondary opacity-25">
                        <i class="bi bi-arrow-right-short position-absolute top-50 start-50 translate-middle bg-light px-2"></i>
                    </div>
                    <div class="text-center px-3">
                        <div class="h4 fw-bold mb-0">{{ $booking->schedule->route->destination }}</div>
                        <div class="small text-muted text-uppercase small">Tujuan</div>
                    </div>
                </div>

                <div class="row g-4">
                    <div class="col-6 col-md-4">
                        <label class="small text-muted d-block">Tanggal</label>
                        <span class="fw-bold">{{ $booking->schedule->departure_date->format('d M Y') }}</span>
                    </div>
                    <div class="col-6 col-md-4">
                        <label class="small text-muted d-block">Nomor Kursi</label>
                        @php
                            $seatNumbers = $booking->details->pluck('seat.seat_number')->join(', ');
                        @endphp
                        <span class="badge bg-primary text-white fs-6">{{ $seatNumbers ?: '-' }}</span>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="small text-muted d-block">Bus</label>
                        <span class="fw-bold text-dark">{{ $booking->schedule->bus->name }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm bg-white mb-4">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-4">Ringkasan Pembayaran</h5>
                
                {{-- Nominal Harga / Total Bayar --}}
                <div class="p-3 mb-3 rounded-4 bg-primary bg-opacity-10 text-primary">
                    <div class="small fw-bold text-muted">Total Bayar / Harga Tiket</div>
                    <div class="h3 fw-bold mb-0 text-primary">
                        Rp {{ number_format($booking->total_price ?? $booking->schedule->price ?? 0, 0, ',', '.') }}
                    </div>
                </div>

                <div class="p-3 mb-4 rounded-4 bg-light border-start border-4 border-primary">
                    <div class="small text-muted fw-bold">Status Transaksi</div>
                    <div class="h4 fw-bold mb-0 text-dark">
                        @php
                            $txStatusValue = optional($booking->transaction)->status;
                            $txStatusLabel = [
                                'pending' => 'MENUNGGU',
                                'lunas' => 'LUNAS',
                                'dibatalkan' => 'DIBATALKAN',
                            ][$txStatusValue] ?? strtoupper($txStatusValue ?? '-');
                        @endphp
                        {{ $txStatusLabel }}
                    </div>
                </div>

                <ul class="list-group list-group-flush mb-4">
                    <li class="list-group-item d-flex justify-content-between px-0 bg-transparent border-light">
                        <span class="text-muted small">Metode Bayar</span>
                        @php
                            $paymentMethodValue = optional($booking->transaction)->payment_method;
                            $paymentMethodLabel = [
                                'bank_transfer' => 'TRANSFER BANK',
                                'qris' => 'QRIS',
                            ][$paymentMethodValue] ?? strtoupper(str_replace('_', ' ', $paymentMethodValue ?? '-'));
                        @endphp
                        <span class="fw-bold small">{{ $paymentMethodLabel }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between px-0 bg-transparent border-light">
                        <span class="text-muted small">Waktu Booking</span>
                        <span class="fw-bold small">{{ $booking->created_at->format('d/m/Y H:i') }}</span>
                    </li>
                </ul>

                <div class="d-grid gap-2 no-print">
                    <button class="btn btn-light border w-100 py-2" onclick="window.print()">
                        <i class="bi bi-printer me-2"></i>Cetak Tiket
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection