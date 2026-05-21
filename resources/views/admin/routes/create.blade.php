@extends('layouts.admin')

@section('title', 'Tambah Rute')

@section('content')
    <div class="admin-hero mb-4">
        <div class="p-4 p-lg-5">
            <div class="admin-hero-kicker"><i class="bi bi-signpost-2"></i> Rute</div>
            <h1 class="admin-hero-title display-6">Tambah Rute</h1>
            <p class="admin-hero-sub">Lengkapi asal, tujuan, transit, dan status aktif.</p>
        </div>
    </div>

    <div class="admin-card p-4 p-lg-5">
        @include('admin.routes.form', ['action' => route('admin.routes.store')])
    </div>
@endsection