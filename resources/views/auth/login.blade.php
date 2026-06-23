<x-guest-layout>
    <div class="text-center mb-4">
        <h4 class="font-heading fw-bold mb-1" style="color:var(--oti-dark);">Masuk ke Akun</h4>
        <p class="text-muted" style="font-size:0.85rem;">Silakan masuk dengan akun OTI Anda</p>
    </div>

    <x-auth-session-status class="mb-3" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label fw-semibold small mb-1">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                class="form-control @error('email') is-invalid @enderror"
                style="border-radius:10px; padding:11px 16px; font-size:0.9rem; border:1.5px solid #e0e0e0; background:#fafafa; transition:all 0.2s;"
                placeholder="contoh@oti.com"
                onfocus="this.style.borderColor='var(--oti-red)'; this.style.background='#fff';"
                onblur="this.style.borderColor='#e0e0e0'; this.style.background='#fafafa';">
            @error('email')
                <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label fw-semibold small mb-1">Password</label>
            <div class="position-relative">
                <input id="password" type="password" name="password" required
                    class="form-control @error('password') is-invalid @enderror"
                    style="border-radius:10px; padding:11px 44px 11px 16px; font-size:0.9rem; border:1.5px solid #e0e0e0; background:#fafafa; transition:all 0.2s;"
                    placeholder="Masukkan password"
                    onfocus="this.style.borderColor='var(--oti-red)'; this.style.background='#fff';"
                    onblur="this.style.borderColor='#e0e0e0'; this.style.background='#fafafa';">
                <span style="position:absolute; right:14px; top:50%; transform:translateY(-50%); color:#bbb; cursor:pointer;" onclick="togglePassword()">
                    <i class="bi bi-eye" id="toggleIcon"></i>
                </span>
            </div>
            @error('password')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check">
                <input type="checkbox" name="remember" id="remember" class="form-check-input"
                    style="border-color:#ccc; cursor:pointer;">
                <label for="remember" class="form-check-label" style="font-size:0.85rem; color:#666; cursor:pointer;">Ingat Saya</label>
            </div>
            @if(Route::has('password.request'))
                <a href="{{ route('password.request') }}" style="font-size:0.85rem; color:var(--oti-red); text-decoration:none; font-weight:500;">
                    Lupa Password?
                </a>
            @endif
        </div>

        <button type="submit" class="btn w-100 py-2 fw-semibold" style="border-radius:10px; background:var(--oti-red); color:#fff; border:none; font-size:0.95rem; transition:all 0.2s; box-shadow:0 4px 14px rgba(229,57,53,0.3);"
            onmouseover="this.style.background='#C62828'; this.style.transform='translateY(-1px)';"
            onmouseout="this.style.background='var(--oti-red)'; this.style.transform='none';">
            <i class="bi bi-box-arrow-in-right me-2"></i>Login
        </button>
    </form>

    <script>
        function togglePassword() {
            let pwd = document.getElementById('password');
            let icon = document.getElementById('toggleIcon');
            if (pwd.type === 'password') {
                pwd.type = 'text';
                icon.className = 'bi bi-eye-slash';
            } else {
                pwd.type = 'password';
                icon.className = 'bi bi-eye';
            }
        }
    </script>
</x-guest-layout>
