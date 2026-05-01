<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clinic Dash | Modern Healthcare Portal</title>

    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --sky: #0ea5e9;
            --sky-dark: #0284c7;
            --sky-light: #e0f2fe;
            --sky-soft: #f0f9ff;
            --white: #ffffff;
            --text-dark: #0f172a;
            --text-muted: #64748b;
        }

        body, html {
            height: 100%;
            margin: 0;
            font-family: 'Outfit', sans-serif;
            overflow: hidden; /* No scroll */
            background: #ffffff;
        }

        /* ─── BACKGROUND ELEMENTS ─── */
        .bg-glow {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            z-index: -1;
            background: radial-gradient(circle at 10% 20%, rgba(14, 165, 233, 0.05) 0%, transparent 40%),
                        radial-gradient(circle at 90% 80%, rgba(14, 165, 233, 0.08) 0%, transparent 40%);
            overflow: hidden;
        }

        .blob {
            position: absolute;
            background: rgba(14, 165, 233, 0.05);
            border-radius: 50%;
            filter: blur(60px);
            z-index: -1;
            animation: move 20s infinite alternate;
        }

        @keyframes move {
            from { transform: translate(0, 0); }
            to { transform: translate(100px, 100px); }
        }

        /* ─── MAIN CONTAINER ─── */
        .main-container {
            height: 100vh;
            display: flex;
            flex-direction: column;
            padding: 2rem 5%;
        }

        /* ─── HEADER ─── */
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 60px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            text-decoration: none;
            color: var(--sky-dark);
            font-weight: 800;
            font-size: 1.5rem;
            letter-spacing: -0.04em;
        }

        .brand-logo {
            width: 42px; height: 42px;
            background: var(--sky);
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            color: white;
            box-shadow: 0 8px 16px rgba(14, 165, 233, 0.2);
        }

        .status-badge {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background: var(--sky-light);
            color: var(--sky-dark);
            padding: 0.4rem 1rem;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 700;
            border: 1px solid rgba(14, 165, 233, 0.2);
        }

        .status-dot {
            width: 6px; height: 6px;
            background: #22c55e;
            border-radius: 50%;
            box-shadow: 0 0 8px #22c55e;
        }

        /* ─── HERO SECTION ─── */
        .content {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        .hero-text {
            margin-bottom: 3.5rem;
            animation: fadeInUp 0.8s ease-out;
        }

        .hero-text h1 {
            font-size: clamp(2.5rem, 6vw, 4.2rem);
            font-weight: 900;
            line-height: 1;
            color: var(--text-dark);
            letter-spacing: -0.05em;
            margin-bottom: 1rem;
        }

        .hero-text h1 span {
            color: var(--sky);
            background: linear-gradient(135deg, var(--sky), var(--sky-dark));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-text p {
            font-size: 1.1rem;
            color: var(--text-muted);
            max-width: 600px;
            margin: 0 auto;
            line-height: 1.6;
        }

        /* ─── PORTAL GRID ─── */
        .portal-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
            width: 100%;
            max-width: 1100px;
            animation: fadeInUp 1s ease-out 0.2s both;
        }

        .portal-card {
            background: white;
            border: 1px solid var(--sky-light);
            border-radius: 28px;
            padding: 2.5rem 1.5rem;
            text-decoration: none;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.02);
        }

        .portal-card::after {
            content: '';
            position: absolute;
            bottom: 0; left: 0; right: 0;
            height: 4px;
            background: var(--sky);
            transform: scaleX(0);
            transition: transform 0.3s;
        }

        .portal-card:hover {
            transform: translateY(-10px);
            border-color: var(--sky);
            box-shadow: 0 25px 50px -12px rgba(14, 165, 233, 0.15);
        }

        .portal-card:hover::after {
            transform: scaleX(1);
        }

        .icon-box {
            width: 70px; height: 70px;
            background: var(--sky-soft);
            border-radius: 20px;
            display: flex; align-items: center; justify-content: center;
            font-size: 2rem;
            color: var(--sky);
            margin-bottom: 1.5rem;
            transition: all 0.3s;
        }

        .portal-card:hover .icon-box {
            background: var(--sky);
            color: white;
            transform: rotate(10deg);
        }

        .portal-card h3 {
            font-size: 1.3rem;
            font-weight: 800;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
        }

        .portal-card p {
            font-size: 0.9rem;
            color: var(--text-muted);
            line-height: 1.5;
        }

        /* ─── FOOTER ─── */
        footer {
            height: 40px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 0.8rem;
            color: var(--text-muted);
            letter-spacing: 0.02em;
        }

        footer strong { color: var(--sky-dark); }

        /* ─── ANIMATIONS ─── */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ─── MOBILE ─── */
        @media (max-width: 900px) {
            body, html { overflow-y: auto; height: auto; }
            .main-container { height: auto; padding: 2rem 1.5rem; }
            .portal-grid { grid-template-columns: 1fr; }
            .hero-text h1 { font-size: 2.5rem; }
            .content { padding: 4rem 0; }
        }

        /* Primary Highlight for Patient Card */
        .portal-card.primary {
            background: linear-gradient(to bottom, #ffffff, var(--sky-soft));
            border-width: 2px;
            border-color: var(--sky);
        }
    </style>
</head>
<body>

    <div class="bg-glow">
        <div class="blob" style="width: 400px; height: 400px; top: -100px; left: -100px;"></div>
        <div class="blob" style="width: 300px; height: 300px; bottom: 10%; right: 5%; animation-delay: -5s;"></div>
    </div>

    <div class="main-container">
        <header>
            <a href="#" class="brand">
                <div class="brand-logo"><i class="bi bi-hospital-fill"></i></div>
                <span>ClinicDash</span>
            </a>
            <div class="status-badge">
                <span class="status-dot"></span>
                Systems Operational
            </div>
        </header>

        <main class="content">
            <div class="hero-text">
                <h1>Healthcare <span>Reimagined</span></h1>
                <p>Welcome to your clinic's digital command center. Secure, intuitive, and designed for modern healthcare teams.</p>
            </div>

            <div class="portal-grid">
                <!-- Patient Intake -->
                <a href="{{ route('patients.create') }}" class="portal-card primary">
                    <div class="icon-box">
                        <i class="bi bi-calendar2-plus-fill"></i>
                    </div>
                    <h3>Patient Portal</h3>
                    <p>New registration or follow-up? Book your appointment online in 60 seconds.</p>
                </a>

                <!-- Staff Login -->
                <a href="{{ route('login.staff') }}" class="portal-card">
                    <div class="icon-box">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <h3>Staff Portal</h3>
                    <p>Unified access for Doctors and Receptionists to manage patients and schedules.</p>
                </a>

                <!-- Admin Login -->
                <a href="{{ route('login.admin') }}" class="portal-card">
                    <div class="icon-box">
                        <i class="bi bi-shield-lock-fill"></i>
                    </div>
                    <h3>Admin Portal</h3>
                    <p>Global clinic settings, staff management, and advanced clinical analytics.</p>
                </a>
            </div>
        </main>

        <footer>
            <p>&copy; {{ date('Y') }} <strong>ClinicDash</strong>. Smart Clinic Management System.</p>
        </footer>
    </div>

</body>
</html>