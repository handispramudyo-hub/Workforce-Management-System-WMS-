<x-guest-layout>
    <div class="text-center mb-4">
        <h3 class="font-heading fw-bold" style="color:var(--oti-dark);">Selamat Datang</h3>
        <p class="text-muted" style="font-size:0.9rem;">Silakan login untuk melanjutkan</p>
    </div>

    <x-auth-session-status class="mb-3" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label fw-semibold" style="font-size:0.85rem;">Email</label>
            <div class="input-group">
                <span class="input-group-text" style="background:#f8f9fa; border-right:none;">
                    <i class="bi bi-envelope" style="color:#999;"></i>
                </span>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                    class="form-control @error('email') is-invalid @enderror"
                    style="border-left:none; padding-left:0; font-size:0.9rem;"
                    placeholder="Masukkan email Anda">
            </div>
            @error('email')
                <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label fw-semibold" style="font-size:0.85rem;">Password</label>
            <div class="input-group">
                <span class="input-group-text" style="background:#f8f9fa; border-right:none;">
                    <i class="bi bi-lock" style="color:#999;"></i>
                </span>
                <input id="password" type="password" name="password" required
                    class="form-control @error('password') is-invalid @enderror"
                    style="border-left:none; padding-left:0; font-size:0.9rem;"
                    placeholder="Masukkan password">
            </div>
            @error('password')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check">
                <input type="checkbox" name="remember" id="remember" class="form-check-input">
                <label for="remember" class="form-check-label" style="font-size:0.85rem; color:#666;">Ingat Saya</label>
            </div>
            @if(Route::has('password.request'))
                <a href="{{ route('password.request') }}" style="font-size:0.85rem; color:var(--oti-red); text-decoration:none;">
                    Lupa Password?
                </a>
            @endif
        </div>

        <button type="submit" class="btn oti-btn-primary w-100 py-2" style="font-size:0.95rem;">
            <i class="bi bi-box-arrow-in-right me-2"></i>Login
        </button>
    </form>

    <div class="text-center mt-4">
        <p class="text-muted" style="font-size:0.75rem;">
            <i class="bi bi-shield-check me-1"></i>OTI Fried Chicken &copy; {{ date('Y') }}
        </p>
    </div>
</x-guest-layout>
