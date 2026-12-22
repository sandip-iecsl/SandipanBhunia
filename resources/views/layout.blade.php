<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $settings['site_title'] ?? 'Sandipan Bhunia - Full Stack Developer')</title>
    <meta name="description"
        content="@yield('description', $settings['site_description'] ?? 'Passionate full-stack developer skilled in PHP, Laravel, MySQL, and modern web technologies.')">

    @php
        $themeVariables = $themeCssVariables ?? ['light' => [], 'dark' => []];
    @endphp
    <style id="dynamic-theme-tokens">
        :root {
            @foreach(($themeVariables['light'] ?? []) as $token => $value)
                {{ $token }}: {!! $value !!};
            @endforeach
        }
        [data-theme="dark"], body.dark-mode {
            @foreach(($themeVariables['dark'] ?? []) as $token => $value)
                {{ $token }}: {!! $value !!};
            @endforeach
        }
        body {
            background: var(--bg-primary);
            color: var(--text-primary);
            font-family: var(--font-body, Inter), sans-serif;
            font-size: calc(1rem * var(--font-scale, 1));
        }
        h1,h2,h3,h4,h5,h6 { font-family: var(--font-heading, Inter), sans-serif; }
        .dynamic-card {
            border-radius: var(--card-radius);
            border-width: var(--card-border-width);
            border-style: solid;
            border-color: var(--border-color);
            background: var(--surface-card);
            box-shadow: var(--card-shadow);
            backdrop-filter: blur(var(--card-blur));
            -webkit-backdrop-filter: blur(var(--card-blur));
        }
        .dynamic-card:hover { transform: var(--hover-transform); }
        .ui-card { position: relative; padding: 1.25rem; color: var(--text-primary); transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease; }
        .ui-card-glass { background: var(--surface-card); border: var(--card-border-width) solid var(--border-color); border-radius: var(--card-radius); backdrop-filter: blur(var(--card-blur)); box-shadow: var(--card-shadow); }
        .ui-card-neo { background: var(--surface-card); border: calc(var(--card-border-width) + 2px) solid var(--text-primary); border-radius: 6px; box-shadow: 7px 7px 0 var(--accent-primary); }
        .ui-card-minimal { background: transparent; border: var(--card-border-width) solid var(--border-color); border-radius: var(--card-radius); }
        .ui-card-glow { background: var(--surface-card); border: var(--card-border-width) solid var(--border-color); border-radius: var(--card-radius); box-shadow: 0 0 20px color-mix(in srgb, var(--item-accent) 28%, transparent); }
        .ui-card-elevated { background: var(--surface-card); border: var(--card-border-width) solid transparent; border-radius: var(--card-radius); box-shadow: var(--card-shadow); }
        .ui-hover-lift:hover { transform: var(--hover-transform); }
        .ui-hover-glow:hover { box-shadow: 0 14px 38px color-mix(in srgb, var(--item-accent) 36%, transparent); }
        .ui-hover-tilt:hover { transform: perspective(800px) rotateX(3deg) rotateY(-3deg) translateY(-3px); }
        .ui-hover-none:hover { transform: none; }
        .ui-span-wide { grid-column: span 2; }
        .ui-span-tall { grid-row: span 2; }
        .ui-badge { display:inline-flex; align-items:center; border-radius:999px; padding:.25rem .65rem; background:var(--badge-color, var(--accent-primary)); color:white; font-size:.78rem; font-weight:700; }
        .ui-button { display:inline-flex; align-items:center; justify-content:center; gap:.5rem; border-radius:var(--btn-radius); padding:.7rem 1rem; text-decoration:none; border:1px solid transparent; font-weight:700; }
        .ui-button-primary { background:linear-gradient(135deg,var(--gradient-start),var(--gradient-end)); color:white; }
        .ui-button-outline { border-color:var(--border-color); color:var(--text-primary); background:var(--surface-card); }
        .ui-section-header { text-align:center; margin-bottom:2rem; }
        .ui-section-header h2 { color:var(--text-primary); font-size:clamp(1.8rem,4vw,2.8rem); }
        .ui-section-header p { color:var(--text-secondary); }
    </style>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Simple Tailwind for utilities -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Custom Styles -->
    <style>
        :root {
            /* Light Mode Colors - Modern & Attractive */
            --primary-color: #6366f1;
            --secondary-color: #ec4899;
            --accent-color: #06b6d4;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;

            /* Light Mode Backgrounds - Vibrant & Modern */
            --light-bg: linear-gradient(135deg, #667eea 0%, #764ba2 25%, #f093fb 50%, #f5576c 75%, #4facfe 100%);
            --light-card-bg: rgba(255, 255, 255, 0.25);
            --light-navbar-bg: rgba(255, 255, 255, 0.15);
            --light-footer-bg: #1e293b;

            /* Dark Mode Backgrounds */
            --dark-bg: linear-gradient(135deg, #0f172a 0%, #1e293b 25%, #312e81 50%, #7c2d92 75%, #1e1b4b 100%);
            --dark-card-bg: rgba(255, 255, 255, 0.08);
            --dark-navbar-bg: rgba(0, 0, 0, 0.3);
            --dark-footer-bg: #0f172a;

            /* Text Colors */
            --text-light: #f8fafc;
            --text-muted-light: rgba(255, 255, 255, 0.85);
            --text-muted-dark: #94a3b8;

            /* Effects */
            --shadow-light: 0 10px 40px rgba(0, 0, 0, 0.15);
            --shadow-dark: 0 10px 40px rgba(0, 0, 0, 0.4);
            --blur-effect: blur(20px);
        }

        html,
        body {
            width: 100%;
            overflow-x: hidden;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--light-bg);
            min-height: 100vh;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            line-height: 1.6;
            padding-top: 0;
        }

        body.dark-mode {
            background: var(--dark-bg);
            color: var(--text-light);
        }

        /* Container improvements for better spacing */
        .container {
            max-width: 1200px;
            padding-left: 2rem;
            padding-right: 2rem;
        }

        @media (max-width: 768px) {
            .container {
                padding-left: 1.5rem;
                padding-right: 1.5rem;
            }
        }

        @media (max-width: 576px) {
            .container {
                padding-left: 1rem;
                padding-right: 1rem;
            }
        }

        /* Fix main content positioning */
        main {
            position: relative;
            z-index: 1;
            padding-top: 70px;
            /* Keep content below fixed navbar */
        }

        /* Ensure sections don't overlap with navbar - COMPACT SPACING */
        section {
            scroll-margin-top: 90px;
            padding: 2.5rem 0;
            /* Reduced gap between modules */
        }

        /* Fix hero section height calculation - COMPACT SPACING */
        #home {
            min-height: calc(100vh - 75px);
            padding: 3rem 0;
            /* Reduced hero spacing */
            display: flex;
            align-items: center;
            position: relative;
        }

        /* Add attractive background elements */
        #home::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background:
                radial-gradient(circle at 20% 80%, rgba(99, 102, 241, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(236, 72, 153, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, rgba(6, 182, 212, 0.2) 0%, transparent 50%);
            pointer-events: none;
            z-index: 0;
        }

        #home .container {
            position: relative;
            z-index: 1;
        }

        /* Mobile spacing adjustments - COMPACT */
        @media (max-width: 768px) {
            body {
                padding-top: 70px;
                /* Match fixed navbar height */
            }

            section {
                padding: 2rem 0;
                /* Compact mobile spacing */
            }

            #home {
                min-height: calc(100vh - 70px);
                padding: 2.5rem 0;
                /* Compact mobile hero spacing */
            }
        }

        @media (max-width: 576px) {
            section {
                padding: 1.5rem 0;
                /* Very compact mobile spacing */
            }

            #home {
                padding: 2rem 0;
            }
        }

        /* Enhanced Typography with Better Visibility - PROFESSIONAL & ATTRACTIVE SIZES */
        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-weight: 700;
            letter-spacing: -0.025em;
        }

        .display-3 {
            font-weight: 800;
            letter-spacing: -0.05em;
            font-size: 3.5rem !important;
            /* Larger, more impressive hero title */
            background: linear-gradient(135deg, #ffffff, #f8fafc);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .display-5 {
            font-size: 2.2rem !important;
            /* Larger section titles */
        }

        /* ============================================
           UNIQUE HERO NAME BLOCK
        ============================================ */
        .hero-name-block {
            position: relative;
        }

        /* "Hello, World!" greeting row */
        .hero-greeting {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 0.6rem;
            opacity: 0;
            animation: fadeInUp 0.7s ease-out 0.2s forwards;
        }

        .hero-greeting-line {
            display: inline-block;
            width: 40px;
            height: 3px;
            background: linear-gradient(90deg, #a78bfa, #ec4899);
            border-radius: 2px;
            flex-shrink: 0;
        }

        .hero-greeting-text {
            font-size: 0.95rem;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.75);
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        /* Main identity h1 */
        .hero-identity {
            margin: 0;
            padding: 0;
            line-height: 1.05;
            opacity: 0;
            animation: fadeInUp 0.8s ease-out 0.4s forwards;
        }

        /* "I'm" */
        .hero-im {
            display: block;
            font-size: 1.4rem;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.6);
            letter-spacing: 0.08em;
            margin-bottom: 0.1rem;
        }

        /* "Sandipan" — large white bold */
        .hero-firstname {
            display: block;
            font-size: clamp(2.8rem, 8vw, 4.5rem);
            font-weight: 900;
            color: #ffffff;
            letter-spacing: -0.02em;
            text-shadow: 0 4px 30px rgba(167, 139, 250, 0.3);
            line-height: 1;
        }

        /* "Bhunia" wrapper — position relative for glow layer */
        .hero-lastname-wrapper {
            display: block;
            position: relative;
            line-height: 1.1;
            margin-top: 0.05rem;
        }

        /* "Bhunia" — vivid gradient text */
        .hero-lastname {
            display: block;
            font-size: clamp(3rem, 9vw, 5rem);
            font-weight: 900;
            letter-spacing: -0.03em;
            background: linear-gradient(135deg, #f093fb 0%, #ec4899 40%, #f5576c 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            position: relative;
            z-index: 2;
        }

        /* Blurred glow copy behind the name */
        .hero-lastname-glow {
            display: block;
            font-size: clamp(3rem, 9vw, 5rem);
            font-weight: 900;
            letter-spacing: -0.03em;
            background: linear-gradient(135deg, #f093fb 0%, #ec4899 40%, #f5576c 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            position: absolute;
            top: 0;
            left: 0;
            z-index: 1;
            filter: blur(20px);
            opacity: 0.65;
            animation: nameGlowPulse 3s ease-in-out infinite;
            pointer-events: none;
            user-select: none;
        }

        @keyframes nameGlowPulse {

            0%,
            100% {
                filter: blur(20px);
                opacity: 0.65;
            }

            50% {
                filter: blur(28px);
                opacity: 0.9;
            }
        }

        /* Mobile adjust */
        @media (max-width: 576px) {
            .hero-firstname {
                font-size: 2.6rem;
            }

            .hero-lastname,
            .hero-lastname-glow {
                font-size: 2.8rem;
            }

            .hero-im {
                font-size: 1.1rem;
            }

            .hero-greeting-text {
                font-size: 0.8rem;
            }
        }

        /* ============================================
           CV DOWNLOAD & VIEW BUTTONS - ENHANCED
        ============================================ */
        .cv-section {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 1.5rem;
            margin-top: 1rem;
        }

        .btn-cv-download {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #10b981, #059669);
            border: none;
            border-radius: 16px;
            padding: 14px 24px;
            color: #ffffff;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(16, 185, 129, 0.35);
            font-size: 0.95rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            white-space: nowrap;
            min-height: 50px;
        }

        .btn-cv-view {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            border: none;
            border-radius: 16px;
            padding: 14px 24px;
            color: #ffffff;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.35);
            font-size: 0.95rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            white-space: nowrap;
            cursor: pointer;
            min-height: 50px;
        }

        .btn-cv-download:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 15px 35px rgba(16, 185, 129, 0.5);
            color: #ffffff;
            text-decoration: none;
        }

        .btn-cv-view:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 15px 35px rgba(59, 130, 246, 0.5);
            color: #ffffff;
        }

        .btn-cv-download::before,
        .btn-cv-view::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s ease;
        }

        .btn-cv-download:hover::before,
        .btn-cv-view:hover::before {
            left: 100%;
        }

        /* Mobile CV buttons */
        @media (max-width: 768px) {
            .cv-section {
                padding: 1.25rem;
                margin-top: 1.5rem;
            }

            .btn-cv-download,
            .btn-cv-view {
                padding: 12px 20px;
                font-size: 0.85rem;
                min-height: 48px;
            }

            .cv-section h6 {
                font-size: 0.9rem;
                margin-bottom: 1rem;
            }
        }

        @media (max-width: 576px) {

            .btn-cv-download,
            .btn-cv-view {
                padding: 10px 16px;
                font-size: 0.8rem;
                min-height: 44px;
            }

            .cv-section {
                padding: 1rem;
            }
        }

        /* Profile Photo Loading Improvements */
        .profile-image {
            transition: opacity 0.3s ease, transform 0.3s ease;
        }

        .profile-image:hover {
            transform: scale(1.05);
        }

        #profilePhotoLoader {
            background: linear-gradient(135deg, #f8fafc, #e2e8f0);
            border: 2px solid rgba(255, 255, 255, 0.2);
            animation: fadeOutLoader 4s ease-in-out forwards;
        }

        @keyframes fadeOutLoader {
            0% {
                opacity: 1;
            }

            80% {
                opacity: 1;
            }

            100% {
                opacity: 0;
                display: none;
            }
        }

        .dark-mode #profilePhotoLoader {
            background: linear-gradient(135deg, #1f2937, #374151);
        }

        /* Ensure profile photo shows after animation */
        #profilePhoto {
            animation: fadeInPhoto 4.5s ease-in-out forwards;
        }

        @keyframes fadeInPhoto {
            0% {
                opacity: 0;
            }

            85% {
                opacity: 0;
            }

            100% {
                opacity: 1;
            }
        }

        /* CV Modal Styles */
        .cv-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(0, 0, 0, 0.9);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            z-index: 999998;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            visibility: hidden;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .cv-modal.active {
            opacity: 1;
            visibility: visible;
        }

        .cv-modal-content {
            background: #ffffff;
            border-radius: 20px;
            padding: 2rem;
            max-width: 92vw;
            max-height: 92vh;
            width: 860px;
            position: relative;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5);
            transform: scale(0.9);
            transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .cv-modal.active .cv-modal-content {
            transform: scale(1);
        }

        .dark-mode .cv-modal-content {
            background: #1f2937;
            color: #ffffff;
        }

        .cv-modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #e5e7eb;
        }

        .dark-mode .cv-modal-header {
            border-bottom-color: #374151;
        }

        .cv-modal-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1f2937;
            margin: 0;
        }

        .dark-mode .cv-modal-title {
            color: #ffffff;
        }

        .cv-modal-close {
            width: 40px;
            height: 40px;
            border: none;
            background: #ef4444;
            color: #ffffff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 1.2rem;
        }

        .cv-modal-close:hover {
            background: #dc2626;
            transform: scale(1.1) rotate(90deg);
        }

        .cv-viewer {
            width: 100%;
            flex: 1;
            min-height: 400px;
            height: 60vh;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            background: #f9fafb;
        }

        .dark-mode .cv-viewer {
            border-color: #374151;
            background: #111827;
        }

        /* CV error/loading state */
        .cv-viewer-wrapper {
            position: relative;
            flex: 1;
            min-height: 400px;
            margin-bottom: 1rem;
            display: flex;
            flex-direction: column;
        }

        /* embed fills the wrapper */
        .cv-viewer {
            display: block;
            width: 100%;
            flex: 1;
            min-height: 400px;
            height: 60vh;
            border-radius: 12px;
            border: none;
            background: #f9fafb;
            z-index: 2;
            position: relative;
        }

        .dark-mode .cv-viewer {
            background: #111827;
        }

        /* Fallback: small helper bar shown at the bottom of the wrapper */
        .cv-fallback {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 0.6rem;
            background: #f0f4ff;
            border: 1px solid #c7d7ff;
            border-radius: 10px;
            color: #6b7280;
            text-align: center;
            padding: 1rem 1.5rem;
            margin-top: 0.75rem;
            flex-shrink: 0;
        }

        .cv-fallback i {
            font-size: 1.6rem;
            color: #93c5fd;
        }

        .cv-fallback h5 {
            color: #374151;
            margin: 0;
            font-weight: 700;
            font-size: 0.95rem;
        }

        .cv-fallback p {
            font-size: 0.82rem;
            margin: 0;
            color: #6b7280;
        }

        .cv-fallback a {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            background: #3b82f6;
            color: #fff;
            border-radius: 8px;
            padding: 7px 16px;
            font-weight: 600;
            text-decoration: none;
            font-size: 0.85rem;
            transition: background 0.2s;
        }

        .cv-fallback a:hover {
            background: #2563eb;
            color: #fff;
        }

        .cv-modal-actions {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        .cv-action-btn {
            padding: 12px 24px;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .cv-download-btn {
            background: linear-gradient(135deg, #10b981, #059669);
            color: #ffffff;
        }

        .cv-download-btn:hover {
            background: linear-gradient(135deg, #059669, #047857);
            transform: translateY(-2px);
            color: #ffffff;
        }

        .cv-fullscreen-btn {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            color: #ffffff;
        }

        .cv-fullscreen-btn:hover {
            background: linear-gradient(135deg, #1d4ed8, #1e40af);
            transform: translateY(-2px);
            color: #ffffff;
        }

        /* Mobile CV buttons - Updated */
        @media (max-width: 768px) {
            .cv-section .d-flex {
                flex-direction: column !important;
                gap: 0.75rem !important;
            }

            .btn-cv-download,
            .btn-cv-view {
                width: 100%;
                justify-content: center;
                margin-bottom: 0;
            }

            .cv-modal-content {
                margin: 1rem;
                padding: 1.5rem;
                max-width: calc(100vw - 2rem);
            }

            .cv-viewer {
                height: 400px;
            }

            .cv-modal-actions {
                flex-direction: column;
            }

            .cv-action-btn {
                width: 100%;
                justify-content: center;
            }
        }

        @media (max-width: 576px) {

            .btn-cv-download,
            .btn-cv-view {
                padding: 10px 16px;
                font-size: 0.8rem;
            }
        }

        .hero-subtitle {
            text-shadow: 3px 3px 8px rgba(0, 0, 0, 0.6);
            color: rgba(255, 255, 255, 0.95) !important;
            font-weight: 600 !important;
            font-size: 1.4rem !important;
            /* Larger subtitle */
            margin-bottom: 1.5rem !important;
            opacity: 0;
            animation: fadeInUp 1s ease-out 0.5s forwards;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Enhanced text visibility for all elements - PROFESSIONAL & READABLE */
        body:not(.dark-mode) .text-white {
            color: #ffffff !important;
            text-shadow: 3px 3px 6px rgba(0, 0, 0, 0.5);
            font-weight: 600;
        }

        body:not(.dark-mode) .text-white-50 {
            color: rgba(255, 255, 255, 0.95) !important;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.4);
        }

        body:not(.dark-mode) .display-5 {
            color: #ffffff !important;
            text-shadow: 4px 4px 8px rgba(0, 0, 0, 0.6);
            font-weight: 800 !important;
            font-size: 2.2rem !important;
            /* Larger section titles */
        }

        body:not(.dark-mode) .lead {
            color: rgba(255, 255, 255, 0.95) !important;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.4);
            font-weight: 500;
            font-size: 1.2rem !important;
            /* Larger lead text */
            line-height: 1.6;
            opacity: 0;
            animation: fadeInUp 1s ease-out 1s forwards;
        }

        /* Section headings enhancement - PROFESSIONAL */
        .section-title {
            color: #ffffff !important;
            text-shadow: 4px 4px 8px rgba(0, 0, 0, 0.6);
            font-size: 2.2rem !important;
            /* Larger section titles */
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            border-radius: 2px;
        }

        /* Dark mode text improvements */
        .dark-mode .hero-title {
            color: #ffffff !important;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
            font-size: 3.5rem !important;
            /* Larger for dark mode too */
        }

        .dark-mode .hero-title span {
            color: var(--primary-color) !important;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        /* Mobile typography adjustments - BALANCED & PROFESSIONAL */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem !important;
                /* Larger on mobile */
            }

            .hero-subtitle {
                font-size: 1.1rem !important;
                /* Larger on mobile */
            }

            .display-5,
            .section-title {
                font-size: 1.8rem !important;
                /* Larger on mobile */
            }

            .lead {
                font-size: 1rem !important;
                /* Larger on mobile */
            }
        }

        @media (max-width: 576px) {
            .hero-title {
                font-size: 2.2rem !important;
                /* Still readable on small mobile */
            }

            .hero-subtitle {
                font-size: 1rem !important;
                /* Still readable on small mobile */
            }

            .display-5,
            .section-title {
                font-size: 1.6rem !important;
                /* Still readable on small mobile */
            }
        }

        /* Dark mode improvements */
        .dark-mode .text-muted {
            color: #9ca3af !important;
        }

        .dark-mode .bg-transparent {
            background-color: rgba(255, 255, 255, 0.1) !important;
        }

        .dark-mode .border-secondary {
            border-color: rgba(255, 255, 255, 0.3) !important;
        }

        .dark-mode .form-control {
            color: #ffffff !important;
        }

        .dark-mode .form-control::placeholder {
            color: rgba(255, 255, 255, 0.5) !important;
        }

        /* Light mode text improvements */
        body:not(.dark-mode) .text-white {
            color: #ffffff !important;
        }

        body:not(.dark-mode) .text-white-50 {
            color: rgba(255, 255, 255, 0.8) !important;
        }

        body:not(.dark-mode) .text-muted {
            color: rgba(255, 255, 255, 0.7) !important;
        }

        /* Enhanced Card Styles */
        .handmade-card {
            background: var(--light-card-bg);
            backdrop-filter: var(--blur-effect);
            -webkit-backdrop-filter: var(--blur-effect);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 24px;
            box-shadow: var(--shadow-light);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .dark-mode .handmade-card {
            background: var(--dark-card-bg);
            border-color: rgba(255, 255, 255, 0.1);
            box-shadow: var(--shadow-dark);
        }

        .handmade-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color), var(--accent-color));
            transform: scaleX(0);
            transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .handmade-card:hover::before {
            transform: scaleX(1);
        }

        .handmade-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25);
            border-color: rgba(255, 255, 255, 0.3);
        }

        /* Enhanced Navigation - COMPACT & PROFESSIONAL */
        .navbar-custom {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            width: 100%;
            z-index: 9999;
            background: transparent !important;
            transition: all 0.3s ease;
            padding: 0 1rem;
            height: 70px;
            min-height: 70px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: none;
        }

        .navbar-custom.scrolled {
            background: rgba(15, 23, 42, 0.6) !important;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.16);
        }

        .navbar-custom .navbar-inner {
            width: 100%;
            max-width: 1200px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .navbar-brand {
            font-size: 1rem !important;
            font-weight: 900 !important;
            color: #ffffff !important;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            letter-spacing: 0.08em;
            white-space: nowrap;
            overflow: hidden;
            max-width: 100%;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.1);
            padding: 0.6rem 1rem;
            transition: all 0.3s ease;
        }

        .navbar-brand:hover {
            color: #ffffff !important;
            transform: translateY(-1px);
            background: rgba(255, 255, 255, 0.16);
            box-shadow: 0 12px 35px rgba(255, 255, 255, 0.12);
        }

        .brand-initial {
            width: 38px;
            height: 38px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: linear-gradient(135deg, #8b5cf6, #ec4899);
            color: #ffffff;
            font-weight: 900;
            font-size: 1rem;
            box-shadow: 0 10px 30px rgba(99, 102, 241, 0.25);
        }

        .brand-name {
            display: inline-flex;
            align-items: baseline;
            gap: 0.25rem;
            font-size: 0.95rem;
            font-weight: 700;
            color: #ffffff;
        }

        .brand-lastname {
            color: #c4b5fd;
        }

        .navbar-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .theme-toggle {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.18);
            background: rgba(255, 255, 255, 0.08);
            display: grid;
            place-items: center;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 16px;
        }

        .theme-toggle:hover {
            background: rgba(255, 255, 255, 0.16);
        }

        .theme-toggle .fas {
            color: #ffffff;
            font-size: 16px;
        }

        .navbar-toggler {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.18);
            background: rgba(255, 255, 255, 0.14);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            padding: 0;
            transition: all 0.3s ease;
        }

        .navbar-toggler:hover {
            background: rgba(255, 255, 255, 0.20);
        }

        .navbar-toggler .hamburger-menu {
            width: 18px;
            height: 14px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .navbar-toggler .hamburger-menu span {
            display: block;
            width: 100%;
            height: 2px;
            background: #ffffff;
        }

        @media (max-width: 768px) {
            .navbar-custom {
                padding: 0 0.75rem;
                height: 70px;
                min-height: 70px;
                box-shadow: none;
            }

            .navbar-custom.scrolled {
                box-shadow: 0 12px 28px rgba(0, 0, 0, 0.16) !important;
            }

            .navbar-custom .navbar-inner {
                padding: 0;
            }

            .navbar-actions {
                gap: 8px;
            }

            .theme-toggle,
            .navbar-toggler {
                width: 34px;
                height: 34px;
                font-size: 16px;
            }

            .navbar-custom .navbar-collapse,
            .navbar-nav {
                display: none !important;
            }
        }

        @media (min-width: 992px) {
            .navbar-custom .navbar-toggler {
                display: none !important;
            }
        }

        /* Navigation Links Enhancement */

        /* Navigation Links Enhancement */
        .navbar-nav .nav-link {
            font-weight: 600;
            padding: 1rem 1.5rem !important;
            border-radius: 16px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            color: #ffffff !important;
            text-decoration: none;
            overflow: hidden;
        }

        .navbar-nav .nav-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.2), rgba(236, 72, 153, 0.2));
            transition: left 0.4s ease;
            z-index: -1;
        }

        .navbar-nav .nav-link:hover::before {
            left: 0;
        }

        .navbar-nav .nav-link:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: translateY(-3px) scale(1.05);
            color: #ffffff !important;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }

        .navbar-custom.scrolled .nav-link {
            color: #374151 !important;
        }

        .navbar-custom.scrolled .nav-link:hover {
            color: #6366f1 !important;
            background: rgba(99, 102, 241, 0.1);
        }

        .dark-mode .navbar-custom.scrolled .nav-link {
            color: #e5e7eb !important;
        }

        .dark-mode .navbar-custom.scrolled .nav-link:hover {
            color: #a78bfa !important;
        }

        /* SUPER ATTRACTIVE Mobile Menu Button - UNIQUE DESIGN */
        .navbar-toggler {
            border: none !important;
            padding: 0;
            border-radius: 20px;
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.2), rgba(236, 72, 153, 0.2));
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            width: 65px;
            height: 65px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            border: 2px solid rgba(255, 255, 255, 0.2);
            margin-top: 4px;
        }

        .navbar-toggler::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.8s ease;
        }

        .navbar-toggler:hover::before {
            left: 100%;
        }

        .navbar-toggler:hover {
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.3), rgba(236, 72, 153, 0.3));
            transform: scale(1.1) rotate(5deg);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.25);
            border-color: rgba(255, 255, 255, 0.4);
        }

        .navbar-toggler:focus {
            box-shadow: 0 0 0 0.3rem rgba(99, 102, 241, 0.4);
        }

        .navbar-custom.scrolled .navbar-toggler {
            background: linear-gradient(135deg, rgba(31, 41, 55, 0.15), rgba(55, 65, 81, 0.15));
            border-color: rgba(31, 41, 55, 0.3);
        }

        .navbar-custom.scrolled .navbar-toggler:hover {
            background: linear-gradient(135deg, rgba(31, 41, 55, 0.25), rgba(55, 65, 81, 0.25));
        }

        .dark-mode .navbar-custom.scrolled .navbar-toggler {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.15));
            border-color: rgba(255, 255, 255, 0.2);
        }

        .dark-mode .navbar-custom.scrolled .navbar-toggler:hover {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.2), rgba(255, 255, 255, 0.25));
        }

        /* UNIQUE Hamburger Animation - MORPHING DESIGN */
        .hamburger-menu {
            width: 32px;
            height: 24px;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            z-index: 2;
        }

        .hamburger-menu span {
            display: block;
            height: 3px;
            width: 100%;
            background: #ffffff;
            border-radius: 3px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            transform-origin: center;
            position: relative;
            overflow: hidden;
        }

        .hamburger-menu span::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, #6366f1, #ec4899, #06b6d4);
            border-radius: 3px;
            transition: left 0.6s ease;
        }

        .navbar-toggler:hover .hamburger-menu span::before {
            left: 0;
        }

        /* Unique morphing animation */
        .hamburger-menu span:nth-child(1) {
            width: 100%;
        }

        .hamburger-menu span:nth-child(2) {
            width: 80%;
            margin-left: auto;
        }

        .hamburger-menu span:nth-child(3) {
            width: 60%;
            margin-left: auto;
        }

        .navbar-toggler:hover .hamburger-menu span:nth-child(1) {
            width: 60%;
        }

        .navbar-toggler:hover .hamburger-menu span:nth-child(2) {
            width: 100%;
            margin-left: 0;
        }

        .navbar-toggler:hover .hamburger-menu span:nth-child(3) {
            width: 80%;
            margin-left: 0;
        }

        .navbar-custom.scrolled .hamburger-menu span {
            background: #1f2937;
        }

        .dark-mode .navbar-custom.scrolled .hamburger-menu span {
            background: #ffffff;
        }

        /* OPEN state animation - X formation */
        .navbar-toggler.menu-open .hamburger-menu span:nth-child(1) {
            transform: rotate(45deg) translate(8px, 8px);
            background: #ef4444;
            width: 100%;
        }

        .navbar-toggler.menu-open .hamburger-menu span:nth-child(2) {
            opacity: 0;
            transform: scaleX(0);
        }

        .navbar-toggler.menu-open .hamburger-menu span:nth-child(3) {
            transform: rotate(-45deg) translate(8px, -8px);
            background: #ef4444;
            width: 100%;
            margin-left: 0;
        }

        /* Pulsing effect when menu is open */
        .navbar-toggler.menu-open {
            animation: menuPulse 2s ease-in-out infinite;
        }

        @keyframes menuPulse {

            0%,
            100% {
                box-shadow: 0 8px 25px rgba(239, 68, 68, 0.3);
            }

            50% {
                box-shadow: 0 8px 25px rgba(239, 68, 68, 0.6);
            }
        }

        .navbar-nav .nav-link {
            font-weight: 500;
            padding: 0.75rem 1.25rem !important;
            border-radius: 12px;
            transition: all 0.3s ease;
            position: relative;
        }

        .navbar-nav .nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
        }

        /* Hide mobile overlay by default on desktop and only show it on mobile when active */
        .mobile-menu-overlay {
            display: none;
            opacity: 0;
            visibility: hidden;
        }

        /* Enhanced Mobile Menu - FIXED FLASH ISSUE */
        @media (max-width: 991.98px) {

            /* Hide navbar links in mobile, only show menu button */
            .navbar-nav {
                display: none;
            }

            /* Mobile menu overlay - FIXED OVERLAP ISSUES */
            .mobile-menu-overlay {
                position: fixed;
                top: 0;
                left: 0;
                width: 100vw;
                height: 100vh;
                background: linear-gradient(135deg,
                        rgba(15, 23, 42, 0.98) 0%,
                        rgba(30, 41, 59, 0.98) 25%,
                        rgba(51, 65, 85, 0.98) 50%,
                        rgba(30, 41, 59, 0.98) 75%,
                        rgba(15, 23, 42, 0.98) 100%);
                backdrop-filter: blur(25px);
                -webkit-backdrop-filter: blur(25px);
                z-index: 999999;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: flex-start;
                opacity: 0;
                visibility: hidden;
                transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
                transform: scale(0.95);
                overflow: hidden;
                /* Ensure it covers everything including dev tools */
                min-height: 100vh;
                min-width: 100vw;
            }

            /* Animated background particles */
            .mobile-menu-overlay::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background:
                    radial-gradient(circle at 20% 20%, rgba(99, 102, 241, 0.1) 0%, transparent 50%),
                    radial-gradient(circle at 80% 80%, rgba(236, 72, 153, 0.1) 0%, transparent 50%),
                    radial-gradient(circle at 40% 60%, rgba(6, 182, 212, 0.08) 0%, transparent 50%);
                animation: particleFloat 8s ease-in-out infinite;
                pointer-events: none;
                z-index: 1;
            }

            @keyframes particleFloat {

                0%,
                100% {
                    transform: translateY(0px) rotate(0deg);
                }

                33% {
                    transform: translateY(-20px) rotate(1deg);
                }

                66% {
                    transform: translateY(-10px) rotate(-1deg);
                }
            }

            .mobile-menu-overlay.active {
                opacity: 1;
                visibility: visible;
                transform: scale(1);
            }

            .dark-mode .mobile-menu-overlay {
                background: linear-gradient(135deg,
                        rgba(5, 5, 20, 0.98) 0%,
                        rgba(15, 15, 35, 0.98) 25%,
                        rgba(25, 25, 45, 0.98) 50%,
                        rgba(15, 15, 35, 0.98) 75%,
                        rgba(5, 5, 20, 0.98) 100%);
            }

            /* Mobile menu header bar - clean flex row */
            .mobile-menu-header-bar {
                display: flex;
                align-items: center;
                justify-content: space-between;
                width: 100%;
                padding: 1.2rem 1.5rem;
                border-bottom: 1px solid rgba(255, 255, 255, 0.1);
                flex-shrink: 0;
                z-index: 1000000;
                position: relative;
            }

            /* Mobile menu close button */
            .mobile-menu-close {
                width: 42px;
                height: 42px;
                background: linear-gradient(135deg, rgba(239, 68, 68, 0.25), rgba(220, 38, 38, 0.35));
                border: 2px solid rgba(239, 68, 68, 0.45);
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                color: #ffffff;
                font-size: 1.1rem;
                cursor: pointer;
                transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
                flex-shrink: 0;
            }

            .mobile-menu-close:hover {
                background: linear-gradient(135deg, rgba(239, 68, 68, 0.45), rgba(220, 38, 38, 0.55));
                border-color: rgba(239, 68, 68, 0.7);
                transform: rotate(90deg) scale(1.1);
                box-shadow: 0 8px 25px rgba(239, 68, 68, 0.3);
            }

            /* Mobile menu navigation */
            .mobile-nav-menu {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 0.8rem;
                padding: 1.5rem 1rem 2rem;
                max-width: 380px;
                width: 100%;
                position: relative;
                z-index: 999998;
                flex: 1;
                overflow-y: auto;
            }

            /* Menu title */
            .mobile-menu-title {
                font-size: 1.5rem;
                font-weight: 800;
                color: #ffffff;
                text-align: center;
                margin-bottom: 1rem;
                text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.5);
                opacity: 0;
                transform: translateY(20px);
                animation: fadeInUp 0.6s ease-out 0.2s forwards;
            }

            .mobile-nav-link {
                display: flex;
                align-items: center;
                justify-content: flex-start;
                width: 100%;
                padding: 1.2rem 2rem;
                color: #ffffff !important;
                text-decoration: none;
                text-align: left;
                font-size: 1.1rem;
                font-weight: 600;
                background: linear-gradient(135deg, rgba(255, 255, 255, 0.08), rgba(255, 255, 255, 0.12));
                border: 2px solid rgba(255, 255, 255, 0.15);
                border-radius: 20px;
                transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
                position: relative;
                overflow: hidden;
                text-transform: uppercase;
                letter-spacing: 0.5px;
                transform: translateY(30px);
                opacity: 0;
                backdrop-filter: blur(10px);
                -webkit-backdrop-filter: blur(10px);
                gap: 1rem;
            }

            .mobile-nav-link i {
                font-size: 1.2rem;
                width: 24px;
                text-align: center;
                transition: all 0.3s ease;
            }

            .mobile-nav-link .nav-text {
                flex: 1;
            }

            .mobile-nav-link .nav-arrow {
                font-size: 0.9rem;
                opacity: 0.7;
                transition: all 0.3s ease;
            }

            .mobile-menu-overlay.active .mobile-nav-link {
                transform: translateY(0);
                opacity: 1;
            }

            /* Enhanced staggered animation for menu items */
            .mobile-nav-link:nth-child(1) {
                transition-delay: 0.1s;
            }

            .mobile-nav-link:nth-child(2) {
                transition-delay: 0.15s;
            }

            .mobile-nav-link:nth-child(3) {
                transition-delay: 0.2s;
            }

            .mobile-nav-link:nth-child(4) {
                transition-delay: 0.25s;
            }

            .mobile-nav-link:nth-child(5) {
                transition-delay: 0.3s;
            }

            .mobile-nav-link:nth-child(6) {
                transition-delay: 0.35s;
            }

            .mobile-nav-link:nth-child(7) {
                transition-delay: 0.4s;
            }

            .mobile-nav-link:nth-child(8) {
                transition-delay: 0.45s;
            }

            .mobile-nav-link::before {
                content: '';
                position: absolute;
                top: 0;
                left: -100%;
                width: 100%;
                height: 100%;
                background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.15), transparent);
                transition: left 0.8s ease;
            }

            .mobile-nav-link:hover::before {
                left: 100%;
            }

            .mobile-nav-link:hover {
                background: linear-gradient(135deg, rgba(255, 255, 255, 0.15), rgba(255, 255, 255, 0.2));
                border-color: rgba(255, 255, 255, 0.3);
                transform: translateY(-4px) scale(1.02);
                box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
                color: #ffffff !important;
            }

            .mobile-nav-link:hover i {
                transform: scale(1.2);
                color: #a78bfa;
            }

            .mobile-nav-link:hover .nav-arrow {
                transform: translateX(5px);
                opacity: 1;
            }

            /* Special styling for different menu items */
            .mobile-nav-link[href="#home"] i {
                color: #10b981;
            }

            .mobile-nav-link[href="#about"] i {
                color: #3b82f6;
            }

            .mobile-nav-link[href="#projects"] i {
                color: #8b5cf6;
            }

            .mobile-nav-link[href="#upcoming"] i {
                color: #f59e0b;
            }

            .mobile-nav-link[href="#skills"] i {
                color: #ef4444;
            }

            .mobile-nav-link[href="#achievements"] i {
                color: #06b6d4;
            }

            .mobile-nav-link[href="#contact"] i {
                color: #ec4899;
            }

            /* Mobile menu brand */
            .mobile-menu-brand {
                font-size: 1.1rem;
                font-weight: 900;
                color: #ffffff;
                text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.5);
                display: flex;
                align-items: center;
                gap: 0.5rem;
            }

            .mobile-menu-brand::before {
                content: '💻';
                font-size: 1.3rem;
                animation: brandPulse 2s ease-in-out infinite;
            }

            @keyframes brandPulse {

                0%,
                100% {
                    transform: scale(1);
                }

                50% {
                    transform: scale(1.1);
                }
            }

            .mobile-menu-brand .brand-initial {
                color: #a78bfa;
                text-shadow: 0 0 10px rgba(167, 139, 250, 0.5);
            }

            /* CV Download button in mobile menu - ENHANCED */
            .mobile-cv-download {
                display: flex;
                align-items: center;
                justify-content: space-between;
                width: 100%;
                margin-top: 2rem;
                padding: 1.2rem 2rem;
                background: linear-gradient(135deg, #10b981, #059669);
                border: 2px solid rgba(16, 185, 129, 0.3);
                border-radius: 20px;
                color: #ffffff;
                font-weight: 700;
                text-decoration: none;
                text-transform: uppercase;
                letter-spacing: 0.5px;
                transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
                box-shadow: 0 8px 25px rgba(16, 185, 129, 0.3);
                transform: translateY(30px);
                opacity: 0;
                position: relative;
                overflow: hidden;
                backdrop-filter: blur(10px);
                -webkit-backdrop-filter: blur(10px);
                gap: 1rem;
            }

            .mobile-cv-download::before {
                content: '';
                position: absolute;
                top: 0;
                left: -100%;
                width: 100%;
                height: 100%;
                background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
                transition: left 0.8s ease;
            }

            .mobile-cv-download:hover::before {
                left: 100%;
            }

            .mobile-menu-overlay.active .mobile-cv-download {
                transform: translateY(0);
                opacity: 1;
                transition-delay: 0.6s;
            }

            .mobile-cv-download:hover {
                transform: translateY(-6px) scale(1.03);
                box-shadow: 0 20px 40px rgba(16, 185, 129, 0.4);
                color: #ffffff;
                border-color: rgba(16, 185, 129, 0.5);
                background: linear-gradient(135deg, #059669, #047857);
            }

            .mobile-cv-download i:first-child {
                font-size: 1.2rem;
            }

            .mobile-cv-download i:last-child {
                font-size: 1rem;
                opacity: 0.8;
                transition: all 0.3s ease;
            }

            .mobile-cv-download:hover i:last-child {
                transform: translateX(3px);
                opacity: 1;
            }

            /* Hide desktop navbar collapse in mobile */
            .navbar-collapse {
                display: none !important;
            }
        }

        /* Professional Animations & Effects */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px) rotate(0deg);
            }

            25% {
                transform: translateY(-10px) rotate(1deg);
            }

            50% {
                transform: translateY(-20px) rotate(0deg);
            }

            75% {
                transform: translateY(-10px) rotate(-1deg);
            }
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
                opacity: 1;
            }

            50% {
                transform: scale(1.05);
                opacity: 0.8;
            }
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-100px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(100px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes bounceIn {
            0% {
                opacity: 0;
                transform: scale(0.3) rotate(-10deg);
            }

            50% {
                opacity: 1;
                transform: scale(1.1) rotate(5deg);
            }

            100% {
                opacity: 1;
                transform: scale(1) rotate(0deg);
            }
        }

        .animate-fadeInUp {
            animation: fadeInUp 0.8s ease-out;
        }

        .animate-float {
            animation: float 6s ease-in-out infinite;
        }

        .animate-pulse-custom {
            animation: pulse 2s ease-in-out infinite;
        }

        .animate-slide-left {
            animation: slideInLeft 0.8s ease-out;
        }

        .animate-slide-right {
            animation: slideInRight 0.8s ease-out;
        }

        .animate-bounce-in {
            animation: bounceIn 0.6s ease-out;
        }

        /* Profile Image Enhancements */
        .profile-image {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            filter: drop-shadow(0 20px 40px rgba(0, 0, 0, 0.35));
            border-radius: 50%;
            /* Clean border using box-shadow instead of gradient border-box to avoid overlay issue */
            box-shadow: 0 0 0 4px #6366f1, 0 0 0 8px rgba(99, 102, 241, 0.3), 0 20px 40px rgba(0, 0, 0, 0.3);
            background: transparent;
        }

        .profile-image:hover {
            transform: scale(1.05) rotate(2deg);
            filter: drop-shadow(0 25px 50px rgba(0, 0, 0, 0.4));
        }

        .profile-badge {
            animation: bounceIn 1s ease-out 0.5s both;
            transition: all 0.3s ease;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)) !important;
        }

        .profile-badge:hover {
            transform: scale(1.1) rotate(10deg);
            box-shadow: 0 10px 25px rgba(99, 102, 241, 0.4);
        }

        /* Floating Elements for Visual Appeal */
        .floating-elements {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 0;
        }

        .floating-element {
            position: absolute;
            animation: floatUpDown 6s ease-in-out infinite;
        }

        @keyframes floatUpDown {

            0%,
            100% {
                transform: translateY(0px) rotate(0deg);
            }

            25% {
                transform: translateY(-20px) rotate(5deg);
            }

            50% {
                transform: translateY(-40px) rotate(0deg);
            }

            75% {
                transform: translateY(-20px) rotate(-5deg);
            }
        }

        /* Hide floating elements on mobile for cleaner look */
        @media (max-width: 768px) {
            .floating-elements {
                display: none;
            }
        }

        /* Section Animations */
        .section-animate {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.6s ease-out;
        }

        .section-animate.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Enhanced Card Styles - ATTRACTIVE & PROFESSIONAL */
        .handmade-card {
            background: var(--light-card-bg);
            backdrop-filter: var(--blur-effect);
            -webkit-backdrop-filter: var(--blur-effect);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            /* More rounded for modern look */
            box-shadow: var(--shadow-light);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            padding: 2rem !important;
            /* More generous padding */
        }

        .dark-mode .handmade-card {
            background: var(--dark-card-bg);
            border-color: rgba(255, 255, 255, 0.1);
            box-shadow: var(--shadow-dark);
        }

        .handmade-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            /* Thicker accent line */
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color), var(--accent-color));
            transform: scaleX(0);
            transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .handmade-card:hover::before {
            transform: scaleX(1);
        }

        .handmade-card:hover {
            transform: translateY(-8px) scale(1.02);
            /* More pronounced hover effect */
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25);
            border-color: rgba(255, 255, 255, 0.3);
        }

        .handmade-card::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            transition: left 0.6s ease;
        }

        .handmade-card:hover::after {
            left: 100%;
        }

        /* Professional card content */
        .handmade-card h5 {
            font-size: 1.25rem !important;
            /* Good readable size */
            margin-bottom: 1rem !important;
            font-weight: 700;
        }

        .handmade-card h6 {
            font-size: 1.1rem !important;
            /* Good readable size */
            margin-bottom: 0.75rem !important;
            font-weight: 600;
        }

        .handmade-card p {
            font-size: 1rem !important;
            /* Good readable size */
            margin-bottom: 1rem !important;
            line-height: 1.6;
        }

        .handmade-card .badge {
            font-size: 0.8rem !important;
            /* Good readable size */
            padding: 0.4rem 0.8rem !important;
            font-weight: 500;
        }

        .handmade-card small {
            font-size: 0.85rem !important;
            /* Good readable size */
        }

        /* Mobile card adjustments - PROFESSIONAL */
        @media (max-width: 768px) {
            .handmade-card {
                padding: 1.5rem !important;
                /* Good mobile padding */
                border-radius: 16px;
            }

            .handmade-card h5 {
                font-size: 1.1rem !important;
            }

            .handmade-card h6 {
                font-size: 1rem !important;
            }

            .handmade-card p {
                font-size: 0.9rem !important;
            }

            .handmade-card .badge {
                font-size: 0.75rem !important;
                padding: 0.3rem 0.6rem !important;
            }
        }

        /* ============================================
           ENHANCED SKILLS SECTION - ATTRACTIVE DESIGN
        ============================================ */

        /* Category Headers - REDUCED SPACING */
        .category-header {
            position: relative;
            margin-bottom: 1rem;
            /* Reduced from 1.5rem */
        }

        .category-title {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            /* Reduced from 0.75rem */
            font-size: 1.4rem;
            /* Slightly reduced */
            font-weight: 800;
            color: #ffffff;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
            margin-bottom: 0.25rem;
        }

        .category-icon {
            font-size: 1.6rem;
            /* Slightly reduced */
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            filter: drop-shadow(2px 2px 4px rgba(0, 0, 0, 0.3));
        }

        .category-line {
            height: 2px;
            /* Reduced from 3px */
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color), transparent);
            border-radius: 2px;
            width: 100%;
            max-width: 120px;
            /* Reduced from 150px */
        }

        /* Skill Cards - 3D Flip Design - COMPACT HEIGHT */
        .skill-card {
            perspective: 1000px;
            height: 200px;
            /* Reduced from 240px */
            cursor: pointer;
            margin-bottom: 1rem;
            /* Reduced gap between cards */
        }

        .skill-card-inner {
            position: relative;
            width: 100%;
            height: 100%;
            text-align: center;
            transition: transform 0.8s cubic-bezier(0.4, 0, 0.2, 1);
            transform-style: preserve-3d;
        }

        /* Skill card FLIP on hover (desktop) and .flipped class (mobile toggle) */
        .skill-card:hover .skill-card-inner,
        .skill-card.flipped .skill-card-inner {
            transform: rotateY(180deg);
        }

        .skill-card-front,
        .skill-card-back {
            position: absolute;
            width: 100%;
            height: 100%;
            backface-visibility: hidden;
            border-radius: 16px;
            /* Reduced from 20px */
            padding: 1rem 0.75rem;
            /* Reduced padding */
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            /* Reduced shadow */
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .skill-card-front {
            background: linear-gradient(135deg,
                    rgba(255, 255, 255, 0.1) 0%,
                    rgba(255, 255, 255, 0.05) 100%);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
        }

        .skill-card-back {
            background: linear-gradient(135deg,
                    rgba(99, 102, 241, 0.15) 0%,
                    rgba(236, 72, 153, 0.15) 100%);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            transform: rotateY(180deg);
        }

        /* Skill Icon - COMPACT SPACING */
        .skill-icon-wrapper {
            position: relative;
            margin-bottom: 0.75rem;
            /* Reduced from 1rem */
        }

        .skill-icon {
            font-size: 3rem;
            /* Reduced from 3.5rem */
            margin-bottom: 0.25rem;
            /* Reduced from 0.5rem */
            position: relative;
            z-index: 2;
            animation: skillIconFloat 3s ease-in-out infinite;
            filter: drop-shadow(0 3px 5px rgba(0, 0, 0, 0.2));
        }

        .skill-icon-default {
            /* Keep it simple so that emojis retain their native colors */
            background: none;
            -webkit-background-clip: unset;
            -webkit-text-fill-color: unset;
            background-clip: unset;
            /* Provide a clean fallback color if it's text instead of an emoji */
            color: #ffffff;
            text-shadow: 0 4px 8px rgba(0, 0, 0, 0.4);
        }

        /* Enhanced glow effect */
        .skill-glow {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 100px;
            /* Increased size */
            height: 100px;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.4) 0%, transparent 70%);
            border-radius: 50%;
            animation: skillGlow 2s ease-in-out infinite alternate;
            z-index: 1;
        }

        @keyframes skillIconFloat {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        @keyframes skillGlow {
            0% {
                opacity: 0.3;
                transform: translate(-50%, -50%) scale(1);
            }

            100% {
                opacity: 0.6;
                transform: translate(-50%, -50%) scale(1.2);
            }
        }

        /* Skill Name - COMPACT SPACING */
        .skill-name,
        .skill-name-back {
            font-size: 1rem;
            /* Reduced from 1.1rem */
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 0.5rem;
            /* Reduced from 0.75rem */
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }

        /* Skill Level - COMPACT SPACING */
        .skill-level {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.25rem;
            margin-bottom: 0.5rem;
            /* Reduced from 0.75rem */
        }

        .skill-stars {
            display: flex;
            gap: 0.25rem;
        }

        .skill-stars i {
            font-size: 1rem;
            color: #6b7280;
            transition: all 0.3s ease;
            animation: starPulse 2s ease-in-out infinite;
        }

        .skill-stars i.active {
            color: #fbbf24;
            text-shadow: 0 0 10px rgba(251, 191, 36, 0.5);
        }

        @keyframes starPulse {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.1);
            }
        }

        .skill-percentage {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--primary-color);
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);
        }

        /* Skill Progress - COMPACT SPACING */
        .skill-progress-wrapper {
            width: 100%;
            margin-top: 0.25rem;
            /* Reduced from 0.5rem */
        }

        .skill-progress-track {
            width: 100%;
            height: 6px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 3px;
            overflow: hidden;
            position: relative;
        }

        .skill-progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            border-radius: 3px;
            width: 0%;
            transition: width 2s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .skill-progress-fill::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            animation: progressShine 2s ease-in-out infinite;
        }

        @keyframes progressShine {
            0% {
                left: -100%;
            }

            100% {
                left: 100%;
            }
        }

        /* Back Card Content */
        .skill-details {
            text-align: center;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .skill-description {
            color: rgba(255, 255, 255, 0.9);
            font-size: 0.9rem;
            line-height: 1.5;
            margin-bottom: 1.5rem;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);
        }

        .skill-experience {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .experience-item {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.85rem;
            font-weight: 500;
        }

        .experience-item i {
            color: var(--accent-color);
            font-size: 1rem;
        }

        /* Hover Effects */
        .skill-card:hover .skill-card-front {
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
        }

        .skill-card:hover .skill-glow {
            animation-duration: 1s;
        }

        /* Mobile Responsive - VERY COMPACT SPACING */
        @media (max-width: 768px) {
            .skill-card {
                height: 180px;
                /* Further reduced for mobile */
                margin-bottom: 0.75rem;
                /* Reduced mobile gap */
            }

            .skill-card-front,
            .skill-card-back {
                padding: 0.75rem 0.5rem;
                /* Reduced mobile padding */
                border-radius: 12px;
                /* Smaller border radius */
            }

            .skill-icon {
                font-size: 2.5rem;
                /* Reduced mobile icon size */
            }

            .category-title {
                font-size: 1.2rem;
                /* Reduced mobile title */
                gap: 0.25rem;
                /* Reduced mobile gap */
            }

            .skill-name,
            .skill-name-back {
                font-size: 0.9rem;
                /* Reduced mobile name size */
                margin-bottom: 0.25rem;
                /* Reduced mobile margin */
            }

            .skill-icon-wrapper {
                margin-bottom: 0.5rem;
                /* Reduced mobile margin */
            }

            .category-header {
                margin-bottom: 0.75rem;
                /* Reduced mobile category spacing */
            }
        }

        @media (max-width: 576px) {
            .skill-card {
                height: 160px;
                /* Very compact for small mobile */
                margin-bottom: 0.5rem;
                /* Minimal gap */
            }

            .skill-icon {
                font-size: 2.25rem;
                /* Further reduced */
            }

            .category-title {
                font-size: 1.1rem;
                flex-direction: column;
                gap: 0.25rem;
                text-align: center;
            }

            .skill-card-front,
            .skill-card-back {
                padding: 0.5rem 0.25rem;
                /* Minimal padding for small screens */
            }

            .category-header {
                margin-bottom: 0.5rem;
                /* Minimal category spacing */
            }
        }

        /* Mobile Responsive Improvements */
        @media (max-width: 768px) {
            .handmade-card {
                margin-bottom: 1.5rem;
                border-radius: 20px;
            }

            .hero-title {
                font-size: 2.5rem !important;
                line-height: 1.2;
            }

            .hero-subtitle {
                font-size: 1.1rem !important;
            }

            .display-5 {
                font-size: 1.8rem !important;
            }

            .btn-handmade {
                padding: 12px 24px;
                /* Good mobile size */
                font-size: 0.9rem;
            }

            .btn-outline-light {
                padding: 10px 20px;
                /* Good mobile size */
                font-size: 0.9rem;
            }

            .theme-toggle {
                width: 50px;
                height: 28px;
            }

            .theme-toggle::before {
                width: 20px;
                height: 20px;
            }

            .dark-mode .theme-toggle::before {
                transform: translateX(22px);
            }

            /* Footer Mobile Improvements */
            footer .col-lg-4,
            footer .col-lg-2,
            footer .col-lg-3 {
                margin-bottom: 2rem;
            }

            footer .contact-info .d-flex {
                margin-bottom: 1rem;
            }

            /* Mobile navbar brand fix */
            .navbar-brand {
                font-size: 1rem !important;
                white-space: nowrap;
                overflow: visible;
                padding: 0.55rem 0.9rem !important;
            }

            .navbar-actions {
                align-items: center !important;
                margin-top: 6px !important;
            }

            .navbar-toggler {
                margin-top: 8px !important;
            }

            /* Mobile content spacing */
            section {
                padding-top: 2.5rem !important;
                padding-bottom: 2.5rem !important;
            }

            .container {
                padding-left: 1.5rem;
                padding-right: 1.5rem;
            }

            /* Mobile profile image - resize ONLY the photo and loader,
               NOT the .bg-primary badge which would cover the photo */
            #profilePhoto,
            #profilePhotoLoader {
                width: 220px !important;
                height: 220px !important;
            }

            #home .profile-badge {
                width: 52px !important;
                height: 52px !important;
                padding: 0.6rem !important;
            }
        }

        @media (max-width: 576px) {
            .hero-title {
                font-size: 2.2rem !important;
            }

            .hero-subtitle {
                font-size: 1rem !important;
            }

            .handmade-card {
                padding: 1.5rem !important;
            }

            .btn-handmade {
                width: 100%;
                margin-bottom: 0.75rem;
            }

            .d-flex.flex-column.flex-sm-row {
                flex-direction: column !important;
            }

            /* Mobile profile image small screens */
            #profilePhoto,
            #profilePhotoLoader {
                width: 180px !important;
                height: 180px !important;
            }

            #home .profile-badge {
                width: 44px !important;
                height: 44px !important;
                padding: 0.5rem !important;
            }
        }

        /* Enhanced Footer */
        footer {
            background: var(--light-footer-bg) !important;
            color: #ffffff !important;
            position: relative;
            overflow: hidden;
        }

        .dark-mode footer {
            background: var(--dark-footer-bg) !important;
        }

        footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color), var(--accent-color));
        }

        footer h5,
        footer h6 {
            color: #ffffff !important;
            font-weight: 700;
        }

        .footer-text {
            color: #e5e7eb !important;
            line-height: 1.6;
        }

        .footer-link {
            color: #d1d5db !important;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .footer-link:hover {
            color: var(--primary-color) !important;
            transform: translateY(-2px);
        }

        .footer-divider {
            border-color: rgba(255, 255, 255, 0.2) !important;
            margin: 2rem 0;
        }

        /* Contact Info Styling */
        .contact-info .fas {
            width: 20px;
            text-align: center;
        }

        /* Enhanced Hover Effects */
        .hover-primary {
            transition: all 0.3s ease;
        }

        .hover-primary:hover {
            color: var(--primary-color) !important;
            transform: translateY(-2px);
        }

        /* Badge Enhancements - COMPACT */
        .badge {
            font-weight: 500;
            padding: 0.3em 0.6em;
            /* Smaller padding */
            border-radius: 6px;
            /* Smaller border radius */
            font-size: 0.7rem;
            /* Smaller font size */
        }

        .bg-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)) !important;
        }

        .bg-secondary {
            background: linear-gradient(135deg, #6b7280, #9ca3af) !important;
        }

        /* Form Enhancements - COMPACT */
        .form-control {
            border-radius: 10px;
            /* Smaller border radius */
            border: 2px solid rgba(255, 255, 255, 0.2);
            background: rgba(255, 255, 255, 0.1);
            color: #ffffff;
            padding: 0.6rem 0.8rem;
            /* Smaller padding */
            transition: all 0.3s ease;
            font-size: 0.85rem;
            /* Smaller font size */
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.15rem rgba(99, 102, 241, 0.25);
            /* Smaller focus ring */
            background: rgba(255, 255, 255, 0.15);
        }

        .form-label {
            font-weight: 600;
            margin-bottom: 0.4rem;
            /* Smaller margin */
            font-size: 0.85rem;
            /* Smaller font size */
        }

        /* Accessibility Improvements */
        .btn:focus,
        .nav-link:focus,
        .theme-toggle:focus {
            outline: 2px solid var(--primary-color);
            outline-offset: 2px;
        }

        /* Enhanced Theme Toggle */
        .theme-toggle {
            width: 60px;
            height: 32px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 16px;
            position: relative;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 6px;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .theme-toggle:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: scale(1.05);
        }

        /* Theme toggle on scroll - LIGHT MODE */
        .navbar-custom.scrolled .theme-toggle {
            background: rgba(31, 41, 55, 0.1);
            border-color: rgba(31, 41, 55, 0.2);
        }

        .navbar-custom.scrolled .theme-toggle:hover {
            background: rgba(31, 41, 55, 0.2);
        }

        /* Theme toggle on scroll - DARK MODE */
        .dark-mode .navbar-custom.scrolled .theme-toggle {
            background: rgba(255, 255, 255, 0.1);
            border-color: rgba(255, 255, 255, 0.2);
        }

        .dark-mode .navbar-custom.scrolled .theme-toggle:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .theme-icon-light,
        .theme-icon-dark {
            font-size: 14px;
            transition: all 0.4s ease;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            opacity: 0;
            z-index: 2;
        }

        .theme-icon-light {
            color: #fbbf24;
            opacity: 1;
        }

        .theme-icon-dark {
            color: #6b7280;
        }

        .theme-toggle::before {
            content: '';
            position: absolute;
            width: 24px;
            height: 24px;
            background: linear-gradient(135deg, #ffffff, #f3f4f6);
            border-radius: 50%;
            top: 3px;
            left: 4px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        }

        .dark-mode .theme-toggle::before {
            transform: translateX(28px);
            background: linear-gradient(135deg, #374151, #1f2937);
        }

        .dark-mode .theme-icon-light {
            color: #6b7280;
            opacity: 0;
        }

        .dark-mode .theme-icon-dark {
            color: #fbbf24;
            opacity: 1;
        }

        /* Enhanced Button Styles - ATTRACTIVE & PROFESSIONAL */
        .btn-handmade {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border: none;
            border-radius: 16px;
            padding: 16px 32px;
            /* More generous padding */
            color: white;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(99, 102, 241, 0.3);
            font-size: 1rem;
            /* Good readable size */
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-handmade::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.6s ease;
        }

        .btn-handmade:hover::before {
            left: 100%;
        }

        .btn-handmade:hover {
            transform: translateY(-4px) scale(1.05);
            box-shadow: 0 15px 35px rgba(99, 102, 241, 0.4);
            color: white;
        }

        .btn-outline-light {
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 16px;
            padding: 14px 28px;
            /* Good padding */
            font-weight: 500;
            transition: all 0.3s ease;
            font-size: 1rem;
            /* Good readable size */
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-outline-light:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: rgba(255, 255, 255, 0.5);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(255, 255, 255, 0.2);
        }

        /* Footer hover effects */
        .hover-primary {
            transition: color 0.3s ease;
        }

        .hover-primary:hover {
            color: var(--primary-color) !important;
        }

        /* Contact info styling */
        .contact-info .fas {
            width: 16px;
            text-align: center;
        }

        /* Footer styling for both themes */
        footer {
            background: #1a1a2e !important;
            color: #ffffff !important;
        }

        footer h5,
        footer h6 {
            color: #ffffff !important;
        }

        footer .text-muted {
            color: #9ca3af !important;
        }

        footer .text-white {
            color: #ffffff !important;
        }

        footer .border-secondary {
            border-color: rgba(255, 255, 255, 0.2) !important;
        }

        /* Dark mode footer adjustments */
        .dark-mode footer {
            background: #0f0f0f !important;
        }

        .dark-mode footer .text-muted {
            color: #d1d5db !important;
        }

        .dark-mode footer h5,
        .dark-mode footer h6 {
            color: #ffffff !important;
        }

        /* Light mode footer adjustments */
        body:not(.dark-mode) footer {
            background: #1f2937 !important;
        }

        body:not(.dark-mode) footer .text-muted {
            color: #d1d5db !important;
        }

        body:not(.dark-mode) footer h5,
        body:not(.dark-mode) footer h6 {
            color: #ffffff !important;
        }

        /* Ensure footer links are visible */
        footer a.text-muted {
            color: #9ca3af !important;
        }

        footer a.text-muted:hover {
            color: var(--primary-color) !important;
        }

        .dark-mode footer a.text-muted {
            color: #d1d5db !important;
        }

        body:not(.dark-mode) footer a.text-muted {
            color: #d1d5db !important;
        }

        /* Footer text and link classes - IMPORTANT: These override everything */
        .footer-text {
            color: #e5e7eb !important;
        }

        .footer-link {
            color: #d1d5db !important;
            transition: color 0.3s ease;
        }

        .footer-link:hover {
            color: var(--primary-color) !important;
        }

        .footer-divider {
            border-color: rgba(255, 255, 255, 0.2) !important;
        }

        /* Dark mode footer text - FORCE VISIBILITY */
        .dark-mode .footer-text {
            color: #f3f4f6 !important;
        }

        .dark-mode .footer-link {
            color: #e5e7eb !important;
        }

        /* Light mode footer text - FORCE VISIBILITY */
        body:not(.dark-mode) .footer-text {
            color: #f3f4f6 !important;
        }

        body:not(.dark-mode) .footer-link {
            color: #e5e7eb !important;
        }

        /* Additional footer text visibility fixes */
        footer * {
            color: inherit !important;
        }

        footer h5,
        footer h6,
        footer .fw-bold {
            color: #ffffff !important;
        }

        footer .footer-text,
        footer .footer-link {
            color: #e5e7eb !important;
        }

        footer small.footer-text {
            color: #d1d5db !important;
        }

        /* Ultimate footer text visibility fix */
        footer,
        footer * {
            visibility: visible !important;
            opacity: 1 !important;
        }

        footer .footer-text,
        footer .footer-link,
        footer p,
        footer span,
        footer small,
        footer li {
            color: #e5e7eb !important;
        }

        footer h5,
        footer h6 {
            color: #ffffff !important;
        }

        /* ============================================
           MOBILE MENU OVERLAP FIX
        ============================================ */

        /* Ensure mobile menu is always on top of everything */
        .mobile-menu-overlay {
            /* Use the highest possible z-index */
            z-index: 2147483647 !important;
            /* Create new stacking context */
            isolation: isolate;
            /* Ensure it covers everything */
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            right: 0 !important;
            bottom: 0 !important;
            width: 100vw !important;
            height: 100vh !important;
        }

        /* Prevent body scroll when menu is open */
        body.menu-open {
            overflow: hidden !important;
            position: fixed !important;
            width: 100% !important;
            height: 100% !important;
        }

        /* Ensure menu elements are properly layered */
        .mobile-menu-overlay .mobile-menu-close,
        .mobile-menu-overlay .mobile-menu-brand {
            z-index: 2147483647 !important;
        }

        .mobile-menu-overlay .mobile-nav-menu {
            z-index: 2147483646 !important;
        }

        .notification {
            position: fixed;
            top: 2rem;
            right: 2rem;
            z-index: 10001;
            max-width: 400px;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            animation: slideInRight 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .notification-success {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.9), rgba(5, 150, 105, 0.9));
        }

        .notification-error {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.9), rgba(220, 38, 38, 0.9));
        }

        .notification-info {
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.9), rgba(37, 99, 235, 0.9));
        }

        .notification-content {
            padding: 1rem 1.5rem;
            display: flex;
            align-items: center;
            color: #ffffff;
            font-weight: 500;
        }

        .notification-close {
            background: none;
            border: none;
            color: #ffffff;
            cursor: pointer;
            padding: 0.25rem;
            margin-left: auto;
            border-radius: 4px;
            transition: background-color 0.2s ease;
        }

        .notification-close:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        /* Mobile notification adjustments */
        @media (max-width: 768px) {
            .notification {
                top: 1rem;
                right: 1rem;
                left: 1rem;
                max-width: none;
            }

            .notification-content {
                padding: 0.75rem 1rem;
                font-size: 0.9rem;
            }
        }

        /* Scroll to Top Button */
        .scroll-top-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 55px;
            height: 55px;
            border-radius: 50%;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: #ffffff;
            border: none;
            font-size: 1.4rem;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 10px 25px rgba(245, 87, 108, 0.4), 0 0 0 0 rgba(245, 87, 108, 0.4);
            z-index: 1100;
            opacity: 0;
            visibility: hidden;
            transform: translateY(30px) scale(0.5) rotate(-180deg);
            transition: all 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            overflow: hidden;
        }

        .scroll-top-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            transition: left 0.7s ease;
        }

        .scroll-top-btn.visible {
            opacity: 1;
            visibility: visible;
            transform: translateY(0) scale(1) rotate(0deg);
            animation: pulseGlow 2.5s infinite alternate;
        }

        .scroll-top-btn:hover {
            transform: translateY(-5px) scale(1.15);
            box-shadow: 0 15px 35px rgba(245, 87, 108, 0.6);
            background: linear-gradient(135deg, #f5576c 0%, #f093fb 100%);
        }

        .scroll-top-btn:hover::before {
            left: 100%;
        }

        @keyframes pulseGlow {
            0% {
                box-shadow: 0 0 0 0 rgba(245, 87, 108, 0.6), 0 10px 20px rgba(245, 87, 108, 0.4);
            }

            70% {
                box-shadow: 0 0 0 15px rgba(245, 87, 108, 0), 0 15px 30px rgba(245, 87, 108, 0.5);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(245, 87, 108, 0), 0 10px 20px rgba(245, 87, 108, 0.4);
            }
        }

        @media (max-width: 768px) {
            .scroll-top-btn {
                bottom: 20px;
                right: 20px;
                width: 45px;
                height: 45px;
                font-size: 1rem;
            }
        }

        /* Final Navbar Override */
        .navbar-custom {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            right: 0 !important;
            width: 100% !important;
            z-index: 9999 !important;
            background: transparent !important;
            padding: 0 !important;
            margin: 0 !important;
            border-radius: 0 !important;
            box-shadow: none !important;
            transition: all 0.3s ease !important;
        }

        .navbar-custom.scrolled {
            background: rgba(15, 23, 42, 0.6) !important;
            backdrop-filter: blur(10px) !important;
            -webkit-backdrop-filter: blur(10px) !important;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.16) !important;
        }

        .navbar-custom .navbar-inner {
            width: 100% !important;
            max-width: none !important;
            padding: 0 1rem !important;
            margin: 0 auto !important;
            display: flex !important;
            justify-content: space-between !important;
            align-items: center !important;
            gap: 8px !important;
        }

        .navbar-brand {
            border-radius: 0 !important;
            background: transparent !important;
            padding: 0 !important;
            margin: 0 !important;
            max-width: calc(100% - 100px) !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
            white-space: nowrap !important;
        }

        @media (max-width: 768px) {

            .navbar-custom,
            .navbar-custom.scrolled,
            .navbar-custom .navbar-inner {
                background: transparent !important;
                box-shadow: none !important;
                backdrop-filter: none !important;
                -webkit-backdrop-filter: none !important;
            }

            .navbar-brand {
                background: rgba(255, 255, 255, 0.18) !important;
                color: #ffffff !important;
                padding: 0.35rem 0.85rem !important;
                border-radius: 14px !important;
                margin: 0 !important;
                max-width: calc(100% - 110px) !important;
                overflow: hidden !important;
                text-overflow: ellipsis !important;
                white-space: nowrap !important;
                display: inline-block !important;
                backdrop-filter: blur(12px) !important;
                -webkit-backdrop-filter: blur(12px) !important;
            }

            .navbar-actions {
                gap: 8px !important;
            }

            .theme-toggle,
            .navbar-toggler {
                width: 34px !important;
                height: 34px !important;
                border-radius: 10px !important;
                padding: 0 !important;
                margin: 0 !important;
            }

            .theme-toggle {
                display: grid !important;
                place-items: center !important;
                background: rgba(255, 255, 255, 0.12) !important;
                border: 1px solid rgba(255, 255, 255, 0.18) !important;
            }

            .navbar-toggler {
                background: rgba(255, 255, 255, 0.14) !important;
                border: 1px solid rgba(255, 255, 255, 0.18) !important;
            }
        }

        .navbar-actions {
            gap: 8px !important;
        }

        .theme-toggle,
        .navbar-toggler {
            width: 34px !important;
            height: 34px !important;
            border-radius: 10px !important;
            padding: 0 !important;
            margin: 0 !important;
        }

        .theme-toggle {
            display: grid !important;
            place-items: center !important;
            background: rgba(255, 255, 255, 0.12) !important;
            border: 1px solid rgba(255, 255, 255, 0.18) !important;
        }

        .navbar-toggler {
            background: rgba(255, 255, 255, 0.14) !important;
            border: 1px solid rgba(255, 255, 255, 0.18) !important;
            margin-top: 4px !important;
        }

        body {
            padding-top: 0 !important;
        }

        main {
            padding-top: 70px !important;
        }
    </style>
</head>

<body data-theme="light">

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-custom" id="mainNavbar">
        <div class="navbar-inner d-flex justify-content-between align-items-center w-100">
            <a class="navbar-brand fw-bold mb-0 text-truncate" href="#home">
                <span class="brand-initial">S</span>
                <span class="brand-name">andipan <span class="brand-lastname">Bhunia</span></span>
            </a>

            <div class="navbar-actions d-flex align-items-center gap-2 flex-nowrap">
                <div class="theme-toggle" onclick="toggleTheme()" title="Toggle Dark/Light Mode">
                    <i class="fas fa-sun theme-icon-light"></i>
                    <i class="fas fa-moon theme-icon-dark"></i>
                </div>

                <button class="navbar-toggler" type="button" onclick="toggleMobileMenu()"
                    aria-label="Toggle navigation">
                    <div class="hamburger-menu">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </button>
            </div>

            <!-- Desktop Navigation -->
            <div class="collapse navbar-collapse order-lg-2 d-none d-lg-flex justify-content-center" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link text-white" href="#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="#about">About</a>
                    </li>
                    @if($projects->count() > 0)
                        <li class="nav-item">
                            <a class="nav-link text-white" href="#projects">Projects</a>
                        </li>
                    @endif
                    @if($upcomingProjects->count() > 0)
                        <li class="nav-item">
                            <a class="nav-link text-white" href="#upcoming">In the Lab</a>
                        </li>
                    @endif
                    @if($skills->count() > 0)
                        <li class="nav-item">
                            <a class="nav-link text-white" href="#skills">Skills</a>
                        </li>
                    @endif
                    @if($qaAchievements->count() > 0)
                        <li class="nav-item">
                            <a class="nav-link text-white" href="#achievements">Achievements</a>
                        </li>
                    @endif
                    <li class="nav-item">
                        <a class="nav-link text-white" href="#contact">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <!-- Mobile Menu Overlay -->
    <div class="mobile-menu-overlay" id="mobileMenuOverlay">

        <!-- Mobile Menu Header -->
        <div class="mobile-menu-header-bar">
            <div class="mobile-menu-brand">
                <span class="brand-initial">S</span><span class="brand-name">Sandipan Bhunia</span>
            </div>
            <button class="mobile-menu-close" onclick="toggleMobileMenu()">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <nav class="mobile-nav-menu">
            <div class="mobile-menu-title">Navigation Menu</div>

            <a href="#home" class="mobile-nav-link" onclick="closeMobileMenu()">
                <i class="fas fa-home"></i>
                <span class="nav-text">Home</span>
                <i class="fas fa-chevron-right nav-arrow"></i>
            </a>
            <a href="#about" class="mobile-nav-link" onclick="closeMobileMenu()">
                <i class="fas fa-user"></i>
                <span class="nav-text">About Me</span>
                <i class="fas fa-chevron-right nav-arrow"></i>
            </a>
            @if($projects->count() > 0)
                <a href="#projects" class="mobile-nav-link" onclick="closeMobileMenu()">
                    <i class="fas fa-code"></i>
                    <span class="nav-text">Projects</span>
                    <i class="fas fa-chevron-right nav-arrow"></i>
                </a>
            @endif
            @if($upcomingProjects->count() > 0)
                <a href="#upcoming" class="mobile-nav-link" onclick="closeMobileMenu()">
                    <i class="fas fa-flask"></i>
                    <span class="nav-text">In the Lab</span>
                    <i class="fas fa-chevron-right nav-arrow"></i>
                </a>
            @endif
            @if($skills->count() > 0)
                <a href="#skills" class="mobile-nav-link" onclick="closeMobileMenu()">
                    <i class="fas fa-cogs"></i>
                    <span class="nav-text">Skills</span>
                    <i class="fas fa-chevron-right nav-arrow"></i>
                </a>
            @endif
            @if($qaAchievements->count() > 0)
                <a href="#achievements" class="mobile-nav-link" onclick="closeMobileMenu()">
                    <i class="fas fa-trophy"></i>
                    <span class="nav-text">Achievements</span>
                    <i class="fas fa-chevron-right nav-arrow"></i>
                </a>
            @endif
            <a href="#contact" class="mobile-nav-link" onclick="closeMobileMenu()">
                <i class="fas fa-envelope"></i>
                <span class="nav-text">Contact</span>
                <i class="fas fa-chevron-right nav-arrow"></i>
            </a>

            <!-- CV Download in Mobile Menu - ENHANCED -->
            @if(isset($publicCvs) && $publicCvs->count() > 0)
                @foreach($publicCvs as $cv)
                    <a href="{{ $cv->download_url }}" class="mobile-cv-download" target="_blank" onclick="closeMobileMenu()">
                        <i class="fas fa-download"></i>
                        <span>{{ $cv->label }}</span>
                        <i class="fas fa-external-link-alt"></i>
                    </a>
                @endforeach
            @endif
        </nav>
    </div>

    <!-- CV Viewer Modal -->
    <div class="cv-modal" id="cvModal">
        <div class="cv-modal-content">
            <div class="cv-modal-header">
                <h3 class="cv-modal-title" id="cvModalTitle">CV Viewer</h3>
                <button class="cv-modal-close" onclick="closeCVModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <div class="cv-viewer-wrapper">
                <!-- iframe works for both local PDFs and Google Drive /preview URLs -->
                <iframe id="cvViewer" class="cv-viewer" src="" frameborder="0" allowfullscreen
                    style="width:100%;height:100%;border:none;"></iframe>
                <!-- Helper strip shown below the PDF viewer -->
                <div class="cv-fallback" id="cvFallback">
                    <i class="fas fa-file-pdf"></i>
                    <h5 id="cvFallbackTitle">Loading CV...</h5>
                    <p id="cvFallbackMsg">If the preview doesn't appear, use the button below.</p>
                    <button type="button" id="cvFallbackOpen" onclick="openCVFallback()"
                        style="display:inline-flex;align-items:center;gap:0.4rem;background:#3b82f6;color:#fff;border:none;border-radius:8px;padding:7px 16px;font-weight:600;font-size:0.85rem;cursor:pointer;transition:background 0.2s;">
                        <i class="fas fa-external-link-alt"></i> Open CV in New Tab
                    </button>
                </div>
            </div>

            <div class="cv-modal-actions">
                <a href="#" class="cv-action-btn cv-download-btn" id="cvDownloadBtn" target="_blank">
                    <i class="fas fa-download"></i>
                    Download CV
                </a>
                <button class="cv-action-btn cv-fullscreen-btn" onclick="openCVFullscreen(); return false;"
                    type="button" title="Open CV in New Tab">
                    <i class="fas fa-expand"></i>
                    Open in New Tab
                </button>
            </div>
        </div>
    </div>

    <!-- Scroll to Top Button -->
    <button id="scrollTopBtn" onclick="scrollToTop()" class="scroll-top-btn" title="Go to top">
        <i class="fas fa-chevron-up"></i>
    </button>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="py-5 mt-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="mb-4">
                        <h5 class="fw-bold mb-3">
                            <span style="color: var(--primary-color);">S</span>andipan Bhunia
                        </h5>
                        <p class="footer-text mb-4">Full Stack Developer & QA Engineer passionate about creating
                            innovative web solutions and ensuring quality through comprehensive testing.</p>

                        <!-- Social Links -->
                        <div class="d-flex gap-3 mb-3">
                            <a href="{{ $settings['github'] ?? '#' }}" class="footer-link hover-primary" target="_blank"
                                title="GitHub">
                                <i class="fab fa-github fa-lg"></i>
                            </a>
                            <a href="{{ $settings['linkedin'] ?? '#' }}" class="footer-link hover-primary"
                                target="_blank" title="LinkedIn">
                                <i class="fab fa-linkedin fa-lg"></i>
                            </a>
                            <a href="mailto:{{ $settings['email'] ?? 'sandipanbhunia18@gmail.com' }}"
                                class="footer-link hover-primary" title="Email">
                                <i class="fas fa-envelope fa-lg"></i>
                            </a>
                            <a href="tel:{{ $settings['phone'] ?? '+918972966158' }}" class="footer-link hover-primary"
                                title="Phone">
                                <i class="fas fa-phone fa-lg"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-2 col-md-6">
                    <h6 class="fw-bold mb-3">Quick Links</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#home" class="footer-link text-decoration-none hover-primary">Home</a>
                        </li>
                        <li class="mb-2"><a href="#about"
                                class="footer-link text-decoration-none hover-primary">About</a></li>
                        <li class="mb-2"><a href="#projects"
                                class="footer-link text-decoration-none hover-primary">Projects</a></li>
                        <li class="mb-2"><a href="#skills"
                                class="footer-link text-decoration-none hover-primary">Skills</a></li>
                        <li class="mb-2"><a href="#achievements"
                                class="footer-link text-decoration-none hover-primary">Achievements</a></li>
                        <li class="mb-2"><a href="#contact"
                                class="footer-link text-decoration-none hover-primary">Contact</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h6 class="fw-bold mb-3">Services</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><span class="footer-text">Web Development</span></li>
                        <li class="mb-2"><span class="footer-text">Laravel Applications</span></li>
                        <li class="mb-2"><span class="footer-text">Quality Assurance</span></li>
                        <li class="mb-2"><span class="footer-text">Database Design</span></li>
                        <li class="mb-2"><span class="footer-text">API Development</span></li>
                        <li class="mb-2"><span class="footer-text">Testing & Debugging</span></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h6 class="fw-bold mb-3">Contact Info</h6>
                    <div class="contact-info">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-envelope text-primary me-2"></i>
                            <a href="mailto:{{ $settings['email'] ?? 'sandipanbhunia18@gmail.com' }}"
                                class="footer-link text-decoration-none"
                                onclick="return confirmNavigation(event, 'Open your email app?')">
                                <small class="footer-text">{{ $settings['email'] ?? 'sandipanbhunia18@gmail.com'
                                    }}</small>
                            </a>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-phone text-primary me-2"></i>
                            <a href="tel:{{ $settings['phone'] ?? '+918972966158' }}"
                                class="footer-link text-decoration-none"
                                onclick="return confirmNavigation(event, 'Open dialer to call?')">
                                <small class="footer-text">{{ $settings['phone'] ?? '+91 8972966158' }}</small>
                            </a>
                        </div>
                        <div class="d-flex align-items-start mb-3">
                            <i class="fas fa-map-marker-alt text-primary me-2 mt-1"></i>
                            <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($settings['location'] ?? 'Chaltatalya, Khejuri, Purba Medinipur, 721431, West Bengal, India') }}"
                                target="_blank" rel="noopener noreferrer" class="footer-link text-decoration-none"
                                onclick="return confirmNavigation(event, 'Open location in maps?')">
                                <small
                                    class="footer-text">{{ $settings['location'] ?? 'Chaltatalya, Khejuri, Purba Medinipur, 721431, West Bengal, India' }}</small>
                            </a>
                        </div>

                        <!-- Education Badge -->
                        <div class="mt-3">
                            <span class="badge bg-primary">BCA Student (2023-2026)</span>
                            <span class="badge bg-secondary ms-1">MAKAUT</span>
                        </div>
                    </div>
                </div>
            </div>

            <hr class="my-4 footer-divider">

            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0 footer-text">
                        &copy; {{ date('Y') }} Sandipan Bhunia. All rights reserved.
                    </p>
                </div>
                <div class="col-md-6 text-md-end">
                    <small class="footer-text">
                        Built with <i class="fas fa-heart text-danger"></i> using Laravel & Bootstrap
                    </small>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Simple Custom JavaScript -->
    <script>
        // ── Debug logger: silenced in production ──────────────────────────
        const _dbgOn = {{ app()->environment('production') ? 'false' : 'true' }};
        const dbg = _dbgOn ? console.log.bind(console) : () => { };
        const dbgErr = _dbgOn ? console.error.bind(console) : () => { };
        const dbgWarn = _dbgOn ? console.warn.bind(console) : () => { };

        // Theme Toggle - Default to DARK mode for first-time visitors
        let isDarkMode = localStorage.getItem('darkMode') !== null
            ? localStorage.getItem('darkMode') === 'true'
            : true; // Default: dark mode

        function toggleTheme() {
            isDarkMode = !isDarkMode;
            localStorage.setItem('darkMode', isDarkMode);
            document.body.classList.toggle('dark-mode', isDarkMode);
            document.body.dataset.theme = isDarkMode ? 'dark' : 'light';
        }

        // Initialize theme
        if (localStorage.getItem('darkMode') === null) {
            localStorage.setItem('darkMode', 'true');
            isDarkMode = true;
        }
        document.body.classList.toggle('dark-mode', isDarkMode);
        document.body.dataset.theme = isDarkMode ? 'dark' : 'light';

        // Navbar scroll effect with proper class and fixed padding
        window.addEventListener('scroll', function () {
            const navbar = document.getElementById('mainNavbar');
            if (navbar) {
                if (window.scrollY > 50) {
                    navbar.classList.add('scrolled');
                } else {
                    navbar.classList.remove('scrolled');
                }
            }
        });

        // Mobile Menu Functions - FIXED OVERLAP ISSUES
        let mobileMenuOpen = false;

        function toggleMobileMenu() {
            const overlay = document.getElementById('mobileMenuOverlay');
            const toggler = document.querySelector('.navbar-toggler');

            mobileMenuOpen = !mobileMenuOpen;

            if (mobileMenuOpen) {
                overlay.classList.add('active');
                toggler.classList.add('menu-open');
                document.body.classList.add('menu-open');
                document.body.style.overflow = 'hidden';
                document.body.style.position = 'fixed';
                document.body.style.width = '100%';
                document.body.style.height = '100%';
                // Force highest z-index
                overlay.style.zIndex = '2147483647';
            } else {
                overlay.classList.remove('active');
                toggler.classList.remove('menu-open');
                document.body.classList.remove('menu-open');
                document.body.style.overflow = '';
                document.body.style.position = '';
                document.body.style.width = '';
                document.body.style.height = '';
            }
        }

        function closeMobileMenu() {
            const overlay = document.getElementById('mobileMenuOverlay');
            const toggler = document.querySelector('.navbar-toggler');

            mobileMenuOpen = false;
            overlay.classList.remove('active');
            toggler.classList.remove('menu-open');
            document.body.classList.remove('menu-open');
            document.body.style.overflow = '';
            document.body.style.position = '';
            document.body.style.width = '';
            document.body.style.height = '';
        }

        // Close mobile menu on escape key
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && mobileMenuOpen) {
                closeMobileMenu();
            }
        });

        // Close mobile menu when clicking outside (on overlay background)
        document.getElementById('mobileMenuOverlay').addEventListener('click', function (e) {
            if (e.target === this) {
                closeMobileMenu();
            }
        });

        // CV Viewer Functions
        let currentCVUrl = '';       // raw direct PDF URL
        let currentDownloadUrl = '';

        // Opens the CV in a new tab — used by both the fallback button and openCVFullscreen()
        function openCVFallback() {
            const url = currentCVUrl
                || (document.getElementById('cvDownloadBtn') || {}).href
                || '';
            if (url && url !== '#') {
                window.open(url, '_blank', 'noopener,noreferrer');
            } else {
                showNotification('CV URL is not ready yet. Please try again in a moment.', 'error');
            }
        }

        function viewCV(cvId, cvLabel, cvEmbedUrl, cvDownloadUrl) {
            dbg('viewCV called:', { cvId, cvLabel, cvEmbedUrl, cvDownloadUrl });

            const modal = document.getElementById('cvModal');
            const title = document.getElementById('cvModalTitle');
            const viewer = document.getElementById('cvViewer');
            const fallback = document.getElementById('cvFallback');
            const fallbackBtn = document.getElementById('cvFallbackOpen');
            const fallbackTitle = document.getElementById('cvFallbackTitle');
            const fallbackMsg = document.getElementById('cvFallbackMsg');
            const downloadBtn = document.getElementById('cvDownloadBtn');

            // Check if modal elements exist
            if (!modal) {
                dbgErr('CV Modal not found in DOM');
                alert('CV viewer is not available. Please try downloading the CV directly.');
                return;
            }

            // cvEmbedUrl is the complete URL — either a Google Drive /preview URL
            // or an absolute local route. No need to prefix with window.location.origin.
            currentCVUrl = cvEmbedUrl;
            currentDownloadUrl = cvDownloadUrl || (window.location.origin + '/cv/download/' + cvId);

            dbg('CV URLs:', { currentCVUrl, currentDownloadUrl });

            // Update modal content
            if (title) title.textContent = cvLabel;
            if (downloadBtn) downloadBtn.href = currentDownloadUrl;

            // Also set the main "Open in New Tab" button
            const mainFullscreenBtn = document.querySelector('.cv-fullscreen-btn');
            if (mainFullscreenBtn) {
                mainFullscreenBtn.setAttribute('data-url', currentCVUrl);
                dbg('Fullscreen btn URL set:', currentCVUrl);
            }

            // Reset fallback text to "loading" state
            if (fallbackTitle) fallbackTitle.textContent = 'Loading CV...';
            if (fallbackMsg) fallbackMsg.textContent = 'If the preview doesn\'t appear, use the button below.';
            if (fallback) fallback.style.display = 'flex';

            // Load directly into <embed> — browsers handle PDF natively
            if (viewer) {
                viewer.setAttribute('src', currentCVUrl);
                dbg('CV viewer src:', currentCVUrl);
            }

            // After a short delay, check if the embed has rendered
            setTimeout(() => {
                if (fallbackTitle) fallbackTitle.textContent = 'Trouble viewing?';
                if (fallbackMsg) fallbackMsg.textContent = 'Open in a new tab for the best experience.';
                dbg('CV fallback text updated');
            }, 2500);

            // Show modal
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
            dbg('CV modal opened');

            // Add event listener to the main fullscreen button as backup
            const fullscreenBtn = document.querySelector('.cv-fullscreen-btn');
            if (fullscreenBtn) {
                fullscreenBtn.removeEventListener('click', handleFullscreenClick);
                fullscreenBtn.addEventListener('click', handleFullscreenClick);
                dbg('Fullscreen btn listener attached');
            }
        }

        // Separate function to handle fullscreen button clicks
        function handleFullscreenClick(event) {
            event.preventDefault();
            event.stopPropagation();
            dbg('Fullscreen btn clicked');
            openCVFullscreen();
        }

        function closeCVModal() {
            const modal = document.getElementById('cvModal');
            const viewer = document.getElementById('cvViewer');
            modal.classList.remove('active');
            // Remove src to stop the PDF rendering process
            viewer.setAttribute('src', '');
            document.body.style.overflow = '';
        }

        // Opens the raw PDF URL in a new browser tab
        function openCVFullscreen() {
            dbg('openCVFullscreen called — currentCVUrl:', currentCVUrl);

            // Visual feedback - briefly change button text
            const mainBtn = document.querySelector('.cv-fullscreen-btn');
            if (mainBtn) {
                const originalText = mainBtn.innerHTML;
                mainBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Opening...';
                setTimeout(() => {
                    mainBtn.innerHTML = originalText;
                }, 1500);
            }

            if (currentCVUrl) {
                dbg('Opening CV in new tab:', currentCVUrl);
                try {
                    const newWindow = window.open(currentCVUrl, '_blank', 'noopener,noreferrer');
                    if (!newWindow || newWindow.closed || typeof newWindow.closed == 'undefined') {
                        dbgErr('Popup blocked or failed to open');
                        if (typeof showNotification === 'function') {
                            showNotification('Popup blocked! Please allow popups for this site or try the fallback button below.', 'warning');
                        } else {
                            alert('Popup blocked! Please allow popups for this site and try again.');
                        }
                        const fallbackBtn = document.getElementById('cvFallbackOpen');
                        if (fallbackBtn && fallbackBtn.href) {
                            dbg('Using fallback btn as alternative');
                            window.location.href = fallbackBtn.href;
                        }
                    } else {
                        dbg('New tab opened successfully');
                        if (typeof showNotification === 'function') {
                            showNotification('CV opened in new tab successfully!', 'success');
                        }
                    }
                } catch (error) {
                    dbgErr('Error opening new tab:', error);
                    if (typeof showNotification === 'function') {
                        showNotification('Error opening CV. Please try the download button instead.', 'error');
                    } else {
                        alert('Error opening CV. Please try the download button instead.');
                    }
                }
            } else {
                dbgWarn('currentCVUrl not set, trying fallbacks');

                const mainBtn = document.querySelector('.cv-fullscreen-btn');
                if (mainBtn && mainBtn.getAttribute('data-url')) {
                    const dataUrl = mainBtn.getAttribute('data-url');
                    dbg('Using btn data-url:', dataUrl);
                    try { window.open(dataUrl, '_blank', 'noopener,noreferrer'); return; }
                    catch (error) { dbgErr('data-url fallback error:', error); }
                }

                const fallbackBtn = document.getElementById('cvFallbackOpen');
                if (fallbackBtn && fallbackBtn.href && fallbackBtn.href !== '#') {
                    dbg('Using fallback btn URL:', fallbackBtn.href);
                    try { window.open(fallbackBtn.href, '_blank', 'noopener,noreferrer'); return; }
                    catch (error) { dbgErr('fallback btn error:', error); }
                }

                const downloadBtn = document.getElementById('cvDownloadBtn');
                if (downloadBtn && downloadBtn.href) {
                    const viewUrl = downloadBtn.href.replace('/download/', '/view/');
                    dbg('Using converted download URL:', viewUrl);
                    try { window.open(viewUrl, '_blank', 'noopener,noreferrer'); return; }
                    catch (error) { dbgErr('converted URL error:', error); }
                }

                dbgErr('No CV URL available');
                showNotification('The CV is currently not available for viewing. Please try downloading it instead.', 'error');
            }
        }

        // ── Profile Photo helpers (called from home.blade.php) ──────────
        function handleProfilePhotoLoad(img) {
            dbg('Profile photo loaded:', img.src);
            img.style.opacity = '1';
            const loader = document.getElementById('profilePhotoLoader');
            if (loader) loader.style.display = 'none';
        }

        function handleProfilePhotoError(img) {
            dbg('Profile photo failed, falling back to default:', img.src);
            img.onerror = null;
            img.src = '{{ asset('images/default-avatar.svg') }}';
            img.style.opacity = '1';
            const loader = document.getElementById('profilePhotoLoader');
            if (loader) loader.style.display = 'none';
        }

        // Additional profile photo initialization
        document.addEventListener('DOMContentLoaded', function () {
            const profilePhoto = document.getElementById('profilePhoto');
            const loader = document.getElementById('profilePhotoLoader');

            if (profilePhoto && loader) {
                dbg('Profile photo init — src:', profilePhoto.src);

                if (profilePhoto.complete && profilePhoto.naturalHeight !== 0) {
                    dbg('Profile photo already cached');
                    handleProfilePhotoLoad(profilePhoto);
                } else {
                    dbg('Profile photo loading...');
                    setTimeout(function () {
                        if (loader && loader.style.display !== 'none') {
                            if (profilePhoto.complete && profilePhoto.naturalHeight !== 0) {
                                dbg('Profile photo loaded (onload missed)');
                                handleProfilePhotoLoad(profilePhoto);
                            } else {
                                dbg('Profile photo timed out — using fallback');
                                handleProfilePhotoError(profilePhoto);
                            }
                        }
                    }, 5000);
                }
            }
        });
        // Close CV modal on escape key
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                const modal = document.getElementById('cvModal');
                if (modal.classList.contains('active')) {
                    closeCVModal();
                }
            }
        });

        // Close CV modal when clicking outside
        document.getElementById('cvModal').addEventListener('click', function (e) {
            if (e.target === this) {
                closeCVModal();
            }
        });

        // Mobile menu: auto-close when a nav link is clicked on mobile - REMOVED BOOTSTRAP DEPENDENCY
        document.addEventListener('DOMContentLoaded', function () {
            // No longer needed since we're using custom mobile menu
        });

        // Smooth scrolling with proper offset - COMPACT
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                const href = this.getAttribute('href');
                // Only intercept pure in-page anchors like #home, #about etc.
                // Do NOT intercept links whose href was dynamically changed to a full URL.
                if (!href || href === '#' || href.indexOf('://') !== -1 || href.indexOf('//') === 0) return;
                const target = document.querySelector(href);
                if (target) {
                    e.preventDefault();
                    const navbarHeight = 70;
                    const targetPosition = target.offsetTop - navbarHeight - 20;
                    window.scrollTo({
                        top: targetPosition,
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Advanced scroll animations and navbar state
        function animateOnScroll() {
            var navbar = document.querySelector('.navbar-custom');
            var scrollTopBtn = document.getElementById('scrollTopBtn');
            var scrollPosition = window.scrollY;

            // Handle Navbar Scrolled State
            if (scrollPosition > 50) {
                if (navbar) navbar.classList.add('scrolled');
            } else {
                if (navbar) navbar.classList.remove('scrolled');
            }

            // Handle Scroll Top Button visibility
            if (scrollPosition > 150) {
                if (scrollTopBtn) scrollTopBtn.classList.add('visible');
            } else {
                if (scrollTopBtn) scrollTopBtn.classList.remove('visible');
            }

            const elements = document.querySelectorAll('.handmade-card, .section-animate');
            elements.forEach(element => {
                const elementTop = element.getBoundingClientRect().top;
                const elementVisible = 150;

                if (elementTop < window.innerHeight - elementVisible) {
                    element.classList.add('animate-fadeInUp', 'visible');
                }
            });
        }

        // Intersection Observer for better performance
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-fadeInUp', 'visible');
                }
            });
        }, observerOptions);

        // Observe elements for animation
        document.addEventListener('DOMContentLoaded', function () {
            const elementsToAnimate = document.querySelectorAll('.handmade-card, .section-animate');
            elementsToAnimate.forEach(el => observer.observe(el));

            // Add staggered animation delays
            document.querySelectorAll('.handmade-card').forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
            });
        });

        window.addEventListener('scroll', animateOnScroll);

        // Scroll To Top Function
        function scrollToTop() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }

        // Confirm external actions for email, phone, and location links
        function confirmNavigation(event, message) {
            if (!confirm(message)) {
                event.preventDefault();
                return false;
            }
            return true;
        }

        // Contact form handler - ENHANCED ERROR HANDLING
        function handleContact(event) {
            event.preventDefault();
            dbg('Contact form submitted');

            const form = event.target;
            const formData = new FormData(form);
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;

            const name = formData.get('name');
            const email = formData.get('email');
            const subject = formData.get('subject');
            const message = formData.get('message');

            dbg('Contact form data:', { name, email, subject });

            if (!name || !email || !subject || !message) {
                showNotification('Please fill in all required fields.', 'error');
                return;
            }

            // Show loading state
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Sending...';
            submitBtn.disabled = true;

            fetch('/contact', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
                .then(async response => {
                    dbg('Contact response status:', response.status);
                    const data = await response.json();
                    dbg('Contact response data:', data);

                    if (!response.ok) {
                        if (data.errors) {
                            // Validation errors
                            const errorMessages = Object.values(data.errors).flat().join('\n');
                            throw new Error('Please fix the following errors:\n' + errorMessages);
                        }
                        const message = data.message || 'Please check your form and try again.';
                        throw new Error(message);
                    }
                    return data;
                })
                .then(data => {
                    if (data.success) {
                        showNotification('Message sent successfully! Thank you for reaching out.', 'success');
                        form.reset();
                    } else {
                        throw new Error(data.message || 'Unable to send message.');
                    }
                })
                .catch(error => {
                    dbgErr('Contact form error:', error);
                    showNotification(error.message || 'Failed to send message. Please try again or contact directly via email.', 'error');
                })
                .finally(() => {
                    // Reset button state
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                });
        }

        // Notification system
        function showNotification(message, type = 'info') {
            // Remove existing notifications
            const existingNotifications = document.querySelectorAll('.notification');
            existingNotifications.forEach(n => n.remove());

            const notification = document.createElement('div');
            notification.className = `notification notification-${type}`;
            notification.innerHTML = `
                <div class="notification-content">
                    <i class="fas ${type === 'success' ? 'fa-check-circle' : type === 'error' ? 'fa-exclamation-circle' : 'fa-info-circle'} me-2"></i>
                    <span>${message.replace(/\n/g, '<br>')}</span>
                    <button class="notification-close" onclick="this.parentElement.parentElement.remove()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            `;

            document.body.appendChild(notification);

            // Auto remove after 8 seconds
            setTimeout(() => {
                if (notification.parentElement) {
                    notification.remove();
                }
            }, 8000);
        }

        // Initialize on DOMContentLoaded
        document.addEventListener('DOMContentLoaded', function () {
            // Initialize animations
            animateOnScroll();

            // Animate skill progress bars with intersection observer
            const skillProgressObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const progressFill = entry.target.querySelector('.skill-progress-fill');
                        if (progressFill) {
                            const width = progressFill.getAttribute('data-width');
                            setTimeout(() => {
                                progressFill.style.width = width + '%';
                            }, 200);
                        }
                    }
                });
            }, { threshold: 0.5 });

            // Observe all skill cards
            document.querySelectorAll('.skill-card').forEach(card => {
                skillProgressObserver.observe(card);
            });

            // Add staggered animation delays for skill cards
            document.querySelectorAll('.skill-card').forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
            });

            // Mobile touch toggle for skill card flip
            // On touch devices :hover doesn't persist, so we use a .flipped class
            const isTouchDevice = () => window.matchMedia('(hover: none)').matches || 'ontouchstart' in window;

            document.querySelectorAll('.skill-card').forEach(card => {
                card.addEventListener('click', function (e) {
                    if (!isTouchDevice()) return; // desktop uses CSS :hover

                    const isFlipped = this.classList.contains('flipped');

                    // Un-flip all other cards first
                    document.querySelectorAll('.skill-card.flipped').forEach(c => {
                        if (c !== this) c.classList.remove('flipped');
                    });

                    // Toggle this card
                    this.classList.toggle('flipped', !isFlipped);
                });
            });

            // Tap outside to unflip all cards
            document.addEventListener('click', function (e) {
                if (!isTouchDevice()) return;
                if (!e.target.closest('.skill-card')) {
                    document.querySelectorAll('.skill-card.flipped').forEach(c => c.classList.remove('flipped'));
                }
            });
        });
    </script>

    <style>
        /* Custom Notifications */
        .notification {
            position: fixed;
            bottom: 20px;
            right: 20px;
            padding: 15px 20px;
            border-radius: 8px;
            background: #fff;
            color: #333;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            z-index: 10000;
            animation: slideInRight 0.3s ease-out;
            max-width: 350px;
        }

        .notification-content {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
        }

        .notification-success {
            background-color: var(--success-color, #10b981);
            color: #fff;
        }

        .notification-error {
            background-color: var(--danger-color, #ef4444);
            color: #fff;
        }

        .notification-info {
            background-color: var(--primary-color, #6366f1);
            color: #fff;
        }

        .notification-close {
            background: none;
            border: none;
            color: inherit;
            cursor: pointer;
            opacity: 0.8;
            margin-left: auto;
        }

        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
    </style>
    @stack('scripts')
</body>

</html>