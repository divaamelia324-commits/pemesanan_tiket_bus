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

        // Mengambil metode pembayaran yang dipilih saat booking (misal: 'bank_transfer' atau 'qris')
        $metodeDipilih = optional($tx)->payment_method ?? 'bank_transfer';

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
                        <span id="badge-status-transaksi" class="pill {{ $txStatus === 'lunas' ? 'pill-success' : 'pill-soft' }} mt-2 d-inline-block">
                            {{ $txLabel }}
                        </span>
                    </div>
                </div>

                {{-- BOX RINCIAN DETAIL KECIL PENUMPANG PER KURSI --}}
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

                <hr class="my-4 text-muted">

                <div class="row g-3">
                    {{-- KONDISI 1: TAMPILKAN HANYA JIKA MEMILIH TRANSFER BANK --}}
                    @if($metodeDipilih === 'bank_transfer')
                        <div class="col-12">
                            <div class="surface p-4 h-100 border bg-light">
                                <div class="text-uppercase small text-muted fw-semibold"><i class="bi bi-bank me-1 text-primary"></i> Instruksi Transfer Bank</div>
                                <div class="fw-bold mt-2 fs-5">BCA 1234567890</div>
                                <div class="text-muted small">a.n. PO Haryanto</div>
                                <p class="text-muted small mt-2 mb-0 text-warning"><i class="bi bi-info-circle"></i> Sistem akan mendeteksi mutasi rekening secara otomatis dalam beberapa detik.</p>
                            </div>
                        </div>
                    @endif

                    {{-- KONDISI 2: TAMPILKAN HANYA JIKA MEMILIH QRIS --}}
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
            </div>
        </div>

        {{-- BAGIAN SIMULASI PENGECEKAN OTOMATIS (SISI KANAN) --}}
        <div class="col-lg-5">
            <div class="surface p-4 p-lg-5 h-100 d-flex flex-column justify-content-center">

                <div class="text-center mb-4">
                    <div class="text-uppercase small text-muted fw-semibold mb-2">Sistem Verifikasi Otomatis</div>

                    {{-- Lingkaran Animasi Status Pembayaran --}}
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

                {{-- Container Tombol Aksi Dinamis --}}
                <div class="d-grid gap-2">
                    {{-- Tombol Loading Status Utama --}}
                    <button id="btn-status-simulation" class="btn btn-light border btn-lg w-100 py-2.5 small fw-semibold" disabled>
                        <span class="spinner-grow spinner-grow-sm me-1 text-primary" role="status"></span>
                        Mengecek Mutasi Pembayaran...
                    </button>

                    {{-- Tombol Lanjut ke E-Ticket (Arah ke halaman show.blade.php / Detail) --}}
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
                clearInterval(simulasiInterval); // Stop loop timer

                // KUNCI REAL-TIME: Tembak route backend via Fetch API untuk update status ke database
                fetch("{{ route('bookings.payment.confirm', $booking) }}", {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": "{{ csrf_token() }}",
                        "Content-Type": "application/json",
                        "Accept": "application/json"
                    },
                    body: JSON.stringify({
                        is_automatic: true // Penanda kalau ini bypass otomatis via sistem kanan
                    })
                })
                .then(response => {
                    // Tampilkan visual sukses di browser setelah database berhasil di-update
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
                .catch(error => {
                    console.error("Gagal update database:", error);
                    titleText.innerText = "Verifikasi Gagal";
                    titleText.className = "h5 fw-bold text-danger";
                });
            }
        }, 3000);
    });
</script>
@endpush
