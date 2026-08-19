<?php
try{ 
    $db = NEW PDO('mysql:host=localhost;dbname=projet_lyban;chaset=utf-8;','root', 'root');
}catch(exception $e){
    die('verifier le nom de la connexion toute en haut : !'  .$e->getMessage());
}
