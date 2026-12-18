<?php 
function calculerMontant($prixCouvert,$couverts,$nbJours,$ecart){
    $repas = $couverts * $nbJours;
    $montant = $repas * $prixCouvert;

    if ($ecart >= 2 && $ecart <= 4) {
        $montant = $montant + intdiv($montant, 10);
    }

    if ($repas>=100){
        $montant=$montant- intdiv($montant,10);
    }
    return intdiv($montant + 99, 100) * 100;
}
?>