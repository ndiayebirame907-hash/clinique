// ============================================================
//  js/dashboard.js — Animations tableau de bord
// ============================================================

document.addEventListener('DOMContentLoaded', function () {

    // --------------------------------------------------------
    // 1. COMPTEURS ANIMÉS sur les stat-cards
    // --------------------------------------------------------
    document.querySelectorAll('.stat-number').forEach(function (el) {
        const cible = parseInt(el.textContent, 10);
        if (isNaN(cible) || cible === 0) return;

        el.textContent = '0';
        let depart  = 0;
        const duree  = 1000; // ms
        const pas    = Math.max(1, Math.ceil(cible / 60));
        const intervalle = Math.floor(duree / (cible / pas));

        const timer = setInterval(function () {
            depart += pas;
            if (depart >= cible) {
                el.textContent = cible;
                clearInterval(timer);
            } else {
                el.textContent = depart;
            }
        }, intervalle);
    });

    // --------------------------------------------------------
    // 2. GRAPHIQUE EN BARRES des statuts (Chart.js natif via canvas)
    // --------------------------------------------------------
    const canvas = document.getElementById('graphiqueStatuts');
    if (canvas) {
        const labels = JSON.parse(canvas.dataset.labels || '[]');
        const valeurs = JSON.parse(canvas.dataset.valeurs || '[]');
        const couleurs = ['#2563ab', '#059669', '#dc2626', '#d97706'];

        dessinerBarres(canvas, labels, valeurs, couleurs);
    }

    // --------------------------------------------------------
    // 3. HORLOGE EN TEMPS RÉEL dans la topbar
    // --------------------------------------------------------
    const horlogeEl = document.getElementById('horloge');
    if (horlogeEl) {
        function mettreAJourHorloge() {
            const now = new Date();
            const h = String(now.getHours()).padStart(2, '0');
            const m = String(now.getMinutes()).padStart(2, '0');
            const s = String(now.getSeconds()).padStart(2, '0');
            horlogeEl.textContent = h + ':' + m + ':' + s;
        }
        mettreAJourHorloge();
        setInterval(mettreAJourHorloge, 1000);
    }

    // --------------------------------------------------------
    // 4. ANIMATION D'ENTRÉE des cards (stagger)
    // --------------------------------------------------------
    const cards = document.querySelectorAll('.stat-card, .card');
    cards.forEach(function (card, i) {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'opacity .4s ease, transform .4s ease';
        setTimeout(function () {
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, 80 * i);
    });

});

// --------------------------------------------------------
// Mini graphique barres en Canvas pur (sans librairie)
// --------------------------------------------------------
function dessinerBarres(canvas, labels, valeurs, couleurs) {
    const ctx  = canvas.getContext('2d');
    const W    = canvas.width  = canvas.offsetWidth;
    const H    = canvas.height = 180;
    const PAD  = 40;
    const max  = Math.max(...valeurs, 1);
    const barW = Math.floor((W - PAD * 2) / labels.length) - 12;

    ctx.clearRect(0, 0, W, H);

    // Grille horizontale
    ctx.strokeStyle = '#e2eaf4';
    ctx.lineWidth = 1;
    for (let i = 0; i <= 4; i++) {
        const y = PAD + ((H - PAD * 2) / 4) * i;
        ctx.beginPath();
        ctx.moveTo(PAD, y);
        ctx.lineTo(W - PAD, y);
        ctx.stroke();
    }

    labels.forEach(function (label, i) {
        const x     = PAD + i * (barW + 12);
        const hBarre= ((valeurs[i] / max) * (H - PAD * 2));
        const y     = H - PAD - hBarre;

        // Barre avec animation
        let hauteurCourante = 0;
        const cible = hBarre;
        const anim = setInterval(function () {
            ctx.clearRect(x, H - PAD - cible - 2, barW, cible + 4);
            hauteurCourante = Math.min(hauteurCourante + cible / 20, cible);

            // Barre
            ctx.fillStyle = couleurs[i % couleurs.length];
            ctx.beginPath();
            ctx.roundRect
                ? ctx.roundRect(x, H - PAD - hauteurCourante, barW, hauteurCourante, [4, 4, 0, 0])
                : ctx.rect(x, H - PAD - hauteurCourante, barW, hauteurCourante);
            ctx.fill();

            // Valeur au-dessus
            ctx.fillStyle = '#1e293b';
            ctx.font = 'bold 12px Nunito, sans-serif';
            ctx.textAlign = 'center';
            ctx.fillText(valeurs[i], x + barW / 2, H - PAD - hauteurCourante - 6);

            if (hauteurCourante >= cible) clearInterval(anim);
        }, 16);

        // Label en dessous
        ctx.fillStyle = '#64748b';
        ctx.font = '11px Nunito, sans-serif';
        ctx.textAlign = 'center';
        ctx.fillText(label.charAt(0).toUpperCase() + label.slice(1), x + barW / 2, H - 10);
    });
}
