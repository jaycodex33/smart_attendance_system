<?php
/**
 * Admin Login Page - Premium Advanced Redesign
 * Standalone view (not wrapped in dashboard layouts)
 */
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Smart Attendance System</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@300;500;700;900&display=swap" rel="stylesheet">
    <!-- Custom Style Sheet -->
    <link rel="stylesheet" href="public/css/style.css">

    <style>
        /* ==========================================================================
           Premium Login Page - Advanced Glassmorphism + 3D Effects
           ========================================================================== */
        :root {
            --login-bg: #0f172a;
            --login-card: rgba(15, 23, 42, 0.55);
            --login-card-border: rgba(255, 255, 255, 0.12);
            --login-card-border-hover: rgba(255, 255, 255, 0.25);
            --login-text: #f8fafc;
            --login-text-muted: #94a3b8;
            --login-input-bg: rgba(0, 0, 0, 0.35);
            --login-input-border: rgba(255, 255, 255, 0.15);
            --login-input-focus: rgba(99, 102, 241, 0.5);
            --login-shadow: 0 30px 60px -15px rgba(0, 0, 0, 0.6);
            --login-accent: #6366f1;
            --login-accent-glow: rgba(99, 102, 241, 0.35);
        }

        [data-theme="light"] {
            --login-bg: #f8fafc;
            --login-card: rgba(255, 255, 255, 0.75);
            --login-card-border: rgba(0, 0, 0, 0.08);
            --login-card-border-hover: rgba(0, 0, 0, 0.15);
            --login-text: #0f172a;
            --login-text-muted: #64748b;
            --login-input-bg: rgba(0, 0, 0, 0.04);
            --login-input-border: rgba(0, 0, 0, 0.1);
            --login-input-focus: rgba(79, 70, 229, 0.4);
            --login-shadow: 0 30px 60px -15px rgba(0, 0, 0, 0.08);
            --login-accent: #4f46e5;
            --login-accent-glow: rgba(79, 70, 229, 0.2);
        }

        body.login-page {
            width: 100%;
            min-height: 100vh;
            min-height: 100dvh;
            overflow-x: hidden;
            overflow-y: auto;
            position: relative;
            background: var(--login-bg);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 84px 0 24px;
            font-family: 'Inter', sans-serif;
            margin: 0;
        }

        /* ===== Canvas Particle Network Background ===== */
        #particleCanvas {
            position: fixed;
            inset: 0;
            z-index: 0;
            pointer-events: none;
        }

        /* ===== Glass Nav Bar ===== */
        .login-nav {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 72px;
            background: rgba(15, 23, 42, 0.3);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--login-card-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 40px;
            z-index: 100;
        }

        [data-theme="light"] .login-nav {
            background: rgba(248, 250, 252, 0.6);
            border-bottom-color: rgba(0, 0, 0, 0.06);
        }

        .nav-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-family: 'Outfit', sans-serif;
            font-size: 20px;
            font-weight: 700;
            color: var(--login-text);
            text-decoration: none;
        }

        .nav-brand i {
            color: var(--login-accent);
            font-size: 24px;
            filter: drop-shadow(0 0 8px var(--login-accent-glow));
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .nav-btn {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            border: 1px solid var(--login-card-border);
            background: var(--login-card);
            color: var(--login-text);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.25s ease;
            font-size: 16px;
        }

        .nav-btn:hover {
            border-color: var(--login-accent);
            color: var(--login-accent);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px var(--login-accent-glow);
        }

        /* ===== Login Card - 3D Tilt Glassmorphism ===== */
        .login-card-wrap {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 520px;
            padding: 0 20px;
            perspective: 1000px;
        }

        .login-card {
            width: 100%;
            max-width: 480px;
            margin: 0 auto;
            padding: 64px 44px;
            background: var(--login-card);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid var(--login-card-border);
            border-radius: 32px;
            box-shadow: var(--login-shadow);
            position: relative;
            z-index: 10;
            animation: cardEnter 0.9s cubic-bezier(0.23, 1, 0.32, 1) both;
            transition: transform 0.1s ease-out, box-shadow 0.3s ease;
        }

        .login-card::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 32px;
            padding: 1px;
            background: linear-gradient(135deg, var(--login-accent), #8b5cf6, #ec4899);
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: destination-out;
            mask-composite: exclude;
            pointer-events: none;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .login-card:hover::before {
            opacity: 0.5;
        }

        .login-card:hover {
            box-shadow: 0 40px 80px -20px rgba(0, 0, 0, 0.7), 0 0 40px var(--login-accent-glow);
            border-color: var(--login-card-border-hover);
        }

        [data-theme="light"] .login-card:hover {
            box-shadow: 0 40px 80px -20px rgba(0, 0, 0, 0.1), 0 0 40px var(--login-accent-glow);
        }

        @keyframes cardEnter {
            0% { opacity: 0; transform: translateY(40px) scale(0.92); }
            100% { opacity: 1; transform: translateY(0) scale(1); }
        }

        /* ===== Brand Header ===== */
        .login-brand {
            text-align: center;
            margin-bottom: 36px;
            position: relative;
            z-index: 10;
        }

        .brand-stack {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 14px;
        }

        .brand-icon-wrap {
            width: 56px;
            height: 56px;
            border-radius: 18px;
            background: linear-gradient(135deg, var(--login-accent), #4f46e5);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 30px var(--login-accent-glow);
            position: relative;
            overflow: hidden;
        }

        .brand-icon-wrap::after {
            content: '';
            position: absolute;
            inset: -2px;
            border-radius: 20px;
            background: linear-gradient(135deg, #8b5cf6, #ec4899, #6366f1);
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: destination-out;
            mask-composite: exclude;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .brand-icon-wrap:hover::after {
            opacity: 1;
        }

        .brand-icon-wrap i {
            font-size: 26px;
            color: #fff;
            position: relative;
            z-index: 2;
        }

        .login-brand h1 {
            font-family: 'Outfit', sans-serif;
            font-size: 34px;
            font-weight: 800;
            color: var(--login-text);
            margin: 0 0 8px;
            letter-spacing: -0.03em;
            background: linear-gradient(135deg, #fff 0%, #cbd5e1 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        [data-theme="light"] .login-brand h1 {
            background: linear-gradient(135deg, #0f172a 0%, #475569 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .login-brand p {
            color: var(--login-text-muted);
            font-size: 15px;
            margin: 0;
            font-weight: 400;
        }

        /* ===== Alert Banners ===== */
        .login-alert {
            display: none;
            margin-bottom: 20px;
            padding: 12px 18px;
            border-radius: 14px;
            font-size: 13px;
            font-weight: 500;
            border: 1px solid;
            position: relative;
            z-index: 10;
            animation: slideDown 0.35s ease both;
            backdrop-filter: blur(10px);
        }

        .login-alert.error {
            background: rgba(239, 68, 68, 0.12);
            border-color: rgba(239, 68, 68, 0.3);
            color: #f87171;
            box-shadow: 0 0 20px rgba(239, 68, 68, 0.1);
        }

        .login-alert.success {
            background: rgba(16, 185, 129, 0.12);
            border-color: rgba(16, 185, 129, 0.3);
            color: #34d399;
            box-shadow: 0 0 20px rgba(16, 185, 129, 0.1);
        }

        .login-alert i {
            margin-right: 8px;
            font-size: 14px;
        }

        @keyframes slideDown {
            0% { opacity: 0; transform: translateY(-12px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            20%, 60% { transform: translateX(-8px); }
            40%, 80% { transform: translateX(8px); }
        }

        /* ===== Credential Hint ===== */
        .login-hint {
            text-align: center;
            margin-bottom: 26px;
            font-size: 12px;
            color: var(--login-text-muted);
            font-weight: 500;
            padding: 10px 16px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px dashed var(--login-input-border);
        }

        .login-hint b {
            color: var(--login-text);
        }

        [data-theme="light"] .login-hint {
            background: rgba(0, 0, 0, 0.03);
        }

        /* ===== Form ===== */
        .login-form {
            position: relative;
            z-index: 10;
        }

        .form-group {
            margin-bottom: 22px;
            text-align: left;
        }

        .form-group label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13.5px;
            font-weight: 600;
            color: var(--login-text);
            margin-bottom: 9px;
            font-family: 'Inter', sans-serif;
        }

        .form-group label i {
            color: var(--login-text-muted);
            font-size: 14px;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon {
            position: absolute;
            left: 16px;
            font-size: 16px;
            color: var(--login-text-muted);
            z-index: 3;
            pointer-events: none;
            transition: all 0.25s ease;
        }

        .form-control-login {
            width: 100%;
            padding: 15px 16px 15px 48px;
            background: var(--login-input-bg);
            border: 1px solid var(--login-input-border);
            border-radius: 16px;
            color: var(--login-text);
            font-size: 15px;
            font-family: 'Inter', sans-serif;
            transition: all 0.3s ease;
            box-sizing: border-box;
        }

        .form-control-login::placeholder {
            color: rgba(148, 163, 184, 0.45);
        }

        [data-theme="light"] .form-control-login::placeholder {
            color: rgba(100, 116, 139, 0.45);
        }

        .form-control-login:focus {
            outline: none;
            border-color: var(--login-accent);
            background: rgba(255, 255, 255, 0.06);
            box-shadow: 0 0 0 5px var(--login-input-focus);
        }

        [data-theme="light"] .form-control-login:focus {
            background: rgba(0, 0, 0, 0.02);
        }

        .form-control-login:focus + .input-icon,
        .input-wrapper:focus-within .input-icon {
            color: var(--login-accent);
        }

        .form-control-login:valid:not(:placeholder-shown) {
            border-color: rgba(34, 197, 94, 0.4);
        }

        .form-control-login.error {
            border-color: rgba(239, 68, 68, 0.5);
        }

        /* Password Toggle */
        .password-toggle {
            position: absolute;
            right: 14px;
            background: none;
            border: none;
            color: var(--login-text-muted);
            cursor: pointer;
            padding: 6px;
            z-index: 4;
            transition: all 0.25s ease;
            border-radius: 8px;
        }

        .password-toggle:hover {
            color: var(--login-accent);
            background: rgba(99, 102, 241, 0.1);
        }

        /* Password Strength Meter */
        .strength-meter {
            height: 4px;
            border-radius: 2px;
            background: rgba(255, 255, 255, 0.08);
            margin-top: 6px;
            overflow: hidden;
            position: relative;
        }

        [data-theme="light"] .strength-meter {
            background: rgba(0, 0, 0, 0.06);
        }

        .strength-fill {
            height: 100%;
            width: 0%;
            border-radius: 2px;
            transition: all 0.3s ease;
            background: linear-gradient(90deg, #ef4444, #f59e0b, #22c55e);
            box-shadow: 0 0 10px currentColor;
        }

        .strength-label {
            font-size: 10px;
            font-weight: 600;
            margin-top: 4px;
            color: var(--login-text-muted);
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        /* Remember Me & Forgot */
        .login-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 26px;
            font-size: 13px;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            color: var(--login-text);
            font-weight: 500;
        }

        .remember-me input {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
            margin: 0;
            cursor: pointer;
        }

        .remember-me .check-box {
            width: 22px;
            height: 22px;
            border-radius: 7px;
            border: 1px solid var(--login-input-border);
            background: var(--login-input-bg);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.25s ease;
            flex-shrink: 0;
        }

        .remember-me .check-box i {
            color: transparent;
            transition: color 0.25s ease;
            font-size: 14px;
        }

        .remember-me input:checked + .check-box {
            background: var(--login-accent);
            border-color: var(--login-accent);
            transform: scale(1.05);
        }

        .remember-me input:checked + .check-box i {
            color: #fff;
        }

        .forgot-link {
            color: var(--login-accent);
            text-decoration: none;
            font-weight: 600;
            font-size: 13px;
            transition: all 0.2s ease;
        }

        .forgot-link:hover {
            color: #4f46e5;
            text-decoration: underline;
            text-shadow: 0 0 8px var(--login-accent-glow);
        }

        /* ===== Submit Button ===== */
        .login-btn-wrap {
            position: relative;
            margin-bottom: 26px;
        }

        .login-btn {
            width: 100%;
            padding: 16px;
            border: none;
            border-radius: 16px;
            background: linear-gradient(135deg, var(--login-accent), #4f46e5);
            color: #fff;
            font-size: 16px;
            font-weight: 700;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1);
            box-shadow: 0 15px 30px -5px var(--login-accent-glow);
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        [data-theme="light"] .login-btn {
            box-shadow: 0 15px 30px -5px rgba(79, 70, 229, 0.2);
        }

        .login-btn::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.2), transparent);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .login-btn:hover:not(:disabled)::before {
            opacity: 1;
        }

        .login-btn:hover:not(:disabled) {
            transform: translateY(-3px);
            box-shadow: 0 20px 40px -8px var(--login-accent-glow);
            filter: brightness(1.15);
        }

        .login-btn:active:not(:disabled) {
            transform: translateY(-1px);
        }

        .login-btn:disabled {
            opacity: 0.65;
            cursor: not-allowed;
            transform: none;
        }

        .btn-spinner {
            width: 19px;
            height: 19px;
            border: 2px solid rgba(255,255,255,0.3);
            border-top-color: #fff;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
            display: inline-block;
            margin-right: 8px;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .btn-text {
            font-weight: 700;
        }

        /* ===== Divider ===== */
        .login-divider {
            display: flex;
            align-items: center;
            margin: 30px 0 22px;
            font-size: 11px;
            color: var(--login-text-muted);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }

        .login-divider::before,
        .login-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--login-input-border);
        }

        .login-divider span {
            margin: 0 14px;
        }

        /* ===== Social Buttons ===== */
        .social-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 32px;
        }

        .social-btn {
            width: 100%;
            padding: 13px 16px;
            border: 1px solid var(--login-input-border);
            border-radius: 14px;
            background: var(--login-input-bg);
            color: var(--login-text);
            font-size: 14px;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            transition: all 0.25s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .social-btn:hover {
            border-color: rgba(255,255,255,0.3);
            background: rgba(255,255,255,0.05);
            transform: translateY(-2px);
        }

        [data-theme="light"] .social-btn:hover {
            background: rgba(0,0,0,0.03);
        }

        .social-btn i {
            font-size: 16px;
        }

        .social-btn.google i { color: #db4437; }
        .social-btn.github i { color: #24292f; }

        /* ===== Footer ===== */
        .login-footer {
            text-align: center;
            font-size: 13px;
            color: var(--login-text-muted);
            margin-top: 24px;
        }

        .login-footer a {
            color: var(--login-text);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .login-footer a:hover {
            color: var(--login-accent);
            text-shadow: 0 0 8px var(--login-accent-glow);
        }

        /* ===== Theme Toggle ===== */
        .login-theme-toggle {
            position: absolute;
            top: 20px;
            right: 20px;
            z-index: 100;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            border: 1px solid var(--login-card-border);
            background: var(--login-card);
            color: var(--login-text);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            backdrop-filter: blur(10px);
            box-shadow: var(--login-shadow);
            transition: all 0.3s ease;
            font-size: 17px;
        }

        .login-theme-toggle:hover {
            transform: scale(1.08) rotate(15deg);
            border-color: rgba(255,255,255,0.2);
        }

        .login-theme-toggle:active {
            transform: scale(0.95);
        }

        /* ===== Responsive ===== */
        @media (max-width: 575px) {
            body.login-page {
                padding: 78px 0 20px;
            }
            .login-nav {
                padding: 0 16px;
                height: 64px;
            }
            .login-card-wrap {
                padding: 0 16px;
                max-width: 100%;
            }
            .login-card {
                padding: 34px 22px;
                margin: 0 auto;
                max-width: 100%;
                border-radius: 24px;
            }
            .login-card::before {
                border-radius: 24px;
            }
            .login-brand {
                margin-bottom: 24px;
            }
            .brand-stack {
                gap: 10px;
                margin-bottom: 6px;
            }
            .brand-icon-wrap {
                width: 46px;
                height: 46px;
                border-radius: 14px;
                flex-shrink: 0;
            }
            .brand-icon-wrap i {
                font-size: 21px;
            }
            .login-brand h1 {
                font-size: 24px;
                margin-bottom: 4px;
            }
            .login-brand p {
                font-size: 13px;
            }
            .social-row {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 375px) {
            .login-card-wrap {
                padding: 0 12px;
            }
            .login-card {
                padding: 28px 18px;
            }
            .login-brand h1 {
                font-size: 22px;
            }
        }

        /* ===== Smooth Login Success Exit Transition ===== */
        .login-card.login-exiting {
            pointer-events: none;
            transition: opacity 0.75s cubic-bezier(0.22, 1, 0.36, 1), transform 0.75s cubic-bezier(0.22, 1, 0.36, 1), filter 0.75s ease !important;
            opacity: 0;
            transform: translateY(-18px) scale(0.95) !important;
            filter: blur(6px);
        }

        .login-nav.login-exiting {
            transition: opacity 0.65s ease, transform 0.65s ease;
            opacity: 0;
            transform: translateY(-16px);
        }

        .login-transition-overlay {
            position: fixed;
            inset: 0;
            z-index: 200;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 14px;
            background: rgba(15, 23, 42, 0.72);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.7s cubic-bezier(0.22, 1, 0.36, 1);
        }

        [data-theme="light"] .login-transition-overlay {
            background: rgba(248, 250, 252, 0.8);
        }

        .login-transition-overlay.active {
            opacity: 1;
            pointer-events: all;
        }

        .login-transition-spinner {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            border: 3px solid rgba(99, 102, 241, 0.22);
            border-top-color: var(--login-accent);
            animation: spin 0.9s linear infinite;
            box-shadow: 0 0 24px var(--login-accent-glow);
        }

        .login-transition-text {
            font-family: 'Outfit', sans-serif;
            font-size: 17px;
            font-weight: 600;
            color: var(--login-text);
            letter-spacing: -0.01em;
        }
    </style>
</head>
<body class="login-page">

    <!-- Transition Overlay on Successful Login -->
    <div class="login-transition-overlay" id="loginTransitionOverlay" aria-hidden="true">
        <div class="login-transition-spinner"></div>
        <div class="login-transition-text">Opening Dashboard...</div>
    </div>

    <!-- Canvas Particle Background -->
    <canvas id="particleCanvas"></canvas>

    <!-- Glass Nav Bar -->
    <nav class="login-nav">
        <a href="#" class="nav-brand">
            <i class="fas fa-fingerprint"></i>
            <span>Smart Attendance</span>
        </a>
        <div class="nav-actions">
            <button class="nav-btn" id="navThemeToggle" title="Toggle Theme" aria-label="Toggle theme">
                <i class="fas fa-sun"></i>
            </button>
        </div>
    </nav>

    <!-- Login Card Container -->
    <div class="login-card-wrap" id="cardContainer">
        <div class="login-card">
            <!-- Brand -->
            <div class="login-brand">
                <div class="brand-stack">
                    <div class="brand-icon-wrap">
                        <i class="fas fa-fingerprint"></i>
                    </div>
                    <div>
                        <h1>Smart Attendance</h1>
                        <p>Face Recognition Login Portal</p>
                    </div>
                </div>
            </div>

            <!-- Error Banner -->
            <div id="loginErrorMsg" class="login-alert error" role="alert">
                <i class="fas fa-exclamation-circle"></i>
                <span id="loginErrorText">Invalid username or password.</span>
            </div>

            <!-- Success Banner -->
            <div id="loginSuccessMsg" class="login-alert success" role="alert" style="display: none;">
                <i class="fas fa-check-circle"></i>
                <span id="loginSuccessText">Login successful!</span>
            </div>

            <!-- Credential Hint removed per request -->

            <!-- Form -->
            <form id="loginForm" class="login-form" novalidate>
                <input type="hidden" name="csrf_token" id="csrfToken" value="<?= get_csrf_token() ?>">

                <!-- Username -->
                <div class="form-group">
                    <label for="username">
                        <i class="fas fa-user"></i> Username
                    </label>
                    <div class="input-wrapper">
                        <i class="fas fa-user input-icon"></i>
                        <input type="text" class="form-control-login" id="username" name="username"
                               placeholder="Enter username" required autocomplete="username">
                    </div>
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label for="password">
                        <i class="fas fa-lock"></i> Password
                    </label>
                    <div class="input-wrapper">
                        <i class="fas fa-lock input-icon"></i>
                        <input type="password" class="form-control-login" id="password" name="password"
                               placeholder="Enter password" required autocomplete="current-password">
                        <button type="button" class="password-toggle" id="togglePassword" aria-label="Toggle password visibility">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <!-- Options -->
                <div class="login-options">
                    <label class="remember-me">
                        <input type="checkbox" name="remember" id="rememberMe">
                        <span class="check-box"><i class="fas fa-check"></i></span>
                        Remember me
                    </label>
                    <a href="#" class="forgot-link">Forgot password?</a>
                </div>

                <!-- Submit -->
                <div class="login-btn-wrap">
                    <button type="submit" class="login-btn" id="submitBtn">
                        <span class="btn-text">Sign In</span>
                    </button>
                </div>
            </form>

            <!-- Divider removed -->
            <!-- Social buttons removed -->
            <!-- Footer -->
            <div class="login-footer">
                Username: <b>admin</b> &nbsp;|&nbsp; Password: <b>admin123</b>
            </div>
        </div>
    </div>

    <!-- Core JS -->
    <script src="public/js/main.js"></script>
    <script>
        /* ========================================================================
           Particle Network Background
           ======================================================================== */
        (function() {
            const canvas = document.getElementById('particleCanvas');
            const ctx = canvas.getContext('2d');
            let width, height;
            let particles = [];
            const particleCount = 60;
            const connectionDistance = 150;
            const mouseDistance = 200;

            function resize() {
                width = canvas.width = window.innerWidth;
                height = canvas.height = window.innerHeight;
            }
            window.addEventListener('resize', resize);
            resize();

            class Particle {
                constructor() {
                    this.x = Math.random() * width;
                    this.y = Math.random() * height;
                    this.vx = (Math.random() - 0.5) * 0.6;
                    this.vy = (Math.random() - 0.5) * 0.6;
                    this.size = Math.random() * 2 + 1;
                }
                update() {
                    this.x += this.vx;
                    this.y += this.vy;
                    if (this.x < 0 || this.x > width) this.vx *= -1;
                    if (this.y < 0 || this.y > height) this.vy *= -1;
                }
                draw() {
                    ctx.beginPath();
                    ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
                    ctx.fillStyle = 'rgba(255, 255, 255, 0.4)';
                    ctx.fill();
                }
            }

            for (let i = 0; i < particleCount; i++) particles.push(new Particle());

            const mouse = { x: null, y: null };
            window.addEventListener('mousemove', e => {
                mouse.x = e.clientX;
                mouse.y = e.clientY;
            });
            window.addEventListener('mouseout', () => { mouse.x = null; mouse.y = null; });

            function drawConnections() {
                for (let i = 0; i < particles.length; i++) {
                    for (let j = i + 1; j < particles.length; j++) {
                        const dx = particles[i].x - particles[j].x;
                        const dy = particles[i].y - particles[j].y;
                        const dist = Math.sqrt(dx * dx + dy * dy);
                        if (dist < connectionDistance) {
                            ctx.beginPath();
                            ctx.strokeStyle = `rgba(99, 102, 241, ${0.15 - dist / connectionDistance * 0.15})`;
                            ctx.lineWidth = 1;
                            ctx.moveTo(particles[i].x, particles[i].y);
                            ctx.lineTo(particles[j].x, particles[j].y);
                            ctx.stroke();
                        }
                    }
                    // Mouse connection
                    if (mouse.x != null) {
                        const dx = particles[i].x - mouse.x;
                        const dy = particles[i].y - mouse.y;
                        const dist = Math.sqrt(dx * dx + dy * dy);
                        if (dist < mouseDistance) {
                            ctx.beginPath();
                            ctx.strokeStyle = `rgba(99, 102, 241, ${0.3 - dist / mouseDistance * 0.3})`;
                            ctx.lineWidth = 1;
                            ctx.moveTo(particles[i].x, particles[i].y);
                            ctx.lineTo(mouse.x, mouse.y);
                            ctx.stroke();
                        }
                    }
                }
            }

            function animate() {
                ctx.clearRect(0, 0, width, height);
                particles.forEach(p => {
                    p.update();
                    p.draw();
                });
                drawConnections();
                requestAnimationFrame(animate);
            }
            animate();
        })();

        /* ========================================================================
           3D Card Tilt Effect
           ======================================================================== */
        (function() {
            const card = document.querySelector('.login-card');
            const container = document.getElementById('cardContainer');
            if (!card || !container) return;

            container.addEventListener('mousemove', e => {
                const rect = container.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                const centerX = rect.width / 2;
                const centerY = rect.height / 2;
                const rotateX = ((y - centerY) / centerY) * -8;  // max 8deg
                const rotateY = ((x - centerX) / centerX) * 8;   // max 8deg
                card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale3d(1, 1, 1)`;
            });

            container.addEventListener('mouseleave', () => {
                card.style.transform = 'perspective(1000px) rotateX(0) rotateY(0) scale3d(1, 1, 1)';
            });
        })();

        /* ========================================================================
           Theme Toggle (Nav + Floating)
           ======================================================================== */
        const themeBtns = [document.getElementById('navThemeToggle'), document.getElementById('themeToggleBtn')].filter(Boolean);
        const htmlEl = document.documentElement;

        function updateThemeIcons(theme) {
            themeBtns.forEach(btn => {
                const icon = btn.querySelector('i');
                if (!icon) return;
                if (theme === 'light') {
                    icon.className = 'fas fa-moon';
                    btn.title = 'Switch to Dark Mode';
                } else {
                    icon.className = 'fas fa-sun';
                    btn.title = 'Switch to Light Mode';
                }
            });
        }

        themeBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                const current = htmlEl.getAttribute('data-theme');
                const next = current === 'light' ? 'dark' : 'light';
                htmlEl.setAttribute('data-theme', next);
                localStorage.setItem('theme', next);
                updateThemeIcons(next);
            });
        });

        updateThemeIcons(htmlEl.getAttribute('data-theme') || 'dark');

        /* ========================================================================
           Password Visibility Toggle
           ======================================================================== */
        const togglePwd = document.getElementById('togglePassword');
        const pwdInput = document.getElementById('password');
        const pwdIcon = togglePwd.querySelector('i');

        togglePwd.addEventListener('click', () => {
            const isPassword = pwdInput.type === 'password';
            pwdInput.type = isPassword ? 'text' : 'password';
            pwdIcon.className = isPassword ? 'fas fa-eye-slash' : 'fas fa-eye';
        });

        /* ========================================================================
           Form Submit
           ======================================================================== */
        const form = document.getElementById('loginForm');
        const submitBtn = document.getElementById('submitBtn');
        const btnText = submitBtn.querySelector('.btn-text');
        const errorMsg = document.getElementById('loginErrorMsg');
        const errorText = document.getElementById('loginErrorText');
        const successMsg = document.getElementById('loginSuccessMsg');
        const successText = document.getElementById('loginSuccessText');

        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            errorMsg.style.display = 'none';
            successMsg.style.display = 'none';

            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="btn-spinner"></span><span class="btn-text">Signing in...</span>';

            const payload = {
                username: document.getElementById('username').value,
                password: document.getElementById('password').value,
                csrf_token: document.getElementById('csrfToken').value
            };

            try {
                const response = await fetch('api/auth.php?action=login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(payload)
                });

                const result = await response.json();

                if (result.success) {
                    successText.textContent = result.message || 'Login successful! Opening dashboard...';
                    successMsg.style.display = 'block';
                    submitBtn.innerHTML = '<span class="btn-spinner"></span><span class="btn-text">Welcome...</span>';

                    try {
                        sessionStorage.setItem('loginTransition', '1');
                    } catch (err) {}

                    const card = document.querySelector('.login-card');
                    const nav = document.querySelector('.login-nav');
                    const overlay = document.getElementById('loginTransitionOverlay');

                    setTimeout(() => {
                        if (card) card.classList.add('login-exiting');
                        if (nav) nav.classList.add('login-exiting');
                        if (overlay) overlay.classList.add('active');
                    }, 220);

                    setTimeout(() => {
                        window.location.href = result.redirect || 'index.php';
                    }, 1050);
                } else {
                    errorText.textContent = result.message || 'Invalid username or password.';
                    errorMsg.style.display = 'block';
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<span class="btn-text">Sign In</span>';

                    const card = document.querySelector('.login-card');
                    card.classList.remove('shake');
                    void card.offsetWidth;
                    card.classList.add('shake');
                    setTimeout(() => card.classList.remove('shake'), 400);
                }
            } catch (err) {
                console.error(err);
                errorText.textContent = 'Network error. Please try again later.';
                errorMsg.style.display = 'block';
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<span class="btn-text">Sign In</span>';
            }
        });

        /* ========================================================================
           Real-time field validation styling
           ======================================================================== */
        ['username', 'password'].forEach(id => {
            const field = document.getElementById(id);
            field.addEventListener('blur', () => {
                if (!field.value.trim()) {
                    field.classList.add('error');
                } else {
                    field.classList.remove('error');
                }
            });
            field.addEventListener('focus', () => field.classList.remove('error'));
        });
    </script>
</body>
</html>
