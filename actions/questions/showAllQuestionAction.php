
<?php

require('actions/database.php');

//Récupérer les questions par défaut sans recherche
$getAllQuestion = $db->query('SELECT id, titre,description, id_auteur, pseudo_auteur, publication_date FROM questions ORDER BY id DESC LIMIT 0,5');

//Vérifier si une recherche a été rentrée par l'utlisateur
if(isset($_GET['search']) AND !empty($_GET['search'])){

    //La recherche
    $usersSearch = $_GET['search'];

    //Récupérer toutes les questions qui correspondent à la recherche (en fonction du titre)
    $getAllQuestion = $db->query('SELECT id, titre,description, id_auteur, pseudo_auteur, publication_date FROM questions WHERE titre LIKE "%'.$usersSearch.'%" ORDER BY id DESC');

}