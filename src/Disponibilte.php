<?php
function delaiSuffisant($dateToday,$dateDebut){
    $jour=new DateTime($dateToday);
    $debut=new DateTime($dateDebut);
    $difference=$jour->diff($debut);
    $ecart=(int) $difference->format('%r%a');
    return $ecart >=2;
}
?>