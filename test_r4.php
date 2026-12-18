<?php
use App\Database;

require_once 'src/Database.php';
require_once 'src/Disponibilte.php';

$pdo = Database::connexion();

echo "N1-18 : "; var_dump(placesDisponibles($pdo, '2026-03-11', '2026-03-11', 10));
echo "N1-19 : "; var_dump(placesDisponibles($pdo, '2026-03-11', '2026-03-11', 11));
echo "N1-20 : "; var_dump(placesDisponibles($pdo, '2026-03-12', '2026-03-14', 10));
echo "N1-21 : "; var_dump(placesDisponibles($pdo, '2026-03-12', '2026-03-14', 11));
echo "N1-22 : "; var_dump(placesDisponibles($pdo, '2026-03-10', '2026-03-10', 40));
echo "N1-23 : "; var_dump(placesDisponibles($pdo, '2026-03-08', '2026-03-12', 11));
echo "N1-24 : "; var_dump(placesDisponibles($pdo, '2026-03-20', '2026-03-22', 50));
?>