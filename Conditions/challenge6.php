<?php
$email = 'hamza@gmail.com';
$password = '123456';

$emailInput = 'hamza@gmail.com';
$passwordInput = '123456';

if($email == $emailInput && $password == $passwordInput){
    echo 'Connexion réussie';

}elseif($email !== $emailInput){
    echo 'Email incorrect';

}else{
    echo 'Mot de passe incorrect';
}
?>