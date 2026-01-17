<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/style.css">
    <title>food order</title>
    
</head>
<body>
    <!-- this is navbar section -->
 <?php include './component/navbar.php'; ?>
<!-- this is search section  -->
 <section class="  search-section "> 
    <div class="container text-center">
        <?php
       $srch =  $_GET['search'];
        ?>    
        <h1 >You Search This :- <span class="srch-title"><?php echo $srch; ?></span></h1>


        
</div>
    </section>



    <section class="container orderSec">
<h1 class="text-center hover-color">Order Section</h1>
<div class="orderparent">
   
       <?php

       if(isset($_GET['search'])){
        $search = $_GET['search'];
        $srh = searchFood($conn, $search);

foreach($srh as $s){?>
<div class="ordercard">
        <div class="orderimg">
            <img src="/foodstore/images/foodImage/<?php echo $s['image_name']; ?>" alt="ghg">
        </div>
            <div class="odrerRight"> 
            <h3 class="cardtitle"><?php echo $s['title'];?></h3>
            <h5 class="cardprize">$<?php echo $s['prize'];?></h5>
            <p class="carddec"><?php echo $s['description'];?></p>
            <button class="cardbtn" type="button"><a href="<?php echo SITEURL."order-form.php?id=".$s['id'];?>">order now</a></button>
        </div>
         </div>


<?php
}
       }
       ?>
           
            
                 <div class="checkfix"></div>

</div>
    </section>
    <!-- this is social media icons  -->
      <?php include './component/socialmedia.php'; ?>
    <!-- this is footer section -->
      <?php include './component/footer.php'; ?>
</body>
</html>