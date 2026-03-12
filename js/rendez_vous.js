// ============================================================
//  js/rendez_vous.js — Vérification de conflits en temps réel
// ============================================================

document.addEventListener('DOMContentLoaded', function () {

    const medecinSelect = document.getElementById('medecin_id');
    const dateInput     = document.getElementById('date_rdv');
    const heureInput    = document.getElementById('heure_rdv');
    const conflitZone   = document.getElementById('conflit-rdv');
    const rdvIdHidden   = document.getElementById('rdv_id_courant'); // présent sur modifier.php

    if (!medecinSelect || !dateInput || !heureInput || !conflitZone) return;

    // --------------------------------------------------------
    // Vérifier le conflit à chaque changement
    // --------------------------------------------------------
    function verifierConflit() {
        const medId  = medecinSelect.value;
        const date   = dateInput.value;
        const heure  = heureInput.value;
        const rdvId  = rdvIdHidden ? rdvIdHidden.value : '';

        if (!medId || !date || !heure) {
            conflitZone.innerHTML = '';
            return;
        }

        conflitZone.innerHTML = '<span class="conflit-loading">🔄 Vérification du créneau...</span>';

        const params = new URLSearchParams({
            medecin_id: medId,
            date_rdv:   date,
            heure_rdv:  heure,
            rdv_id:     rdvId
        });

        fetch('../ajax/verifier_conflit.php?' + params.toString())
            .then(r => r.json())
            .then(function (data) {
                if (data.conflit) {
                    conflitZone.innerHTML =
                        '<div class="conflit-alerte">⚠️ <strong>Créneau occupé !</strong> ' +
                        'Le Dr ' + escapeHtml(data.medecin) +
                        ' a déjà un rendez-vous à ' + escapeHtml(data.heure) +
                        ' avec ' + escapeHtml(data.patient) + '.</div>';
                } else {
                    conflitZone.innerHTML =
                        '<div class="conflit-ok">✔ Créneau disponible</div>';
                    setTimeout(() => { conflitZone.innerHTML = ''; }, 3000);
                }
            })
            .catch(function () {
                conflitZone.innerHTML = '';
            });
    }

    medecinSelect.addEventListener('change', verifierConflit);
    dateInput.addEventListener('change', verifierConflit);
    heureInput.addEventListener('change', verifierConflit);

    // --------------------------------------------------------
    // Affichage dynamique des créneaux déjà pris pour le médecin
    // --------------------------------------------------------
    medecinSelect.addEventListener('change', function () {
        const medId = this.value;
        const date  = dateInput.value;
        if (!medId || !date) return;
        afficherCreneauxPris(medId, date);
    });

    dateInput.addEventListener('change', function () {
        const medId = medecinSelect.value;
        const date  = this.value;
        if (!medId || !date) return;
        afficherCreneauxPris(medId, date);
    });

    function afficherCreneauxPris(medId, date) {
        const zone = document.getElementById('creneaux-pris');
        if (!zone) return;

        zone.innerHTML = '<span class="conflit-loading">🔄 Chargement des créneaux...</span>';

        const params = new URLSearchParams({ medecin_id: medId, date_rdv: date });
        fetch('../ajax/creneaux_pris.php?' + params.toString())
            .then(r => r.json())
            .then(function (data) {
                if (!data.length) {
                    zone.innerHTML = '<span class="creneaux-vide">✔ Aucun rendez-vous ce jour</span>';
                    return;
                }
                let html = '<div class="creneaux-liste"><strong>Créneaux déjà pris :</strong> ';
                html += data.map(c =>
                    '<span class="creneau-pris">' + escapeHtml(c.heure) + '</span>'
                ).join('');
                html += '</div>';
                zone.innerHTML = html;
            })
            .catch(() => { zone.innerHTML = ''; });
    }

    // --------------------------------------------------------
    // Compteur de caractères pour le champ motif
    // --------------------------------------------------------
    const motifField = document.getElementById('motif');
    if (motifField) {
        const compteur = document.createElement('div');
        compteur.className = 'char-counter';
        compteur.textContent = '0 / 500 caractères';
        motifField.parentNode.appendChild(compteur);

        motifField.addEventListener('input', function () {
            const n = this.value.length;
            compteur.textContent = n + ' / 500 caractères';
            compteur.style.color = n > 450 ? '#dc2626' : '#64748b';
        });
    }

    function escapeHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }
});
