@extends('layouts.app')

@section('title', 'Hasil Pencarian Tiket')

@section('content')
    <div class="d-flex justify-content-between align-items-end flex-wrap gap-2 mb-4">
        <div>
            <div class="text-uppercase small text-muted fw-semibold">Pencarian</div>
            <h1 class="h4 fw-bold mb-1">Jadwal tersedia</h1>
            <div class="text-muted small">
                Filter:
                <span class="fw-semibold">{{ $filters['origin'] ?? 'semua asal' }}</span> →
                <span class="fw-semibold">{{ $filters['destination'] ?? 'semua tujuan' }}</span>
                • <span class="fw-semibold">{{ $filters['date'] ?? 'semua tanggal' }}</span>
            </div>
        </div>
        <a href="{{ route('home') }}" class="btn btn-ghost btn-sm"><i class="bi bi-house-door me-1"></i> Beranda</a>
    </div>

    <div class="surface p-4 p-lg-5 mb-4">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
            <div>
                <div class="text-uppercase small text-muted fw-semibold">Ubah filter</div>
                <div class="fw-bold">Cari jadwal lain</div>
            </div>
        </div>

        <form action="{{ route('search') }}" method="GET" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Kota asal</label>
                <input type="text" name="origin" class="form-control" placeholder="Surabaya" value="{{ old('origin', $filters['origin'] ?? '') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Tujuan</label>
                <input type="text" name="destination" class="form-control" placeholder="Denpasar" value="{{ old('destination', $filters['destination'] ?? '') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Tanggal</label>
                <input type="date" name="date" class="form-control" value="{{ old('date', $filters['date'] ?? '') }}">
            </div>
            <div class="col-12 d-grid d-md-flex gap-2">
                <button class="btn btn-brand"><i class="bi bi-search me-1"></i> Cari</button>
                <a href="{{ route('search') }}" class="btn btn-ghost"><i class="bi bi-x-circle me-1"></i> Reset</a>
            </div>
        </form>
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
    <div class="surface p-4 h-100 d-flex flex-column rounded-4 shadow-sm border-0">
        {{-- Bagian Atas: Tanggal & Sisa Kursi --}}
        <div class="d-flex justify-content-between align-items-start mb-3">
            <span class="pill pill-soft small">
                <i class="bi bi-calendar-event text-primary"></i> {{ $schedule->departure_date->format('d M Y') }}
            </span>
            <span class="pill {{ $availableSeats > 0 ? 'pill-success' : 'pill-muted' }} small">
                <i class="bi bi-grid-3x3-gap-fill"></i> {{ $availableSeats }} kursi
            </span>
        </div>

        {{-- Rute Perjalanan --}}
        <div class="h5 fw-bold mb-1 text-dark">
            {{ $schedule->route->origin }} <i class="bi bi-arrow-right text-muted mx-1"></i> {{ $schedule->route->destination }}
        </div>
        
        {{-- Info Bus & RATING --}}
        <div class="text-muted small mb-2">
            <i class="bi bi-bus-front"></i> {{ $schedule->bus->name }} &bull; 
            <span class="text-warning fw-bold">
                <i class="bi bi-star-fill"></i> {{ $schedule->bus->rating ?? '5.0' }}
            </span>
        </div>

        <div class="text-muted" style="font-size: 0.75rem;">
            {{ $schedule->bus->seat_capacity }} kursi • Konfigurasi {{ $seatConfig }}
        </div>
        
        {{-- Waktu Keberangkatan --}}
        <div class="text-muted small mb-3">
             <i class="bi bi-clock"></i> {{ \Carbon\Carbon::parse($schedule->departure_time)->format('H:i') }}{{ $schedule->arrival_time ? ' - '.\Carbon\Carbon::parse($schedule->arrival_time)->format('H:i') : ' WIB' }}
        </div>

        {{-- FASILITAS (Otomatis Icon) --}}
        <div class="d-flex flex-wrap gap-1 mb-4">
            @if($schedule->bus->facilities)
                @foreach(array_slice(explode(',', $schedule->bus->facilities), 0, 3) as $fasil)
                    @php 
                        $f = strtolower(trim($fasil));
                        $icon = 'bi-check2'; 
                        if(str_contains($f, 'ac')) $icon = 'bi-snow';
                        if(str_contains($f, 'wifi')) $icon = 'bi-wifi';
                        if(str_contains($f, 'charger')) $icon = 'bi-usb-plug';
                        if(str_contains($f, 'reclining')) $icon = 'bi-sliders';
                    @endphp
                    <span class="badge bg-primary-subtle text-primary border-0 fw-medium" style="font-size: 0.65rem; padding: 4px 8px;">
                        <i class="bi {{ $icon }} me-1"></i> {{ trim($fasil) }}
                    </span>
                @endforeach
            @endif
        </div>

        {{-- Transit Points (Jika Ada) --}}
        @if ($schedule->route->transit_points)
            <div class="text-muted mb-4" style="font-size: 0.75rem;">
                <i class="bi bi-info-circle me-1"></i> {{ $schedule->route->transit_points }}
            </div>
        @endif

        {{-- Harga & Tombol --}}
        <div class="d-flex justify-content-between align-items-end mt-auto pt-3 border-top">
            <div>
                <div class="text-muted" style="font-size: 0.7rem;">Harga Tiket</div>
                <div class="fw-bold text-primary fs-5">Rp {{ number_format($schedule->price, 0, ',', '.') }}</div>
            </div>
            <a href="{{ route('bookings.create', $schedule) }}" class="btn btn-brand {{ $availableSeats > 0 ? '' : 'disabled' }} rounded-pill px-4 shadow-sm">
                Pilih kursi
            </a>
        </div>
    </div>
</div>
        @empty
            <div class="col-12">
                <div class="surface p-5 text-center text-muted">Tidak ada jadwal yang cocok dengan pencarian Anda.</div>
            </div>
        @endforelse
    </div>
@endsection