@extends('layouts.admin')

@section('title', 'Abonnés')

@section('content')
<div class="space-y-6">

    {{-- Stats cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        {{-- Total --}}
        <div class="group relative bg-white dark:bg-slate-800 rounded-2xl p-6 border border-slate-200 dark:border-slate-700 shadow-sm hover:shadow-lg transition-all duration-300 overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-br from-indigo-500/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
            <div class="relative flex items-center justify-between mb-3">
                <span class="text-sm font-medium text-slate-500 dark:text-slate-400">Total abonnés</span>
                <div class="w-11 h-11 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-500/25 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
            </div>
            <p class="relative text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">{{ number_format($totalCount) }}</p>
            <p class="relative text-xs text-slate-400 dark:text-slate-500 mt-1">inscrits au total</p>
        </div>

        {{-- Active --}}
        <div class="group relative bg-white dark:bg-slate-800 rounded-2xl p-6 border border-slate-200 dark:border-slate-700 shadow-sm hover:shadow-lg transition-all duration-300 overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-br from-emerald-500/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
            <div class="relative flex items-center justify-between mb-3">
                <span class="text-sm font-medium text-slate-500 dark:text-slate-400">Abonnés actifs</span>
                <div class="w-11 h-11 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl flex items-center justify-center shadow-lg shadow-emerald-500/25 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            <p class="relative text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">{{ number_format($activeCount) }}</p>
            <p class="relative text-xs text-emerald-500 dark:text-emerald-400 mt-1 font-medium">● prêts à recevoir</p>
        </div>

        {{-- Rate --}}
        <div class="group relative bg-white dark:bg-slate-800 rounded-2xl p-6 border border-slate-200 dark:border-slate-700 shadow-sm hover:shadow-lg transition-all duration-300 sm:col-span-2 lg:col-span-1 overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-br from-amber-500/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
            <div class="relative flex items-center justify-between mb-3">
                <span class="text-sm font-medium text-slate-500 dark:text-slate-400">Taux activation</span>
                <div class="w-11 h-11 bg-gradient-to-br from-amber-500 to-orange-500 rounded-xl flex items-center justify-center shadow-lg shadow-amber-500/25 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                    </svg>
                </div>
            </div>
            @php $rate = $totalCount > 0 ? round(($activeCount / $totalCount) * 100) : 0; @endphp
            <p class="relative text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">{{ $rate }}%</p>
            <div class="relative mt-2 w-full bg-slate-200 dark:bg-slate-700 rounded-full h-1.5">
                <div class="bg-gradient-to-r from-amber-500 to-orange-500 h-1.5 rounded-full transition-all duration-700" style="width: {{ $rate }}%"></div>
            </div>
        </div>
    </div>

    {{-- Table card --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden"
         x-data="subscriberTable()">

        {{-- Table header --}}
        <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700 flex flex-col sm:flex-row items-start sm:items-center gap-3">
            <div class="flex-1">
                <h2 class="font-bold text-slate-900 dark:text-white">Liste des abonnés</h2>
                <p class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">Gérez vos abonnés et exportez les données</p>
            </div>

            {{-- Status filter tabs --}}
            <div class="flex items-center gap-1 p-1 bg-slate-100 dark:bg-slate-900 rounded-xl">
                <a href="{{ route('admin.subscribers.index', array_merge(request()->only('search'), ['status' => 'all'])) }}"
                   class="px-3 py-1.5 text-xs font-semibold rounded-lg transition-all duration-200 {{ (!request('status') || request('status') === 'all') ? 'bg-white dark:bg-slate-700 text-slate-900 dark:text-white shadow-sm' : 'text-slate-500 dark:text-slate-400 hover:text-slate-700' }}">
                    Tous
                </a>
                <a href="{{ route('admin.subscribers.index', array_merge(request()->only('search'), ['status' => 'active'])) }}"
                   class="px-3 py-1.5 text-xs font-semibold rounded-lg transition-all duration-200 {{ request('status') === 'active' ? 'bg-white dark:bg-slate-700 text-emerald-600 dark:text-emerald-400 shadow-sm' : 'text-slate-500 dark:text-slate-400 hover:text-slate-700' }}">
                    Actifs
                </a>
                <a href="{{ route('admin.subscribers.index', array_merge(request()->only('search'), ['status' => 'inactive'])) }}"
                   class="px-3 py-1.5 text-xs font-semibold rounded-lg transition-all duration-200 {{ request('status') === 'inactive' ? 'bg-white dark:bg-slate-700 text-slate-600 dark:text-slate-300 shadow-sm' : 'text-slate-500 dark:text-slate-400 hover:text-slate-700' }}">
                    Inactifs
                </a>
            </div>
            <div class="flex items-center gap-3 w-full sm:w-auto">
                {{-- Search --}}
                <div class="relative flex-1 sm:flex-none">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <form method="GET" action="{{ route('admin.subscribers.index') }}" x-ref="searchForm">
                        @if(request('status'))
                            <input type="hidden" name="status" value="{{ request('status') }}">
                        @endif
                        <input
                            type="search"
                            name="search"
                            value="{{ $search }}"
                            placeholder="Rechercher..."
                            @input.debounce.400ms="$refs.searchForm.submit()"
                            x-ref="searchInput"
                            class="pl-9 pr-4 py-2.5 text-sm rounded-xl border border-slate-300 dark:border-slate-600 bg-slate-50 dark:bg-slate-900 text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 dark:focus:border-indigo-400 w-full sm:w-64 transition-all"
                        >
                    </form>
                </div>

                {{-- Export CSV --}}
                <a href="{{ route('admin.subscribers.export') }}"
                   class="flex items-center gap-2 px-4 py-2.5 text-sm font-medium rounded-xl bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-600 transition-all duration-200 hover:shadow-md flex-shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    CSV
                </a>
            </div>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-slate-50 dark:bg-slate-900/50 border-b border-slate-200 dark:border-slate-700">
                        <th class="text-left px-6 py-3 font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider text-[11px]">#</th>
                        <th class="text-left px-6 py-3 font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider text-[11px]">Email</th>
                        <th class="text-left px-6 py-3 font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider text-[11px] hidden sm:table-cell">Nom</th>
                        <th class="text-left px-6 py-3 font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider text-[11px] hidden md:table-cell">Segments</th>
                        <th class="text-left px-6 py-3 font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider text-[11px] hidden md:table-cell">Statut</th>
                        <th class="text-left px-6 py-3 font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider text-[11px] hidden lg:table-cell">Inscrit le</th>
                        <th class="text-right px-6 py-3 font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider text-[11px]">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50">
                    @forelse($subscribers as $subscriber)
                        <tr class="hover:bg-indigo-50/50 dark:hover:bg-indigo-900/10 transition-colors duration-150 group">
                            <td class="px-6 py-4 text-slate-400 dark:text-slate-500 text-xs font-mono">{{ $subscriber->id }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-gradient-to-br from-indigo-500 to-violet-500 flex items-center justify-center text-white text-xs font-bold flex-shrink-0 shadow-sm">
                                        {{ strtoupper(substr($subscriber->name ?? $subscriber->email, 0, 1)) }}
                                    </div>
                                    <span class="font-medium text-slate-900 dark:text-white">{{ $subscriber->email }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-slate-600 dark:text-slate-400 hidden sm:table-cell">
                                {{ $subscriber->name ?? '—' }}
                            </td>
                            <td class="px-6 py-4 hidden md:table-cell">
                                <div class="flex flex-wrap gap-1">
                                    @forelse($subscriber->tags as $tag)
                                        <span class="inline-flex px-1.5 py-0.5 rounded text-[10px] font-bold text-white shadow-sm" style="background-color: {{ $tag->color }}">
                                            {{ $tag->name }}
                                        </span>
                                    @empty
                                        <span class="text-[10px] text-slate-400">Aucun</span>
                                    @endforelse
                                </div>
                            </td>
                            <td class="px-6 py-4 hidden md:table-cell">
                                @if($subscriber->is_active)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                        Actif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-400">
                                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                        Inactif
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-slate-500 dark:text-slate-400 text-xs hidden lg:table-cell">
                                <span title="{{ $subscriber->created_at->format('d/m/Y à H:i') }}">{{ $subscriber->created_at->diffForHumans() }}</span>
                            </td>
                            <td class="px-6 py-4 text-right flex items-center justify-end gap-2">
                                <button
                                    @click="openTagsModal({{ $subscriber->id }}, '{{ addslashes($subscriber->email) }}', {{ $subscriber->tags->pluck('id') }})"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-indigo-600 dark:text-indigo-400 hover:bg-indigo-50 dark:hover:bg-indigo-900/20 rounded-lg sm:opacity-0 sm:group-hover:opacity-100 transition-all duration-200"
                                >
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                    </svg>
                                    Étiquettes
                                </button>
                                <button
                                    @click="confirmDelete({{ $subscriber->id }}, '{{ addslashes($subscriber->email) }}')"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg sm:opacity-0 sm:group-hover:opacity-100 transition-all duration-200"
                                >
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                    Supprimer
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center gap-3">
                                    <div class="w-16 h-16 bg-slate-100 dark:bg-slate-700 rounded-2xl flex items-center justify-center">
                                        <svg class="w-8 h-8 text-slate-300 dark:text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                    </div>
                                    <p class="text-slate-500 dark:text-slate-400 text-sm font-medium">
                                        {{ $search ? 'Aucun résultat pour "' . $search . '"' : 'Aucun abonné pour l\'instant.' }}
                                    </p>
                                    @if($search)
                                        <a href="{{ route('admin.subscribers.index') }}" class="text-xs text-indigo-600 hover:underline font-medium">Effacer la recherche</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($subscribers->hasPages())
            <div class="px-6 py-4 border-t border-slate-200 dark:border-slate-700">
                {{ $subscribers->links() }}
            </div>
        @endif

        {{-- Manage tags modal --}}
        <div x-show="showTagsModal" x-cloak
             class="fixed inset-0 z-50 flex items-center justify-center p-4"
             @keyup.escape.window="showTagsModal = false">
            <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" @click="showTagsModal = false"
                 x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"></div>
            <div class="relative bg-white dark:bg-slate-800 rounded-3xl shadow-2xl overflow-hidden w-full max-w-md border border-slate-200 dark:border-slate-700"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100">
                
                <div class="px-8 py-6 border-b border-slate-100 dark:border-slate-700">
                    <h3 class="font-black text-xl text-slate-900 dark:text-white">Gérer les segments</h3>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-1" x-text="`Attribuer des étiquettes à ${activeEmail}`"></p>
                </div>

                <form :action="`/admin/subscribers/${activeId}/tags`" method="POST">
                    @csrf @method('PATCH')
                    <div class="p-8 space-y-4">
                        <div class="grid grid-cols-1 gap-3">
                            @foreach($allTags as $tag)
                                <label class="flex items-center gap-3 p-4 rounded-2xl border border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/30 cursor-pointer hover:bg-slate-100 dark:hover:bg-slate-900 transition-colors">
                                    <input type="checkbox" name="tag_ids[]" value="{{ $tag->id }}"
                                           :checked="selectedTags.includes({{ $tag->id }})"
                                           class="w-5 h-5 text-indigo-600 rounded-lg border-slate-300 focus:ring-indigo-500">
                                    <div class="flex items-center gap-2">
                                        <div class="w-2 h-2 rounded-full" style="background-color: {{ $tag->color }}"></div>
                                        <span class="font-bold text-slate-800 dark:text-slate-200">{{ $tag->name }}</span>
                                    </div>
                                </label>
                            @endforeach
                        </div>

                        @if($allTags->isEmpty())
                            <p class="text-center py-8 text-slate-400 text-sm">Aucun segment n'a été créé.</p>
                        @endif
                    </div>

                    <div class="px-8 py-6 bg-slate-50 dark:bg-slate-900/50 border-t border-slate-100 dark:border-slate-700 flex gap-3">
                        <button type="button" @click="showTagsModal = false"
                                class="flex-1 px-4 py-3 text-sm font-bold rounded-2xl border border-slate-300 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-white dark:hover:bg-slate-800 transition-all">
                            Annuler
                        </button>
                        <button type="submit"
                                class="flex-1 px-4 py-3 text-sm font-black rounded-2xl bg-indigo-600 hover:bg-indigo-700 text-white shadow-lg shadow-indigo-500/20 transition-all active:scale-95">
                            Enregistrer
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Delete confirmation modal --}}
        <div x-show="showModal" x-cloak
             class="fixed inset-0 z-50 flex items-center justify-center p-4"
             @keyup.escape.window="showModal = false">
            <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" @click="showModal = false"
                 x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"></div>
            <div class="relative bg-white dark:bg-slate-800 rounded-2xl shadow-2xl p-6 w-full max-w-sm border border-slate-200 dark:border-slate-700"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100">
                <div class="flex items-center gap-4 mb-5">
                    <div class="w-12 h-12 bg-red-100 dark:bg-red-900/30 rounded-2xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-900 dark:text-white">Supprimer l'abonné</h3>
                        <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5" x-text="`Confirmer la suppression de ${deleteEmail} ?`"></p>
                    </div>
                </div>
                <div class="flex gap-3">
                    <button @click="showModal = false"
                            class="flex-1 px-4 py-2.5 text-sm font-medium rounded-xl border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                        Annuler
                    </button>
                    <form :action="`/admin/subscribers/${deleteId}`" method="POST" class="flex-1">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="w-full px-4 py-2.5 text-sm font-medium rounded-xl bg-red-600 hover:bg-red-700 text-white transition-all duration-200 hover:shadow-lg hover:shadow-red-500/25">
                            Supprimer
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function subscriberTable() {
    return {
        showModal: false,
        showTagsModal: false,
        deleteId: null,
        deleteEmail: '',
        activeId: null,
        activeEmail: '',
        selectedTags: [],
        confirmDelete(id, email) {
            this.deleteId = id;
            this.deleteEmail = email;
            this.showModal = true;
        },
        openTagsModal(id, email, tags) {
            this.activeId = id;
            this.activeEmail = email;
            this.selectedTags = tags;
            this.showTagsModal = true;
        }
    }
}
</script>
@endsection
