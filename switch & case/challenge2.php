<?php
$a = 20;
$b = 5;
$operation = '*';

switch($operation){
    case '+' :
        echo $a + $b;
        break;
    case '*' :
        echo $a * $b;
        break;
    case '-' :
        echo $a - $b;
        break;
    case '/' :
        echo $a / $b;
        break;
    default :
    echo 'operation invalide';
}



?>