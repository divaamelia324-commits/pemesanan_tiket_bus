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

.stepper .step.active{
    color:#0d6efd;
    font-weight:bold;
}

/* ========================= */
/* BUS LAYOUT 2-3 */
/* ========================= */
.bus-layout{
    display:flex;
    flex-direction:column;
    gap:14px;
    margin-top:20px;
}

.driver-wrapper{
    display:flex;
    justify-content:flex-end;
    margin-bottom:10px;
}

.driver-seat{
    width:70px;
    height:70px;
    border-radius:18px;
    background:#1d4ed8;
    color:white;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:28px;
}

.bus-row{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:18px;
    min-height:80px;
}

.seat-group{
    display:flex;
    gap:12px;
}

.bus-aisle{
    width:55px;
}

.seat-item input{
    display:none;
}

.seat-label{
    width:68px;
    height:68px;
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
    .seat-label{
        width:52px;
        height:52px;
        font-size:15px;
    }

    .bus-aisle{
        width:20px;
    }

    .seat-group{
        gap:8px;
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
                    {{ $schedule->departure_time }}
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

    <div class="stepper mt-3">
        <span class="step"><i class="bi bi-1-circle"></i> Cari</span>
        <span class="step active"><i class="bi bi-2-circle"></i> Booking</span>
        <span class="step"><i class="bi bi-3-circle"></i> Bayar</span>
        <span class="step"><i class="bi bi-4-circle"></i> E-ticket</span>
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

            <div class="bus-layout">
                {{-- KEMUDI SUPIR --}}
                <div class="driver-wrapper">
                    <div class="driver-seat">
                        <i class="bi bi-steering-wheel"></i>
                    </div>
                </div>

                {{-- LOOPING DETECT DENAH KURSI --}}
                @foreach ($schedule->seats->values()->chunk(5) as $row)
                    <div class="bus-row">
                        {{-- KIRI 2 KURSI --}}
                        <div class="seat-group">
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

                        {{-- LORONG JALAN --}}
                        <div class="bus-aisle"></div>

                        {{-- KANAN 3 KURSI --}}
                        <div class="seat-group">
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
                        value="{{ old('passenger_phone') }}"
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
        const checkboxes = document.querySelectorAll('.seat-item input[type="checkbox"]');
        const container = document.getElementById('passenger-names-container');
        const alertEmpty = document.getElementById('empty-seat-alert');

        checkboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function () {
                const seatLabel = document.querySelector(`label[for="${this.id}"]`).textContent.trim();
                const seatId = this.value;

                if (this.checked) {
                    if(alertEmpty) alertEmpty.style.display = 'none';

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
                }
            });
        });
    });
</script>
@endpush
