<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'OWMS') }} - OTI Workforce Management</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="min-vh-100 d-flex align-items-center justify-content-center p-3" style="background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #212121 100%);">
        <div class="row w-100 m-0" style="max-width:1000px;">
            {{-- Left: Brand --}}
            <div class="col-lg-5 d-none d-lg-flex flex-column align-items-center justify-content-center text-center p-5 position-relative overflow-hidden" style="background:rgba(255,255,255,0.03); border-radius:20px 0 0 20px;">
                <div style="position:absolute; top:-60px; right:-60px; width:200px; height:200px; border-radius:50%; background:rgba(229,57,53,0.08);"></div>
                <div style="position:absolute; bottom:-80px; left:-40px; width:180px; height:180px; border-radius:50%; background:rgba(255,193,7,0.05);"></div>

                <div style="width:72px; height:72px; border-radius:18px; background:linear-gradient(135deg, var(--oti-red), #C62828); display:flex; align-items:center; justify-content:center; box-shadow:0 8px 24px rgba(229,57,53,0.3);">
                    <i class="bi bi-egg-fried" style="font-size:2.2rem; color:var(--oti-yellow);"></i>
                </div>

                <h2 class="font-heading text-white mt-3 mb-1" style="font-weight:700; font-size:1.5rem;">OTI Fried Chicken</h2>
                <p class="text-white-50 small" style="opacity:0.7;">Workforce Management System</p>

                <hr class="w-50 my-4" style="border-color:rgba(255,255,255,0.08);">

                <div class="d-flex flex-column gap-2 w-100" style="max-width:200px;">
                    <div class="d-flex align-items-center gap-2 px-3 py-2" style="background:rgba(255,255,255,0.05); border-radius:8px;">
                        <i class="bi bi-people-fill small" style="color:var(--oti-yellow);"></i>
                        <span class="small text-white-50">29 Cabang</span>
                    </div>
                    <div class="d-flex align-items-center gap-2 px-3 py-2" style="background:rgba(255,255,255,0.05); border-radius:8px;">
                        <i class="bi bi-calendar-check small" style="color:var(--oti-yellow);"></i>
                        <span class="small text-white-50">Shift Management</span>
                    </div>
                    <div class="d-flex align-items-center gap-2 px-3 py-2" style="background:rgba(255,255,255,0.05); border-radius:8px;">
                        <i class="bi bi-geo-alt-fill small" style="color:var(--oti-yellow);"></i>
                        <span class="small text-white-50">GPS Absensi</span>
                    </div>
                    <div class="d-flex align-items-center gap-2 px-3 py-2" style="background:rgba(255,255,255,0.05); border-radius:8px;">
                        <i class="bi bi-file-earmark-text small" style="color:var(--oti-yellow);"></i>
                        <span class="small text-white-50">Payroll Export</span>
                    </div>
                </div>
            </div>

            {{-- Right: Form --}}
            <div class="col-lg-7 d-flex align-items-center justify-content-center p-4 p-lg-5" style="background:var(--card); border-radius:0 20px 20px 0;">
                <div style="width:100%; max-width:400px;">
                    {{-- Mobile header --}}
                    <div class="text-center mb-4 d-lg-none">
                        <div style="width:56px; height:56px; border-radius:14px; background:var(--oti-red); display:inline-flex; align-items:center; justify-content:center; margin-bottom:10px;">
                            <i class="bi bi-egg-fried" style="font-size:1.6rem; color:var(--oti-yellow);"></i>
                        </div>
                        <h5 class="font-heading fw-bold mb-0" style="color:var(--oti-dark);">OTI Fried Chicken</h5>
                        <p class="text-muted small">Workforce Management System</p>
                        <hr style="border-color:#eee;">
                    </div>
                    {{ $slot }}
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
