<?php

$emailCorrect = true;
$passwordCorrect = false;
$compteBloque = false;

if($emailCorrect && $passwordCorrect && !$compteBloque){
    echo 'Accès autorisé';
}else{
    echo 'Accès refusé';
}

?>