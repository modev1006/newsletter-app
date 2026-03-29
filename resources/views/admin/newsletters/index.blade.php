@extends('layouts.admin')

@section('title', 'Newsletters envoyées')

@section('content')
<div class="space-y-6"
     x-data="{ hasSending: {{ $newsletters->contains('status', 'sending') ? 'true' : 'false' }} }"
     x-init="
       if (hasSending) {
         setInterval(async () => {
           try {
             const response = await fetch(window.location.href);
             const html = await response.text();
             const parser = new DOMParser();
             const doc = parser.parseFromString(html, 'text/html');
             const newTable = doc.querySelector('tbody');
             const newStatus = doc.querySelector('[x-data]');
             if (newTable) document.querySelector('tbody').innerHTML = newTable.innerHTML;
             if (!doc.body.innerHTML.includes('sending')) window.location.reload();
           } catch(e) { console.warn('Poll failed', e); }
         }, 5000);
       }
     ">

    {{-- Header action --}}
    <div class="flex items-center justify-between">
        <div>
            <p class="text-slate-500 dark:text-slate-400 text-sm">Historique de toutes les campagnes envoyées.</p>
        </div>
        <a href="{{ route('admin.newsletters.create') }}"
           class="group flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-700 hover:to-violet-700 text-white text-sm font-semibold rounded-xl shadow-lg shadow-indigo-500/25 hover:shadow-indigo-500/40 transition-all duration-300 hover:-translate-y-0.5 active:translate-y-0">
            <svg class="w-4 h-4 group-hover:rotate-90 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Nouvelle newsletter
        </a>
    </div>

    {{-- Table --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-slate-50 dark:bg-slate-900/50 border-b border-slate-200 dark:border-slate-700">
                        <th class="text-left px-6 py-3 font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider text-[11px]">Sujet</th>
                        <th class="text-left px-6 py-3 font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider text-[11px] hidden sm:table-cell">Statut</th>
                        <th class="text-left px-6 py-3 font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider text-[11px] hidden md:table-cell">Progression</th>
                        <th class="text-left px-6 py-3 font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider text-[11px] hidden lg:table-cell">Date</th>
                        <th class="text-right px-6 py-3 font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider text-[11px]">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50">
                    @forelse($newsletters as $newsletter)
                        <tr class="hover:bg-indigo-50/50 dark:hover:bg-indigo-900/10 transition-colors duration-150 group">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-indigo-500 to-violet-500 flex items-center justify-center text-white flex-shrink-0 shadow-sm group-hover:scale-105 transition-transform duration-300">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="font-semibold text-slate-900 dark:text-white">{{ $newsletter->subject }}</div>
                                        <div class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                                            {{ $newsletter->total_recipients }} destinataire{{ $newsletter->total_recipients > 1 ? 's' : '' }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 hidden sm:table-cell">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold {{ $newsletter->status_color }}">
                                    @if($newsletter->status === 'sending')
                                        <svg class="w-3 h-3 animate-spin" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                                        </svg>
                                    @elseif($newsletter->status === 'sent')
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                    @elseif($newsletter->status === 'failed')
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                    @endif
                                    {{ $newsletter->status_label }}
                                </span>
                            </td>
                            <td class="px-6 py-4 hidden md:table-cell">
                                @if($newsletter->total_recipients > 0)
                                    <div class="flex items-center gap-3">
                                        <div class="flex-1 bg-slate-200 dark:bg-slate-700 rounded-full h-2 max-w-28 overflow-hidden">
                                            <div class="h-2 rounded-full transition-all duration-500
                                                {{ $newsletter->status === 'sent' ? 'bg-gradient-to-r from-emerald-500 to-emerald-400' : ($newsletter->status === 'failed' ? 'bg-gradient-to-r from-red-500 to-red-400' : 'bg-gradient-to-r from-indigo-500 to-violet-500') }}"
                                                 style="width: {{ $newsletter->progress }}%"></div>
                                        </div>
                                        <span class="text-xs font-semibold text-slate-600 dark:text-slate-400 whitespace-nowrap tabular-nums">
                                            {{ $newsletter->sent_count }}/{{ $newsletter->total_recipients }}
                                        </span>
                                    </div>
                                @else
                                    <span class="text-slate-400">—</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-slate-500 dark:text-slate-400 text-xs hidden lg:table-cell">
                                {{ $newsletter->created_at->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('admin.newsletters.show', $newsletter) }}"
                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-indigo-600 dark:text-indigo-400 hover:bg-indigo-50 dark:hover:bg-indigo-900/20 rounded-lg transition-all duration-200 hover:shadow-sm">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    Voir
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center gap-4">
                                    <div class="w-16 h-16 bg-indigo-100 dark:bg-indigo-900/30 rounded-2xl flex items-center justify-center">
                                        <svg class="w-8 h-8 text-indigo-400 dark:text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-slate-600 dark:text-slate-400 text-sm font-medium">Aucune newsletter envoyée pour l'instant.</p>
                                        <a href="{{ route('admin.newsletters.create') }}"
                                           class="inline-flex items-center gap-1 mt-2 text-sm text-indigo-600 dark:text-indigo-400 hover:underline font-semibold">
                                            Envoyer ma première newsletter
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($newsletters->hasPages())
            <div class="px-6 py-4 border-t border-slate-200 dark:border-slate-700">
                {{ $newsletters->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
