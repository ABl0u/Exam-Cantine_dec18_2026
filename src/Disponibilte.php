<?php
function delaiSuffisant($dateToday,$dateDebut){
    $jour=new DateTime($dateToday);
    $debut=new DateTime($dateDebut);
    $difference=$jour->diff($debut);
    $ecart=(int) $difference->format('%r%a');
    return $ecart >=2;
}

function couvertsDejaReserves($pdo,$jour){
    $sql="select coalesce(sum(couverts),0) from reservations where statut='confirmee' and date_debut<= :jour and date_fin >= :jour";
    $statement=$pdo->prepare($sql);
    $statement->execute([':jour' => $jour]);
    return (int) $statement->fetchColumn();
}

function placesDisponibles($pdo, $dateDebut, $dateFin, $couverts){
    $jour = new DateTime($dateDebut);
    $fin = new DateTime($dateFin);
    while ($jour <= $fin) {
        $deja = couvertsDejaReserves($pdo, $jour->format('Y-m-d'));
        if ($deja + $couverts > 120) {
            return false;
        }
        $jour->modify('+1 day');
    }
    return true;
}
?>