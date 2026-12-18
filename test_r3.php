<?php

require_once 'src/Disponibilte.php';

$dateToday = '2026-03-02';


echo "N1-15 : ";
var_dump(delaiSuffisant($dateToday, '2026-03-02'));


echo "N1-16 : ";
var_dump(delaiSuffisant($dateToday, '2026-03-03'));


echo "N1-17 : ";
var_dump(delaiSuffisant($dateToday, '2026-03-04'));

?>