<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'EBMC Appointment System') }}</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            background: linear-gradient(135deg, #e8f0ff 0%, #ffffff 100%);
        }

        main {
            animation: fadeIn 0.4s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .page-container {
            max-width: 1200px;
        }

        .minimal-navbar {
            background: transparent !important;
            border: none !important;
            padding-top: 22px;
        }

        .minimal-title {
            font-size: 1.4rem;
            font-weight: 700;
            color: #333;
        }

        .minimal-subtitle {
            margin-top: -6px;
            font-size: 0.8rem;
            color: #6c757d;
        }
    </style>
</head>

<body class="font-sans antialiased">

    <div class="min-h-screen d-flex flex-column">

        {{-- Minimal Navbar for auth pages --}}
        @if (request()->is('login') || request()->is('register') || request()->is('forgot-password') || request()->is('reset-password/*'))
            <nav class="minimal-navbar text-center">
                <div>
                    <div class="minimal-title">EBMC Virac Hospital</div>
                    <div class="minimal-subtitle">Appointment System</div>
                </div>
            </nav>

        {{-- Full navbar for the rest of the system --}}
        @else
            @include('layouts.navigation-bootstrap')
        @endif

        {{-- Page Heading --}}
        @isset($header)
            <header class="shadow-sm bg-white">
                <div class="page-container mx-auto py-3 px-3">
                    <h2 class="fw-semibold mb-0">{{ $header }}</h2>
                </div>
            </header>
        @endisset

        {{-- Page Content --}}
        <main class="flex-grow-1 py-4">
            <div class="page-container mx-auto px-3">
                @yield('content')
            </div>
        </main>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
