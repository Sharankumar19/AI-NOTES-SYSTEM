<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'AI Notes') — Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">
    <style>
        :root,
        [data-theme="light"] {
            --sidebar-w: 260px;
            --sidebar-collapsed: 76px;
            --header-h: 64px;
            --bg: #f4f6f9;
            --bg-subtle: #eef1f6;
            --surface: #ffffff;
            --surface-hover: #f8fafc;
            --sidebar-bg: #0f172a;
            --sidebar-text: #94a3b8;
            --sidebar-text-active: #f8fafc;
            --sidebar-accent: #6366f1;
            --sidebar-border: rgba(255, 255, 255, 0.06);
            --border: #e2e8f0;
            --border-strong: #cbd5e1;
            --text: #0f172a;
            --text-secondary: #64748b;
            --text-muted: #94a3b8;
            --accent: #4f46e5;
            --accent-hover: #4338ca;
            --accent-soft: rgba(79, 70, 229, 0.1);
            --accent-glow: rgba(79, 70, 229, 0.25);
            --success: #059669;
            --success-soft: rgba(5, 150, 105, 0.1);
            --danger: #e11d48;
            --danger-soft: rgba(225, 29, 72, 0.1);
            --warning: #d97706;
            --radius-sm: 8px;
            --radius: 12px;
            --radius-lg: 16px;
            --radius-xl: 20px;
            --shadow-xs: 0 1px 2px rgba(15, 23, 42, 0.04);
            --shadow-sm: 0 1px 3px rgba(15, 23, 42, 0.06), 0 1px 2px rgba(15, 23, 42, 0.04);
            --shadow: 0 4px 6px -1px rgba(15, 23, 42, 0.07), 0 2px 4px -2px rgba(15, 23, 42, 0.05);
            --shadow-md: 0 10px 15px -3px rgba(15, 23, 42, 0.08), 0 4px 6px -4px rgba(15, 23, 42, 0.05);
            --shadow-lg: 0 20px 25px -5px rgba(15, 23, 42, 0.08), 0 8px 10px -6px rgba(15, 23, 42, 0.04);
            --transition: 0.22s cubic-bezier(0.4, 0, 0.2, 1);
        }

        [data-theme="dark"] {
            --bg: #0b0f17;
            --bg-subtle: #111827;
            --surface: #151b28;
            --surface-hover: #1c2433;
            --sidebar-bg: #070b12;
            --sidebar-text: #64748b;
            --sidebar-text-active: #f1f5f9;
            --sidebar-border: rgba(255, 255, 255, 0.05);
            --border: #1e293b;
            --border-strong: #334155;
            --text: #f1f5f9;
            --text-secondary: #94a3b8;
            --text-muted: #64748b;
            --accent: #818cf8;
            --accent-hover: #a5b4fc;
            --accent-soft: rgba(129, 140, 248, 0.12);
            --accent-glow: rgba(129, 140, 248, 0.2);
            --shadow-xs: 0 1px 2px rgba(0, 0, 0, 0.3);
            --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.4);
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.35);
            --shadow-md: 0 10px 15px -3px rgba(0, 0, 0, 0.4);
            --shadow-lg: 0 20px 25px -5px rgba(0, 0, 0, 0.45);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Instrument Sans', system-ui, -apple-system, sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(14px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes scaleIn {
            from { opacity: 0; transform: scale(0.92); }
            to { opacity: 1; transform: scale(1); }
        }

        @keyframes iconPop {
            0% { transform: scale(1); }
            40% { transform: scale(0.85); }
            100% { transform: scale(1); }
        }

        @keyframes bellRing {
            0%, 100% { transform: rotate(0); }
            20% { transform: rotate(12deg); }
            40% { transform: rotate(-10deg); }
            60% { transform: rotate(6deg); }
            80% { transform: rotate(-4deg); }
        }

        @keyframes pulseDot {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.35); opacity: 0.75; }
        }

        @keyframes shimmerLine {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }

        .app {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            z-index: 100;
            width: var(--sidebar-w);
            height: 100vh;
            background: var(--sidebar-bg);
            border-right: 1px solid var(--sidebar-border);
            display: flex;
            flex-direction: column;
            transition: width var(--transition), transform var(--transition);
            overflow: hidden;
        }

        body.sidebar-collapsed .sidebar {
            width: var(--sidebar-collapsed);
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            padding: 1.15rem 1.1rem;
            border-bottom: 1px solid var(--sidebar-border);
            min-height: var(--header-h);
        }

        .sidebar-logo {
            width: 40px;
            height: 40px;
            flex-shrink: 0;
            border-radius: 12px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            display: grid;
            place-items: center;
            box-shadow: 0 8px 20px rgba(99, 102, 241, 0.35);
            transition: transform var(--transition), box-shadow var(--transition);
        }

        .sidebar-logo:hover {
            transform: scale(1.05) rotate(-3deg);
            box-shadow: 0 10px 24px rgba(99, 102, 241, 0.45);
        }

        .sidebar-logo svg { width: 20px; height: 20px; color: white; }

        .sidebar-brand-text {
            overflow: hidden;
            white-space: nowrap;
            transition: opacity var(--transition);
        }

        body.sidebar-collapsed .sidebar-brand-text {
            opacity: 0;
            width: 0;
        }

        .sidebar-brand-text h1 {
            font-size: 1rem;
            font-weight: 650;
            color: var(--sidebar-text-active);
            letter-spacing: -0.02em;
        }

        .sidebar-brand-text span {
            font-size: 0.72rem;
            color: var(--sidebar-text);
        }

        .sidebar-nav {
            flex: 1;
            padding: 1rem 0.65rem;
            overflow-y: auto;
            overflow-x: hidden;
        }

        .nav-section-label {
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--sidebar-text);
            padding: 0.5rem 0.75rem 0.65rem;
            opacity: 0.7;
            white-space: nowrap;
            transition: opacity var(--transition);
        }

        body.sidebar-collapsed .nav-section-label {
            opacity: 0;
            height: 0;
            padding: 0;
            overflow: hidden;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.7rem 0.85rem;
            margin-bottom: 0.2rem;
            border-radius: var(--radius);
            color: var(--sidebar-text);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            transition: all var(--transition);
            white-space: nowrap;
        }

        .nav-link svg {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
            opacity: 0.85;
            transition: transform var(--transition), opacity var(--transition);
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.06);
            color: var(--sidebar-text-active);
            transform: translateX(2px);
        }

        .nav-link:hover svg {
            transform: scale(1.12);
            opacity: 1;
        }

        .nav-link.active {
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.25), rgba(139, 92, 246, 0.15));
            color: var(--sidebar-text-active);
            box-shadow: inset 3px 0 0 var(--sidebar-accent);
        }

        .nav-link.active svg {
            opacity: 1;
            filter: drop-shadow(0 0 6px rgba(99, 102, 241, 0.5));
        }

        .nav-link span.label {
            transition: opacity var(--transition);
        }

        body.sidebar-collapsed .nav-link span.label {
            opacity: 0;
            width: 0;
            overflow: hidden;
        }

        body.sidebar-collapsed .nav-link {
            justify-content: center;
            padding: 0.7rem;
        }

        .sidebar-footer {
            padding: 0.85rem;
            border-top: 1px solid var(--sidebar-border);
        }

        .sidebar-user {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.65rem;
            border-radius: var(--radius);
            background: rgba(255, 255, 255, 0.04);
            overflow: hidden;
        }

        .sidebar-user-avatar {
            width: 36px;
            height: 36px;
            flex-shrink: 0;
            border-radius: 10px;
            background: linear-gradient(135deg, #06b6d4, #6366f1);
            display: grid;
            place-items: center;
            font-size: 0.8rem;
            font-weight: 700;
            color: white;
        }

        .sidebar-user-info {
            overflow: hidden;
            transition: opacity var(--transition);
        }

        body.sidebar-collapsed .sidebar-user-info {
            opacity: 0;
            width: 0;
        }

        .sidebar-user-info p:first-child {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--sidebar-text-active);
        }

        .sidebar-user-info p:last-child {
            font-size: 0.72rem;
            color: var(--sidebar-text);
        }

        /* Main shell */
        .main-shell {
            flex: 1;
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left var(--transition);
        }

        body.sidebar-collapsed .main-shell {
            margin-left: var(--sidebar-collapsed);
        }

        /* Header */
        .top-header {
            position: sticky;
            top: 0;
            z-index: 50;
            height: var(--header-h);
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 0 1.5rem;
            box-shadow: var(--shadow-xs);
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            min-width: 0;
        }

        .header-title h2 {
            font-size: 1.1rem;
            font-weight: 650;
            letter-spacing: -0.02em;
        }

        .header-title p {
            font-size: 0.78rem;
            color: var(--text-secondary);
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .header-search {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background: var(--bg-subtle);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 0.45rem 0.85rem;
            min-width: 200px;
            max-width: 320px;
            transition: border-color var(--transition), box-shadow var(--transition);
        }

        .header-search:focus-within {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px var(--accent-soft);
        }

        .header-search svg {
            width: 18px;
            height: 18px;
            color: var(--text-muted);
            flex-shrink: 0;
        }

        .header-search input {
            border: none;
            background: transparent;
            font-family: inherit;
            font-size: 0.88rem;
            color: var(--text);
            width: 100%;
            min-width: 0;
        }

        .header-search input:focus { outline: none; }
        .header-search input::placeholder { color: var(--text-muted); }

        .icon-btn {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            background: var(--surface);
            color: var(--text-secondary);
            cursor: pointer;
            transition: background var(--transition), color var(--transition),
                border-color var(--transition), transform 0.15s ease, box-shadow var(--transition);
            overflow: hidden;
        }

        .icon-btn::after {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at center, var(--accent-soft) 0%, transparent 70%);
            opacity: 0;
            transform: scale(0);
            transition: opacity 0.3s, transform 0.3s;
        }

        .icon-btn:hover {
            background: var(--surface-hover);
            color: var(--accent);
            border-color: var(--border-strong);
            transform: translateY(-1px);
            box-shadow: var(--shadow-sm);
        }

        .icon-btn:active {
            transform: scale(0.92);
        }

        .icon-btn:active::after {
            opacity: 1;
            transform: scale(1.5);
        }

        .icon-btn svg {
            width: 18px;
            height: 18px;
            position: relative;
            z-index: 1;
            transition: transform var(--transition);
        }

        .icon-btn.is-animating svg {
            animation: iconPop 0.35s ease;
        }

        .icon-btn-notify .notify-dot {
            position: absolute;
            top: 8px;
            right: 8px;
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--danger);
            border: 2px solid var(--surface);
            z-index: 2;
            animation: pulseDot 2s ease-in-out infinite;
        }

        .icon-btn-notify:hover svg {
            animation: bellRing 0.6s ease;
        }

        /* Theme toggle */
        .theme-toggle {
            position: relative;
        }

        .theme-toggle .theme-icon {
            position: absolute;
            inset: 0;
            margin: auto;
            transition: transform 0.45s cubic-bezier(0.34, 1.56, 0.64, 1),
                opacity 0.3s ease;
        }

        .theme-toggle .icon-sun {
            opacity: 1;
            transform: rotate(0deg) scale(1);
        }

        .theme-toggle .icon-moon {
            opacity: 0;
            transform: rotate(-90deg) scale(0.5);
        }

        .theme-toggle.is-dark .icon-sun {
            opacity: 0;
            transform: rotate(90deg) scale(0.5);
        }

        .theme-toggle.is-dark .icon-moon {
            opacity: 1;
            transform: rotate(0deg) scale(1);
        }

        /* Sidebar toggle icon swap */
        .sidebar-toggle .toggle-icon {
            position: absolute;
            inset: 0;
            margin: auto;
            transition: opacity 0.25s ease, transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .sidebar-toggle .icon-expand {
            opacity: 1;
            transform: rotate(0deg);
        }

        .sidebar-toggle .icon-collapse {
            opacity: 0;
            transform: rotate(-90deg) scale(0.6);
        }

        body.sidebar-collapsed .sidebar-toggle .icon-expand,
        body.sidebar-mobile-open .sidebar-toggle .icon-expand {
            opacity: 0;
            transform: rotate(90deg) scale(0.6);
        }

        body.sidebar-collapsed .sidebar-toggle .icon-collapse {
            opacity: 1;
            transform: rotate(0deg);
        }

        body.sidebar-mobile-open .sidebar-toggle .icon-collapse {
            opacity: 1;
            transform: rotate(0deg);
        }

        body.sidebar-mobile-open .sidebar-toggle .icon-expand {
            opacity: 0;
        }

        .profile-btn {
            display: flex;
            align-items: center;
            gap: 0.55rem;
            padding: 0.35rem 0.5rem 0.35rem 0.35rem;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            background: var(--surface);
            cursor: pointer;
            transition: all var(--transition);
        }

        .profile-btn:hover {
            background: var(--surface-hover);
            border-color: var(--border-strong);
        }

        .profile-avatar {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: linear-gradient(135deg, var(--accent), #8b5cf6);
            display: grid;
            place-items: center;
            font-size: 0.75rem;
            font-weight: 700;
            color: white;
        }

        .profile-name {
            font-size: 0.85rem;
            font-weight: 600;
            padding-right: 0.35rem;
        }

        .profile-menu {
            position: absolute;
            top: calc(100% + 6px);
            right: 0;
            min-width: 180px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow-md);
            padding: 0.35rem;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-6px);
            transition: all var(--transition);
        }

        .profile-wrap { position: relative; }

        .profile-wrap.open .profile-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .profile-wrap.open .profile-btn svg.chevron {
            transform: rotate(180deg);
        }

        .profile-btn svg.chevron {
            transition: transform var(--transition);
        }

        .profile-menu a,
        .profile-menu button {
            display: flex;
            align-items: center;
            gap: 0.55rem;
            width: 100%;
            padding: 0.55rem 0.75rem;
            border: none;
            background: none;
            border-radius: var(--radius-sm);
            font-family: inherit;
            font-size: 0.85rem;
            color: var(--text);
            text-decoration: none;
            cursor: pointer;
            transition: background var(--transition), transform 0.15s ease;
            opacity: 0;
            transform: translateX(-6px);
            animation: none;
        }

        .profile-wrap.open .profile-menu a,
        .profile-wrap.open .profile-menu button {
            animation: slideUp 0.3s ease forwards;
        }

        .profile-wrap.open .profile-menu a:nth-child(1),
        .profile-wrap.open .profile-menu button:nth-child(1) { animation-delay: 0.03s; }
        .profile-wrap.open .profile-menu a:nth-child(2),
        .profile-wrap.open .profile-menu button:nth-child(2) { animation-delay: 0.06s; }
        .profile-wrap.open .profile-menu button:nth-child(3) { animation-delay: 0.09s; }

        .profile-menu a svg,
        .profile-menu button svg {
            width: 16px;
            height: 16px;
            color: var(--text-secondary);
            flex-shrink: 0;
        }

        .profile-menu a:hover,
        .profile-menu button:hover {
            background: var(--bg-subtle);
            transform: translateX(2px);
        }

        /* Content */
        .page-content {
            flex: 1;
            padding: 1.5rem;
        }

        .content-inner {
            max-width: 1280px;
            margin: 0 auto;
            width: 100%;
        }

        .page-intro {
            margin-bottom: 1.25rem;
            animation: slideUp 0.5s ease backwards;
        }

        .page-intro h1 {
            font-size: 1.5rem;
            font-weight: 650;
            letter-spacing: -0.03em;
            margin-bottom: 0.25rem;
        }

        .page-intro p {
            font-size: 0.9rem;
            color: var(--text-secondary);
        }

        .content-inner > .stats-row { animation: slideUp 0.5s ease 0.05s backwards; }
        .content-inner > .search-card,
        .content-inner > .card.search-card { animation: slideUp 0.5s ease 0.1s backwards; }
        .content-inner > .workspace { animation: slideUp 0.5s ease 0.15s backwards; }

        /* Shared card */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);
            transition: box-shadow var(--transition);
        }

        .card:hover { box-shadow: var(--shadow); }

        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1rem 1.25rem;
            border-bottom: 1px solid var(--border);
        }

        .card-header h3 {
            font-size: 0.78rem;
            font-weight: 650;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--text-secondary);
        }

        .card-body { padding: 1rem 1.25rem; }

        /* Stats row */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 1rem;
            margin-bottom: 1.25rem;
        }

        .stat-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 1.1rem 1.25rem;
            box-shadow: var(--shadow-sm);
            transition: transform var(--transition), box-shadow var(--transition);
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow);
        }

        .stat-card .stat-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: grid;
            place-items: center;
            margin-bottom: 0.75rem;
            transition: transform var(--transition);
        }

        .stat-card:hover .stat-icon {
            transform: scale(1.08) rotate(-4deg);
        }

        .stat-card .stat-icon svg { width: 18px; height: 18px; }

        .stat-card .stat-icon.indigo { background: var(--accent-soft); color: var(--accent); }
        .stat-card .stat-icon.emerald { background: var(--success-soft); color: var(--success); }
        .stat-card .stat-icon.amber { background: rgba(217, 119, 6, 0.1); color: var(--warning); }

        .stat-label {
            font-size: 0.78rem;
            color: var(--text-secondary);
            margin-bottom: 0.2rem;
        }

        .stat-value {
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: -0.03em;
            transition: transform 0.3s ease;
        }

        .stat-value.is-updating {
            animation: iconPop 0.35s ease;
        }

        /* Buttons */
        button, .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            padding: 0.6rem 1.1rem;
            border: none;
            border-radius: var(--radius-sm);
            font-family: inherit;
            font-size: 0.88rem;
            font-weight: 600;
            cursor: pointer;
            transition: all var(--transition);
            text-decoration: none;
        }

        button:disabled { opacity: 0.45; cursor: not-allowed; transform: none !important; }

        button:active:not(:disabled),
        .btn:active:not(:disabled) {
            transform: scale(0.97);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--accent), #7c3aed);
            color: white;
            box-shadow: 0 4px 12px var(--accent-glow);
        }

        .btn-primary:hover:not(:disabled) {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px var(--accent-glow);
        }

        .btn-secondary {
            background: var(--surface);
            color: var(--text);
            border: 1px solid var(--border-strong);
        }

        .btn-secondary:hover:not(:disabled) {
            background: var(--bg-subtle);
        }

        .btn-ghost {
            background: transparent;
            color: var(--text-secondary);
            border: 1px solid var(--border);
        }

        .btn-ghost:hover:not(:disabled) {
            background: var(--accent-soft);
            color: var(--accent);
            border-color: transparent;
        }

        .btn-danger {
            background: var(--danger-soft);
            color: var(--danger);
            border: 1px solid rgba(225, 29, 72, 0.2);
        }

        .btn-danger:hover:not(:disabled) {
            background: var(--danger);
            color: white;
        }

        .btn-ai {
            background: var(--accent-soft);
            color: var(--accent);
            border: 1px solid var(--border);
        }

        .btn-ai:hover:not(:disabled) {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px var(--accent-soft);
        }

        .btn-icon { padding: 0.55rem; min-width: 36px; }

        .btn-icon svg { width: 18px; height: 18px; }

        .btn-icon:hover:not(:disabled) svg {
            transform: scale(1.1);
        }

        .btn-icon svg {
            transition: transform var(--transition);
        }

        /* Toast */
        .toast {
            position: fixed;
            bottom: 1.5rem;
            left: 50%;
            transform: translateX(-50%) translateY(80px);
            background: var(--surface);
            border: 1px solid var(--border);
            padding: 0.85rem 1.35rem;
            border-radius: 999px;
            font-size: 0.88rem;
            font-weight: 500;
            box-shadow: var(--shadow-lg);
            z-index: 300;
            opacity: 0;
            transition: all 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .toast.show {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
        }

        .toast.error { border-color: rgba(225, 29, 72, 0.3); color: var(--danger); }

        .loading {
            display: inline-block;
            width: 14px;
            height: 14px;
            border: 2px solid var(--border);
            border-top-color: var(--accent);
            border-radius: 50%;
            animation: spin 0.7s linear infinite;
        }

        @keyframes spin { to { transform: rotate(360deg); } }

        /* Mobile overlay */
        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 90;
            opacity: 0;
            transition: opacity var(--transition);
        }

        body.sidebar-mobile-open .sidebar-backdrop {
            display: block;
            opacity: 1;
        }

        body.sidebar-mobile-open .sidebar {
            box-shadow: var(--shadow-lg);
        }

        @media (max-width: 1024px) {
            .sidebar {
                transform: translateX(-100%);
            }

            body.sidebar-mobile-open .sidebar {
                transform: translateX(0);
            }

            .main-shell,
            body.sidebar-collapsed .main-shell {
                margin-left: 0;
            }

            .header-search { display: none; }

            .profile-name { display: none; }
        }

        @media (max-width: 640px) {
            .page-content { padding: 1rem; }
            .top-header { padding: 0 1rem; }
        }

        @yield('styles')
    </style>
</head>
<body>
    <div class="sidebar-backdrop" id="sidebarBackdrop" aria-hidden="true"></div>

    <div class="app">
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-brand">
                <div class="sidebar-logo">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                </div>
                <div class="sidebar-brand-text">
                    <h1>AI Notes</h1>
                    <span>Management System</span>
                </div>
            </div>

            <nav class="sidebar-nav" aria-label="Main navigation">
                <p class="nav-section-label">Main</p>
                <a href="{{ url('/') }}" class="nav-link @yield('nav-notes-active', '')" title="Notes">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span class="label">Notes</span>
                </a>
                <a href="#semantic-search" class="nav-link" title="Semantic Search">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <span class="label">Search</span>
                </a>
                <a href="#workspace" class="nav-link" title="Workspace">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"/></svg>
                    <span class="label">Workspace</span>
                </a>

                <p class="nav-section-label" style="margin-top: 1rem;">System</p>
                <a href="#" class="nav-link" title="Analytics">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    <span class="label">Analytics</span>
                </a>
                <a href="#" class="nav-link" title="Settings">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span class="label">Settings</span>
                </a>
            </nav>

            <div class="sidebar-footer">
                <div class="sidebar-user">
                    <div class="sidebar-user-avatar">AD</div>
                    <div class="sidebar-user-info">
                        <p>Admin</p>
                        <p>System Administrator</p>
                    </div>
                </div>
            </div>
        </aside>

        <div class="main-shell">
            <header class="top-header">
                <div class="header-left">
                    <button type="button" class="icon-btn sidebar-toggle" id="sidebarToggle" aria-label="Toggle sidebar">
                        <svg class="toggle-icon icon-expand" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/></svg>
                        <svg class="toggle-icon icon-collapse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/></svg>
                    </button>
                    <div class="header-title">
                        <h2>@yield('header-title', 'Dashboard')</h2>
                        <p>@yield('header-subtitle', 'Manage your notes')</p>
                    </div>
                </div>

                <div class="header-right">
                    <div class="header-search">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <input type="search" id="headerSearch" placeholder="Quick search notes…" autocomplete="off">
                    </div>

                    <button type="button" class="icon-btn theme-toggle" id="themeToggle" aria-label="Toggle theme">
                        <svg class="theme-icon icon-sun" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        <svg class="theme-icon icon-moon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                    </button>

                    <button type="button" class="icon-btn icon-btn-notify" aria-label="Notifications">
                        <span class="notify-dot" aria-hidden="true"></span>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    </button>

                    <div class="profile-wrap" id="profileWrap">
                        <button type="button" class="profile-btn" id="profileBtn" aria-expanded="false" aria-haspopup="true">
                            <span class="profile-avatar">AD</span>
                            <span class="profile-name">Admin</span>
                            <svg class="chevron" width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div class="profile-menu" role="menu">
                            <a href="#" role="menuitem">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                Profile
                            </a>
                            <a href="#" role="menuitem">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                                Preferences
                            </a>
                            <button type="button" role="menuitem" id="profileThemeBtn">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                                Toggle theme
                            </button>
                        </div>
                    </div>
                </div>
            </header>

            <main class="page-content">
                <div class="content-inner">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <div id="toast" class="toast"></div>

    <script>
        (function () {
            const STORAGE_THEME = 'ai-notes-theme';
            const STORAGE_SIDEBAR = 'ai-notes-sidebar-collapsed';
            const html = document.documentElement;
            const body = document.body;

            function applyTheme(theme) {
                html.setAttribute('data-theme', theme);
                const toggle = document.getElementById('themeToggle');
                if (toggle) {
                    toggle.classList.toggle('is-dark', theme === 'dark');
                }
            }

            function pulseBtn(btn) {
                if (!btn) return;
                btn.classList.remove('is-animating');
                void btn.offsetWidth;
                btn.classList.add('is-animating');
                setTimeout(() => btn.classList.remove('is-animating'), 350);
            }

            function initTheme() {
                const saved = localStorage.getItem(STORAGE_THEME);
                const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                applyTheme(saved || (prefersDark ? 'dark' : 'light'));
            }

            function toggleTheme() {
                const next = html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
                localStorage.setItem(STORAGE_THEME, next);
                applyTheme(next);
                pulseBtn(document.getElementById('themeToggle'));
            }

            function initSidebar() {
                if (localStorage.getItem(STORAGE_SIDEBAR) === 'true') {
                    body.classList.add('sidebar-collapsed');
                }
            }

            function toggleSidebar() {
                const btn = document.getElementById('sidebarToggle');
                if (window.innerWidth <= 1024) {
                    body.classList.toggle('sidebar-mobile-open');
                    pulseBtn(btn);
                    return;
                }
                body.classList.toggle('sidebar-collapsed');
                localStorage.setItem(STORAGE_SIDEBAR, body.classList.contains('sidebar-collapsed'));
                pulseBtn(btn);
            }

            initTheme();
            initSidebar();

            document.getElementById('themeToggle')?.addEventListener('click', toggleTheme);
            document.getElementById('profileThemeBtn')?.addEventListener('click', toggleTheme);
            document.getElementById('sidebarToggle')?.addEventListener('click', toggleSidebar);
            document.getElementById('sidebarBackdrop')?.addEventListener('click', () => {
                body.classList.remove('sidebar-mobile-open');
            });

            document.getElementById('profileBtn')?.addEventListener('click', (e) => {
                e.stopPropagation();
                document.getElementById('profileWrap')?.classList.toggle('open');
            });

            document.addEventListener('click', () => {
                document.getElementById('profileWrap')?.classList.remove('open');
            });

            window.addEventListener('resize', () => {
                if (window.innerWidth > 1024) {
                    body.classList.remove('sidebar-mobile-open');
                }
            });

            const headerSearch = document.getElementById('headerSearch');
            if (headerSearch) {
                headerSearch.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter') {
                        const main = document.getElementById('searchQuery');
                        if (main) {
                            main.value = headerSearch.value;
                            document.getElementById('searchBtn')?.click();
                            document.getElementById('semantic-search')?.scrollIntoView({ behavior: 'smooth' });
                        }
                    }
                });
            }
        })();
    </script>

    @yield('scripts')
</body>
</html>
