<nav>
        <ul>
          <li><a href="mySite.php">aceuil</a></li>
          <li><a href="#presentations">presentation</a></li>
          <li><a href="#produits">produits1</a></li>
          <li><a href="#informations">informations</a></li>
          <li><a href="#qualiter">produits2</a> </li> 
          <!-- <li><a href="index.php">questions</a> </li>   -->
          <li><a href=" publishQuestion.php">publishArticle</a></li>    
          <li><a href="myQuestion.php">Article</a> </li>    
          <li><a href="#noScontacts">contacts</a> </li> 
          <?php 
          echo  '<li><a href="#" style="color: var(--danger);">'.$_SESSION["user-pseudo"].'</a> </li>'; 
          ?>
          <?php
          if(isset($_SESSION['auth'])){
            ?>
            <li><a href="actions/users/logoutAction.php">deconnecté</a></li>        
            <img src="images/chario.png" style="width: 70px; max-height: 70px; margin-top: -15px;" alt="mon logo">        
             <?php    
          }
          ?>              
        </ul>
      </nav>