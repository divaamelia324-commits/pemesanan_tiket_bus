@php($editing = isset($bus))
@php($currentBus = $editing ? $bus : null)
@php($standardClasses = ['Executive', 'Super Executive', 'Sleeper', 'VIP'])
@php($currentClass = old('class_type', $currentBus->class_type ?? ''))
@php($isCustomClass = $currentClass && !in_array($currentClass, $standardClasses, true))
@php($selectedClass = $isCustomClass ? 'custom' : $currentClass)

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
        <select name="class_type" id="classType" class="form-select" required>
            <option value="" disabled {{ !$editing ? 'selected' : '' }}>Pilih Kelas...</option>
            <option value="Executive" @selected($selectedClass === 'Executive')>Executive</option>
            <option value="Super Executive" @selected($selectedClass === 'Super Executive')>Super Executive</option>
            <option value="Sleeper" @selected($selectedClass === 'Sleeper')>Sleeper (Grand Captain)</option>
            <option value="VIP" @selected($selectedClass === 'VIP')>VIP</option>
            <option value="custom" @selected($selectedClass === 'custom')>Tambah Kelas Baru...</option>
        </select>
        <input
            type="text"
            name="class_type_custom"
            id="classTypeCustom"
            class="form-control mt-2"
            placeholder="Nama kelas baru"
            value="{{ old('class_type_custom', $isCustomClass ? $currentClass : '') }}"
            style="display: none;"
        >
    </div>

    <div class="col-md-4">
        <label class="form-label fw-bold small text-muted">KAPASITAS KURSI</label>
        <div class="input-group">
            <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-people"></i></span>
            <select name="seat_capacity" id="seatCapacity" class="form-select border-start-0 ps-0" data-current="{{ old('seat_capacity', $currentBus->seat_capacity ?? '') }}" required>
                @if($editing)
                    <option value="{{ old('seat_capacity', $currentBus->seat_capacity ?? '') }}" selected>
                        {{ old('seat_capacity', $currentBus->seat_capacity ?? '') }} Kursi
                    </option>
                @else
                    <option value="" disabled selected>Pilih kapasitas...</option>
                @endif
            </select>
        </div>
        <div class="form-text text-muted" id="seatCapacityHint">Kapasitas akan menyesuaikan kelas bus.</div>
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

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const classType = document.getElementById('classType');
        const classTypeCustom = document.getElementById('classTypeCustom');
        const seatCapacityInput = document.getElementById('seatCapacity');
        const seatCapacityHint = document.getElementById('seatCapacityHint');
        if (!seatCapacityInput || !classType || !classTypeCustom || !seatCapacityHint) return;

        const seatOptionsByClass = {
            'Executive': [30, 31, 32, 33, 34],
            'Super Executive': [20, 21],
            'Sleeper': [21],
            'VIP': [32, 33, 34, 35, 36, 37, 38, 39, 40],
            'custom': Array.from({ length: 31 }, (_, i) => i + 20),
        };

        const seatHintByClass = {
            'Executive': 'Konfigurasi 2-2 (30-34 kursi).',
            'Super Executive': 'Konfigurasi 2-1 (20-21 kursi) + toilet.',
            'Sleeper': 'Konfigurasi 1-1 bertingkat (21 kursi) + toilet.',
            'VIP': 'Konfigurasi 2-2 / 2-3 (hingga 40 kursi).',
            'custom': 'Pilih kapasitas sesuai kelas baru.',
        };

        const syncCustomClass = () => {
            const isCustom = classType.value === 'custom';
            classTypeCustom.style.display = isCustom ? 'block' : 'none';
            classTypeCustom.required = isCustom;
        };

        const syncSeatCapacity = () => {
            const selectedClass = classType.value;
            const options = seatOptionsByClass[selectedClass] || [];
            const currentValue = seatCapacityInput.getAttribute('data-current');
            seatCapacityInput.innerHTML = '';

            if (!options.length) {
                const emptyOption = document.createElement('option');
                emptyOption.value = '';
                emptyOption.textContent = 'Pilih kapasitas...';
                emptyOption.disabled = true;
                emptyOption.selected = true;
                seatCapacityInput.appendChild(emptyOption);
                return;
            }

            options.forEach((value, index) => {
                const opt = document.createElement('option');
                opt.value = value;
                opt.textContent = `${value} Kursi`;
                if (currentValue && Number(currentValue) === value) {
                    opt.selected = true;
                } else if (!currentValue && index === 0) {
                    opt.selected = true;
                }
                seatCapacityInput.appendChild(opt);
            });

            seatCapacityHint.textContent = seatHintByClass[selectedClass] || 'Kapasitas akan menyesuaikan kelas bus.';
        };

        classType.addEventListener('change', () => {
            syncCustomClass();
            syncSeatCapacity();
        });
        syncCustomClass();
        syncSeatCapacity();
    });
</script>
@endpush