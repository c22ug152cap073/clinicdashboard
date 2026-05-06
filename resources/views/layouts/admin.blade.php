<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin — ClinicDash')</title>
    
    <!-- Google Fonts: Outfit -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        :root {
            --primary-sky: #0ea5e9;
            --primary-sky-light: #e0f2fe;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --admin-bg: #f0f9ff;
            --card-bg: #ffffff;
            --border-color: #bae6fd;
        }

        [data-bs-theme="dark"] {
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --admin-bg: #020617;
            --card-bg: #0f172a;
            --border-color: #1e293b;
            --primary-sky-light: rgba(14, 165, 233, 0.15);
        }

        body {
            font-family: 'Outfit', sans-serif;
            color: var(--text-main);
            background: var(--admin-bg);
            margin: 0;
            padding: 0;
            overflow: hidden;
            transition: background-color 0.3s, color 0.3s;
        }
        
        .app-container {
            display: flex;
            width: 100vw;
            height: 100vh;
        }

        /* Sidebar Styles — Sky Blue & White */
        .sidebar {
            width: 260px;
            background: var(--card-bg);
            border-right: 1px solid var(--border-color);
            color: var(--text-main);
            display: flex;
            flex-direction: column;
            transition: all 0.3s;
            z-index: 1000;
            box-shadow: 4px 0 16px rgba(14, 165, 233, 0.06);
        }
        .sidebar-header {
            padding: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 1.25rem;
            font-weight: 800;
            border-bottom: 1px solid #e0f2fe;
            color: #0ea5e9;
        }
        .sidebar-nav {
            flex: 1;
            padding: 1.5rem 0.75rem;
        }
        .nav-link-custom {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.85rem 1.25rem;
            color: #64748b;
            text-decoration: none;
            font-weight: 500;
            border-radius: 12px;
            transition: all 0.2s;
            margin-bottom: 0.25rem;
        }
        .nav-link-custom:hover {
            background: #e0f2fe;
            color: #0ea5e9;
        }
        .nav-link-custom.active {
            background: linear-gradient(135deg, #0ea5e9, #38bdf8);
            color: #fff;
            box-shadow: 0 4px 12px rgba(14, 165, 233, 0.3);
        }

        /* Main Content */
        .main-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }
        .top-navbar {
            height: 70px;
            background: var(--card-bg);
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2rem;
        }
        .search-box {
            position: relative;
            width: 300px;
        }
        .search-box input {
            background: var(--admin-bg);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            padding-left: 2.5rem;
            height: 40px;
            font-size: 0.9rem;
        }
        .search-box input:focus {
            outline: none;
            border-color: #0ea5e9;
            box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.15);
        }
        .search-box i {
            position: absolute;
            left: 0.85rem;
            top: 50%;
            transform: translateY(-50%);
            color: #7dd3fc;
            z-index: 10;
        }

        .search-results-dropdown {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            margin-top: 8px;
            box-shadow: 0 10px 25px rgba(14, 165, 233, 0.15);
            display: none;
            z-index: 1050;
            overflow: hidden;
            max-height: 300px;
            overflow-y: auto;
        }

        .search-result-item {
            padding: 0.75rem 1rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: var(--text-main);
            text-decoration: none;
            font-size: 0.9rem;
            transition: all 0.2s;
            border-bottom: 1px solid var(--primary-sky-light);
        }

        .search-result-item:last-child {
            border-bottom: none;
        }

        .search-result-item:hover, .search-result-item.active {
            background: var(--primary-sky-light);
            color: var(--primary-sky);
        }

        .search-result-item i {
            position: static;
            transform: none;
            color: var(--primary-sky);
            font-size: 1.1rem;
        }

        .content-area {
            flex: 1;
            overflow-y: auto;
            padding: 2rem;
        }

        /* Common Components */
        .glass-card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 20px;
            padding: 1.5rem;
            box-shadow: 0 4px 6px -1px rgba(14, 165, 233, 0.06);
        }

        .form-control-modern {
            background: var(--admin-bg);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 0.55rem 1rem;
            font-size: 0.9rem;
            transition: all 0.2s;
            color: var(--text-main);
        }
        .form-control-modern:focus {
            background: #fff;
            border-color: #0ea5e9;
            box-shadow: 0 0 0 4px rgba(14, 165, 233, 0.1);
        }
        .form-control-modern::placeholder {
            color: #94a3b8;
            opacity: 0.7;
        }

        .input-group-modern {
            position: relative;
            display: flex;
            align-items: center;
        }
        .input-group-modern i {
            position: absolute;
            left: 1rem;
            color: #0ea5e9;
            z-index: 10;
            font-size: 1.1rem;
        }
        .input-group-modern .form-control-modern {
            padding-left: 2.8rem;
            width: 100%;
        }

        .form-label-modern {
            font-size: 0.75rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #0ea5e9;
            margin-bottom: 0.5rem;
            display: block;
        }

        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #f0f9ff; }
        ::-webkit-scrollbar-thumb { background: #bae6fd; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #7dd3fc; }
        /* Export Buttons Shared */
    .btn-export {
        display: inline-flex;
        align-items: center;
        padding: 0.5rem 1.25rem;
        border-radius: 12px;
        font-size: 0.88rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        border: 1px solid transparent;
    }
    .btn-excel {
        background: #f0fdf4;
        color: #16a34a;
        border-color: #bbf7d0;
    }
    .btn-excel:hover {
        background: #16a34a;
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(22, 163, 74, 0.2);
    }
    .btn-pdf {
        background: #fef2f2;
        color: #dc2626;
        border-color: #fecaca;
    }
    .btn-pdf:hover {
        background: #dc2626;
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(220, 38, 38, 0.2);
    }
</style>
    @stack('styles')
</head>
<body>

<div class="app-container">
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <div style="background: linear-gradient(135deg,#0ea5e9,#38bdf8); width: 36px; height: 36px; border-radius: 10px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 10px rgba(14,165,233,0.3);">
                <i class="bi bi-hospital-fill text-white"></i>
            </div>
            ClinicDash
        </div>
        
        <div class="sidebar-nav">
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="nav-link-custom {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill"></i> Dashboard
                </a>
                <a href="{{ route('receptionist.dashboard') }}" class="nav-link-custom {{ request()->routeIs('receptionist.*') ? 'active' : '' }}">
                    <i class="bi bi-front"></i> Patient Registration
                </a>
                <a href="{{ route('admin.staff.index') }}" class="nav-link-custom {{ request()->routeIs('admin.staff.*') ? 'active' : '' }}">
                    <i class="bi bi-people-fill"></i> Staff Members
                </a>
                <a href="{{ route('doctor.dashboard') }}" class="nav-link-custom {{ request()->routeIs('doctor.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-person-badge-fill"></i> Physician Portal
                </a>
                <a href="{{ route('admin.patients.index') }}" class="nav-link-custom {{ request()->routeIs('admin.patients.index') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-medical-fill"></i> Patient Records
                </a>
                <a href="{{ route('admin.patients.booked') }}" class="nav-link-custom {{ request()->routeIs('admin.patients.booked') ? 'active' : '' }}">
                    <i class="bi bi-calendar-check-fill"></i> Booked Patients
                </a>
                <a href="{{ route('admin.settings.index') }}" class="nav-link-custom {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                    <i class="bi bi-gear-fill"></i> Clinic Settings
                </a>
            @elseif(auth()->user()->role === 'doctor')
                <a href="{{ route('doctor.dashboard') }}" class="nav-link-custom {{ request()->routeIs('doctor.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-house-door-fill"></i> Doctor Home
                </a>
                <a href="{{ route('doctor.patients') }}" class="nav-link-custom {{ request()->routeIs('doctor.patients') ? 'active' : '' }}">
                    <i class="bi bi-people-fill"></i> My Patients
                </a>
            @elseif(auth()->user()->role === 'receptionist')
                <a href="{{ route('receptionist.dashboard') }}" class="nav-link-custom {{ request()->routeIs('receptionist.dashboard') && request()->get('type') !== 'old' ? 'active' : '' }}">
                    <i class="bi bi-grid-fill"></i> Register New Patient
                </a>
                <a href="{{ route('receptionist.dashboard', ['type' => 'old']) }}" class="nav-link-custom {{ request()->get('type') === 'old' ? 'active' : '' }}">
                    <i class="bi bi-person-lines-fill"></i> Returning Patient
                </a>
                <a href="{{ route('receptionist.doctors.index') }}" class="nav-link-custom {{ request()->routeIs('receptionist.doctors.index') ? 'active' : '' }}">
                    <i class="bi bi-calendar2-check-fill"></i> Doctor Availability
                </a>
            @endif
            
            <div style="margin-top: 2rem; padding: 0 1.25rem;">
                <p style="font-size: 0.75rem; font-weight: 800; color: #7dd3fc; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 1rem;">Profile</p>
                <div class="d-flex align-items-center gap-3 p-2 rounded-3" style="background: var(--admin-bg); border: 1px solid var(--border-color);">
                    <div style="width: 40px; height: 40px; border-radius: 10px; background: linear-gradient(135deg,#0ea5e9,#38bdf8); display: flex; align-items: center; justify-content: center; font-weight: 800; color: #fff;">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <div style="overflow: hidden;">
                        <p style="margin: 0; font-size: 0.85rem; font-weight: 700; white-space: nowrap; text-overflow: ellipsis; color: #0f172a;">{{ auth()->user()->name }}</p>
                        <p style="margin: 0; font-size: 0.7rem; color: #0ea5e9; text-transform: capitalize; font-weight: 600;">{{ auth()->user()->role }}</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div style="padding: 1.5rem;">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn w-100 border-0 rounded-3 d-flex align-items-center justify-content-center gap-2" style="background: #fee2e2; color: #dc2626; font-weight: 600;">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-wrapper">
        <div class="top-navbar">
            <div class="d-none d-md-block">
                <h5 class="fw-bold m-0" style="color: #0369a1;">Good Morning, {{ auth()->user()->name }}!</h5>
                <p class="text-muted small m-0">Here's what's happening in the clinic today.</p>
            </div>

            <div class="search-box mx-auto">
                <i class="bi bi-search"></i>
                <input type="text" id="pageSearch" class="form-control" 
                       placeholder="Search dashboard or this page..." 
                       onkeyup="handleSearch(event)"
                       autocomplete="off">
                <div id="searchResults" class="search-results-dropdown"></div>
            </div>
            
            <div class="d-flex align-items-center gap-3">
                <div id="searchCounter" class="badge text-white border-0 px-3 py-2 rounded-pill" style="display:none; font-size: 0.75rem; background: #0ea5e9;"></div>

                <div class="vr mx-2"></div>
                <div class="text-end d-none d-lg-block">
                    <p class="m-0 small fw-bold text-uppercase" style="letter-spacing: 0.05em; font-size: 0.65rem; color: #0ea5e9;">Session Active</p>
                    <p class="m-0 small text-muted" style="font-size: 0.75rem;">{{ now()->format('D, d M Y') }}</p>
                </div>
            </div>
        </div>

        <div class="content-area">
            @yield('content')
        </div>
    </div>
    </div>
</div>

@yield('content_after')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const dashboardPages = [
        { name: 'Dashboard', url: "{{ route('admin.dashboard') }}", icon: 'bi-grid-1x2-fill', keywords: ['dashboard', 'admin', 'home'], roles: ['admin'] },
        { name: 'Reception Portal', url: "{{ route('receptionist.dashboard') }}", icon: 'bi-front', keywords: ['reception', 'intake', 'entry'], roles: ['admin', 'receptionist'] },
        { name: 'New Patient Entry', url: "{{ route('receptionist.dashboard') }}", icon: 'bi-grid-fill', keywords: ['new', 'registration'], roles: ['admin', 'receptionist'] },
        { name: 'Returning Patient', url: "{{ route('receptionist.dashboard', ['type' => 'old']) }}", icon: 'bi-person-lines-fill', keywords: ['returning', 'old', 'lookup'], roles: ['admin', 'receptionist'] },
        { name: 'Staff Members', url: "{{ route('admin.staff.index') }}", icon: 'bi-people-fill', keywords: ['staff', 'doctors', 'nurses', 'employees', 'management'], roles: ['admin'] },
        { name: 'Physician Portal', url: "{{ route('doctor.dashboard') }}", icon: 'bi-person-badge-fill', keywords: ['physician', 'doctor', 'doctor home'], roles: ['admin', 'doctor'] },
        { name: 'My Patients', url: "{{ route('doctor.patients') }}", icon: 'bi-people-fill', keywords: ['my patients', 'patients list'], roles: ['admin', 'doctor'] },
        { name: 'Booked Patients', url: "{{ route('admin.patients.booked') }}", icon: 'bi-calendar-check-fill', keywords: ['booked', 'scheduled', 'appointments'], roles: ['admin'] },
        { name: 'Medical Records', url: "{{ route('admin.patients.index') }}", icon: 'bi-file-earmark-medical-fill', keywords: ['records', 'medical', 'patients', 'history'], roles: ['admin', 'doctor', 'receptionist'] },
        { name: 'System Settings', url: "{{ route('admin.settings.index') }}", icon: 'bi-gear-fill', keywords: ['settings', 'system', 'clinic', 'config'], roles: ['admin'] },
        { name: 'Doctor Availability', url: "{{ route('receptionist.doctors.index') }}", icon: 'bi-calendar2-check-fill', keywords: ['availability', 'calendar', 'schedule'], roles: ['admin', 'receptionist'] }
    ];

    let selectedIndex = -1;
    // Global Search Bridge
    window.pageSearchHandler = null;

    document.addEventListener('DOMContentLoaded', function() {
        const input = document.getElementById('pageSearch');
        const path = window.location.pathname;
        
        // Update placeholder based on page
        if (path.includes('staff')) {
            input.placeholder = "Search staff or navigate dashboard...";
        } else if (path.includes('patients')) {
            input.placeholder = "Filter patients or navigate dashboard...";
        } else if (path.includes('settings')) {
            input.placeholder = "Search settings or navigate dashboard...";
        }
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.search-box')) {
                document.getElementById('searchResults').style.display = 'none';
            }
        });
    });

    function handleSearch(event) {
        const query = event.target.value.toLowerCase();
        const resultsContainer = document.getElementById('searchResults');
        
        if (event.key === 'ArrowDown') {
            selectedIndex++;
            updateSelection();
            return;
        } else if (event.key === 'ArrowUp') {
            selectedIndex--;
            updateSelection();
            return;
        } else if (event.key === 'Enter') {
            const activeItem = resultsContainer.querySelector('.search-result-item.active');
            if (activeItem) {
                window.location.href = activeItem.href;
                return;
            } else if (window.pageSearchHandler) {
                // If on a searchable page, Enter triggers the database search
                window.pageSearchHandler(query);
                resultsContainer.style.display = 'none';
                return;
            }
            return;
        }

        // Filter global pages for dropdown
        const userRole = "{{ auth()->user()->role }}";
        const matches = dashboardPages.filter(page => {
            return page.roles.includes(userRole) && 
                   (page.name.toLowerCase().includes(query) || 
                    page.keywords.some(k => k.includes(query)));
        });

        // Show navigation results
        if (query.length > 1 && matches.length > 0) {
            resultsContainer.innerHTML = matches.map((page, index) => `
                <a href="${page.url}" class="search-result-item" data-index="${index}">
                    <i class="bi ${page.icon}"></i>
                    <span>${page.name}</span>
                </a>
            `).join('');
            resultsContainer.style.display = 'block';
            selectedIndex = -1;
        } else {
            resultsContainer.style.display = 'none';
        }

        // Real-time dynamic search
        if (window.pageSearchHandler) {
            // Debounce database search
            clearTimeout(window.searchDebounce);
            window.searchDebounce = setTimeout(() => {
                window.pageSearchHandler(query);
            }, 400);
        } else {
            // Fallback to client-side filtering
            filterPageContent(query);
        }
    }

    function updateSelection() {
        const items = document.querySelectorAll('.search-result-item');
        if (selectedIndex >= items.length) selectedIndex = 0;
        if (selectedIndex < 0) selectedIndex = items.length - 1;

        items.forEach((item, index) => {
            if (index === selectedIndex) {
                item.classList.add('active');
                item.scrollIntoView({ block: 'nearest' });
            } else {
                item.classList.remove('active');
            }
        });
    }

    function filterPageContent(query) {
        const counter = document.getElementById('searchCounter');
        let matchCount = 0;

        // Target common data containers
        const items = document.querySelectorAll('.staff-card-modern, .patient-card-modern, tbody tr, .glass-card:not(.text-center)');

        items.forEach(item => {
            const text = item.innerText.toLowerCase();
            if (text.includes(query)) {
                item.style.display = "";
                matchCount++;
            } else {
                item.style.display = "none";
            }
        });

        // Update counter UI
        if (query.length > 0) {
            counter.style.display = "block";
            counter.innerText = `${matchCount} in page`;
        } else {
            counter.style.display = "none";
        }
    }
</script>
@stack('scripts')

</body>
</html>
