<?php

$note = 15;

switch($note){

    case 20:
        echo 'Excellent';
        break;

    case 18:
    case 19:
        echo 'Très bien';
        break;

    case 16:
    case 17:
        echo 'Bien';
        break;

    case 14:
    case 15:
        echo 'Assez bien';
        break;

    case 10:
    case 11:
    case 12:
    case 13:
        echo 'Passable';
        break;

    case 0:
    case 1:
    case 2:
    case 3:
    case 4:
    case 5:
    case 6:
    case 7:
    case 8:
    case 9:
        echo 'Non admis';
        break;

    default:
        echo 'Note invalide';
}

?>