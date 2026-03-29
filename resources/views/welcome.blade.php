<!DOCTYPE html>
<html lang="fr" class="scroll-smooth" x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' }" :class="{ 'dark': darkMode }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Newsletter — Restez informé</title>
    <meta name="description" content="Inscrivez-vous à notre newsletter et recevez les dernières actualités directement dans votre boîte mail.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] { display: none !important; }
        body { font-family: 'Inter', sans-serif; }

        /* Floating animation */
        @keyframes float { 0%, 100% { transform: translateY(0px) rotate(0deg); } 50% { transform: translateY(-12px) rotate(2deg); } }
        .float-animation { animation: float 5s ease-in-out infinite; }

        /* Fade-up reveal */
        @keyframes fade-up { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        .fade-up { animation: fade-up 0.7s cubic-bezier(.22,.61,.36,1) forwards; }
        .fade-up-1 { animation-delay: 0.1s; opacity: 0; }
        .fade-up-2 { animation-delay: 0.25s; opacity: 0; }
        .fade-up-3 { animation-delay: 0.4s; opacity: 0; }
        .fade-up-4 { animation-delay: 0.55s; opacity: 0; }

        /* Gradient text animation */
        @keyframes gradient-shift { 0% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } 100% { background-position: 0% 50%; } }
        .gradient-text {
            background: linear-gradient(135deg, #6366f1, #a855f7, #ec4899, #6366f1);
            background-size: 300% 300%;
            animation: gradient-shift 6s ease infinite;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Glow pulse on icon */
        @keyframes glow-pulse {
            0%, 100% { box-shadow: 0 0 20px rgba(99,102,241,0.3), 0 0 60px rgba(99,102,241,0.1); }
            50% { box-shadow: 0 0 30px rgba(99,102,241,0.5), 0 0 80px rgba(99,102,241,0.2); }
        }
        .glow-pulse { animation: glow-pulse 3s ease-in-out infinite; }

        /* Particle dots */
        @keyframes drift { 0% { transform: translateY(0) translateX(0); opacity: 0; } 20% { opacity: 1; } 100% { transform: translateY(-120vh) translateX(40px); opacity: 0; } }
        .particle { position: absolute; width: 4px; height: 4px; border-radius: 50%; animation: drift linear infinite; }

        /* Card glass effect */
        .glass-card {
            background: rgba(255,255,255,0.7);
            backdrop-filter: blur(20px) saturate(1.8);
            -webkit-backdrop-filter: blur(20px) saturate(1.8);
        }
        .dark .glass-card {
            background: rgba(15,23,42,0.85);
            border-color: rgba(99,102,241,0.15);
        }

        /* Input focus glow */
        .input-glow:focus {
            box-shadow: 0 0 0 3px rgba(99,102,241,0.15), 0 1px 2px rgba(0,0,0,0.05);
        }

        /* Button shimmer */
        @keyframes shimmer { 0% { transform: translateX(-100%); } 100% { transform: translateX(100%); } }
        .btn-shimmer { position: relative; overflow: hidden; }
        .btn-shimmer::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.15), transparent);
            animation: shimmer 3s ease-in-out infinite;
        }

        /* Feature card hover */
        .feature-card { transition: all 0.3s cubic-bezier(.22,.61,.36,1); }
        .feature-card:hover { transform: translateY(-4px); box-shadow: 0 20px 40px rgba(0,0,0,0.08); }
        .dark .feature-card:hover { box-shadow: 0 20px 40px rgba(0,0,0,0.3); }

        /* Stat counter animation */
        .stat-number { font-variant-numeric: tabular-nums; }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-50 via-indigo-50/40 to-violet-50/30 dark:from-[#0a0e1a] dark:via-[#0f1629] dark:to-[#130f2a] antialiased transition-colors duration-500 overflow-x-hidden">

    {{-- Navigation header --}}
    <header class="fixed top-0 left-0 right-0 z-50">
        <nav class="max-w-5xl mx-auto flex items-center justify-between px-4 py-4" aria-label="Navigation principale">
            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <div class="w-9 h-9 bg-gradient-to-br from-indigo-600 to-violet-600 rounded-xl flex items-center justify-center shadow-lg">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <span class="font-bold text-lg text-slate-900 dark:text-white tracking-tight">Newsletter<span class="text-indigo-600 dark:text-indigo-400">App</span></span>
            </a>

            {{-- Right side --}}
            <div class="flex items-center gap-3">
                {{-- Archives link --}}
                <a href="{{ route('archives.index') }}" 
                   class="px-4 py-2 text-sm font-bold text-slate-600 dark:text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">
                    Archives
                </a>

                {{-- Dark mode --}}
                <button @click="darkMode = !darkMode; localStorage.setItem('darkMode', darkMode)"
                        class="p-2.5 rounded-xl bg-white/60 dark:bg-slate-800/60 backdrop-blur border border-slate-200/40 dark:border-slate-700/40 text-slate-500 dark:text-slate-400 hover:scale-110 transition-all duration-200 shadow-sm"
                        aria-label="Basculer le mode sombre">
                    <svg x-show="!darkMode" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                    </svg>
                    <svg x-show="darkMode" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </button>

                {{-- Admin link (Supprimé pour discrétion) --}}
                {{-- @auth ... @endauth --}}
            </div>
        </nav>
    </header>

    {{-- Background decorations --}}
    <div class="absolute inset-0 overflow-hidden pointer-events-none" aria-hidden="true">
        <div class="absolute -top-40 -right-40 w-[500px] h-[500px] bg-gradient-to-br from-indigo-400/25 to-purple-400/20 dark:from-indigo-600/15 dark:to-purple-600/10 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-40 -left-40 w-[500px] h-[500px] bg-gradient-to-tr from-violet-400/25 to-pink-300/15 dark:from-violet-600/15 dark:to-pink-600/10 rounded-full blur-3xl"></div>
        <div class="absolute top-1/3 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-indigo-300/10 dark:bg-indigo-700/10 rounded-full blur-3xl"></div>

        {{-- Floating particles --}}
        @for($i = 0; $i < 8; $i++)
            <div class="particle bg-indigo-400/30 dark:bg-indigo-400/20"
                 style="left: {{ rand(5,95) }}%; bottom: -10px; animation-duration: {{ rand(8,16) }}s; animation-delay: {{ rand(0,8) }}s; width: {{ rand(3,6) }}px; height: {{ rand(3,6) }}px;"></div>
        @endfor
    </div>

    <main class="relative min-h-screen flex flex-col items-center justify-center px-4 py-20">

        {{-- Flash messages --}}
        @if(session('success') || session('error') || session('info'))
            <div class="fixed top-5 left-1/2 -translate-x-1/2 z-50 w-full max-w-md px-4"
                 x-data="{ show: true }" x-show="show"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 -translate-y-4"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-4"
                 x-init="setTimeout(() => show = false, 5000)">
                @if(session('success'))
                    <div class="flex items-center gap-3 p-4 glass-card border border-emerald-200 dark:border-emerald-700 rounded-2xl shadow-xl text-emerald-800 dark:text-emerald-300">
                        <div class="flex-shrink-0 w-10 h-10 bg-emerald-100 dark:bg-emerald-900/40 rounded-xl flex items-center justify-center">
                            <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <p class="text-sm font-medium flex-1">{{ session('success') }}</p>
                        <button @click="show = false" class="text-emerald-400 hover:text-emerald-600 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                @endif
                @if(session('info'))
                    <div class="flex items-center gap-3 p-4 glass-card border border-blue-200 dark:border-blue-700 rounded-2xl shadow-xl text-blue-800 dark:text-blue-300">
                        <div class="flex-shrink-0 w-10 h-10 bg-blue-100 dark:bg-blue-900/40 rounded-xl flex items-center justify-center">
                            <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <p class="text-sm font-medium flex-1">{{ session('info') }}</p>
                    </div>
                @endif
                @if(session('error'))
                    <div class="flex items-center gap-3 p-4 glass-card border border-red-200 dark:border-red-700 rounded-2xl shadow-xl text-red-800 dark:text-red-300">
                        <div class="flex-shrink-0 w-10 h-10 bg-red-100 dark:bg-red-900/40 rounded-xl flex items-center justify-center">
                            <svg class="w-5 h-5 text-red-600 dark:text-red-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <p class="text-sm font-medium flex-1">{{ session('error') }}</p>
                    </div>
                @endif
            </div>
        @endif

        {{-- Hero section --}}
        <div class="text-center max-w-2xl mx-auto mb-14">
            {{-- Animated icon --}}
            <div class="float-animation glow-pulse inline-flex items-center justify-center w-20 h-20 sm:w-24 sm:h-24 bg-gradient-to-br from-indigo-600 to-violet-600 rounded-[24px] sm:rounded-[28px] shadow-2xl mb-6 sm:mb-10 fade-up">
                <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
            </div>

            {{-- Badge --}}
            <div class="fade-up fade-up-1 inline-flex items-center gap-2 px-4 py-1.5 mb-6 rounded-full bg-indigo-100/80 dark:bg-indigo-900/30 border border-indigo-200/60 dark:border-indigo-700/40">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-indigo-500"></span>
                </span>
                <span class="text-xs font-semibold text-indigo-700 dark:text-indigo-300 tracking-wide uppercase">Newsletter gratuite</span>
            </div>

            <h1 class="fade-up fade-up-1 text-4xl sm:text-5xl lg:text-7xl font-black text-slate-900 dark:text-white mb-4 sm:mb-5 tracking-tight leading-[1.1]">
                Restez
                <span class="gradient-text">informé</span>
            </h1>
            <p class="fade-up fade-up-2 text-lg sm:text-xl text-slate-600 dark:text-slate-400 leading-relaxed max-w-lg mx-auto">
                Rejoignez notre communauté et recevez en avant-première nos actualités, conseils et ressources directement dans votre boîte mail.
            </p>
        </div>

        {{-- Subscription form card --}}
        <div class="fade-up fade-up-3 w-full max-w-md" x-data="{
            email: '',
            name: '',
            loading: false,
            emailError: '',
            validate() {
                this.emailError = '';
                if (!this.email) { this.emailError = 'L\'email est requis.'; return false; }
                if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.email)) { this.emailError = 'Adresse email invalide.'; return false; }
                return true;
            }
        }">
            <div class="glass-card rounded-3xl shadow-2xl shadow-slate-900/10 dark:shadow-slate-900/50 border border-slate-200/60 dark:border-slate-700/60 p-8">
                <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-1">S'abonner gratuitement</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400 mb-6">Aucune carte requise · Annulez à tout moment</p>

                @if($errors->any())
                    <div class="mb-5 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-xl">
                        <ul class="text-sm text-red-700 dark:text-red-400 space-y-1">
                            @foreach($errors->all() as $error)
                                <li class="flex items-center gap-2">
                                    <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                    {{ $error }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('subscribe') }}" @submit="loading = true" novalidate>
                    @csrf

                    {{-- Name field --}}
                    <div class="mb-4">
                        <label for="name" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">
                            Prénom <span class="text-slate-400 font-normal">(optionnel)</span>
                        </label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            x-model="name"
                            placeholder="Jean"
                            class="input-glow w-full px-4 py-3 rounded-xl border transition-all duration-200 text-sm
                                   bg-white/60 dark:bg-slate-900/60
                                   @error('name') border-red-400 dark:border-red-500 focus:ring-red-500
                                   @else border-slate-300 dark:border-slate-600 focus:border-indigo-500 dark:focus:border-indigo-400 @enderror
                                   text-slate-900 dark:text-white placeholder-slate-400
                                   focus:outline-none"
                        >
                        @error('name')
                            <p class="mt-1.5 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email field --}}
                    <div class="mb-6">
                        <label for="email" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">
                            Adresse email <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            x-model="email"
                            @blur="validate()"
                            placeholder="vous@exemple.fr"
                            required
                            class="input-glow w-full px-4 py-3 rounded-xl border transition-all duration-200 text-sm
                                   bg-white/60 dark:bg-slate-900/60
                                   @error('email') border-red-400 dark:border-red-500 focus:ring-red-500
                                   @else border-slate-300 dark:border-slate-600 focus:border-indigo-500 dark:focus:border-indigo-400 @enderror
                                   text-slate-900 dark:text-white placeholder-slate-400
                                   focus:outline-none"
                        >
                        @error('email')
                            <p class="mt-1.5 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                        @else
                            <p x-show="emailError" x-text="emailError" class="mt-1.5 text-xs text-red-600 dark:text-red-400"></p>
                        @enderror
                    </div>

                    {{-- Submit button --}}
                    <button
                        type="submit"
                        :disabled="loading"
                        class="btn-shimmer w-full flex items-center justify-center gap-2.5 px-6 py-4 bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-700 hover:to-violet-700 disabled:opacity-70 disabled:cursor-not-allowed text-white font-bold rounded-xl shadow-lg shadow-indigo-500/30 hover:shadow-indigo-500/50 transition-all duration-300 hover:-translate-y-0.5 active:translate-y-0 text-sm"
                    >
                        <svg x-show="loading" x-cloak class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                        </svg>
                        <svg x-show="!loading" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                        </svg>
                        <span x-text="loading ? 'Inscription en cours...' : 'S\'abonner maintenant'"></span>
                    </button>
                </form>

                <p class="mt-5 text-xs text-center text-slate-400 dark:text-slate-500">
                    🔒 Vos données restent 100% confidentielles. Désabonnement en 1 clic.
                </p>
            </div>
        </div>

        {{-- Features strip --}}
        <div class="mt-16 grid grid-cols-1 sm:grid-cols-3 gap-5 max-w-3xl w-full fade-up fade-up-4">
            @foreach([
                ['icon' => '⚡', 'title' => 'Instantané', 'desc' => 'Recevez les actus dès leur publication', 'gradient' => 'from-amber-500 to-orange-500'],
                ['icon' => '🎯', 'title' => 'Pertinent',  'desc' => 'Contenu soigneusement sélectionné', 'gradient' => 'from-indigo-500 to-violet-500'],
                ['icon' => '🔕', 'title' => 'Sans spam',  'desc' => 'Désabonnez-vous à tout moment', 'gradient' => 'from-emerald-500 to-teal-500'],
            ] as $feature)
                <div class="feature-card group p-6 glass-card rounded-2xl border border-slate-200/60 dark:border-slate-700/60 text-center cursor-default">
                    <div class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-gradient-to-br {{ $feature['gradient'] }} text-white text-xl mb-4 shadow-lg group-hover:scale-110 transition-transform duration-300">
                        {{ $feature['icon'] }}
                    </div>
                    <h3 class="font-bold text-slate-800 dark:text-white text-sm mb-1">{{ $feature['title'] }}</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">{{ $feature['desc'] }}</p>
                </div>
            @endforeach
        </div>

        {{-- Social proof --}}
        <div class="mt-12 flex items-center gap-3 fade-up fade-up-4">
            <div class="flex -space-x-2">
                @foreach(['indigo', 'violet', 'pink', 'emerald'] as $color)
                    <div class="w-8 h-8 rounded-full bg-{{ $color }}-500 border-2 border-white dark:border-slate-900 flex items-center justify-center text-white text-[10px] font-bold">
                        {{ strtoupper(substr($color, 0, 1)) }}
                    </div>
                @endforeach
            </div>
            <p class="text-sm text-slate-500 dark:text-slate-400">
                Rejoint par <span class="font-semibold text-slate-700 dark:text-slate-300">+{{ \App\Models\Subscriber::active()->count() }}</span> abonnés
            </p>
        </div>

        {{-- Admin link (Supprimé pour discrétion) --}}
    </main>

    {{-- Footer --}}
    <footer class="relative pb-8 text-center">
        <p class="text-xs text-slate-400 dark:text-slate-600">
            © {{ date('Y') }} {{ config('app.name') }} · Fait avec ❤️
        </p>
    </footer>

</body>
</html>
