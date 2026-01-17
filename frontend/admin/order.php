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
     $getOrder = getOrderDetails($conn);
     ?>

    <!-- menu content -->
    <section class="menucontent">
        <div class="wrapper">
        <?php 
        if(isset($_SESSION['update'])){
          echo $_SESSION['update'];
          unset($_SESSION['update']);
        }
        
        ?>
            <h1 class="item-center middle-text">manage order</h1>
            <div class="admintasks ">
                <table class="admintb">
                    <tr>
                        <th>sr no</th>
                        <th>food</th>
                        <th>prize</th>
                        <th>qty</th>
                        <th>total</th>
                        <th>order date</th>
                        <th> status</th>
                        <th>customer_name</th>
                                                <th>customer_contact</th>

                        <th>customer_email</th>
                                                <th>customer_address</th>
                                                <th>action</th>

                    </tr>

                    <?php
                $sr= 1;
                  foreach($getOrder as $order){
                   

?>
                    <tr>
                        <td><?php echo $sr++ ;?></td>

                        <td><?php echo $order['food']; ?></td>

                        <td><?php echo $order['prize']; ?></td>

                        <td><?php  echo $order['qty']; ?></td>
                        <td><?php echo $order['total']; ?></td>

                        <td><?php echo $order['order_date']; ?></td>
                                                <td><?php echo $order['status']; ?></td>
                        <td><?php echo $order['customer_name']; ?></td>
                                                <td><?php echo $order['customer_contact']; ?></td>

                        <td><?php echo $order['customer_email']; ?></td>
                        <td><?php echo $order['customer_address']; ?></td>


                        <td class="up-delbtn">
                            
                            

                            <button type="submit" name="update" class="updatebtn">
                                <a href="./update-order.php?id=<?php echo $order['id'];?>">update</a></button>
                        </td>
                    </tr>
                    <?php
                  }
                  ?>
                </table>
            </div>
        </div>
    </section>
    <?php include'./component/footer.php'; ?>

</body>

</html>