@extends('layouts.public')

@section('title', 'Archives des Newsletters')

@section('content')
<div class="min-h-screen bg-slate-50 dark:bg-slate-950 py-16 px-4">
    <div class="max-w-6xl mx-auto">
        <header class="text-center mb-16">
            <h1 class="text-4xl md:text-5xl font-black text-slate-900 dark:text-white mb-4 tracking-tight">
                Archives <span class="text-indigo-600 dark:text-indigo-400">Publiques</span>
            </h1>
            <p class="text-slate-500 dark:text-slate-400 max-w-2xl mx-auto text-lg">
                Parcourez nos précédentes newsletters pour découvrir le contenu exclusif que nous partageons avec notre communauté.
            </p>
        </header>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($newsletters as $newsletter)
                <a href="{{ route('archives.show', $newsletter->slug) }}" 
                   class="group bg-white dark:bg-slate-900 rounded-3xl p-6 border border-slate-200 dark:border-slate-800 shadow-sm hover:shadow-xl hover:border-indigo-500/30 transition-all duration-300 transform hover:-translate-y-2">
                    <div class="mb-4 flex items-center justify-between">
                        <span class="text-[10px] font-bold uppercase tracking-widest text-indigo-500 bg-indigo-50 dark:bg-indigo-900/30 px-2 py-1 rounded-lg">
                            {{ $newsletter->sent_at?->translatedFormat('d M Y') ?? 'Récemment' }}
                        </span>
                        <div class="text-slate-300 dark:text-slate-700 group-hover:text-indigo-500 transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                            </svg>
                        </div>
                    </div>
                    <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-3 group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors">
                        {{ $newsletter->subject }}
                    </h2>
                    <p class="text-slate-500 dark:text-slate-400 text-sm line-clamp-3 mb-6">
                        {{ strip_tags($newsletter->body) }}
                    </p>
                    <div class="flex items-center gap-2 text-xs font-bold text-slate-400 dark:text-slate-500">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        {{ number_format($newsletter->open_count) }} lectures
                    </div>
                </a>
            @empty
                <div class="col-span-full py-20 text-center">
                    <div class="w-20 h-20 bg-slate-100 dark:bg-slate-900 rounded-3xl flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-slate-300 dark:text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-2">Aucune archive publique</h3>
                    <p class="text-slate-500 dark:text-slate-400">Revenez bientôt pour nos premières publications.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-16">
            {{ $newsletters->links() }}
        </div>
    </div>
</div>
@endsection
