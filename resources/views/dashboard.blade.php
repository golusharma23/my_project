<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Students Management System — Role-Based Admin and Student Portal">
    <title>@yield('title', 'Dashboard — Students Management')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        /* =====================================================================
           1. CSS CUSTOM PROPERTIES & DESIGN TOKENS
           ===================================================================== */
        :root {
            --bg-body: #f4f6f9;
            --bg-surface: #ffffff;
            --bg-subtle: #f9fafb;
            --bg-muted: #f3f4f6;
            --bg-active: #eef2ff;
            --bg-active-hover: #e0e7ff;
            --bg-badge-admin: #dbeafe;
            --bg-badge-student: #dcfce7;
            --bg-badge-warning: #fef3c7;
            --bg-badge-danger: #fee2e2;

            --border-color: #e5e7eb;
            --border-light: #f0f0f0;
            --border-strong: #d1d5db;

            --text-main: #111827;
            --text-secondary: #1f2937;
            --text-nav: #374151;
            --text-muted: #6b7280;
            --text-section: #9ca3af;
            --text-inverse: #ffffff;

            --accent-primary: #1d4ed8;
            --accent-primary-hover: #1e40af;
            --accent-primary-soft: rgba(29, 78, 216, 0.12);
            --accent-success: #15803d;
            --accent-success-soft: rgba(21, 128, 61, 0.12);
            --accent-warning: #b45309;
            --accent-warning-soft: rgba(180, 83, 9, 0.12);
            --accent-danger: #b91c1c;
            --accent-danger-soft: rgba(185, 28, 28, 0.12);
            --accent-info: #0369a1;
            --accent-info-soft: rgba(3, 105, 161, 0.12);

            --sidebar-width: 252px;
            --sidebar-collapsed-width: 78px;
            --topbar-height: 60px;

            --radius-xs: 4px;
            --radius-sm: 6px;
            --radius-md: 8px;
            --radius-lg: 12px;
            --radius-xl: 16px;
            --radius-pill: 9999px;

            --shadow-xs: 0 1px 2px rgba(16, 24, 40, 0.04);
            --shadow-sm: 0 1px 3px rgba(16, 24, 40, 0.06), 0 1px 2px rgba(16, 24, 40, 0.04);
            --shadow-md: 0 4px 12px rgba(16, 24, 40, 0.07);
            --shadow-lg: 0 10px 24px rgba(16, 24, 40, 0.09);

            --transition-fast: 0.16s ease;
            --transition-normal: 0.24s ease;
            --transition-slow: 0.32s cubic-bezier(0.4, 0, 0.2, 1);

            --z-topbar: 1020;
            --z-backdrop: 1030;
            --z-sidebar: 1040;
            --z-toast: 1060;
        }

        /* =====================================================================
           2. RESET & BASE TYPOGRAPHY
           ===================================================================== */
        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            -webkit-text-size-adjust: 100%;
        }

        body {
            background-color: var(--bg-body);
            color: var(--text-main);
            margin: 0;
            padding: 0;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            font-size: 14px;
            line-height: 1.5;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        a {
            color: var(--accent-primary);
            transition: color var(--transition-fast);
        }

        a:hover {
            color: var(--accent-primary-hover);
        }

        /* Custom subtle scrollbar */
        ::-webkit-scrollbar {
            width: 7px;
            height: 7px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: #d1d5db;
            border-radius: 999px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #9ca3af;
        }

        /* =====================================================================
           3. MAIN APPLICATION SHELL
           ===================================================================== */
        .app-shell {
            display: flex;
            min-height: 100vh;
            width: 100%;
            position: relative;
        }

        .app-sidebar {
            width: var(--sidebar-width);
            background: var(--bg-surface);
            border-right: 1px solid var(--border-color);
            padding: 20px 14px 24px;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            transition: transform var(--transition-normal), width var(--transition-normal), padding var(--transition-normal);
            z-index: var(--z-sidebar);
            position: relative;
        }

        .app-sidebar .brand {
            font-size: 18px;
            font-weight: 700;
            color: var(--text-main);
            padding: 6px 10px 16px;
            border-bottom: 1px solid var(--border-light);
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            letter-spacing: -0.015em;
        }

        .brand-left {
            display: flex;
            align-items: center;
            gap: 9px;
            min-width: 0;
        }

        .brand-logo-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: var(--accent-primary);
            box-shadow: 0 0 0 4px var(--accent-primary-soft);
            flex-shrink: 0;
        }

        .app-sidebar .brand-badge {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            padding: 2px 8px;
            border-radius: var(--radius-pill);
            background: var(--bg-active);
            color: var(--accent-primary);
            flex-shrink: 0;
        }

        .app-sidebar .nav-section {
            margin-bottom: 6px;
        }

        .app-sidebar .nav-link {
            color: var(--text-nav);
            border-radius: var(--radius-md);
            padding: 9px 12px;
            margin-bottom: 4px;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 9px;
            text-decoration: none;
            transition: background-color var(--transition-fast), color var(--transition-fast), transform var(--transition-fast);
        }

        .nav-link-inner {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }

        .nav-link-inner span {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .app-sidebar .nav-link i {
            font-size: 15px;
            opacity: 0.82;
            flex-shrink: 0;
            transition: opacity var(--transition-fast), color var(--transition-fast);
        }

        .app-sidebar .nav-link:hover {
            background: var(--bg-active);
            color: var(--accent-primary);
        }

        .app-sidebar .nav-link.active {
            background: var(--bg-active);
            color: var(--accent-primary);
            font-weight: 600;
            box-shadow: inset 3px 0 0 var(--accent-primary);
        }

        .app-sidebar .nav-link.active i,
        .app-sidebar .nav-link:hover i {
            opacity: 1;
            color: var(--accent-primary);
        }

        .nav-count-pill {
            font-size: 11px;
            font-weight: 600;
            padding: 1px 7px;
            border-radius: var(--radius-pill);
            background: var(--bg-muted);
            color: var(--text-muted);
        }

        .app-sidebar .nav-link.active .nav-count-pill {
            background: #dbeafe;
            color: var(--accent-primary);
        }

        .app-sidebar-footer {
            margin-top: auto;
            padding-top: 16px;
            border-top: 1px solid var(--border-light);
        }

        .app-sidebar-meta {
            background: var(--bg-subtle);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            padding: 11px 12px;
            font-size: 12px;
            color: var(--text-muted);
            line-height: 1.45;
        }

        .sidebar-status-dot {
            display: inline-block;
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background-color: #16a34a;
            margin-right: 5px;
        }

        /* =====================================================================
           4. COLLAPSED SIDEBAR MODE (DESKTOP)
           ===================================================================== */
        body.sidebar-collapsed .app-sidebar {
            width: var(--sidebar-collapsed-width);
            padding-left: 10px;
            padding-right: 10px;
        }

        body.sidebar-collapsed .app-sidebar .brand-text,
        body.sidebar-collapsed .app-sidebar .brand-badge,
        body.sidebar-collapsed .app-sidebar .section-title,
        body.sidebar-collapsed .app-sidebar .nav-link span,
        body.sidebar-collapsed .app-sidebar .nav-count-pill,
        body.sidebar-collapsed .app-sidebar .app-sidebar-meta {
            display: none;
        }

        body.sidebar-collapsed .app-sidebar .brand {
            justify-content: center;
            padding-left: 0;
            padding-right: 0;
        }

        body.sidebar-collapsed .app-sidebar .nav-link {
            justify-content: center;
            padding: 10px;
        }

        body.sidebar-collapsed .app-sidebar .nav-link i {
            font-size: 17px;
        }

        /* =====================================================================
           5. MAIN CONTENT AREA & TOPBAR
           ===================================================================== */
        .app-main {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
            background: var(--bg-body);
        }

        .app-topbar {
            min-height: var(--topbar-height);
            background: var(--bg-surface);
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 24px;
            gap: 16px;
            position: sticky;
            top: 0;
            z-index: var(--z-topbar);
            box-shadow: var(--shadow-xs);
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .sidebar-toggle-btn,
        .desktop-collapse-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            background: var(--bg-surface);
            color: var(--text-nav);
            cursor: pointer;
            transition: background-color var(--transition-fast), border-color var(--transition-fast);
            flex-shrink: 0;
        }

        .sidebar-toggle-btn:hover,
        .desktop-collapse-btn:hover {
            background: var(--bg-subtle);
            border-color: var(--border-strong);
        }

        .sidebar-toggle-btn {
            display: none;
        }

        .topbar-title-group {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .topbar-title {
            font-weight: 600;
            font-size: 15px;
            color: var(--text-main);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .topbar-clock {
            font-size: 12px;
            color: var(--text-muted);
            background: var(--bg-subtle);
            border: 1px solid var(--border-light);
            padding: 4px 10px;
            border-radius: var(--radius-pill);
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .user-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: var(--bg-subtle);
            border: 1px solid var(--border-color);
            padding: 4px 10px;
            border-radius: var(--radius-pill);
            font-size: 12.5px;
            color: var(--text-nav);
            font-weight: 500;
        }

        .role-tag {
            font-size: 10.5px;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: var(--radius-pill);
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .role-tag-admin {
            background: var(--bg-badge-admin);
            color: #1e40af;
        }

        .role-tag-student {
            background: var(--bg-badge-student);
            color: #166534;
        }

        /* =====================================================================
           6. CONTENT CONTAINERS & SECTION HEADINGS
           ===================================================================== */
        .app-content {
            padding: 24px;
            flex: 1;
            width: 100%;
            max-width: 1480px;
        }

        .section-title {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--text-section);
            margin: 14px 12px 6px;
            font-weight: 600;
        }

        .page-header-bar {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 22px;
        }

        .page-header-title {
            font-size: 22px;
            font-weight: 700;
            color: var(--text-main);
            margin: 0 0 2px;
            letter-spacing: -0.015em;
        }

        .page-header-subtitle {
            font-size: 13px;
            color: var(--text-muted);
            margin: 0;
        }

        /* =====================================================================
           7. DASHBOARD CARDS, METRIC WIDGETS & PROGRESS BARS
           ===================================================================== */
        .dashboard-card {
            background: var(--bg-surface);
            border: 1px solid var(--border-light);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);
            transition: transform var(--transition-fast), box-shadow var(--transition-fast), border-color var(--transition-fast);
        }

        .dashboard-card:hover {
            box-shadow: var(--shadow-md);
            border-color: var(--border-color);
        }

        .stat-label {
            font-size: 12.5px;
            color: var(--text-muted);
            font-weight: 500;
        }

        .stat-value {
            font-size: 28px;
            font-weight: 700;
            color: var(--text-main);
            line-height: 1.2;
            letter-spacing: -0.02em;
        }

        .stat-subtext {
            font-size: 12px;
            color: var(--text-muted);
        }

        .stat-icon-box {
            width: 42px;
            height: 42px;
            border-radius: var(--radius-md);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .stat-icon-primary {
            background: var(--accent-primary-soft);
            color: var(--accent-primary);
        }

        .stat-icon-success {
            background: var(--accent-success-soft);
            color: var(--accent-success);
        }

        .stat-icon-warning {
            background: var(--accent-warning-soft);
            color: var(--accent-warning);
        }

        .stat-icon-info {
            background: var(--accent-info-soft);
            color: var(--accent-info);
        }

        .quick-info-list {
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .quick-info-list li {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid var(--border-light);
            font-size: 13px;
            gap: 10px;
        }

        .quick-info-list li:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .distribution-item {
            margin-bottom: 12px;
        }

        .distribution-item:last-child {
            margin-bottom: 0;
        }

        .distribution-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 12.5px;
            margin-bottom: 5px;
        }

        .distribution-bar-track {
            width: 100%;
            height: 7px;
            background: var(--bg-muted);
            border-radius: var(--radius-pill);
            overflow: hidden;
        }

        .distribution-bar-fill {
            height: 100%;
            border-radius: var(--radius-pill);
            background: var(--accent-primary);
            transition: width 0.4s ease;
        }

        /* =====================================================================
           8. TABLES, AVATARS & SEARCH INPUTS
           ===================================================================== */
        .table-toolbar {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .table-search-box {
            position: relative;
            min-width: 220px;
            max-width: 280px;
            width: 100%;
        }

        .table-search-box i {
            position: absolute;
            left: 11px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 13px;
            pointer-events: none;
        }

        .table-search-box input {
            padding-left: 32px;
            font-size: 13px;
            border-radius: var(--radius-md);
            border: 1px solid var(--border-color);
            background: var(--bg-subtle);
        }

        .table-search-box input:focus {
            background: var(--bg-surface);
            border-color: var(--accent-primary);
            box-shadow: 0 0 0 3px var(--accent-primary-soft);
        }

        .avatar-initials {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: var(--bg-active);
            color: var(--accent-primary);
            font-weight: 700;
            font-size: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            text-transform: uppercase;
        }

        .avatar-thumb {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            object-fit: cover;
            border: 1px solid var(--border-color);
            flex-shrink: 0;
        }

        .table > :not(caption) > * > * {
            padding-top: 0.72rem;
            padding-bottom: 0.72rem;
        }

        /* =====================================================================
           9. ACTION SHORTCUT TILES
           ===================================================================== */
        .shortcut-tile {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border: 1px solid var(--border-light);
            border-radius: var(--radius-md);
            background: var(--bg-subtle);
            color: var(--text-main);
            text-decoration: none;
            transition: all var(--transition-fast);
        }

        .shortcut-tile:hover {
            background: var(--bg-active);
            border-color: #c7d2fe;
            color: var(--accent-primary);
            transform: translateY(-1px);
        }

        .shortcut-tile-icon {
            width: 36px;
            height: 36px;
            border-radius: var(--radius-md);
            background: var(--bg-surface);
            border: 1px solid var(--border-color);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            color: var(--accent-primary);
            flex-shrink: 0;
        }

        /* =====================================================================
           10. FOOTER & BACKDROP
           ===================================================================== */
        .app-footer {
            background: var(--bg-surface);
            border-top: 1px solid var(--border-color);
            padding: 13px 24px;
            font-size: 12px;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
        }

        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(17, 24, 39, 0.45);
            backdrop-filter: blur(1px);
            z-index: var(--z-backdrop);
        }

        .sidebar-backdrop.show {
            display: block;
        }

        /* =====================================================================
           11. RESPONSIVE MEDIA QUERIES & PRINT RULES
           ===================================================================== */
        @media (max-width: 991.98px) {
            .sidebar-toggle-btn {
                display: inline-flex;
            }

            .desktop-collapse-btn {
                display: none;
            }

            .app-sidebar {
                position: fixed;
                top: 0;
                left: 0;
                bottom: 0;
                transform: translateX(-100%);
                box-shadow: var(--shadow-lg);
            }

            .app-sidebar.open {
                transform: translateX(0);
            }

            .app-topbar {
                padding: 0 16px;
            }

            .app-content {
                padding: 18px 16px;
            }
        }

        @media (max-width: 767.98px) {
            .topbar-clock {
                display: none;
            }

            .table-search-box {
                max-width: 100%;
            }
        }

        @media (max-width: 575.98px) {
            .topbar-title {
                font-size: 13.5px;
            }

            .stat-value {
                font-size: 24px;
            }

            .page-header-title {
                font-size: 19px;
            }
        }

        @media print {
            .app-sidebar,
            .app-topbar,
            .app-footer,
            .sidebar-toggle-btn,
            .desktop-collapse-btn,
            .no-print {
                display: none !important;
            }

            .app-main {
                background: #ffffff !important;
            }

            .app-content {
                padding: 0 !important;
                max-width: 100% !important;
            }

            .dashboard-card {
                box-shadow: none !important;
                border: 1px solid #d1d5db !important;
            }
        }
    

    /* ================================================================
       CAMPUSDESK — DASHBOARD VISUAL REFRESH
       UI-only overrides. Existing Blade logic and routes are preserved.
       ================================================================ */
    :root {
        --bg-body: #f5f7fc;
        --bg-surface: #ffffff;
        --bg-subtle: #f8faff;
        --bg-muted: #eef2f8;
        --bg-active: #edf2ff;
        --border-color: #e7ebf3;
        --border-light: #edf0f6;
        --border-strong: #d8dfeb;
        --text-main: #172033;
        --text-secondary: #34415b;
        --text-nav: #526079;
        --text-muted: #8490a5;
        --text-section: #9aa5b7;
        --accent-primary: #4f65e8;
        --accent-primary-hover: #3d51d1;
        --accent-primary-soft: rgba(79, 101, 232, .12);
        --accent-success: #159b72;
        --accent-success-soft: rgba(21, 155, 114, .12);
        --accent-warning: #d58b32;
        --accent-warning-soft: rgba(213, 139, 50, .13);
        --accent-info: #2997c8;
        --accent-info-soft: rgba(41, 151, 200, .12);
        --sidebar-width: 258px;
        --topbar-height: 72px;
        --radius-md: 11px;
        --radius-lg: 17px;
        --radius-xl: 21px;
        --shadow-xs: 0 2px 8px rgba(26, 39, 71, .035);
        --shadow-sm: 0 5px 18px rgba(26, 39, 71, .055);
        --shadow-md: 0 12px 28px rgba(26, 39, 71, .09);
    }

    body {
        background: #f5f7fc;
        color: #172033;
        font-family: Inter, "Segoe UI", system-ui, sans-serif;
        font-size: 13.5px;
    }

    .app-shell { min-height: 100vh; }

    .app-sidebar {
        background: #111b34;
        color: #d8e0f2;
        border-right: 0;
        padding: 25px 16px 20px;
        box-shadow: 8px 0 30px rgba(18, 29, 56, .07);
    }

    .app-sidebar .brand {
        border-bottom: 1px solid rgba(255,255,255,.10);
        padding: 5px 10px 23px;
        margin-bottom: 22px;
        color: #fff;
    }

    .brand-logo-dot {
        width: 13px;
        height: 13px;
        background: linear-gradient(135deg, #8ca0ff, #5268f0);
        box-shadow: 0 0 0 5px rgba(112,133,255,.15), 0 0 18px rgba(112,133,255,.4);
    }

    .app-sidebar .brand-text {
        font-size: 19px;
        font-weight: 750;
        letter-spacing: -.6px;
        color: #fff;
    }

    .app-sidebar .brand-badge {
        color: #c5d0ff;
        background: rgba(115,137,255,.17);
        border: 1px solid rgba(154,170,255,.17);
        padding: 4px 9px;
        letter-spacing: .8px;
    }

    .app-sidebar .section-title {
        color: #74819e;
        font-size: 10px;
        letter-spacing: 1.35px;
        font-weight: 750;
        margin: 19px 12px 9px;
    }

    .app-sidebar .nav-link {
        color: #aeb9d0;
        border-radius: 10px;
        padding: 11px 12px;
        margin-bottom: 5px;
        font-size: 13px;
        font-weight: 550;
        transition: all .2s ease;
    }

    .app-sidebar .nav-link i {
        color: #8290ad;
        font-size: 16px;
    }

    .app-sidebar .nav-link:hover {
        color: #fff;
        background: rgba(255,255,255,.075);
        transform: translateX(2px);
    }

    .app-sidebar .nav-link:hover i { color: #b7c4ff; }

    .app-sidebar .nav-link.active {
        color: #fff;
        background: linear-gradient(105deg, rgba(91,113,246,.30), rgba(91,113,246,.12));
        box-shadow: inset 3px 0 #8293ff, 0 5px 14px rgba(0,0,0,.08);
        font-weight: 650;
    }

    .app-sidebar .nav-link.active i { color: #aebaff; }

    .nav-count-pill {
        color: #dce3ff;
        background: rgba(255,255,255,.13);
    }

    .app-sidebar .nav-link.active .nav-count-pill {
        color: #fff;
        background: rgba(255,255,255,.17);
    }

    .app-sidebar-footer {
        border-top-color: rgba(255,255,255,.10);
        padding-top: 18px;
    }

    .app-sidebar-meta {
        color: #aeb9d0;
        background: rgba(255,255,255,.055);
        border-color: rgba(255,255,255,.10);
        border-radius: 12px;
        padding: 13px;
    }

    .app-sidebar-meta .text-dark { color: #f2f5ff !important; }
    .sidebar-status-dot { background: #37d6a0; box-shadow: 0 0 0 4px rgba(55,214,160,.12); }

    .app-main { background: #f5f7fc; }

    .app-topbar {
        min-height: var(--topbar-height);
        padding: 0 32px;
        background: rgba(255,255,255,.94);
        border-bottom: 1px solid #e9edf5;
        box-shadow: 0 3px 15px rgba(28,42,75,.025);
        backdrop-filter: blur(12px);
    }

    .sidebar-toggle-btn, .desktop-collapse-btn {
        width: 39px;
        height: 39px;
        border-radius: 11px;
        border-color: #e6eaf2;
        color: #52617d;
        background: #fff;
    }

    .sidebar-toggle-btn:hover, .desktop-collapse-btn:hover {
        color: var(--accent-primary);
        background: #f2f4ff;
        border-color: #dce2ff;
    }

    .topbar-title { font-size: 14px; font-weight: 700; color: #26334d; }
    .topbar-clock { background: #f8f9fd; border-color: #edf0f6; padding: 7px 12px; }
    .user-pill { background: #f8f9fd; border-color: #edf0f6; padding: 6px 11px; }
    .role-tag { padding: 3px 8px; }

    .app-content {
        max-width: 1720px;
        padding: 31px 34px 38px;
    }

    .page-header-bar {
        margin-bottom: 25px;
        align-items: flex-end;
    }

    .page-header-title {
        font-size: 27px;
        letter-spacing: -.8px;
        font-weight: 760;
        color: #17233d;
        margin-bottom: 5px;
    }

    .page-header-subtitle { font-size: 13px; color: #8490a5; }

    .page-header-bar > div:first-child { position: relative; }
    .page-header-bar > div:first-child:before {
        content: "STUDENT MANAGEMENT / OVERVIEW";
        display: block;
        color: #8a97ad;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: 1.5px;
        margin-bottom: 8px;
    }

    .btn {
        border-radius: 9px;
        font-weight: 600;
        padding: 8px 13px;
        transition: all .2s ease;
    }

    .btn-sm { padding: 7px 11px; border-radius: 8px; font-size: 12px; }
    .btn-primary {
        background: #5268e8;
        border-color: #5268e8;
        box-shadow: 0 4px 10px rgba(82,104,232,.17);
    }
    .btn-primary:hover {
        background: #4055d2;
        border-color: #4055d2;
        transform: translateY(-1px);
        box-shadow: 0 7px 15px rgba(82,104,232,.23);
    }
    .btn-success { background: #159b72; border-color: #159b72; }
    .btn-success:hover { background: #10815f; border-color: #10815f; }
    .btn-light { background: #fff; }

    .dashboard-card {
        border: 1px solid #e9edf5 !important;
        border-radius: 17px;
        box-shadow: 0 5px 18px rgba(26,39,71,.045);
        overflow: hidden;
        transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease;
    }

    .dashboard-card:hover {
        transform: translateY(-3px);
        border-color: #dce3f2 !important;
        box-shadow: 0 13px 28px rgba(26,39,71,.085);
    }

    .dashboard-card.p-3 { padding: 22px !important; }

    .stat-label {
        color: #8490a5;
        font-size: 12px;
        font-weight: 650;
        letter-spacing: .15px;
    }

    .stat-value {
        font-size: 35px;
        line-height: 1.15;
        font-weight: 780;
        letter-spacing: -1.3px;
        color: #1b2944;
        margin-top: 8px !important;
        margin-bottom: 7px !important;
    }

    .stat-subtext { color: #929db0; font-size: 11.5px; }

    .stat-icon-box {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        font-size: 19px;
    }
    .stat-icon-primary { background: #edf0ff; color: #5369e9; }
    .stat-icon-success { background: #e8f8f1; color: #159b72; }
    .stat-icon-warning { background: #fff4e5; color: #d58b32; }
    .stat-icon-info { background: #e8f5fb; color: #2997c8; }

    .quick-info-list li {
        padding: 11px 0;
        border-bottom: 1px solid #edf0f6;
        font-size: 12.5px;
    }
    .quick-info-list li:last-child { padding-bottom: 2px; }
    .quick-info-list .fw-semibold { color: #34415b; }

    .distribution-item { margin-bottom: 18px; }
    .distribution-header { font-size: 12px; margin-bottom: 8px; }
    .distribution-bar-track { height: 9px; background: #edf0f7; }
    .distribution-bar-fill {
        background: linear-gradient(90deg, #5268e8, #8b9aff);
        box-shadow: 0 2px 7px rgba(82,104,232,.22);
    }

    .shortcut-tile {
        background: #fbfcff;
        border: 1px solid #edf0f6;
        border-radius: 12px;
        padding: 13px;
    }
    .shortcut-tile:hover {
        background: #f4f6ff;
        border-color: #dce2ff;
        transform: translateY(-2px);
    }
    .shortcut-tile-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        color: #5268e8;
        background: #fff;
        border-color: #e9edfa;
        font-size: 17px;
    }

    .card-header {
        background: #fff !important;
        border-bottom: 1px solid #edf0f6 !important;
    }

    .table-toolbar h6 { color: #26334d; font-size: 14px; font-weight: 750 !important; }
    .table-toolbar small { color: #929db0 !important; font-size: 11.5px; }
    .table-search-box input {
        min-height: 38px;
        border-radius: 9px;
        background: #f8f9fc;
        border-color: #e8ecf3;
        padding-left: 35px;
    }
    .table-search-box input:focus { background: #fff; }

    .table { color: #47546d; font-size: 12.5px; }
    .table thead th {
        background: #f8f9fc !important;
        color: #718099;
        font-size: 10.5px;
        font-weight: 750;
        text-transform: uppercase;
        letter-spacing: .65px;
        border-bottom: 1px solid #e8ecf3 !important;
        padding-top: 14px !important;
        padding-bottom: 14px !important;
        white-space: nowrap;
    }
    .table > :not(caption) > * > * {
        padding-top: 13px;
        padding-bottom: 13px;
        border-bottom-color: #eff2f7;
    }
    .table tbody tr { transition: background .16s ease; }
    .table-hover tbody tr:hover { background: #f8faff; }
    .table tbody td { vertical-align: middle; }
    .table .fw-medium { color: #26334d; font-weight: 650 !important; }
    .table .text-muted { color: #929db0 !important; }
    .avatar-thumb, .avatar-initials {
        width: 38px;
        height: 38px;
        border-radius: 12px;
    }
    .avatar-initials { background: #edf0ff; color: #5268e8; }

    .table .badge {
        border-radius: 7px;
        padding: 6px 9px !important;
        color: #586783 !important;
        background: #f2f5fa !important;
        border-color: #e7ebf3 !important;
        font-size: 10.5px;
    }

    .table .btn {
        min-width: 54px;
        padding: 6px 9px;
        font-size: 11px;
    }
    .table .btn-outline-secondary {
        color: #63718a;
        border-color: #dce2eb;
    }
    .table .btn-outline-warning {
        color: #b77a22;
        border-color: #f0d49d;
    }

    .app-footer {
        background: #fff;
        border-top: 1px solid #e9edf5;
        padding: 17px 34px;
        color: #929db0;
        font-size: 11.5px;
    }
    .app-footer strong { color: #52617b; }

    .alert {
        border-radius: 12px;
        padding: 14px 17px;
    }

    body.sidebar-collapsed .app-sidebar .brand { border-bottom-color: rgba(255,255,255,.10); }

    @media (min-width: 1200px) {
        .app-content { padding-left: 40px; padding-right: 40px; }
    }

    @media (max-width: 991.98px) {
        .app-sidebar {
            background: #111b34;
            width: 270px;
            padding-top: 25px;
        }
        .app-content { padding: 25px 20px 30px; }
        .app-topbar { padding: 0 20px; }
    }

    @media (max-width: 767.98px) {
        .app-content { padding: 22px 15px 28px; }
        .page-header-title { font-size: 23px; }
        .page-header-bar { align-items: flex-start; }
        .page-header-bar > div:last-child { width: 100%; }
        .page-header-bar .btn { flex: 1 1 auto; }
        .dashboard-card.p-3 { padding: 18px !important; }
        .app-footer { padding: 15px 18px; }
    }

    @media (max-width: 575.98px) {
        .app-topbar { padding: 0 13px; min-height: 64px; }
        .topbar-title { max-width: 155px; }
        .user-pill { padding: 5px 8px; gap: 5px; font-size: 11px; }
        .user-pill .role-tag { display: none; }
        .app-content { padding: 19px 12px 24px; }
        .page-header-title { font-size: 22px; }
        .stat-value { font-size: 31px; }
        .table-toolbar { align-items: stretch; }
        .table-toolbar > div { width: 100%; }
        .table-search-box { max-width: none; }
        .app-footer { align-items: flex-start; flex-direction: column; gap: 5px; }
    }

    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after {
            scroll-behavior: auto !important;
            transition-duration: .01ms !important;
            animation-duration: .01ms !important;
        }
    }

    @media print {
        .app-sidebar { background: #fff !important; color: #111 !important; }
        .dashboard-card { transform: none !important; }
    }

</style>

 @stack('styles')
</head>
<body>
@php
    $currentUser = auth()->user();
    $isAdmin = $currentUser && $currentUser->role === 'admin';
    $studentCount = $totalStudents ?? \App\Models\Student::count();
    $userCount = \App\Models\User::count();
    $withPhotoCount = \App\Models\Student::whereNotNull('profile_image')->where('profile_image', '!=', '')->count();
    $courseGroups = \App\Models\Student::selectRaw("COALESCE(NULLIF(student_class, ''), 'Unassigned') as course_name, COUNT(*) as total")
        ->groupBy('course_name')
        ->orderByDesc('total')
        ->get();
    $semesterGroups = \App\Models\Student::selectRaw("COALESCE(NULLIF(student_class, ''), 'N/A') as sem_name, COUNT(*) as total")
        ->groupBy('sem_name')
        ->orderBy('sem_name', 'asc')
        ->get();
@endphp

<div class="sidebar-backdrop" id="sidebarBackdrop" onclick="toggleSidebar(false)"></div>

<div class="app-shell">
    <!-- =====================================================================
         LEFT NAVIGATION SIDEBAR
         ===================================================================== -->
    <aside class="app-sidebar" id="appSidebar" aria-label="Primary Sidebar Navigation">
        <div class="brand">
            <div class="brand-left">
                <span class="brand-logo-dot"></span>
                <span class="brand-text">Logo</span>
            </div>
            @php
                $roleLabel = 'Guest';
                if ($isAdmin) {
                    $roleLabel = 'Admin';
                } elseif ($currentUser) {
                    $uRole = strtolower((string) ($currentUser->role ?? ''));
                    if (in_array($uRole, ['teacher', 'school_teacher', 'faculty', 'staff'], true) || method_exists($currentUser, 'isTeacher') && $currentUser->isTeacher()) {
                        $roleLabel = 'Teacher';
                    } elseif (in_array($uRole, ['student', 'pupil'], true)) {
                        $roleLabel = 'Student';
                    } else {
                        $roleLabel = ucfirst($uRole ?: 'User');
                    }
                }
            @endphp
            <span class="brand-badge">{{ $roleLabel }}</span>
        </div>

        <div class="section-title">Menu</div>
        <nav class="nav flex-column nav-section">
            @if($isAdmin)
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                   href="{{ route('dashboard') }}"
                   title="Dashboard">
                    <span class="nav-link-inner">
                        <i class="bi bi-speedometer2"></i>
                        <span>Dashboard</span>
                    </span>
                </a>

                <a class="nav-link {{ request()->routeIs('school.students.create') ? 'active' : '' }}"
                   href="{{ route('school.students.create') }}"
                   title="Add Student">
                    <span class="nav-link-inner">
                        <i class="bi bi-person-plus"></i>
                        <span>Add Student</span>
                    </span>
                </a>

                <a class="nav-link {{ request()->routeIs('school.students.index') || request()->routeIs('students.show') || request()->routeIs('students.edit') ? 'active' : '' }}"
                   href="{{ route('school.students.index') }}"
                   title="Students Record">
                    <span class="nav-link-inner">
                        <i class="bi bi-people"></i>
                        <span>Students Record</span>
                    </span>
                    <span class="nav-count-pill">{{ $studentCount }}</span>
                </a>
            @elseif($currentUser)
                @if(($roleLabel ?? '') === 'Teacher')
                    <a class="nav-link {{ request()->routeIs('teacher.classes.*') ? 'active' : '' }}"
                       href="{{ route('teacher.classes.index') }}"
                       title="My Classes">
                        <span class="nav-link-inner">
                            <i class="bi bi-journal-bookmark"></i>
                            <span>My Classes</span>
                        </span>
                    </a>
                    <a class="nav-link {{ request()->routeIs('attendance.mark') || request()->routeIs('attendance.save') ? 'active' : '' }}"
                       href="{{ route('attendance.mark') }}"
                       title="Mark Attendance">
                        <span class="nav-link-inner">
                            <i class="bi bi-calendar-check"></i>
                            <span>Attendance</span>
                        </span>
                    </a>
                    <a class="nav-link {{ request()->routeIs('teacher.profile') ? 'active' : '' }}"
                       href="{{ route('teacher.profile') }}"
                       title="My Profile">
                        <span class="nav-link-inner">
                            <i class="bi bi-person-badge"></i>
                            <span>My Profile</span>
                        </span>
                    </a>
                @else
                    <a class="nav-link {{ request()->routeIs('student.profile') || request()->routeIs('student.profile.edit') || request()->routeIs('students.show') ? 'active' : '' }}"
                       href="{{ route('student.profile') }}"
                       title="My Profile">
                        <span class="nav-link-inner">
                            <i class="bi bi-person-badge"></i>
                            <span>My Profile</span>
                        </span>
                    </a>
                @endif
            @else
                @if(Route::has('login'))
                    <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}"
                       href="{{ route('login') }}">
                        <span class="nav-link-inner">
                            <i class="bi bi-box-arrow-in-right"></i>
                            <span>Login</span>
                        </span>
                    </a>
                @endif
                <a class="nav-link {{ request()->is('signup') || request()->routeIs('signup') ? 'active' : '' }}"
                   href="{{ url('/signup') }}">
                    <span class="nav-link-inner">
                        <i class="bi bi-person-check"></i>
                        <span>Sign Up</span>
                    </span>
                </a>
            @endif
        </nav>

       @if($isAdmin)
           
         <div class="section-title">School Portal (1st–12th)</div>
            <nav class="nav flex-column nav-section">
                <a class="nav-link {{ request()->routeIs('school.students.create') ? 'active' : '' }}"
                   href="{{ route('school.students.create') }}"
                   title="Add Student Student">
                    <span class="nav-link-inner">
                        <i class="bi bi-person-plus-fill"></i>
                        <span>+ Add Students</span>
                    </span>
                </a>
                <a class="nav-link {{ request()->routeIs('school.students.index') || request()->routeIs('school.students.edit') ? 'active' : '' }}"
                   href="{{ route('school.students.index') }}"
                   title="School Students List">
                    <span class="nav-link-inner">
                        <i class="bi bi-building"></i>
                        <span>School List</span>
                    </span>
                </a>
                <a class="nav-link {{ request()->routeIs('admin.school.teacher.assignments.*') ? 'active' : '' }}"
               href="{{ route('admin.school.teacher.assignments.index') }}"
               title="Assign Teacher (School)">
                <span class="nav-link-inner">
                    <i class="bi bi-person-workspace"></i>
                    <span>Assign Teacher (School)</span>
                </span>
            </a>
            <a class="nav-link {{ request()->routeIs('admin.school.teachers.*') ? 'active' : '' }}"
               href="{{ route('admin.school.teachers.index') }}"
               title="School Teachers">
                <span class="nav-link-inner">
                    <i class="bi bi-people"></i>
                    <span>School Teachers</span>
                </span>
            </a>
            </nav>

            <div class="section-title">UI Elements</div>
            <nav class="nav flex-column nav-section">
                <a class="nav-link" href="{{ route('dashboard') }}" title="Components">
                    <span class="nav-link-inner">
                        <i class="bi bi-grid"></i>
                        <span>Components</span>
                    </span>
                </a>
                <a class="nav-link" href="{{ route('school.students.index') }}" title="Tables">
                    <span class="nav-link-inner">
                        <i class="bi bi-table"></i>
                        <span>Tables</span>
                    </span>
                </a>
                <a class="nav-link" href="{{ route('school.students.create') }}" title="Forms">
                    <span class="nav-link-inner">
                        <i class="bi bi-ui-checks"></i>
                        <span>Forms</span>
                    </span>
                </a>
            </nav>

            @endif 

        <div class="app-sidebar-footer">
            <div class="app-sidebar-meta">
                @if($currentUser)
                    <div class="fw-semibold text-white text-truncate">
                        <span class="sidebar-status-dot"></span>{{ $currentUser->name }}
                    </div>
                    <div class="text-truncate mt-1">{{ $currentUser->email }}</div>
                    <div class="mt-1">Access: <strong>{{ ucfirst($currentUser->role ?? 'user') }}</strong></div>
                @else
                    <div class="fw-semibold text-white">Guest Session</div>
                    <div class="mt-1">Sign in to access portal features.</div>
                @endif
            </div>
        </div>
    </aside>

    <!-- =====================================================================
         RIGHT MAIN COLUMN (TOPBAR + CONTENT + FOOTER)
         ===================================================================== -->
    <div class="app-main">
        <header class="app-topbar">
            <div class="topbar-left">
                <button type="button"
                        class="sidebar-toggle-btn"
                        id="sidebarToggleBtn"
                        aria-label="Open Navigation Menu"
                        onclick="toggleSidebar()">
                    <i class="bi bi-list fs-5"></i>
                </button>

                <button type="button"
                        class="desktop-collapse-btn"
                        id="desktopCollapseBtn"
                        aria-label="Collapse Sidebar"
                        title="Toggle Compact Sidebar"
                        onclick="toggleDesktopSidebar()">
                    <i class="bi bi-layout-sidebar-inset"></i>
                </button>

                <div class="topbar-title-group">
                    <span class="topbar-title">@yield('page_heading', 'Dashboard — Students Management')</span>
                </div>
            </div>

            <div class="topbar-right">
                <span class="topbar-clock" id="topbarClock">
                    <i class="bi bi-calendar3"></i>
                    <span id="topbarDateText">{{ now()->format('d M Y') }}</span>
                </span>

                @if($currentUser)
                    <span class="user-pill">
                        <i class="bi bi-person-circle"></i>
                        <span>{{ $currentUser->name }}</span>
                        <span class="role-tag {{ $isAdmin ? 'role-tag-admin' : 'role-tag-student' }}">
                            {{ $currentUser->role }}
                        </span>
                    </span>

                    @if(Route::has('logout'))
                        <form action="{{ route('logout') }}" method="POST" class="d-inline m-0">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </button>
                        </form>
                    @endif
                @else
                    <div class="d-flex gap-3 small align-items-center">
                        @if(Route::has('login'))
                            <a href="{{ route('login') }}" class="text-decoration-none fw-medium">Login</a>
                        @endif
                        <a href="{{ url('/signup') }}" class="text-decoration-none fw-medium">Sign Up</a>
                    </div>
                @endif
            </div>
        </header>

        <main class="app-content">
            <!-- Session & Validation Alerts -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('warning'))
                <div class="alert alert-warning alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
                    <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('warning') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
                    <div class="fw-semibold mb-1">
                        <i class="bi bi-exclamation-circle-fill me-2"></i>Please fix the following errors:
                    </div>
                    <ul class="mb-0 small">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(View::hasSection('content'))
                @yield('content')
            @else
               
                     <!-- =============================================================
                  DEFAULT DASHBOARD OVERVIEW CONTENT
                     ============================================================= -->
                <div class="page-header-bar">
                    <div>
                        <h4 class="page-header-title">Overview</h4>
                        <p class="page-header-subtitle">Quick summary and shortcuts (School 1st–12th)</p>
                    </div>
                    @if($isAdmin)
                        <div class="d-flex flex-wrap gap-2 no-print">
                            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="window.print()">
                                <i class="bi bi-printer me-1"></i>Print Summary
                            </button>
                            <a href="{{ route('school.students.index') }}" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-list-ul me-1"></i>View All Students
                            </a>
                            <a href="{{ route('school.students.create') }}" class="btn btn-primary btn-sm">
                                <i class="bi bi-plus-lg me-1"></i>New Student
                            </a>
                        </div>
                    @elseif($currentUser)
                        <div>
                            <a href="{{ route('student.profile') }}" class="btn btn-primary btn-sm">
                                <i class="bi bi-person-badge me-1"></i>Go to My Profile
                            </a>
                        </div>
                    @endif
                </div>

                <!-- Primary KPI Cards Row (Single Aligned 3-Column Row) -->
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body d-flex flex-column justify-content-between">
                                <div>
                                    <div class="text-muted small fw-semibold">School Students (1st–12th)</div>
                                    <div class="fs-3 fw-bold text-success mt-1">{{ $schoolCount ?? ($studentCount ?? 0) }}</div>
                                </div>
                                <div class="mt-3 d-flex flex-wrap gap-2">
                                    <a href="{{ route('school.students.create') }}" class="btn btn-sm btn-success">+ Add Student</a>
                                    <a href="{{ route('school.students.index') }}" class="btn btn-sm btn-light border">All Students</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body d-flex flex-column justify-content-between">
                                <div>
                                    <div class="text-muted small fw-semibold">School Teachers</div>
                                    <div class="fs-3 fw-bold text-primary mt-1">{{ $schoolTeachersCount ?? 0 }}</div>
                                </div>
                                <div class="mt-3 d-flex flex-wrap gap-2">
                                    <a href="{{ route('admin.school.teachers.index') }}" class="btn btn-sm btn-outline-primary">Teachers</a>
                                    <a href="{{ route('admin.school.teacher.assignments.index') }}" class="btn btn-sm btn-light border">Teacher Classes</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body d-flex flex-column justify-content-between">
                                <div>
                                    <div class="text-muted small fw-semibold">Today's Classes</div>
                                    <div class="fs-3 fw-bold text-dark mt-1">{{ $todayClassesCount ?? 0 }}</div>
                                    <div class="small text-muted mt-2">Active students: {{ $activeStudentsCount ?? 0 }}</div>
                                </div>
                                <div class="mt-3">
                                    <a href="{{ route('admin.school.teacher.assignments.index') }}" class="btn btn-sm btn-outline-secondary">View Schedule</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Secondary School Overview & Quick Shortcuts Row -->
                @if($isAdmin)
                    @php
                        $totalStudentsSafe = $studentCount ?? ($schoolCount ?? 0);
                        $withPhotoSafe = $withPhotoCount ?? 0;
                        $usersSafe = $userCount ?? 0;
                        $recentStudents = \App\Models\Student::latest()->take(8)->get();
                    @endphp

                    <div class="row g-3 mb-4">
                        <!-- School Portal Coverage -->
                        <div class="col-lg-4">
                            <div class="card dashboard-card border-0 p-3 h-100">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div>
                                        <h6 class="mb-0 fw-semibold">School Portal Scope</h6>
                                        <small class="text-muted">Grades 1st to 12th operations</small>
                                    </div>
                                    <span class="stat-icon-box stat-icon-info" style="width: 34px; height: 34px;">
                                        <i class="bi bi-building-fill"></i>
                                    </span>
                                </div>

                                <div class="d-flex flex-column gap-1">
    <a href="{{ route('school.students.index') }}" class="d-flex justify-content-between align-items-center py-2 px-2 rounded text-decoration-none text-dark border-bottom">
        <span class="text-muted small">Academic Grade Band</span>
        <span class="fw-semibold small text-primary">1st – 12th <i class="bi bi-arrow-right-short"></i></span>
    </a>
    <a href="{{ route('admin.school.teachers.index') }}" class="d-flex justify-content-between align-items-center py-2 px-2 rounded text-decoration-none text-dark border-bottom">
        <span class="text-muted small">School Teachers</span>
        <span class="fw-semibold small text-primary">{{ $schoolTeachersCount ?? 0 }} <i class="bi bi-arrow-right-short"></i></span>
    </a>
    <a href="{{ route('admin.school.teacher.assignments.index') }}" class="d-flex justify-content-between align-items-center py-2 px-2 rounded text-decoration-none text-dark">
        <span class="text-muted small">Scheduled Today</span>
        <span class="fw-semibold small text-primary">{{ $todayClassesCount ?? 0 }} <i class="bi bi-arrow-right-short"></i></span>
    </a>
</div>
                            </div>
                        </div>
        @php
            $todayStr = now()->toDateString();
            $activeStudentsAtt = \App\Models\Student::query()
                ->where(function ($q) {
                    $q->whereNull('academic_status')
                        ->orWhereNotIn(\Illuminate\Support\Facades\DB::raw('LOWER(academic_status)'), ['inactive', 'left', 'passed_out', 'suspended']);
                })
                ->get(['id', 'student_class', 'section']);

            $todayRows = \App\Models\Attendance::query()
                ->whereDate('attendance_date', $todayStr)
                ->whereIn('student_id', $activeStudentsAtt->pluck('id'))
                ->get()
                ->keyBy('student_id');

            $attPresentToday = 0;
            $attAbsentToday = 0;

            $groupedClasses = $activeStudentsAtt->groupBy(function ($s) {
                $cls = trim((string) ($s->student_class ?? 'Class'));
                $sec = trim((string) ($s->section ?? ''));
                return $sec !== '' ? "{$cls}-{$sec}" : $cls;
            });

            $pendingClassCount = 0;
            foreach ($groupedClasses as $grp) {
                $u = 0;
                foreach ($grp as $st) {
                    $rec = $todayRows->get($st->id);
                    if (!$rec) {
                        $u++;
                        continue;
                    }
                    if ($rec->status === 'present') $attPresentToday++;
                    elseif ($rec->status === 'absent') $attAbsentToday++;
                    else $u++;
                }
                if ($u > 0) {
                    $pendingClassCount++;
                }
            }

            $markedSum = $attPresentToday + $attAbsentToday;
            $attRateText = $markedSum > 0 ? round(($attPresentToday / $markedSum) * 100, 1) . '%' : 'N/A';
        @endphp

                        <div class="col-lg-8">
                            <div class="card dashboard-card border-0 p-3 h-100">
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                                    <div>
                                        <h6 class="mb-0 fw-semibold">Attendance Overview</h6>
                                        <small class="text-muted">Today's attendance status & quick actions</small>
                                    </div>
                                    <div class="d-flex flex-wrap gap-2">
                                        <a href="{{ route('attendance.mark', ['date' => $todayStr]) }}" class="btn btn-sm btn-primary">Mark / Edit</a>
                                        <a href="{{ route('attendance.index', ['date' => $todayStr]) }}" class="btn btn-sm btn-outline-secondary">Summary</a>
                                        <a href="{{ route('attendance.student') }}" class="btn btn-sm btn-outline-secondary">Student View</a>
                                    </div>
                                </div>

                                <a href="{{ route('attendance.index', ['date' => $todayStr]) }}" class="d-flex justify-content-between align-items-center py-2 px-2 rounded text-decoration-none text-dark border-bottom">
                                    <span class="text-muted small">Today's Attendance Rate</span>
                                    <span class="fw-semibold small text-primary">{{ $attRateText }} →</span>
                                </a>
                                <a href="{{ route('attendance.mark', ['date' => $todayStr]) }}" class="d-flex justify-content-between align-items-center py-2 px-2 rounded text-decoration-none text-dark border-bottom">
                                    <span class="text-muted small">Pending Attendance Classes</span>
                                    <span class="fw-semibold small {{ $pendingClassCount > 0 ? 'text-warning' : 'text-success' }}">{{ $pendingClassCount }} →</span>
                                </a>
                                <a href="{{ route('attendance.index', ['date' => $todayStr]) }}" class="d-flex justify-content-between align-items-center py-2 px-2 rounded text-decoration-none text-dark">
                                    <span class="text-muted small">Absent Today</span>
                                    <span class="fw-semibold small {{ $attAbsentToday > 0 ? 'text-danger' : 'text-muted' }}">{{ $attAbsentToday }} →</span>
                                </a>
                            </div>
                        </div>
                    </div>
        @endif
    </div>
    </div>
</div>


                        <!-- Quick Admin Shortcuts -->
                    </div>

                @endif
        </main>

        
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function toggleSidebar(forceState = null) {
        const sidebar = document.getElementById('appSidebar');
        const backdrop = document.getElementById('sidebarBackdrop');
        if (!sidebar || !backdrop) return;

        const shouldOpen = forceState !== null
            ? Boolean(forceState)
            : !sidebar.classList.contains('open');

        sidebar.classList.toggle('open', shouldOpen);
        backdrop.classList.toggle('show', shouldOpen);
    }

    function toggleDesktopSidebar(forceCollapsed = null) {
        const isCurrentlyCollapsed = document.body.classList.contains('sidebar-collapsed');
        const nextCollapsed = forceCollapsed !== null ? Boolean(forceCollapsed) : !isCurrentlyCollapsed;

        document.body.classList.toggle('sidebar-collapsed', nextCollapsed);
        try {
            localStorage.setItem('sms_sidebar_collapsed', nextCollapsed ? '1' : '0');
        } catch (e) {
            // Ignore storage restrictions
        }
    }

    function filterRecentStudents() {
        const input = document.getElementById('recentStudentSearch');
        const rows = document.querySelectorAll('#recentStudentsTable .recent-student-row');
        const noMatchRow = document.getElementById('recentNoMatchRow');

        if (!input || !rows.length) return;

        const query = input.value.trim().toLowerCase();
        let visibleCount = 0;

        rows.forEach(function (row) {
            const rowText = (row.textContent || '').toLowerCase();
            const matches = rowText.includes(query);
            row.style.display = matches ? '' : 'none';
            if (matches) visibleCount++;
        });

        if (noMatchRow) {
            noMatchRow.style.display = visibleCount === 0 ? '' : 'none';
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        try {
            const savedState = localStorage.getItem('sms_sidebar_collapsed');
            if (savedState === '1' && window.innerWidth > 991) {
                document.body.classList.add('sidebar-collapsed');
            }
        } catch (e) {
            // Ignore storage restrictions
        }
    });
</script>