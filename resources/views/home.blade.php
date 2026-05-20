@extends('layouts.app')

@section('title', 'PO Haryanto Ticket - Beranda')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    :root {
        --primary-navy: #0a2558;
        --soft-grey: #3d65aa;
        --grey-hover: #5876b1;
        --bg-light: #f8fafc;
        --text-main: #0f172a;
        --text-muted: #64748b;
        --primary-blue: #2563eb;
    }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background-color: var(--bg-light);
        color: var(--text-main);
    }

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
        max-width: 900px;
        margin: 0 auto;
        position: relative;
        z-index: 1000;
        padding: 0 20px;
    }

    .search-container {
        background: #ffffff;
        display: flex;
        align-items: stretch;
        border-radius: 16px;
        box-shadow: 0 15px 35px -10px rgba(0, 0, 0, 0.1);
        border: 1px solid #e2e8f0;
        overflow: visible;
    }

    .input-block {
        flex: 1;
        padding: 15px 20px;
        border-right: 1px solid #f1f5f9;
        display: flex;
        flex-direction: column;
        justify-content: center;
        position: relative;
    }

    .input-block:hover {
        background-color: #f8fafc;
    }

    .input-block label {
        font-size: 0.75rem;
        color: var(--text-muted);
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 6px;
    }

    .input-wrapper {
        display: flex;
        align-items: center;
    }

<<<<<<< HEAD
    .input-wrapper input
    { border: none;
=======
    .input-wrapper i {
        color: #6b8bc2 !important;
        font-size: 1.3rem;
        margin-right: 15px;
    }

    .input-wrapper input {
        border: none;
>>>>>>> 3de763b98cda505c4f0d91806f58cfa9ce904ed4
        outline: none;
        width: 100%;
        font-size: 1.15rem;
        font-weight: 600;
        color: #000000 !important;
        background: transparent;
    }

    .input-wrapper input::placeholder {
        color: #000000 !important;
        opacity: 1;
    }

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

    .location-item {
        padding: 15px 24px;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 15px;
        border-bottom: 1px solid #f8fafc;
        transition: 0.2s;
    }

    .location-item:hover {
        background-color: #eff6ff;
        color: var(--primary-blue);
    }

    .btn-search-main {
        background-color: var(--soft-grey);
        color: white;
        border: none;
        padding: 0 35px;
        font-weight: 700;
        font-size: 0.95rem;
        cursor: pointer;
        transition: 0.3s;
        border-radius: 0 16px 16px 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .btn-search-main:hover {
        background-color: var(--grey-hover);
    }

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
    }

    @media (max-width: 991px) {

        .search-container {
            flex-direction: column;
            border-radius: 20px;
        }

        .input-block {
            border-right: none;
            border-bottom: 1px solid #f1f5f9;
        }

        .btn-search-main {
            padding: 25px;
            border-radius: 0 0 20px 20px;
        }

        .hero-section h1 {
            font-size: 2.2rem;
        }
    }
</style>

<section class="hero-section text-center px-3">
    <h1>Mau kemana hari ini?</h1>

    <p class="sub-tagline mb-4">
        Perjalanan Aman, Nyaman, dan Terpercaya bersama PO Haryanto
    </p>
</section>

<div class="search-wrapper">

    <form action="{{ route('search') }}" method="GET">

        <div class="search-container">

            {{-- ASAL --}}
            <div class="input-block">

                <label>Asal</label>

                <div class="input-wrapper">

                    <i class="bi bi-geo-alt-fill"></i>

                    <input
                        type="text"
                        name="origin"
                        id="input-asal"
                        placeholder="Pilih Kota Asal"
                        autocomplete="off"
                        value="{{ request('origin') }}"
                        required
                    >

                </div>
<<<<<<< HEAD
               <div class="location-dropdown" id="list-asal">
    @if(isset($allRoutesForDropdown))
        {{-- Menggabungkan origin & destination, lalu ambil yang unik/tidak duplikat --}}
        @foreach($allRoutesForDropdown->pluck('origin')->merge($allRoutesForDropdown->pluck('destination'))->unique()->sort() as $kota)
            <div class="location-item" onclick="selectLoc('input-asal', '{{ $kota }}')">
                <span>{{ $kota }}</span>
            </div>
        @endforeach
    @endif
</div>
=======

                <div class="location-dropdown" id="list-asal">

                    @if(isset($allCities))

                        @foreach($allCities as $kota)

                            <div
                                class="location-item"
                                onclick="selectLoc('input-asal', '{{ $kota }}')"
                            >
                                {{ $kota }}
                            </div>

                        @endforeach

                    @endif

                </div>

>>>>>>> 3de763b98cda505c4f0d91806f58cfa9ce904ed4
            </div>

            {{-- TUJUAN --}}
            <div class="input-block">

                <label>Tujuan</label>

                <div class="input-wrapper">

                    <i class="bi bi-pin-map-fill"></i>

                    <input
                        type="text"
                        name="destination"
                        id="input-tujuan"
                        placeholder="Pilih Kota Tujuan"
                        autocomplete="off"
                        value="{{ request('destination') }}"
                        required
                    >

                </div>
<<<<<<< HEAD
               <div class="location-dropdown" id="list-tujuan">
    @if(isset($allRoutesForDropdown))
        {{-- Melakukan hal yang sama agar semua kota muncul di tujuan --}}
        @foreach($allRoutesForDropdown->pluck('origin')->merge($allRoutesForDropdown->pluck('destination'))->unique()->sort() as $kota)
            <div class="location-item" onclick="selectLoc('input-tujuan', '{{ $kota }}')">
                <span>{{ $kota }}</span>
            </div>
        @endforeach
    @endif
</div>
=======

                <div class="location-dropdown" id="list-tujuan">

                    @if(isset($allCities))

                        @foreach($allCities as $kota)

                            <div
                                class="location-item"
                                onclick="selectLoc('input-tujuan', '{{ $kota }}')"
                            >
                                {{ $kota }}
                            </div>

                        @endforeach

                    @endif

                </div>

>>>>>>> 3de763b98cda505c4f0d91806f58cfa9ce904ed4
            </div>

            {{-- TANGGAL --}}
            <div class="input-block">

                <label>Tanggal Pergi</label>

                <div class="input-wrapper">

                    <i class="bi bi-calendar-event-fill"></i>

                    <input
                        type="date"
                        name="date"
                        value="{{ request('date') ?: date('Y-m-d') }}"
                        required
                    >

                </div>

            </div>

            <button type="submit" class="btn-search-main">
                CARI BUS
            </button>

        </div>

    </form>

</div>

<div class="container pb-5" style="margin-top: 6rem;">

    {{-- RUTE POPULER --}}
    <section class="mb-5">

        <div class="d-flex justify-content-between align-items-end flex-wrap gap-2 mb-3">

            <div>
                <div class="text-uppercase small text-muted fw-semibold">
                    Rekomendasi
                </div>

                <h4 class="fw-bold mb-0" style="color: var(--primary-navy);">
                    Rute Populer
                </h4>
            </div>

        </div>

        <div class="row g-3">

            @forelse ($routes as $route)

                <div class="col-md-6 col-lg-4">

                    <div class="card-custom h-100">

                        <div class="fw-bold fs-5 mb-2">
                            {{ $route->origin }}
                            <i class="bi bi-arrow-right mx-1"></i>
                            {{ $route->destination }}
                        </div>

                        <div class="text-muted small">
                            {{ $route->transit_points }}
                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12">
                    <div class="card-custom text-center">
                        Belum ada rute.
                    </div>
                </div>

            @endforelse

        </div>

    </section>

    {{-- JADWAL --}}
    <section class="mb-5">

        <div class="mb-3">

            <div class="text-uppercase small text-muted fw-semibold">
                Jadwal terbaru
            </div>

            <h4 class="fw-bold mb-0" style="color: var(--primary-navy);">
                Pilih Keberangkatan
            </h4>

        </div>

        <div class="row g-3">

            @forelse ($schedules as $schedule)

                <div class="col-md-6 col-lg-4">

                    <div class="card-custom h-100">

                        <div class="fw-bold fs-5 mb-2">
                            {{ $schedule->route->origin }}
                            <i class="bi bi-arrow-right mx-1"></i>
                            {{ $schedule->route->destination }}
                        </div>

                        <div class="text-muted small mb-2">
                            {{ $schedule->departure_date->format('d M Y') }}
                            •
                            {{ $schedule->departure_time }}
                        </div>

                        <div class="text-muted small mb-3">
                            {{ $schedule->bus->name }}
                        </div>

                        <div class="fw-bold text-primary fs-5 mb-3">
                            Rp {{ number_format($schedule->price, 0, ',', '.') }}
                        </div>

                        <a
                            href="{{ route('bookings.create', $schedule) }}"
                            class="btn btn-primary rounded-pill"
                        >
                            Pilih Kursi
                        </a>

                    </div>

                </div>

            @empty

                <div class="col-12">
                    <div class="card-custom text-center">
                        Belum ada jadwal.
                    </div>
                </div>

            @endforelse

        </div>

    </section>

    {{-- KEUNGGULAN --}}
    <section class="mb-5">

        <div class="mb-4">

            <h4 class="fw-bold" style="color: var(--primary-navy);">
                Mengapa Pilih PO Haryanto?
            </h4>

        </div>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="card-custom text-center h-100">
                    <i class="bi bi-shield-check fs-1 text-primary"></i>

                    <h5 class="fw-bold mt-3">
                        Aman & Terpercaya
                    </h5>

                    <p class="text-muted">
                        Pemesanan aman dengan sistem booking modern.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card-custom text-center h-100">
                    <i class="bi bi-bus-front fs-1 text-primary"></i>

                    <h5 class="fw-bold mt-3">
                        Armada Nyaman
                    </h5>

                    <p class="text-muted">
                        Bus executive dan luxury dengan fasilitas lengkap.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card-custom text-center h-100">
                    <i class="bi bi-clock-history fs-1 text-primary"></i>

                    <h5 class="fw-bold mt-3">
                        Tepat Waktu
                    </h5>

                    <p class="text-muted">
                        Jadwal keberangkatan teratur dan profesional.
                    </p>
                </div>
            </div>

        </div>

    </section>

</div>

<script>

    const initDropdown = (inputId, listId) => {

        const input = document.getElementById(inputId);
        const list = document.getElementById(listId);

        if (!input || !list) return;

        input.addEventListener('focus', () => {

            document
                .querySelectorAll('.location-dropdown')
                .forEach(d => d.style.display = 'none');

            list.style.display = 'block';

        });

        document.addEventListener('click', (e) => {

            if (!input.contains(e.target) && !list.contains(e.target)) {

                list.style.display = 'none';

            }

        });

    };

    function selectLoc(inputId, value) {

        document.getElementById(inputId).value = value;

        document
            .querySelectorAll('.location-dropdown')
            .forEach(d => d.style.display = 'none');

    }

    initDropdown('input-asal', 'list-asal');
    initDropdown('input-tujuan', 'list-tujuan');

</script>

@endsection