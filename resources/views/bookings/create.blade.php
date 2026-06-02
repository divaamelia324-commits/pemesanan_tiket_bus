@extends('layouts.app')

@section('title', 'Booking Tiket')

@push('styles')
<style>
.text-warning{
    color:#ffc107 !important;
}

.badge-facility{
    display:inline-flex;
    align-items:center;
    gap:6px;
    background:rgba(14,165,233,0.08);
    color:#0369a1;
    padding:6px 14px;
    border-radius:99px;
    font-size:0.75rem;
    font-weight:700;
    border:1px solid rgba(14,165,233,0.2);
    transition:0.2s;
}

.badge-facility:hover{
    background:rgba(14,165,233,0.15);
    transform:translateY(-1px);
}

.badge-facility i{
    color:#0ea5e9;
}


/* ========================= */
/* BUS LAYOUT 2-3 */
/* ========================= */
.bus-layout{
    --seat-size: 68px;
    --seat-gap: 12px;
    --row-gap: 18px;
    --aisle-width: 55px;
    --left-count: 2;
    --right-count: 3;
    --full-row-count: 6;
    --left-group-width: calc((var(--left-count) * var(--seat-size)) + ((var(--left-count) - 1) * var(--seat-gap)));
    --right-group-width: calc((var(--right-count) * var(--seat-size)) + ((var(--right-count) - 1) * var(--seat-gap)));
    --row-width: calc(var(--left-group-width) + var(--aisle-width) + var(--right-group-width) + (2 * var(--row-gap)));
    --full-row-width: calc((var(--full-row-count) * var(--seat-size)) + ((var(--full-row-count) - 1) * var(--seat-gap)));
    display:flex;
    flex-direction:column;
    gap:14px;
    margin-top:20px;
    align-items:center;
}

.bus-front{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:var(--row-gap);
    width:var(--row-width);
    margin:0 auto 12px;
}

.door-slot{
    width:var(--left-group-width);
    display:flex;
    align-items:center;
    justify-content:flex-start;
}

.door{
    width:var(--seat-size);
    height:var(--seat-size);
    border-radius:16px;
    border:2px dashed #94a3b8;
    background:#f8fafc;
    color:#64748b;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:26px;
}

.driver-slot{
    width:var(--right-group-width);
    display:flex;
    align-items:center;
    justify-content:flex-end;
}

.driver-seat{
    width:var(--seat-size);
    height:var(--seat-size);
    border-radius:18px;
    background:#1d4ed8;
    color:white;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:26px;
}

.bus-row{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:var(--row-gap);
    min-height:80px;
    width:var(--row-width);
}

.bus-row.full-row{
    width:var(--full-row-width);
    justify-content:center;
    gap:var(--seat-gap);
}

.seat-group{
    display:flex;
    gap:var(--seat-gap);
}

.seat-group.left{ width:var(--left-group-width); }
.seat-group.right{ width:var(--right-group-width); }
.seat-group.full{
    width:var(--full-row-width);
    justify-content:space-between;
}

.deck-label{
    width:var(--row-width);
    text-transform:uppercase;
    font-size:0.7rem;
    font-weight:800;
    letter-spacing:0.08em;
    color:#64748b;
    margin:8px 0 -4px;
}

.deck-toggle{
    width:var(--row-width);
    display:flex;
    gap:8px;
    margin-bottom:6px;
}

.deck-toggle .btn{
    padding:6px 12px;
    border-radius:999px;
    font-size:0.75rem;
    font-weight:800;
}

.toilet-block{
    width:var(--right-group-width);
    height:var(--seat-size);
    border-radius:16px;
    border:2px dashed #93c5fd;
    background:#eff6ff;
    color:#1d4ed8;
    display:flex;
    align-items:center;
    justify-content:center;
    gap:8px;
    font-weight:800;
    font-size:0.85rem;
}

.toilet-block.toilet-seat{
    width:var(--seat-size);
    height:var(--seat-size);
    font-size:0.7rem;
    padding:0 4px;
}

.door-row{
    width:var(--row-width);
}

.door-row .seat-ghost{
    width:var(--right-group-width);
    height:var(--seat-size);
}

.bus-aisle{
    width:var(--aisle-width);
}

.seat-item input{
    display:none;
}

.seat-label{
    width:var(--seat-size);
    height:var(--seat-size);
    border-radius:18px;
    background:white;
    border:2px solid #e5e7eb;
    display:flex;
    align-items:center;
    justify-content:center;
    font-weight:700;
    font-size:18px;
    cursor:pointer;
    transition:0.2s;
    color:#111827;
}

.seat-label:hover{
    background:#2563eb;
    color:white;
    transform:scale(1.05);
}

.seat-item input:checked + .seat-label{
    background:#1d4ed8;
    color:white;
    border-color:#1d4ed8;
    transform:scale(1.05);
}

.seat-label.booked{
    background:#f3f4f6;
    color:#9ca3af;
    cursor:not-allowed;
    border-color:#e5e7eb;
}

@media(max-width:768px){
    .bus-layout{
        --seat-size: 52px;
        --seat-gap: 8px;
        --row-gap: 12px;
        --aisle-width: 20px;
    }

    .seat-label{
        font-size:15px;
    }
}
</style>
@endpush

@section('content')

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

<div class="mb-4">
    <div class="text-uppercase small text-muted fw-semibold">
        Booking
    </div>

    <h1 class="h4 fw-bold mb-2">
        Pilih kursi & isi data penumpang
    </h1>

    <div class="surface p-3 mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <div class="fw-bold text-dark mb-1">
                    {{ $schedule->route->origin }}
                    <i class="bi bi-arrow-right"></i>
                    {{ $schedule->route->destination }}
                </div>

                <div class="text-muted small">
                    {{ $schedule->departure_date->format('d M Y') }}
                    •
                    {{ \Carbon\Carbon::parse($schedule->departure_time)->format('H:i') }}
                    •

                    <span class="text-dark fw-semibold">
                        {{ $schedule->bus->name }}
                    </span>

                    <span class="ms-2 text-warning">
                        <i class="bi bi-star-fill"></i>
                        {{ $schedule->bus->rating ?? '5.0' }}
                    </span>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2 justify-content-md-end">
                @if($schedule->bus->facilities)
                    @foreach(explode(',', $schedule->bus->facilities) as $fasil)
                        @php
                            $f = strtolower(trim($fasil));
                            $icon = 'bi-check2-circle';

                            if(str_contains($f, 'ac')) $icon = 'bi-snow';
                            if(str_contains($f, 'wifi')) $icon = 'bi-wifi';
                            if(str_contains($f, 'charger')) $icon = 'bi-usb-plug';
                            if(str_contains($f, 'seat')) $icon = 'bi-chair';
                            if(str_contains($f, 'tv')) $icon = 'bi-tv';
                            if(str_contains($f, 'makan')) $icon = 'bi-cup-hot';
                        @endphp

                        <span class="badge-facility">
                            <i class="bi {{ $icon }}"></i>
                            {{ trim($fasil) }}
                        </span>
                    @endforeach
                @endif
            </div>
        </div>
    </div>

    <div class="stepper step-2 mt-3">
        <span class="step completed">
            <span class="step-index">1</span>
            <span class="step-label">Cari</span>
        </span>
        <span class="step active">
            <span class="step-index">2</span>
            <span class="step-label">Booking</span>
        </span>
        <span class="step">
            <span class="step-index">3</span>
            <span class="step-label">Bayar</span>
        </span>
        <span class="step">
            <span class="step-index">4</span>
            <span class="step-label">E-ticket</span>
        </span>
    </div>
</div>

<div class="row g-4">
    {{-- SISI KIRI: DENAH KURSI BUS --}}
    <div class="col-lg-7">
        <div class="surface p-4 p-lg-5">
            <div class="mb-3">
                <div class="text-uppercase small text-muted fw-semibold">
                    Pilih kursi
                </div>
                <div class="fw-bold">
                    Klik kursi-kursi yang masih tersedia
                </div>
                <div class="text-muted small">
                    Harga per kursi:
                    <span class="fw-semibold text-primary">
                        Rp {{ number_format($schedule->price, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            @php
                $seats = $schedule->seatsWithStatus->values();
                $totalSeats = $seats->count();
                $classType = strtolower($schedule->bus->class_type ?? '');
                $layoutType = match ($classType) {
                    'super executive' => '2-1',
                    'executive' => '2-2',
                    'sleeper' => '1-1',
                    'vip' => ($schedule->bus->seat_capacity > 34 ? '2-3' : '2-2'),
                    default => '2-2',
                };
                $layoutMap = [
                    '2-3' => [2, 3],
                    '2-2' => [2, 2],
                    '2-1' => [2, 1],
                    '1-1' => [1, 1],
                ];
                [$leftCount, $rightCount] = $layoutMap[$layoutType] ?? [2, 2];
                $rowSize = $leftCount + $rightCount;
                $hasToilet = str_contains(strtolower($schedule->bus->facilities ?? ''), 'toilet');
                $useToiletBlock = $hasToilet && $layoutType === '2-3';
                $fullRowCount = $layoutType === '2-3' ? 6 : $rowSize;
                $simpleRows = $layoutType === '2-3' ? collect() : $seats->chunk($rowSize);
                $deckSplitIndex = $layoutType === '1-1' ? (int) ceil($simpleRows->count() / 2) : null;
            @endphp

            <div class="bus-layout" style="--left-count: {{ $leftCount }}; --right-count: {{ $rightCount }}; --full-row-count: {{ $fullRowCount }};">

                {{-- PINTU DEPAN + KEMUDI SUPIR --}}
                <div class="bus-front" data-deck="deck-1">
                    <div class="door-slot">
                        <div class="door door-front" title="Pintu depan">
                            <i class="bi bi-door-open"></i>
                        </div>
                    </div>
                    <div class="bus-aisle"></div>
                    <div class="driver-slot">
                        <div class="driver-seat" title="Kursi supir">
                            <i class="bi bi-steering-wheel"></i>
                        </div>
                    </div>
                </div>

                @if($layoutType === '1-1')
                    <div class="deck-toggle">
                        <button type="button" class="btn btn-brand btn-sm" data-deck-toggle="deck-1">Deck 1</button>
                        <button type="button" class="btn btn-ghost btn-sm" data-deck-toggle="deck-2">Deck 2</button>
                    </div>
                @endif

                @if($layoutType === '2-3')
                    @php
                        $lastRowCount = min($useToiletBlock ? 3 : 6, $totalSeats);
                        $remainingAfterLast = $totalSeats - $lastRowCount;
                        $doorRowCount = min(3, $remainingAfterLast);
                        $normalSeatsCount = max(0, $totalSeats - $lastRowCount - $doorRowCount);
                        $normalRows = $seats->take($normalSeatsCount)->chunk(5);
                        $doorRowSeats = $seats->slice($normalSeatsCount, $doorRowCount);
                        $lastRowSeats = $seats->slice($normalSeatsCount + $doorRowCount, $lastRowCount);
                    @endphp

                    @foreach ($normalRows as $row)
                        <div class="bus-row">
                            <div class="seat-group left">
                                @foreach ($row->take(2) as $seat)
                                    @php
                                        $occupied = in_array($seat->status, ['reserved', 'booked']);
                                    @endphp
                                    <div class="seat-item">
                                        @if(!$occupied)
                                            <input
                                                type="checkbox"
                                                form="booking-form"
                                                id="seat-{{ $seat->id }}"
                                                name="seat_ids[]"
                                                value="{{ $seat->id }}"
                                            >
                                            <label for="seat-{{ $seat->id }}" class="seat-label">
                                                {{ $seat->seat_number }}
                                            </label>
                                        @else
                                            <label class="seat-label booked">
                                                {{ $seat->seat_number }}
                                            </label>
                                        @endif
                                    </div>
                                @endforeach
                            </div>

                            <div class="bus-aisle"></div>

                            <div class="seat-group right">
                                @foreach ($row->slice(2,3) as $seat)
                                    @php
                                        $occupied = in_array($seat->status, ['reserved', 'booked']);
                                    @endphp
                                    <div class="seat-item">
                                        @if(!$occupied)
                                            <input
                                                type="checkbox"
                                                form="booking-form"
                                                id="seat-{{ $seat->id }}"
                                                name="seat_ids[]"
                                                value="{{ $seat->id }}"
                                            >
                                            <label for="seat-{{ $seat->id }}" class="seat-label">
                                                {{ $seat->seat_number }}
                                            </label>
                                        @else
                                            <label class="seat-label booked">
                                                {{ $seat->seat_number }}
                                            </label>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach

                    @if($doorRowSeats->isNotEmpty())
                        <div class="bus-row door-row">
                            <div class="door-slot">
                                <div class="door door-rear" title="Pintu belakang">
                                    <i class="bi bi-door-open"></i>
                                </div>
                            </div>
                            <div class="bus-aisle"></div>
                            <div class="seat-group right">
                                @foreach ($doorRowSeats as $seat)
                                    @php
                                        $occupied = in_array($seat->status, ['reserved', 'booked']);
                                    @endphp
                                    <div class="seat-item">
                                        @if(!$occupied)
                                            <input
                                                type="checkbox"
                                                form="booking-form"
                                                id="seat-{{ $seat->id }}"
                                                name="seat_ids[]"
                                                value="{{ $seat->id }}"
                                            >
                                            <label for="seat-{{ $seat->id }}" class="seat-label">
                                                {{ $seat->seat_number }}
                                            </label>
                                        @else
                                            <label class="seat-label booked">
                                                {{ $seat->seat_number }}
                                            </label>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if($lastRowSeats->isNotEmpty())
                        @if($useToiletBlock)
                            <div class="bus-row full-row">
                                <div class="toilet-block" title="Toilet">
                                    <i class="bi bi-droplet-half"></i> Toilet
                                </div>
                                <div class="seat-group right">
                                    @foreach ($lastRowSeats as $seat)
                                        @php
                                            $occupied = in_array($seat->status, ['reserved', 'booked']);
                                        @endphp
                                        <div class="seat-item">
                                            @if(!$occupied)
                                                <input
                                                    type="checkbox"
                                                    form="booking-form"
                                                    id="seat-{{ $seat->id }}"
                                                    name="seat_ids[]"
                                                    value="{{ $seat->id }}"
                                                >
                                                <label for="seat-{{ $seat->id }}" class="seat-label">
                                                    {{ $seat->seat_number }}
                                                </label>
                                            @else
                                                <label class="seat-label booked">
                                                    {{ $seat->seat_number }}
                                                </label>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <div class="bus-row full-row">
                                <div class="seat-group full">
                                    @foreach ($lastRowSeats as $seat)
                                        @php
                                            $occupied = in_array($seat->status, ['reserved', 'booked']);
                                        @endphp
                                        <div class="seat-item">
                                            @if(!$occupied)
                                                <input
                                                    type="checkbox"
                                                    form="booking-form"
                                                    id="seat-{{ $seat->id }}"
                                                    name="seat_ids[]"
                                                    value="{{ $seat->id }}"
                                                >
                                                <label for="seat-{{ $seat->id }}" class="seat-label">
                                                    {{ $seat->seat_number }}
                                                </label>
                                            @else
                                                <label class="seat-label booked">
                                                    {{ $seat->seat_number }}
                                                </label>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    @endif
                @else
                    @if($layoutType === '1-1')
                        @php
                            $seatMap = $seats->keyBy(fn ($seat) => (int) $seat->seat_number);
                            $maxSeatNumber = $seatMap->keys()->max() ?? 0;
                            $deck1Numbers = collect(range(1, min(11, $maxSeatNumber)))->reject(fn ($num) => $num === 11);
                            $deck2Numbers = collect(range(12, $maxSeatNumber));
                            foreach ([10, 11] as $seatNo) {
                                if ($seatMap->has($seatNo)) {
                                    $deck2Numbers = $deck2Numbers->push($seatNo);
                                }
                            }
                            $deck2Numbers = $deck2Numbers->unique()->sort()->values();
                            $deck1Rows = $deck1Numbers->chunk($rowSize);
                            $deck2Rows = $deck2Numbers->chunk($rowSize);
                        @endphp

                        @foreach ($deck1Rows as $row)
                            <div class="bus-row" data-deck="deck-1" style="display: flex;">
                                <div class="seat-group left">
                                    @foreach ($row->take($leftCount) as $seatNumber)
                                        @if((int) $seatNumber === 10)
                                            <div class="toilet-block toilet-seat" title="Toilet">
                                                <i class="bi bi-droplet-half"></i> Toilet
                                            </div>
                                        @else
                                            @php
                                                $seat = $seatMap->get((int) $seatNumber);
                                                $occupied = $seat ? in_array($seat->status, ['reserved', 'booked']) : false;
                                            @endphp
                                            <div class="seat-item">
                                                @if($seat && !$occupied)
                                                    <input
                                                        type="checkbox"
                                                        form="booking-form"
                                                        id="seat-{{ $seat->id }}"
                                                        name="seat_ids[]"
                                                        value="{{ $seat->id }}"
                                                    >
                                                    <label for="seat-{{ $seat->id }}" class="seat-label">
                                                        {{ $seat->seat_number }}
                                                    </label>
                                                @elseif($seat)
                                                    <label class="seat-label booked">
                                                        {{ $seat->seat_number }}
                                                    </label>
                                                @else
                                                    <div class="seat-label booked"></div>
                                                @endif
                                            </div>
                                        @endif
                                    @endforeach
                                </div>

                                <div class="bus-aisle"></div>

                                <div class="seat-group right">
                                    @foreach ($row->slice($leftCount, $rightCount) as $seatNumber)
                                        @if((int) $seatNumber === 10)
                                            <div class="toilet-block toilet-seat" title="Toilet">
                                                <i class="bi bi-droplet-half"></i> Toilet
                                            </div>
                                        @else
                                            @php
                                                $seat = $seatMap->get((int) $seatNumber);
                                                $occupied = $seat ? in_array($seat->status, ['reserved', 'booked']) : false;
                                            @endphp
                                            <div class="seat-item">
                                                @if($seat && !$occupied)
                                                    <input
                                                        type="checkbox"
                                                        form="booking-form"
                                                        id="seat-{{ $seat->id }}"
                                                        name="seat_ids[]"
                                                        value="{{ $seat->id }}"
                                                    >
                                                    <label for="seat-{{ $seat->id }}" class="seat-label">
                                                        {{ $seat->seat_number }}
                                                    </label>
                                                @elseif($seat)
                                                    <label class="seat-label booked">
                                                        {{ $seat->seat_number }}
                                                    </label>
                                                @else
                                                    <div class="seat-label booked"></div>
                                                @endif
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        @endforeach

                        @foreach ($deck2Rows as $row)
                            <div class="bus-row" data-deck="deck-2" style="display: none;">
                                <div class="seat-group left">
                                    @foreach ($row->take($leftCount) as $seatNumber)
                                        @php
                                            $seat = $seatMap->get((int) $seatNumber);
                                            $occupied = $seat ? in_array($seat->status, ['reserved', 'booked']) : false;
                                        @endphp
                                        <div class="seat-item">
                                            @if($seat && !$occupied)
                                                <input
                                                    type="checkbox"
                                                    form="booking-form"
                                                    id="seat-{{ $seat->id }}"
                                                    name="seat_ids[]"
                                                    value="{{ $seat->id }}"
                                                >
                                                <label for="seat-{{ $seat->id }}" class="seat-label">
                                                    {{ $seat->seat_number }}
                                                </label>
                                            @elseif($seat)
                                                <label class="seat-label booked">
                                                    {{ $seat->seat_number }}
                                                </label>
                                            @else
                                                <div class="seat-label booked"></div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>

                                <div class="bus-aisle"></div>

                                <div class="seat-group right">
                                    @foreach ($row->slice($leftCount, $rightCount) as $seatNumber)
                                        @php
                                            $seat = $seatMap->get((int) $seatNumber);
                                            $occupied = $seat ? in_array($seat->status, ['reserved', 'booked']) : false;
                                        @endphp
                                        <div class="seat-item">
                                            @if($seat && !$occupied)
                                                <input
                                                    type="checkbox"
                                                    form="booking-form"
                                                    id="seat-{{ $seat->id }}"
                                                    name="seat_ids[]"
                                                    value="{{ $seat->id }}"
                                                >
                                                <label for="seat-{{ $seat->id }}" class="seat-label">
                                                    {{ $seat->seat_number }}
                                                </label>
                                            @elseif($seat)
                                                <label class="seat-label booked">
                                                    {{ $seat->seat_number }}
                                                </label>
                                            @else
                                                <div class="seat-label booked"></div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    @else
                        @foreach ($simpleRows as $row)
                            <div class="bus-row">
                                <div class="seat-group left">
                                    @foreach ($row->take($leftCount) as $seat)
                                        @php
                                            $occupied = in_array($seat->status, ['reserved', 'booked']);
                                        @endphp
                                        <div class="seat-item">
                                            @if(!$occupied)
                                                <input
                                                    type="checkbox"
                                                    form="booking-form"
                                                    id="seat-{{ $seat->id }}"
                                                    name="seat_ids[]"
                                                    value="{{ $seat->id }}"
                                                >
                                                <label for="seat-{{ $seat->id }}" class="seat-label">
                                                    {{ $seat->seat_number }}
                                                </label>
                                            @else
                                                <label class="seat-label booked">
                                                    {{ $seat->seat_number }}
                                                </label>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>

                                <div class="bus-aisle"></div>

                                <div class="seat-group right">
                                    @foreach ($row->slice($leftCount, $rightCount) as $seat)
                                        @php
                                            $occupied = in_array($seat->status, ['reserved', 'booked']);
                                        @endphp
                                        <div class="seat-item">
                                            @if(!$occupied)
                                                <input
                                                    type="checkbox"
                                                    form="booking-form"
                                                    id="seat-{{ $seat->id }}"
                                                    name="seat_ids[]"
                                                    value="{{ $seat->id }}"
                                                >
                                                <label for="seat-{{ $seat->id }}" class="seat-label">
                                                    {{ $seat->seat_number }}
                                                </label>
                                            @else
                                                <label class="seat-label booked">
                                                    {{ $seat->seat_number }}
                                                </label>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    @endif
                @endif
            </div>

            <div class="d-flex flex-wrap gap-2 small mt-4">
                <span class="pill pill-success"><i class="bi bi-check-circle"></i> Tersedia</span>
                <span class="pill pill-muted"><i class="bi bi-x-circle"></i> Tidak tersedia</span>
                <span class="pill pill-soft"><i class="bi bi-info-circle"></i> Bisa memilih lebih dari 1 kursi</span>
            </div>
        </div>
    </div>

    {{-- SISI KANAN: FORM DATA PENUMPANG & METODE BAYAR --}}
    <div class="col-lg-5">
        <div class="surface p-4 p-lg-5">
            <form
                id="booking-form"
                method="POST"
                action="{{ route('bookings.store', $schedule) }}"
                class="row g-3"
            >
                @csrf

                <div class="col-12">
                    <div class="text-uppercase small text-muted fw-semibold">
                        Data Pemesan Utama
                    </div>
                    <h2 class="h5 fw-bold mb-0">
                        Isi kontak penanggung jawab
                    </h2>
                </div>

                <div class="col-12">
                    <label class="form-label">No. HP Pemesan</label>
                    <input
                        type="text"
                        name="passenger_phone"
                        class="form-control"
                        value="{{ old('passenger_phone', auth()->user()->phone ?? '') }}"
                        required
                    >
                </div>

                <div class="col-12">
                    <label class="form-label">Email Pemesan</label>
                    <input
                        type="email"
                        name="passenger_email"
                        class="form-control"
                        value="{{ old('passenger_email', auth()->user()->email ?? '') }}"
                        required
                    >
                </div>

                <div class="col-12">
                    <button
                        type="button"
                        id="fill-user-to-first-seat"
                        class="btn btn-warning w-100 fw-semibold d-none"
                    >
                        Tambahkan sebagai Penumpang
                    </button>
                </div>

                {{-- DATA INTERAKTIF NAMA PENUMPANG SESUAI KURSI --}}
                <div class="col-12 mt-4">
                    <div class="text-uppercase small text-muted fw-semibold mb-2">
                        Daftar Penumpang per Kursi
                    </div>

                    <div id="passenger-names-container" class="d-flex flex-column gap-3">
                        <div class="alert alert-warning small py-2 mb-0" id="empty-seat-alert">
                            <i class="bi bi-info-circle me-1"></i> Silakan pilih kursi terlebih dahulu untuk mengisi data penumpang.
                        </div>
                    </div>
                </div>

                <div class="col-12 mt-3">
                    <label class="form-label">Catatan Tambahan (Opsional)</label>
                    <textarea
                        name="notes"
                        class="form-control"
                        rows="2"
                    >{{ old('notes') }}</textarea>
                </div>

                <div class="col-12">
                    <label class="form-label">Metode pembayaran</label>
                    <select
                        name="payment_method"
                        class="form-select"
                        required
                    >
                        <option value="bank_transfer">Transfer Bank</option>
                        <option value="qris">QRIS</option>
                    </select>
                </div>

                <div class="col-12 d-grid gap-2 mt-4">
                    <button class="btn btn-brand btn-lg" type="submit">
                        <i class="bi bi-check2-circle me-1"></i>
                        Lanjut ke Pembayaran
                    </button>

                    <a href="{{ route('search') }}" class="btn btn-ghost">
                        <i class="bi bi-arrow-left me-1"></i>
                        Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const deckButtons = document.querySelectorAll('[data-deck-toggle]');
        if (deckButtons.length) {
            deckButtons.forEach((btn) => {
                btn.addEventListener('click', () => {
                    const target = btn.getAttribute('data-deck-toggle');
                    document.querySelectorAll('[data-deck]').forEach((row) => {
                        row.style.display = row.getAttribute('data-deck') === target ? 'flex' : 'none';
                    });
                    deckButtons.forEach((other) => other.classList.toggle('btn-brand', other === btn));
                    deckButtons.forEach((other) => other.classList.toggle('btn-ghost', other !== btn));
                });
            });
        }

        const checkboxes = document.querySelectorAll('.seat-item input[type="checkbox"]');
        const container = document.getElementById('passenger-names-container');
        const alertEmpty = document.getElementById('empty-seat-alert');
        const phoneInput = document.querySelector('input[name="passenger_phone"]');
        const currentUserName = @json(auth()->user()->name ?? '');
        const currentUserPhone = @json(auth()->user()->phone ?? '');
        const fillUserButton = document.getElementById('fill-user-to-first-seat');

        if (phoneInput && !phoneInput.value && currentUserPhone) {
            phoneInput.value = currentUserPhone;
        }

        checkboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function () {
                const seatLabel = document.querySelector(`label[for="${this.id}"]`).textContent.trim();
                const seatId = this.value;

                if (this.checked) {
                    if(alertEmpty) alertEmpty.style.display = 'none';
                    if (fillUserButton) fillUserButton.classList.remove('d-none');

                    // Membuat input nama dinamis berpasangan dengan ID kursi
                    const inputGroup = document.createElement('div');
                    inputGroup.className = 'passenger-input-group p-3 border rounded-3 bg-light';
                    inputGroup.id = `passenger-group-${seatId}`;

                    inputGroup.innerHTML = `
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="badge bg-dark">Kursi ${seatLabel}</span>
                        </div>
                        <input
                            type="text"
                            name="passenger_names[${seatId}]"
                            class="form-control"
                            placeholder="Nama penumpang untuk kursi ${seatLabel}"
                            required
                        >
                    `;
                    container.appendChild(inputGroup);
                } else {
                    const groupToRemove = document.getElementById(`passenger-group-${seatId}`);
                    if (groupToRemove) {
                        groupToRemove.remove();
                    }

                    const checkedCount = document.querySelectorAll('.seat-item input[type="checkbox"]:checked').length;
                    if (checkedCount === 0 && alertEmpty) {
                        alertEmpty.style.display = 'block';
                    }
                    if (checkedCount === 0 && fillUserButton) {
                        fillUserButton.classList.add('d-none');
                    }
                }
            });
        });

        if (fillUserButton) {
            fillUserButton.addEventListener('click', function () {
                if (!currentUserName) {
                    alert('Nama akun belum tersedia di profil.');
                    return;
                }

                const firstChecked = document.querySelector('.seat-item input[type="checkbox"]:checked');
                if (!firstChecked) {
                    alert('Pilih kursi terlebih dahulu.');
                    return;
                }

                const seatId = firstChecked.value;
                const nameInput = document.querySelector(`input[name="passenger_names[${seatId}]"]`);
                if (!nameInput) {
                    alert('Pilih kursi terlebih dahulu.');
                    return;
                }

                nameInput.value = currentUserName;
                nameInput.focus();
            });
        }
    });
</script>
@endpush
