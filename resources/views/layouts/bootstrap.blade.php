<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name'))</title>
    
    <!-- Google Fonts: Outfit -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        :root {
            --primary: #0ea5e9;
            --primary-soft: rgba(14, 165, 233, 0.08);
            --bg-body: #f8fafc;
            --card-bg: #ffffff;
            --card-border: #e2e8f0;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --accent-green: #22c55e;
            --accent-green-soft: rgba(34, 197, 94, 0.1);
        }
        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-main);
            min-height: 100vh;
        }
        .navbar {
            background: rgba(255, 255, 255, 0.8) !important;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--card-border);
        }
        .navbar .btn-outline-light {
            color: var(--text-main);
            border-color: var(--card-border);
        }
        .navbar .btn-outline-light:hover {
            background-color: var(--bg-body);
            color: var(--primary);
        }
        .card {
            background-color: var(--card-bg);
            border: 1px solid var(--card-border);
            color: var(--text-main);
            border-radius: 24px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .card-header {
            background-color: transparent !important;
            border-bottom: 1px solid var(--card-border);
            color: var(--text-main);
            font-weight: 700;
            padding: 1.25rem 1.5rem;
        }
        .table {
            color: var(--text-main);
        }
        .table thead th {
            background-color: #f1f5f9;
            border-bottom: 1px solid var(--card-border);
            color: var(--text-muted);
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.7rem;
            letter-spacing: 0.1em;
            padding: 1rem 1.5rem;
        }
        .table td {
            border-bottom: 1px solid var(--card-border);
            padding: 1rem 1.5rem;
            vertical-align: middle;
        }
        .btn-primary {
            background: linear-gradient(135deg, #0ea5e9 0%, #2563eb 100%);
            border: none;
            border-radius: 14px;
            font-weight: 700;
            padding: 0.75rem 1.5rem;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(37, 99, 235, 0.3);
            filter: brightness(1.1);
        }
    </style>
</head>
<body style="background-color: #f0f9ff; font-family: 'Outfit', sans-serif;">

<nav style="background: #ffffff; border-bottom: 1px solid #bae6fd; padding: 0.85rem 0;" class="mb-4">
    <div class="container d-flex justify-content-between align-items-center">

        {{-- Brand --}}
        <a href="{{ route('home') }}" style="display:flex; align-items:center; gap:0.6rem; text-decoration:none;">
            <div style="width:34px; height:34px; background: #0ea5e9; border-radius:10px; display:flex; align-items:center; justify-content:center;">
                <i class="bi bi-hospital-fill" style="color:white; font-size:1rem;"></i>
            </div>
            <span style="font-weight:800; font-size:1.1rem; color:#0284c7; letter-spacing:-0.02em;">ClinicDash</span>
        </a>

        {{-- Right Actions --}}
        <div class="d-flex align-items-center gap-2">
            @if(auth()->check() && !request()->routeIs('login.*'))
                <form action="{{ route('logout') }}" method="post" class="m-0">
                    @csrf
                    <button type="submit"
                        style="background:#fee2e2; color:#dc2626; border:none; border-radius:10px; padding:0.4rem 1rem; font-family:'Outfit',sans-serif; font-weight:600; font-size:0.875rem; cursor:pointer; transition:all 0.2s;"
                        onmouseover="this.style.background='#dc2626'; this.style.color='#fff';"
                        onmouseout="this.style.background='#fee2e2'; this.style.color='#dc2626';">
                        <i class="bi bi-box-arrow-right me-1"></i> Log out
                    </button>
                </form>
            @elseif(!request()->routeIs('login.*'))
                <a href="javascript:history.back()"
                   style="background:#e0f2fe; color:#0284c7; border-radius:10px; padding:0.4rem 1rem; font-weight:600; font-size:0.875rem; text-decoration:none; transition:all 0.2s;">
                    <i class="bi bi-arrow-left me-1"></i> Back
                </a>
            @endif
        </div>
    </div>
</nav>

<main class="container pb-5">
    {{-- Success --}}
    @if(session('status'))
        <div class="alert alert-dismissible fade show mb-4" role="alert"
             style="background:#f0fdf4; border:1px solid #bbf7d0; color:#15803d; border-radius:14px; font-weight:500;">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    {{-- Error --}}
    @if(session('error'))
        <div class="alert alert-dismissible fade show mb-4" role="alert"
             style="background:#fef2f2; border:1px solid #fecaca; color:#dc2626; border-radius:14px; font-weight:500;">
            <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    {{-- Warning --}}
    @if(session('warning'))
        <div class="alert alert-dismissible fade show mb-4" role="alert"
             style="background:#fffbeb; border:1px solid #fde68a; color:#b45309; border-radius:14px; font-weight:500;">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('warning') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
</body>
</html>
