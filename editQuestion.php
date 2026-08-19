
<?php
require('actions/users/securityAction.php');
require('actions/questions/getInfoOfEditQuestionAction.php');
require('actions/questions/editQuestionAction.php');

?>

<!DOCTYPE html>
<html lang="en">
<?php include 'includes/head.php'; ?>
<body>
    <?php include 'includes/navbar.php'; ?>

       <br><br>
       <p style="font-size: 2.5rem; text-align:center; text-transform: uppercase; font-family:arial; color:#999!important">
 bienvenue a la page de modification <?= $_SESSION['user-pseudo'];?>!</p>
    <div id="container-cnt">
       <?php
               if(isset($errorMsg)){
                 echo'<p style="color: red; font-size: 1.5rem; font-family: Arial; text-align: center;">'.$errorMsg.'</p>';
                } 
                ?>
        <!-- color: #11ff00; -->
        <form method="post">
        <?php 
            if(isset($question_description)){ 
                ?>
        <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Titre  de l'article</label>
                        <input type="text" class="form-control" name="title" value="<?= $question_title; ?>">
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Description  de l'article</label>
                        <textarea class="form-control" name="description"><?= $question_description; ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Contenu  de l'article</label>
                        <textarea type="text" class="form-control" name="content"><?= $question_content; ?></textarea>
                    </div>
                    <!-- <div class="mb-3">
                   <label for=" first-name" class="form-label" >prix de l'article</label>
                   <input type="number" class="form-control" name="price" value="" />
                   
                   </div> -->
                    <button type="submit" class="btn btn-primary" name="envoyer">editeArticle</button>
                    </form>
               <?php
             
                }
                ?>
           
           
    </div>
    <footer class="foooter-foootre-section-gap-footer">
  <!-- <h1 class="ban-11">nos sevices</h1> -->
  <div class="services">
    <div class="service">
      <h3 class="ban-10">nos services</h3>
         <p class="bamm-1">
        nous sommes ici &#10144;
         </p>
          
    </div>
  <div class="service">
   <h3 class="ban-10">paiement en ligne</h3>
   <br>
       <p class="bamm-1">
        <a class="a-aaa-link" href="http://">telegramme</a><br>
        <br>
        <a class="a-aaa-link"  href="http://">whatsapp &#10144;</a>
        <br><br>
        <a class="a-aaa-link"  href="">twiter &#10144; &#10144;</a>

       </p> 
  </div>
  <div class="service">
    <h3 class="ban-10">contacts</h3>
       <p class="bamm-1">
        +237 677 25 45 24 <br>

        +237 672 25 72 64
       </p>
        
  </div>
  <div class="service">
    <h3 class="ban-10">lien rapide</h3>
      <p class="bamm-1">
        <p class="bamm-1">
          <br>
          <a class="a-aaa-link" href="#presentations">presentations</a><br>
          <br>
          <a class="a-aaa-link"  href="#informations">informations</a>
              <br><br>
          <a class="a-aaa-link" href="actions/users/logoutAction.php">deconnection</a><br>
                 </p> 
      </p>
  </div>
 </div>
  <p id="credit-debit">whatsapp: +237 698 97 74 61 |PrArOzo| &copy; yvan &#10144; PTI 2023</p>
</footer> 
    </div>
</body>
</html>