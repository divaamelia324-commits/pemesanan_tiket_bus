@extends('layouts.admin')

@section('title', 'Data Rute')

@section('content')
    <div class="admin-hero mb-4">
        <div class="p-4 p-lg-5">
            <div class="row align-items-center g-3">
                <div class="col-lg-8">
                    <div class="admin-hero-kicker"><i class="bi bi-signpost-2"></i> Rute</div>
                    <h1 class="admin-hero-title display-6">Manajemen Rute</h1>
                    <p class="admin-hero-sub">Kelola rute, transit, dan status aktif rute.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="{{ route('admin.routes.create') }}" class="btn btn-light btn-lg px-4">Tambah Rute</a>
                </div>
            </div>
        </div>
    </div>

    <div class="admin-card p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 text-center">
                <thead>
                    <tr>
                        <th class="text-nowrap">Asal</th>
                        <th class="text-nowrap">Tujuan</th>
                        <th class="text-nowrap">Transit</th>
                        <th class="text-nowrap">Status</th>
                        <th class="text-center text-nowrap" style="width: 1%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($routes as $route)
                        <tr>
                            <td>{{ $route->origin }}</td>
                            <td>{{ $route->destination }}</td>
                            <td>{{ $route->transit_points }}</td>
                            <td>{{ $route->active ? 'AKTIF' : 'NONAKTIF' }}</td>
                            <td class="text-center">
                                <div class="d-inline-flex align-items-center gap-2 justify-content-center">
                                    <a href="{{ route('admin.routes.edit', $route) }}" class="btn btn-sm btn-ghost">Ubah</a>
                                    <form action="{{ route('admin.routes.destroy', $route) }}" method="POST" class="m-0" onsubmit="return confirm('Hapus rute ini?')">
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