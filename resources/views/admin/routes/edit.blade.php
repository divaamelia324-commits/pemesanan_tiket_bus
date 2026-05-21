@extends('layouts.admin')

@section('title', 'Ubah Rute')

@section('content')
    <div class="admin-hero mb-4">
        <div class="p-4 p-lg-5">
            <div class="admin-hero-kicker"><i class="bi bi-pencil"></i> Rute</div>
            <h1 class="admin-hero-title display-6">Ubah Rute</h1>
            <p class="admin-hero-sub">Perbarui data rute yang sudah ada.</p>
        </div>
    </div>

    <div class="admin-card p-4 p-lg-5">
        @include('admin.routes.form', ['action' => route('admin.routes.update', $routeData), 'routeData' => $routeData])
    </div>
@endsection