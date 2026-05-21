@extends('layouts.admin')

@section('title', 'Ubah Bus ' . $bus->name)

@section('content')
<div class="admin-hero mb-4">
    <div class="p-4 p-lg-5">
        <a href="{{ route('admin.buses.index') }}" class="btn btn-sm btn-light mb-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
        <div class="admin-hero-kicker"><i class="bi bi-pencil"></i> Armada</div>
        <h1 class="admin-hero-title display-6">Ubah Data Bus</h1>
        <p class="admin-hero-sub">Memperbarui informasi untuk unit <span class="fw-semibold">{{ $bus->name }}</span>.</p>
    </div>
</div>

<div class="admin-card p-4 p-lg-5">
    @include('admin.buses.form', ['action' => route('admin.buses.update', $bus), 'bus' => $bus])
</div>
@endsection