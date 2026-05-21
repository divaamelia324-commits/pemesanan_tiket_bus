@extends('layouts.admin')

@section('title', 'Tambah Jadwal')

@section('content')
    <div class="admin-hero mb-4">
        <div class="p-4 p-lg-5">
            <div class="admin-hero-kicker"><i class="bi bi-calendar-week"></i> Jadwal</div>
            <h1 class="admin-hero-title display-6">Tambah Jadwal</h1>
            <p class="admin-hero-sub">Kursi otomatis mengikuti kapasitas bus.</p>
        </div>
    </div>

    <div class="admin-card p-4 p-lg-5">
        @include('admin.schedules.form', ['action' => route('admin.schedules.store'), 'buses' => $buses, 'routes' => $routes])
    </div>
@endsection