@extends('layouts.admin')

@section('title', 'Data Transaksi')

@section('content')
    @php
        $isPrint = (bool) request('print');
    @endphp

    <div class="d-none d-print-block mb-3">
        <div class="fw-bold fs-4">Laporan Riwayat Transaksi Keuangan</div>
        <div class="text-muted small">Dicetak pada: {{ now()->locale('id')->isoFormat('D MMMM YYYY H:i') }}</div>
    </div>

    <div class="admin-hero mb-4 no-print">
        <div class="p-4 p-lg-5">
            <div class="row align-items-center g-3">
                <div class="col-lg-8">
                    <div class="admin-hero-kicker"><i class="bi bi-receipt"></i> Transaksi</div>
                    <h1 class="admin-hero-title display-6">Riwayat Transaksi</h1>
                    <p class="admin-hero-sub">Monitoring rekaman kas masuk dari pembayaran otomatis sistem (hanya lihat).</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <div class="d-inline-flex flex-wrap gap-2 justify-content-lg-end">
                        <a class="btn btn-light btn-lg px-4" href="{{ request()->fullUrlWithQuery(['print' => 1]) }}">
                            <i class="bi bi-printer me-2"></i>Cetak Sesuai Filter
                        </a>
                        <a class="btn btn-ghost btn-lg px-4" href="{{ route('admin.transactions.index', ['print' => 1]) }}">
                            Cetak Semua
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="admin-card p-4 p-lg-5 mb-4 no-print">
        <form method="GET" action="{{ route('admin.transactions.index') }}" class="admin-filter row g-3 align-items-end">
            <div class="col-12 col-lg-6">
                <label class="form-label">Pencarian</label>
                <input type="text" name="q" class="form-control" placeholder="Cari ref / kode booking / email / nama..." value="{{ old('q', $filters['q'] ?? '') }}">
            </div>
            <div class="col-6 col-lg-3">
                <label class="form-label">Tanggal dari</label>
                <input type="date" name="date_from" class="form-control" value="{{ old('date_from', $filters['date_from'] ?? '') }}">
            </div>
            <div class="col-6 col-lg-3">
                <label class="form-label">Tanggal sampai</label>
                <input type="date" name="date_to" class="form-control" value="{{ old('date_to', $filters['date_to'] ?? '') }}">
            </div>
            <div class="col-6 col-lg-4">
                <label class="form-label">Metode</label>
                <select name="payment_method" class="form-select">
                    <option value="">Semua</option>
                    <option value="bank_transfer" @selected(($filters['payment_method'] ?? '') === 'bank_transfer')>TRANSFER BANK</option>
                    <option value="qris" @selected(($filters['payment_method'] ?? '') === 'qris')>QRIS</option>
                </select>
            </div>
            <div class="col-6 col-lg-4">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua</option>
                    <option value="lunas" @selected(($filters['status'] ?? '') === 'lunas')>LUNAS</option>
                    <option value="dibatalkan" @selected(($filters['status'] ?? '') === 'dibatalkan')>DIBATALKAN</option>
                </select>
            </div>
            <div class="col-12 col-lg-4 admin-filter-actions justify-content-lg-end">
                <button class="btn btn-brand" type="submit"><i class="bi bi-search me-2"></i>Terapkan</button>
                <a class="btn btn-ghost" href="{{ route('admin.transactions.index') }}">Atur Ulang</a>
            </div>
        </form>
    </div>

    <div class="admin-card p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Referensi</th>
                        <th>Tanggal</th>
                        <th>Kode Booking</th>
                        <th>Metode Pembayaran</th>
                        <th class="text-end">Nominal</th>
                        <th class="text-center pe-4">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($transactions as $transaction)
                        @php
                            $paymentMethodLabel = [
                                'bank_transfer' => 'TRANSFER BANK',
                                'qris' => 'QRIS',
                            ][$transaction->payment_method] ?? strtoupper(str_replace('_', ' ', $transaction->payment_method));

                            $txStatusLabel = [
                                'lunas' => 'LUNAS',
                                'dibatalkan' => 'DIBATALKAN',
                            ][$transaction->status] ?? strtoupper($transaction->status);
                        @endphp
                        <tr>
                            <td class="ps-4 fw-mono small">{{ $transaction->reference_number }}</td>
                            <td>
                                <div class="fw-bold">{{ $transaction->created_at->locale('id')->isoFormat('D MMM YYYY') }}</div>
                                <div class="text-muted small">{{ $transaction->created_at->format('H:i') }}</div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border">#{{ $transaction->booking->booking_code }}</span>
                            </td>
                            <td>
                                <span class="badge bg-light text-secondary border small">{{ $paymentMethodLabel }}</span>
                            </td>
                            <td class="text-end fw-bold text-dark">
                                Rp {{ number_format($transaction->amount ?? $transaction->booking->total_price ?? 0, 0, ',', '.') }}
                            </td>
                            <td class="text-center pe-4">
                                <span class="badge {{ $transaction->status === 'lunas' ? 'bg-success' : 'bg-danger' }} px-3 py-2">
                                    <i class="bi {{ $transaction->status === 'lunas' ? 'bi-check2-circle' : 'bi-x-circle' }} me-1"></i>
                                    {{ $txStatusLabel }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @if($isPrint)
        @push('scripts')
        <script>
            window.addEventListener('load', function () {
                window.print();
            });
        </script>
        @endpush
    @endif
@endsection