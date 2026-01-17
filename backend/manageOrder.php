<?php 
include_once __DIR__ . '/connection/sqlconn.php';
function getOrderDetails($conn){
   $sql = "SELECT * FROM order_tbl";
   $res = mysqli_query($conn, $sql);
   $data = [];
   $count = mysqli_num_rows($res);
   if($count > 0){
    while( $row = mysqli_fetch_assoc($res)){
 $data[]= $row;
    }
   
    return $data;
   }
  return null;
}


function fillOrderUpdate($conn,$id){
    $sql = "SELECT * FROM order_tbl where id= $id";
    $res = mysqli_query($conn, $sql);
    $data = [];
   $count = mysqli_num_rows($res);
   if($count > 0){
        $row = mysqli_fetch_assoc($res);
 $data[]= $row;

   }
   return $data;
}


if(isset($_POST['update-order'])){
    $id = $_POST['id'];
    $food = $_POST['food'];
    $prize = $_POST['prize'];
    $qty = $_POST['qty'];
    $total = $_POST['total'];
    $name = $_POST['customer_name'];
    $email = $_POST['customer_email'];
    $contact = $_POST['customer_contact'];
    $address = $_POST['customer_address'];
    $status = $_POST['status'];

    $sql = "UPDATE order_tbl set 
    food = '$food',
    prize = $prize,
    qty =  $qty,
    total = $total,
    customer_name = '$name',
    customer_email = '$email',
    customer_contact =  '$contact',
    customer_address = '$address',
    status = '$status' where id = $id
    ";
    $res = mysqli_query($conn, $sql);
    if($res== true){
         $_SESSION['update']='<div class="success-alert">the entery is successfully updated</div>';
                        header('location:'. SITEURL . 'admin/order.php');  
    }else{
         $_SESSION['update']='<div class="error-alert">the entery is not updated</div>';
                        header('location:'. SITEURL . 'admin/order.php');  
    }
}


function countOrder($conn){
    $sql = "SELECT SUM(total) AS total_rupee FROM order_tbl where status = 'deliverd'";
    $res = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($res);
    return $row['total_rupee'];
}



?>


