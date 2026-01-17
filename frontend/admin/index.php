<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/adminStyle.css">
</head>
<body>
    <!-- menubar  section -->
     <?php include'./component/menubar.php';
     include '../../backend/manageOrder.php';
          include '../../backend/manageAdmin.php';
                    include '../../backend/manageFood.php';
                                        include '../../backend/manageCategery.php';



     $countorders = countOrder($conn);
     $countAdmin = countAdmin($conn);
     $countFood = countFood($conn);
     $countCategery = countCategery($conn);
     ?>

     <!-- menu content -->
      <section class="menucontent">
        <div class="wrapper">
             <h1 class="">Dashbaord</h1>
            
             
             <a href="./food.php">

             <div class="menubox">
        <h1>Food</h1>
        <p class="catcount">
          <?php  echo $countFood ;?>
        </p>
             </div></a>
             
                          <a href="./categery.php">

             <div class="menubox">
        <h1>CATEGERY</h1>
        <p class="catcount">
          <?php  echo $countCategery ;?>
        </p>
             </div></a>
                          <a href="./admin.php">

             <div class="menubox">
        <h1>ADMIN</h1>
        <p class="catcount">
<?php echo  $countAdmin; ?>

        </p>
             </div>
</a>

 <a href="./order.php">
<div class="menubox">
        <h1>TOTAL EARNING</h1>
        <p class="catcount">
         <?php echo '$'.$countorders;  ?>
        </p>
             </div>
             </a>
             <div class="clearfix"></div>
             
        </div>
      </section>


           <?php include'./component/footer.php'; ?>

</body>
</html>