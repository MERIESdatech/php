<?php

$age = 22;
$etudiant = true;
$carteFidelite = false;

if($age <= 18 || $etudiant && $carteFidelite){
    echo 'Réduction accordée';
}else {
    echo 'Aucune réduction';
}


?>