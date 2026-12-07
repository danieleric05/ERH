@extends('layouts.erh')

@push('styles')
    <link rel="stylesheet" href="{{ asset('rhassets/vendor/select2/select2.css') }}">
@endpush

@section('content')

<div class="p-6">
    <!-- Header Section -->
    <div class="mb-8">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-4">
            <h1 class="text-3xl font-bold text-text-primary">Ajouter un Travailleur</h1>
            <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('liste_tous_travailleurs') }}"
               class="px-4 py-2 bg-slate-200 hover:bg-slate-300 text-text-primary rounded-lg text-sm font-medium transition flex items-center gap-2 self-start md:self-auto">
                <i class="fa fa-arrow-left"></i> Retour
            </a>
        </div>

        <!-- Breadcrumb -->
        <nav class="flex items-center space-x-2 text-sm text-text-secondary">
            <a href="{{ route('dashboard') }}" class="hover:text-primary-accent flex items-center gap-1">
                <i class="icon-home"></i> Accueil
            </a>
            <span>/</span>
            <a href="{{ route('liste_tous_travailleurs') }}" class="hover:text-primary-accent">
                Travailleurs
            </a>
            <span>/</span>
            <span class="text-text-primary font-medium">Ajouter travailleur</span>
        </nav>
    </div>

    <!-- Messages -->
    @include('success')
    @include('errors')

    <!-- Form Container -->
    <div class="bg-white rounded-lg shadow-lg-soft p-8">
        <h2 class="text-xl font-bold text-text-primary mb-6">Étape 1 : Enregistrement du travailleur</h2>

        <form action="{{ url('post_travailleur') }}" method="POST"
              x-data="initializeForm(@js($sugg_journalier), @js($sugg_embauche))">
            @csrf

            <!-- Grid Layout -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

                <!-- Matricule -->
                <div>
                    <label for="matricule" class="block text-sm font-medium text-text-primary mb-2">Matricule</label>
                    <input required type="text" name="matricule" id="matricule"
                        value="{{ old('matricule', $sugg_journalier) }}"
                        placeholder="Le matricule"
                        class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-accent font-bold text-text-primary"
                        maxlength="50" :disabled="stagiaire" :class="stagiaire && 'bg-slate-100'">
                    <p x-show="stagiaire" class="text-xs text-text-secondary mt-1">Pas de matricule pour un stagiaire</p>
                    <input type="hidden" name="matricule_suggere" id="matricule_suggere" value="{{ old('matricule_suggere', $sugg_journalier) }}">
                </div>

                <!-- Nom -->
                <div>
                    <label for="nom" class="block text-sm font-medium text-text-primary mb-2">Nom</label>
                    <input required type="text" name="nom" id="nom"
                        placeholder="Nom"
                        class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-accent uppercase"
                        @input="$el.value = $el.value.toUpperCase()">
                    <input type="hidden" value="{{ $maj_big }}" name="matri_quatre">
                </div>

                <!-- Prénom -->
                <div>
                    <label for="prenom" class="block text-sm font-medium text-text-primary mb-2">Prénoms</label>
                    <input required type="text" name="prenom" id="prenom"
                        placeholder="Prénoms"
                        class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-accent uppercase"
                        maxlength="150"
                        @input="$el.value = $el.value.toUpperCase()">
                </div>

                <!-- Date de naissance -->
                <div>
                    <label for="datenaissance" class="block text-sm font-medium text-text-primary mb-2">Date de naissance</label>
                    <input required type="date" name="datenaissance" id="datenaissance"
                        class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-accent">
                </div>

                <!-- Situation matrimoniale -->
                <div>
                    <label for="situation_mat" class="block text-sm font-medium text-text-primary mb-2">Situation matrimoniale</label>
                    <select required name="situation_mat" id="situation_mat"
                        class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-accent bg-white">
                        <option value="">-SÉLECTIONNER-</option>
                        <option value="Celibataire">Célibataire</option>
                        <option value="Marie">Marié(e)</option>
                    </select>
                </div>

                <!-- Unité -->
                <div>
                    <label for="uniteid" class="block text-sm font-medium text-text-primary mb-2">Unité</label>
                    <select required name="uniteid" id="uniteid" class="select2 w-full"
                        data-placeholder="-SÉLECTIONNER-">
                        <option value=""></option>
                        @foreach($data_unites as $unite)
                            <option value="{{ $unite->id }}">{{ $unite->label }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Département -->
                <div>
                    <label for="departementid" class="block text-sm font-medium text-text-primary mb-2">Département</label>
                    <select required name="departementid" id="departementid" class="select2 w-full"
                        data-placeholder="-SÉLECTIONNER-">
                        <option value=""></option>
                        @foreach($data_departements as $depart)
                            <option value="{{ $depart->id }}">{{ $depart->label }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Équipe -->
                <div>
                    <label for="equipeid" class="block text-sm font-medium text-text-primary mb-2">Équipe</label>
                    <select required name="equipeid" id="equipeid" class="select2 w-full"
                        data-placeholder="-SÉLECTIONNER-">
                        <option value=""></option>
                        @foreach($data_equipes as $equipe)
                            <option value="{{ $equipe->id }}">{{ $equipe->label }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Pays -->
                <div>
                    <label for="paysid" class="block text-sm font-medium text-text-primary mb-2">Pays</label>
                    <select required name="paysid" id="paysid" class="select2 w-full"
                        data-placeholder="-SÉLECTIONNER-">
                        <option value=""></option>
                        @foreach($data_pays as $pays)
                            <option value="{{ $pays->id }}" data-nationalite="{{ $pays->nationalite }}">{{ $pays->label }}</option>
                        @endforeach
                    </select>
                </div>

                @include('travailleur._nationalite')

                <!-- Type Contrat -->
                <div>
                    <label for="idtype_contrat" class="block text-sm font-medium text-text-primary mb-2">Type Contrat</label>
                    <select required name="idtype_contrat" id="idtype_contrat"
                        class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-accent bg-white"
                        @change="handleContractTypeChange($event)">
                        <option value="">-SÉLECTIONNER-</option>
                        @foreach($data_typecontrat as $contrat)
                            <option value="{{ $contrat->id }}">{{ $contrat->label }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Étape suivante -->
                <div>
                    <label for="etapeid" class="block text-sm font-medium text-text-primary mb-2">Étape suivante ?</label>
                    <select required name="etapeid" id="etapeid"
                        class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-accent bg-white">
                        <option value="">-SÉLECTIONNER-</option>
                        <option value="1">Oui</option>
                        <option value="0">Non</option>
                    </select>
                </div>

                <!-- Date d'embauche CDI/CDD -->
                <div x-show="showEmbaucheContrat" style="display: none">
                    <label for="date_embauche_contrat_new" class="block text-sm font-medium text-text-primary mb-2">Date d'embauche</label>
                    <input type="date" name="date_embauche_contrat_new" id="date_embauche_contrat_new"
                        class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-accent">
                </div>

                <!-- Date d'embauche Journalier -->
                <div x-show="showEmbaucheJournalier" style="display: none">
                    <label for="date_embauche_journalier" class="block text-sm font-medium text-text-primary mb-2">Date d'embauche</label>
                    <input type="date" value="{{ date('Y-m-d') }}" name="date_embauche_journalier" id="date_embauche_journalier"
                        @input="majFinJournalier()"
                        class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-accent">
                </div>

                <!-- Date fin contrat -->
                <div x-show="showFinContrat" style="display: none">
                    <label for="date_fin_contrat_new" class="block text-sm font-medium text-text-primary mb-2">Date de fin de contrat</label>
                    <input type="date" name="date_fin_contrat_new" id="date_fin_contrat_new"
                        class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-accent">
                </div>

            </div>

            <!-- Textarea - Un Mot Sur Le Journalier -->
            <div class="mb-8">
                <label for="mot" class="block text-sm font-medium text-text-primary mb-2">Un Mot Sur Le Journalier</label>
                <textarea name="mot" id="mot" rows="4"
                    class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-accent"
                    placeholder="Décrivez les compétences ou savoir-faire du journalier..."></textarea>
            </div>

            <!-- Buttons -->
            <div class="flex justify-center gap-4">
                <button type="submit" class="px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors">
                    Enregistrer
                </button>
                <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('liste_tous_travailleurs') }}" class="px-8 py-3 bg-gray-200 hover:bg-gray-300 text-text-primary rounded-lg font-medium transition-colors flex items-center gap-2">
                    <i class="fa fa-arrow-left"></i> Retour
                </a>
            </div>
        </form>
    </div>
</div>

<script>
// Date d'embauche + 11 mois (sans débordement : 31/03 -> 28/02), au format AAAA-MM-JJ.
function plus11Mois(iso) {
    const [y, m, d] = iso.split('-').map(Number);
    const fin = new Date(Date.UTC(y, m - 1 + 11, 1));
    const dernierJour = new Date(Date.UTC(fin.getUTCFullYear(), fin.getUTCMonth() + 1, 0)).getUTCDate();
    fin.setUTCDate(Math.min(d, dernierJour));
    return fin.toISOString().slice(0, 10);
}

function initializeForm(suggestionJournalier, suggestionEmbauche) {
    return {
        stagiaire: false,
        majFinJournalier() {
            if (!this.showEmbaucheJournalier) return;
            const embauche = document.getElementById('date_embauche_journalier').value;
            if (!embauche) return;
            const fin = document.getElementById('date_fin_contrat_new');
            fin.value = fin.min = plus11Mois(embauche); // la fin d'un journalier peut être allongée, pas raccourcie
        },
        showEmbaucheContrat: false,
        showEmbaucheJournalier: false,
        showFinContrat: false,
        handleContractTypeChange(event) {
            const value = event.target.value;
            const etaitJournalier = this.showEmbaucheJournalier;
            // Types réels (e_typecontrat) : 1=STAGE, 2=CDD, 3=CDI, 4=JOURNALIER
            this.showEmbaucheContrat = value === '2' || value === '3'; // CDD ou CDI
            this.showEmbaucheJournalier = value === '4'; // Journalier (était '1' par erreur, id réel du STAGE)
            this.showFinContrat = value !== '';
            // Quitter Journalier : la date d'embauche (champ distinct) repart vide, la fin aussi.
            if (etaitJournalier && !this.showEmbaucheJournalier) {
                const fin = document.getElementById('date_fin_contrat_new');
                fin.value = fin.min = '';
            }
            this.majFinJournalier();

            const matricule = document.getElementById('matricule');
            const suggere = document.getElementById('matricule_suggere');
            // Stagiaires (1, 5, 6) : pas de matricule
            this.stagiaire = ['1', '5', '6'].includes(value);
            if (this.stagiaire) {
                matricule.value = suggere.value = '';
            } else if (this.showEmbaucheContrat) {
                matricule.value = suggere.value = suggestionEmbauche;
            } else if (this.showEmbaucheJournalier) {
                matricule.value = suggere.value = suggestionJournalier;
            }
        }
    }
}
</script>

@push('scripts')
    <script src="{{ asset('rhassets/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('rhassets/vendor/select2/select2.min.js') }}"></script>
    <script>
        $(function () {
            $('.select2').select2({ width: '100%', allowClear: true });
        });
    </script>
@endpush

@endsection