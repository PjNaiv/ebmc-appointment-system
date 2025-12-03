<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EBMC | Appointment Access</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .fade-in {
            opacity: 0;
            transform: translateY(12px);
            animation: fadeInUp 0.7s ease-out forwards;
        }
        @keyframes fadeInUp {
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>

<body class="font-sans antialiased">

    <!-- FULL SCREEN SECTION -->
    <section class="relative min-h-screen w-full flex items-center justify-center bg-cover bg-center"
             style="background-image: url('/images/ebmc-bg.jpg');">

        <!-- Dark blur overlay -->
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm"></div>

        <!-- Navigation -->
        <div class="absolute top-0 left-0 w-full z-30">
            @include('layouts.navigation')
        </div>

        <!-- Glass UI Panel -->
        <div class="relative z-20 w-full max-w-xl px-6 fade-in">

            <div class="bg-white/20 backdrop-blur-2xl rounded-3xl shadow-2xl p-10 border border-white/30 text-center">

                <h1 class="text-3xl font-extrabold text-white mb-6">
                    Continue to Appointment
                </h1>

                <p class="text-white/80 mb-10 text-lg">
                    Login or create a new patient account to request an appointment.
                </p>

                <div class="flex flex-col sm:flex-row gap-4 justify-center">

                    <!-- LOGIN -->
                    <a href="{{ route('login') }}"
                        class="w-full sm:w-auto px-8 py-3 bg-indigo-600 hover:bg-indigo-700 
                               text-white text-lg font-semibold rounded-full shadow-lg transition">
                        Login
                    </a>

                    <!-- REGISTER -->
                    <a href="{{ route('register') }}"
                        class="w-full sm:w-auto px-8 py-3 bg-white/40 hover:bg-white/60 
                               text-indigo-900 text-lg font-semibold rounded-full shadow-lg 
                               backdrop-blur-md transition">
                        Create Account
                    </a>

                </div>

            </div>

        </div>

    </section>

</body>
</html>
