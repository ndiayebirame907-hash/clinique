<?php
// ============================================================
//  includes/statut_badge.php — Badge HTML pour les statuts
// ============================================================
function statut_badge($statut) {
    $map = [
        'programmé' => ['class' => 'badge-blue',   'label' => '🔵 Programmé'],
        'effectué'  => ['class' => 'badge-green',  'label' => '🟢 Effectué'],
        'annulé'    => ['class' => 'badge-red',    'label' => '🔴 Annulé'],
        'absent'    => ['class' => 'badge-yellow', 'label' => '🟡 Absent'],
    ];
    $s = $map[$statut] ?? ['class' => 'badge-grey', 'label' => $statut];
    return '<span class="badge ' . $s['class'] . '">' . $s['label'] . '</span>';
}
