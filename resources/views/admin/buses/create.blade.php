@extends('layouts.admin')

@section('title', 'Tambah Bus Baru')

@section('content')
<div class="admin-hero mb-4">
    <div class="p-4 p-lg-5">
        <a href="{{ route('admin.buses.index') }}" class="btn btn-sm btn-light mb-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
        <div class="admin-hero-kicker"><i class="bi bi-bus-front"></i> Armada</div>
        <h1 class="admin-hero-title display-6">Tambah Bus</h1>
        <p class="admin-hero-sub">Masukkan informasi bus dan kapasitas kursi.</p>
    </div>
</div>

<div class="admin-card p-4 p-lg-5">
    @include('admin.buses.form', ['action' => route('admin.buses.store')])
</div>
@endsection