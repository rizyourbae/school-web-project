<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('code') - @yield('title') | MAN 2 Samarinda</title>
    <link href="{{ asset('assets/img/icon-man2.png') }}" rel="icon">
    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f3faf6 0%, #ffffff 55%, #eef7f3 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            color: #1f2937;
            padding: 1.5rem;
        }
        .error-card {
            max-width: 560px;
            width: 100%;
            background: #ffffff;
            border: 1px solid #d1fae5;
            border-radius: 1.25rem;
            box-shadow: 0 20px 45px rgba(8, 145, 94, 0.08);
            padding: 2.5rem 2rem;
            text-align: center;
        }
        .error-code {
            font-size: 4.25rem;
            font-weight: 800;
            line-height: 1;
            color: #08915e;
            letter-spacing: -0.04em;
        }
        .btn-madrasah {
            background-color: #08915e;
            border-color: #08915e;
            color: #ffffff;
        }
        .btn-madrasah:hover {
            background-color: #06744b;
            border-color: #06744b;
            color: #ffffff;
        }
    </style>
</head>

<body>
    <main class="error-card">
        <a href="{{ url('/') }}" class="d-inline-block mb-4">
            <img src="{{ asset('assets/img/header-man2.png') }}" alt="MAN 2 Samarinda" style="height: 48px;">
        </a>
        <div class="error-code mb-2">@yield('code')</div>
        <h1 class="h4 fw-bold mb-2">@yield('title')</h1>
        <p class="text-muted mb-4">@yield('message')</p>
        <div class="d-flex flex-wrap gap-2 justify-content-center">
            <a href="{{ url('/') }}" class="btn btn-madrasah rounded-pill px-4">
                <i class="bi bi-house-door me-1"></i> Kembali ke Beranda
            </a>
            <a href="{{ url('/berita') }}" class="btn btn-outline-success rounded-pill px-4">
                <i class="bi bi-newspaper me-1"></i> Lihat Berita
            </a>
        </div>
    </main>
</body>

</html>
