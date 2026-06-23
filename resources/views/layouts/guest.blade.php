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
            <div class="col-lg-6 d-none d-lg-flex flex-column align-items-center justify-content-center p-5" style="background: linear-gradient(135deg, var(--oti-dark) 0%, #424242 100%);">
                <div class="text-center mb-4">
                    <h1 class="font-heading text-white" style="font-size:4rem;">
                        <i class="bi bi-egg-fried" style="color:var(--oti-yellow);"></i>
                    </h1>
                    <h2 class="font-heading text-white mt-3" style="font-weight:700; font-size:1.75rem;">OTI Fried Chicken</h2>
                    <p class="text-white-50 mt-2" style="font-size:1rem;">Workforce Management System</p>
                </div>
                <div class="d-flex gap-3 text-white-50" style="max-width:400px;">
                    <div class="text-center p-3" style="background:rgba(255,255,255,0.06); border-radius:12px; flex:1;">
                        <i class="bi bi-people fs-3"></i>
                        <div class="small mt-1 fw-semibold">29 Cabang</div>
                    </div>
                    <div class="text-center p-3" style="background:rgba(255,255,255,0.06); border-radius:12px; flex:1;">
                        <i class="bi bi-clock fs-3"></i>
                        <div class="small mt-1 fw-semibold">Shift Management</div>
                    </div>
                    <div class="text-center p-3" style="background:rgba(255,255,255,0.06); border-radius:12px; flex:1;">
                        <i class="bi bi-geo-alt fs-3"></i>
                        <div class="small mt-1 fw-semibold">GPS Absensi</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 d-flex align-items-center justify-content-center p-4">
                <div style="width:100%; max-width:400px;">
                    <div class="text-center mb-4 d-lg-none">
                        <h1 class="font-heading" style="color:var(--oti-red); font-weight:700; font-size:2rem;">
                            <i class="bi bi-egg-fried"></i> OWMS
                        </h1>
                    </div>
                    {{ $slot }}
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
