<?php
session_start();
if(!isset($_SESSION['auth'])){
    header('location: ../../login.php');
}
require('../database.php');

if(isset($_GET['id']) AND !empty($_GET['id'])){

  $idOfQuestion = $_GET['id'];

    $checkIfQuestionExists = $db->prepare('SELECT id_auteur FROM questions WHERE id = ?');
    $checkIfQuestionExists->execute(array( $idOfQuestion));

    if($checkIfQuestionExists->rowCount() > 0){
      $usersInfos = $checkIfQuestionExists->fetch();

      if($usersInfos['id_auteur'] == $_SESSION['id']){
        
        $deleteThisQuestion = $db->prepare('DELETE  FROM questions WHERE id = ?');
        $deleteThisQuestion->execute(array( $idOfQuestion));
        header('location: ../../myQuestion.php');

      }else{
        $errorMsg ="vous n'eviez pas le droit de supprimer un article qui ne vous appatiens pas";

      }

        
    }else{
        $errorMsg ="Aucun article trouver";

    }
}else{
    $errorMsg ="Aucun article trouver";
}