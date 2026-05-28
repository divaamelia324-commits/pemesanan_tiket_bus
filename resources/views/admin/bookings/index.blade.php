@extends('layouts.admin')

@section('title', 'Data Booking')

@section('content')
    @php
        $isPrint = (bool) request('print');
    @endphp

    <div class="d-none d-print-block mb-3">
        <div class="fw-bold fs-4">Laporan Data Booking Tiket</div>
        <div class="text-muted small">Dicetak pada: {{ now()->locale('id')->isoFormat('D MMMM YYYY H:i') }}</div>
    </div>

    <div class="admin-hero mb-4 no-print">
        <div class="p-4 p-lg-5">
            <div class="row align-items-center g-3">
                <div class="col-lg-8">
                    <div class="admin-hero-kicker"><i class="bi bi-journal-text"></i> Booking</div>
                    <h1 class="admin-hero-title display-6">Data Booking</h1>
                    <p class="admin-hero-sub">Monitoring reservasi dan status pembayaran tiket penumpang.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <div class="d-inline-flex flex-wrap gap-2 justify-content-lg-end">
                        <a class="btn btn-light btn-lg px-4" href="{{ request()->fullUrlWithQuery(['print' => 1]) }}">
                            <i class="bi bi-printer me-2"></i>Cetak Sesuai Filter
                        </a>
                        <a class="btn btn-ghost btn-lg px-4" href="{{ route('admin.bookings.index', ['print' => 1]) }}">
                            Cetak Semua
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="admin-card p-4 p-lg-5 mb-4 no-print">
        <form method="GET" action="{{ route('admin.bookings.index') }}" class="admin-filter row g-3 align-items-end">
            <div class="col-12 col-lg-5">
                <label class="form-label">Pencarian</label>
                <input type="text" name="q" class="form-control" placeholder="Cari kode booking / nama / telepon / email..." value="{{ old('q', $filters['q'] ?? '') }}">
            </div>
            <div class="col-6 col-lg-2">
                <label class="form-label">Tanggal dari</label>
                <input type="date" name="date_from" class="form-control" value="{{ old('date_from', $filters['date_from'] ?? '') }}">
            </div>
            <div class="col-6 col-lg-2">
                <label class="form-label">Tanggal sampai</label>
                <input type="date" name="date_to" class="form-control" value="{{ old('date_to', $filters['date_to'] ?? '') }}">
            </div>
            <div class="col-12 col-lg-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua</option>
                    <option value="pending" @selected(($filters['status'] ?? '') === 'pending')>MENUNGGU</option>
                    <option value="confirmed" @selected(($filters['status'] ?? '') === 'confirmed')>LUNAS</option>
                    <option value="cancelled" @selected(($filters['status'] ?? '') === 'cancelled')>DIBATALKAN</option>
                </select>
            </div>
            <div class="col-12 admin-filter-actions justify-content-lg-end">
                <button class="btn btn-brand" type="submit"><i class="bi bi-search me-2"></i>Terapkan</button>
                <a class="btn btn-ghost" href="{{ route('admin.bookings.index') }}">Atur Ulang</a>
            </div>
        </form>
    </div>

    <div class="admin-card p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Kode</th>
                        <th>Tanggal Booking</th>
                        <th>Penumpang</th>
                        <th>Rute & Kursi</th>
                        <th class="text-center">Status</th>
                        @unless($isPrint)
                            <th class="text-center pe-4 no-print" style="width: 1%;">Aksi</th>
                        @endunless
                    </tr>
                </thead>
                <tbody>
                    @foreach ($bookings as $booking)
                        <tr>
                            <td class="ps-4">
                                <span class="badge bg-primary bg-opacity-10 text-primary fw-bold">#{{ $booking->booking_code }}</span>
                            </td>
                            <td>
                                <div class="fw-bold">{{ $booking->created_at->locale('id')->isoFormat('D MMM YYYY') }}</div>
                                <div class="text-muted small">{{ $booking->created_at->format('H:i') }}</div>
                            </td>
                            <td>
                                <div class="fw-bold">{{ $booking->passenger_name }}</div>
                                <div class="text-muted small">ID Tiket: {{ $booking->id }}</div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="small fw-semibold text-dark">{{ $booking->schedule->route->origin }}</span>
                                    <i class="bi bi-arrow-right-short text-muted small"></i>
                                    <span class="small fw-semibold text-dark">{{ $booking->schedule->route->destination }}</span>
                                </div>
                                @php
                                    $seatNumbers = $booking->details->pluck('seat.seat_number')->join(', ');
                                @endphp
                                <div class="badge text-bg-light border small mt-1">Kursi {{ $seatNumbers ?: '-' }}</div>
                            </td>
                            <td class="text-center">
                                @php
                                    $statusMapping = [
                                        'pending'   => ['bg' => 'bg-warning text-dark', 'label' => 'MENUNGGU', 'icon' => 'bi-clock-history'],
                                        'confirmed' => ['bg' => 'bg-success text-white', 'label' => 'LUNAS', 'icon' => 'bi-check2-circle'],
                                        'cancelled' => ['bg' => 'bg-danger text-white', 'label' => 'DIBATALKAN', 'icon' => 'bi-x-circle'],
                                    ];
                                    
                                    $currentStatus = $statusMapping[$booking->status] ?? ['bg' => 'bg-secondary text-white', 'label' => strtoupper($booking->status), 'icon' => ''];
                                @endphp

                                <span class="badge {{ $currentStatus['bg'] }} px-3 py-2 shadow-sm">
                                    @if($currentStatus['icon'])
                                        <i class="bi {{ $currentStatus['icon'] }} me-1"></i>
                                    @endif
                                    {{ $currentStatus['label'] }}
                                </span>
                            </td>
                            @unless($isPrint)
                                <td class="text-center pe-4 no-print">
                                    <div class="d-inline-flex align-items-center justify-content-center">
                                        <a href="{{ route('admin.bookings.show', $booking) }}" class="btn btn-sm btn-ghost">
                                            <i class="bi bi-eye"></i> Detail
                                        </a>
                                    </div>
                                </td>
                            @endunless
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @if($isPrint)
        @push('scripts')
        <script>
            window.addEventListener('load', function () {
                window.print();
            });
        </script>
        @endpush
    @endif
@endsection