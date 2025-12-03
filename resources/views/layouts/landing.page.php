@include('layouts.landing-start')

<div class="relative min-h-screen">

    <!-- FULLSCREEN HERO -->
    <section class="relative h-screen w-full overflow-hidden">

        <!-- Background image -->
        <div class="absolute inset-0 w-full h-full bg-cover bg-center brightness-40"
             style="background-image: url('/images/landing-bg.jpg');">
        </div>

        <!-- Dark overlay -->
        <div class="absolute inset-0 bg-gradient-to-r from-black/90 via-black/60 to-transparent"></div>

        <!-- MAIN HERO CONTENT (NO NAVIGATION HERE) -->
        <div class="relative z-20 flex flex-col items-start justify-center h-full px-8 md:px-20 lg:px-32 text-white">

            <h1 class="text-4xl md:text-6xl font-extrabold leading-tight drop-shadow-xl">
                Fast, Easy & Reliable Healthcare
            </h1>

            <p class="mt-4 text-lg md:text-xl text-white/90 max-w-xl leading-relaxed">
                Book your appointment at <span class="font-semibold">EBMC Virac</span> online —
                skip long hospital queues and avoid manual logbook entries.
            </p>

            <p class="italic text-sm md:text-base text-white/70 mt-2">
                “Development of a Web-Based Appointment and Management System with SMS Notification
                for EBMC Virac Hospital”
            </p>

            <!-- CTA Button -->
            <div class="mt-8">
                @guest
                <a href="{{ route('login') }}"
                   class="px-10 py-4 bg-indigo-600 hover:bg-indigo-700 text-white text-lg font-semibold
                          rounded-lg shadow-xl transition transform hover:scale-105">
                    Make an Appointment
                </a>
                @endguest
            </div>

        </div>

    </section>
</div>

@include('layouts.landing-end')
