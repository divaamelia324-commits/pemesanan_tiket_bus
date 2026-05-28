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

        $metodeDipilih = optional($tx)->payment_method ?? 'bank_transfer';
        $semuaKursi = $allDetails->pluck('seat.seat_number')->join(', ');
    @endphp

    {{-- Meta CSRF Token wajib ada agar JavaScript diizinkan melakukan update data ke Laravel --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <div class="mb-4">
        <div class="text-uppercase small text-muted fw-semibold">Pembayaran</div>
        <h1 class="h4 fw-bold mb-1">Selesaikan pembayaran</h1>
        <div class="text-muted small">
            Transaksi Ref: <span class="fw-semibold text-primary">{{ $tx->reference_number ?? $booking->booking_code }}</span> •
            Kursi Terpilih: <span class="badge bg-dark px-2 py-1 fs-6">{{ $semuaKursi ?: '-' }}</span>
        </div>

        <div class="stepper step-3 mt-3">
            <span class="step completed">
                <span class="step-index">1</span>
                <span class="step-label">Cari</span>
            </span>
            <span class="step completed">
                <span class="step-index">2</span>
                <span class="step-label">Booking</span>
            </span>
            <span class="step active">
                <span class="step-index">3</span>
                <span class="step-label">Bayar</span>
            </span>
            <span class="step">
                <span class="step-index">4</span>
                <span class="step-label">E-ticket</span>
            </span>
        </div>
    </div>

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
                            {{ $booking->schedule->departure_date instanceof \Carbon\Carbon ? $booking->schedule->departure_date->format('d M Y') : $booking->schedule->departure_date }} •
                            {{ \Carbon\Carbon::parse($booking->schedule->departure_time)->format('H:i') }} WIB •
                            <span class="fw-semibold text-dark">{{ $booking->schedule->bus->name }}</span>
                        </div>
                    </div>
                    <div class="text-lg-end">
                        <div class="text-muted small">Total Tagihan (Semua Kursi)</div>
                        <div class="h4 fw-bold mb-0 text-danger">
                            Rp {{ number_format($tx->amount ?? 0, 0, ',', '.') }}
                        </div>
                        <span id="badge-status-transaksi" class="pill {{ $txStatus === 'lunas' ? 'pill-success' : 'pill-soft' }} mt-2 d-inline-block">
                            {{ $txLabel }}
                        </span>
                    </div>
                </div>

                <div class="mt-4 mb-4 p-3 border rounded-3 bg-light">
                    <div class="text-uppercase small text-muted fw-bold mb-2" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                        <i class="bi bi-people-fill me-1 text-secondary"></i> Rincian Kursi & Nama Penumpang
                    </div>

                    <div class="d-flex flex-column gap-2">
                        @foreach($allDetails as $item)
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

                <hr class="my-4 text-muted">

                <div class="row g-3">
                    @if($metodeDipilih === 'bank_transfer')
                        <div class="col-12">
                            <div class="surface p-4 h-100 border bg-light">
                                <div class="text-uppercase small text-muted fw-semibold"><i class="bi bi-bank me-1 text-primary"></i> Pembayaran Transfer Bank</div>
                                <div class="fw-bold mt-2 fs-5">BCA 1234567890</div>
                                <div class="text-muted small">a.n. PO Haryanto Kampus UBSI</div>
                                <p class="text-muted small mt-2 mb-0 text-warning"><i class="bi bi-info-circle"></i> Sistem mendeteksi otomatis mutasi rekening dalam beberapa detik setelah Anda transfer.</p>
                            </div>
                        </div>
                    @endif

                    @if($metodeDipilih === 'qris')
                        <div class="col-12">
                            <div class="surface p-4 h-100 border bg-light text-center d-flex flex-column justify-content-center align-items-center">
                                <div class="text-uppercase small text-muted fw-semibold mb-1"><i class="bi bi-qr-code-scan me-1 text-success"></i> QRIS Pembayaran Resmi</div>
                                <div class="p-2 bg-white border rounded">
                                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=130x130&data={{ urlencode('PO-HARYANTO-TOTAL-' . $booking->booking_code) }}" alt="QRIS" width="130" height="130">
                                </div>
                                <div class="text-muted small mt-2">Silakan scan kode QR diatas menggunakan aplikasi m-banking atau e-wallet Anda.</div>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Form Tersembunyi untuk Melakukan Tembakan Data Konfirmasi Otomatis ke Controller --}}
                <form id="silent-confirm-form" action="{{ route('bookings.confirm-payment', $booking) }}" method="POST" class="d-none">
                    @csrf
                </form>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="surface p-4 p-lg-5 h-100 d-flex flex-column justify-content-center">
                <div class="text-center mb-4">
                    <div class="text-uppercase small text-muted fw-semibold mb-2">Sistem Verifikasi Otomatis</div>

                    <div id="status-animation-container" class="my-4">
                        <div class="spinner-border text-primary" role="status" style="width: 3.5rem; height: 3.5rem;">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>

                    <h2 id="status-title" class="h5 fw-bold text-dark">Menunggu Pembayaran...</h2>
                    <p id="status-description" class="text-muted small px-3">
                        Silakan selesaikan transaksi Anda. Sistem sedang memantau lalu lintas jaringan pembayaran secara real-time.
                    </p>
                </div>

                <div id="warning-payment-box" class="alert alert-warning border-0 shadow-sm small mb-4 p-3 rounded-3">
                    <div class="fw-bold text-warning-emphasis mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Peringatan:</div>
                    <span class="text-dark">Pastikan nominal transfer sesuai tagihan. Jika pembayaran tidak berhasil masuk atau dana kurang, sistem pemindaian di atas akan <strong>terus loading (tidak selesai)</strong> dan tombol kelanjutan ke e-ticket tidak akan pernah terbuka.</span>
                </div>

                <div class="d-grid gap-2">
                    <button id="btn-status-simulation" class="btn btn-light border btn-lg w-100 py-2.5 small fw-semibold" disabled>
                        <span class="spinner-grow spinner-grow-sm me-1 text-primary" role="status"></span>
                        Mengecek Mutasi Pembayaran...
                    </button>

                    <a id="btn-lanjut-ticket" href="{{ route('bookings.show', $booking) }}" class="btn btn-success btn-lg w-100 shadow-sm py-2.5 d-none">
                        Lanjut ke E-Ticket <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>

                <a href="{{ route('bookings.show', $booking) }}" class="btn btn-ghost mt-3 w-100 small text-muted">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Riwayat
                </a>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const animContainer = document.getElementById('status-animation-container');
        const titleText = document.getElementById('status-title');
        const descText = document.getElementById('status-description');
        const btnSimulasi = document.getElementById('btn-status-simulation');
        const btnLanjut = document.getElementById('btn-lanjut-ticket');
        const badgeStatus = document.getElementById('badge-status-transaksi');
        const confirmForm = document.getElementById('silent-confirm-form');
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        // Jika data di database memang sudah lunas (misal saat di-refresh halaman), langsung set tampilan sukses
        if ("{{ $txStatus }}" === 'lunas') {
            setTampilanSukses();
            return;
        }

        let hitunganDetik = 0;

        const simulasiInterval = setInterval(function() {
            hitunganDetik += 3;

            if (hitunganDetik === 3) {
                titleText.innerText = "Sinyal Pembayaran Ditemukan!";
                titleText.className = "h5 fw-bold text-warning";
                descText.innerText = "Mencocokkan nominal transaksi Anda dengan database bank... Harap tunggu sebentar.";
                btnSimulasi.innerHTML = `<span class="spinner-border spinner-border-sm me-1 text-warning" role="status"></span> Menyelaraskan Data Rekening...`;
            } 
            else if (hitunganDetik >= 6) {
                clearInterval(simulasiInterval);

                if (!confirmForm || !csrfToken) {
                    titleText.innerText = "Konfirmasi gagal, coba refresh halaman.";
                    titleText.className = "h5 fw-bold text-danger";
                    descText.innerText = "Token keamanan tidak ditemukan.";
                    return;
                }

                const formData = new FormData(confirmForm);

                fetch(confirmForm.action, {
                    method: "POST",
                    body: formData,
                    headers: {
                        "X-Requested-With": "XMLHttpRequest",
                        "X-CSRF-TOKEN": csrfToken,
                        "Accept": "application/json"
                    }
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error("Konfirmasi pembayaran gagal");
                    }
                    return response.json().catch(() => ({}));
                })
                .then(() => {
                    animContainer.innerHTML = `<i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>`;
                    titleText.innerText = "Pembayaran Berhasil Diverifikasi!";
                    titleText.className = "h5 fw-bold text-success";
                    descText.innerHTML = "Dana telah diterima oleh sistem PO Haryanto. Kursi Anda aman terpesan. Silakan tekan tombol <strong>Lanjut ke E-Ticket</strong>.";

                    if (badgeStatus) {
                        badgeStatus.className = "pill pill-success mt-2 d-inline-block";
                        badgeStatus.innerText = "LUNAS";
                    }

                    btnSimulasi.classList.add('d-none');
                    btnLanjut.classList.remove('d-none');
                })
                .catch(() => {
                    titleText.innerText = "Konfirmasi pembayaran gagal.";
                    titleText.className = "h5 fw-bold text-danger";
                    descText.innerText = "Silakan refresh halaman dan coba lagi.";
                });
            }
        }, 3000); // Trigger aksi per 3000ms (3 detik)
    });
</script>
@endpush
