@extends('layouts.admin')

@section('title', 'Tableau de bord')

@section('content')
<div class="space-y-8">
    {{-- Welcome Section --}}
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-indigo-600 to-violet-700 p-8 text-white shadow-xl shadow-indigo-500/20">
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h2 class="text-3xl font-black tracking-tight">Bonjour, {{ Auth::user()->name }} ! 👋</h2>
                <p class="mt-2 text-indigo-100 text-lg opacity-90 max-w-xl">
                    Ravi de vous revoir. Voici ce qui s'est passé avec votre audience ces derniers jours.
                </p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('admin.newsletters.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-white text-indigo-600 rounded-xl font-bold text-sm hover:bg-indigo-50 transition-colors shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                        Nouvelle Newsletter
                    </a>
                </div>
            </div>
            <div class="hidden lg:block relative group">
                <div class="absolute -inset-4 bg-white/20 rounded-full blur-2xl group-hover:bg-white/30 transition-all duration-700"></div>
                <div class="relative w-32 h-32 bg-white/10 backdrop-blur-xl rounded-3xl flex items-center justify-center border border-white/20 rotate-3 group-hover:rotate-6 transition-transform duration-500">
                    <svg class="w-16 h-16 text-white/80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/>
                    </svg>
                </div>
            </div>
        </div>
        {{-- Decoration --}}
        <div class="absolute top-0 right-0 -mr-20 -mt-20 w-80 h-80 bg-white/5 rounded-full blur-3xl"></div>
    </div>

    {{-- Stats Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        @php
            $displayStats = [
                ['label' => 'Total Abonnés', 'value' => $stats['total_subscribers'], 'icon' => 'users', 'color' => 'indigo'],
                ['label' => 'Abonnés Actifs', 'value' => $stats['active_subscribers'], 'icon' => 'check-circle', 'color' => 'emerald'],
                ['label' => 'Newsletters Envoyées', 'value' => $stats['total_newsletters'], 'icon' => 'mail', 'color' => 'amber'],
                ['label' => 'Taux de croissance', 'value' => $stats['growth_rate'], 'icon' => 'trending-up', 'color' => 'violet'],
            ];
        @endphp

        @foreach($displayStats as $stat)
        <div class="group bg-white dark:bg-slate-800 p-6 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-center justify-between mb-4">
                <div class="p-3 bg-{{ $stat['color'] }}-100 dark:bg-{{ $stat['color'] }}-900/30 rounded-xl group-hover:scale-110 transition-transform">
                    <div class="text-{{ $stat['color'] }}-600 dark:text-{{ $stat['color'] }}-400">
                        @if($stat['icon'] === 'users')
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        @elseif($stat['icon'] === 'check-circle')
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        @elseif($stat['icon'] === 'mail')
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        @else
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                        @endif
                    </div>
                </div>
                <span class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest">{{ $stat['label'] }}</span>
            </div>
            <div class="flex items-end justify-between">
                <div>
                    <span class="text-3xl font-black text-slate-900 dark:text-white tracking-tight">{{ is_numeric($stat['value']) ? number_format($stat['value']) : $stat['value'] }}</span>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Bottom Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        {{-- Recent Newsletters --}}
        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-200 dark:border-slate-700 flex items-center justify-between">
                <h3 class="font-bold text-slate-900 dark:text-white">Dernières newsletters</h3>
                <a href="{{ route('admin.newsletters.index') }}" class="text-xs font-bold text-indigo-600 dark:text-indigo-400 hover:underline px-3 py-1 bg-indigo-50 dark:bg-indigo-900/20 rounded-lg">Voir tout</a>
            </div>
            <div class="divide-y divide-slate-100 dark:divide-slate-700/50">
                @forelse($recentNewsletters as $newsletter)
                <div class="p-4 hover:bg-slate-50 dark:hover:bg-slate-900/30 transition-colors flex items-center gap-4">
                    <div class="w-10 h-10 rounded-xl bg-slate-100 dark:bg-slate-700 flex items-center justify-center text-indigo-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-bold text-slate-900 dark:text-white truncate">{{ $newsletter->subject }}</p>
                        <p class="text-xs text-slate-400 mt-0.5">Envoyée {{ $newsletter->created_at->diffForHumans() }}</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-400">
                        {{ $newsletter->status }}
                    </span>
                </div>
                @empty
                <div class="p-12 text-center text-slate-400">Aucune newsletter envoyée.</div>
                @endforelse
            </div>
        </div>

        {{-- New Subscribers --}}
        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-200 dark:border-slate-700 flex items-center justify-between">
                <h3 class="font-bold text-slate-900 dark:text-white">Nouveaux abonnés</h3>
                <a href="{{ route('admin.subscribers.index') }}" class="text-xs font-bold text-indigo-600 dark:text-indigo-400 hover:underline px-3 py-1 bg-indigo-50 dark:bg-indigo-900/20 rounded-lg">Gérer</a>
            </div>
            <div class="divide-y divide-slate-100 dark:divide-slate-700/50">
                @forelse($recentSubscribers as $subscriber)
                <div class="p-4 hover:bg-slate-50 dark:hover:bg-slate-900/30 transition-colors flex items-center gap-4">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-violet-500 flex items-center justify-center text-white text-xs font-bold shadow-sm">
                        {{ strtoupper(substr($subscriber->name ?? $subscriber->email, 0, 1)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-bold text-slate-900 dark:text-white truncate">{{ $subscriber->email }}</p>
                        <p class="text-xs text-slate-400 mt-0.5">Inscrit {{ $subscriber->created_at->diffForHumans() }}</p>
                    </div>
                    @if($subscriber->is_active)
                        <div class="w-2 h-2 rounded-full bg-emerald-500 shadow-[0_0_8px_rgba(16,185,129,0.5)]"></div>
                    @else
                        <div class="w-2 h-2 rounded-full bg-slate-400 dark:bg-slate-600"></div>
                    @endif
                </div>
                @empty
                <div class="p-12 text-center text-slate-400">Aucun abonné pour le moment.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
