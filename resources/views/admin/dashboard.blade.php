@extends('layouts.admin')

@section('title', 'Dasbor Admin')

@section('content')
    <!-- SECTION 1: HERO BANNER & QUICK ACTIONS -->
    <div class="admin-hero mb-4">
        <div class="p-4 p-lg-5">
            <div class="row align-items-center g-3">
                <div class="col-lg-8">
                    <span class="admin-hero-kicker"><i class="bi bi-grid-1x2"></i> Dasbor Admin</span>
                    <h1 class="admin-hero-title display-6">Ringkasan Operasional</h1>
                    <p class="admin-hero-sub">Pantau armada, jadwal, booking, dan transaksi dari satu tempat.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <div class="d-flex gap-2 justify-content-lg-end flex-wrap">
                        <a href="{{ route('admin.schedules.create') }}" class="btn btn-light">
                            <i class="bi bi-plus-lg me-2"></i>Tambah Jadwal
                        </a>
                        <a href="{{ route('admin.buses.create') }}" class="btn btn-light">
                            <i class="bi bi-bus-front me-2"></i>Tambah Bus
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- SECTION 2: RINGKASAN ANGKA UTAMA (BARIS ATAS) -->
    <div class="row g-4 mb-4">
        
        <!-- BENTUK 1: Status Operasional Bus (Sudah Dirapikan) -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 1rem; background: #fff;">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <h6 class="fw-bold text-muted mb-1"><i class="bi bi-bus-front me-2 text-primary"></i>Status Operasional Bus</h6>
                        <small class="text-muted d-block mb-3">Jumlah ketersediaan armada bus saat ini</small>
                    </div>
                    
                    <div class="d-flex gap-3 align-items-center mt-2">
                        <!-- Bus Aktif -->
                        <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-3 d-flex align-items-center justify-content-between flex-fill">
                            <div class="d-flex align-items-center gap-3">
                                <i class="bi bi-check-circle-fill fs-4 text-primary"></i>
                                <span class="fw-semibold text-dark" style="font-size: 0.9rem;">Bus Aktif</span>
                            </div>
                            <h3 class="fw-bold text-primary mb-0">{{ $activeBusCount }}</h3>
                        </div>
                        
                        <!-- Bus Tidak Aktif -->
                        <div class="bg-danger bg-opacity-10 text-danger p-3 rounded-3 d-flex align-items-center justify-content-between flex-fill">
                            <div class="d-flex align-items-center gap-3">
                                <i class="bi bi-x-circle-fill fs-4 text-danger"></i>
                                <span class="fw-semibold text-dark" style="font-size: 0.9rem;">Bus Tidak Aktif</span>
                            </div>
                            <h3 class="fw-bold text-danger mb-0">{{ $inactiveBusCount }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- BENTUK 2: Kepadatan Rute & Jadwal -->
        @php
            $totalSchedules = $upcomingScheduleCount > 0 ? $upcomingScheduleCount : 1;
            $schedulePercentage = min(100, round(($todayScheduleCount / $totalSchedules) * 100));
        @endphp
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 1rem; background: #fff;">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <h6 class="fw-bold text-muted mb-3"><i class="bi bi-signpost-2 me-2 text-secondary"></i>Pantauan Rute & Jadwal</h6>
                    </div>
                    
                    <!-- Rute Terdaftar -->
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="small fw-semibold text-secondary">Total Jalur Rute Aktif</span>
                            <span class="fw-bold text-dark">{{ $routeCount }} Jalur</span>
                        </div>
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar bg-secondary" role="progressbar" style="width: 100%"></div>
                        </div>
                    </div>

                    <!-- Jadwal Hari Ini -->
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="small fw-semibold text-success">Keberangkatan Hari Ini</span>
                            <span class="small text-muted fw-bold">{{ $todayScheduleCount }} / {{ $upcomingScheduleCount }} Jalan</span>
                        </div>
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar bg-success" role="progressbar" style="width: {{ $schedulePercentage }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- SECTION 2.5: DATA TRANSAKSI & TIKET -->
    <div class="row g-4 mb-4">
        <!-- Card 1: Total Booking -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm bg-info bg-opacity-10 text-info h-100" style="border-radius: 1rem;">
                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle bg-info text-white d-flex align-items-center justify-content-center shadow-sm" style="width: 48px; height: 48px;">
                            <i class="bi bi-journal-text fs-4"></i>
                        </div>
                        <div>
                            <h3 class="fw-bold text-dark mb-0">{{ $bookingCount }}</h3>
                            <span class="text-muted small fw-semibold">Total Tiket Dipesan</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 2: Total Transaksi -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm bg-warning bg-opacity-10 text-warning h-100" style="border-radius: 1rem;">
                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle bg-warning text-white d-flex align-items-center justify-content-center shadow-sm" style="width: 48px; height: 48px;">
                            <i class="bi bi-receipt fs-4"></i>
                        </div>
                        <div>
                            <h3 class="fw-bold text-dark mb-0">{{ $transactionCount }}</h3>
                            <span class="text-muted small fw-semibold">Pembayaran Sukses</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- SECTION 3: JADWAL HARI INI -->
    <div class="row g-4 mb-4">
        <div class="col-12">
            <div class="admin-card p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 fw-bold mb-0"><i class="bi bi-calendar-week me-2 text-primary"></i>Jadwal Hari Ini</h2>
                    <a href="{{ route('admin.schedules.index') }}" class="btn btn-ghost btn-sm">Lihat Jadwal</a>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Rute</th>
                                <th>Bus</th>
                                <th>Jam</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($todaySchedules as $s)
                                <tr>
                                    <td>
                                        <div class="fw-bold">{{ $s->route->origin }} → {{ $s->route->destination }}</div>
                                        <div class="text-muted small">{{ $s->departure_date->locale('id')->isoFormat('D MMM YYYY') }}</div>
                                    </td>
                                    <td class="text-muted">{{ $s->bus->name }}</td>
                                    <td class="fw-bold">{{ \Carbon\Carbon::parse($s->departure_time)->format('H:i') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-4">Tidak ada jadwal hari ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- SECTION 4: BOOKING TERBARU & TRANSAKSI TERBARU -->
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="admin-card p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 fw-bold mb-0"><i class="bi bi-journal-text me-2 text-primary"></i>Booking Terbaru</h2>
                    <a href="{{ route('admin.bookings.index') }}" class="btn btn-ghost btn-sm">Lihat Booking</a>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Penumpang</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentBookings as $b)
                                @php
                                    $bookingStatusLabel = [
                                        'pending' => 'MENUNGGU',
                                        'confirmed' => 'TERKONFIRMASI',
                                        'cancelled' => 'DIBATALKAN',
                                    ][$b->status] ?? strtoupper($b->status);
                                @endphp
                                <tr>
                                    <td class="fw-bold text-primary">#{{ $b->booking_code }}</td>
                                    <td>
                                        <div class="fw-bold">{{ $b->passenger_name }}</div>
                                        <div class="text-muted small">{{ $b->schedule->route->origin }} → {{ $b->schedule->route->destination }}</div>
                                    </td>
                                    <td>
                                        <span class="badge {{ $b->status === 'confirmed' ? 'badge-success' : ($b->status === 'cancelled' ? 'badge-danger' : 'badge-warning') }}">
                                            {{ $bookingStatusLabel }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-4">Belum ada data booking.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="admin-card p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 fw-bold mb-0"><i class="bi bi-receipt me-2 text-warning"></i>Transaksi Terbaru</h2>
                    <a href="{{ route('admin.transactions.index') }}" class="btn btn-ghost btn-sm">Lihat Transaksi</a>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Referensi</th>
                                <th>Booking</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentTransactions as $t)
                                @php
                                    $txStatusLabel = [
                                        'pending' => 'MENUNGGU',
                                        'lunas' => 'LUNAS',
                                        'dibatalkan' => 'DIBATALKAN',
                                    ][$t->status] ?? strtoupper($t->status);
                                @endphp
                                <tr>
                                    <td class="fw-bold">{{ $t->reference_number }}</td>
                                    <td class="text-muted">{{ $t->booking->booking_code }}</td>
                                    <td>
                                        <span class="badge {{ $t->status === 'lunas' ? 'badge-success' : ($t->status === 'dibatalkan' ? 'badge-danger' : 'badge-warning') }}">
                                            {{ $txStatusLabel }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-4">Belum ada data transaksi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection