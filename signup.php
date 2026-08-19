
<?php require('actions/users/signupAction.php'); ?>


<!DOCTYPE html>
<?php include 'includes/head.php';?>
<body>
<main>
    <section class="glass">
        
             <h1>____pra_______signUp____rozo______</h1> 
            <form method="post">
                <?php
               if(isset($errorMsg)){
                 echo'<p style="color: red; font-size: 1.5rem; font-family: Arial; text-align: center;">'.$errorMsg.'</p>';
                }
                
                ?>
                <div class="container-cnt">
                <div class="mb-3">
                <label for="pseudo" class="form-label">@pseudo</label>
                   <input type="tex" class="form-control" name="user-pseudo" /><br>
                  
                </div>
                   <div class="mb-3">
                   <label for=" first-name" class="form-label"> first-name</label>
                   <input type="text" class="form-control" name="first-name" /><br>
                   
                   </div>
                   <div class="mb-3">
                   <label for="last-name" class="form-label">last-name</label>
                   <input type="text" class="form-control"  name="last-name" /><br>
                   </div>
                   <div class="mb-3">
                   <label for="email-adress" class="form-label">email-adress</label>
                   <input type="email"class="form-control"  name="email-adress" /><br>
                   </div>
                   
                   <div class="mb-3">
                   <label for=" user-password " class="form-label"> user-password </label>
                   <input type="password" class="form-control" name="motdepasse" /><br>
                   </div>
                   </div>
                   <div class="mr-5">
                   <button type="submit" name="envoyer" class="btn btn-warning ">register</button>
                      <a class="btNbtn-warning " href="login.php">I have click here &#8599;</a> 
                  </div>
                  
                </form>
            
              
    </section>
    <div class="circle1" data-aos="zoom-in" data-aos-duration="1000"></div>
    <div class="circle2" data-aos="zoom-in" data-aos-duration="1000"></div>
   </main>
   <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
   <script>
  AOS.init();
</script>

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