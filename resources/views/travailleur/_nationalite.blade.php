<!-- Nationalité : affichage seul, déduite du pays (pas d'attribut name) -->
<div>
    <label for="nationalite" class="block text-sm font-medium text-text-primary mb-2">Nationalité</label>
    <input type="text" id="nationalite" readonly
        class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-accent bg-slate-50 font-medium">
</div>

@push('scripts')
    <script>
        // DOMContentLoaded : jQuery (s'il est chargé par la page) est alors disponible.
        document.addEventListener('DOMContentLoaded', function () {
            const pays = document.getElementById('paysid');
            const maj = function () {
                document.getElementById('nationalite').value = pays.selectedOptions[0]?.dataset.nationalite ?? '';
            };
            // select2 déclenche change via jQuery, invisible pour addEventListener.
            window.jQuery ? jQuery(pays).on('change', maj) : pays.addEventListener('change', maj);
            window.addEventListener('pageshow', maj);
            maj();
        });
    </script>
@endpush
