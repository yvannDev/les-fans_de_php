

<?php
require('actions/users/securityAction.php');
require('actions/questions/publishQuestionAction.php');
?>


<!DOCTYPE html>
<html lang="en">
<?php
 include'includes/head.php';?>
<body>
    <?php include'includes/navbar.php';?>
    <p style="font-size: 2.5rem; text-align:center; text-transform: uppercase; font-family:arial; color:#999!important">
 bienvenue a la page de publication <?= $_SESSION['user-pseudo'];?>!</p>
    <br><br>
<div id="container-cnt">

       <!-- color: #11ff00; -->
   
          <form method="post">
                <?php
               if(isset($errorMsg)){
                 echo'<p style="color: red; font-size: 1.5rem; font-family: Arial; text-align: center;">'.$errorMsg.'</p>';
                
                }elseif(isset($successMsg)){
                  echo'<p style=" color: #11ff00; font-size: 1.5rem; font-family: Arial; text-align: center; text-transform: uppercase;">'.$successMsg.'</p>';
                }
                
                ?>
            
                   <div class="mb-3">
                   <label for=" first-name" class="form-label">Titre  de l'article</label>
                   <input type="text" class="form-control" name="title" />
                   
                   </div>
                   <div class="mb-3">
                   <label for="last-name" class="form-label">Description  de l'article</label>
                   <textarea type="text" class="form-control"  name=" description" ></textarea><br>
                   </div>
                   <div class="mb-3">
                   <label for="email-adress" class="form-label">Contenu de l'article</label>
                   <textarea type="email"class="form-control"  name="content" ></textarea><br>
                   </div>
                   <!-- <div class="mb-3">
                   <label for=" first-name" class="form-label">prix de l'article</label>
                   <input type="number" class="form-control" name="price" />
                   
                   </div> -->
                   <div class="mr-5">
                   <button type="submit" name="envoyer" class="btn btn-primary ">publihArticle</button> 
                  </div>
                </form>

                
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
</body>
</html>