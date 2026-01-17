<section class="container orderSec">
<h1 class="text-center hover-color">Order Section</h1>
<div class="orderparent">
   
        <?php
        $foodData = getFoods($conn);
        foreach($foodData as $food){
           ?>
           
            <div class="ordercard">
        <div class="orderimg">
            <img src="/foodstore/images/foodImage/<?php echo $food['image_name']; ?>" alt="ghg">
        </div>
            <div class="odrerRight"> 
            <h3 class="cardtitle"><?php echo $food['title'];?></h3>
            <h5 class="cardprize">$<?php echo $food['prize'];?></h5>
            <p class="carddec"><?php echo $food['description'];?></p>
            <button class="cardbtn" type="button"><a href="<?php echo SITEURL."order-form.php?id=".$food['id'];?>">order now</a></button>
        </div>
         </div>
           <?php





        }
        
        
        
        ?>
       

   


   



    
                 <div class="checkfix"></div>

</div>
    </section>