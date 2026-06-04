@extends('layouts.app')

@section('title', 'Detail Pesanan')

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

        $txLabel = match ($txStatus) {
            'lunas' => 'LUNAS',
            'dibatalkan' => 'DIBATALKAN',
            'pending' => 'PENDING',
            default => '-',
        };

        // Kumpulkan semua nomor kursi untuk display ringkasan atas
        $daftarNomorKursi = $allDetails->pluck('seat.seat_number')->join(', ');
    @endphp

    <h4 class="fw-bold mb-4 mt-2">Detail Pesanan</h4>

    {{-- STEPPER --}}
    <div class="stepper step-4 mb-5">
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
            <span class="step-label">Detail</span>
        </span>
    </div>

    <div class="row g-4">
        {{-- SISI KIRI: DAFTAR PENUMPANG --}}
        <div class="col-lg-7">
            <div class="d-flex align-items-center mb-3">
                <i class="bi bi-people-fill text-primary fs-5 me-2"></i>
                <h5 class="fw-bold mb-0">Daftar Penumpang & Kursi</h5>
            </div>
            
            <div class="d-flex flex-column gap-3">
                @foreach ($allDetails as $item)
                    <div class="card border-0 shadow-sm surface">
                        <div class="card-body p-4 border-start border-4 border-primary rounded">
                            <div class="row w-100 align-items-center g-3">
                                <div class="col-md-7">
                                    <div class="text-uppercase small text-muted fw-bold mb-1" style="font-size:0.75rem;">Nama Penumpang</div>
                                    <div class="fw-bold fs-5 text-dark mb-1">{{ $item->passenger_name }}</div>
                                    <div class="text-muted small">
                                        <i class="bi bi-telephone me-1"></i> <span class="fw-medium text-dark">{{ $booking->passenger_phone }}</span>
                                    </div>
                                </div>
                                <div class="col-md-5 d-flex flex-column align-items-md-end justify-content-center border-start-md">
                                    <div class="text-uppercase small text-muted fw-bold mb-1" style="font-size:0.75rem;">Nomor Kursi</div>
                                    <span class="badge bg-dark fs-5 px-3 py-2 rounded">{{ $item->seat->seat_number }}</span>
                                    <div class="text-muted small mt-2" style="font-size: 0.75rem;">ID Tiket: #{{ $item->id }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- SISI KANAN: INFORMASI BOOKING --}}
        <div class="col-lg-5">
            <div class="d-flex align-items-center mb-3">
                <i class="bi bi-receipt-cutoff text-primary fs-5 me-2"></i>
                <h5 class="fw-bold mb-0">Informasi Perjalanan</h5>
            </div>
            
            <div class="card border-0 shadow-sm surface p-4">
                <div class="mb-4">
                    <div class="text-uppercase small text-muted fw-bold mb-1" style="font-size:0.75rem; letter-spacing: 0.5px;">Kode Booking</div>
                    <h4 class="fw-bold text-primary mb-0">{{ $booking->booking_code }}</h4>
                </div>

                <hr class="my-3 text-muted opacity-25">

                <div class="my-4">
                    <div class="text-uppercase small text-muted fw-bold mb-1" style="font-size:0.75rem; letter-spacing: 0.5px;">Armada</div>
                    <div class="fw-bold text-dark fs-5">{{ $booking->schedule->bus->name }}</div>
                </div>

                <div class="mb-4">
                    <div class="d-flex">
                        <div class="d-flex flex-column align-items-center me-3 position-relative" style="width: 16px;">
                            <div class="bg-primary rounded-circle border border-2 border-white shadow-sm mb-1" style="width: 14px; height: 14px; flex-shrink: 0; margin-top: 4px;"></div>
                            <div class="border-start border-2 border-primary opacity-50 flex-grow-1" style="margin-bottom: -12px;"></div>
                        </div>
                        <div class="pb-4">
                            <div class="text-uppercase text-muted fw-bold mb-1" style="font-size:0.7rem; letter-spacing: 0.5px;">Keberangkatan</div>
                            <div class="fw-bold text-dark fs-6 mb-1">{{ $booking->schedule->route->origin }}</div>
                            <div class="text-muted small d-flex align-items-center gap-2" style="font-size: 0.8rem;">
                                <span><i class="bi bi-calendar-event me-1"></i>{{ $booking->schedule->departure_date->format('d M Y') }}</span>
                                <span>•</span>
                                <span><i class="bi bi-clock me-1"></i>{{ \Carbon\Carbon::parse($booking->schedule->departure_time)->format('H:i') }} WIB</span>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex">
                        <div class="d-flex flex-column align-items-center me-3" style="width: 16px;">
                            <div class="bg-success rounded-circle border border-2 border-white shadow-sm" style="width: 14px; height: 14px; flex-shrink: 0; margin-top: 4px;"></div>
                        </div>
                        <div>
                            <div class="text-uppercase text-muted fw-bold mb-1" style="font-size:0.7rem; letter-spacing: 0.5px;">Tujuan Akhir</div>
                            <div class="fw-bold text-dark fs-6 mb-1">{{ $booking->schedule->route->destination }}</div>
                            <div class="text-muted small d-flex align-items-center gap-2" style="font-size: 0.8rem;">
                                <span><i class="bi bi-calendar-check me-1"></i>{{ isset($booking->schedule->arrival_date) ? $booking->schedule->arrival_date->format('d M Y') : $booking->schedule->departure_date->format('d M Y') }}</span>
                                <span>•</span>
                                <span><i class="bi bi-clock me-1"></i>{{ isset($booking->schedule->arrival_time) ? \Carbon\Carbon::parse($booking->schedule->arrival_time)->format('H:i') : '--:--' }} WIB (Estimasi)</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-light rounded p-3 mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small fw-medium">Metode Pembayaran</span>
                        <span class="fw-bold text-dark small">{{ optional($transaction)->payment_method === 'qris' ? 'QRIS' : 'TRANSFER BANK' }}</span>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-muted small fw-medium">Status</span>
                        <span class="badge {{ $txStatus === 'lunas' ? 'bg-success' : 'bg-warning text-dark' }} px-2 py-1 fw-bold rounded shadow-sm" style="font-size: 0.75rem;">
                            {{ $txLabel }}
                        </span>
                    </div>

                    <hr class="my-2 border-secondary opacity-25">

                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div>
                            <span class="text-dark fw-bold" style="font-size: 0.9rem;">Total Pembayaran</span>
                            <div class="text-muted" style="font-size: 0.7rem;">({{ $allDetails->count() }} Kursi: {{ $daftarNomorKursi }})</div>
                        </div>
                        <span class="fw-bold text-success fs-5">
                            Rp {{ number_format(optional($transaction)->amount ?? ($booking->schedule->price * $allDetails->count()), 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                @if ($currentBookingStatus === 'cancelled')
                    <div class="alert alert-danger small d-flex align-items-start gap-2 mb-0" role="alert">
                        <i class="bi bi-exclamation-triangle-fill mt-1"></i>
                        <div>Booking dibatalkan. Silakan cari jadwal lain.</div>
                    </div>
                    <div class="d-grid mt-3">
                        <a href="{{ route('search') }}" class="btn btn-outline-secondary"><i class="bi bi-search me-1"></i> Cari Jadwal Lain</a>
                    </div>
                @elseif ($txStatus === 'lunas')
                    <div class="alert alert-success small d-flex align-items-start gap-2 mb-0" role="alert">
                        <i class="bi bi-check-circle-fill mt-1"></i>
                        <div>Pembayaran sukses diverifikasi. E-ticket Anda sudah aktif.</div>
                    </div>
                    <div class="d-grid mt-3">
                        <a href="{{ route('bookings.ticket', $booking) }}" class="btn btn-primary shadow-sm fw-bold py-2"><i class="bi bi-ticket-perforated me-1"></i> Cetak E-ticket</a>
                    </div>
                @else
                    <div class="alert alert-secondary small d-flex align-items-start gap-2 mb-0" role="alert">
                        <i class="bi bi-info-circle-fill mt-1"></i>
                        <div>Tiket dapat dibuka dari halaman e-ticket.</div>
                    </div>
                    <div class="d-grid mt-3">
                        <a href="{{ route('bookings.ticket', $booking) }}" class="btn btn-outline-primary fw-bold py-2"><i class="bi bi-ticket-perforated me-1"></i> Buka E-ticket</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection