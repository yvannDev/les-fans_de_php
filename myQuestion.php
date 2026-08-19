
<?php
    require('actions/users/securityAction.php');
    require('actions/questions/myQuestionAction.php'); 
?>
<!DOCTYPE html>
<html lang="en">
   <?php include 'includes/head.php'; ?>
<body>
    <?php include 'includes/navbar.php'; ?>
    <br><br>

        <?php 

            while($question = $getAllMyQuestions->fetch()){
                ?>
            <div class="card" style="width: 20rem;">
               <img  class="card-img-top" src="<?= $question['titre']; ?>" alt="card image cap" >
             <div class="card-body">
             </div>
             <p class="card-text"><?= $question['description']; ?>$</p>
             <div class="footer" style="padding: 5px; margin: 5px; display:flex;">
                <a href="myQuestion.php?id=<?= $question['id']; ?>" class="btn btn-primary">myArticle</a>
                <a href="editQuestion.php?id=<?= $question['id']; ?>" class="btn btn-warninng">edited</a>
                <a href="actions/questions/deleteQuestionAction.php?id=<?= $question['id']; ?>" class="btn btn-danger">deleted</a>
            </div>
  </div>
                <?php
             }

              ?> 
              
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
          <a class="a-aaa-link" href="">presentations</a><br>
          <br>
          <a class="a-aaa-link"  href="">informations</a>
              <br><br>
          <a class="a-aaa-link" href="">deconnection</a><br>
                 </p> 
      </p>
  </div>
 </div>
  <p id="credit-debit">whatsapp: +237 698 97 74 61 |PrArOzo| &copy; yvan &#10144; PTI 2023</p>
</footer>
     </body>
</html>