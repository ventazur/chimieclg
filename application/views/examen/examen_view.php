<?
/* ----------------------------------------------------------------------------
 *
 * EXAMEN - Calcul de l'heure de fin d'une evaluation
 *
 * ---------------------------------------------------------------------------- */ ?>

<style>
    #examen.page-contenu {
        padding-top: 10px;
    }

    #examen-form label {
        font-weight: 500;
    }

    /* Safari iOS centre la valeur des champs date/heure : aligner a gauche */

    #examen-form input {
        text-align: left;
    }

    #examen-form input[type="time"]::-webkit-date-and-time-value {
        text-align: left;
    }

    #examen-resultats {
        background: #fcf1f1;
        border-radius: 8px;
        padding: 12px 18px 14px;
    }

    #examen-tableau {
        --bs-table-bg: transparent;
    }

    #examen-tableau th {
        font-weight: 500;
        color: #666;
    }

    #examen-tableau td {
        vertical-align: middle;
        padding-top: 12px;
        padding-bottom: 12px;
    }

    #examen-tableau .tps {
        font-weight: 600;
        font-size: 1.15em;
    }

    #examen-tableau .fin {
        font-family: 'Montserrat', sans-serif;
        font-size: 2em;
        font-weight: 600;
        color: #d22630;
        white-space: nowrap;
    }

    @media (max-width: 575.98px) {
        #examen-tableau .fin {
            font-size: 1.5em;
        }

        #examen-tableau .duree {
            font-size: 0.9em;
        }
    }
</style>

<div id="examen" class="page-contenu">
<div class="container">

    <div class="page-titre">Heure de fin d'une évaluation</div>

    <div class="row mt-md-4">

        <div class="col-12 col-md-5 mb-3">
            <form id="examen-form" onsubmit="return false;">

                <div class="mb-3">
                    <label for="examen-duree" class="form-label">Durée de l'évaluation (minutes)</label>
                    <input type="number" class="form-control form-control-lg" id="examen-duree" min="1" max="1440" step="1" value="100" inputmode="numeric">
                </div>

                <div class="mb-3">
                    <label for="examen-debut" class="form-label">Heure du début</label>
                    <input type="time" class="form-control form-control-lg" id="examen-debut">
                </div>

            </form>
        </div>

        <div class="col-12 col-md-7 mb-4">
        <div id="examen-resultats">

            <table id="examen-tableau" class="table mb-2" aria-live="polite">
                <thead>
                    <tr>
                        <th>Temps suppl.</th>
                        <th>Durée totale</th>
                        <th class="text-end">Heure de fin</th>
                    </tr>
                </thead>
                <tbody>
                    <? foreach ([0, 25, 33, 50] as $tps) : ?>
                    <tr data-tps="<?= $tps; ?>">
                        <td class="tps"><?= $tps; ?> %</td>
                        <td class="duree"></td>
                        <td class="fin text-end">—</td>
                    </tr>
                    <? endforeach; ?>
                </tbody>
            </table>

            <div class="small text-muted">
                Le temps supplémentaire est arrondi à la minute supérieure.
            </div>

        </div> <!-- #examen-resultats -->
        </div>

    </div>

</div> <!-- .container -->
</div> <!-- #examen -->

<script>
(function () {
    var champDuree = document.getElementById('examen-duree');
    var champDebut = document.getElementById('examen-debut');
    var rangees    = document.querySelectorAll('#examen-tableau tbody tr');

    function pad(n) {
        return (n < 10 ? '0' : '') + n;
    }

    // Heure du debut : heure actuelle par defaut

    var maintenant = new Date();
    champDebut.value = pad(maintenant.getHours()) + ':' + pad(maintenant.getMinutes());

    // Retourne du HTML : minutes en gras, puis heures entre parentheses.
    // Ne contient que des nombres calcules, aucune saisie brute.

    function formatDuree(min) {
        var h = Math.floor(min / 60);
        var html = '<strong>' + min + ' min</strong>';

        if (h === 0) return html;

        return html + ' (' + h + ' h ' + pad(min % 60) + ')';
    }

    function formatHeure(totalMin) {
        var jours = Math.floor(totalMin / 1440);
        var min   = totalMin % 1440;
        var txt   = Math.floor(min / 60) + ' h ' + pad(min % 60);

        return jours > 0 ? txt + ' (+' + jours + ' j)' : txt;
    }

    function maj() {
        var duree = parseInt(champDuree.value, 10);
        var debut = champDebut.value;
        var valide = duree > 0 && /^\d{2}:\d{2}/.test(debut);
        var debutMin = 0;

        if (valide) {
            var p = debut.split(':');
            debutMin = parseInt(p[0], 10) * 60 + parseInt(p[1], 10);
        }

        rangees.forEach(function (tr) {
            var elDuree = tr.querySelector('.duree');
            var elFin   = tr.querySelector('.fin');

            if ( ! valide) {
                elDuree.textContent = '';
                elFin.textContent = '—';
                return;
            }

            var total = duree + Math.ceil(duree * parseInt(tr.dataset.tps, 10) / 100);

            elDuree.innerHTML = formatDuree(total);
            elFin.textContent = formatHeure(debutMin + total);
        });
    }

    champDuree.addEventListener('input', maj);
    champDebut.addEventListener('input', maj);
    champDebut.addEventListener('change', maj);

    maj();
})();
</script>
