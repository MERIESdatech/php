<?php
$solde = 1000;
$montant = 1500;
$operation = 2;


switch($operation){
    case 1 :
        $total = $solde + $montant;
        echo $total;
        break;
    case 2 :
        if($montant > $solde){
            echo 'solde insuffisant';
        }else {
            $pro = $solde - $montant;
            echo $pro;
        }
        break;
    case 3 :
        echo $solde;
        break;
    default :
        echo 'operation invalide';
}


?>