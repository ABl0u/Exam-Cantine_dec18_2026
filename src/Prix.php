<?php 
function calculerMontant($prixCouvert,$couverts,$nbJours,$ecart){
    $repas = $couverts * $nbJours;
    $montant = $repas * $prixCouvert;

    if ($ecart >= 2 && $ecart <= 4) {
        $montant = $montant + intdiv($montant, 10);
    }

    return $montant;
}
?>