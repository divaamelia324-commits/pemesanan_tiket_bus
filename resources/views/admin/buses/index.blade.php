@extends('layouts.admin')

@section('title', 'Data Bus')

@section('content')
<div class="admin-hero mb-4">
    <div class="p-4 p-lg-5">
        <div class="row align-items-center g-3">
            <div class="col-lg-8">
                <div class="admin-hero-kicker"><i class="bi bi-bus-front"></i> Armada</div>
                <h1 class="admin-hero-title display-6">Manajemen Armada</h1>
                <p class="admin-hero-sub">Kelola informasi unit bus, kapasitas, dan status operasional.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="{{ route('admin.buses.create') }}" class="btn btn-light btn-lg px-4">
                    <i class="bi bi-plus-lg me-2"></i>Tambah Bus Baru
                </a>
            </div>
        </div>
    </div>
</div>

<div class="admin-card p-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Informasi Bus</th>
                        <th class="text-center">Plat Nomor</th>
                        <th class="text-center">Kelas & Fasilitas</th>
                        <th class="text-center">Kapasitas</th>
                        <th class="text-center">Status</th>
                        <th class="text-center pe-4" style="width: 1%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($buses as $bus)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="badge bg-primary bg-opacity-10 text-primary p-2 rounded-3 me-3">
                                        <i class="bi bi-bus-front fs-5"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark">{{ $bus->name }}</div>
                                        <div class="text-muted small">Unit ID: #BUS-{{ $bus->id }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-light text-dark border fw-bold px-3">{{ $bus->plate_number }}</span>
                            </td>
                            <td class="text-center">
                                <div class="fw-semibold text-primary small">{{ $bus->class_type }}</div>
                                <div class="text-muted truncate-text" style="max-width: 200px; font-size: 0.75rem;">
                                    {{ $bus->facilities ?: 'Tidak ada fasilitas tambahan' }}
                                </div>
                            </td>
                            <td class="text-center">
                                <div class="d-flex align-items-center justify-content-center">
                                    <i class="bi bi-people me-2 text-muted"></i>
                                    <span class="fw-bold">{{ $bus->seat_capacity }}</span> <span class="text-muted small ms-1">Kursi</span>
                                </div>
                            </td>
                            <td class="text-center">
                                @php
                                    $statusColor = $bus->status === 'active' ? 'bg-success' : 'bg-secondary';
                                    $statusLabel = $bus->status === 'active' ? 'BEROPERASI' : 'PERBAIKAN';
                                @endphp
                                <span class="badge {{ $statusColor }} px-3">
                                    <i class="bi bi-circle-fill"></i> {{ $statusLabel }}
                                </span>
                            </td>
                            <td class="text-center pe-4">
                                <div class="d-inline-flex align-items-center gap-2 justify-content-center">
                                    <a href="{{ route('admin.buses.edit', $bus) }}" class="btn btn-sm btn-ghost">
                                        <i class="bi bi-pencil"></i> Ubah
                                    </a>
                                    <form action="{{ route('admin.buses.destroy', $bus) }}" method="POST" class="m-0" onsubmit="return confirm('Hapus bus ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash3"></i> Hapus
                                        </button>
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