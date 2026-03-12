// ============================================================
//  js/app.js — Scripts globaux Clinique SANTÉ PLUS
// ============================================================

document.addEventListener('DOMContentLoaded', function () {

    // --------------------------------------------------------
    // 1. AUTO-DISMISS des alertes après 4 secondes
    // --------------------------------------------------------
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function (alert) {
        // Ajouter un bouton fermer
        const closeBtn = document.createElement('span');
        closeBtn.innerHTML = '✕';
        closeBtn.className = 'alert-close';
        closeBtn.addEventListener('click', () => dismissAlert(alert));
        alert.appendChild(closeBtn);

        // Auto-dismiss
        setTimeout(() => dismissAlert(alert), 4000);
    });

    function dismissAlert(el) {
        el.style.opacity = '0';
        el.style.transform = 'translateY(-8px)';
        el.style.transition = 'opacity .4s, transform .4s';
        setTimeout(() => el.remove(), 400);
    }

    // --------------------------------------------------------
    // 2. CONFIRMATION PERSONNALISÉE pour les suppressions
    //    (remplace les window.confirm natifs par une modale)
    // --------------------------------------------------------
    creerModaleConfirmation();

    document.querySelectorAll('[data-confirm]').forEach(function (el) {
        el.addEventListener('click', function (e) {
            e.preventDefault();
            const message = el.dataset.confirm || 'Confirmer cette action ?';
            const lien    = el.href || '#';
            ouvrirModaleConfirmation(message, function () {
                window.location.href = lien;
            });
        });
    });

    // --------------------------------------------------------
    // 3. RECHERCHE EN TEMPS RÉEL dans les tableaux
    // --------------------------------------------------------
    const searchInput = document.getElementById('rechercheTableau');
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const terme = this.value.toLowerCase().trim();
            const lignes = document.querySelectorAll('tbody tr');
            let count = 0;
            lignes.forEach(function (ligne) {
                const texte = ligne.textContent.toLowerCase();
                const visible = texte.includes(terme);
                ligne.style.display = visible ? '' : 'none';
                if (visible) count++;
            });
            const compteur = document.getElementById('compteurResultats');
            if (compteur) compteur.textContent = count + ' résultat(s)';
        });
    }

    // --------------------------------------------------------
    // 4. VALIDATION des formulaires côté client
    // --------------------------------------------------------
    const formulaires = document.querySelectorAll('form[data-validate]');
    formulaires.forEach(function (form) {
        form.addEventListener('submit', function (e) {
            let valide = true;
            const champRequis = form.querySelectorAll('[required]');

            // Effacer les anciennes erreurs
            form.querySelectorAll('.field-error').forEach(el => el.remove());
            form.querySelectorAll('.input-error').forEach(el => el.classList.remove('input-error'));

            champRequis.forEach(function (champ) {
                if (!champ.value.trim()) {
                    valide = false;
                    champ.classList.add('input-error');
                    const msg = document.createElement('span');
                    msg.className = 'field-error';
                    msg.textContent = 'Ce champ est obligatoire';
                    champ.parentNode.appendChild(msg);
                    champ.addEventListener('input', function () {
                        champ.classList.remove('input-error');
                        msg.remove();
                    }, { once: true });
                }
            });

            // Validation email
            const emailField = form.querySelector('input[type="email"]');
            if (emailField && emailField.value.trim()) {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(emailField.value)) {
                    valide = false;
                    emailField.classList.add('input-error');
                    const msg = document.createElement('span');
                    msg.className = 'field-error';
                    msg.textContent = 'Adresse email invalide';
                    emailField.parentNode.appendChild(msg);
                }
            }

            if (!valide) {
                e.preventDefault();
                // Scroll vers la première erreur
                const firstError = form.querySelector('.input-error');
                if (firstError) firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
            } else {
                // Désactiver le bouton pour éviter le double-submit
                const submitBtn = form.querySelector('[type="submit"]');
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '⏳ Enregistrement...';
                }
            }
        });
    });

    // --------------------------------------------------------
    // 5. INDICATEUR DE FORCE DU MOT DE PASSE
    // --------------------------------------------------------
    const mdpInput = document.getElementById('mot_de_passe');
    if (mdpInput) {
        const indicateur = document.createElement('div');
        indicateur.className = 'password-strength';
        indicateur.innerHTML = '<div class="strength-bar"><span class="strength-fill"></span></div><span class="strength-label"></span>';
        mdpInput.parentNode.appendChild(indicateur);

        mdpInput.addEventListener('input', function () {
            const val  = this.value;
            let score  = 0;
            if (val.length >= 8)           score++;
            if (/[A-Z]/.test(val))         score++;
            if (/[0-9]/.test(val))         score++;
            if (/[^A-Za-z0-9]/.test(val))  score++;

            const labels = ['', 'Faible', 'Moyen', 'Bon', 'Fort'];
            const colors = ['', '#ef4444', '#f59e0b', '#3b82f6', '#10b981'];
            const pct    = (score / 4) * 100;

            indicateur.querySelector('.strength-fill').style.width = pct + '%';
            indicateur.querySelector('.strength-fill').style.background = colors[score] || '#e5e7eb';
            indicateur.querySelector('.strength-label').textContent = labels[score] || '';
            indicateur.style.display = val ? 'block' : 'none';
        });
    }

    // --------------------------------------------------------
    // 6. MISE EN SURBRILLANCE de la ligne du tableau au clic
    // --------------------------------------------------------
    document.querySelectorAll('.table tbody tr').forEach(function (tr) {
        tr.addEventListener('click', function (e) {
            if (e.target.tagName === 'A' || e.target.tagName === 'BUTTON') return;
            document.querySelectorAll('.table tbody tr.selected').forEach(r => r.classList.remove('selected'));
            this.classList.add('selected');
        });
    });

    // --------------------------------------------------------
    // 7. TOOLTIP sur les icônes d'action
    // --------------------------------------------------------
    document.querySelectorAll('[title]').forEach(function (el) {
        el.addEventListener('mouseenter', function (e) {
            const tip = document.createElement('div');
            tip.className = 'custom-tooltip';
            tip.textContent = el.getAttribute('title');
            el.setAttribute('data-title', el.getAttribute('title'));
            el.removeAttribute('title');
            document.body.appendChild(tip);
            const rect = el.getBoundingClientRect();
            tip.style.left = rect.left + rect.width / 2 - tip.offsetWidth / 2 + 'px';
            tip.style.top  = rect.top - tip.offsetHeight - 8 + window.scrollY + 'px';
            el._tooltip = tip;
        });
        el.addEventListener('mouseleave', function () {
            if (el._tooltip) { el._tooltip.remove(); el._tooltip = null; }
            if (el.dataset.title) { el.setAttribute('title', el.dataset.title); el.removeAttribute('data-title'); }
        });
    });

});

// ============================================================
//  MODALE DE CONFIRMATION PERSONNALISÉE
// ============================================================
function creerModaleConfirmation() {
    if (document.getElementById('modaleConfirm')) return;
    const html = `
    <div id="modaleConfirm" class="modale-overlay" style="display:none">
        <div class="modale-box">
            <div class="modale-icon">⚠️</div>
            <h3 class="modale-titre">Confirmation requise</h3>
            <p class="modale-message" id="modaleMessage"></p>
            <div class="modale-actions">
                <button class="btn btn-secondary" id="modaleAnnuler">Annuler</button>
                <button class="btn btn-danger"    id="modaleConfirmer">Confirmer</button>
            </div>
        </div>
    </div>`;
    document.body.insertAdjacentHTML('beforeend', html);

    document.getElementById('modaleAnnuler').addEventListener('click', function () {
        document.getElementById('modaleConfirm').style.display = 'none';
    });
    document.getElementById('modaleConfirm').addEventListener('click', function (e) {
        if (e.target === this) this.style.display = 'none';
    });
}

function ouvrirModaleConfirmation(message, callback) {
    const modale = document.getElementById('modaleConfirm');
    document.getElementById('modaleMessage').textContent = message;
    modale.style.display = 'flex';

    const btnConfirmer = document.getElementById('modaleConfirmer');
    const nouveau = btnConfirmer.cloneNode(true);
    btnConfirmer.parentNode.replaceChild(nouveau, btnConfirmer);
    nouveau.addEventListener('click', function () {
        modale.style.display = 'none';
        callback();
    });
}
