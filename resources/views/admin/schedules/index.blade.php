@extends('layouts.admin')

@section('title', 'Data Jadwal')

@section('content')
    <div class="admin-hero mb-4">
        <div class="p-4 p-lg-5">
            <div class="row align-items-center g-3">
                <div class="col-lg-8">
                    <div class="admin-hero-kicker"><i class="bi bi-calendar-week"></i> Jadwal</div>
                    <h1 class="admin-hero-title display-6">Manajemen Jadwal</h1>
                    <p class="admin-hero-sub">Tambah dan kelola jadwal keberangkatan & harga tiket.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="{{ route('admin.schedules.create') }}" class="btn btn-light btn-lg px-4">Tambah Jadwal</a>
                </div>
            </div>
        </div>
    </div>

    <div class="admin-card p-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0 text-center">
                <thead>
                    <tr>
                        <th class="text-nowrap">Rute</th>
                        <th class="text-nowrap">Bus</th>
                        <th class="text-nowrap">Tanggal</th>
                        <th class="text-nowrap">Jam</th>
                        <th class="text-nowrap">Harga</th>
                        <th class="text-nowrap">Status</th>
                        <th class="text-nowrap" style="width: 1%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($schedules as $schedule)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $schedule->route->origin }}</div>
                                <div class="text-muted small"><i class="bi bi-arrow-down"></i></div>
                                <div class="fw-semibold">{{ $schedule->route->destination }}</div>
                            </td>
                            <td class="text-center">{{ $schedule->bus->name }}</td>
                            <td class="text-center">{{ $schedule->departure_date->locale('id')->isoFormat('D MMM YYYY') }}</td>
                            <td class="text-center">
                                @php
                                    $dep = \Carbon\Carbon::parse($schedule->departure_time)->format('H:i');
                                    $arr = \Carbon\Carbon::parse($schedule->arrival_time)->format('H:i');
                                @endphp
                                <div class="fw-semibold text-nowrap">{{ $dep }} <span class="text-muted">–</span> {{ $arr }}</div>
                            </td>
                            <td class="text-center"><span class="text-nowrap">Rp {{ number_format($schedule->price, 0, ',', '.') }}</span></td>
                            <td class="text-center">{{ $schedule->status === 'active' ? 'AKTIF' : 'NONAKTIF' }}</td>
                            <td class="text-center">
                                <div class="d-inline-flex align-items-center gap-2 justify-content-center">
                                    <a href="{{ route('admin.schedules.edit', $schedule) }}" class="btn btn-sm btn-ghost">Ubah</a>
                                    <form action="{{ route('admin.schedules.destroy', $schedule) }}" method="POST" class="m-0" onsubmit="return confirm('Hapus jadwal ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection