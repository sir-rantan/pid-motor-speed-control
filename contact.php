<?php
// contact.php
session_start();
require_once 'includes/config.php';

$host = 'localhost';
$dbname = 'bbnfquiu_nuesaadusctech_db';
$username = 'bbnfquiu_rantan';
$password = 'Abbati2020';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Fails silently for the user
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="description" content="Contact NUESA ADUSTECH - Get in touch with the Nigerian Universities Engineering Students' Association at ADUSTECH Wudil.">
    <title>Contact - NUESA ADUSTECH CHAPTER</title>
    <link rel="icon" type="image/x-icon" href="https://uploads.onecompiler.io/43su78skb/43x8hh5cp/nuesa.png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <meta name="theme-color" content="#FF8C00">

    <style>
        /* ============================================================
           NUESA ADUSTECH — Contact (Modern)
           ============================================================ */

        :root {
            --primary: #FF8C00;
            --primary-hover: #E67E00;
            --primary-soft: #FFF4E5;
            --secondary: #228B22;
            --secondary-soft: #E8F5E8;
            --accent: #FF4500;
            --danger: #E53E3E;

            --bg: #FAFAF8;
            --surface: #FFFFFF;
            --surface-2: #F5F5F2;
            --line: #ECECE8;
            --line-soft: #F2F2EE;
            --ink: #0F1419;
            --ink-2: #3F4750;
            --ink-3: #6B7280;
            --ink-4: #9CA3AF;

            --radius-sm: 10px;
            --radius: 16px;
            --radius-lg: 20px;
            --radius-xl: 28px;
            --radius-full: 999px;

            --shadow-sm: 0 1px 2px rgba(15,20,25,.04);
            --shadow: 0 4px 24px rgba(15,20,25,.06);
            --shadow-lg: 0 12px 40px rgba(15,20,25,.10);

            --font-display: 'Sora', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            --font-body: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;

            --ease: cubic-bezier(.4,0,.2,1);
            --transition: 200ms var(--ease);

            --nav-h: 72px;
            --nav-h-mobile: 64px;
            --bottom-nav-h: 64px;
        }

        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        html { -webkit-text-size-adjust: 100%; scroll-behavior: smooth; overflow-x: clip; }

        body {
            font-family: var(--font-body);
            background: var(--bg);
            color: var(--ink);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            overflow-x: clip;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        img, svg { display: block; max-width: 100%; }
        button { font: inherit; cursor: pointer; border: none; background: none; }
        a { color: inherit; text-decoration: none; }
        a:focus-visible, button:focus-visible, input:focus-visible, select:focus-visible, textarea:focus-visible {
            outline: 2px solid var(--primary);
            outline-offset: 2px;
            border-radius: 4px;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: var(--font-display);
            font-weight: 700;
            line-height: 1.2;
            color: var(--ink);
            letter-spacing: -0.01em;
        }

        .container { width: 100%; max-width: 1200px; margin: 0 auto; padding: 0 20px; }
        .main-content-wrapper { flex: 1; }

        /* ---------- Buttons ---------- */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 24px;
            border-radius: var(--radius-full);
            font-weight: 600;
            font-size: 0.9rem;
            transition: transform var(--transition), background var(--transition), box-shadow var(--transition);
            white-space: nowrap;
        }
        .btn:active { transform: scale(0.97); }
        .btn-primary {
            background: var(--primary);
            color: #fff;
            box-shadow: 0 4px 14px rgba(255,140,0,.25);
        }
        .btn-primary:hover { background: var(--primary-hover); }
        .btn-secondary {
            background: var(--surface);
            color: var(--ink-2);
            border: 1px solid var(--line);
        }
        .btn-secondary:hover { background: var(--surface-2); color: var(--ink); }
        .btn-ghost {
            background: rgba(255,255,255,.12);
            color: #fff;
            border: 1px solid rgba(255,255,255,.3);
            backdrop-filter: blur(10px);
        }
        .btn-ghost:hover { background: rgba(255,255,255,.2); }

        /* ---------- Skip link ---------- */
        .skip-to-content {
            position: fixed;
            top: -200px; left: 0;
            padding: 12px 20px;
            background: var(--primary);
            color: #fff;
            z-index: 100000;
            border-radius: 0 0 8px 0;
            font-weight: 600;
            transition: top 150ms ease;
        }
        .skip-to-content:focus { top: 0; }

        /* ---------- Navbar ---------- */
        .navbar {
            position: fixed;
            inset: 0 0 auto 0;
            height: var(--nav-h);
            z-index: 1000;
            background: rgba(255,255,255,.72);
            backdrop-filter: saturate(180%) blur(20px);
            -webkit-backdrop-filter: saturate(180%) blur(20px);
            border-bottom: 1px solid rgba(15,20,25,.05);
            transition: background var(--transition), box-shadow var(--transition);
        }
        .navbar.scrolled { background: rgba(255,255,255,.92); box-shadow: var(--shadow-sm); }
        .navbar-inner { display: flex; align-items: center; justify-content: space-between; height: 100%; gap: 16px; }

        .logo { display: flex; align-items: center; gap: 10px; flex-shrink: 0; }
        .logo img { width: 44px; height: 44px; object-fit: contain; }
        .logo-text h1 { font-size: 0.95rem; font-weight: 700; color: var(--ink); line-height: 1.1; }
        .logo-text p { font-size: 0.7rem; color: var(--ink-3); font-weight: 500; }

        .nav-links ul { display: flex; align-items: center; gap: 4px; list-style: none; }
        .nav-links > ul > li > a {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 8px 12px; border-radius: var(--radius-full);
            font-size: 0.85rem; font-weight: 500; color: var(--ink-2);
            transition: background var(--transition), color var(--transition);
        }
        .nav-links > ul > li > a i { font-size: 0.8rem; }
        .nav-links > ul > li > a:hover { background: var(--surface-2); color: var(--ink); }
        .nav-links .active-link > a { color: var(--primary); background: var(--primary-soft); }

        .portal-btn { background: var(--ink) !important; color: #fff !important; }
        .portal-btn:hover { background: var(--primary) !important; }

        .has-dropdown { position: relative; }
        .dropdown-menu {
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            background: var(--surface);
            min-width: 280px;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-lg);
            padding: 8px;
            opacity: 0; visibility: hidden; transform: translateY(8px);
            transition: opacity var(--transition), transform var(--transition), visibility var(--transition);
            border: 1px solid var(--line);
            z-index: 100;
        }
        .has-dropdown:hover .dropdown-menu,
        .has-dropdown:focus-within .dropdown-menu {
            opacity: 1; visibility: visible; transform: translateY(0);
        }
        .portal-item {
            display: flex !important;
            align-items: center !important;
            gap: 12px;
            padding: 12px !important;
            border-radius: var(--radius-sm);
            color: var(--ink) !important;
            transition: background var(--transition) !important;
        }
        .portal-item:hover { background: var(--surface-2) !important; }
        .portal-icon {
            width: 40px; height: 40px;
            border-radius: var(--radius-sm);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            font-size: 1rem;
        }
        .icon-student { background: var(--secondary-soft); color: var(--secondary); }
        .icon-alumni { background: #FEF3C7; color: #D97706; }
        .portal-text { display: flex; flex-direction: column; text-align: left; gap: 2px; }
        .portal-text strong { font-size: 0.9rem; color: var(--ink); }
        .portal-text span { font-size: 0.75rem; color: var(--ink-3); font-weight: 400; }

        @media (max-width: 768px) {
            .navbar { height: var(--nav-h-mobile); }
            .nav-links { display: none !important; }
            .logo img { width: 38px; height: 38px; }
            .logo-text h1 { font-size: 0.85rem; }
            .logo-text p { font-size: 0.65rem; }
        }

        /* ---------- Bottom Nav ---------- */
        .bottom-nav {
            display: none;
            position: fixed;
            bottom: 0; left: 0; right: 0;
            height: var(--bottom-nav-h);
            padding: 6px 4px calc(6px + env(safe-area-inset-bottom, 0px));
            background: rgba(255,255,255,.94);
            backdrop-filter: saturate(180%) blur(20px);
            -webkit-backdrop-filter: saturate(180%) blur(20px);
            border-top: 1px solid var(--line);
            z-index: 900;
            justify-content: space-around;
            align-items: stretch;
        }
        .bottom-nav-item {
            flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center;
            gap: 3px; padding: 6px; border-radius: var(--radius-sm);
            color: var(--ink-3); font-size: 0.65rem; font-weight: 600; letter-spacing: 0.02em;
            transition: color var(--transition), background var(--transition);
        }
        .bottom-nav-item i { font-size: 1.1rem; }
        .bottom-nav-item.active, .bottom-nav-item:hover { color: var(--primary); }
        .bottom-nav-item.active { background: var(--primary-soft); }

        @media (max-width: 768px) {
            .bottom-nav { display: flex; }
            body { padding-bottom: calc(var(--bottom-nav-h) + env(safe-area-inset-bottom, 0px)); }
        }

        /* ---------- Bottom Sheet ---------- */
        .sheet-backdrop {
            position: fixed; inset: 0; background: rgba(15,20,25,.5);
            opacity: 0; visibility: hidden; transition: opacity var(--transition), visibility var(--transition);
            z-index: 1500; backdrop-filter: blur(2px);
        }
        .sheet-backdrop.active { opacity: 1; visibility: visible; }

        .bottom-sheet {
            position: fixed; left: 0; right: 0; bottom: 0;
            background: var(--surface);
            border-radius: var(--radius-xl) var(--radius-xl) 0 0;
            z-index: 2000;
            transform: translateY(100%);
            transition: transform 280ms var(--ease);
            max-height: 85vh; display: flex; flex-direction: column;
            padding-bottom: env(safe-area-inset-bottom, 0px);
            box-shadow: 0 -10px 40px rgba(15,20,25,.15);
        }
        .bottom-sheet.active { transform: translateY(0); }
        .sheet-handle {
            width: 40px; height: 4px; background: var(--line);
            border-radius: var(--radius-full); margin: 10px auto; flex-shrink: 0;
        }
        .sheet-body { padding: 8px 20px 24px; overflow-y: auto; -webkit-overflow-scrolling: touch; }
        .sheet-title { font-family: var(--font-display); font-size: 1.15rem; font-weight: 700; margin-bottom: 16px; }
        .sheet-links { display: flex; flex-direction: column; gap: 2px; }
        .sheet-link {
            display: flex; align-items: center; gap: 14px; padding: 12px;
            border-radius: var(--radius-sm); transition: background var(--transition);
        }
        .sheet-link:hover, .sheet-link:active { background: var(--surface-2); }
        .sheet-link-icon {
            width: 42px; height: 42px; border-radius: var(--radius-sm);
            background: var(--primary-soft); color: var(--primary);
            display: flex; align-items: center; justify-content: center;
            font-size: 1rem; flex-shrink: 0;
        }
        .sheet-link-text { display: flex; flex-direction: column; gap: 1px; }
        .sheet-link-text strong { font-size: 0.95rem; font-weight: 600; }
        .sheet-link-text small { font-size: 0.78rem; color: var(--ink-3); }

        /* ---------- Hero (slider) ---------- */
        .hero-section {
            position: relative;
            display: flex;
            align-items: center;
            min-height: 460px;
            padding: calc(var(--nav-h) + 60px) 0 60px;
            overflow: hidden;
            background: #1a1a1a;
        }
        .hero-slider { position: absolute; inset: 0; z-index: 0; }
        .slider-container { position: relative; width: 100%; height: 100%; }
        .slide {
            position: absolute; inset: 0;
            opacity: 0;
            transition: opacity 1.5s var(--ease);
            z-index: 1;
        }
        .slide.active { opacity: 1; z-index: 2; }
        .slide-image {
            position: absolute; inset: 0;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            filter: brightness(0.7);
        }
        .hero-overlay {
            position: absolute; inset: 0;
            background: linear-gradient(180deg, rgba(15,20,25,.5) 0%, rgba(15,20,25,.85) 100%);
            z-index: 1;
            pointer-events: none;
        }
        .slider-dots {
            position: absolute; bottom: 24px; left: 50%;
            transform: translateX(-50%);
            display: flex; gap: 8px; z-index: 5;
        }
        .dot {
            width: 8px; height: 8px; border-radius: 50%;
            background: rgba(255,255,255,.4);
            cursor: pointer;
            transition: all var(--transition);
        }
        .dot.active { background: var(--primary); width: 24px; border-radius: var(--radius-full); }

        .hero-content {
            position: relative;
            z-index: 3;
            color: #fff;
            max-width: 780px;
            text-align: center;
            margin: 0 auto;
        }
        .hero-eyebrow {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 6px 14px; background: rgba(255,255,255,.12);
            border: 1px solid rgba(255,255,255,.18); backdrop-filter: blur(10px);
            border-radius: var(--radius-full);
            font-size: 0.72rem; font-weight: 500; letter-spacing: 0.08em;
            text-transform: uppercase; color: rgba(255,255,255,.92);
            margin-bottom: 20px;
        }
        .hero-eyebrow-dot {
            width: 6px; height: 6px; border-radius: 50%; background: #4ADE80;
            box-shadow: 0 0 0 3px rgba(74,222,128,.25);
            animation: heroPulse 2s infinite;
        }
        @keyframes heroPulse {
            0%, 100% { box-shadow: 0 0 0 3px rgba(74,222,128,.25); }
            50% { box-shadow: 0 0 0 6px rgba(74,222,128,.12); }
        }
        .hero-title {
            font-size: clamp(2.5rem, 6vw, 4rem);
            color: #fff; margin-bottom: 16px; line-height: 1.05; letter-spacing: -0.02em;
        }
        .hero-description {
            font-size: clamp(1rem, 1.4vw, 1.15rem);
            color: rgba(255,255,255,.85);
            max-width: 560px;
            margin: 0 auto 32px;
        }
        .hero-cta {
            display: flex;
            gap: 12px;
            justify-content: center;
            flex-wrap: wrap;
        }

        @media (max-width: 768px) {
            .hero-section {
                min-height: 380px;
                padding: calc(var(--nav-h-mobile) + 40px) 0 40px;
            }
            .hero-title { font-size: clamp(1.9rem, 8vw, 2.75rem); }
            .hero-cta .btn { flex: 1 1 auto; min-width: 140px; }
        }

        /* ---------- Shared section ---------- */
        .section-title {
            font-size: clamp(1.75rem, 4vw, 2.5rem);
            text-align: center;
            margin-bottom: 12px;
            color: var(--ink);
        }
        .section-subtitle {
            text-align: center;
            color: var(--ink-3);
            font-size: 1rem;
            margin-bottom: 40px;
            max-width: 640px;
            margin-left: auto;
            margin-right: auto;
        }

        /* ---------- Quick Contact ---------- */
        .quick-contact-section { padding: 64px 0; background: var(--surface); }
        @media (max-width: 768px) { .quick-contact-section { padding: 48px 0; } }

        .quick-contact-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
        }
        @media (max-width: 768px) {
            .quick-contact-grid { grid-template-columns: repeat(2, 1fr); gap: 12px; }
        }
        @media (max-width: 480px) {
            .quick-contact-grid { grid-template-columns: 1fr; }
        }

        .quick-contact-item {
            background: var(--surface);
            border: 1px solid var(--line-soft);
            border-radius: var(--radius-lg);
            padding: 26px 20px;
            text-align: center;
            transition: transform var(--transition), box-shadow var(--transition), border-color var(--transition);
        }
        .quick-contact-item:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow);
            border-color: transparent;
        }
        .quick-contact-item .qc-icon {
            width: 56px; height: 56px;
            border-radius: var(--radius-lg);
            background: var(--primary-soft);
            color: var(--primary);
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 16px;
            font-size: 1.35rem;
        }
        .quick-contact-item h3 {
            font-size: 0.95rem;
            color: var(--ink);
            margin-bottom: 6px;
            font-weight: 700;
        }
        .quick-contact-item p {
            font-size: 0.85rem;
            color: var(--ink-3);
            word-break: break-word;
            line-height: 1.5;
        }

        /* ---------- Office Hours ---------- */
        .office-hours-section { padding: 64px 0; background: var(--bg); }
        @media (max-width: 768px) { .office-hours-section { padding: 48px 0; } }

        .hours-wrapper {
            display: grid;
            grid-template-columns: 380px 1fr;
            background: var(--surface);
            border-radius: var(--radius-xl);
            overflow: hidden;
            box-shadow: var(--shadow);
            border: 1px solid var(--line-soft);
            max-width: 1000px;
            margin: 0 auto;
        }
        @media (max-width: 900px) {
            .hours-wrapper { grid-template-columns: 1fr; }
        }

        .status-box {
            background: linear-gradient(135deg, #0B1115 0%, #16202A 100%);
            color: #fff;
            padding: 40px 32px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            position: relative;
            overflow: hidden;
            isolation: isolate;
        }
        .status-box::before {
            content: '';
            position: absolute;
            top: -40%; right: -20%;
            width: 80%; height: 180%;
            background: radial-gradient(circle, rgba(255,140,0,.25) 0%, transparent 60%);
            z-index: 0;
        }
        .status-box > * { position: relative; z-index: 1; }

        .status-indicator {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 8px 16px;
            background: rgba(255,255,255,.1);
            border: 1px solid rgba(255,255,255,.15);
            border-radius: var(--radius-full);
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            margin-bottom: 20px;
            backdrop-filter: blur(10px);
        }
        .pulse-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #22c55e;
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(34,197,94,.7); }
            70% { box-shadow: 0 0 0 10px rgba(34,197,94,0); }
            100% { box-shadow: 0 0 0 0 rgba(34,197,94,0); }
        }

        .status-box h3 {
            font-size: 1.15rem;
            color: #fff;
            margin-bottom: 6px;
        }
        .status-box > p {
            font-size: 0.82rem;
            color: rgba(255,255,255,.7);
        }
        .status-box .clock-icon {
            font-size: 2.5rem;
            color: var(--primary);
            margin-top: 24px;
            opacity: 0.85;
        }

        .schedule-list {
            padding: 36px 32px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        @media (max-width: 768px) {
            .schedule-list { padding: 24px 20px; }
        }

        .schedule-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 14px 0;
            border-bottom: 1px solid var(--line-soft);
            gap: 12px;
        }
        .schedule-item:last-child { border-bottom: none; }
        .schedule-item .day {
            font-weight: 600;
            color: var(--ink);
            font-size: 0.88rem;
        }
        .schedule-item .time {
            color: var(--ink-3);
            font-size: 0.85rem;
            font-weight: 500;
        }
        .schedule-item.closed { opacity: 0.7; }
        .schedule-item.closed .time { color: var(--ink-4); }
        .schedule-item.emergency {
            background: var(--primary-soft);
            padding: 14px;
            border-radius: var(--radius);
            margin-top: 12px;
            border: none;
        }
        .schedule-item.emergency .day { color: var(--primary); }
        .schedule-item.emergency .time { color: var(--primary); font-weight: 600; }

        /* ---------- Executive Contacts ---------- */
        .executives-section { padding: 64px 0; background: var(--surface); }
        @media (max-width: 768px) { .executives-section { padding: 48px 0; } }

        .contact-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
        }
        @media (max-width: 768px) {
            .contact-grid { grid-template-columns: 1fr; gap: 14px; }
        }

        .contact-info-card {
            background: var(--surface);
            border: 1px solid var(--line-soft);
            border-radius: var(--radius-lg);
            padding: 32px 24px;
            text-align: center;
            transition: transform var(--transition), box-shadow var(--transition), border-color var(--transition);
            display: flex;
            flex-direction: column;
        }
        .contact-info-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow);
            border-color: transparent;
        }
        .contact-icon {
            width: 64px; height: 64px;
            border-radius: var(--radius-lg);
            background: var(--primary-soft);
            color: var(--primary);
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 18px;
            font-size: 1.4rem;
            transition: transform var(--transition);
        }
        .contact-info-card:hover .contact-icon { transform: scale(1.08); }

        .contact-info-card h3 {
            font-size: 0.95rem;
            color: var(--ink);
            margin-bottom: 14px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }
        .contact-info-card > p {
            color: var(--ink-2);
            font-size: 0.85rem;
            margin-bottom: 6px;
            word-break: break-word;
        }
        .contact-info-card > p strong {
            color: var(--ink);
            font-weight: 700;
            font-size: 0.92rem;
        }
        .contact-info-card > p i {
            color: var(--primary);
            margin-right: 4px;
            font-size: 0.78rem;
        }
        .contact-actions {
            display: flex;
            justify-content: center;
            margin-top: auto;
            padding-top: 16px;
        }
        .contact-actions .btn {
            padding: 9px 18px;
            font-size: 0.8rem;
        }

        /* ---------- Emergency ---------- */
        .emergency-section {
            padding: 64px 0;
            background: linear-gradient(135deg, #DC2626 0%, #B91C1C 100%);
            color: #fff;
            position: relative;
            overflow: hidden;
            isolation: isolate;
        }
        .emergency-section::before {
            content: '';
            position: absolute;
            top: -50%; right: -20%;
            width: 80%; height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,.08) 0%, transparent 60%);
            z-index: 0;
        }
        .emergency-inner {
            position: relative;
            z-index: 1;
            text-align: center;
            max-width: 640px;
            margin: 0 auto;
        }
        .emergency-section h2 {
            font-size: clamp(1.5rem, 3vw, 2rem);
            color: #fff;
            margin-bottom: 12px;
        }
        .emergency-section > .container > .emergency-inner > p:first-of-type {
            color: rgba(255,255,255,.85);
            font-size: 0.92rem;
            margin-bottom: 24px;
        }
        .emergency-contacts {
            display: flex;
            justify-content: center;
            gap: 16px;
            flex-wrap: wrap;
        }
        .emergency-contact-item {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 20px;
            background: rgba(255,255,255,.15);
            border: 1px solid rgba(255,255,255,.2);
            border-radius: var(--radius-full);
            font-weight: 600;
            font-size: 0.88rem;
            backdrop-filter: blur(10px);
            transition: background var(--transition);
        }
        .emergency-contact-item:hover { background: rgba(255,255,255,.25); }
        .emergency-contact-item i { font-size: 0.85rem; }

        /* ---------- Contact Form ---------- */
        .contact-form-section { padding: 64px 0; background: var(--bg); }
        @media (max-width: 768px) { .contact-form-section { padding: 48px 0; } }

        .contact-form-inner {
            max-width: 720px;
            margin: 0 auto;
        }

        #contactForm {
            background: var(--surface);
            border: 1px solid var(--line-soft);
            border-radius: var(--radius-xl);
            padding: 40px;
            box-shadow: var(--shadow);
        }
        @media (max-width: 768px) {
            #contactForm { padding: 24px 20px; }
        }

        .form-group {
            margin-bottom: 20px;
            position: relative;
        }
        .form-group label {
            display: block;
            font-weight: 600;
            font-size: 0.82rem;
            color: var(--ink-2);
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 13px 16px;
            border: 1px solid var(--line);
            border-radius: var(--radius);
            font-family: var(--font-body);
            font-size: 0.92rem;
            color: var(--ink);
            background: var(--bg);
            transition: border-color var(--transition), box-shadow var(--transition), background var(--transition);
        }
        .form-group input::placeholder,
        .form-group textarea::placeholder { color: var(--ink-4); }
        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--primary);
            background: var(--surface);
            box-shadow: 0 0 0 4px rgba(255,140,0,.12);
        }
        .form-group textarea {
            resize: vertical;
            min-height: 130px;
        }
        .form-group select {
            appearance: none;
            -webkit-appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%236B7280' stroke-width='2'%3e%3cpolyline points='6 9 12 15 18 9'/%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 16px center;
            padding-right: 44px;
            cursor: pointer;
        }
        .form-group.error input,
        .form-group.error textarea,
        .form-group.error select {
            border-color: var(--danger);
        }
        .error-message {
            color: var(--danger);
            font-size: 0.78rem;
            margin-top: 6px;
            display: none;
        }
        .form-group.error .error-message { display: block; }

        #formSubmitBtn {
            width: 100%;
            padding: 14px 24px;
            font-size: 0.92rem;
        }
        #formSubmitBtn:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }

        /* ---------- Testimonials ---------- */
        .testimonials-section { padding: 64px 0; background: var(--surface); }
        @media (max-width: 768px) { .testimonials-section { padding: 48px 0; } }

        .testimonials-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            max-width: 900px;
            margin: 0 auto;
        }
        @media (max-width: 768px) {
            .testimonials-grid { grid-template-columns: 1fr; gap: 14px; }
        }

        .testimonial-card {
            background: var(--surface-2);
            border-radius: var(--radius-lg);
            padding: 26px 24px;
            position: relative;
            transition: transform var(--transition), box-shadow var(--transition);
        }
        .testimonial-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow);
        }
        .testimonial-card::before {
            content: "\201C";
            position: absolute;
            top: 8px; left: 20px;
            font-size: 3.5rem;
            color: var(--primary);
            opacity: 0.2;
            font-family: Georgia, serif;
            line-height: 1;
        }
        .testimonial-content {
            margin-bottom: 20px;
            position: relative;
            z-index: 1;
        }
        .testimonial-content p {
            color: var(--ink-2);
            font-size: 0.9rem;
            line-height: 1.6;
            font-style: italic;
        }
        .testimonial-author {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .testimonial-avatar {
            width: 42px; height: 42px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-hover) 100%);
            color: #fff;
            font-weight: 700;
            font-size: 0.8rem;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .testimonial-info h4 {
            font-size: 0.88rem;
            color: var(--ink);
            margin-bottom: 2px;
            font-weight: 700;
        }
        .testimonial-info p {
            color: var(--ink-3);
            font-size: 0.75rem;
        }

        /* ---------- Footer ---------- */
        .main-footer { background: var(--ink); color: #fff; padding-top: 56px; }
        .footer-content { display: grid; grid-template-columns: 2fr 1fr 2fr; gap: 40px; margin-bottom: 40px; }
        .logo-and-text-wrapper { display: flex; align-items: center; gap: 12px; margin-bottom: 16px; }
        .footer-logo img { width: 44px; height: 44px; border-radius: var(--radius-sm); }
        .footer-logo-text h3 { font-size: 1rem; color: #fff; margin-bottom: 2px; }
        .footer-logo-text p { font-size: 0.75rem; color: rgba(255,255,255,.6); margin: 0; }
        .footer-description { font-size: 0.85rem; color: rgba(255,255,255,.6); line-height: 1.6; max-width: 340px; }
        .footer-contact h4, .footer-menu h4, .footer-university h4 {
            font-size: 0.85rem; color: #fff; margin-bottom: 14px;
            text-transform: uppercase; letter-spacing: 0.08em; font-weight: 700;
        }
        .footer-contact p {
            display: flex; align-items: center; gap: 8px;
            font-size: 0.85rem; color: rgba(255,255,255,.65); margin-bottom: 8px;
        }
        .footer-contact i { color: var(--primary); width: 14px; }
        .footer-links { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; }
        .footer-menu ul, .footer-university ul { list-style: none; }
        .footer-menu li, .footer-university li { margin-bottom: 8px; }
        .footer-menu a, .footer-university a {
            color: rgba(255,255,255,.65); font-size: 0.85rem;
            transition: color var(--transition);
        }
        .footer-menu a:hover, .footer-university a:hover { color: var(--primary); }
        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,.08);
            padding: 20px 0; text-align: center;
            font-size: 0.8rem; color: rgba(255,255,255,.5);
        }
        .footer-bottom a { color: var(--primary); }
        @media (max-width: 768px) {
            .footer-content { grid-template-columns: 1fr; gap: 28px; }
            .footer-links { grid-template-columns: 1fr 1fr; }
        }

        /* ---------- Live Chat Widget ---------- */
        .live-chat-widget {
            position: fixed;
            bottom: calc(var(--bottom-nav-h) + 20px + env(safe-area-inset-bottom, 0px));
            right: 20px;
            z-index: 1000;
        }
        @media (min-width: 769px) { .live-chat-widget { bottom: 24px; right: 24px; } }

        .chat-toggle {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: var(--primary);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            box-shadow: 0 8px 24px rgba(255,140,0,.35);
            cursor: pointer;
            transition: transform var(--transition), background var(--transition);
        }
        .chat-toggle:hover {
            transform: translateY(-3px);
            background: var(--primary-hover);
        }

        .chat-container {
            position: absolute;
            bottom: 72px;
            right: 0;
            width: 350px;
            height: 500px;
            background: var(--surface);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-lg);
            display: none;
            flex-direction: column;
            overflow: hidden;
            border: 1px solid var(--line);
        }
        .chat-container.active { display: flex; }

        @media (max-width: 480px) {
            .chat-container {
                width: calc(100vw - 32px);
                right: 0;
                height: 70vh;
            }
        }

        .chat-header {
            background: var(--ink);
            color: #fff;
            padding: 14px 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-shrink: 0;
        }
        .chat-header h3 {
            font-size: 0.92rem;
            color: #fff;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .chat-header h3::before {
            content: '';
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #4ADE80;
            box-shadow: 0 0 0 2px rgba(74,222,128,.3);
        }
        .close-chat {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: rgba(255,255,255,.1);
            color: #fff;
            font-size: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background var(--transition);
        }
        .close-chat:hover { background: rgba(255,255,255,.2); }

        .chat-messages {
            flex: 1;
            padding: 16px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 10px;
            background: var(--bg);
        }
        .chat-messages::-webkit-scrollbar { width: 6px; }
        .chat-messages::-webkit-scrollbar-thumb { background: var(--line); border-radius: 3px; }

        .message {
            max-width: 82%;
            padding: 10px 14px;
            border-radius: 16px;
            font-size: 0.85rem;
            line-height: 1.45;
            word-wrap: break-word;
        }
        .bot-message {
            align-self: flex-start;
            background: var(--surface);
            color: var(--ink-2);
            border-bottom-left-radius: 4px;
            box-shadow: var(--shadow-sm);
        }
        .user-message {
            align-self: flex-end;
            background: var(--primary);
            color: #fff;
            border-bottom-right-radius: 4px;
        }

        .chat-input {
            padding: 12px;
            border-top: 1px solid var(--line);
            display: flex;
            gap: 8px;
            align-items: center;
            background: var(--surface);
            flex-shrink: 0;
        }
        .chat-input input {
            flex: 1;
            padding: 10px 14px;
            border: 1px solid var(--line);
            border-radius: var(--radius-full);
            font-size: 0.85rem;
            font-family: var(--font-body);
            color: var(--ink);
            background: var(--bg);
            outline: none;
            transition: border-color var(--transition);
        }
        .chat-input input:focus { border-color: var(--primary); }
        .send-message {
            background: var(--primary);
            color: #fff;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background var(--transition);
            flex-shrink: 0;
        }
        .send-message:hover { background: var(--primary-hover); }
        .send-message i { font-size: 0.8rem; }

        /* ---------- Notifications ---------- */
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 14px 18px;
            border-radius: var(--radius);
            color: #fff;
            z-index: 10001;
            box-shadow: var(--shadow-lg);
            display: flex;
            align-items: center;
            gap: 10px;
            max-width: 380px;
            font-size: 0.85rem;
            font-weight: 500;
            word-wrap: break-word;
            opacity: 1;
            transform: translateX(0);
            transition: opacity 300ms var(--ease), transform 300ms var(--ease);
            animation: slideInRight 0.3s var(--ease);
        }
        .notification.success { background: #15803D; }
        .notification.error { background: var(--danger); }
        @keyframes slideInRight {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        /* ---------- Scroll-to-top ---------- */
        .scroll-to-top {
            position: fixed;
            bottom: calc(var(--bottom-nav-h) + 90px + env(safe-area-inset-bottom, 0px));
            right: 20px;
            width: 44px; height: 44px;
            border-radius: 50%;
            background: var(--surface);
            color: var(--ink-2);
            border: 1px solid var(--line);
            display: flex; align-items: center; justify-content: center;
            opacity: 0; visibility: hidden;
            transition: all var(--transition);
            z-index: 800;
            box-shadow: var(--shadow);
        }
        .scroll-to-top.visible { opacity: 1; visibility: visible; }
        .scroll-to-top:hover { background: var(--primary); color: #fff; border-color: var(--primary); }
        @media (min-width: 769px) {
            .scroll-to-top { bottom: 90px; right: 24px; }
        }

        /* ---------- Scroll lock ---------- */
        html.nuesa-locked, html.nuesa-locked body { overflow: hidden !important; touch-action: none !important; }
        html.nuesa-locked body { position: fixed !important; top: 0; left: 0; right: 0; width: 100%; }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .01ms !important;
                scroll-behavior: auto !important;
            }
        }
    </style>
</head>
<body>

    <a href="#main-content" class="skip-to-content">Skip to main content</a>

    <!-- ========== NAVBAR ========== -->
    <header class="navbar" id="navbar">
        <div class="container navbar-inner">
            <a href="index.php" class="logo" aria-label="NUESA ADUSTECH Home">
                <img src="https://uploads.onecompiler.io/43su78skb/43x8hh5cp/nuesa.png" alt="NUESA Logo" width="44" height="44">
                <div class="logo-text">
                    <h1>NUESA ADUSTECH</h1>
                    <p>Contact</p>
                </div>
            </a>

            <nav class="nav-links" aria-label="Primary">
                <ul>
                    <li><a href="index.php"><i class="fa fa-home"></i> Home</a></li>
                    <li><a href="gallery.php"><i class="fa fa-images"></i> Gallery</a></li>
                    <li><a href="leadership.php"><i class="fa fa-users"></i> Leadership</a></li>
                    <li><a href="resources.php"><i class="fa fa-book"></i> Resources</a></li>
                    <li><a href="news_event.php"><i class="fa fa-newspaper"></i> News</a></li>
                    <li><a href="alumni.php"><i class="fa fa-user-tie"></i> Alumni</a></li>
                    <li><a href="About.php"><i class="fa fa-info-circle"></i> About</a></li>
                    <li class="has-dropdown">
                        <a href="javascript:void(0);" class="portal-btn">
                            <i class="fas fa-lock"></i> Portals <i class="fas fa-chevron-down" style="font-size:.7em"></i>
                        </a>
                        <div class="dropdown-menu">
                            <a href="https://student.nuesaadustech.com.ng/login.php" class="portal-item">
                                <div class="portal-icon icon-student"><i class="fas fa-user-graduate"></i></div>
                                <div class="portal-text">
                                    <strong>Undergraduate Portal</strong>
                                    <span>Current students &amp; materials</span>
                                </div>
                            </a>
                            <a href="https://alumni.nuesaadustech.com.ng" class="portal-item">
                                <div class="portal-icon icon-alumni"><i class="fas fa-briefcase"></i></div>
                                <div class="portal-text">
                                    <strong>Alumni Dashboard</strong>
                                    <span>Graduates, Jobs &amp; Mentorship</span>
                                </div>
                            </a>
                        </div>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- ========== HERO ========== -->
    <main class="hero-section" id="main-content">
        <div class="hero-slider" aria-hidden="true">
            <div class="slider-container">
                <div class="slide active">
                    <div class="slide-image" style="background-image: url('https://i.postimg.cc/vZHxXkTL/20260116-014509.jpg');"></div>
                </div>
                <div class="slide">
                    <div class="slide-image" style="background-image: url('https://i.postimg.cc/rw8XsdNh/20260116_084833.jpg');"></div>
                </div>
                <div class="slide">
                    <div class="slide-image" style="background-image: url('https://i.postimg.cc/W4CHGtgy/20260116-084936.jpg');"></div>
                </div>
            </div>
            <div class="slider-dots" role="tablist">
                <span class="dot active" role="tab" aria-label="Slide 1"></span>
                <span class="dot" role="tab" aria-label="Slide 2"></span>
                <span class="dot" role="tab" aria-label="Slide 3"></span>
            </div>
        </div>
        <div class="hero-overlay"></div>

        <div class="hero-content container">
            <span class="hero-eyebrow">
                <span class="hero-eyebrow-dot"></span>
                Get in Touch
            </span>
            <h1 class="hero-title">Contact Us</h1>
            <p class="hero-description">
                Reach out to NUESA ADUSTECH for inquiries, support, or collaboration — we're always ready to help.
            </p>
            <div class="hero-cta">
                <a href="#contact-form" class="btn btn-primary">Send Message</a>
                <a href="#office-hours" class="btn btn-ghost">Office Hours</a>
            </div>
        </div>
    </main>

    <div class="main-content-wrapper">

        <!-- ========== QUICK CONTACT ========== -->
        <section class="quick-contact-section">
            <div class="container">
                <h2 class="section-title">Quick Contact</h2>
                <p class="section-subtitle">Multiple ways to reach the NUESA team</p>

                <div class="quick-contact-grid">
                    <div class="quick-contact-item">
                        <div class="qc-icon"><i class="fas fa-phone"></i></div>
                        <h3>Call Us</h3>
                        <p>081 1391 8301</p>
                    </div>
                    <div class="quick-contact-item">
                        <div class="qc-icon"><i class="fas fa-envelope"></i></div>
                        <h3>Email Us</h3>
                        <p>nuesaadustech@gmail.com</p>
                    </div>
                    <div class="quick-contact-item">
                        <div class="qc-icon"><i class="fas fa-map-marker-alt"></i></div>
                        <h3>Visit Us</h3>
                        <p>ADUSTECH Wudil, Kano State</p>
                    </div>
                    <div class="quick-contact-item">
                        <div class="qc-icon"><i class="fas fa-clock"></i></div>
                        <h3>Response Time</h3>
                        <p>Within 24 Hours</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ========== OFFICE HOURS ========== -->
        <section class="office-hours-section" id="office-hours">
            <div class="container">
                <h2 class="section-title">Office Hours</h2>
                <p class="section-subtitle">When you can find us at the secretariat</p>

                <div class="hours-wrapper">
                    <div class="status-box">
                        <div class="status-indicator">
                            <div class="pulse-dot"></div>
                            <span id="current-status">Checking Status...</span>
                        </div>
                        <h3>Office Availability</h3>
                        <p>NUESA Secretariat, Faculty of Engineering</p>
                        <div class="clock-icon"><i class="fas fa-clock"></i></div>
                    </div>

                    <div class="schedule-list">
                        <div class="schedule-item">
                            <div class="day">Mon – Fri</div>
                            <div class="time">09:00 AM – 05:00 PM</div>
                        </div>
                        <div class="schedule-item">
                            <div class="day">Saturday</div>
                            <div class="time">10:00 AM – 02:00 PM</div>
                        </div>
                        <div class="schedule-item closed">
                            <div class="day">Sunday</div>
                            <div class="time">Closed (Online Only)</div>
                        </div>
                        <div class="schedule-item emergency">
                            <div class="day">Emergency</div>
                            <div class="time">24/7 Available</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ========== EXECUTIVE CONTACTS ========== -->
        <section class="executives-section">
            <div class="container">
                <h2 class="section-title">Executive Contacts</h2>
                <p class="section-subtitle">Direct lines to key NUESA executives</p>

                <div class="contact-grid">
                    <div class="contact-info-card">
                        <div class="contact-icon"><i class="fas fa-user-tie"></i></div>
                        <h3>President</h3>
                        <p><strong>HAMZA SANI SABI'U</strong></p>
                        <p><i class="fas fa-phone"></i> 0803 554 7187</p>
                        <p><i class="fas fa-envelope"></i> president@nuesaadustech.com.ng</p>
                        <div class="contact-actions">
                            <a href="https://wa.me/2348035547187" class="btn btn-primary" target="_blank" rel="noopener">
                                <i class="fab fa-whatsapp"></i> WhatsApp
                            </a>
                        </div>
                    </div>

                    <div class="contact-info-card">
                        <div class="contact-icon"><i class="fas fa-envelope"></i></div>
                        <h3>Secretary General</h3>
                        <p><strong>ABDULHAKIM ABDULRAZAK</strong></p>
                        <p><i class="fas fa-phone"></i> 0806 610 4699</p>
                        <p><i class="fas fa-envelope"></i> generalsecretary@nuesaadustech.com.ng</p>
                        <div class="contact-actions">
                            <a href="https://wa.me/2348066104699" class="btn btn-primary" target="_blank" rel="noopener">
                                <i class="fab fa-whatsapp"></i> WhatsApp
                            </a>
                        </div>
                    </div>

                    <div class="contact-info-card">
                        <div class="contact-icon"><i class="fas fa-graduation-cap"></i></div>
                        <h3>Academic Director</h3>
                        <p><strong>AUWAL ISAH RANTAN</strong></p>
                        <p><i class="fas fa-phone"></i> 08113918301</p>
                        <p><i class="fas fa-envelope"></i> academicdirector@nuesaadustech.com.ng</p>
                        <div class="contact-actions">
                            <a href="https://wa.me/2348113918301" class="btn btn-primary" target="_blank" rel="noopener">
                                <i class="fab fa-whatsapp"></i> WhatsApp
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ========== EMERGENCY CONTACT ========== -->
        <section class="emergency-section">
            <div class="container">
                <div class="emergency-inner">
                    <h2><i class="fas fa-exclamation-triangle" style="margin-right: 10px;"></i>Emergency Contact</h2>
                    <p>For urgent matters that require immediate attention outside office hours</p>
                    <div class="emergency-contacts">
                        <a href="tel:+2348153931100" class="emergency-contact-item">
                            <i class="fas fa-phone"></i> 0815 393 1100
                        </a>
                        <a href="mailto:emergency@nuesaadustech.com.ng" class="emergency-contact-item">
                            <i class="fas fa-envelope"></i> emergency@nuesaadustech.com.ng
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- ========== CONTACT FORM ========== -->
        <section class="contact-form-section" id="contact-form">
            <div class="container">
                <h2 class="section-title">Send Us a Message</h2>
                <p class="section-subtitle">We'll get back to you within 24 hours</p>

                <div class="contact-form-inner">
                    <form id="contactForm" novalidate>
                        <div class="form-group">
                            <label for="name">Your Name</label>
                            <input type="text" id="name" name="name" required placeholder="Enter your full name" autocomplete="name">
                            <div class="error-message" id="nameError">Please enter your name</div>
                        </div>

                        <div class="form-group">
                            <label for="email">Your Email</label>
                            <input type="email" id="email" name="email" required placeholder="Enter your email address" autocomplete="email">
                            <div class="error-message" id="emailError">Please enter a valid email</div>
                        </div>

                        <div class="form-group">
                            <label for="subject">Subject</label>
                            <select id="subject" name="subject" required>
                                <option value="">Select Subject</option>
                                <option value="General Inquiry">General Inquiry</option>
                                <option value="Academic Support">Academic Support</option>
                                <option value="Technical Issue">Technical Issue</option>
                                <option value="Event Information">Event Information</option>
                                <option value="Suggestion">Suggestion</option>
                            </select>
                            <div class="error-message" id="subjectError">Please select a subject</div>
                        </div>

                        <div class="form-group">
                            <label for="message">Message</label>
                            <textarea id="message" name="message" required placeholder="Write your message here…"></textarea>
                            <div class="error-message" id="messageError">Please enter your message</div>
                        </div>

                        <button type="submit" class="btn btn-primary" id="formSubmitBtn">
                            <i class="fas fa-paper-plane"></i> Send Message
                        </button>
                    </form>
                </div>
            </div>
        </section>

        <!-- ========== TESTIMONIALS ========== -->
        <section class="testimonials-section">
            <div class="container">
                <h2 class="section-title">What Students Say</h2>
                <p class="section-subtitle">Real feedback from the NUESA community</p>

                <div class="testimonials-grid">
                    <div class="testimonial-card">
                        <div class="testimonial-content">
                            <p>"NUESA responded to my inquiry within hours and resolved my academic issue. Great support from the team!"</p>
                        </div>
                        <div class="testimonial-author">
                            <div class="testimonial-avatar">AA</div>
                            <div class="testimonial-info">
                                <h4>Aisha Abdullahi</h4>
                                <p>Mechanical Engineering, 300 Level</p>
                            </div>
                        </div>
                    </div>
                    <div class="testimonial-card">
                        <div class="testimonial-content">
                            <p>"The contact form was easy to use, and I received a detailed response the next day. Very professional!"</p>
                        </div>
                        <div class="testimonial-author">
                            <div class="testimonial-avatar">CE</div>
                            <div class="testimonial-info">
                                <h4>Chinedu Eze</h4>
                                <p>Electrical Engineering, 400 Level</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </div>

    <!-- ========== FOOTER ========== -->
    <footer class="main-footer">
        <div class="container footer-content">
            <div class="footer-logo">
                <div class="logo-and-text-wrapper">
                    <img src="https://i.postimg.cc/gcRXdWS1/images-20.jpg" alt="NUESA ADUSTECH Logo">
                    <div class="footer-logo-text">
                        <h3>NUESA ADUSTECH</h3>
                        <p>Aliko Dangote University of Science &amp; Technology Wudil</p>
                    </div>
                </div>
                <p class="footer-description">
                    The NUESA ADUSTECH Chapter supports academics, connects the faculty with the community, and promotes innovation, creativity, and Nigerian culture.
                </p>
            </div>
            <div class="footer-contact">
                <h4>Contact</h4>
                <p><i class="fas fa-phone"></i> 081 1391 8301</p>
                <p><i class="fas fa-envelope"></i> nuesaadustech@gmail.com</p>
                <p><i class="fas fa-map-marker-alt"></i> ADUSTECH Wudil, Kano</p>
            </div>
            <div class="footer-links">
                <div class="footer-menu">
                    <h4>Menu</h4>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="news_event.php">News</a></li>
                        <li><a href="leadership.php">Leadership</a></li>
                        <li><a href="About.php">About</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-university">
                    <h4>University</h4>
                    <ul>
                        <li><a href="#">Homepage</a></li>
                        <li><a href="#">Undergraduate Portal</a></li>
                        <li><a href="#">Student Affairs</a></li>
                        <li><a href="#">Bulletin</a></li>
                        <li><a href="news_event.php">News</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="container">
                <p>&copy; <?php echo date('Y'); ?> NUESA ADUSTECH WUDIL. <a href="https://myclass.africa" target="_blank">Powered by RANTECH</a></p>
            </div>
        </div>
    </footer>

    <!-- ========== SCROLL TO TOP ========== -->
    <button class="scroll-to-top" aria-label="Scroll to top"><i class="fas fa-chevron-up"></i></button>

    <!-- ========== BOTTOM NAV ========== -->
    <nav class="bottom-nav" aria-label="Mobile navigation">
        <a href="index.php" class="bottom-nav-item"><i class="fas fa-home"></i><span>Home</span></a>
        <a href="gallery.php" class="bottom-nav-item"><i class="fas fa-images"></i><span>Gallery</span></a>
        <a href="leadership.php" class="bottom-nav-item"><i class="fas fa-users"></i><span>Leaders</span></a>
        <a href="resources.php" class="bottom-nav-item"><i class="fas fa-book"></i><span>Resources</span></a>
        <button class="bottom-nav-item" data-open-sheet="moreSheet"><i class="fas fa-bars"></i><span>More</span></button>
    </nav>

    <!-- ========== MORE SHEET ========== -->
    <div class="sheet-backdrop" id="sheetBackdrop"></div>
    <div class="bottom-sheet" id="moreSheet" aria-hidden="true" role="dialog" aria-modal="true">
        <div class="sheet-handle"></div>
        <div class="sheet-body">
            <div class="sheet-title">More</div>
            <div class="sheet-links">
                <a href="news_event.php" class="sheet-link">
                    <span class="sheet-link-icon"><i class="fas fa-newspaper"></i></span>
                    <span class="sheet-link-text"><strong>News &amp; Events</strong><small>Latest updates</small></span>
                </a>
                <a href="alumni.php" class="sheet-link">
                    <span class="sheet-link-icon"><i class="fas fa-user-tie"></i></span>
                    <span class="sheet-link-text"><strong>Alumni</strong><small>Graduates network</small></span>
                </a>
                <a href="About.php" class="sheet-link">
                    <span class="sheet-link-icon"><i class="fas fa-info-circle"></i></span>
                    <span class="sheet-link-text"><strong>About</strong><small>Our story &amp; mission</small></span>
                </a>
                <a href="contact.php" class="sheet-link">
                    <span class="sheet-link-icon"><i class="fas fa-envelope"></i></span>
                    <span class="sheet-link-text"><strong>Contact</strong><small>You are here</small></span>
                </a>
                <a href="https://student.nuesaadustech.com.ng/login.php" class="sheet-link">
                    <span class="sheet-link-icon"><i class="fas fa-user-graduate"></i></span>
                    <span class="sheet-link-text"><strong>Undergraduate Portal</strong><small>Current students</small></span>
                </a>
                <a href="https://alumni.nuesaadustech.com.ng" class="sheet-link">
                    <span class="sheet-link-icon"><i class="fas fa-briefcase"></i></span>
                    <span class="sheet-link-text"><strong>Alumni Portal</strong><small>Jobs &amp; mentorship</small></span>
                </a>
            </div>
        </div>
    </div>

    <!-- ========== LIVE CHAT WIDGET ========== -->
    <div class="live-chat-widget">
        <div class="chat-toggle" id="chatToggle" aria-label="Open chat">
            <i class="fas fa-comments"></i>
        </div>
        <div class="chat-container" id="chatContainer">
            <div class="chat-header">
                <h3>NUESA Support</h3>
                <button class="close-chat" id="closeChat" aria-label="Close chat">&times;</button>
            </div>
            <div class="chat-messages" id="chatMessages">
                <div class="message bot-message"><p>Hello! I'm the NUESA virtual assistant. How can I help you today?</p></div>
            </div>
            <div class="chat-input">
                <input type="text" id="chatInput" placeholder="Type your message…">
                <button class="send-message" id="sendMessage" aria-label="Send"><i class="fas fa-paper-plane"></i></button>
            </div>
        </div>
    </div>

<script>
document.addEventListener('DOMContentLoaded', () => {

    // ============ 1. SCROLL LOCK HELPERS ============
    let __nuesaSavedScroll = 0;
    function lockPageScroll() {
        if (document.documentElement.classList.contains('nuesa-locked')) return;
        __nuesaSavedScroll = window.pageYOffset || document.documentElement.scrollTop || 0;
        document.body.style.top = '-' + __nuesaSavedScroll + 'px';
        document.documentElement.classList.add('nuesa-locked');
    }
    function unlockPageScroll() {
        if (!document.documentElement.classList.contains('nuesa-locked')) return;
        document.documentElement.classList.remove('nuesa-locked');
        document.body.style.top = '';
        const html = document.documentElement;
        const prev = html.style.scrollBehavior;
        html.style.scrollBehavior = 'auto';
        window.scrollTo(0, __nuesaSavedScroll);
        html.style.scrollBehavior = prev;
    }

    window.addEventListener('pageshow', function () {
        document.documentElement.classList.remove('nuesa-locked');
        document.body.style.top = '';
        document.querySelectorAll('.bottom-sheet.active').forEach(s => s.classList.remove('active'));
        document.getElementById('sheetBackdrop')?.classList.remove('active');
    });

    // ============ 2. NAVBAR SCROLL EFFECT ============
    const navbar = document.querySelector('.navbar');
    const stBtn = document.querySelector('.scroll-to-top');
    let ticking = false;
    window.addEventListener('scroll', () => {
        if (!ticking) {
            requestAnimationFrame(() => {
                if (window.scrollY > 20) navbar?.classList.add('scrolled');
                else navbar?.classList.remove('scrolled');
                if (stBtn) stBtn.classList.toggle('visible', window.scrollY > 400);
                ticking = false;
            });
            ticking = true;
        }
    }, { passive: true });

    stBtn?.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    // ============ 3. HERO SLIDER ============
    const slides = document.querySelectorAll('.slide');
    const dots = document.querySelectorAll('.dot');
    if (slides.length > 0) {
        let currentSlide = 0;
        function showSlide(index) {
            slides.forEach(s => s.classList.remove('active'));
            dots.forEach(d => d.classList.remove('active'));
            slides[index].classList.add('active');
            if (dots[index]) dots[index].classList.add('active');
            currentSlide = index;
        }
        setInterval(() => {
            let nextIndex = currentSlide + 1;
            if (nextIndex >= slides.length) nextIndex = 0;
            showSlide(nextIndex);
        }, 5000);

        dots.forEach((dot, i) => {
            dot.addEventListener('click', () => showSlide(i));
        });
    }

    // ============ 4. OFFICE HOURS STATUS ============
    function updateOfficeStatus() {
        const statusText = document.getElementById('current-status');
        const dot = document.querySelector('.pulse-dot');
        if (!statusText) return;

        const now = new Date();
        const day = now.getDay();
        const hour = now.getHours();
        const minutes = now.getMinutes();

        let isOpen = false;
        if (day >= 1 && day <= 5) {
            if (hour > 9 || (hour === 9 && minutes >= 0)) {
                if (hour < 17 || (hour === 17 && minutes === 0)) isOpen = true;
            }
        } else if (day === 6) {
            if (hour > 10 || (hour === 10 && minutes >= 0)) {
                if (hour < 14 || (hour === 14 && minutes === 0)) isOpen = true;
            }
        }

        if (isOpen) {
            statusText.innerText = "OFFICE OPEN NOW";
            statusText.style.color = "#22c55e";
            if (dot) { dot.style.background = "#22c55e"; dot.style.animation = "pulse 2s infinite"; }
        } else {
            statusText.innerText = "OFFICE CLOSED";
            statusText.style.color = "#ef4444";
            if (dot) { dot.style.background = "#ef4444"; dot.style.animation = "none"; }
        }
    }
    updateOfficeStatus();

    // ============ 5. LIVE CHAT WIDGET ============
    const chatToggle = document.getElementById('chatToggle');
    const chatContainer = document.getElementById('chatContainer');
    const closeChat = document.getElementById('closeChat');
    const sendMessage = document.getElementById('sendMessage');
    const chatInput = document.getElementById('chatInput');
    const chatMessages = document.getElementById('chatMessages');

    if (chatToggle && chatContainer) {
        chatToggle.addEventListener('click', () => chatContainer.classList.toggle('active'));
        closeChat.addEventListener('click', () => chatContainer.classList.remove('active'));

        function handleUserMessage() {
            const message = chatInput.value.trim();
            if (message) {
                chatMessages.innerHTML += `<div class="message user-message"><p>${message}</p></div>`;
                chatInput.value = '';
                chatMessages.scrollTop = chatMessages.scrollHeight;

                setTimeout(() => {
                    let response = "I'm sorry, I don't have the answer to that right now.";
                    if (message.toLowerCase().includes('office') || message.toLowerCase().includes('hour')) {
                        response = "Our office hours are Mon-Fri 9:00 AM - 5:00 PM and Sat 10:00 AM - 2:00 PM.";
                    } else if (message.toLowerCase().includes('contact') || message.toLowerCase().includes('number')) {
                        response = "You can reach us at 081 1391 8301 or email nuesaadustech@gmail.com";
                    } else if (message.toLowerCase().includes('location') || message.toLowerCase().includes('where')) {
                        response = "We're located in the Engineering Faculty building at ADUSTECH Wudil.";
                    }
                    chatMessages.innerHTML += `<div class="message bot-message"><p>${response}</p></div>`;
                    chatMessages.scrollTop = chatMessages.scrollHeight;
                }, 1000);
            }
        }

        sendMessage?.addEventListener('click', handleUserMessage);
        chatInput?.addEventListener('keypress', (e) => { if (e.key === 'Enter') handleUserMessage(); });
    }

    // ============ 6. CONTACT FORM (AJAX) ============
    const contactForm = document.getElementById('contactForm');
    const formSubmitBtn = document.getElementById('formSubmitBtn');

    function showNotification(message, type = 'success') {
        const notification = document.createElement('div');
        notification.className = `notification ${type}`;

        const icon = document.createElement('i');
        icon.className = type === 'success' ? 'fas fa-check-circle' : type === 'error' ? 'fas fa-exclamation-circle' : 'fas fa-info-circle';

        notification.appendChild(icon);
        notification.appendChild(document.createTextNode(message));
        document.body.appendChild(notification);

        requestAnimationFrame(() => {
            notification.style.opacity = '1';
            notification.style.transform = 'translateX(0)';
        });

        setTimeout(() => {
            notification.style.opacity = '0';
            notification.style.transform = 'translateX(100%)';
            setTimeout(() => notification.remove(), 300);
        }, 5000);
    }

    function validateField(field) {
        const value = field.value.trim();
        const errorElement = document.getElementById(field.id + 'Error');
        if (!errorElement) return true;

        let isValid = true;
        let errorMessage = '';

        if (field.type === 'email') {
            if (!value) { errorMessage = 'Email is required'; isValid = false; }
            else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) { errorMessage = 'Please enter a valid email address'; isValid = false; }
        } else if (!value) {
            errorMessage = 'This field is required'; isValid = false;
        }

        const formGroup = field.closest('.form-group');
        if (!isValid) {
            errorElement.textContent = errorMessage;
            errorElement.style.display = 'block';
            formGroup?.classList.add('error');
        } else {
            errorElement.style.display = 'none';
            formGroup?.classList.remove('error');
        }
        return isValid;
    }

    if (contactForm) {
        contactForm.querySelectorAll('input, textarea, select').forEach(input => {
            input.addEventListener('blur', () => validateField(input));
            input.addEventListener('input', () => {
                const err = document.getElementById(input.id + 'Error');
                const formGroup = input.closest('.form-group');
                if (err) err.style.display = 'none';
                formGroup?.classList.remove('error');
            });
        });

        contactForm.addEventListener('submit', async (e) => {
            e.preventDefault();

            let isFormValid = true;
            contactForm.querySelectorAll('input, textarea, select').forEach(input => {
                if (!validateField(input)) isFormValid = false;
            });

            if (!isFormValid) {
                showNotification('Please fix the errors in the form before submitting.', 'error');
                return;
            }

            const originalHTML = formSubmitBtn.innerHTML;
            formSubmitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
            formSubmitBtn.disabled = true;

            try {
                const formData = new FormData();
                formData.append('name', document.getElementById('name').value);
                formData.append('email', document.getElementById('email').value);
                formData.append('subject', document.getElementById('subject').value);
                formData.append('message', document.getElementById('message').value);

                const response = await fetch("api/contact.php", {
                    method: "POST",
                    body: formData
                });

                const result = await response.json();

                if (result.status === 'success') {
                    showNotification('Thank you! Your message has been safely received.', 'success');
                    contactForm.reset();
                } else {
                    throw new Error(result.message);
                }

            } catch (error) {
                console.error(error);
                showNotification(error.message || 'Sorry, something went wrong. Please check your connection.', 'error');
            } finally {
                formSubmitBtn.innerHTML = originalHTML;
                formSubmitBtn.disabled = false;
            }
        });
    }

    // ============ 7. BOTTOM SHEET ============
    const sheetBackdrop = document.getElementById('sheetBackdrop');
    const sheets = document.querySelectorAll('.bottom-sheet');

    const closeAllSheets = () => {
        sheets.forEach(s => s.classList.remove('active'));
        sheetBackdrop?.classList.remove('active');
        unlockPageScroll();
    };

    document.querySelectorAll('[data-open-sheet]').forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            const sheet = document.getElementById(btn.dataset.openSheet);
            if (!sheet) return;
            sheets.forEach(s => s.classList.remove('active'));
            sheet.classList.add('active');
            sheetBackdrop?.classList.add('active');
            lockPageScroll();
        });
    });

    sheetBackdrop?.addEventListener('click', (e) => {
        e.stopPropagation();
        closeAllSheets();
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeAllSheets();
            chatContainer?.classList.remove('active');
        }
    });
});
</script>
</body>
</html>