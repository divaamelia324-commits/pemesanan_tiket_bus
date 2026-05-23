@extends('layouts.app')

@section('title', 'Profil Pelanggan')

@push('styles')
<style>
    .profile-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        box-shadow: 0 18px 40px rgba(10, 37, 88, 0.08);
    }
    .profile-avatar {
        width: 64px;
        height: 64px;
        border-radius: 18px;
        display: grid;
        place-items: center;
        background: linear-gradient(135deg, #0a2558, #1d4ed8);
        color: #ffffff;
        font-weight: 900;
        font-size: 1.2rem;
        letter-spacing: -0.02em;
    }
    .profile-meta {
        display: grid;
        gap: 0.4rem;
    }
    .profile-meta span {
        color: #64748b;
        font-size: 0.85rem;
    }
    .profile-tips {
        position: relative;
        overflow: hidden;
        min-height: 320px;
        --bus-speed: 10s;
        display: flex;
        flex-direction: column;
    }
    .profile-tips > * {
        position: relative;
        z-index: 3;
    }
    .profile-tips::before {
        content: '';
        position: absolute;
        inset: auto -40px -26px auto;
        width: 220px;
        height: 140px;
        opacity: 0.12;
        background: url('https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/icons/bus-front-fill.svg') no-repeat center;
        background-size: contain;
        pointer-events: none;
        animation: tips-bus-drive var(--bus-speed) linear infinite;
        animation-delay: calc(var(--bus-speed) * -0.5);
        z-index: 2;
        will-change: transform, opacity;
    }
    .profile-tips::after {
        content: '';
        position: absolute;
        inset: auto -60px -26px auto;
        width: 240px;
        height: 150px;
        opacity: 0.18;
        background: url('https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/icons/bus-front-fill.svg') no-repeat center;
        background-size: contain;
        pointer-events: none;
        animation: tips-bus-drive var(--bus-speed) linear infinite;
        z-index: 2;
        will-change: transform, opacity;
    }
    .profile-tips.bus-boost {
        --bus-speed: 6s;
    }
    .tips-boost-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        border-radius: 999px;
        width: 44px;
        height: 44px;
        justify-content: center;
        padding: 0;
        font-weight: 800;
        font-size: 0.8rem;
        border: 1px solid rgba(14, 165, 233, 0.25);
        background: rgba(255, 255, 255, 0.85);
        color: #0a2558;
        transition: 0.2s ease;
    }
        .tips-boost-wrap {
            margin-top: auto;
            display: flex;
            justify-content: center;
            padding-top: 1rem;
            z-index: 1;
        }
    .tips-boost-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 10px 22px rgba(14, 165, 233, 0.18);
    }
    @keyframes tips-bus-drive {
        0% {
            transform: translate3d(120px, 0, 0) scale(0.98);
            opacity: 0;
        }
        10% {
            opacity: 0.12;
        }
        45% {
            opacity: 0.2;
        }
        55% {
            transform: translate3d(-220px, 0, 0) scale(1.01);
            opacity: 0.2;
        }
        100% {
            transform: translate3d(-520px, 0, 0) scale(1);
            opacity: 0;
        }
    }
</style>
@endpush

@section('content')
<div class="mb-4">
    <div class="text-uppercase small text-muted fw-bold" style="letter-spacing: 0.5px; font-size: 0.75rem;">Dashboard Penumpang</div>
    <h1 class="h4 fw-bold text-dark mb-0">Profil Pelanggan</h1>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="profile-card p-4 p-lg-5">
            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="profile-avatar">
                    {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                </div>
                <div>
                    <div class="fw-bold fs-5 text-dark">{{ auth()->user()->name }}</div>
                    <div class="text-muted small">{{ auth()->user()->email }}</div>
                </div>
            </div>

            <form method="POST" action="{{ route('profile.update') }}" class="mt-3">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="profile-name">Nama Lengkap</label>
                        <input id="profile-name" name="name" type="text" class="form-control" value="{{ old('name', auth()->user()->name) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="profile-email">Email</label>
                        <input id="profile-email" type="email" class="form-control" value="{{ auth()->user()->email }}" disabled>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="profile-phone">No. Telepon</label>
                        <input id="profile-phone" name="phone" type="text" class="form-control" value="{{ old('phone', auth()->user()->phone) }}" placeholder="Contoh: 08123456789">
                    </div>
                    <div class="col-md-12">
                        <label class="form-label" for="profile-address">Alamat</label>
                        <textarea id="profile-address" name="address" class="form-control" rows="3" placeholder="Tulis alamat lengkap">{{ old('address', auth()->user()->address) }}</textarea>
                    </div>
                </div>

                <div class="mt-4 d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-brand" style="font-weight: 800; letter-spacing: 0; text-transform: none;">
                        <i class="bi bi-check-circle-fill me-2"></i> Simpan Profil
                    </button>
                    <a href="{{ route('bookings.history') }}" class="btn btn-ghost">
                        <i class="bi bi-clock-history me-2"></i> Riwayat Pemesanan
                    </a>
                </div>
            </form>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="surface p-4 profile-tips">
            <div class="text-uppercase small text-muted fw-bold" style="font-size: 0.7rem;">Tips Perjalanan</div>
            <div class="fw-bold text-dark mt-2">Lengkapi profil, perjalanan lebih aman</div>
            <p class="text-muted small mb-0">
                Data kontak yang lengkap mempermudah konfirmasi tiket, perubahan jadwal, dan pengiriman e-ticket.
            </p>
            <div class="tips-boost-wrap">
                <button type="button" class="tips-boost-btn" id="tips-boost-btn" aria-label="Percepat bus">
                    <i class="bi bi-bus-front-fill"></i>
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const tipsCard = document.querySelector('.profile-tips');
        const boostBtn = document.getElementById('tips-boost-btn');
        if (!tipsCard || !boostBtn) {
            return;
        }

        const baseSpeed = 10;
        const minSpeed = 4;
        const speedStep = 0.6;
        let boostLevel = 0;
        let decayTimer = null;

        const applySpeed = function () {
            const nextSpeed = Math.max(minSpeed, baseSpeed - (boostLevel * speedStep));
            tipsCard.style.setProperty('--bus-speed', `${nextSpeed}s`);
        };

        const startDecay = function () {
            if (decayTimer) {
                return;
            }
            decayTimer = setInterval(function () {
                boostLevel = Math.max(0, boostLevel - 0.1);
                applySpeed();
                if (boostLevel === 0) {
                    clearInterval(decayTimer);
                    decayTimer = null;
                }
            }, 200);
        };

        boostBtn.addEventListener('click', function () {
            boostLevel = Math.min(12, boostLevel + 1);
            applySpeed();
            startDecay();
        });
    });
</script>
@endpush
