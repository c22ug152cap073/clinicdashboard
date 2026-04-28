<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clinic Dashboard | Premium Portal</title>
    
    <!-- Google Fonts: Outfit for a modern medical tech feel -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #0ea5e9;
            --secondary: #22c55e;
            --bg-dark: #020617;
            --glass: rgba(255, 255, 255, 0.03);
            --glass-border: rgba(255, 255, 255, 0.1);
            --accent-glow: rgba(14, 165, 233, 0.15);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: var(--bg-dark);
            color: #f8fafc;
            font-family: 'Outfit', sans-serif;
            overflow-x: hidden;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Hero Background with generated asset */
        .hero-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: linear-gradient(to bottom, rgba(2, 6, 23, 0.8), rgba(2, 6, 23, 0.95)), url('/images/hero-bg.png');
            background-size: cover;
            background-position: center;
            z-index: -1;
            filter: saturate(1.2);
        }

        /* Animated Glow Orbs */
        .glow-orb {
            position: absolute;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, var(--accent-glow) 0%, transparent 70%);
            border-radius: 50%;
            z-index: -1;
            filter: blur(60px);
            animation: float 20s infinite alternate;
        }

        .orb-1 { top: -100px; right: -100px; background: radial-gradient(circle, rgba(14, 165, 233, 0.1) 0%, transparent 70%); }
        .orb-2 { bottom: -100px; left: -100px; background: radial-gradient(circle, rgba(34, 197, 94, 0.1) 0%, transparent 70%); }

        @keyframes float {
            0% { transform: translateY(0) scale(1); }
            100% { transform: translateY(50px) scale(1.1); }
        }

        .container {
            max-width: 1100px;
            width: 90%;
            text-align: center;
            padding: 2rem 0;
            animation: fadeIn 1.2s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Header Section */
        .hero-title {
            font-size: clamp(3rem, 8vw, 5.5rem);
            font-weight: 800;
            letter-spacing: -0.04em;
            line-height: 0.9;
            margin-bottom: 1rem;
            text-transform: uppercase;
            background: linear-gradient(135deg, #fff 0%, #94a3b8 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-subtitle {
            font-size: 1.25rem;
            font-weight: 300;
            color: #94a3b8;
            margin-bottom: 3.5rem;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        /* Grid Layout */
        .portal-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-top: 2rem;
        }

        /* Glassmorphism Card */
        .role-card {
            background: var(--glass);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            padding: 2.5rem 2rem;
            text-decoration: none;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .role-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, transparent, rgba(255, 255, 255, 0.05));
            pointer-events: none;
        }

        .role-card:hover {
            transform: translateY(-10px);
            border-color: var(--primary);
            background: rgba(255, 255, 255, 0.05);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
        }

        .role-icon {
            font-size: 2.5rem;
            margin-bottom: 1.5rem;
            background: rgba(255, 255, 255, 0.05);
            width: 70px;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 18px;
            transition: 0.3s;
        }

        .role-card:hover .role-icon {
            background: var(--primary);
            color: #fff;
            transform: rotate(5deg);
        }

        .role-name {
            font-size: 1.5rem;
            font-weight: 600;
            color: #fff;
            margin-bottom: 0.5rem;
        }

        .role-desc {
            font-size: 0.95rem;
            color: #64748b;
            line-height: 1.5;
        }

        /* Bottom Action Bar */
        .bottom-actions {
            margin-top: 4rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
        }

        .intake-link {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            padding: 1rem 2.5rem;
            background: #fff;
            color: var(--bg-dark);
            text-decoration: none;
            border-radius: 100px;
            font-weight: 600;
            transition: 0.3s;
        }

        .intake-link:hover {
            transform: scale(1.05);
            box-shadow: 0 0 30px rgba(255, 255, 255, 0.3);
        }

        .tagline {
            font-size: 0.875rem;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.2em;
        }
    </style>
</head>
<body>
    <div class="hero-bg"></div>
    <div class="glow-orb orb-1"></div>
    <div class="glow-orb orb-2"></div>

    <div class="container">
        <div class="hero">
            <p class="tagline">The Future of Clinic Management</p>
            <h1 class="hero-title">Clinic<br>Dashboard</h1>
            <p class="hero-subtitle">A unique, high-performance ecosystem designed for modern healthcare professionals. Select your portal to begin.</p>
        </div>

        <div class="portal-grid">
            <!-- ADMIN -->
            <a href="{{ route('login.admin') }}" class="role-card">
                <div class="role-icon">🛠</div>
                <h3 class="role-name">Administrator</h3>
                <p class="role-desc">System configuration, staff management, and analytics.</p>
            </a>

            <!-- DOCTOR -->
            <a href="{{ route('login.doctor') }}" class="role-card">
                <div class="role-icon">👨‍⚕️</div>
                <h3 class="role-name">Physician</h3>
                <p class="role-desc">Patient diagnosis, prescriptions, and medical records.</p>
            </a>

            <!-- RECEPTION -->
            <a href="{{ route('login.receptionist') }}" class="role-card">
                <div class="role-icon">📋</div>
                <h3 class="role-name">Receptionist</h3>
                <p class="role-desc">Appointment scheduling, registration, and front-desk ops.</p>
            </a>
        </div>

        <div class="bottom-actions">
            <a href="{{ route('patients.create') }}" class="intake-link">
                <span>📝</span> PATIENT INTAKE TERMINAL
            </a>
            <p class="tagline">Public Self-Registration Portal</p>
        </div>
    </div>

    </div>
</body>
</html>