@extends('layouts.public')

@section('title', $newsletter->subject)

@section('content')
<div class="min-h-screen bg-white dark:bg-slate-950 py-12 px-4">
    <div class="max-w-3xl mx-auto">
        {{-- Back button --}}
        <a href="{{ route('archives.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-slate-500 dark:text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors mb-12">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Retour aux archives
        </a>

        <article class="bg-white dark:bg-slate-900 rounded-[2.5rem] border border-slate-200 dark:border-slate-800 shadow-2xl overflow-hidden">
            {{-- Header --}}
            <header class="bg-gradient-to-r from-indigo-600 to-violet-600 p-10 md:p-16 text-center">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-white/20 backdrop-blur-xl rounded-2xl mb-6 shadow-xl">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h1 class="text-3xl md:text-4xl font-black text-white leading-tight mb-4 tracking-tight">
                    {{ $newsletter->subject }}
                </h1>
                <div class="flex items-center justify-center gap-3 text-white/70 text-sm font-bold uppercase tracking-widest">
                    <span>Publié le {{ $newsletter->sent_at?->translatedFormat('d F Y') }}</span>
                </div>
            </header>

            {{-- Content --}}
            <div class="p-10 md:p-16 prose dark:prose-invert max-w-none prose-indigo prose-img:rounded-3xl prose-a:text-indigo-600 dark:prose-a:text-indigo-400 font-medium leading-relaxed text-slate-700 dark:text-slate-300">
                {!! $newsletter->body !!}
            </div>

            {{-- CTA --}}
            <footer class="p-10 md:p-16 bg-slate-50 dark:bg-slate-900/50 border-t border-slate-100 dark:border-slate-800/50 text-center">
                <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-2">Vous avez aimé ce contenu ?</h3>
                <p class="text-slate-500 dark:text-slate-400 mb-8 max-w-sm mx-auto">
                    Abonnez-vous pour recevoir nos prochaines éditions directement dans votre boîte mail.
                </p>
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3 px-8 py-4 bg-indigo-600 hover:bg-indigo-700 text-white font-black rounded-2xl shadow-xl shadow-indigo-500/30 transition-all duration-300 transform hover:-translate-y-1">
                    🚀 Rejoindre la communauté
                </a>
            </footer>
        </article>
    </div>
</div>
@endsection
