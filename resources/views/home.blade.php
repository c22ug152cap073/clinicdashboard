<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clinic Dashboard | Healthcare Portal</title>

    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --sky: #0ea5e9;
            --sky-dark: #0284c7;
            --sky-deeper: #075985;
            --sky-light: #e0f2fe;
            --sky-soft: #f0f9ff;
            --white: #ffffff;
            --text-dark: #0f172a;
            --text-mid: #334155;
            --text-muted: #64748b;
            --border: #e0f2fe;
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Outfit', sans-serif;
            background: var(--white);
            color: var(--text-dark);
            overflow-x: hidden;
        }

        /* ─── NAVBAR ─── */
        nav {
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 100;
            background: rgba(255,255,255,0.85);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border);
            padding: 1rem 5%;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .nav-brand {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            font-size: 1.25rem;
            font-weight: 800;
            color: var(--sky-dark);
            letter-spacing: -0.03em;
            text-decoration: none;
        }

        .nav-brand .logo-box {
            width: 36px; height: 36px;
            background: var(--sky);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            color: white;
            font-size: 1rem;
        }

        .nav-cta {
            background: var(--sky);
            color: white;
            border: none;
            border-radius: 50px;
            padding: 0.55rem 1.4rem;
            font-family: 'Outfit', sans-serif;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.25s;
        }

        .nav-cta:hover {
            background: var(--sky-dark);
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(14,165,233,0.3);
            color: white;
        }

        /* ─── HERO ─── */
        .hero {
            min-height: 100vh;
            background: linear-gradient(160deg, var(--sky-soft) 0%, var(--white) 60%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 8rem 5% 5rem;
            position: relative;
            overflow: hidden;
        }

        /* Decorative circles */
        .hero::before {
            content: '';
            position: absolute;
            width: 700px; height: 700px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(14,165,233,0.08) 0%, transparent 70%);
            top: -150px; right: -150px;
            pointer-events: none;
        }

        .hero::after {
            content: '';
            position: absolute;
            width: 500px; height: 500px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(14,165,233,0.06) 0%, transparent 70%);
            bottom: -100px; left: -100px;
            pointer-events: none;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: var(--sky-light);
            color: var(--sky-dark);
            border: 1px solid #bae6fd;
            border-radius: 50px;
            padding: 0.4rem 1.1rem;
            font-size: 0.82rem;
            font-weight: 600;
            letter-spacing: 0.04em;
            margin-bottom: 1.75rem;
            animation: fadeDown 0.7s ease-out;
        }

        .hero-badge .dot {
            width: 7px; height: 7px;
            background: var(--sky);
            border-radius: 50%;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(1.3); }
        }

        .hero-title {
            font-size: clamp(2.8rem, 7vw, 5.5rem);
            font-weight: 900;
            letter-spacing: -0.04em;
            line-height: 1.05;
            color: var(--text-dark);
            margin-bottom: 1.25rem;
            animation: fadeDown 0.8s ease-out 0.1s both;
        }

        .hero-title span {
            color: var(--sky);
        }

        .hero-sub {
            font-size: clamp(1rem, 2vw, 1.25rem);
            font-weight: 400;
            color: var(--text-muted);
            max-width: 560px;
            line-height: 1.7;
            margin-bottom: 2.75rem;
            animation: fadeDown 0.8s ease-out 0.2s both;
        }

        .hero-actions {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            justify-content: center;
            animation: fadeDown 0.8s ease-out 0.3s both;
            margin-bottom: 4rem;
        }

        .btn-main {
            background: var(--sky);
            color: white;
            border: none;
            border-radius: 50px;
            padding: 0.85rem 2.2rem;
            font-family: 'Outfit', sans-serif;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.25s;
            box-shadow: 0 8px 20px rgba(14,165,233,0.25);
        }

        .btn-main:hover {
            background: var(--sky-dark);
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(14,165,233,0.35);
            color: white;
        }

        .btn-outline {
            background: transparent;
            color: var(--sky-dark);
            border: 2px solid #bae6fd;
            border-radius: 50px;
            padding: 0.85rem 2.2rem;
            font-family: 'Outfit', sans-serif;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.25s;
        }

        .btn-outline:hover {
            background: var(--sky-light);
            border-color: var(--sky);
            color: var(--sky-dark);
        }

        /* Stats row */
        .stats-row {
            display: flex;
            gap: 2.5rem;
            justify-content: center;
            flex-wrap: wrap;
            animation: fadeDown 0.8s ease-out 0.4s both;
        }

        .stat-item {
            text-align: center;
        }

        .stat-value {
            font-size: 1.6rem;
            font-weight: 800;
            color: var(--sky-dark);
        }

        .stat-label {
            font-size: 0.82rem;
            color: var(--text-muted);
            font-weight: 500;
        }

        .stat-divider {
            width: 1px;
            background: var(--border);
            height: 40px;
            align-self: center;
        }

        /* ─── PORTAL SECTION ─── */
        .section {
            padding: 6rem 5%;
        }

        .section-label {
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            color: var(--sky);
            text-transform: uppercase;
            margin-bottom: 0.75rem;
        }

        .section-title {
            font-size: clamp(1.8rem, 4vw, 2.8rem);
            font-weight: 800;
            letter-spacing: -0.03em;
            color: var(--text-dark);
            margin-bottom: 0.75rem;
        }

        .section-sub {
            font-size: 1.05rem;
            color: var(--text-muted);
            max-width: 500px;
            margin: 0 auto 3rem;
            line-height: 1.7;
        }

        /* Portal cards */
        .portals-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            max-width: 1000px;
            margin: 0 auto;
        }

        .portal-card {
            background: var(--white);
            border: 1.5px solid var(--border);
            border-radius: 24px;
            padding: 2.5rem 2rem;
            text-align: center;
            text-decoration: none;
            color: var(--text-dark);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .portal-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, var(--sky-soft) 0%, transparent 100%);
            opacity: 0;
            transition: opacity 0.3s;
        }

        .portal-card:hover {
            border-color: var(--sky);
            transform: translateY(-6px);
            box-shadow: 0 20px 40px rgba(14,165,233,0.12);
            color: var(--text-dark);
        }

        .portal-card:hover::before { opacity: 1; }

        .portal-icon {
            width: 68px; height: 68px;
            background: var(--sky-light);
            border-radius: 20px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.8rem;
            margin: 0 auto 1.5rem;
            transition: all 0.3s;
            position: relative;
            z-index: 1;
        }

        .portal-card:hover .portal-icon {
            background: var(--sky);
            color: white;
            transform: scale(1.08);
        }

        .portal-name {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            position: relative; z-index: 1;
        }

        .portal-desc {
            font-size: 0.9rem;
            color: var(--text-muted);
            line-height: 1.6;
            position: relative; z-index: 1;
        }

        .portal-arrow {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            color: var(--sky);
            font-size: 0.85rem;
            font-weight: 600;
            margin-top: 1.25rem;
            opacity: 0;
            transition: opacity 0.3s;
            position: relative; z-index: 1;
        }

        .portal-card:hover .portal-arrow { opacity: 1; }

        /* ─── FEATURES ─── */
        .features-section {
            padding: 5rem 5%;
            background: var(--sky-soft);
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.5rem;
            max-width: 1000px;
            margin: 0 auto;
        }

        .feature-card {
            background: white;
            border-radius: 20px;
            padding: 2rem 1.5rem;
            border: 1px solid var(--border);
            transition: all 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 30px rgba(14,165,233,0.1);
        }

        .feature-icon {
            width: 48px; height: 48px;
            background: var(--sky-light);
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem;
            color: var(--sky-dark);
            margin-bottom: 1.1rem;
        }

        .feature-title {
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 0.4rem;
            color: var(--text-dark);
        }

        .feature-desc {
            font-size: 0.875rem;
            color: var(--text-muted);
            line-height: 1.6;
        }

        /* ─── INTAKE CTA ─── */
        .intake-section {
            padding: 5rem 5%;
            text-align: center;
        }

        .intake-card {
            background: linear-gradient(135deg, var(--sky) 0%, var(--sky-deeper) 100%);
            border-radius: 32px;
            padding: 4rem 3rem;
            max-width: 700px;
            margin: 0 auto;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .intake-card::before {
            content: '';
            position: absolute;
            width: 350px; height: 350px;
            border-radius: 50%;
            background: rgba(255,255,255,0.06);
            top: -100px; right: -80px;
        }

        .intake-card::after {
            content: '';
            position: absolute;
            width: 250px; height: 250px;
            border-radius: 50%;
            background: rgba(255,255,255,0.06);
            bottom: -80px; left: -60px;
        }

        .intake-card h2 {
            font-size: clamp(1.6rem, 4vw, 2.2rem);
            font-weight: 800;
            margin-bottom: 0.75rem;
            position: relative; z-index: 1;
        }

        .intake-card p {
            font-size: 1rem;
            opacity: 0.85;
            margin-bottom: 2rem;
            line-height: 1.7;
            position: relative; z-index: 1;
        }

        .btn-white {
            background: white;
            color: var(--sky-dark);
            border: none;
            border-radius: 50px;
            padding: 0.85rem 2.2rem;
            font-family: 'Outfit', sans-serif;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.25s;
            position: relative; z-index: 1;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }

        .btn-white:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 28px rgba(0,0,0,0.2);
            color: var(--sky-dark);
        }

        /* ─── FOOTER ─── */
        footer {
            background: var(--sky-soft);
            border-top: 1px solid var(--border);
            text-align: center;
            padding: 2rem 5%;
            font-size: 0.85rem;
            color: var(--text-muted);
        }

        footer strong { color: var(--sky-dark); }

        /* Animations */
        @keyframes fadeDown {
            from { opacity: 0; transform: translateY(-16px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* Scroll reveal */
        .reveal {
            opacity: 0;
            transform: translateY(24px);
            transition: opacity 0.7s ease, transform 0.7s ease;
        }

        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }

        @media (max-width: 640px) {
            .hero-actions { flex-direction: column; align-items: center; }
            .stats-row { gap: 1.5rem; }
            .stat-divider { display: none; }
        }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <nav>
        <a href="#" class="nav-brand">
            <div class="logo-box"><i class="bi bi-hospital-fill"></i></div>
            ClinicDash
        </a>
        <a href="{{ route('patients.create') }}" class="nav-cta">
            <i class="bi bi-calendar-plus"></i> Book Appointment
        </a>
    </nav>

    <!-- HERO -->
    <section class="hero">
        <div class="hero-badge">
            <span class="dot"></span>
            Modern Healthcare Management System
        </div>

        <h1 class="hero-title">
            Your Clinic,<br>
            <span>Smarter</span> Than Ever
        </h1>

        <p class="hero-sub">
            A unified platform for clinic administrators, doctors, and reception staff — designed for speed, clarity, and seamless patient care.
        </p>

        <div class="hero-actions">
            <a href="{{ route('patients.create') }}" class="btn-main">
                <i class="bi bi-calendar-check"></i> Book Appointment
            </a>
            <a href="{{ route('login.staff') }}" class="btn-outline">
                <i class="bi bi-box-arrow-in-right"></i> Staff Login
            </a>
        </div>

        <div class="stats-row">
            <div class="stat-item">
                <div class="stat-value">3</div>
                <div class="stat-label">User Roles</div>
            </div>
            <div class="stat-divider"></div>
            <div class="stat-item">
                <div class="stat-value">100%</div>
                <div class="stat-label">Web-Based</div>
            </div>
            <div class="stat-divider"></div>
            <div class="stat-item">
                <div class="stat-value">24/7</div>
                <div class="stat-label">Accessible</div>
            </div>
        </div>
    </section>

    <!-- PORTALS SECTION -->
    <section class="section text-center">
        <p class="section-label">Access Portals</p>
        <h2 class="section-title">Choose Your Portal</h2>
        <p class="section-sub">Each role has a dedicated, secure dashboard tailored to their specific workflows.</p>

        <div class="portals-grid reveal">
            <!-- Admin -->
            <a href="{{ route('login.admin') }}" class="portal-card">
                <div class="portal-icon">
                    <i class="bi bi-shield-lock-fill"></i>
                </div>
                <div class="portal-name">Admin Portal</div>
                <p class="portal-desc">Manage staff, patients, analytics, and all clinic operations from one place.</p>
                <div class="portal-arrow">Sign in <i class="bi bi-arrow-right"></i></div>
            </a>

            <!-- Staff -->
            <a href="{{ route('login.staff') }}" class="portal-card">
                <div class="portal-icon">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div class="portal-name">Staff Portal</div>
                <p class="portal-desc">Unified login for Doctors, Receptionists, and clinical support staff.</p>
                <div class="portal-arrow">Sign in <i class="bi bi-arrow-right"></i></div>
            </a>

            <!-- Patient Intake -->
            <a href="{{ route('patients.create') }}" class="portal-card">
                <div class="portal-icon">
                    <i class="bi bi-clipboard2-pulse-fill"></i>
                </div>
                <div class="portal-name">Book Appointment</div>
                <p class="portal-desc">Register yourself and book an appointment online in just a few steps.</p>
                <div class="portal-arrow">Get started <i class="bi bi-arrow-right"></i></div>
            </a>
        </div>
    </section>

    <!-- FEATURES SECTION -->
    <section class="features-section text-center">
        <p class="section-label">What We Offer</p>
        <h2 class="section-title">Everything in One Place</h2>
        <p class="section-sub">Built with all the tools your clinic needs to operate efficiently.</p>

        <div class="features-grid reveal">
            <div class="feature-card">
                <div class="feature-icon"><i class="bi bi-calendar2-check"></i></div>
                <div class="feature-title">Appointment Booking</div>
                <p class="feature-desc">Online self-registration with real-time status updates for patients.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="bi bi-person-lines-fill"></i></div>
                <div class="feature-title">Patient Management</div>
                <p class="feature-desc">Comprehensive patient records, history tracking, and lab reports.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="bi bi-file-earmark-arrow-down-fill"></i></div>
                <div class="feature-title">Excel & PDF Export</div>
                <p class="feature-desc">Export any record or report instantly in Excel or PDF formats.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="bi bi-envelope-check-fill"></i></div>
                <div class="feature-title">Email Notifications</div>
                <p class="feature-desc">Automated email alerts for bookings, confirmations, and cancellations.</p>
            </div>
        </div>
    </section>

    <!-- INTAKE CTA -->
    <section class="intake-section">
        <div class="intake-card reveal">
            <h2>Need to See a Doctor?</h2>
            <p>Book your appointment online right now — no account needed. Our reception team will confirm your slot promptly.</p>
            <a href="{{ route('patients.create') }}" class="btn-white">
                <i class="bi bi-calendar-plus-fill"></i> Book Appointment Now
            </a>
        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        <p>&copy; {{ date('Y') }} <strong>Clinic Dashboard</strong>. Built for modern healthcare management.</p>
    </footer>

    <script>
        // Scroll reveal
        const reveals = document.querySelectorAll('.reveal');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, { threshold: 0.15 });
        reveals.forEach(el => observer.observe(el));
    </script>
</body>
</html>