@extends('layouts.app')

@section('title', 'Riwayat Pemesanan')

@push('styles')
<style>
    .history-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        transition: all 0.2s ease-in-out;
    }
    .history-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 24px rgba(10, 37, 88, 0.06) !important;
        border-color: #cbd5e1;
    }
    .btn-action-sm {
        padding: 0.5rem 1rem;
        border-radius: 10px;
        font-size: 0.8rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: 0.2s;
    }
    .btn-action-icon {
        width: 40px;
        height: 40px;
        padding: 0;
        justify-content: center;
    }
    .history-actions {
        gap: 0.5rem;
    }
    @media (max-width: 576px) {
        .history-actions {
            flex-direction: column;
            align-items: stretch;
        }
    }
    .route-divider {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
    }
    .route-divider::before {
        content: '';
        position: absolute;
        width: 100%;
        height: 2px;
        background: #e2e8f0;
        border-style: dashed;
        z-index: 1;
    }
    .route-divider i {
        background: #ffffff;
        position: relative;
        z-index: 2;
        color: #94a3b8;
        padding: 0 4px;
        font-size: 0.9rem;
    }
</style>
@endpush

@section('content')
<div class="mb-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <div class="text-uppercase small text-muted fw-bold" style="letter-spacing: 0.5px; font-size: 0.75rem;">Dashboard Penumpang</div>
            <h1 class="h4 fw-bold text-dark mb-0">Riwayat Pemesanan Tiket</h1>
        </div>
        <div>
            <a href="{{ route('search') }}" class="btn btn-brand btn-sm px-4">
                <i class="bi bi-plus-circle-fill me-1"></i> Cari & Pesan Tiket
            </a>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-12">
        <div class="d-flex flex-column gap-3">
            @forelse($bookings as $book)
                @php
                    $status = $book->transaction->status ?? $book->status;
                    if ($book->status === 'confirmed') {
                        $status = 'lunas';
                    }
                    $isLunas = in_array($status, ['lunas', 'confirmed']);
                @endphp

                <div class="history-card p-4 shadow-sm">
                    <div class="row align-items-center g-3">

                        {{-- KODE & REF TRANSAKSI --}}
                        <div class="col-md-3 border-end-md">
                            <div class="text-uppercase small text-muted fw-bold mb-1" style="font-size: 0.7rem;">KODE BOOKING</div>
                            <span class="fs-5 fw-extrabold text-primary d-block mb-1" style="letter-spacing: -0.5px;">{{ $book->booking_code }}</span>
                            <span class="text-muted small d-block">Ref: <span class="fw-semibold text-dark">{{ $book->transaction->reference_number ?? '-' }}</span></span>
                        </div>

                        {{-- DETAIL RUTE DAN PERJALANAN --}}
                        <div class="col-md-4">
                            <div class="text-uppercase small text-muted fw-bold mb-2" style="font-size: 0.7rem;">DETAIL PERJALANAN</div>
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="fw-bold text-dark fs-6">{{ $book->schedule->route->origin }}</span>
                                <div class="route-divider">
                                    <i class="bi bi-arrow-right-short"></i>
                                </div>
                                <span class="fw-bold text-dark fs-6">{{ $book->schedule->route->destination }}</span>
                            </div>
                            <div class="text-muted small">
                                <i class="bi bi-bus-front me-1 text-secondary"></i> {{ $book->schedule->bus->name }} • <span class="badge bg-light text-dark border">{{ $book->schedule->bus->class ?? 'Executive' }}</span>
                            </div>
                        </div>

                        {{-- WAKTU BERANGKAT & TOTAL HARGA --}}
                        <div class="col-md-3">
                            <div class="row g-2">
                                <div class="col-6 col-md-12">
                                    <div class="text-uppercase small text-muted fw-bold" style="font-size: 0.7rem;">KEBERANGKATAN</div>
                                    <span class="text-dark fw-bold small d-block">
                                        {{ $book->schedule->departure_date instanceof \Carbon\Carbon ? $book->schedule->departure_date->format('d M Y') : $book->schedule->departure_date }}
                                    </span>
                                    <span class="text-secondary small d-block" style="font-size: 0.75rem;"><i class="bi bi-clock me-1"></i>{{ \Carbon\Carbon::parse($book->schedule->departure_time)->format('H:i') }} WIB</span>
                                </div>
                                <div class="col-6 col-md-12 mt-md-2">
                                    <div class="text-uppercase small text-muted fw-bold" style="font-size: 0.7rem;">TOTAL BAYAR</div>
                                    <span class="text-danger fw-bold fs-5">Rp {{ number_format($book->transaction->amount ?? $book->schedule->price, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>

                        {{-- BADGE STATUS & ACTION BUTTONS --}}
                        <div class="col-md-2 text-md-end d-flex flex-row flex-md-column align-items-center align-items-md-end justify-content-between gap-2 border-top pt-3 pt-md-0 border-top-md-0">
                            <div>
                                <span class="pill {{ $isLunas ? 'pill-success' : 'pill-soft text-warning border-warning-subtle bg-warning-subtle' }} px-3 py-1.5" style="font-size: 0.75rem;">
                                    <i class="bi bi-circle-fill" style="font-size: 0.4rem; color: currentColor;"></i> {{ strtoupper($status) }}
                                </span>
                            </div>

                            <div class="d-flex mt-md-2 w-100 justify-content-end history-actions">
                                @if($isLunas)
                                    <a href="{{ route('bookings.ticket', $book) }}" class="btn-action-sm btn-ghost border-success text-success bg-success-subtle shadow-sm flex-grow-1 justify-content-center" title="Cetak E-Tiket">
                                        <i class="bi bi-ticket-perforated-fill"></i> E-Tiket
                                    </a>
                                @else
                                    <a href="{{ route('bookings.payment', $book) }}" class="btn-action-sm btn-accent shadow-sm flex-grow-1 justify-content-center" title="Selesaikan Pembayaran">
                                        <i class="bi bi-wallet2"></i> Bayar
                                    </a>
                                @endif

                                <a href="{{ route('bookings.show', $book) }}" class="btn-action-sm btn-ghost border-primary text-primary bg-primary-subtle shadow-sm btn-action-icon" title="Detail Rincian" aria-label="Detail Rincian">
                                    <i class="bi bi-eye-fill"></i>
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
            @empty
                <div class="surface p-5 text-center text-muted">
                    <i class="bi bi-ticket-detailed d-block text-secondary mb-3" style="font-size: 3.5rem; opacity: 0.3;"></i>
                    <span class="fw-bold d-block text-dark mb-1 fs-5">Belum Ada Riwayat Perjalanan</span>
                    Kamu belum pernah melakukan pemesanan tiket bus online di platform ini.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
