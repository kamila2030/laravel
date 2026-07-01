<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>BeautyNest | @yield('title', 'Салон красоты')</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #faf6f4;
            color: #4a3b3a;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Шапка */
        .header {
            background: #ffffff;
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.03);
            position: sticky;
            top: 0;
            z-index: 100;
            border-bottom: 1px solid #f0e6e4;
        }

        .header-content {
            max-width: 1280px;
            margin: 0 auto;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1.5rem;
        }

        /* Логотип */
        .logo {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #c9a59b, #b5837a);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.3rem;
        }

        .logo-text h1 {
            font-size: 1.5rem;
            font-weight: 600;
            color: #5c3d38;
            letter-spacing: -0.3px;
        }

        .logo-text p {
            font-size: 0.7rem;
            color: #b0a19e;
            letter-spacing: 0.5px;
        }

        .logo a {
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        /* Навигация */
        .nav-links {
            display: flex;
            gap: 2rem;
            flex-wrap: wrap;
        }

        .nav-links a {
            color: #7a6360;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            transition: all 0.2s;
            position: relative;
            padding: 0.5rem 0;
        }

        .nav-links a i {
            margin-right: 0.5rem;
            font-size: 0.9rem;
        }

        .nav-links a:hover {
            color: #b5837a;
        }

        .nav-links a.active {
            color: #b5837a;
            font-weight: 600;
        }

        .nav-links a.active::after {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 0;
            width: 100%;
            height: 2px;
            background: #b5837a;
            border-radius: 2px;
        }

        /* Контакты */
        .contact-info {
            text-align: right;
        }

        .phone {
            font-size: 1.1rem;
            font-weight: 600;
            color: #5c3d38;
        }

        .phone i {
            margin-right: 0.5rem;
            color: #b5837a;
        }

        .work-hours {
            font-size: 0.75rem;
            color: #b0a19e;
            margin-top: 0.2rem;
        }

        /* Главный контент */
        .main-content {
            flex: 1;
            padding: 2rem;
        }

        /* Футер */
        .footer {
            background: #2d2422;
            color: #d4c5c2;
            padding: 2.5rem 2rem;
            margin-top: auto;
        }

        .footer-content {
            max-width: 1280px;
            margin: 0 auto;
            text-align: center;
        }

        .footer p {
            margin-bottom: 0.5rem;
            font-size: 0.85rem;
        }

        .footer small {
            font-size: 0.75rem;
            opacity: 0.6;
        }

        /* Toast уведомления */
        #toast {
            visibility: hidden;
            min-width: 300px;
            background: #2e7d5e;
            color: white;
            text-align: center;
            border-radius: 12px;
            padding: 1rem 1.5rem;
            position: fixed;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 0.9rem;
            font-weight: 500;
            z-index: 1000;
            opacity: 0;
            transition: all 0.3s;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
        }

        #toast.show {
            visibility: visible;
            opacity: 1;
        }

        .toast-error {
            background: #c96f6f;
        }

        /* Контейнер */
        .container {
            max-width: 1280px;
            margin: 0 auto;
        }

        /* Кнопки */
        .btn-primary {
            background: linear-gradient(135deg, #c9a59b, #b5837a);
            border: none;
            padding: 0.85rem 1.8rem;
            border-radius: 40px;
            font-weight: 500;
            font-size: 0.9rem;
            color: white;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
            font-family: 'Inter', sans-serif;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(181, 131, 122, 0.3);
            background: linear-gradient(135deg, #b5837a, #a37269);
        }

        .btn-secondary {
            background: transparent;
            border: 1.5px solid #c9a59b;
            padding: 0.8rem 1.8rem;
            border-radius: 40px;
            font-weight: 500;
            font-size: 0.9rem;
            color: #b5837a;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-secondary:hover {
            background: #c9a59b10;
            border-color: #b5837a;
        }

        /* Карточки */
        .card {
            background: white;
            border-radius: 20px;
            padding: 1.8rem;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
            border: 1px solid #f0e6e4;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
            border-color: #e3d3cf;
        }

        /* Заголовки секций */
        .section-title {
            font-size: 2rem;
            font-weight: 600;
            color: #5c3d38;
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .section-subtitle {
            text-align: center;
            color: #b0a19e;
            margin-bottom: 3rem;
            font-size: 1rem;
        }

        /* Адаптив */
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                text-align: center;
            }
            .contact-info {
                text-align: center;
            }
            .nav-links {
                justify-content: center;
            }
            .main-content {
                padding: 1rem;
            }
            .section-title {
                font-size: 1.6rem;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div id="toast"></div>

    <div class="header">
        <div class="header-content">
            <div class="logo">
                <a href="/public/images/logo.png">
                    <div class="logo-icon">
                        <i class="fas fa-spa"></i>
                    </div>
                    <div class="logo-text">
                        <h1>BeautyNest</h1>
                        <p>салон красоты</p>
                    </div>
                </a>
            </div>
            <div class="nav-links">
                <a href="/" class="{{ request()->routeIs('home') ? 'active' : '' }}"><i class="fas fa-home"></i>Главная</a>
                <a href="/services" class="{{ request()->routeIs('services') ? 'active' : '' }}"><i class="fas fa-cut"></i>Услуги</a>
                <a href="/specialists-list" class="{{ request()->routeIs('specialists.list') ? 'active' : '' }}"><i class="fas fa-user-friends"></i>Мастера</a>
                <a href="/about" class="{{ request()->routeIs('about') ? 'active' : '' }}"><i class="fas fa-info-circle"></i>О салоне</a>
            </div>
            <div class="contact-info">
                <div class="phone"><i class="fas fa-phone-alt"></i> {{ $salonInfo->phone ?? '+7 (999) 123-45-67' }}</div>
                <div class="work-hours"><i class="far fa-clock"></i> {{ $salonInfo->work_hours ?? 'Ежедневно 10:00-21:00' }}</div>
            </div>
        </div>
    </div>

    <div class="main-content">
        @yield('content')
    </div>

    <div class="footer">
        <div class="footer-content">
            <p>© 2026 BeautyNest — пространство красоты и гармонии</p>
            <p>📍 {{ $salonInfo->address ?? 'г. Москва, ул. Цветочная, 15' }} | ✉️ {{ $salonInfo->email ?? 'hello@beautynest.ru' }}</p>
            <small>Создано с вдохновением</small>
        </div>
    </div>

    <script>
        function showToast(message, type = 'success') {
            const toast = document.getElementById('toast');
            toast.textContent = message;
            toast.className = type === 'success' ? '' : 'toast-error';
            toast.classList.add('show');
            setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        }

        @if(session('success'))
        window.onload = function() {
            showToast('{{ session('success') }}');
        };
        @endif
    </script>
    @stack('scripts')
</body>
</html>