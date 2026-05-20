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

        // Ambil semua nomor kursi yang dibeli bersamaan lewat kode transaksi yang sama
        $refNumber = optional($tx)->reference_number;
        $semuaKursi = $allBookings->pluck('seat.seat_number')->join(', ');
    @endphp

    <div class="mb-4">
        <div class="text-uppercase small text-muted fw-semibold">Pembayaran</div>
        <h1 class="h4 fw-bold mb-1">Selesaikan pembayaran</h1>
        <div class="text-muted small">
            Transaksi Ref: <span class="fw-semibold text-primary">{{ $refNumber ?? $booking->booking_code }}</span> •
            Kursi Terpilih: <span class="badge bg-dark px-2 py-1 fs-6">{{ $semuaKursi ?: $booking->seat->seat_number }}</span>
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
        <div class="alert alert-success shadow-sm"><i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger shadow-sm"><i class="bi bi-exclamation-circle-fill me-1"></i> {{ session('error') }}</div>
    @endif

    <div class="row g-3">
        <div class="col-lg-7">
            <div class="surface p-4 p-lg-5 h-100">
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                    <div>
                        <div class="text-uppercase small text-muted fw-semibold">Ringkasan Rute</div>
                        <div class="fw-bold fs-5 text-dark">
                            {{ $booking->schedule->route->origin }} <i class="bi bi-arrow-right text-muted small"></i>
                            {{ $booking->schedule->route->destination }}
                        </div>
                        <div class="text-muted small">
                            {{ $booking->schedule->departure_date->format('d M Y') }} •
                            {{ $booking->schedule->departure_time }} WIB •
                            <span class="fw-semibold text-dark">{{ $booking->schedule->bus->name }}</span>
                        </div>
                    </div>
                    <div class="text-lg-end">
                        <div class="text-muted small">Total Tagihan (Semua Kursi)</div>
                        <div class="h4 fw-bold mb-0 text-danger">
                            Rp {{ number_format($tx->amount ?? 0, 0, ',', '.') }}
                        </div>
                        <span class="pill {{ $txStatus === 'lunas' ? 'pill-success' : 'pill-soft' }} mt-2 d-inline-block">
                            {{ $txLabel }}
                        </span>
                    </div>
                </div>

                {{-- INSERT REVISI: BOX RINCIAN DETAIL KECIL PENUMPANG PER KURSI --}}
                <div class="mt-4 mb-4 p-3 border rounded-3 bg-light">
                    <div class="text-uppercase small text-muted fw-bold mb-2" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                        <i class="bi bi-people-fill me-1 text-secondary"></i> Rincian Kursi & Nama Penumpang
                    </div>

                    <div class="d-flex flex-column gap-2">
                        @foreach($allBookings as $item)
                            <div class="d-flex justify-content-between align-items-center bg-white p-2 rounded border-start border-primary border-3 shadow-sm">
                                <div>
                                    <span class="badge bg-dark me-2" style="min-width: 45px;">{{ $item->seat->seat_number }}</span>
                                    <span class="fw-semibold text-dark small">{{ $item->passenger_name }}</span>
                                </div>
                                <div class="text-end">
                                    <span class="text-muted small">Tarif:</span>
                                    <span class="fw-bold text-secondary small">Rp {{ number_format($booking->schedule->price, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                {{-- AKHIR BOX REVISI --}}

                <hr class="my-4 text-muted">

                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="surface p-4 h-100 border bg-light">
                            <div class="text-uppercase small text-muted fw-semibold"><i class="bi bi-bank me-1 text-primary"></i> Transfer Bank</div>
                            <div class="fw-bold mt-2 fs-5">BCA 1234567890</div>
                            <div class="text-muted small">a.n. PO Haryanto Kampus UBSI</div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="surface p-4 h-100 border bg-light text-center d-flex flex-column justify-content-center align-items-center">
                            <div class="text-uppercase small text-muted fw-semibold mb-1"><i class="bi bi-qr-code-scan me-1 text-success"></i> QRIS Pembayaran</div>
                            <div class="p-2 bg-white border rounded">
                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=90x90&data={{ urlencode('PO-HARYANTO-TOTAL-' . $booking->booking_code) }}" alt="QRIS Demo" width="90" height="90">
                            </div>
                            <div class="text-muted small mt-1">(Scan QR untuk Demo)</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- BAGIAN KONFIRMASI DENGAN UPLOAD BUKTI --}}
        <div class="col-lg-5">
            <div class="surface p-4 p-lg-5 h-100 d-flex flex-column justify-content-center">

                <div class="text-center mb-3">
                    <div class="text-uppercase small text-muted fw-semibold">Konfirmasi</div>
                    <h2 class="h5 fw-bold">Kirim Bukti Bayar</h2>
                    <p class="text-muted small">
                        Silakan unggah foto struk / tangkapan layar bukti transfer Anda di bawah ini.
                    </p>
                </div>

                <form method="POST" action="{{ route('bookings.payment.confirm', $booking) }}" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-4">
                        <label class="form-label small fw-bold text-muted">File Bukti Pembayaran (.jpg, .jpeg, .png)</label>
                        <input type="file" name="payment_proof" class="form-control" accept="image/*" required>
                        <div class="form-text small text-muted">Maksimal ukuran file: 2MB.</div>
                    </div>

                    <button type="submit" class="btn btn-accent btn-lg w-100 shadow-sm">
                        <i class="bi bi-cloud-arrow-up-fill me-1"></i> Upload & Konfirmasi
                    </button>
                </form>

                <a href="{{ route('bookings.show', $booking) }}" class="btn btn-ghost mt-3 w-100">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Riwayat
                </a>

            </div>
        </div>
    </div>
@endsection
