<?php

$age = 21;
$permis = true;
$alcool = false;


if($age >= 18 && $permis && !$alcool){
    echo 'Vous pouvez conduire';
}else{
    echo 'Conduite interdite';
}

?>