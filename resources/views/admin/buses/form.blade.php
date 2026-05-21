@php($editing = isset($bus))
@php($currentBus = $editing ? $bus : null)

<form method="POST" action="{{ $action }}" class="row g-4">
    @csrf
    @if ($editing)
        @method('PUT')
    @endif

    <div class="col-md-6">
        <label class="form-label fw-bold small text-muted">NAMA BUS</label>
        <div class="input-group">
            <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-card-text"></i></span>
            <input type="text" name="name" class="form-control border-start-0 ps-0" placeholder="Contoh: HR 024 'Java King'" value="{{ old('name', $currentBus->name ?? '') }}" required>
        </div>
    </div>

    <div class="col-md-6">
        <label class="form-label fw-bold small text-muted">PLAT NOMOR</label>
        <div class="input-group">
            <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-hash"></i></span>
            <input type="text" name="plate_number" class="form-control border-start-0 ps-0" placeholder="K 1234 AB" value="{{ old('plate_number', $currentBus->plate_number ?? '') }}" required>
        </div>
    </div>

    <div class="col-md-4">
        <label class="form-label fw-bold small text-muted">KELAS</label>
        <select name="class_type" class="form-select" required>
            <option value="" disabled {{ !$editing ? 'selected' : '' }}>Pilih Kelas...</option>
            <option value="Executive" @selected(old('class_type', $currentBus->class_type ?? '') === 'Executive')>Executive</option>
            <option value="Super Executive" @selected(old('class_type', $currentBus->class_type ?? '') === 'Super Executive')>Super Executive</option>
            <option value="VIP" @selected(old('class_type', $currentBus->class_type ?? '') === 'VIP')>VIP</option>
            <option value="Economy" @selected(old('class_type', $currentBus->class_type ?? '') === 'Economy')>Economy</option>
        </select>
    </div>

    <div class="col-md-4">
        <label class="form-label fw-bold small text-muted">KAPASITAS KURSI</label>
        <div class="input-group">
            <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-people"></i></span>
            <input type="number" name="seat_capacity" class="form-control border-start-0 ps-0" value="{{ old('seat_capacity', $currentBus->seat_capacity ?? 30) }}" required>
        </div>
    </div>

    <div class="col-md-4">
        <label class="form-label fw-bold small text-muted">STATUS UNIT</label>
        <select name="status" class="form-select" required>
            <option value="active" @selected(old('status', $currentBus->status ?? 'active') === 'active')>Beroperasi</option>
            <option value="inactive" @selected(old('status', $currentBus->status ?? 'active') === 'inactive')>Perbaikan</option>
        </select>
    </div>

    <div class="col-12">
        <label class="form-label fw-bold small text-muted">FASILITAS</label>
        <textarea name="facilities" class="form-control" rows="3" placeholder="Sebutkan fasilitas (Contoh: AC, Toilet, Leg Rest, Snack, Audio Video)">{{ old('facilities', $currentBus->facilities ?? '') }}</textarea>
        <div class="form-text text-muted">Pisahkan dengan koma untuk daftar fasilitas.</div>
    </div>

    <div class="col-12 mt-5">
        <hr class="opacity-25 mb-4">
        <div class="d-flex gap-2 justify-content-end">
            <a href="{{ route('admin.buses.index') }}" class="btn btn-light px-4 border">Batal</a>
            <button type="submit" class="btn btn-primary px-5 shadow-sm">
                <i class="bi bi-check2 me-2"></i>{{ $editing ? 'Simpan Perubahan' : 'Daftarkan Bus' }}
            </button>
        </div>
    </div>
</form>