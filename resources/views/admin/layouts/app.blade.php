<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link rel="icon" type="image/png" href="{{ asset('logo sasi.png') }}">


    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* --- Animations globales --- */
        .page-container {
            opacity: 0;
            transform: translateY(12px);
            transition: opacity .45s ease, transform .45s ease;
        }
        .page-container.show {
            opacity: 1;
            transform: translateY(0);
        }

        .form-panel {
            opacity: 0;
            transform: translateY(18px) scale(.99);
            transition: opacity .55s cubic-bezier(.2,.9,.3,1), transform .55s cubic-bezier(.2,.9,.3,1);
            will-change: opacity, transform;
        }
        .form-panel.reveal {
            opacity: 1;
            transform: translateY(0) scale(1);
        }

        #page-overlay {
            position: fixed;
            inset: 0;
            background: rgba(9,30,66,0.45);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            opacity: 0;
            pointer-events: none;
            transition: opacity .25s ease;
        }
        #page-overlay.show {
            opacity: 1;
            pointer-events: auto;
        }

        #page-overlay .spinner {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            border: 6px solid rgba(255,255,255,0.15);
            border-top-color: #ffffff;
            animation: spin 0.85s linear infinite;
            box-shadow: 0 8px 30px rgba(2,6,23,0.35);
        }
        @keyframes spin { to { transform: rotate(360deg); } }
    </style>
        <!-- ✅ PWA Manifest -->
    <link rel="manifest" href="{{ asset('manifest.json') }}">

    <!-- ✅ Couleurs du thème pour mobile -->
    <meta name="theme-color" content="#000000"/>

    <!-- ✅ iOS Support -->
    <link rel="apple-touch-icon" href="{{ asset('images/icons/icon-192x192.png') }}">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black">
    <meta name="apple-mobile-web-app-title" content="Admin SASI">

</head>

<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100 dark:bg-gray-900">
        @include('layouts.navigation')

        <!-- Page Heading -->
        @isset($header)
            <header class="bg-white dark:bg-gray-800 shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <!-- Page Content avec animation -->
        <main id="main-content" class="page-container">
            @isset($slot)
                {{ $slot }}
            @else
                @yield('content')
            @endisset
        </main>
    </div>

    <!-- Overlay de transition -->
    <div id="page-overlay" aria-hidden="true">
        <div class="spinner" aria-hidden="true"></div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const pageContainer = document.getElementById('main-content');
            requestAnimationFrame(() => pageContainer.classList.add('show'));

            function revealIfFormPage() {
                const path = window.location.pathname.replace(/\/$/, '');
                if (path === '/contact' || path === '/formation') {
                    const panel = document.querySelector('.form-panel');
                    if (panel) {
                        setTimeout(() => panel.classList.add('reveal'), 180);
                    }
                }
            }
            revealIfFormPage();

            const pendingNav = sessionStorage.getItem('sasi_pending_nav');
            if (pendingNav) {
                sessionStorage.removeItem('sasi_pending_nav');
                revealIfFormPage();
            }
        });

        document.addEventListener('click', function(e) {
            const a = e.target.closest('a');
            if (!a) return;
            const href = a.getAttribute('href');
            if (!href) return;

            const pathname = new URL(href, window.location.origin).pathname;
            if (pathname === '/contact' || pathname === '/formation') {
                e.preventDefault();
                const overlay = document.getElementById('page-overlay');
                overlay.classList.add('show');
                sessionStorage.setItem('sasi_pending_nav', pathname);
                setTimeout(() => {
                    window.location.href = pathname;
                }, 260);
            }
        });
            
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function() {
                navigator.serviceWorker.register('{{ asset('serviceworker.js') }}')
                .then(registration => {
                    console.log('ServiceWorker enregistré avec succès :', registration);
                })
                .catch(error => {
                    console.log('Échec de l’enregistrement du ServiceWorker :', error);
                });
            });
        }
    </script>

    </script>
</body>
</html>
