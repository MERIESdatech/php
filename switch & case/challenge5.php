<?php
$solde = 1000;
$montant = 300;
$operation = 2;


switch($operation){
    case 1 :
        $total = $solde + $montant;
        echo $total;
        break;
    case 2 :
        $to = $solde - $montant;
        echo $to;
        break;
    case 3 :
        echo $solde;
        break;
    default :
        echo 'operation invalide';
}


?>