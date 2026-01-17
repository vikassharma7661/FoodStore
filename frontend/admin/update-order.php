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
    if(isset($_GET['id'])){
        $id =  $_GET['id'];
    $getOrderFill = fillOrderUpdate($conn, $id);
    }
    
    ?>

    <!-- menu content -->
    <section class="menucontent">
        <div class="wrapper">
            <h1 class="item-center middle-text">update order</h1>
            <div class="addcat-box">
                <form action="../../backend/manageOrder.php" method="post" enctype="multipart/form-data">
                    <table>
                          <?php 
                          foreach($getOrderFill as $orderFill){

?>
 <tr>
                            <td>
                                food:-
                            </td>
                            <td>
                                <input type="text" name="food" value="<?php echo $orderFill['food'] ?>">
                            </td>
                        </tr>
                        <tr>
                            <td>
                                prize:-
                            </td>
                            <td>
                                <input type="text" name="prize" value="<?php echo $orderFill['prize'] ?>" >
                            </td>
                        </tr>
                        <tr>
                            <td>
                                quantity:-
                            </td>
                            <td>
                                <input type="text" name="qty" value="<?php echo $orderFill['qty'] ?>" >
                            </td>
                        </tr>
                         <tr>
                            <td>
                                total:-
                            </td>
                            <td>
                                <input type="text" name="total" value="<?php echo $orderFill['total'] ?>" >
                            </td>
                        </tr> <tr>
                            <td>
                                customer_name:-
                            </td>
                            <td>
                                <input type="text" name="customer_name" value="<?php echo $orderFill['customer_name'] ?>" >
                            </td>
                        </tr> <tr>
                            <td>
                            customer_contact:-
                            </td>
                            <td>
                                <input type="text" name="customer_contact" value="<?php echo $orderFill['customer_contact'] ?>" >
                            </td>
                        </tr> <tr>
                            <td>
                                customer_email:-
                            </td>
                            <td>
                                <input type="text" name="customer_email" value="<?php echo $orderFill['customer_email'] ?>" >
                            </td>
                        </tr> <tr>
                            <td>
                                customer_address:-
                            </td>
                            <td>
                                <input type="text" name="customer_address" value="<?php echo $orderFill['customer_address'] ?>" >
                            </td>
                        </tr> <tr>
                           
                        <tr>
                            <td>status:-</td>
                            <td>
                                <select name="status" id="status" >
                                   <option <?php if( $orderFill['status'] == "confirmed"){ echo "selected" ;}?> value="confirmed">confirmed</option>
                                   <option <?php if( $orderFill['status'] == "pending"){ echo "selected" ;}?> value="pending">pending</option>
                                   <option <?php if( $orderFill['status'] == "cancalled"){ echo "selected" ;}?> value="cancalled">cancalled</option>
                                   <option <?php if( $orderFill['status'] == "deliverd"){ echo "selected" ;}?> value="deliverd">deliverd</option>
                                </select>
                            </td>
                        </tr>
                      
                        <tr>
                            <input type="hidden" name="id" value="<?php echo $orderFill['id'];?>">
                            <td colspan="2"><button type="submit" name="update-order">submit</button></td>
                        </tr>


<?php

                          } 
                          ?>
                       

                    </table>

                </form>
            </div>
        </div>
    </section>
    <?php include'./component/footer.php'; ?>
</body>

</html>