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
    <div class="container-fluid vh-100 d-flex p-0" style="background: var(--bg);">
        <div class="row w-100 m-0">
            {{-- Left: Brand Panel --}}
            <div class="col-lg-6 d-none d-lg-flex flex-column position-relative overflow-hidden" style="background: linear-gradient(160deg, #1a1a2e 0%, #16213e 40%, #212121 100%);">
                {{-- Decorative circles --}}
                <div style="position:absolute; top:-80px; right:-80px; width:300px; height:300px; border-radius:50%; background:rgba(229,57,53,0.12);"></div>
                <div style="position:absolute; bottom:-100px; left:-60px; width:250px; height:250px; border-radius:50%; background:rgba(255,193,7,0.06);"></div>

                <div class="flex-grow-1 d-flex flex-column align-items-center justify-content-center p-5" style="position:relative; z-index:1;">
                    {{-- Logo icon --}}
                    <div class="mb-4" style="width:90px; height:90px; border-radius:20px; background:linear-gradient(135deg, var(--oti-red), #C62828); display:flex; align-items:center; justify-content:center; box-shadow:0 8px 32px rgba(229,57,53,0.3);">
                        <i class="bi bi-egg-fried" style="font-size:2.8rem; color:var(--oti-yellow);"></i>
                    </div>

                    <h1 class="font-heading text-white text-center" style="font-weight:700; font-size:2rem; letter-spacing:-0.5px;">
                        OTI Fried Chicken
                    </h1>
                    <p class="text-white-50 text-center mt-2 mb-5" style="font-size:1rem; max-width:320px; line-height:1.6;">
                        Workforce Management System — Kelola shift, absensi GPS, cuti, dan payroll dalam satu platform.
                    </p>

                    {{-- Feature badges --}}
                    <div class="d-flex flex-wrap gap-3 justify-content-center" style="max-width:400px;">
                        <div class="d-flex align-items-center gap-2 px-3 py-2" style="background:rgba(255,255,255,0.06); border-radius:10px; backdrop-filter:blur(8px);">
                            <i class="bi bi-people-fill" style="color:var(--oti-yellow);"></i>
                            <span class="small text-white-50 fw-semibold">29 Cabang</span>
                        </div>
                        <div class="d-flex align-items-center gap-2 px-3 py-2" style="background:rgba(255,255,255,0.06); border-radius:10px; backdrop-filter:blur(8px);">
                            <i class="bi bi-calendar-check" style="color:var(--oti-yellow);"></i>
                            <span class="small text-white-50 fw-semibold">Shift Management</span>
                        </div>
                        <div class="d-flex align-items-center gap-2 px-3 py-2" style="background:rgba(255,255,255,0.06); border-radius:10px; backdrop-filter:blur(8px);">
                            <i class="bi bi-geo-alt-fill" style="color:var(--oti-yellow);"></i>
                            <span class="small text-white-50 fw-semibold">GPS Absensi</span>
                        </div>
                        <div class="d-flex align-items-center gap-2 px-3 py-2" style="background:rgba(255,255,255,0.06); border-radius:10px; backdrop-filter:blur(8px);">
                            <i class="bi bi-file-earmark-text" style="color:var(--oti-yellow);"></i>
                            <span class="small text-white-50 fw-semibold">Payroll Export</span>
                        </div>
                    </div>
                </div>

                {{-- Footer --}}
                <div class="text-center pb-4" style="position:relative; z-index:1;">
                    <p class="text-white-50 small mb-0" style="opacity:0.4;">&copy; {{ date('Y') }} OTI Fried Chicken</p>
                </div>
            </div>

            {{-- Right: Form Panel --}}
            <div class="col-lg-6 d-flex align-items-center justify-content-center p-4" style="background: var(--bg);">
                <div style="width:100%; max-width:420px;">
                    {{-- Mobile logo --}}
                    <div class="text-center mb-4 d-lg-none">
                        <div style="width:60px; height:60px; border-radius:16px; background:var(--oti-red); display:inline-flex; align-items:center; justify-content:center; margin-bottom:12px;">
                            <i class="bi bi-egg-fried" style="font-size:1.8rem; color:var(--oti-yellow);"></i>
                        </div>
                        <h4 class="font-heading fw-bold" style="color:var(--oti-dark);">OTI Fried Chicken</h4>
                        <p class="text-muted small">Workforce Management System</p>
                    </div>

                    {{-- Form card --}}
                    <div style="background:var(--card); border-radius:16px; padding:36px 32px; box-shadow:0 1px 4px rgba(0,0,0,0.06), 0 8px 24px rgba(0,0,0,0.04);">
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
