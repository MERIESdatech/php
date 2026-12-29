<?php
$prix = 150;
$quantite = 3;
$remise = 50;
$total = $prix * $quantite;
$totalRemise = $total - $remise;
echo "the total is $total \n";
echo "the total after remise is $totalRemise \n";
echo "the first total is $total\n";
echo "the last total is $totalRemise";

?>