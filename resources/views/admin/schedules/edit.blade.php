@extends('layouts.admin')

@section('title', 'Ubah Jadwal')

@section('content')
    <div class="admin-hero mb-4">
        <div class="p-4 p-lg-5">
            <div class="admin-hero-kicker"><i class="bi bi-pencil"></i> Jadwal</div>
            <h1 class="admin-hero-title display-6">Ubah Jadwal</h1>
            <p class="admin-hero-sub">Perubahan bus akan menyesuaikan kursi (jika belum ada booking).</p>
        </div>
    </div>

    <div class="admin-card p-4 p-lg-5">
        @include('admin.schedules.form', ['action' => route('admin.schedules.update', $schedule), 'schedule' => $schedule, 'buses' => $buses, 'routes' => $routes])
    </div>
@endsection