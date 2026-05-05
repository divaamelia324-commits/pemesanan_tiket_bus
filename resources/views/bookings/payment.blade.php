@extends('layouts.app')

@section('title', 'Pembayaran')

@section('content')
    @php
        $tx = $booking->transaction;
        $txStatus = optional($tx)->status;
        $txLabel = match ($txStatus) {
            'lunas' => 'LUNAS',
            'dibatalkan' => 'DIBATALKAN',
            'pending' => 'PENDING',
            default => '-',
        };
    @endphp

    <div class="mb-4">
        <div class="text-uppercase small text-muted fw-semibold">Pembayaran</div>
        <h1 class="h4 fw-bold mb-1">Selesaikan pembayaran</h1>
        <div class="text-muted small">
            Booking: <span class="fw-semibold">{{ $booking->booking_code }}</span> • 
            Kursi: <span class="fw-semibold">{{ $booking->seat->seat_number }}</span>
        </div>

        <div class="stepper mt-3">
            <span class="step"><i class="bi bi-1-circle"></i> Cari</span>
            <span class="step"><i class="bi bi-2-circle"></i> Booking</span>
            <span class="step active"><i class="bi bi-3-circle"></i> Bayar</span>
            <span class="step"><i class="bi bi-4-circle"></i> E-ticket</span>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row g-3">
        <div class="col-lg-7">
            <div class="surface p-4 p-lg-5 h-100">
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                    <div>
                        <div class="text-uppercase small text-muted fw-semibold">Ringkasan</div>
                        <div class="fw-bold">
                            {{ $booking->schedule->route->origin }} → 
                            {{ $booking->schedule->route->destination }}
                        </div>
                        <div class="text-muted small">
                            {{ $booking->schedule->departure_date->format('d M Y') }} • 
                            {{ $booking->schedule->departure_time }} • 
                            {{ $booking->schedule->bus->name }}
                        </div>
                    </div>
                    <div class="text-lg-end">
                        <div class="text-muted small">Total</div>
                        <div class="h5 fw-bold mb-0">
                            Rp {{ number_format($tx->amount ?? 0, 0, ',', '.') }}
                        </div>
                        <span class="pill {{ $txStatus === 'lunas' ? 'pill-success' : 'pill-soft' }} mt-2">
                            {{ $txLabel }}
                        </span>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="surface p-4 h-100">
                            <div class="text-uppercase small text-muted fw-semibold">Transfer Bank</div>
                            <div class="fw-bold mt-1">BCA 1234567890</div>
                            <div class="text-muted small">a.n. PO Haryanto</div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="surface p-4 h-100">
                            <div class="text-uppercase small text-muted fw-semibold">QRIS</div>
                            <div class="fw-bold mt-1">Scan QR</div>
                            <div class="text-muted small">(demo)</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- BAGIAN KONFIRMASI --}}
        <div class="col-lg-5">
            <div class="surface p-4 p-lg-5 text-center">

                <div class="text-uppercase small text-muted fw-semibold">Konfirmasi</div>
                <h2 class="h5 fw-bold mb-3">Pembayaran</h2>

                <p class="text-muted small mb-4">
                    Klik tombol di bawah setelah Anda melakukan pembayaran.
                </p>

                {{-- ✅ ROUTE SUDAH DIPERBAIKI --}}
                <form method="POST" action="{{ route('bookings.payment.confirm', $booking) }}">
                    @csrf

                    <button class="btn btn-accent w-100">
                        <i class="bi bi-check-circle me-1"></i> Konfirmasi Pembayaran
                    </button>
                </form>

                <a href="{{ route('bookings.show', $booking) }}" class="btn btn-ghost mt-3 w-100">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>

            </div>
        </div>
    </div>
@endsection