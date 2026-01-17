 <section class="container categeries">
     <h1 class="title-cat">Categery</h1>
     <div class="categeries-parent">

         <?php
       $categery =  addCats($conn);
      foreach($categery as $cat){
            
?>
         <div class="box">
            <a href="./search-categery.php?id=<?php echo $cat['id']?>">

<img src="/foodstore/images/categeryimage/<?php echo $cat['image_name'];?>" class="float-container"
                 alt="burger with oganic vegitable">
             <p class="float-text"><?php echo $cat['title'];?></p>
            </a>
             
         </div>
         <?php
      }

        
        ?>



         <div class="checkfix"></div>
     </div>
 </section>