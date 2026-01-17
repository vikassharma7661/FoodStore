   <section class="container navbar">
      <?php 
include_once(__DIR__ . "/../../backend/connection/sqlconn.php");
        include '../backend/manageDisplay.php';

      ?>
     <div class="logo">
        <img src="../images/logo.png" alt="this is logo">
     </div>
     <div class="menu">
        <ul>
            <li><a href="index.php">home</a></li>
            <li><a href="categerypage.php">Categery</a></li>
            <li><a href="orderpage.php">order</a></li>
            <li>contact us</li>
        </ul>
     </div>
     <div class="checkfix"></div>
    </section>