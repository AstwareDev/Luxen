<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? "Luxen" ?></title>
    <link rel="icon" type="image/png" href="/media/icon.png">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --bs-font-sans-serif: 'Outfit', sans-serif;
            --bs-body-bg: #f8fafc;
            --primary-gradient: linear-gradient(135deg, #0f172a 0%, #334155 100%);
            --accent-gradient: linear-gradient(90deg, #6366f1, #8b5cf6);
        }

        body {
            padding-top: 100px;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        @keyframes slideDown {
            from { transform: translateY(-100%); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .glass-header {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.03);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            animation: slideDown 0.8s cubic-bezier(0.2, 0.8, 0.2, 1);
        }

        .glass-header.scrolled {
            padding-top: 0.5rem !important;
            padding-bottom: 0.5rem !important;
            background: rgba(255, 255, 255, 0.9);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        }

        .navbar-brand img {
            height: 40px;
            width: auto;
            transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.1));
        }

        .navbar-brand:hover img {
            transform: scale(1.1) rotate(-3deg);
        }

        .navbar-nav .nav-item {
            position: relative;
            margin: 0 5px;
            opacity: 0;
            animation: fadeIn 0.5s ease forwards;
        }

        .navbar-nav .nav-item:nth-child(1) { animation-delay: 0.2s; }
        .navbar-nav .nav-item:nth-child(2) { animation-delay: 0.3s; }
        .navbar-nav .nav-item:nth-child(3) { animation-delay: 0.4s; }

        .nav-link {
            font-weight: 500;
            color: #475569 !important;
            font-size: 0.95rem;
            padding: 0.5rem 0.75rem;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0px;
            left: 50%;
            background: var(--accent-gradient);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            transform: translateX(-50%);
            border-radius: 2px;
        }

        .nav-link:hover, .nav-link.active {
            color: #0f172a !important;
        }

        .nav-link:hover::after, .nav-link.active::after {
            width: 80%;
        }

        .btn-glow {
            background: var(--primary-gradient);
            color: white;
            border: 1px solid rgba(255,255,255,0.1);
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
            z-index: 1;
        }

        .btn-glow::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: 0.5s;
            z-index: -1;
        }

        .btn-glow:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -5px rgba(15, 23, 42, 0.4);
            color: white;
        }

        .btn-glow:hover::before {
            left: 100%;
        }

        .login-link {
            position: relative;
            transition: color 0.3s;
        }
        
        .login-link:hover {
            color: #6366f1 !important;
        }

        .navbar-toggler { border: none; padding: 0; }
        .navbar-toggler:focus { box-shadow: none; }
        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(15, 23, 42, 0.8)' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }

        body.no-anim .glass-header {
            animation: none !important;
            transform: translateY(0);
            opacity: 1;
        }
        body.no-anim .navbar-nav .nav-item {
            animation: none !important;
            opacity: 1 !important;
        }

        .luxen-footer {
            background-color: #0f172a;
            color: #94a3b8;
            padding-top: 4rem;
            padding-bottom: 2rem;
            position: relative;
            overflow: hidden;
            margin-top: auto;
        }

        .luxen-footer::before {
            content: '';
            position: absolute;
            top: -100px;
            right: -100px;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.1) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .footer-brand {
            color: white;
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: -0.5px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 1.5rem;
        }

        .footer-brand img {
            height: 35px;
            width: auto;
            filter: grayscale(100%) brightness(200%);
            transition: all 0.3s ease;
        }

        .footer-brand:hover img {
            filter: none;
            transform: rotate(-5deg);
        }

        .footer-heading {
            color: white;
            font-size: 0.9rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 1.25rem;
        }

        .footer-link {
            display: block;
            color: #94a3b8;
            text-decoration: none;
            margin-bottom: 0.75rem;
            transition: all 0.2s ease;
            font-size: 0.95rem;
        }

        .footer-link:hover {
            color: white;
            transform: translateX(5px);
        }

        .footer-divider {
            border-color: rgba(255, 255, 255, 0.1);
            margin: 3rem 0 1.5rem 0;
        }

        .social-link {
            width: 36px;
            height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
            color: white;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .social-link:hover {
            background: white;
            color: #0f172a;
            transform: translateY(-3px);
        }
    </style>

    <script>
        if (sessionStorage.getItem('luxen_intro_shown')) {
            document.documentElement.classList.add('no-anim');
            document.addEventListener('DOMContentLoaded', () => {
                document.body.classList.add('no-anim');
            });
        } else {
            sessionStorage.setItem('luxen_intro_shown', 'true');
        }
    </script>
</head>
<body>

<?php 
    $current_page = basename($_SERVER['PHP_SELF']);
    function isActive($page, $current) {
        return $page === $current ? 'active' : '';
    }
?>

<nav class="navbar navbar-expand-lg fixed-top glass-header py-4">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
            <img src="media/icon.png" alt="Luxen Logo">
            <span class="d-none d-sm-inline-block fw-bold" style="font-size: 1.25rem; letter-spacing: -0.5px;">Luxen</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?= isActive('index.php', $current_page) ?>" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= isActive('about.php', $current_page) ?>" href="about.php">About Us</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= isActive('products.php', $current_page) ?>" href="products.php">Products</a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-4 mt-3 mt-lg-0">
                <a href="login.php" class="login-link text-decoration-none fw-semibold text-dark small <?= isActive('login.php', $current_page) ?>">
                    Log in
                </a>
                <a href="register.php" class="btn btn-glow rounded-pill px-4 py-2 fw-semibold small">
                    Get Started
                </a>
            </div>
        </div>
    </div>
</nav>