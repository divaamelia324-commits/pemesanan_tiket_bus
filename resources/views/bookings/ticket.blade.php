@extends('layouts.app')

@section('title', 'E-Ticket')

@section('content')
    <div class="mb-4 d-print-none">
        <h1 class="h4 fw-bold">E-Ticket Keberangkatan</h1>
        <p class="text-muted small">Silakan cetak halaman ini sebagai bukti boarding resmi pas masuk bus.</p>
        <button onclick="window.print()" class="btn btn-primary btn-sm"><i class="bi bi-printer me-1"></i> Cetak Tiket (Print)</button>
        <a href="{{ route('bookings.show', $booking) }}" class="btn btn-ghost btn-sm">Kembali ke Detail</a>
    </div>

    {{-- KUNCI SOLUSI: Loop tiketPilihan agar merender 1 card ticket per 1 orang penumpang --}}
    @foreach($tiketPilihan as $index => $ticket)
        <div class="surface p-4 p-lg-5 mb-4 position-relative border-start border-primary border-4 page-break-after">

            {{-- Bagian Atas Tiket --}}
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
                <div>
                    <div class="text-uppercase small text-muted fw-semibold">KODE TIKET ({{ $index + 1 }} dari {{ $tiketPilihan->count() }})</div>
                    <h2 class="h3 fw-bold text-primary mb-0">{{ $ticket->booking_code }}</h2>
                    <div class="text-muted small">Ref Transaksi: {{ $ticket->transaction->reference_number ?? '-' }}</div>
                </div>
                <div>
                    <span class="badge bg-success px-3 py-2 fs-6 rounded-pill">
                        <i class="bi bi-check-circle-fill me-1"></i> LUNAS / VERIFIED
                    </span>
                </div>
            </div>

            <hr class="my-4 border-secondary opacity-25">

            {{-- Bagian Tengah: Detail Rute & Jadwal --}}
            <div class="row g-4 mb-4">
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded-3 h-100">
                        <div class="text-uppercase small text-muted fw-semibold mb-1">Rute Perjalanan</div>
                        <div class="fw-bold fs-5 text-dark">{{ $ticket->schedule->route->origin }} <i class="bi bi-arrow-right mx-1"></i> {{ $ticket->schedule->route->destination }}</div>
                        <div class="text-muted small mt-1">Transit: {{ $ticket->schedule->route->via ?? 'Langsung Tol' }}</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded-3 h-100">
                        <div class="text-uppercase small text-muted fw-semibold mb-1">Jadwal Armada</div>
                        <div class="fw-bold text-dark">{{ $ticket->schedule->departure_date->format('d F Y') }}</div>
                        <div class="fw-semibold text-secondary small">{{ $ticket->schedule->departure_time }} WIB</div>
                        <div class="text-dark small mt-1 fw-bold">{{ $ticket->schedule->bus->name }}</div>
                    </div>
                </div>
            </div>

            {{-- Bagian Bawah: Data Penumpang & Kursi Spesifik --}}
            <div class="row g-3">
                <div class="col-sm-4">
                    <div class="border p-3 rounded-3 text-center bg-white">
                        <div class="text-uppercase small text-muted fw-semibold">NOMOR KURSI</div>
                        <div class="display-5 fw-bold text-danger my-1">{{ $ticket->seat->seat_number }}</div>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="p-2 h-100 d-flex flex-column justify-content-center">
                        <div class="text-uppercase small text-muted fw-semibold">NAMA PENUMPANG</div>
                        <div class="fw-bold text-dark fs-5">{{ $ticket->passenger_name }}</div>
                        <div class="text-muted small">Kontak: {{ $ticket->passenger_phone }}</div>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="p-2 h-100 d-flex flex-column justify-content-center border-start-md">
                        <div class="text-uppercase small text-muted fw-semibold">EMAIL PEMESAN</div>
                        <div class="fw-semibold text-dark small text-break">{{ $ticket->passenger_email }}</div>
                    </div>
                </div>
            </div>

        </div>
    @endforeach
@endsection

@push('styles')
<style>
    /* CSS Tambahan agar pas di-print otomatis memotong halaman per 1 tiket */
    @media print {
        .d-print-none { display: none !important; }
        body { background: white !important; padding: 0 !important; }
        .surface { border: 2px solid #000 !important; box-shadow: none !important; page-break-after: always; }
    }
</style>
@endpush
