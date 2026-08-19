<?php

require('actions/database.php');

//Valider le formulaire
if(isset($_POST['envoyer'])){

    //Vérifier si les champs ne sont pas vides
    if(!empty($_POST['title']) AND !empty($_POST['description']) AND !empty($_POST['content'])){
        
        //Les données de la question
        $question_title = htmlspecialchars($_POST['title']);
        $question_description = nl2br(htmlspecialchars($_POST['description']));
        $question_content = nl2br(htmlspecialchars($_POST['content']));
        // $question_price = htmlspecialchars($_POST['price']);
        $question_date = date('H\h i\m\i\n s\s /d/m/Y');
        $question_id_author = $_SESSION['id'];
        $question_pseudo_author = $_SESSION['user-pseudo'];

        //Insérer la question sur la question
        $insertQuestionOnWebsite = $db->prepare('INSERT INTO questions(titre, `description`, contenu, id_auteur, pseudo_auteur, publication_date)VALUES(?, ?, ?, ?, ?, ?)');
        $insertQuestionOnWebsite->execute(
            array(
                $question_title, 
                $question_description, 
                $question_content, 
                // $question_price,
                $question_id_author, 
                $question_pseudo_author, 
                $question_date
            )
        ); 
        
        $successMsg = "Votre  article a bien été publiée sur le site avec success";
        
    }else{
        $errorMsg = "Veuillez compléter tous les champs...";
    }

}