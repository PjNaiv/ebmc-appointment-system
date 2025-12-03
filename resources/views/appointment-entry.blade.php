<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EBMC | Appointment Access</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased">

    <!-- HERO SECTION -->
    <section class="relative min-h-screen w-full flex items-center justify-center bg-cover bg-center"
             style="background-image: url('/image/ebmc-bg.jpg');">

        <!-- Dark overlay -->
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm"></div>

        <!-- Navigation -->
        <div class="absolute top-0 left-0 w-full z-30">
            @include('layouts.navigation')
        </div>

        <!-- Main Content -->
        <div class="relative z-20 w-full max-w-xl px-6 fade-in">

            <div class="bg-white/20 backdrop-blur-2xl rounded-3xl shadow-2xl p-10 border border-white/30 text-center">

                <h1 class="text-3xl font-extrabold text-white mb-6">Book an Appointment</h1>

                <p class="text-white/80 mb-8 text-lg">
                    To continue, please login or create a new patient account.
                </p>

                <div class="flex flex-col sm:flex-row gap-4 justify-center">

                    <!-- LOGIN BUTTON -->
                    <a href="{{ route('login') }}"
                        class="w-full sm:w-auto px-8 py-3 bg-indigo-600 hover:bg-indigo-700 
                               text-white text-lg font-semibold rounded-full shadow-lg transition">
                        Login
                    </a>

                    <!-- REGISTER BUTTON -->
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
