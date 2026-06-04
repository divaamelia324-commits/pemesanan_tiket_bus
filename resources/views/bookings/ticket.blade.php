@extends('layouts.app')

@section('title', 'E-Ticket Keberangkatan')

@section('content')
    <div class="mb-4 d-print-none">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 bg-white p-3 border rounded-3 shadow-sm">
            <div>
                <h1 class="h5 fw-bold mb-1 text-dark"><i class="bi bi-ticket-perforated text-primary me-2"></i>E-Ticket Resmi Selesai</h1>
                <p class="text-muted small mb-0">Pembayaran sukses diverifikasi otomatis. Silakan cetak atau simpan lembar tiket digital ini.</p>
            </div>
            <div class="d-flex gap-2">
                <button onclick="window.print()" class="btn btn-primary px-4 py-2 fw-semibold shadow-sm">
                    <i class="bi bi-printer-fill me-2"></i>Cetak E-Ticket
                </button>
                <a href="{{ route('bookings.show', $booking) }}" class="btn btn-outline-secondary px-3 py-2 fw-semibold">
                    Kembali
                </a>
            </div>
        </div>
    </div>

    {{-- Render 1 halaman / 1 Card Tiket Eksklusif per 1 Orang Penumpang --}}
    @foreach($tiketPilihan as $index => $ticket)
        <div class="ticket-container surface mb-5 position-relative bg-white shadow-sm border border-1 rounded-4 overflow-hidden">
            
            {{-- Header Tiket: Branding PO Haryanto --}}
            <div class="ticket-header p-4 text-white d-flex justify-content-between align-items-center flex-wrap gap-2" style="background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);">
                <div>
                    <span class="text-uppercase tracking-wider fw-bold text-white-50 small" style="font-size: 0.75rem; letter-spacing: 1px;">E-TICKET BOARDING PASS</span>
                    <h2 class="h4 fw-bold mb-0 mt-1 text-white">PO HARYANTO</h2>
                </div>
                <div class="text-end">
                    <span class="badge bg-white text-primary px-3 py-2 fw-bold rounded-pill text-uppercase shadow-sm" style="font-size: 0.8rem;">
                        <i class="bi bi-check-circle-fill me-1 text-primary"></i> {{ $booking->booking_code }}
                    </span>
                </div>
            </div>

            {{-- Body Utama Tiket --}}
            <div class="p-4 p-lg-5">
                
                {{-- Baris Rute Perjalanan --}}
                <div class="row align-items-center g-3 text-center text-md-start mb-4">
                    <div class="col-md-5">
                        <div class="text-uppercase text-muted fw-bold small" style="font-size: 0.75rem; letter-spacing: 0.5px;">Asal Keberangkatan</div>
                        <div class="fs-4 fw-bold text-dark mt-1">{{ $booking->schedule->route->origin }}</div>
                    </div>
                    <div class="col-md-2 text-center my-2 my-md-0">
                        <div class="d-inline-flex align-items-center justify-content-center bg-light rounded-circle text-primary shadow-sm" style="width: 45px; height: 45px; border: 2px solid #e9ecef;">
                            <i class="bi bi-arrow-right fs-4"></i>
                        </div>
                    </div>
                    <div class="col-md-5 text-md-end">
                        <div class="text-uppercase text-muted fw-bold small" style="font-size: 0.75rem; letter-spacing: 0.5px;">Kota Tujuan</div>
                        <div class="fs-4 fw-bold text-dark mt-1">{{ $booking->schedule->route->destination }}</div>
                    </div>
                </div>

                {{-- Garis Perforasi / Pembatas Tiket Sobek Estetik --}}
                <div class="ticket-divider d-flex align-items-center my-4 position-relative">
                    <div class="perforation-left d-print-none"></div>
                    <div class="w-100 border-top opacity-50" style="border-style: dashed !important; border-width: 2px !important; border-color: #6c757d !important;"></div>
                    <div class="perforation-right d-print-none"></div>
                </div>

                {{-- Baris Detail Informasi Jadwal, Kelas Bus, & Estimasi Tiba --}}
                <div class="row g-4 mb-4">
                    <div class="col-md-3 col-6">
                        <div class="text-muted small fw-semibold"><i class="bi bi-calendar3 text-primary me-1"></i> Tanggal Berangkat</div>
                        <div class="fw-bold text-dark mt-1 fs-6">{{ $booking->schedule->departure_date->locale('id')->isoFormat('D MMMM YYYY') }}</div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="text-muted small fw-semibold"><i class="bi bi-clock text-primary me-1"></i> Jam Keberangkatan</div>
                        <div class="fw-bold text-dark mt-1 fs-6">{{ \Carbon\Carbon::parse($booking->schedule->departure_time)->format('H:i') }} WIB</div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="text-muted small fw-semibold"><i class="bi bi-calendar-check text-success me-1"></i> Estimasi Tiba</div>
                        <div class="fw-bold text-dark mt-1 fs-6">
                            {{ isset($booking->schedule->arrival_date) ? $booking->schedule->arrival_date->locale('id')->isoFormat('D MMMM YYYY') : $booking->schedule->departure_date->locale('id')->isoFormat('D MMMM YYYY') }}
                            <span class="d-block text-muted fw-medium small" style="font-size: 0.8rem;">
                                pukul {{ isset($booking->schedule->arrival_time) ? \Carbon\Carbon::parse($booking->schedule->arrival_time)->format('H:i') : '--:--' }} WIB
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="text-muted small fw-semibold"><i class="bi bi-bus-front text-primary me-1"></i> Kelas / Tipe Bus</div>
                        <div class="fw-bold text-primary mt-1 fs-6 text-uppercase">{{ $booking->schedule->bus->name }}</div>
                    </div>
                </div>

                {{-- Blok Grid Fokus Identitas Penumpang & Nomor Kursi Eksklusif --}}
                <div class="row g-3 align-items-stretch mt-2">
                    <div class="col-md-8">
                        <div class="p-3 border rounded-3 bg-light h-100 border-start border-primary border-3">
                            <div class="text-uppercase text-muted fw-bold mb-2" style="font-size: 0.7rem; letter-spacing: 0.5px;">Informasi Valid Penumpang</div>
                            <div class="fw-bold text-dark fs-5 mb-1">{{ $ticket->passenger_name }}</div>
                            <div class="text-muted small">
                                <span class="me-3"><i class="bi bi-telephone me-1"></i> {{ $booking->passenger_phone }}</span>
                                <span class="d-block d-sm-inline mt-1 mt-sm-0"><i class="bi bi-envelope me-1"></i> {{ $booking->passenger_email }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 border rounded-3 text-center bg-primary bg-opacity-10 h-100 d-flex flex-column justify-content-center align-items-center" style="border: 1px dashed #0d6efd !important;">
                            <div class="text-uppercase text-primary fw-bold small" style="font-size: 0.75rem; letter-spacing: 0.5px;">NOMOR KURSI</div>
                            <div class="display-6 fw-bold text-primary my-1">{{ $ticket->seat->seat_number }}</div>
                            <div class="text-muted" style="font-size: 0.65rem;">Ref: {{ $booking->transaction->reference_number ?? $booking->booking_code }}</div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Footer Informasi Tambahan di bawah Kartu Tiket --}}
            <div class="bg-light p-3 border-top text-center text-muted small" style="font-size: 0.75rem;">
                <i class="bi bi-info-circle me-1 text-secondary"></i> Mohon datang ke agen/terminal selambatnya 30 menit sebelum jam keberangkatan resmi di atas.
            </div>
        </div>
    @endforeach
@endsection

@push('styles')
<style>
    /* Styling Dekoratif Perforasi Tiket Lingkaran Sobek Kiri Kanan */
    .ticket-container {
        border-radius: 16px !important;
    }
    .perforation-left, .perforation-right {
        width: 24px;
        height: 24px;
        background-color: #f8f9fa; /* Menyamakan warna background luar aplikasi */
        border-radius: 50%;
        position: absolute;
        border: 1px solid #dee2e6;
        z-index: 5;
        top: -12px;
    }
    .perforation-left { left: -38px; }
    .perforation-right { right: -38px; }

    /* CSS Skenario Khusus Saat Cetak Kertas / Print Ditekan */
    @media print {
        /* Sembunyikan elemen navigasi luar */
        .d-print-none, nav, footer, header, .navbar, .btn { 
            display: none !important; 
        }
        
        /* Reset layout utama agar sesuai dengan area cetak kertas */
        body, .container, main { 
            background: #ffffff !important; 
            padding: 0 !important; 
            margin: 0 !important;
            width: 100% !important;
        }

        /* Konfigurasi Wadah Tiket di Cetakan */
        .ticket-container { 
            border: 2px solid #0d6efd !important; 
            box-shadow: none !important; 
            background-color: #ffffff !important;
            border-radius: 12px !important;
            margin-bottom: 0 !important;
            page-break-inside: avoid !important; /* Mencegah isi komponen terpotong gantung */
            page-break-after: always !important; /* Otomatis ganti lembar kertas per penumpang */
        }

        /* Pastikan background gradasi header biru tetap dicetak oleh browser */
        .ticket-header {
            background: #0d6efd !important;
            background-color: #0d6efd !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
            color: #ffffff !important;
        }

        .ticket-header h2, .ticket-header span, .badge {
            color: #ffffff !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        .text-primary, .text-success {
            color: #0d6efd !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        /* Set warna kontras kotak info agar tajam di kertas printer */
        .bg-light {
            background-color: #f8f9fa !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
            border: 1px solid #dee2e6 !important;
        }

        .bg-primary.bg-opacity-10 {
            background-color: #e7f1ff !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
    }
</style>
@endpush