<!DOCTYPE html>
<html lang="id" class="scroll-smooth dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'BeznLink') }}</title>
    <meta name="description" content="BeznLink — Shortlink &amp; Biolink minimalis dengan analytics mendalam.">

    {{-- Preconnect --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased overflow-hidden bg-gray-900 text-gray-100">
    {{-- Nature splash with organic particles --}}
    <div class="relative flex min-h-screen flex-col items-center justify-center overflow-hidden bg-nature-gradient">

        {{-- Leaf pattern texture --}}
        <div class="absolute inset-0 bg-leaf-pattern opacity-60"></div>

        {{-- Organic blob shapes --}}
        <div class="pointer-events-none absolute -left-32 -top-32 h-[500px] w-[500px] animate-blob-morph bg-gradient-to-br from-nature-300/40 to-bio-300/30 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-48 -right-32 h-[600px] w-[600px] animate-blob-morph bg-gradient-to-tr from-bio-200/50 to-nature-200/40 blur-3xl" style="animation-delay: -5s;"></div>
        <div class="pointer-events-none absolute left-1/3 top-1/4 h-80 w-80 animate-morph-grow bg-gradient-to-r from-nature-200/30 to-bio-200/25 blur-3xl"></div>

        {{-- Falling particles container --}}
        <div id="nature-particles" class="absolute inset-0 pointer-events-none"></div>

        {{-- Water ripple overlay --}}
        <div class="absolute inset-0 bg-water-ripple opacity-40"></div>

        <div class="relative z-10 flex flex-col items-center px-6 text-center">
            {{-- Organic logo mark with breathing animation --}}
            <div class="animate-scale-in mb-8">
                <div class="relative inline-flex h-28 w-28 items-center justify-center rounded-full bg-gradient-to-br from-white/90 to-bio-100 shadow-nature-lg ring-1 ring-bio-200/50 animate-pulse-soft">
                    <div class="absolute inset-0 rounded-full animate-morph bg-gradient-to-br from-nature-200/50 to-bio-200/50"></div>
                    <svg class="relative h-14 w-14 text-nature-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 3c-1.5 2.5-3 5-3 8 0 2 1 3 2 4.5 1 1.5 2 3 3 3s2-1.5 3-3c1-1.5 2-2.5 2-4.5 0-3-1.5-5.5-3-8z" stroke="currentColor" fill="currentColor" opacity="0.2"/>
                        <path d="M12 3c-1.5 2.5-3 5-3 8 0 2 1 3 2 4.5 1 1.5 2 3 3 3s2-1.5 3-3c1-1.5 2-2.5 2-4.5 0-3-1.5-5.5-3-8z" stroke="currentColor" fill="none"/>
                        <path d="M10 15h4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                        <path d="M12 12v6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                </div>
            </div>

            {{-- Title with organic shape --}}
            <h1 class="animate-fade-up text-5xl font-extrabold tracking-tight sm:text-6xl text-gradient-nature text-shadow-soft mb-4">
                Bezn<span class="opacity-80">Link</span>
            </h1>
            <p class="animate-fade-up max-w-sm text-base text-nature-700/90 dark:text-bio-200 leading-relaxed" style="animation-delay: 0.3s;">
                Satu link untuk semua yang kamu bagikan.
                <br>Mudah, cepat, dan elegan.
            </p>

            {{-- 3-second countdown ring --}}
            <div class="relative mt-10 h-20 w-20">
                <svg class="h-20 w-20 -rotate-90" viewBox="0 0 80 80">
                    <circle cx="40" cy="40" r="36" fill="none" stroke="currentColor" stroke-width="4" class="text-bio-200 dark:text-bio-700" stroke-linecap="round" />
                    <circle id="splash-countdown" cx="40" cy="40" r="36" fill="none" stroke="currentColor" stroke-width="4" class="text-nature-500 dark:text-nature-400" stroke-linecap="round"
                            stroke-dasharray="226.2" stroke-dashoffset="0" />
                </svg>
                <div class="absolute inset-0 flex items-center justify-center">
                    <span id="countdown-number" class="text-2xl font-bold text-nature-700 dark:text-nature-200">3</span>
                </div>
            </div>

            {{-- Progress text --}}
            <p class="mt-3 text-xs text-nature-600/70 dark:text-bio-300 font-medium">Memuat dalam <span id="countdown-text">3</span> detik...</p>

            {{-- Skip button --}}
            <a href="{{ route('home') }}" id="splash-skip" class="animate-fade-up mt-8 inline-flex items-center gap-2 rounded-full bg-white/70 px-6 py-2.5 text-sm font-semibold text-nature-700 shadow-nature backdrop-blur-sm transition-all duration-300 hover:bg-white hover:shadow-nature-lg hover:scale-105 dark:bg-gray-800/70 dark:text-bio-100 dark:hover:bg-gray-800">
                Lewati
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>
                </svg>
            </a>
        </div>

        {{-- Bezn Project watermark --}}
        <div class="absolute bottom-6 left-0 right-0 flex items-center justify-center gap-2 px-4">
            <span class="text-xs font-medium text-nature-600/70 dark:text-bio-300/80">
                by
                <a href="https://beznproject.com" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 font-semibold text-nature-700 dark:text-bio-200 hover:text-nature-900 dark:hover:text-white transition-colors duration-300 underline underline-offset-4 decoration-nature-300/50 hover:decoration-nature-500">
                    Bezn Project
                    <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/>
                    </svg>
                </a>
            </span>
        </div>

        {{-- Splash disable coming soon --}}
        <div class="absolute bottom-16 left-0 right-0 flex items-center justify-center">
            <span class="badge bg-gray-800/60 text-gray-300 border border-gray-600 backdrop-blur-sm">
                <x-icon name="sparkles" class="h-3 w-3 inline mr-1" /> Opsi nonaktifkan splash — Coming Soon
            </span>
        </div>

        {{-- Navigation dots indicator --}}
        <div class="absolute bottom-24 left-1/2 -translate-x-1/2 flex items-center gap-1.5">
            <span class="h-1.5 w-1.5 rounded-full bg-nature-400 animate-pulse-soft"></span>
            <span class="h-1.5 w-1.5 rounded-full bg-nature-300 animate-pulse-soft" style="animation-delay: 0.3s;"></span>
            <span class="h-1.5 w-1.5 rounded-full bg-nature-200 animate-pulse-soft" style="animation-delay: 0.6s;"></span>
        </div>
    </div>

    {{-- Countdown + auto-redirect JS --}}
    <script>
        (function () {
            const duration = 3000;
            const startTime = Date.now();
            const circumference = 2 * Math.PI * 36; // r=36
            const ring = document.getElementById('splash-countdown');
            const numberEl = document.getElementById('countdown-number');
            const textEl = document.getElementById('countdown-text');

            if (ring) ring.style.strokeDasharray = circumference;

            function tick() {
                const elapsed = Date.now() - startTime;
                const remaining = Math.max(0, duration - elapsed);
                const progress = elapsed / duration;
                const secondsLeft = Math.ceil(remaining / 1000);

                if (ring) {
                    ring.style.strokeDashoffset = circumference * progress;
                }
                if (numberEl) {
                    numberEl.textContent = secondsLeft;
                }
                if (textEl) {
                    textEl.textContent = secondsLeft;
                }

                if (remaining > 0) {
                    requestAnimationFrame(tick);
                } else {
                    const target = '{{ route('home') }}';
                    window.location.href = target;
                }
            }

            requestAnimationFrame(tick);
        })();
    </script>
</body>
</html>