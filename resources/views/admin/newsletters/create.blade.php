@extends('layouts.admin')

@section('title', 'Envoyer une newsletter')

@section('content')
<div class="max-w-3xl mx-auto space-y-6" x-data="newsletterPage()">

    {{-- Info banner --}}
    <div class="flex items-center gap-3 p-4 bg-gradient-to-r from-indigo-50 to-violet-50 dark:from-indigo-900/20 dark:to-violet-900/20 border border-indigo-200 dark:border-indigo-800 rounded-2xl">
        <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-violet-500 rounded-xl flex items-center justify-center flex-shrink-0 shadow-lg shadow-indigo-500/25">
            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <p class="text-sm text-indigo-700 dark:text-indigo-300">
            Cette newsletter sera envoyée à
            <strong class="font-bold">{{ number_format($subscriberCount) }} abonné{{ $subscriberCount > 1 ? 's' : '' }} actif{{ $subscriberCount > 1 ? 's' : '' }}</strong>
            via la file d'attente.
        </p>
    </div>

    {{-- Compose / Preview tabs --}}
    <div>
        {{-- Tab buttons --}}
        <div class="flex gap-1 p-1 bg-slate-100 dark:bg-slate-800 rounded-xl mb-6">
            <button @click="activeTab = 'compose'" type="button"
                    :class="activeTab === 'compose' ? 'bg-white dark:bg-slate-700 shadow-sm text-slate-900 dark:text-white' : 'text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-300'"
                    class="flex-1 flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-semibold rounded-lg transition-all duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Composer
            </button>
            <button @click="openPreview()" type="button"
                    :class="activeTab === 'preview' ? 'bg-white dark:bg-slate-700 shadow-sm text-slate-900 dark:text-white' : 'text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-300'"
                    class="flex-1 flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-semibold rounded-lg transition-all duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
                Aperçu
            </button>
        </div>

        {{-- Compose tab --}}
        <div x-show="activeTab === 'compose'">
            {{-- Form --}}
            <form method="POST" action="{{ route('admin.newsletters.store') }}" id="newsletterForm"
                  @submit.prevent="showConfirmation = true">

                @csrf

                <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden">
                    {{-- Card header --}}
                    <div class="px-6 py-5 border-b border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/30">
                        <h2 class="font-bold text-slate-900 dark:text-white text-lg">Composer la newsletter</h2>
                        <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">L'envoi sera traité en arrière-plan via les queues.</p>
                    </div>

                    <div class="p-6 space-y-5">

                        {{-- Subject --}}
                        <div>
                            <label for="subject" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">
                                Sujet de l'email <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="text"
                                id="subject"
                                name="subject"
                                value="{{ old('subject') }}"
                                placeholder="Ex: Nos actualités de mars 2026"
                                required
                                maxlength="255"
                                class="w-full px-4 py-3 rounded-xl border text-sm transition-all
                                       @error('subject') border-red-400 dark:border-red-500 focus:ring-red-500
                                       @else border-slate-300 dark:border-slate-600 focus:border-indigo-500 dark:focus:border-indigo-400 focus:ring-indigo-500/20 @enderror
                                       bg-slate-50 dark:bg-slate-900 text-slate-900 dark:text-white placeholder-slate-400
                                       focus:outline-none focus:ring-2"
                            >
                            @error('subject')
                                <p class="mt-1.5 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Target Audience & Options --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 py-4 border-y border-slate-100 dark:border-slate-700/50">
                            {{-- Segmentation --}}
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-3">
                                    Segments cibles (Optionnel)
                                </label>
                                
                                @if($tags->isEmpty())
                                    <div class="p-4 rounded-xl border border-dashed border-slate-300 dark:border-slate-700 text-center text-xs text-slate-500">
                                        Aucun segment créé. <a href="{{ route('admin.tags.index') }}" class="text-indigo-600 hover:underline">Créer des tags</a> pour cibler votre audience.
                                    </div>
                                @else
                                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                                        @foreach($tags as $tag)
                                            <label class="relative flex items-center gap-3 p-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/30 cursor-pointer hover:bg-white dark:hover:bg-slate-800 transition-all group">
                                                <input type="checkbox" name="tag_ids[]" value="{{ $tag->id }}" 
                                                       @change="updateAudienceCount()"
                                                       class="w-4 h-4 text-indigo-600 border-slate-300 rounded focus:ring-indigo-500">
                                                <div class="flex flex-col">
                                                    <span class="text-sm font-bold text-slate-900 dark:text-white">{{ $tag->name }}</span>
                                                    <span class="text-[10px] text-slate-400">{{ $tag->subscribers_count ?? 0 }} abonnés</span>
                                                </div>
                                                <div class="absolute right-3 top-1/2 -translate-y-1/2 w-2 h-2 rounded-full opacity-50 group-hover:opacity-100 transition-opacity" style="background-color: {{ $tag->color }}"></div>
                                            </label>
                                        @endforeach
                                    </div>
                                    <p class="mt-3 text-[11px] text-slate-400 italic">
                                        Si aucun segment n'est coché, la newsletter sera envoyée à <strong>tous les abonnés actifs</strong>.
                                    </p>
                                @endif
                            </div>

                            {{-- Visibility --}}
                            <div class="md:col-span-1">
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">
                                    Archives Publiques
                                </label>
                                <div class="flex items-center gap-2 px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-xl bg-slate-50 dark:bg-slate-900">
                                    <input type="checkbox" name="is_public" id="is_public" value="1" 
                                           class="w-4 h-4 text-indigo-600 border-slate-300 rounded focus:ring-indigo-500">
                                    <label for="is_public" class="text-sm text-slate-600 dark:text-slate-400">
                                        Publier sur le site
                                    </label>
                                </div>
                            </div>
                        </div>

                        {{-- Scheduling --}}
                        <div class="p-4 bg-indigo-50/50 dark:bg-indigo-900/10 rounded-2xl border border-indigo-100 dark:border-indigo-800/30">
                            <label for="scheduled_at" class="flex items-center gap-2 text-sm font-bold text-indigo-900 dark:text-indigo-300 mb-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Programmer l'envoi (Optionnel)
                            </label>
                            <input type="datetime-local" id="scheduled_at" name="scheduled_at" 
                                   class="w-full px-4 py-2.5 rounded-xl border border-indigo-200 dark:border-indigo-800 bg-white dark:bg-slate-900 text-sm focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all">
                            <p class="mt-2 text-[11px] text-indigo-600/70 dark:text-indigo-400/50">
                                Laissez vide pour envoyer immédiatement.
                            </p>
                        </div>

                        {{-- Body (rich editor) --}}
                        <div x-data="richEditor()">
                            <div class="flex items-center justify-between mb-1.5">
                                <label for="body_editor" class="block text-sm font-medium text-slate-700 dark:text-slate-300">
                                    Contenu email <span class="text-red-500">*</span>
                                </label>
                                {{-- Template Selector --}}
                                <select @change="applyTemplate($event.target.value)" 
                                        class="text-[10px] font-bold uppercase tracking-wider bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 border-none rounded-lg px-2 py-1 outline-none cursor-pointer">
                                    <option value="">✨ Utiliser un modèle</option>
                                    <option value="announcement">📢 Annonce produit</option>
                                    <option value="weekly">📅 Récap Hebdomadaire</option>
                                </select>
                            </div>

                            {{-- Simple rich textarea with toolbar --}}
                            <div class="border rounded-xl overflow-hidden @error('body') border-red-400 dark:border-red-500 @else border-slate-300 dark:border-slate-600 @enderror">
                                {{-- Toolbar --}}
                                <div class="flex flex-wrap items-center gap-1 p-2 bg-slate-50 dark:bg-slate-900 border-b border-slate-200 dark:border-slate-700">
                                    <button type="button" @click="execCmd('bold')" title="Gras"
                                            class="p-1.5 rounded-lg text-slate-600 dark:text-slate-400 hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M15.6 10.79c.97-.67 1.65-1.77 1.65-2.79 0-2.26-1.75-4-4-4H7v14h7.04c2.09 0 3.71-1.7 3.71-3.79 0-1.52-.86-2.82-2.15-3.42zM10 6.5h3c.83 0 1.5.67 1.5 1.5s-.67 1.5-1.5 1.5h-3v-3zm3.5 9H10v-3h3.5c.83 0 1.5.67 1.5 1.5s-.67 1.5-1.5 1.5z"/></svg>
                                    </button>
                                    <button type="button" @click="execCmd('italic')" title="Italique"
                                            class="p-1.5 rounded-lg text-slate-600 dark:text-slate-400 hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M10 4v3h2.21l-3.42 8H6v3h8v-3h-2.21l3.42-8H18V4h-8z"/></svg>
                                    </button>
                                    <button type="button" @click="execCmd('underline')" title="Souligné"
                                            class="p-1.5 rounded-lg text-slate-600 dark:text-slate-400 hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 17c3.31 0 6-2.69 6-6V3h-2.5v8c0 1.93-1.57 3.5-3.5 3.5S8.5 12.93 8.5 11V3H6v8c0 3.31 2.69 6 6 6zm-7 2v2h14v-2H5z"/></svg>
                                    </button>
                                    <div class="w-px h-5 bg-slate-300 dark:bg-slate-600 mx-1"></div>
                                    <button type="button" @click="execCmd('insertUnorderedList')" title="Liste"
                                            class="p-1.5 rounded-lg text-slate-600 dark:text-slate-400 hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M4 10.5c-.83 0-1.5.67-1.5 1.5s.67 1.5 1.5 1.5 1.5-.67 1.5-1.5-.67-1.5-1.5-1.5zm0-6c-.83 0-1.5.67-1.5 1.5S3.17 7.5 4 7.5 5.5 6.83 5.5 6 4.83 4.5 4 4.5zm0 12c-.83 0-1.5.68-1.5 1.5s.68 1.5 1.5 1.5 1.5-.68 1.5-1.5-.67-1.5-1.5-1.5zM7 19h14v-2H7v2zm0-6h14v-2H7v2zm0-8v2h14V5H7z"/></svg>
                                    </button>
                                    <div class="w-px h-5 bg-slate-300 dark:bg-slate-600 mx-1"></div>
                                    <button type="button" @click="execCmd('formatBlock', 'h2')" title="Titre"
                                            class="p-1.5 rounded-lg text-slate-600 dark:text-slate-400 hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors text-xs font-bold">
                                        H2
                                    </button>
                                    <button type="button" @click="execCmd('formatBlock', 'p')" title="Paragraphe"
                                            class="p-1.5 rounded-lg text-slate-600 dark:text-slate-400 hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors text-xs">P</button>
                                </div>

                                {{-- Editable area --}}
                                <div
                                    id="body_editor"
                                    contenteditable="true"
                                    x-ref="editor"
                                    @input="syncContent()"
                                    class="min-h-64 p-4 text-sm text-slate-900 dark:text-white bg-white dark:bg-slate-800 focus:outline-none prose dark:prose-invert max-w-none"
                                    style="line-height: 1.7"
                                >{!! old('body') !!}</div>
                            </div>

                            {{-- Hidden textarea for form submission --}}
                            <textarea name="body" id="body" x-ref="hiddenBody" class="hidden">{{ old('body') }}</textarea>

                            @error('body')
                                <p class="mt-1.5 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror

                            <p class="mt-1.5 text-xs text-slate-400 dark:text-slate-500">
                                💡 Les balises HTML sont supportées. Un lien de désinscription sera ajouté automatiquement.
                            </p>
                        </div>
                    </div>

                    {{-- Card footer --}}
                    <div class="px-6 py-4 bg-slate-50 dark:bg-slate-900/50 border-t border-slate-200 dark:border-slate-700 flex items-center gap-3">
                        <a href="{{ route('admin.newsletters.index') }}"
                           class="px-4 py-2.5 text-sm font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 rounded-xl border border-slate-300 dark:border-slate-600 transition-colors">
                            Annuler
                        </a>
                        <button
                            type="submit"
                            :disabled="sending"
                            class="flex items-center gap-2 px-6 py-2.5 bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-700 hover:to-violet-700 disabled:opacity-70 disabled:cursor-not-allowed text-white text-sm font-bold rounded-xl shadow-lg shadow-indigo-500/25 hover:shadow-indigo-500/40 transition-all duration-300 hover:-translate-y-0.5 active:translate-y-0"
                        >
                            <svg x-show="sending" x-cloak class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                            </svg>
                            <svg x-show="!sending" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                            </svg>
                            <span x-text="sending ? 'Mise en file...' : `Envoyer à ${subscriberCount} abonnés`"></span>
                        </button>
                    </div>
                </div>
            </form>
        </div>

        {{-- Preview tab --}}
        <div x-show="activeTab === 'preview'" x-cloak>
            <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden">
                {{-- Simulated email header --}}
                <div class="bg-gradient-to-r from-indigo-600 to-violet-600 px-8 py-6 text-center">
                    <div class="inline-flex items-center justify-center w-12 h-12 bg-white/20 backdrop-blur rounded-xl mb-3">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <p class="text-white font-bold text-lg">{{ config('app.name') }}</p>
                    <p class="text-white/70 text-sm mt-1">Aperçu du rendu email</p>
                </div>

                {{-- Simulated email body --}}
                <div class="p-8">
                    <p class="text-slate-500 dark:text-slate-400 text-sm mb-4">Bonjour <strong class="text-slate-700 dark:text-slate-300">[Prénom de l'abonné]</strong>,</p>
                    <div class="prose dark:prose-invert max-w-none text-sm" id="preview_content">
                        <p class="text-slate-400 italic">Chargeant l'aperçu...</p>
                    </div>

                    <hr class="my-6 border-slate-200 dark:border-slate-700">

                    <p class="text-xs text-slate-400 dark:text-slate-500 italic">
                        Vous recevez cet email car vous êtes abonné à notre newsletter. Un lien de désinscription sera ajouté automatiquement.
                    </p>
                </div>

                {{-- Simulated email footer --}}
                <div class="bg-slate-50 dark:bg-slate-900/50 border-t border-slate-200 dark:border-slate-700 px-8 py-4 text-center">
                    <p class="text-xs text-slate-400 dark:text-slate-500">
                        © {{ date('Y') }} {{ config('app.name') }} · <span class="underline cursor-not-allowed">Se désabonner</span>
                    </p>
                </div>
            </div>
        </div>

    </div>

    {{-- Send confirmation modal --}}
    <div x-show="showConfirmation" x-cloak
         class="fixed inset-0 z-[60] flex items-center justify-center p-4"
         @keyup.escape.window="showConfirmation = false">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="showConfirmation = false"
             x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"></div>
        <div class="relative bg-white dark:bg-slate-800 rounded-3xl p-8 max-w-sm w-full border border-slate-200 dark:border-slate-700 shadow-2xl"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95 translate-y-4"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0">
            <div class="text-center">
                <div class="w-16 h-16 bg-gradient-to-br from-indigo-100 to-violet-100 dark:from-indigo-900/30 dark:to-violet-900/30 rounded-2xl flex items-center justify-center mx-auto mb-5">
                    <svg class="w-8 h-8 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                    </svg>
                </div>
                <h3 class="font-bold text-xl text-slate-900 dark:text-white mb-2">Prêt à envoyer ?</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 mb-8">
                    Cette newsletter sera envoyée à <strong class="text-slate-900 dark:text-white">{{ number_format($subscriberCount) }}</strong> abonnés. Cette action ne peut pas être annulée.
                </p>
                <div class="flex flex-col gap-3">
                    <button @click="showConfirmation = false; submitFormNow()" type="button"
                            class="w-full px-6 py-3.5 text-sm font-bold rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-700 hover:to-violet-700 text-white shadow-lg shadow-indigo-500/25 transition-all duration-200 active:scale-95">
                        Confirmer et envoyer
                    </button>
                    <button @click="showConfirmation = false" type="button"
                            class="w-full px-6 py-3 text-sm font-medium rounded-xl text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors">
                        Annuler
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
function richEditor() {
    return {
        templates: {
            announcement: `<h2>🚀 Grande nouvelle !</h2><p>Nous sommes ravis de vous annoncer le lancement de notre nouveau service. Profitez d'une offre exclusive dès aujourd'hui.</p><div style="text-align:center;padding:20px;"><a href="#" style="background:#4f46e5;color:white;padding:12px 24px;border-radius:10px;text-decoration:none;font-weight:bold;">Découvrir maintenant</a></div>`,
            weekly: `<h2>📅 Votre récapitulatif de la semaine</h2><p>Voici ce que vous avez manqué ces derniers jours :</p><ul><li>🎯 Article de blog : Comment optimiser son flux de travail</li><li>💡 Astuce : Utiliser Laravel comme un pro</li><li>🎁 Bonus : Télécharger notre nouveau guide</li></ul>`
        },
        execCmd(cmd, value = null) {
            document.execCommand(cmd, false, value);
            this.$refs.editor.focus();
            this.syncContent();
        },
        syncContent() {
            this.$refs.hiddenBody.value = this.$refs.editor.innerHTML;
        },
        applyTemplate(key) {
            if (key && this.templates[key]) {
                if (confirm('Remplacer le contenu actuel par ce modèle ?')) {
                    this.$refs.editor.innerHTML = this.templates[key];
                    this.syncContent();
                }
            }
        }
    }
}

function newsletterPage() {
    return {
        activeTab: 'compose',
        sending: false,
        showConfirmation: false,
        subscriberCount: {{ $subscriberCount }},
        openPreview() {
            this.activeTab = 'preview';
            const content = document.getElementById('body_editor').innerHTML;
            document.getElementById('preview_content').innerHTML = content || '<p class="text-slate-400 italic">Le contenu est vide...</p>';
        },
        updateAudienceCount() {
            const checkboxes = document.querySelectorAll('input[name="tag_ids[]"]:checked');
            const selectedIds = Array.from(checkboxes).map(cb => cb.value);

            // Appeler l'API pour récupérer le compte réel
            fetch('{{ route("admin.subscribers.audience-count") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ tag_ids: selectedIds })
            })
            .then(res => res.json())
            .then(data => {
                this.subscriberCount = data.count;
            })
            .catch(err => console.error('Erreur lors du calcul de l\'audience:', err));
        },
        submitFormNow() {
            const editor = document.getElementById('body_editor');
            const hiddenBody = document.getElementById('body');
            
            if (hiddenBody) {
                hiddenBody.value = editor.innerHTML;
            }

            if (!editor.innerHTML.trim() || editor.innerHTML === '<br>') {
                alert('Le contenu de la newsletter est obligatoire.');
                return;
            }

            this.sending = true;
            document.getElementById('newsletterForm').submit();
        }
    }
}
</script>
@endsection
