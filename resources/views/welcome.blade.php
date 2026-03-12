<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Invoice Batiment - Modern Invoicing made Simple</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-color: #0b0f19;
            --text-main: #ffffff;
            --text-muted: #94a3b8;
            --accent-primary: #3b82f6;
            --accent-secondary: #8b5cf6;
            --accent-gradient: linear-gradient(135deg, var(--accent-primary) 0%, var(--accent-secondary) 100%);
            --glass-bg: rgba(255, 255, 255, 0.03);
            --glass-border: rgba(255, 255, 255, 0.08);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Outfit', sans-serif;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
            position: relative;
        }

        /* Ambient background glow */
        body::before, body::after {
            content: '';
            position: absolute;
            width: 600px;
            height: 600px;
            border-radius: 50%;
            filter: blur(140px);
            z-index: -1;
            opacity: 0.4;
        }

        body::before {
            top: -150px;
            left: -150px;
            background: rgba(59, 130, 246, 0.4);
            animation: float 10s ease-in-out infinite alternate;
        }

        body::after {
            bottom: -150px;
            right: -150px;
            background: rgba(139, 92, 246, 0.3);
            animation: float 12s ease-in-out infinite alternate-reverse;
        }

        @keyframes float {
            0% { transform: translateY(0) scale(1); }
            100% { transform: translateY(50px) scale(1.1); }
        }

        /* Header */
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem 5%;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--glass-border);
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(11, 15, 25, 0.6);
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 700;
            background: var(--accent-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-decoration: none;
            letter-spacing: -0.5px;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .auth-nav {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .btn {
            padding: 0.6rem 1.4rem;
            border-radius: 8px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-size: 0.95rem;
            position: relative;
            overflow: hidden;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-ghost {
            color: var(--text-main);
            background: transparent;
            border: 1px solid transparent;
        }

        .btn-ghost:hover {
            background: var(--glass-bg);
            border-color: var(--glass-border);
        }

        .btn-primary {
            background: var(--accent-gradient);
            color: white;
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
            border: 1px solid rgba(255,255,255,0.1);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.5);
        }
        
        .btn-primary::after {
            content: '';
            position: absolute;
            top: 0; left: -100%; width: 50%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: 0.5s;
        }
        
        .btn-primary:hover::after {
            left: 100%;
        }

        /* Main Hero Section */
        main {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 6rem 1rem;
            max-width: 1200px;
            margin: 0 auto;
            width: 100%;
        }

        .hero-badge {
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            padding: 0.5rem 1.2rem;
            border-radius: 50px;
            font-size: 0.85rem;
            color: #d8b4fe;
            margin-bottom: 2.5rem;
            backdrop-filter: blur(10px);
            animation: fadeInDown 1s ease-out;
            font-weight: 500;
            letter-spacing: 0.5px;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .hero-title {
            font-size: clamp(2.5rem, 5vw + 1rem, 5rem);
            font-weight: 700;
            line-height: 1.1;
            margin-bottom: 1.5rem;
            max-width: 900px;
            animation: fadeInUp 1s ease-out;
            letter-spacing: -1px;
        }

        .hero-title span {
            background: var(--accent-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: inline-block;
        }

        .hero-subtitle {
            font-size: clamp(1.1rem, 2vw, 1.25rem);
            color: var(--text-muted);
            max-width: 650px;
            margin-bottom: 3.5rem;
            line-height: 1.6;
            animation: fadeInUp 1s ease-out 0.2s;
            animation-fill-mode: both;
        }

        .hero-actions {
            display: flex;
            gap: 1.5rem;
            animation: fadeInUp 1s ease-out 0.4s;
            animation-fill-mode: both;
        }

        /* Dashboard Preview Mockup */
        .dashboard-wrapper {
            margin-top: 5rem;
            width: 100%;
            perspective: 1000px;
            animation: fadeInUp 1.2s ease-out 0.6s;
            animation-fill-mode: both;
        }

        .dashboard-preview {
            width: 100%;
            height: 500px;
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            backdrop-filter: blur(24px);
            box-shadow: 0 30px 60px -12px rgba(0, 0, 0, 0.7), 0 0 0 1px rgba(255,255,255,0.05) inset;
            position: relative;
            overflow: hidden;
            display: flex;
            transform: rotateX(5deg) translateY(0);
            transition: transform 0.5s ease;
        }

        .dashboard-preview:hover {
            transform: rotateX(0deg) translateY(-10px);
        }

        .dashboard-header {
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 48px;
            background: rgba(255,255,255,0.02);
            border-bottom: 1px solid var(--glass-border);
            display: flex;
            align-items: center;
            padding: 0 1.5rem;
        }

        .dots {
            display: flex;
            gap: 8px;
        }

        .dot {
            height: 12px; width: 12px;
            border-radius: 50%;
        }
        
        .dot:nth-child(1) { background: #ef4444; box-shadow: 0 0 10px rgba(239, 68, 68, 0.5); }
        .dot:nth-child(2) { background: #eab308; box-shadow: 0 0 10px rgba(234, 179, 8, 0.5); }
        .dot:nth-child(3) { background: #22c55e; box-shadow: 0 0 10px rgba(34, 197, 94, 0.5); }

        .dashboard-sidebar {
            width: 240px;
            border-right: 1px solid var(--glass-border);
            height: 100%;
            padding: 80px 1.5rem 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .skeleton-nav {
            height: 32px;
            border-radius: 6px;
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
        }

        .skeleton-nav:nth-child(1) { background: rgba(59, 130, 246, 0.1); border-color: rgba(59, 130, 246, 0.2); width: 100%; }
        .skeleton-nav:nth-child(2) { width: 80%; }
        .skeleton-nav:nth-child(3) { width: 90%; }
        .skeleton-nav:nth-child(4) { width: 75%; }

        .dashboard-content {
            flex: 1;
            padding: 80px 2.5rem 2.5rem;
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }

        .skeleton-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
        }

        .skeleton-card {
            height: 120px;
            border-radius: 12px;
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
        }

        .skeleton-table {
            flex: 1;
            border-radius: 12px;
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
        }

        /* Animations */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Background grid */
        .grid-bg {
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background-image: 
                linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
            background-size: 40px 40px;
            z-index: -2;
            mask-image: linear-gradient(to bottom, black 20%, transparent 100%);
            -webkit-mask-image: linear-gradient(to bottom, black 20%, transparent 100%);
        }

        @media (max-width: 768px) {
            .hero-actions { flex-direction: column; width: 100%; max-width: 320px; }
            .btn { width: 100%; }
            .dashboard-preview { height: 350px; }
            .dashboard-sidebar { display: none; }
            .skeleton-cards { grid-template-columns: 1fr; }
            .hero-title { font-size: 2.5rem; }
        }
    </style>
</head>
<body>
    <div class="grid-bg"></div>
    
    <header>
        <a href="/" class="logo">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="url(#gradient)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <defs>
                    <linearGradient id="gradient" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#3b82f6" />
                        <stop offset="100%" stop-color="#8b5cf6" />
                    </linearGradient>
                </defs>
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                <polyline points="14 2 14 8 20 8"></polyline>
                <line x1="16" y1="13" x2="8" y2="13"></line>
                <line x1="16" y1="17" x2="8" y2="17"></line>
                <polyline points="10 9 9 9 8 9"></polyline>
            </svg>
            InvoiceBatiment
        </a>
        <nav class="auth-nav">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn btn-primary">Go to Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-ghost">Sign In</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-primary">Start Free Trial</a>
                    @endif
                @endauth
            @endif
        </nav>
    </header>

    <main>
        <div class="hero-badge">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"></path></svg>
            Next-Gen Billing Platform
        </div>
        
        <h1 class="hero-title">Manage your billing,<br><span>gracefully.</span></h1>
        
        <p class="hero-subtitle">Simplify your invoicing workflow, track payments in real-time, and impress your clients with professional, stunning invoices designed for modern businesses.</p>
        
        <div class="hero-actions">
            @if (Route::has('register'))
                <a href="{{ route('register') }}" class="btn btn-primary" style="padding: 1.1rem 2.5rem; font-size: 1.1rem;">
                    Get Started for Free
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-left: 8px;"><path d="M5 12h14M12 5l7 7-7 7"></path></svg>
                </a>
            @endif
            <a href="#features" class="btn btn-ghost" style="padding: 1.1rem 2.5rem; font-size: 1.1rem; border: 1px solid var(--glass-border);">
                Explore Features
            </a>
        </div>

        <div class="dashboard-wrapper">
            <div class="dashboard-preview">
                <div class="dashboard-header">
                    <div class="dots">
                        <div class="dot"></div>
                        <div class="dot"></div>
                        <div class="dot"></div>
                    </div>
                </div>
                
                <div class="dashboard-sidebar">
                    <div class="skeleton-nav"></div>
                    <div class="skeleton-nav"></div>
                    <div class="skeleton-nav"></div>
                    <div class="skeleton-nav"></div>
                </div>
                
                <div class="dashboard-content">
                    <div class="skeleton-cards">
                        <div class="skeleton-card"></div>
                        <div class="skeleton-card"></div>
                        <div class="skeleton-card"></div>
                    </div>
                    <div class="skeleton-table"></div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
