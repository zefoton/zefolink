<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'BeznLink') }}</title>
    <meta name="description" content="BeznLink — Shortlink & Biolink minimalis dengan analytics mendalam.">

    {{-- Splash auto-redirects to the landing page. Honour reduced-motion and
         let visitors skip straight through. --}}
    <meta http-equiv="refresh" content="3;url={{ route('home') }}">

    <script>
        (function () {
            const pref = localStorage.getItem('bezn-theme') || 'auto';
            if (pref === 'dark' || (pref === 'auto' && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        @keyframes bezn-pop {
            0%   { opacity: 0; transform: scale(.6) translateY(12px); }
            60%  { opacity: 1; transform: scale(1.08); }
            100% { opacity: 1; transform: scale(1); }
        }
        @keyframes bezn-fade {
            0%   { opacity: 0; transform: translateY(10px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        @keyframes bezn-bar {
            0%   { width: 0%; }
            100% { width: 100%; }
        }
        @keyframes bezn-float {
            0%, 100% { transform: translateY(0); }
            50%      { transform: translateY(-8px); }
        }
        .splash-logo   { animation: bezn-pop 0.9s cubic-bezier(.22,1,.36,1) both; }
        .splash-ring   { animation: bezn-float 3s ease-in-out infinite; }
        .splash-title  { animation: bezn-fade 0.8s ease-out 0.4s both; }
        .splash-tag    { animation: bezn-fade 0.8s ease-out 0.7s both; }
        .splash-barfill{ animation: bezn-bar 3s linear both; }
        .splash-skip   { animation: bezn-fade 0.8s ease-out 1.4s both; }
        @media (prefers-reduced-motion: reduce) {
            .splash-logo, .splash-title, .splash-tag, .splash-skip { animation: none; opacity: 1; }
            .splash-ring { animation: none; }
            .splash-barfill { animation: bezn-bar 0.5s linear both; }
        }
    </style>
</head>
<body class="font-sans antialiased">
    <div class="relative flex min-h-screen flex-col items-center justify-center overflow-hidden bg-gradient-to-br from-brand-600 via-brand-500 to-accent-500 text-white">
        {{-- Decorative blurred blobs --}}
        <div class="pointer-events-none absolute -left-24 -top-24 h-72 w-72 rounded-full bg-white/10 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-32 -right-16 h-96 w-96 rounded-full bg-accent-300/20 blur-3xl"></div>

        <div class="relative flex flex-col items-center px-6 text-center">
            {{-- Logo mark --}}
            <div class="splash-logo">
                <div class="splash-ring flex h-24 w-24 items-center justify-center rounded-3xl bg-white/15 shadow-2xl ring-1 ring-white/30 backdrop-blur">
                    <x-icon name="zap" class="h-12 w-12 text-white" />
                </div>
            </div>

            <h1 class="splash-title mt-8 text-4xl font-extrabold tracking-tight sm:text-5xl">
                Bezn<span class="text-white/80">Link</span>
            </h1>
            <p class="splash-tag mt-3 max-w-xs text-sm text-white/80 sm:text-base">
                Satu link untuk semua yang kamu bagikan.
            </p>

            {{-- Loading bar --}}
            <div class="mt-10 h-1.5 w-56 overflow-hidden rounded-full bg-white/20">
                <div class="splash-barfill h-full rounded-full bg-white"></div>
            </div>

            <a href="{{ route('home') }}" class="splash-skip mt-8 inline-flex items-center gap-1.5 text-sm font-medium text-white/70 transition hover:text-white">
                Lewati <x-icon name="arrow-right" class="h-4 w-4" />
            </a>
        </div>

        <p class="absolute bottom-6 text-xs text-white/50">© {{ date('Y') }} BeznLink</p>
    </div>

    {{-- JS fallback redirect (in case meta refresh is blocked) --}}
    <script>
        setTimeout(function () { window.location.href = @json(route('home')); }, 3000);
    </script>
</body>
</html>
