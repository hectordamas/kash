<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="index, follow">
    <title>Kash — Tus números, siempre claros.</title>
    <meta name="description"
        content="Kash te ayuda a llevar los movimientos de tu negocio, controlar cuentas por cobrar y pagar y mantener una visión clara de tu balance en USD.">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:title" content="Kash — Tus números, siempre claros.">
    <meta property="og:description"
        content="Kash te ayuda a llevar los movimientos de tu negocio, controlar cuentas por cobrar y pagar y mantener una visión clara de tu balance en USD.">
    <meta property="og:image" content="{{ asset('logo/logo_black.png') }}">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('logo/favicon.png') }}">

    <!-- Google Fonts Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            --bg-dark: #070709;
            --bg-surface: #0e0e12;
            --bg-surface-hover: #16161d;
            --border-color: rgba(255, 255, 255, 0.08);
            --border-focus: #8B5CF4;

            --purple-primary: #8B5CF4;
            --purple-hover: #7c3aed;
            --purple-light: rgba(139, 92, 246, 0.12);
            --purple-glow: rgba(139, 92, 246, 0.3);

            --text-primary: #ffffff;
            --text-secondary: #a1a1aa;
            --text-muted: #71717a;

            --income-green: #10b981;
            --income-bg: rgba(16, 185, 129, 0.12);
            --expense-red: #f43f5e;
            --expense-bg: rgba(244, 63, 94, 0.12);
            --warning-amber: #f59e0b;
            --warning-bg: rgba(245, 158, 11, 0.12);

            --radius-md: 12px;
            --radius-lg: 18px;
            --radius-xl: 24px;

            --max-width: 1200px;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html,
        body {
            width: 100%;
            max-width: 100vw;
            overflow-x: hidden !important;
            position: relative;
            scroll-behavior: smooth;
        }

        img {
            max-width: 100%;
            height: auto;
        }

        body {
            font-family: var(--font-family);
            background-color: var(--bg-dark);
            background-image:
                radial-gradient(circle at 50% 0%, rgba(139, 92, 246, 0.18) 0%, transparent 55%),
                radial-gradient(circle at 85% 30%, rgba(139, 92, 246, 0.08) 0%, transparent 45%),
                radial-gradient(circle at 15% 70%, rgba(139, 92, 246, 0.06) 0%, transparent 45%);
            background-attachment: fixed;
            color: var(--text-primary);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .container {
            width: 100%;
            max-width: var(--max-width);
            margin: 0 auto;
            padding: 0 1.5rem;
        }

        .gradient-text-white {
            background: linear-gradient(180deg, #FFFFFF 0%, #D4D4D8 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .gradient-text-purple {
            background: linear-gradient(135deg, #c084fc 0%, #8b5cf4 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Navigation Header */
        .site-header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 100;
            background-color: rgba(7, 7, 9, 0.82);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border-color);
            height: 76px;
            display: flex;
            align-items: center;
        }

        .nav-wrapper {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
        }

        .brand-logo-container {
            display: flex;
            align-items: center;
        }

        .brand-logo-img {
            height: 40px;
            width: auto;
            object-fit: contain;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 2.25rem;
            list-style: none;
        }

        .nav-link {
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--text-secondary);
            transition: color 0.2s ease;
        }

        .nav-link:hover {
            color: var(--text-primary);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        /* Mobile Hamburger & Drawer */
        .mobile-menu-toggle {
            display: none;
            background: transparent;
            border: 1px solid var(--border-color);
            color: var(--text-primary);
            cursor: pointer;
            padding: 0.45rem;
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .mobile-menu-toggle:hover,
        .mobile-menu-toggle:focus {
            background-color: var(--bg-surface-hover);
            border-color: rgba(139, 92, 246, 0.4);
        }

        .mobile-menu-drawer {
            display: none;
            position: absolute;
            top: 76px;
            left: 0;
            right: 0;
            background: rgba(7, 7, 9, 0.96);
            backdrop-filter: blur(24px);
            border-bottom: 1px solid var(--border-color);
            padding: 1.5rem 1.5rem 2rem;
            flex-direction: column;
            gap: 1.25rem;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.85);
            z-index: 99;
        }

        .mobile-menu-drawer.active {
            display: flex;
        }

        .mobile-nav-links {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .mobile-nav-link {
            font-size: 1.05rem;
            font-weight: 600;
            color: var(--text-primary);
            padding: 0.75rem 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            display: block;
            transition: color 0.2s ease;
        }

        .mobile-nav-link:hover {
            color: #c084fc;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.7rem 1.5rem;
            font-size: 0.9rem;
            font-weight: 600;
            border-radius: var(--radius-md);
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
            cursor: pointer;
            border: 1px solid transparent;
            white-space: nowrap;
        }

        .btn-primary {
            background-color: var(--purple-primary);
            color: #ffffff;
            border-color: var(--purple-primary);
            box-shadow: 0 4px 20px rgba(139, 92, 246, 0.35);
        }

        .btn-primary:hover {
            background-color: var(--purple-hover);
            border-color: var(--purple-hover);
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(139, 92, 246, 0.5);
        }

        .btn-secondary {
            background-color: var(--bg-surface);
            color: var(--text-primary);
            border-color: var(--border-color);
        }

        .btn-secondary:hover {
            background-color: var(--bg-surface-hover);
            border-color: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }

        .btn-ghost {
            background: transparent;
            color: var(--text-secondary);
        }

        .btn-ghost:hover {
            color: var(--text-primary);
        }

        /* Hero Section */
        .hero-section {
            padding-top: 160px;
            padding-bottom: 100px;
            text-align: center;
            position: relative;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.4rem 1.1rem;
            border-radius: 999px;
            background: var(--purple-light);
            border: 1px solid rgba(139, 92, 246, 0.35);
            color: #c084fc;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 1.75rem;
            box-shadow: 0 0 20px rgba(139, 92, 246, 0.15);
        }

        .pulse-dot {
            width: 8px;
            height: 8px;
            background-color: var(--purple-primary);
            border-radius: 50%;
            box-shadow: 0 0 0 0 rgba(139, 92, 246, 0.7);
            animation: pulse-ring 2s infinite;
        }

        @keyframes pulse-ring {
            0% {
                box-shadow: 0 0 0 0 rgba(139, 92, 246, 0.7);
            }

            70% {
                box-shadow: 0 0 0 8px rgba(139, 92, 246, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(139, 92, 246, 0);
            }
        }

        .hero-title {
            font-size: clamp(2.8rem, 5.5vw, 4.5rem);
            font-weight: 900;
            line-height: 1.08;
            letter-spacing: -0.04em;
            max-width: 850px;
            margin: 0 auto 1.5rem;
        }

        .hero-subtitle {
            font-size: clamp(1.05rem, 2vw, 1.25rem);
            color: var(--text-secondary);
            max-width: 680px;
            margin: 0 auto 2.5rem;
            font-weight: 400;
        }

        .hero-cta-group {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 4rem;
        }

        /* Hero Visual Mockup */
        .hero-mockup-wrapper {
            max-width: 980px;
            margin: 0 auto;
            background: var(--bg-surface);
            border: 1px solid rgba(139, 92, 246, 0.3);
            border-radius: var(--radius-xl);
            padding: 1.5rem;
            box-shadow: 0 30px 80px -20px rgba(139, 92, 246, 0.25), inset 0 1px 0 rgba(255, 255, 255, 0.1);
            text-align: left;
            position: relative;
        }

        .mockup-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--border-color);
            margin-bottom: 1.25rem;
        }

        .mockup-dots {
            display: flex;
            gap: 6px;
        }

        .mockup-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.15);
        }

        .mockup-brand {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            font-weight: 800;
            font-size: 1.05rem;
        }

        .mockup-badge {
            font-size: 0.7rem;
            background: var(--purple-light);
            color: #c084fc;
            padding: 0.2rem 0.6rem;
            border-radius: 6px;
            font-weight: 700;
            border: 1px solid rgba(139, 92, 246, 0.3);
        }

        .mockup-balance-box {
            background: var(--bg-dark);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            padding: 1.75rem;
            margin-bottom: 1.25rem;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.05);
        }

        .mockup-balance-label {
            font-size: 0.8rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.06em;
            margin-bottom: 0.35rem;
            font-weight: 600;
        }

        .mockup-balance-amount {
            font-size: 2.5rem;
            font-weight: 900;
            color: var(--text-primary);
            line-height: 1.1;
            letter-spacing: -0.02em;
        }

        .mockup-balance-equiv {
            font-size: 0.95rem;
            color: var(--text-secondary);
            margin-top: 0.35rem;
        }

        .mockup-stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.25rem;
            margin-bottom: 1.25rem;
        }

        .mockup-stat-card {
            background: var(--bg-dark);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            padding: 1.25rem;
        }

        .mockup-stat-label {
            font-size: 0.75rem;
            color: var(--text-muted);
            margin-bottom: 0.25rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .mockup-stat-val {
            font-size: 1.4rem;
            font-weight: 800;
        }

        .mockup-recent-list {
            background: var(--bg-dark);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            padding: 1.25rem;
        }

        .mockup-recent-title {
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--text-secondary);
            margin-bottom: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .mockup-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.75rem 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.04);
            font-size: 0.9rem;
        }

        .mockup-item:last-child {
            border-bottom: none;
        }

        /* Section Layouts */
        .section {
            padding: 110px 0;
            border-bottom: 1px solid var(--border-color);
            position: relative;
        }

        .section-header {
            text-align: center;
            max-width: 720px;
            margin: 0 auto 4rem;
        }

        .section-title {
            font-size: clamp(2rem, 4vw, 2.75rem);
            font-weight: 800;
            letter-spacing: -0.03em;
            margin-bottom: 1.15rem;
            color: var(--text-primary);
            line-height: 1.2;
        }

        .section-desc {
            font-size: 1.1rem;
            color: var(--text-secondary);
        }

        /* Section 1 — Problem Checklist */
        .checklist-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 1.25rem;
            max-width: 1050px;
            margin: 3rem auto 0;
        }

        .checklist-item {
            background: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            padding: 1.5rem 1rem;
            text-align: center;
            font-weight: 700;
            font-size: 1rem;
            transition: all 0.25s ease;
        }

        .checklist-item:hover {
            border-color: rgba(139, 92, 246, 0.5);
            transform: translateY(-4px);
            box-shadow: 0 10px 25px -5px rgba(139, 92, 246, 0.15);
        }

        .checklist-icon {
            color: #c084fc;
            font-size: 1.4rem;
            margin-bottom: 0.5rem;
            font-weight: 800;
        }

        /* Section 2 — Two Ways to Register */
        .register-ways-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2.25rem;
        }

        .way-card {
            background: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-xl);
            padding: 2.25rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: border-color 0.25s ease;
        }

        .way-card:hover {
            border-color: rgba(139, 92, 246, 0.4);
        }

        .way-title {
            font-size: 1.5rem;
            font-weight: 800;
            margin-bottom: 0.6rem;
            letter-spacing: -0.02em;
        }

        .way-copy {
            color: var(--text-secondary);
            font-size: 1rem;
            margin-bottom: 1.75rem;
        }

        .way-preview-box {
            background: var(--bg-dark);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            padding: 1.5rem;
        }

        /* Section 3 — AI Flow */
        .ai-flow-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            max-width: 960px;
            margin: 0 auto 3.5rem;
            flex-wrap: wrap;
        }

        .flow-step {
            background: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            padding: 1.15rem 1.4rem;
            text-align: center;
            flex: 1;
            min-width: 150px;
            font-size: 0.95rem;
            font-weight: 700;
            transition: all 0.2s ease;
        }

        .flow-step:hover {
            border-color: var(--purple-primary);
            box-shadow: 0 4px 20px rgba(139, 92, 246, 0.2);
        }

        .flow-arrow {
            color: #c084fc;
            font-size: 1.35rem;
            font-weight: 800;
        }

        .ai-highlight-box {
            background: var(--purple-light);
            border: 1px solid rgba(139, 92, 246, 0.4);
            border-radius: var(--radius-lg);
            padding: 1.75rem 2.25rem;
            max-width: 760px;
            margin: 0 auto;
            text-align: center;
            font-weight: 700;
            color: var(--text-primary);
            font-size: 1.1rem;
            box-shadow: 0 10px 30px rgba(139, 92, 246, 0.15);
        }

        /* Section 4 — VES / USD Dual Examples */
        .currency-examples-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2.25rem;
            max-width: 940px;
            margin: 0 auto;
        }

        .currency-card {
            background: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-xl);
            padding: 2.25rem;
            transition: border-color 0.25s ease;
        }

        .currency-card:hover {
            border-color: rgba(139, 92, 246, 0.4);
        }

        /* Section 5 — CxC / CxP Cards */
        .receivables-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2.25rem;
            max-width: 850px;
            margin: 0 auto 2rem;
        }

        .pending-card {
            background: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-xl);
            padding: 2.25rem;
            text-align: center;
            transition: transform 0.25s ease;
        }

        .pending-card:hover {
            transform: translateY(-4px);
            border-color: rgba(139, 92, 246, 0.4);
        }

        /* Section 6 — Duplicates */
        .duplicate-box {
            background: var(--warning-bg);
            border: 1px solid var(--warning-amber);
            border-radius: var(--radius-xl);
            padding: 2.25rem;
            max-width: 640px;
            margin: 0 auto 1.5rem;
            box-shadow: 0 10px 30px rgba(245, 158, 11, 0.1);
        }

        /* Section 7 — Features Grid */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.75rem;
        }

        .feature-card {
            background: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            padding: 2rem;
            transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            border-color: var(--purple-primary);
            box-shadow: 0 15px 35px -10px rgba(139, 92, 246, 0.2);
        }

        .feature-icon-badge {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: var(--purple-light);
            color: #c084fc;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.25rem;
            font-size: 1.3rem;
            border: 1px solid rgba(139, 92, 246, 0.25);
        }

        .feature-title {
            font-size: 1.2rem;
            font-weight: 800;
            margin-bottom: 0.6rem;
            letter-spacing: -0.01em;
        }

        .feature-desc {
            font-size: 0.95rem;
            color: var(--text-secondary);
            line-height: 1.6;
        }

        /* Section 8 — Interactive Product UI Showcase */
        .tabs-nav {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.85rem;
            margin-bottom: 2.25rem;
            flex-wrap: wrap;
        }

        .tab-btn {
            padding: 0.7rem 1.4rem;
            border-radius: var(--radius-md);
            background: var(--bg-surface);
            border: 1px solid var(--border-color);
            color: var(--text-secondary);
            font-weight: 700;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .tab-btn.active,
        .tab-btn:hover {
            background: var(--purple-primary);
            color: #ffffff;
            border-color: var(--purple-primary);
            box-shadow: 0 4px 20px rgba(139, 92, 246, 0.3);
        }

        .tab-content {
            display: none;
            background: var(--bg-surface);
            border: 1px solid rgba(139, 92, 246, 0.3);
            border-radius: var(--radius-xl);
            padding: 2.25rem;
            max-width: 980px;
            margin: 0 auto;
            box-shadow: 0 20px 60px -10px rgba(0, 0, 0, 0.5);
        }

        .tab-content.active {
            display: block;
        }

        /* Trust Section */
        .trust-section {
            padding: 100px 0;
            position: relative;
            background: radial-gradient(circle at 50% 50%, rgba(139, 92, 246, 0.08) 0%, transparent 70%);
            border-bottom: 1px solid var(--border-color);
            overflow: hidden;
            text-align: center;
        }

        .trust-card-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            max-width: 960px;
            margin: 3rem auto 0;
        }

        .comparison-card {
            background: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-xl);
            padding: 2.25rem;
            text-align: left;
            position: relative;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .comparison-card.old-way {
            border-color: rgba(244, 63, 94, 0.25);
            background: linear-gradient(180deg, rgba(244, 63, 94, 0.04) 0%, var(--bg-surface) 100%);
        }

        .comparison-card.kash-way {
            border-color: rgba(139, 92, 246, 0.35);
            background: linear-gradient(180deg, rgba(139, 92, 246, 0.08) 0%, var(--bg-surface) 100%);
            box-shadow: 0 20px 40px -15px rgba(139, 92, 246, 0.15);
        }

        .comparison-card:hover {
            transform: translateY(-4px);
        }

        .comparison-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.25rem;
            padding-bottom: 0.85rem;
            border-bottom: 1px solid var(--border-color);
        }

        .comparison-badge {
            font-size: 0.75rem;
            font-weight: 800;
            padding: 0.3rem 0.75rem;
            border-radius: 999px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .comparison-badge.bad {
            background: var(--expense-bg);
            color: var(--expense-red);
            border: 1px solid rgba(244, 63, 94, 0.3);
        }

        .comparison-badge.good {
            background: var(--purple-light);
            color: #c084fc;
            border: 1px solid rgba(139, 92, 246, 0.4);
        }

        .comparison-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .comparison-item {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            font-size: 0.95rem;
            color: var(--text-secondary);
            line-height: 1.5;
        }

        .comparison-item strong {
            color: var(--text-primary);
        }

        .comparison-icon {
            font-size: 1.1rem;
            flex-shrink: 0;
            margin-top: 0.1rem;
        }

        /* Final CTA (Minimalist Stripe/Vercel style) */
        .final-cta-section {
            padding: 130px 0;
            position: relative;
            text-align: center;
            background: radial-gradient(circle at 50% 50%, rgba(139, 92, 246, 0.16) 0%, transparent 65%);
        }

        .cta-content-wrapper {
            max-width: 780px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        .cta-title {
            font-size: clamp(2.6rem, 5.5vw, 4rem);
            font-weight: 900;
            line-height: 1.08;
            letter-spacing: -0.04em;
            margin-bottom: 1.25rem;
        }

        .cta-description {
            font-size: clamp(1.1rem, 2vw, 1.25rem);
            color: var(--text-secondary);
            margin: 0 auto 2.5rem;
            max-width: 620px;
            line-height: 1.6;
        }

        .cta-buttons {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1.25rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }

        /* Footer */
        .site-footer {
            background-color: var(--bg-dark);
            padding: 70px 0 45px;
            border-top: 1px solid var(--border-color);
            font-size: 0.9rem;
            color: var(--text-secondary);
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 3.5rem;
            margin-bottom: 3.5rem;
        }

        .footer-brand p {
            margin-top: 0.85rem;
            max-width: 320px;
            font-size: 0.9rem;
            color: var(--text-muted);
        }

        .footer-title {
            color: var(--text-primary);
            font-weight: 700;
            margin-bottom: 1.15rem;
            font-size: 0.95rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 0.75rem;
        }

        .footer-links a:hover {
            color: #c084fc;
        }

        .footer-bottom {
            padding-top: 2.25rem;
            border-top: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.85rem;
            color: var(--text-muted);
        }

        /* Responsive Media Queries */
        @media (max-width: 992px) {
            .checklist-grid {
                grid-template-columns: repeat(3, 1fr);
            }

            .features-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .footer-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 768px) {
            .desktop-nav,
            .desktop-actions {
                display: none !important;
            }

            .mobile-menu-toggle {
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .site-header {
                height: 64px;
            }

            .mobile-menu-drawer {
                top: 64px;
            }

            .brand-logo-img {
                height: 32px;
            }

            .nav-links {
                display: none;
            }

            .hero-section {
                padding-top: 110px;
                padding-bottom: 50px;
            }

            .hero-badge {
                font-size: 0.75rem;
                padding: 0.35rem 0.8rem;
                white-space: normal;
                text-align: center;
                max-width: 100%;
            }

            .hero-title {
                font-size: 2.1rem;
                line-height: 1.15;
                margin-bottom: 1rem;
            }

            .hero-subtitle {
                font-size: 1rem;
                margin-bottom: 1.75rem;
            }

            .hero-mockup-wrapper {
                padding: 1rem;
                border-radius: var(--radius-lg);
                max-width: 100%;
                overflow: hidden;
                box-sizing: border-box;
            }

            .mockup-balance-amount {
                font-size: 1.8rem;
            }

            .mockup-stats-grid {
                grid-template-columns: 1fr;
                gap: 0.75rem;
            }

            .ai-flow-container {
                flex-direction: column;
                gap: 0.5rem;
                width: 100%;
            }

            .flow-step {
                width: 100%;
                min-width: unset;
                box-sizing: border-box;
            }

            .flow-arrow {
                transform: rotate(90deg);
            }

            .register-ways-grid,
            .currency-examples-grid,
            .receivables-grid,
            .features-grid,
            .trust-card-grid,
            .footer-grid {
                grid-template-columns: 1fr;
                gap: 1.25rem;
            }

            .checklist-grid {
                grid-template-columns: 1fr 1fr;
                gap: 0.75rem;
            }

            .hero-cta-group {
                flex-direction: column;
                width: 100%;
            }

            .btn {
                width: 100%;
                box-sizing: border-box;
            }

            .tabs-nav {
                justify-content: flex-start;
                flex-wrap: nowrap;
                overflow-x: auto;
                padding-bottom: 0.75rem;
                -webkit-overflow-scrolling: touch;
                width: 100%;
            }

            .tab-btn {
                flex-shrink: 0;
                white-space: nowrap;
            }

            .tab-content {
                padding: 1.25rem;
                box-sizing: border-box;
                width: 100%;
                overflow: hidden;
            }

            .trust-section {
                padding: 80px 0;
            }

            .final-cta-section {
                padding: 80px 0;
            }

            .footer-bottom {
                flex-direction: column;
                gap: 0.5rem;
                text-align: center;
            }
        }

        @media (max-width: 480px) {
            .checklist-grid {
                grid-template-columns: 1fr;
            }

            .hero-title {
                font-size: 1.8rem;
            }

            .mockup-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }
        }
    </style>
</head>

<body>

    <!-- Header Navigation -->
    <header class="site-header">
        <div class="container nav-wrapper">
            <a href="{{ url('/') }}" class="brand-logo-container">
                <img src="{{ asset('logo/logo_white.png') }}" alt="Kash" class="brand-logo-img">
            </a>

            <nav class="desktop-nav">
                <ul class="nav-links">
                    <li><a href="#features" class="nav-link">Características</a></li>
                    <li><a href="#how-it-works" class="nav-link">Cómo funciona</a></li>
                    <li><a href="#pricing" class="nav-link">Precios</a></li>
                </ul>
            </nav>

            <div class="nav-actions desktop-actions">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-primary">Ir al Dashboard →</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-ghost">Iniciar sesión</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">Empezar gratis</a>
                @endauth
            </div>

            <!-- Mobile Hamburger Button -->
            <button type="button" class="mobile-menu-toggle" id="mobileMenuBtn" onclick="toggleMobileMenu()" aria-label="Abrir menú">
                <svg id="hamburgerIcon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <line x1="3" y1="12" x2="21" y2="12"></line>
                    <line x1="3" y1="18" x2="21" y2="18"></line>
                </svg>
                <svg id="closeIcon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: none;">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>

        <!-- Mobile Menu Drawer -->
        <div class="mobile-menu-drawer" id="mobileMenuDrawer">
            <ul class="mobile-nav-links">
                <li><a href="#features" class="mobile-nav-link" onclick="toggleMobileMenu()">Características</a></li>
                <li><a href="#how-it-works" class="mobile-nav-link" onclick="toggleMobileMenu()">Cómo funciona</a></li>
                <li><a href="#pricing" class="mobile-nav-link" onclick="toggleMobileMenu()">Precios</a></li>
            </ul>
            <div class="mobile-nav-actions" style="display: flex; flex-direction: column; gap: 0.75rem; margin-top: 0.5rem;">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-primary" style="width: 100%;">Ir al Dashboard →</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-secondary" style="width: 100%;">Iniciar sesión</a>
                    <a href="{{ route('register') }}" class="btn btn-primary" style="width: 100%;">Empezar gratis</a>
                @endauth
            </div>
        </div>
    </header>

    <main>
        <!-- Hero Section -->
        <section class="hero-section">
            <div class="container">
                <div class="hero-badge">
                    <span class="pulse-dot"></span>
                    <span>Gestión Financiera Sencilla para Negocios</span>
                </div>

                <h1 class="hero-title">
                    <span class="gradient-text-white">Tus números, </span>
                    <span class="gradient-text-purple">siempre claros.</span>
                </h1>

                <p class="hero-subtitle">
                    Lleva los movimientos de tu negocio, controla lo que debes y lo que te deben, y mantén tu balance en
                    USD sin complicaciones.
                </p>

                <div class="hero-cta-group">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-primary"
                            style="padding: 0.9rem 2.2rem; font-size: 1.05rem;">Ir al Dashboard →</a>
                    @else
                        <a href="{{ route('register') }}" class="btn btn-primary"
                            style="padding: 0.9rem 2.2rem; font-size: 1.05rem;">Empezar gratis</a>
                    @endauth
                    <a href="#how-it-works" class="btn btn-secondary"
                        style="padding: 0.9rem 2.2rem; font-size: 1.05rem;">Ver cómo funciona</a>
                </div>

                <!-- Hero Visual Mockup -->
                <div class="hero-mockup-wrapper">
                    <div class="mockup-header">
                        <div style="display: flex; align-items: center; gap: 1rem;">
                            <div class="mockup-dots">
                                <div class="mockup-dot" style="background: #f43f5e;"></div>
                                <div class="mockup-dot" style="background: #f59e0b;"></div>
                                <div class="mockup-dot" style="background: #10b981;"></div>
                            </div>
                            <div class="mockup-brand">
                                <span
                                    style="color: var(--purple-primary); font-weight: 900; letter-spacing: -0.02em;">Kash</span>
                                <span class="mockup-badge">Panel Principal</span>
                            </div>
                        </div>
                        <div style="font-size: 0.8rem; color: var(--text-muted); font-weight: 600;">VES / USD</div>
                    </div>

                    <div class="mockup-balance-box">
                        <div class="mockup-balance-label">Balance actual</div>
                        <div class="mockup-balance-amount">$12,450.32</div>
                        <div class="mockup-balance-equiv">≈ Bs. 2,116,554 (a 170.00 Bs/USD)</div>
                    </div>

                    <div class="mockup-stats-grid">
                        <div class="mockup-stat-card">
                            <div class="mockup-stat-label">Ingresos</div>
                            <div class="mockup-stat-val" style="color: var(--income-green);">$24,850</div>
                        </div>
                        <div class="mockup-stat-card">
                            <div class="mockup-stat-label">Gastos</div>
                            <div class="mockup-stat-val" style="color: var(--expense-red);">$8,420</div>
                        </div>
                        <div class="mockup-stat-card">
                            <div class="mockup-stat-label">Por cobrar</div>
                            <div class="mockup-stat-val" style="color: #c084fc;">$12,500</div>
                        </div>
                    </div>

                    <div class="mockup-recent-list">
                        <div class="mockup-recent-title">Actividad reciente</div>

                        <div class="mockup-item">
                            <div>
                                <strong style="display: block; font-weight: 700;">ACME Corp.</strong>
                                <span style="font-size: 0.75rem; color: var(--text-muted);">Servicios
                                    Profesionales</span>
                            </div>
                            <div style="color: var(--income-green); font-weight: 800;">+$2,500.00</div>
                        </div>

                        <div class="mockup-item">
                            <div>
                                <strong style="display: block; font-weight: 700;">Office Depot</strong>
                                <span style="font-size: 0.75rem; color: var(--text-muted);">Insumos de oficina</span>
                            </div>
                            <div style="color: var(--expense-red); font-weight: 800;">-$125.50</div>
                        </div>

                        <div class="mockup-item">
                            <div>
                                <strong style="display: block; font-weight: 700;">AWS Infrastructure</strong>
                                <span style="font-size: 0.75rem; color: var(--text-muted);">Servicios Cloud</span>
                            </div>
                            <div style="color: var(--expense-red); font-weight: 800;">-$48.00</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECCIÓN 1 — EL PROBLEMA -->
        <section class="section">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title">Saber cuánto tienes no debería ser complicado.</h2>
                    <p class="section-desc">
                        Los negocios pueden tener dinero entrando y saliendo constantemente, cuentas pendientes y
                        operaciones en distintas monedas. Kash centraliza esa información para que puedas ver
                        claramente:
                    </p>
                </div>

                <div class="checklist-grid">
                    <div class="checklist-item">
                        <div class="checklist-icon">✓</div>
                        <div>Qué entra</div>
                    </div>
                    <div class="checklist-item">
                        <div class="checklist-icon">✓</div>
                        <div>Qué sale</div>
                    </div>
                    <div class="checklist-item">
                        <div class="checklist-icon">✓</div>
                        <div>Qué te deben</div>
                    </div>
                    <div class="checklist-item">
                        <div class="checklist-icon">✓</div>
                        <div>Qué debes</div>
                    </div>
                    <div class="checklist-item">
                        <div class="checklist-icon">✓</div>
                        <div>Cuánto tienes</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECCIÓN 2 — DOS FORMAS DE REGISTRAR -->
        <section class="section" id="how-it-works">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title">Registra tus movimientos como prefieras.</h2>
                </div>

                <div class="register-ways-grid">
                    <!-- Way 1: Manualmente -->
                    <div class="way-card">
                        <div>
                            <h3 class="way-title">Manualmente</h3>
                            <p class="way-copy">Registra tus ingresos y gastos manualmente en segundos.</p>
                        </div>

                        <div class="way-preview-box">
                            <div
                                style="font-size: 0.8rem; color: var(--text-muted); margin-bottom: 0.75rem; font-weight: 600;">
                                Nuevo movimiento</div>
                            <div
                                style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem;">
                                <span
                                    style="background: var(--income-bg); color: var(--income-green); font-weight: 800; font-size: 0.75rem; padding: 0.25rem 0.7rem; border-radius: 6px;">Ingreso</span>
                                <span
                                    style="font-size: 1.6rem; font-weight: 900; color: var(--text-primary);">$2,500.00</span>
                            </div>
                            <div style="font-size: 0.875rem; color: var(--text-secondary); margin-bottom: 1.25rem;">
                                ACME Corp. · Venta · 07 Ago 2026
                            </div>
                            <button type="button" class="btn btn-primary"
                                style="width: 100%; pointer-events: none;">Guardar movimiento</button>
                        </div>
                    </div>

                    <!-- Way 2: Con un comprobante -->
                    <div class="way-card">
                        <div>
                            <h3 class="way-title">Con un comprobante</h3>
                            <p class="way-copy">Sube un comprobante y Kash prepara un movimiento para que solo tengas
                                que revisarlo y confirmarlo.</p>
                        </div>

                        <div class="way-preview-box">
                            <div
                                style="display: flex; justify-content: space-between; font-size: 0.9rem; margin-bottom: 0.5rem; font-weight: 600;">
                                <span>📄 comprobante.pdf</span>
                                <span style="color: #c084fc; font-weight: 700;">Analizando...</span>
                            </div>
                            <div
                                style="font-size: 0.8rem; color: var(--income-green); margin-bottom: 0.85rem; font-weight: 600;">
                                ✓ Monto &nbsp; ✓ Fecha &nbsp; ✓ Proveedor &nbsp; ✓ Referencia
                            </div>
                            <div
                                style="border-top: 1px solid var(--border-color); padding-top: 0.85rem; margin-bottom: 1.25rem;">
                                <div
                                    style="font-size: 0.75rem; color: var(--text-muted); font-weight: 600; margin-bottom: 0.25rem;">
                                    Movimiento preliminar</div>
                                <div
                                    style="display: flex; justify-content: space-between; font-weight: 800; font-size: 1.05rem;">
                                    <span>Gasto — Office Depot</span>
                                    <span style="color: var(--expense-red);">$125.50</span>
                                </div>
                            </div>
                            <button type="button" class="btn btn-secondary"
                                style="width: 100%; pointer-events: none; border-color: var(--purple-primary); color: #c084fc;">Confirmar
                                movimiento</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECCIÓN 3 — IA -->
        <section class="section">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title">Tu comprobante. Tu movimiento. Sin volver a escribirlo todo.</h2>
                </div>

                <div class="ai-flow-container">
                    <div class="flow-step">1. Sube el comprobante</div>
                    <div class="flow-arrow">↓</div>
                    <div class="flow-step">2. Kash analiza la información</div>
                    <div class="flow-arrow">↓</div>
                    <div class="flow-step">3. Prepara un movimiento</div>
                    <div class="flow-arrow">↓</div>
                    <div class="flow-step">4. Tú lo revisas</div>
                    <div class="flow-arrow">↓</div>
                    <div class="flow-step">5. Confirmas</div>
                </div>

                <div class="ai-highlight-box">
                    💡 La IA te ayuda a preparar el movimiento. Tú siempre tienes la última palabra.
                </div>
            </div>
        </section>

        <!-- SECCIÓN 4 — VES / USD -->
        <section class="section">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title">Trabaja en bolívares. Ten claro tu balance en dólares.</h2>
                    <p class="section-desc">
                        Registra tus operaciones en bolívares o dólares y conserva la tasa utilizada en cada movimiento.
                        Kash puede mostrarte el valor actual de tus saldos en USD sin alterar el historial de tus
                        operaciones.
                    </p>
                </div>

                <div class="currency-examples-grid">
                    <!-- Ejemplo 1 -->
                    <div class="currency-card">
                        <div
                            style="font-size: 0.8rem; color: var(--text-muted); text-transform: uppercase; margin-bottom: 0.5rem; font-weight: 700; letter-spacing: 0.05em;">
                            Movimiento Registrado</div>
                        <div
                            style="font-size: 1.4rem; font-weight: 800; color: var(--expense-red); margin-bottom: 1.25rem;">
                            Gasto: Bs. 125,000</div>
                        <div
                            style="background: var(--bg-dark); padding: 1.25rem; border-radius: var(--radius-md); font-size: 0.95rem; border: 1px solid var(--border-color);">
                            <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                                <span style="color: var(--text-muted);">Tasa utilizada:</span>
                                <strong>175 Bs/USD</strong>
                            </div>
                            <div
                                style="display: flex; justify-content: space-between; color: #c084fc; font-weight: 800;">
                                <span>Equivalente histórico:</span>
                                <span>$714.29 USD</span>
                            </div>
                        </div>
                    </div>

                    <!-- Ejemplo 2 -->
                    <div class="currency-card">
                        <div
                            style="font-size: 0.8rem; color: var(--text-muted); text-transform: uppercase; margin-bottom: 0.5rem; font-weight: 700; letter-spacing: 0.05em;">
                            Valoración General</div>
                        <div
                            style="font-size: 1.4rem; font-weight: 800; color: var(--text-primary); margin-bottom: 1.25rem;">
                            Balance actual: $12,450.32 USD</div>
                        <div
                            style="background: var(--bg-dark); padding: 1.25rem; border-radius: var(--radius-md); font-size: 0.95rem; border: 1px solid var(--border-color);">
                            <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                                <span style="color: var(--text-muted);">Estimado en Bolívares:</span>
                                <strong>≈ Bs. 2,116,554</strong>
                            </div>
                            <div
                                style="display: flex; justify-content: space-between; color: #c084fc; font-weight: 800;">
                                <span>Tasa oficial actual:</span>
                                <span>170 Bs/USD</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECCIÓN 5 — CxC / CxP -->
        <section class="section">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title">Siempre sabes qué te deben y qué debes.</h2>
                    <p class="section-desc">
                        Mantén tus cuentas pendientes organizadas y conoce tus saldos de un vistazo.
                    </p>
                </div>

                <div class="receivables-grid">
                    <div class="pending-card">
                        <div
                            style="font-size: 0.85rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700; margin-bottom: 0.5rem; letter-spacing: 0.05em;">
                            Por cobrar (CxC)</div>
                        <div
                            style="font-size: 2.5rem; font-weight: 900; color: var(--income-green); margin-bottom: 0.5rem; letter-spacing: -0.02em;">
                            $12,500</div>
                        <div style="font-size: 0.95rem; color: var(--text-secondary);">3 cuentas pendientes de cobro
                        </div>
                    </div>

                    <div class="pending-card">
                        <div
                            style="font-size: 0.85rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700; margin-bottom: 0.5rem; letter-spacing: 0.05em;">
                            Por pagar (CxP)</div>
                        <div
                            style="font-size: 2.5rem; font-weight: 900; color: var(--warning-amber); margin-bottom: 0.5rem; letter-spacing: -0.02em;">
                            $4,320</div>
                        <div style="font-size: 0.95rem; color: var(--text-secondary);">5 cuentas pendientes por
                            liquidar</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECCIÓN 6 — DUPLICADOS -->
        <section class="section">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title">Antes de registrar, Kash revisa.</h2>
                    <p class="section-desc">
                        Si un movimiento parece coincidir con uno que ya existe, Kash te avisa antes de registrarlo.
                    </p>
                </div>

                <div class="duplicate-box">
                    <div
                        style="font-weight: 800; color: var(--warning-amber); font-size: 1.1rem; margin-bottom: 0.6rem;">
                        ⚠ Posible movimiento duplicado
                    </div>
                    <div style="font-size: 0.95rem; color: var(--text-primary); margin-bottom: 1.25rem;">
                        Office Depot · <strong style="color: var(--warning-amber);">$125.50</strong> · 07 Ago 2026 ·
                        Ref: <strong>INV-12345</strong>
                    </div>
                    <button type="button" class="btn btn-secondary"
                        style="border-color: var(--warning-amber); color: var(--warning-amber); font-weight: 700;">Revisar
                        movimiento</button>
                </div>
            </div>
        </section>

        <!-- SECCIÓN 7 — FEATURES -->
        <section class="section" id="features">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title">Todo lo que necesitas para controlar tu negocio</h2>
                </div>

                <div class="features-grid">
                    <div class="feature-card">
                        <div class="feature-icon-badge">⚡</div>
                        <h3 class="feature-title">Movimientos</h3>
                        <p class="feature-desc">Registra ingresos y gastos manualmente o mediante comprobantes en
                            segundos.</p>
                    </div>

                    <div class="feature-card">
                        <div class="feature-icon-badge">📄</div>
                        <h3 class="feature-title">Comprobantes + IA</h3>
                        <p class="feature-desc">Extrae información clave de comprobantes y prepara movimientos
                            preliminares para revisar.</p>
                    </div>

                    <div class="feature-card">
                        <div class="feature-icon-badge">💵</div>
                        <h3 class="feature-title">Balance en USD</h3>
                        <p class="feature-desc">Ten una visión clara y en tiempo real del valor actual de tus saldos
                            disponibles.</p>
                    </div>

                    <div class="feature-card">
                        <div class="feature-icon-badge">📈</div>
                        <h3 class="feature-title">Cuentas por cobrar</h3>
                        <p class="feature-desc">Controla cuánto te deben tus clientes y qué pagos están pendientes de
                            cobro.</p>
                    </div>

                    <div class="feature-card">
                        <div class="feature-icon-badge">📉</div>
                        <h3 class="feature-title">Cuentas por pagar</h3>
                        <p class="feature-desc">Mantén bajo control tus compromisos y compras a crédito con
                            proveedores.</p>
                    </div>

                    <div class="feature-card">
                        <div class="feature-icon-badge">🛡️</div>
                        <h3 class="feature-title">Detección de duplicados</h3>
                        <p class="feature-desc">Recibe una advertencia cuando un movimiento parece repetido.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECCIÓN 8 — PRODUCT UI SHOWCASE -->
        <section class="section">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title">Diseñado para ser simple y rápido</h2>
                    <p class="section-desc">Explora las pantallas principales de la aplicación</p>
                </div>

                <div class="tabs-nav">
                    <button class="tab-btn active" onclick="showTab('tab-dashboard', this)">Dashboard</button>
                    <button class="tab-btn" onclick="showTab('tab-movements', this)">Movimientos</button>
                    <button class="tab-btn" onclick="showTab('tab-new', this)">Nuevo movimiento</button>
                    <button class="tab-btn" onclick="showTab('tab-ai', this)">Análisis de comprobante</button>
                    <button class="tab-btn" onclick="showTab('tab-cxc', this)">CxC / CxP</button>
                </div>

                <!-- Tab 1: Dashboard -->
                <div id="tab-dashboard" class="tab-content active">
                    <div
                        style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem; border-bottom: 1px solid var(--border-color); padding-bottom: 0.85rem;">
                        <strong style="color: #c084fc; font-weight: 800;">Kash — Dashboard Financiero</strong>
                        <span style="font-size: 0.8rem; color: var(--text-muted); font-weight: 600;">Vista
                            General</span>
                    </div>
                    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.25rem;">
                        <div
                            style="background: var(--bg-dark); padding: 1.25rem; border-radius: var(--radius-md); border: 1px solid var(--border-color);">
                            <div
                                style="font-size: 0.75rem; color: var(--text-muted); font-weight: 700; text-transform: uppercase;">
                                BALANCE DISPONIBLE</div>
                            <div style="font-size: 1.6rem; font-weight: 900; margin-top: 0.2rem;">$14,088.22</div>
                        </div>
                        <div
                            style="background: var(--bg-dark); padding: 1.25rem; border-radius: var(--radius-md); border: 1px solid var(--border-color);">
                            <div
                                style="font-size: 0.75rem; color: var(--text-muted); font-weight: 700; text-transform: uppercase;">
                                INGRESOS MES</div>
                            <div
                                style="font-size: 1.6rem; font-weight: 900; color: var(--income-green); margin-top: 0.2rem;">
                                $2,500.00</div>
                        </div>
                        <div
                            style="background: var(--bg-dark); padding: 1.25rem; border-radius: var(--radius-md); border: 1px solid var(--border-color);">
                            <div
                                style="font-size: 0.75rem; color: var(--text-muted); font-weight: 700; text-transform: uppercase;">
                                GASTOS MES</div>
                            <div
                                style="font-size: 1.6rem; font-weight: 900; color: var(--expense-red); margin-top: 0.2rem;">
                                $1,125.00</div>
                        </div>
                    </div>
                </div>

                <!-- Tab 2: Movimientos -->
                <div id="tab-movements" class="tab-content">
                    <div
                        style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem; border-bottom: 1px solid var(--border-color); padding-bottom: 0.85rem;">
                        <strong style="color: #c084fc; font-weight: 800;">Kash — Historial de Movimientos</strong>
                        <span style="font-size: 0.8rem; color: var(--text-muted); font-weight: 600;">Filtro por
                            Banco</span>
                    </div>
                    <div
                        style="background: var(--bg-dark); padding: 1.25rem; border-radius: var(--radius-md); border: 1px solid var(--border-color);">
                        <div
                            style="display: flex; justify-content: space-between; padding: 0.75rem 0; border-bottom: 1px solid var(--border-color);">
                            <div>
                                <strong style="display: block;">Pago de viáticos</strong>
                                <span style="font-size: 0.75rem; color: var(--text-muted);">Banesco Venezuela
                                    (VES)</span>
                            </div>
                            <span style="color: var(--expense-red); font-weight: 800;">-$500.00 USD</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding: 0.75rem 0;">
                            <div>
                                <strong style="display: block;">Consulta mensual USD</strong>
                                <span style="font-size: 0.75rem; color: var(--text-muted);">Cuenta USD Panama</span>
                            </div>
                            <span style="color: var(--income-green); font-weight: 800;">+$2,500.00 USD</span>
                        </div>
                    </div>
                </div>

                <!-- Tab 3: Nuevo Movimiento -->
                <div id="tab-new" class="tab-content">
                    <div
                        style="max-width: 520px; margin: 0 auto; background: var(--bg-dark); padding: 1.5rem; border-radius: var(--radius-md); border: 1px solid var(--border-color);">
                        <div style="font-weight: 800; margin-bottom: 1rem; font-size: 1.05rem;">Nuevo Movimiento Manual
                        </div>
                        <div
                            style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.85rem; margin-bottom: 0.85rem;">
                            <div
                                style="background: var(--bg-surface); padding: 0.6rem 0.8rem; border-radius: 8px; font-size: 0.85rem; font-weight: 600;">
                                Tipo: Gasto</div>
                            <div
                                style="background: var(--bg-surface); padding: 0.6rem 0.8rem; border-radius: 8px; font-size: 0.85rem; font-weight: 600;">
                                Moneda: VES (Bs.)</div>
                        </div>
                        <div
                            style="background: var(--bg-surface); padding: 0.6rem 0.8rem; border-radius: 8px; font-size: 0.85rem; font-weight: 600; margin-bottom: 1rem;">
                            Monto: Bs. 100,000.00</div>
                        <button class="btn btn-primary" style="width: 100%;">Guardar Movimiento</button>
                    </div>
                </div>

                <!-- Tab 4: Análisis de comprobante -->
                <div id="tab-ai" class="tab-content">
                    <div
                        style="max-width: 560px; margin: 0 auto; background: var(--bg-dark); padding: 1.5rem; border-radius: var(--radius-md); border: 1px solid var(--purple-primary);">
                        <div
                            style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.85rem;">
                            <span style="font-weight: 800; color: #c084fc;">✨ Comprobante Analizado por IA</span>
                            <span
                                style="background: var(--income-bg); color: var(--income-green); font-size: 0.75rem; padding: 0.2rem 0.6rem; border-radius: 999px; font-weight: 700;">94%
                                Confianza</span>
                        </div>
                        <div style="font-size: 0.9rem; color: var(--text-secondary); margin-bottom: 1.25rem;">
                            Proveedor: <strong>Office Depot</strong> · Monto: <strong>Bs. 88,350.00 VES</strong> (≈
                            $525.00 USD)
                        </div>
                        <button class="btn btn-primary" style="width: 100%;">Confirmar Movimiento</button>
                    </div>
                </div>

                <!-- Tab 5: CxC / CxP -->
                <div id="tab-cxc" class="tab-content">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem;">
                        <div
                            style="background: var(--bg-dark); padding: 1.25rem; border-radius: var(--radius-md); border: 1px solid var(--border-color);">
                            <div
                                style="font-size: 0.8rem; color: var(--income-green); font-weight: 800; text-transform: uppercase;">
                                POR COBRAR (CxC)</div>
                            <div style="font-size: 1.75rem; font-weight: 900; margin-top: 0.2rem;">$12,500.00</div>
                        </div>
                        <div
                            style="background: var(--bg-dark); padding: 1.25rem; border-radius: var(--radius-md); border: 1px solid var(--border-color);">
                            <div
                                style="font-size: 0.8rem; color: var(--warning-amber); font-weight: 800; text-transform: uppercase;">
                                POR PAGAR (CxP)</div>
                            <div style="font-size: 1.75rem; font-weight: 900; margin-top: 0.2rem;">$4,320.00</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECCIÓN 9 — MENSAJE DE CONFIANZA Y COMPARATIVA -->
        <section class="trust-section">
            <div class="container">
                <div class="section-header">
                    <div class="hero-badge" style="margin-bottom: 1.25rem;">
                        <span class="pulse-dot"></span>
                        <span>Claridad Financiera Sin Esfuerzo</span>
                    </div>

                    <h2 class="section-title">
                        <span class="gradient-text-white">Menos hojas de cálculo. </span>
                        <span class="gradient-text-purple">Más claridad.</span>
                    </h2>
                    <p class="section-desc">
                        Kash está diseñado para negocios que quieren llevar sus números al día sin enfrentarse a un sistema financiero complicado.
                    </p>
                </div>

                <div class="trust-card-grid">
                    <!-- Tarjeta El método tradicional -->
                    <div class="comparison-card old-way">
                        <div class="comparison-header">
                            <h3 style="font-size: 1.2rem; font-weight: 800; color: var(--text-primary);">El método tradicional</h3>
                            <span class="comparison-badge bad">Descontrol</span>
                        </div>
                        <ul class="comparison-list">
                            <li class="comparison-item">
                                <span class="comparison-icon" style="color: var(--expense-red);">✕</span>
                                <span><strong>Hojas de cálculo interminables</strong> propensas a errores de fórmula o pérdida de datos.</span>
                            </li>
                            <li class="comparison-item">
                                <span class="comparison-icon" style="color: var(--expense-red);">✕</span>
                                <span><strong>Dificultad con multimoneda:</strong> Enredos constantes convirtiendo bolívares a dólares.</span>
                            </li>
                            <li class="comparison-item">
                                <span class="comparison-icon" style="color: var(--expense-red);">✕</span>
                                <span><strong>Cuentas por cobrar olvidadas:</strong> Dinero pendiente en notas sueltas o chats de WhatsApp.</span>
                            </li>
                            <li class="comparison-item">
                                <span class="comparison-icon" style="color: var(--expense-red);">✕</span>
                                <span><strong>Pérdida de tiempo:</strong> Transcribir recibos y comprobantes dato por dato manualmente.</span>
                            </li>
                        </ul>
                    </div>

                    <!-- Tarjeta La experiencia Kash -->
                    <div class="comparison-card kash-way">
                        <div class="comparison-header">
                            <h3 style="font-size: 1.2rem; font-weight: 800; color: #c084fc;">La experiencia Kash</h3>
                            <span class="comparison-badge good">Claridad total</span>
                        </div>
                        <ul class="comparison-list">
                            <li class="comparison-item">
                                <span class="comparison-icon" style="color: #c084fc;">✓</span>
                                <span><strong>Dashboard centralizado:</strong> Conoce tu balance exacto en USD y VES en tiempo real.</span>
                            </li>
                            <li class="comparison-item">
                                <span class="comparison-icon" style="color: #c084fc;">✓</span>
                                <span><strong>Tasa de cambio histórica:</strong> Conserva automáticamente la tasa exacta de cada registro.</span>
                            </li>
                            <li class="comparison-item">
                                <span class="comparison-icon" style="color: #c084fc;">✓</span>
                                <span><strong>Control de CxC y CxP:</strong> Sabes exactamente quién te debe y a quién debes pagar.</span>
                            </li>
                            <li class="comparison-item">
                                <span class="comparison-icon" style="color: #c084fc;">✓</span>
                                <span><strong>Inteligencia Artificial:</strong> Sube una foto o PDF de tu comprobante y Kash extrae los datos.</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA FINAL (Estilo Minimalista Stripe / Vercel) -->
        <section class="final-cta-section" id="pricing">
            <div class="container">
                <div class="cta-content-wrapper">
                    <h2 class="cta-title">
                        <span class="gradient-text-white">Empieza a tener tus </span>
                        <span class="gradient-text-purple">números claros.</span>
                    </h2>

                    <p class="cta-description">
                        Lleva los movimientos de tu negocio, controla tus cuentas pendientes y mantén tu balance en USD sin complicaciones.
                    </p>

                    <div class="cta-buttons">
                        @auth
                            <a href="{{ route('dashboard') }}" class="btn btn-primary"
                                style="padding: 1rem 2.6rem; font-size: 1.05rem;">
                                Ir al Dashboard →
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="btn btn-primary"
                                style="padding: 1rem 2.6rem; font-size: 1.05rem;">
                                Empezar gratis ahora →
                            </a>
                            <a href="{{ route('login') }}" class="btn btn-ghost"
                                style="padding: 1rem 2rem; font-size: 1.05rem;">
                                Iniciar sesión
                            </a>
                        @endauth
                    </div>

                    <div style="font-size: 0.85rem; color: var(--text-muted); font-weight: 500;">
                        Sin tarjeta de crédito · Registro en menos de 1 minuto
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <img src="{{ asset('logo/logo_white.png') }}" alt="Kash"
                        style="height: 38px; margin-bottom: 0.5rem;">
                    <p>Herramienta financiera sencilla para negocios. Mantén el control de tus números sin
                        complicaciones.</p>
                </div>

                <div>
                    <div class="footer-title">Producto</div>
                    <ul class="footer-links">
                        <li><a href="#features">Características</a></li>
                        <li><a href="#how-it-works">Cómo funciona</a></li>
                        <li><a href="#pricing">Precios</a></li>
                    </ul>
                </div>

                <div>
                    <div class="footer-title">Plataforma</div>
                    <ul class="footer-links">
                        <li><a href="{{ route('login') }}">Iniciar sesión</a></li>
                        <li><a href="{{ route('register') }}">Crear cuenta</a></li>
                    </ul>
                </div>

                <div>
                    <div class="footer-title">Legal & Contacto</div>
                    <ul class="footer-links">
                        <li><a href="#">Contacto</a></li>
                        <li><a href="#">Privacidad</a></li>
                        <li><a href="#">Términos</a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <div>© 2026 Kash. Todos los derechos reservados.</div>
                <div>Tus números, siempre claros.</div>
            </div>
        </div>
    </footer>

    <script>
        function showTab(tabId, btn) {
            document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('active'));
            document.querySelectorAll('.tab-btn').forEach(el => el.classList.remove('active'));
            document.getElementById(tabId).classList.add('active');
            btn.classList.add('active');
        }

        function toggleMobileMenu() {
            const drawer = document.getElementById('mobileMenuDrawer');
            const hamburgerIcon = document.getElementById('hamburgerIcon');
            const closeIcon = document.getElementById('closeIcon');

            const isActive = drawer.classList.toggle('active');
            hamburgerIcon.style.display = isActive ? 'none' : 'block';
            closeIcon.style.display = isActive ? 'block' : 'none';
        }
    </script>
</body>

</html>
