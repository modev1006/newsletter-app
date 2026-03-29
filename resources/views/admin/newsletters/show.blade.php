@extends('layouts.admin')

@section('title', 'Détails newsletter')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    {{-- Back button --}}
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.newsletters.index') }}"
           class="inline-flex items-center gap-2 text-sm text-slate-500 dark:text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Retour aux newsletters
        </a>
        <a href="{{ route('admin.newsletters.create') }}?duplicate={{ $newsletter->id }}"
           class="inline-flex items-center gap-2 text-sm font-medium text-indigo-600 dark:text-indigo-400 hover:bg-indigo-50 dark:hover:bg-indigo-900/20 px-3 py-1.5 rounded-lg transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2"/>
            </svg>
            Dupliquer
        </a>
    </div>

    {{-- Newsletter detail card --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-200 dark:border-slate-700">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h2 class="text-xl font-bold text-slate-900 dark:text-white">{{ $newsletter->subject }}</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                        Créée le {{ $newsletter->created_at->format('d/m/Y à H:i') }}
                        @if($newsletter->creator)
                            par <strong>{{ $newsletter->creator->name }}</strong>
                        @endif
                    </p>
                </div>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $newsletter->status_color }} flex-shrink-0">
                    {{ $newsletter->status_label }}
                </span>
            </div>
        </div>

        {{-- Stats --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 sm:divide-x divide-y sm:divide-y-0 divide-slate-200 dark:divide-slate-700 border-b border-slate-200 dark:border-slate-700">
            <div class="p-5 text-center group">
                <div class="inline-flex items-center justify-center w-10 h-10 bg-indigo-100 dark:bg-indigo-900/30 rounded-xl mb-2 group-hover:scale-110 transition-transform">
                    <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <p class="text-2xl font-extrabold text-slate-900 dark:text-white">{{ number_format($newsletter->total_recipients) }}</p>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 font-medium">Destinataires</p>
            </div>
            <div class="p-5 text-center group">
                <div class="inline-flex items-center justify-center w-10 h-10 bg-emerald-100 dark:bg-emerald-900/30 rounded-xl mb-2 group-hover:scale-110 transition-transform">
                    <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                </div>
                <p class="text-2xl font-extrabold text-emerald-600 dark:text-emerald-400">{{ number_format($newsletter->sent_count) }}</p>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 font-medium">Envoyés</p>
            </div>
            <div class="p-5 text-center group">
                <div class="inline-flex items-center justify-center w-10 h-10 bg-red-100 dark:bg-red-900/30 rounded-xl mb-2 group-hover:scale-110 transition-transform">
                    <svg class="w-5 h-5 text-red-600 dark:text-red-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                </div>
                <p class="text-2xl font-extrabold text-red-500 dark:text-red-400">{{ number_format($newsletter->failed_count) }}</p>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 font-medium">Échoués</p>
            </div>
        </div>

        {{-- Progress bar --}}
        @if($newsletter->total_recipients > 0)
            <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700">
                <div class="flex items-center justify-between text-sm mb-2">
                    <span class="text-slate-600 dark:text-slate-400">Progression d'envoi</span>
                    <span class="font-semibold text-slate-900 dark:text-white">{{ $newsletter->progress }}%</span>
                </div>
                <div class="w-full bg-slate-200 dark:bg-slate-700 rounded-full h-2.5 overflow-hidden">
                    <div class="bg-gradient-to-r from-indigo-500 to-violet-500 h-2.5 rounded-full transition-all duration-700"
                         style="width: {{ $newsletter->progress }}%"></div>
                </div>
            </div>
        @endif

        {{-- Body preview --}}
        <div class="p-6">
            <h3 class="text-sm font-medium text-slate-700 dark:text-slate-300 mb-3 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/>
                </svg>
                Contenu
            </h3>
            <div class="prose dark:prose-invert max-w-none text-sm bg-slate-50 dark:bg-slate-900 rounded-xl p-5 border border-slate-200 dark:border-slate-700">
                {!! $newsletter->body !!}
            </div>
        </div>
    </div>

</div>
@endsection
