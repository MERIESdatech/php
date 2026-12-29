<?php
$somme = 0;
for($i = 1; $i <= 30 ; $i++){
    if($i % 2 !== 0){
       $somme = $somme + $i;
    }
}

echo $somme;

?>