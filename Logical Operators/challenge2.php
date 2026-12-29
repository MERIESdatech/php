<?php
$age = 17;
$autorisationParent = true;

if($age >= 18 || $autorisationParent){
    echo 'acces autorise';
}else {
    echo 'acces refuse';
}


?>