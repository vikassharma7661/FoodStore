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
        if(isset($_GET['id'])){
            $id = $_GET['id'];
     $getcat = getCatTitle($conn,$id);
     foreach($getcat as $cats){
// ?>
        <h1 >You Search This :- <span class="srch-title"> <?php echo $cats['title'] ?> </span></h1>

<?php
     }}
     
        ?>    
             
            
        
</div>
    </section>



    <section class="container orderSec">
<h1 class="text-center hover-color">Order Section</h1>
<div class="orderparent">
   
       <?php

       if(isset($_GET['id'])){
            $id = $_GET['id'];
     $getcats = searchCategery($conn,$id);
     foreach($getcats as $cat){?>
<div class="ordercard">
        <div class="orderimg">
            <img src="/foodstore/images/foodImage/<?php echo $cat['image_name']; ?>" alt="ghg">
        </div>
            <div class="odrerRight"> 
            <h3 class="cardtitle"><?php echo $cat['title'];?></h3>
            <h5 class="cardprize">$<?php echo $cat['prize'];?></h5>
            <p class="carddec"><?php echo $cat['description'];?></p>
            <button class="cardbtn" type="button"><a href="<?php echo SITEURL."order-form.php?id=".$cat['id'];?>">order now</a></button>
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