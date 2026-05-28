@extends('layouts.app')

@section('title', 'PO Haryanto Ticket - Beranda')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    /* Variabel Warna Konsisten - Tema Biru */
    :root {
        --primary-navy: #0a2558;
        --primary-blue: #1d4ed8;
        --blue-hover: #1e3a8a;
        --bg-light: #f8fafc;
        --text-main: #0f172a;
        --text-muted: #64748b;
    }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background-color: var(--bg-light);
        color: var(--text-main);
    }

    /* ==============================
       HERO & SEARCH SECTION
       ============================== */
    .hero-section {
        background: url('https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?auto=format&fit=crop&q=80&w=2000');
        background-size: cover;
        background-position: center;
        height: 500px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        color: white;
        border-radius: 0 0 60px 60px;
        margin-bottom: -70px;
        margin-top: -1.5rem;
    }

    .hero-section h1 {
        font-weight: 800;
        font-size: 3.2rem;
        letter-spacing: -0.03em;
        margin-bottom: 10px;
    }

    .hero-section .sub-tagline {
        font-size: 1.2rem;
        opacity: 0.9;
        font-weight: 500;
        margin-bottom: 20px;
    }

    .search-wrapper {
        max-width: 1160px;
        margin: 0 auto;
        position: relative;
        z-index: 1000;
        padding: 0 20px;
    }

    .search-container {
        background: #ffffff;
        display: flex;
        align-items: stretch;
        border-radius: 24px;
        box-shadow: 0 25px 60px -15px rgba(10, 37, 88, 0.15);
        border: 1px solid #e2e8f0;
        overflow: visible;
    }

    .input-block {
        flex: 1;
        padding: 22px 28px;
        border-right: 1px solid #f1f5f9;
        display: flex;
        flex-direction: column;
        justify-content: center;
        position: relative;
        transition: 0.2s;
    }

    .input-block:hover { background-color: #f8fafc; }

    .input-block label {
        font-size: 0.75rem;
        color: var(--text-muted);
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 6px;
    }

    .input-wrapper { display: flex; align-items: center; }
    .input-wrapper i { color: var(--primary-blue); font-size: 1.3rem; margin-right: 15px; }
    .input-wrapper input { border: none; outline: none; width: 100%; font-size: 1.15rem; font-weight: 600; color: var(--text-main); background: transparent; }

    .location-dropdown {
        position: absolute;
        top: 105%;
        left: 0;
        width: 100%;
        background: white;
        border-radius: 16px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        z-index: 2000;
        max-height: 280px;
        overflow-y: auto;
        display: none;
        border: 1px solid #e2e8f0;
    }

    .location-item { padding: 15px 24px; cursor: pointer; display: flex; align-items: center; gap: 15px; border-bottom: 1px solid #f8fafc; transition: 0.2s; }
    .location-item:hover { background-color: #eff6ff; color: var(--primary-blue); }

    .btn-search-main {
        background-color: var(--primary-blue);
        color: white;
        border: none;
        padding: 0 60px;
        font-weight: 700;
        font-size: 1.2rem;
        cursor: pointer;
        transition: 0.3s;
        border-radius: 0 24px 24px 0;
    }
    .btn-search-main:hover { background-color: var(--blue-hover); }

    @media (max-width: 991px) {
        .search-container { flex-direction: column; border-radius: 20px; }
        .input-block { border-right: none; border-bottom: 1px solid #f1f5f9; }
        .btn-search-main { padding: 25px; border-radius: 0 0 20px 20px; }
        .hero-section h1 { font-size: 2.2rem; }
    }

    /* ==============================
       KONTEN BAWAH
       ============================== */
    .card-custom {
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 1rem;
        padding: 1.5rem;
        transition: 0.3s ease;
    }
    .card-custom:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px -10px rgba(10, 37, 88, 0.1);
        border-color: var(--primary-blue);
    }

    .icon-box {
        width: 48px; height: 48px;
        border-radius: 0.75rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1.2rem;
        font-size: 1.5rem;
    }
    .bg-blue-1 { background-color: #eff6ff; color: #3b82f6; }
    .bg-blue-2 { background-color: #e0f2fe; color: #0ea5e9; }
    .bg-blue-3 { background-color: #eef2ff; color: #6366f1; }

    /* FAQ Accordion */
    .faq-accordion .accordion-item {
        border: 1px solid #e2e8f0;
        margin-bottom: 0.75rem;
        border-radius: 0.75rem !important;
        overflow: hidden;
    }
    .faq-accordion .accordion-button {
        background-color: #ffffff;
        color: var(--text-main);
        font-weight: 600;
        box-shadow: none;
        padding: 1.2rem 1.5rem;
    }
    .faq-accordion .accordion-button:not(.collapsed) {
        background-color: #eff6ff;
        color: var(--primary-blue);
    }

    /* Footer */
    .footer-dark {
        background-color: var(--primary-navy);
        color: #94a3b8;
        padding: 4rem 0 2rem;
        font-size: 0.9rem;
    }
    .footer-dark h5 { color: #ffffff; font-weight: 700; font-size: 1rem; margin-bottom: 1.2rem; letter-spacing: 0.5px; }
    .footer-dark a { color: #cbd5e1; text-decoration: none; transition: 0.2s; }
    .footer-dark a:hover { color: #ffffff; padding-left: 5px; }
</style>

<section class="hero-section text-center px-3">
    <h1>Mau kemana hari ini?</h1>
    <p class="sub-tagline mb-4">Perjalanan Aman, Nyaman, dan Terpercaya bersama PO Haryanto</p>
</section>

<div class="search-wrapper">
    <form action="{{ route('search') }}" method="GET">
        <div class="search-container">

            {{-- ASAL --}}
            <div class="input-block">
                <label>Asal</label>
                <div class="input-wrapper">
                    <i class="bi bi-geo-alt-fill"></i>
                    <input type="text" name="origin" id="input-asal" placeholder="Pilih Kota Asal" autocomplete="off" value="{{ request('origin') }}" required>
                </div>
                <div class="location-dropdown" id="list-asal">
                    @if(isset($allRoutesForDropdown))
                        {{-- Menggunakan variabel allRoutesForDropdown agar kota muncul semuanya --}}
                        @foreach($allRoutesForDropdown->pluck('origin')->merge($allRoutesForDropdown->pluck('destination'))->unique()->sort() as $kota)
                            <div class="location-item" onclick="selectLoc('input-asal', '{{ $kota }}')">
                                <span>{{ $kota }}</span>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>

            {{-- TUJUAN --}}
            <div class="input-block">
                <label>Tujuan</label>
                <div class="input-wrapper">
                    <i class="bi bi-pin-map-fill"></i>
                    <input type="text" name="destination" id="input-tujuan" placeholder="Pilih Kota Tujuan" autocomplete="off" value="{{ request('destination') }}" required>
                </div>
                <div class="location-dropdown" id="list-tujuan">
                    @if(isset($allRoutesForDropdown))
                        {{-- Menggunakan variabel allRoutesForDropdown agar kota muncul semuanya --}}
                        @foreach($allRoutesForDropdown->pluck('origin')->merge($allRoutesForDropdown->pluck('destination'))->unique()->sort() as $kota)
                            <div class="location-item" onclick="selectLoc('input-tujuan', '{{ $kota }}')">
                                <span>{{ $kota }}</span>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>

            {{-- TANGGAL --}}
            <div class="input-block">
                <label>Tanggal Pergi</label>
                <div class="input-wrapper">
                    <i class="bi bi-calendar-event-fill"></i>
                    <input type="date" name="date" value="{{ request('date') ?: date('Y-m-d') }}" required>
                </div>
            </div>

            <button type="submit" class="btn-search-main">CARI BUS</button>
        </div>
    </form>
</div>

<div class="container pb-5" style="margin-top: 6rem;">

    <section class="mb-5">
        <div class="d-flex justify-content-between align-items-end flex-wrap gap-2 mb-3">
            <div>
                <div class="text-uppercase small text-muted fw-semibold">Rekomendasi</div>
                <h4 class="fw-bold mb-0" style="color: var(--primary-navy);">Rute Populer</h4>
            </div>
        </div>

        <div class="row g-3">
            @forelse ($routes as $route)
                <div class="col-md-6 col-lg-4">
                    <a class="card-custom d-block text-decoration-none h-100" href="{{ route('search', ['origin' => $route->origin, 'destination' => $route->destination]) }}">
                        <div class="d-flex justify-content-between align-items-start gap-3">
                            <div>
                                <div class="fw-bold fs-5" style="color: var(--primary-navy);">{{ $route->origin }} <i class="bi bi-arrow-right mx-1 text-muted"></i> {{ $route->destination }}</div>
                                <div class="text-muted small mt-1"><i class="bi bi-signpost-split me-1"></i> {{ $route->transit_points ?: 'Tanpa transit utama' }}</div>
                            </div>
                            <div class="btn btn-light btn-sm rounded-circle text-primary"><i class="bi bi-arrow-up-right"></i></div>
                        </div>
                        @if ($route->description)
                            <hr class="text-muted opacity-25">
                            <div class="text-muted small">{{ $route->description }}</div>
                        @endif
                    </a>
                </div>
            @empty
                <div class="col-12">
                    <div class="card-custom text-muted text-center shadow-sm">Belum ada rute aktif.</div>
                </div>
            @endforelse
        </div>
    </section>

    <section class="mb-5">
        <div class="d-flex justify-content-between align-items-end flex-wrap gap-2 mb-3">
            <div>
                <div class="text-uppercase small text-muted fw-semibold">Jadwal terbaru</div>
                <h4 class="fw-bold mb-0" style="color: var(--primary-navy);">Pilih Keberangkatan</h4>
            </div>
            <a href="{{ route('search') }}" class="btn btn-outline-primary btn-sm rounded-pill"><i class="bi bi-grid me-1"></i> Semua jadwal</a>
        </div>

        <div class="row g-3">
            @forelse ($schedules as $schedule)
                @php
                    $availableSeats = $schedule->seatsWithStatus->where('status', 'available')->count();
                    $classType = strtolower($schedule->bus->class_type ?? '');
                    $seatConfig = match ($classType) {
                        'super executive' => '2-1',
                        'executive' => '2-2',
                        'sleeper' => '1-1 (bertingkat)',
                        'vip' => '2-2 / 2-3',
                        default => '-'
                    };
                @endphp
                <div class="col-md-6 col-lg-4">
                    <div class="card-custom h-100 d-flex flex-column border-0 shadow-sm">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <span class="badge bg-light text-dark border small"><i class="bi bi-calendar-event text-primary"></i> {{ $schedule->departure_date->format('d M Y') }}</span>
                            <span class="badge {{ $availableSeats > 0 ? 'bg-primary-subtle text-primary' : 'bg-danger-subtle text-danger' }} border {{ $availableSeats > 0 ? 'border-primary-subtle' : 'border-danger-subtle' }} small">
                                <i class="bi bi-grid-3x3-gap-fill"></i> {{ $availableSeats }} kursi
                            </span>
                        </div>

                        <div class="h5 fw-bold mb-1" style="color: var(--primary-navy);">{{ $schedule->route->origin }} <i class="bi bi-arrow-right text-muted mx-1"></i> {{ $schedule->route->destination }}</div>

                        <div class="text-muted small mb-2">
                            <i class="bi bi-bus-front"></i> {{ $schedule->bus->name }} &bull;
                            <span class="text-warning fw-bold">
                                <i class="bi bi-star-fill"></i> {{ $schedule->bus->rating ?? '5.0' }}
                            </span>
                        </div>

                        <div class="text-muted" style="font-size: 0.75rem;">
                            {{ $schedule->bus->seat_capacity }} kursi • Konfigurasi {{ $seatConfig }}
                        </div>

                        <div class="text-muted small mb-3">
                             <i class="bi bi-clock"></i> {{ \Carbon\Carbon::parse($schedule->departure_time)->format('H:i') }} WIB
                        </div>

                        <div class="d-flex flex-wrap gap-1 mb-4">
                            @if($schedule->bus->facilities)
                                @foreach(array_slice(explode(',', $schedule->bus->facilities), 0, 3) as $fasil)
                                    @php
                                        $f = strtolower(trim($fasil));
                                        $icon = 'bi-check2';
                                        if(str_contains($f, 'ac')) $icon = 'bi-snow';
                                        if(str_contains($f, 'wifi')) $icon = 'bi-wifi';
                                        if(str_contains($f, 'charger')) $icon = 'bi-usb-plug';
                                    @endphp
                                    <span class="badge bg-light text-dark border fw-medium" style="font-size: 0.65rem; padding: 4px 8px;">
                                        <i class="bi {{ $icon }} me-1 text-primary"></i> {{ trim($fasil) }}
                                    </span>
                                @endforeach
                            @endif
                        </div>

                        <div class="d-flex justify-content-between align-items-end mt-auto pt-3 border-top">
                            <div>
                                <div class="text-muted" style="font-size: 0.7rem;">Harga Tiket</div>
                                <div class="fw-bold fs-5" style="color: var(--primary-blue);">Rp {{ number_format($schedule->price, 0, ',', '.') }}</div>
                            </div>
                            <a href="{{ route('bookings.create', $schedule) }}" class="btn {{ $availableSeats > 0 ? 'btn-primary' : 'btn-secondary disabled' }} rounded-pill px-4 shadow-sm" style="background-color: var(--primary-blue); border: none;">
                                Pilih
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="card-custom text-center text-muted shadow-sm py-5">
                        <i class="bi bi-calendar-x fs-1 d-block mb-2 text-black-50"></i>
                        Belum ada jadwal untuk saat ini.
                    </div>
                </div>
            @endforelse
        </div>
    </section>

    <section class="mb-5 pt-3">
        <h4 class="fw-bold mb-4" style="color: var(--primary-navy);">Mengapa Pilih PO Haryanto?</h4>
        <div class="row g-4">
            @php
            $keunggulan = [
                ['judul' => 'Kursi Terkunci Otomatis', 'ikon' => 'bi-shield-lock-fill', 'warna' => 'bg-blue-1', 'desc' => 'Sistem mengunci kursi Anda segera saat memesan, menghilangkan risiko double-booking.'],
                ['judul' => 'Pembayaran Fleksibel', 'ikon' => 'bi-wallet-fill', 'warna' => 'bg-blue-1', 'desc' => 'Transfer bank atau QRIS diterima. Cukup kirim bukti bayar dan admin akan verifikasi.'],
                ['judul' => 'E-Ticket Praktis', 'ikon' => 'bi-phone-fill', 'warna' => 'bg-blue-1', 'desc' => 'Tiket tersimpan langsung di HP Anda. Tunjukkan kode booking atau QR Code saat boarding.'],
                ['judul' => 'Layanan 24 Jam', 'ikon' => 'bi-headset', 'warna' => 'bg-blue-1', 'desc' => 'Tim kami siap membantu kapan saja via WhatsApp atau telepon. Perjalanan Anda prioritas kami.'],
                ['judul' => 'Armada Berkualitas', 'ikon' => 'bi-bus-front-fill', 'warna' => 'bg-blue-1', 'desc' => 'Bus ber-AC dengan kursi nyaman, reclining seat, dan fasilitas hiburan untuk perjalanan jauh.'],
                ['judul' => 'Tepat Waktu', 'ikon' => 'bi-stopwatch-fill', 'warna' => 'bg-blue-1', 'desc' => 'Komitmen kami pada jadwal keberangkatan yang akurat, didukung pengemudi berpengalaman.'],
            ];
            @endphp

            @foreach($keunggulan as $k)
            <div class="col-lg-4">
                <div class="card-custom h-100 border-0 shadow-sm text-center">
                    <div class="icon-box {{ $k['warna'] }}"><i class="bi {{ $k['ikon'] }}"></i></div>
                    <h6 class="fw-bold mb-2" style="color: var(--primary-navy);">{{ $k['judul'] }}</h6>
                    <p class="text-muted mb-0" style="font-size: 0.9rem; line-height: 1.6;">{{ $k['desc'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </section>

    <section class="row g-4 mb-5 pt-3">
        <div class="col-md-6">
            <div class="card-custom h-100 border-0 shadow-sm p-4 p-md-5">
                <h5 class="fw-bold mb-4" style="color: var(--primary-navy);">Cara Pesan Tiket Online</h5>
                <ul class="list-unstyled text-muted" style="font-size: 0.95rem; line-height: 1.7;">
                    <li class="mb-3"><i class="bi bi-1-circle-fill text-primary me-2"></i> <b class="text-dark">Pilih rute</b> — masukkan asal, tujuan, & tanggal.</li>
                    <li class="mb-3"><i class="bi bi-2-circle-fill text-primary me-2"></i> <b class="text-dark">Pilih bus & kursi</b> — lihat jadwal & pilih armada.</li>
                    <li class="mb-3"><i class="bi bi-3-circle-fill text-primary me-2"></i> <b class="text-dark">Isi data</b> — lengkapi nama dan nomor HP.</li>
                    <li class="mb-3"><i class="bi bi-4-circle-fill text-primary me-2"></i> <b class="text-dark">Bayar & konfirmasi</b> — transfer / scan QRIS.</li>
                    <li class="mb-0"><i class="bi bi-5-circle-fill text-primary me-2"></i> <b class="text-dark">Terima e-tiket</b> — QR Code dikirim via WA/Email.</li>
                </ul>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card-custom h-100 border-0 shadow-sm p-4 p-md-5">
                <h5 class="fw-bold mb-4" style="color: var(--primary-navy);">Terminal Populer</h5>
                <ul class="list-unstyled text-muted" style="font-size: 0.95rem; line-height: 1.7;">
                    <li class="mb-3"><i class="bi bi-geo-alt-fill text-primary me-2"></i> <b class="text-dark">Purabaya, Surabaya</b> — Hub utama Haryanto.</li>
                    <li class="mb-3"><i class="bi bi-geo-alt-fill text-primary me-2"></i> <b class="text-dark">Brawijaya, Banyuwangi</b> — Akses wisata & Bali.</li>
                    <li class="mb-3"><i class="bi bi-geo-alt-fill text-primary me-2"></i> <b class="text-dark">Arjosari, Malang</b> — Akses mudah ke kota Malang.</li>
                    <li class="mb-3"><i class="bi bi-geo-alt-fill text-primary me-2"></i> <b class="text-dark">Probolinggo</b> — Titik transit Bromo dan Ijen.</li>
                    <li class="mb-0"><i class="bi bi-geo-alt-fill text-primary me-2"></i> <b class="text-dark">Mengwi, Denpasar</b> — Terminal utama lintas pulau.</li>
                </ul>
            </div>
        </div>
    </section>

   <section class="mb-5 pt-3">
        <h4 class="fw-bold mb-4" style="color: var(--primary-navy);">Pertanyaan yang Sering Diajukan</h4>
        <div class="accordion faq-accordion shadow-sm rounded-3" id="faqAccordion">
            @php
            $faqs = [
                [
                    'q' => 'Apa yang membuat pesan tiket online lebih mudah?',
                    'a' => 'Pesan tiket online menghemat waktu Anda karena tidak perlu lagi antre panjang di terminal atau agen. Anda bisa membandingkan jadwal, mengecek harga, dan memilih posisi kursi favorit secara realtime langsung dari smartphone Anda kapan saja dan di mana saja.'
                ],
                [
                    'q' => 'Jika saya memesan tiket bus secara online, apakah ada biaya tambahan?',
                    'a' => 'Harga tiket yang tertera di sistem kami adalah harga transparan. Kami tidak membebankan biaya admin tersembunyi. Namun, beberapa metode pembayaran (seperti transfer antar bank atau e-wallet tertentu) mungkin mengenakan biaya layanan standar dari pihak penyedia pembayaran.'
                ],
                [
                    'q' => 'Bisakah saya membatalkan atau menukar tiket bus?',
                    'a' => 'Ya, pembatalan (refund) atau perubahan jadwal (reschedule) dapat dilakukan maksimal 24 jam sebelum jam keberangkatan. Silakan hubungi layanan pelanggan (CS) kami via WhatsApp. Syarat, ketentuan, dan potongan biaya pembatalan berlaku sesuai kebijakan PO Haryanto.'
                ],
                [
                    'q' => 'Berapa banyak barang bawaan yang boleh saya bawa?',
                    'a' => 'Setiap penumpang berhak membawa bagasi gratis maksimal seberat 20 kg yang akan disimpan di bagasi bawah bus, serta satu tas jinjing kecil untuk dibawa ke dalam kabin. Apabila barang bawaan melebihi batas tersebut, akan dikenakan biaya tambahan sesuai tarif kargo yang berlaku.'
                ]
            ];
            @endphp

            @foreach($faqs as $i => $faq)
            <div class="accordion-item border-0">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed py-3" type="button" data-bs-toggle="collapse" data-bs-target="#faq{{ $i }}">
                        {{ $faq['q'] }}
                    </button>
                </h2>
                <div id="faq{{ $i }}" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body text-muted" style="font-size: 0.95rem; line-height: 1.6;">
                        {{ $faq['a'] }}
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>

<script>
    const initDropdown = (inputId, listId) => {
        const input = document.getElementById(inputId);
        const list = document.getElementById(listId);

        if (!input || !list) return;

        input.addEventListener('focus', () => {
            document.querySelectorAll('.location-dropdown').forEach(d => d.style.display = 'none');
            list.style.display = 'block';
        });
        document.addEventListener('click', (e) => {
            if (!input.contains(e.target) && !list.contains(e.target)) list.style.display = 'none';
        });
    };

    function selectLoc(inputId, value) {
        document.getElementById(inputId).value = value;
        document.querySelectorAll('.location-dropdown').forEach(d => d.style.display = 'none');
    }

    initDropdown('input-asal', 'list-asal');
    initDropdown('input-tujuan', 'list-tujuan');
</script>
@endsection
