<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Food</title>
    <link rel="stylesheet" href="./css/order.css">
    <link rel="stylesheet" href="./css/style.css">
     
</head>
<body>
<?php include './component/navbar.php'; ?>
<section class="food-search">
    <div class="container">

        <h2 class="text-center">Fill this form to confirm your order</h2>

        <form class="order" method="post" action="../backend/manageDisplay.php">

            <!-- SELECTED FOOD -->
             <?php
         
             if(isset($_GET['id'])){
                $id = $_GET['id'];
                            $getData =  getOrderData($conn,$id);
                            foreach($getData as $fData){ ?>
  <fieldset>
                <legend>Selected Food</legend>

                <div class="food-box">
                    <div class="food-menu-img">
                        <img src="../images/foodImage/<?php echo $fData['image_name'];?>" alt="Food Image">
                    </div>

                    <div class="food-menu-desc">
                        <h3><?php echo $fData['title']; ?></h3>
                        <input type="hidden" name="food" value="<?php echo $fData['title'];?>">
                        <p class="food-price"><?php echo $fData['prize']; ?></p>
                                                <input type="hidden" name="prize" value="<?php echo $fData['prize'];?>">
                                         

                        <label class="order-label">Quantity</label>

                        <input type="number" name="qty" value="1" min="1">
                    </div>
                </div>
            </fieldset>

<?php
                            }

             }
             ?>
          

            <!-- DELIVERY DETAILS -->
            <fieldset>
                <legend>Delivery Details</legend>

                <label class="order-label">Full Name</label>
                <input type="text"  name="name"placeholder="Your Name">

                <label class="order-label">Phone Number</label>
                <input type="text" name="contect" placeholder="9876543210">

                <label class="order-label">Email</label>
                <input type="email" name="email" placeholder="example@gmail.com">

                <label class="order-label">Address</label>
                <textarea rows="4" name="address" placeholder="Street, City, State"></textarea>

                <button class="btn" name="order-submit" type="submit" >Confirm Order</button>
            </fieldset>

        </form>

    </div>
</section>

</body>
</html>
