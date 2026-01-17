<?php
include_once __DIR__ . '/connection/sqlconn.php';

function addCat($conn){
    $sql = "SELECT * FROM categery_tbl WHERE active = 'yes' limit 3";
    $res = mysqli_query($conn, $sql);

    $count = mysqli_num_rows($res);
    $data = [];
    if($count > 0){
        while ( $row = mysqli_fetch_assoc($res)){
              $data[]= $row;
        }
       return $data;
        
    }
    return null;
}
function addCats($conn){
    $sql = "SELECT * FROM categery_tbl WHERE active = 'yes'";
    $res = mysqli_query($conn, $sql);

    $count = mysqli_num_rows($res);
    $data = [];
    if($count > 0){
        while ( $row = mysqli_fetch_assoc($res)){
              $data[]= $row;
        }
       return $data;
        
    }
    return null;
}

function getFood($conn){
    $sql = "SELECT * from food_tbl where active = 'yes' limit 2";
    $res= mysqli_query($conn, $sql);
    $count = mysqli_num_rows($res);
    $data = [];
    if($count > 0){
        while( $row = mysqli_fetch_assoc($res)){
$data[]= $row;
}
return $data;
    }
    return null;

}
function getFoods($conn){
    $sql = "SELECT * from food_tbl where active = 'yes'";
    $res= mysqli_query($conn, $sql);
    $count = mysqli_num_rows($res);
    $data = [];
    if($count > 0){
        while( $row = mysqli_fetch_assoc($res)){
$data[]= $row;
}
return $data;
    }
    return null;
}


function searchFood($conn , $search){
    $sql = "SELECT * FROM food_tbl where title like '%$search%' or description like '%$search%'";
        $res= mysqli_query($conn, $sql);
    $count = mysqli_num_rows($res);
    $data = [];
    if($count > 0){
        while( $row = mysqli_fetch_assoc($res)){
$data[]= $row;
}
return $data;
    }
    return null;
}

function searchCategery($conn , $id){
    $sql = "SELECT * FROM food_tbl where categery = '$id'";
        $res= mysqli_query($conn, $sql);
    $count = mysqli_num_rows($res);
    $data = [];
    if($count > 0){
        while( $row = mysqli_fetch_assoc($res)){
$data[]= $row;
}
return $data;
    }
    return null;
}

function getCatTitle($conn , $id){
    $sql = "SELECT * FROM categery_tbl where id = $id";
        $res= mysqli_query($conn, $sql);
    $count = mysqli_num_rows($res);
    $data = [];
    if($count > 0){
        while( $row = mysqli_fetch_assoc($res)){
$data[]= $row;
}
return $data;
    }
    return null;
}

function getOrderData($conn , $id){
    $sql = "SELECT * FROM food_tbl where id = $id";
        $res= mysqli_query($conn, $sql);
    $count = mysqli_num_rows($res);
    $data = [];
    if($count > 0){
        while( $row = mysqli_fetch_assoc($res)){
$data[]= $row;
}
return $data;
    }
    return null;
}


if(isset($_POST['order-submit'])){
    $food = $_POST['food'];
    $prize = $_POST['prize'];
    $name = $_POST['name'];
    $quantity = $_POST['qty'];
    $total = $quantity * $prize;
    $date = date("d-m-Y H:i:sa");
    $status = "confirmed";
    $contect = $_POST['contect'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $sql="INSERT INTO order_tbl SET 
    food = '$food',
    prize = $prize,
    qty = $quantity,
    total = $total,
    order_date = '$date',
    status = '$status',
    customer_contact = '$contect',
    customer_name = '$name',
    customer_address = '$address',
    customer_email = '$email'
    ";   
        $res= mysqli_query($conn, $sql);
if($res == true){
    $_SESSION['data-u']='<div class="success-alert">your order successfully done</div>';
                        header('location:'. SITEURL . 'successImg.php');  
}
    
}


?>