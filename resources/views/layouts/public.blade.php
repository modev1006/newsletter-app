<!DOCTYPE html>
<html lang="fr" class="scroll-smooth" x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' }" :class="{ 'dark': darkMode }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') — Newsletter App</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] { display: none !important; }
        body { font-family: 'Inter', sans-serif; }
        
        .glass-card {
            background: rgba(255,255,255,0.7);
            backdrop-filter: blur(20px) saturate(1.8);
            -webkit-backdrop-filter: blur(20px) saturate(1.8);
        }
        .dark .glass-card {
            background: rgba(15,23,42,0.85);
            border-color: rgba(99,102,241,0.15);
        }
    </style>
</head>
<body class="min-h-screen bg-slate-50 dark:from-[#0a0e1a] dark:via-[#0f1629] dark:to-[#130f2a] antialiased transition-colors duration-500">

    {{-- Navigation header --}}
    <header class="fixed top-0 left-0 right-0 z-50 bg-white/70 dark:bg-slate-900/70 backdrop-blur-xl border-b border-slate-200/50 dark:border-slate-800/50">
        <nav class="max-w-6xl mx-auto flex items-center justify-between px-6 py-4">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <div class="w-8 h-8 bg-gradient-to-br from-indigo-600 to-violet-600 rounded-lg flex items-center justify-center shadow-lg">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <span class="font-bold text-slate-900 dark:text-white tracking-tight">Newsletter<span class="text-indigo-600 dark:text-indigo-400">App</span></span>
            </a>

            <div class="flex items-center gap-6">
                <a href="{{ route('home') }}" class="text-sm font-bold text-slate-600 dark:text-slate-400 hover:text-indigo-600 transition-colors">Accueil</a>
                
                <button @click="darkMode = !darkMode; localStorage.setItem('darkMode', darkMode)"
                        class="p-2 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 transition-all shadow-sm">
                    <svg x-show="!darkMode" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                    <svg x-show="darkMode" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </button>
            </div>
        </nav>
    </header>

    <main class="pt-20">
        @yield('content')
    </main>

    <footer class="py-12 text-center border-t border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900">
        <p class="text-sm text-slate-400 dark:text-slate-600">
            © {{ date('Y') }} {{ config('app.name') }} · Partage de connaissances & Inspiration
        </p>
    </footer>

</body>
</html>
