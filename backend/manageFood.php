<?php include_once __DIR__ . "/connection/sqlconn.php";

function addCat($conn){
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


if(isset($_POST['submit-addfood'])){
    $title = $_POST['title'];
    $description = $_POST['description'];
    $prize = $_POST['prize'];
    $categery = $_POST['categery'];
    if(isset($_POST['featured'])){
        $featured = $_POST['featured'];
    }else{
       $featured = "no";
    }
    if(isset($_POST['active'])){
        $active = $_POST['active'];
    }else{
       $active = "no";
    }

    if(isset($_FILES['image']['name'])){
        $image_name = $_FILES['image']['name'];
        $imgarr = explode('.', $image_name);
        $ext = end($imgarr);
$image_name = "Foodimage".rand(000,999).'.'.$ext;
        $source = $_FILES['image']['tmp_name'];
  $dest = __DIR__ . "/../images/foodImage/" . $image_name;        $sent = move_uploaded_file($source,$dest);
        if($sent == false){
              $_SESSION['sent-img']= '<div class="error-alert">the image not inserted </div>';
        header('location:'. SITEURL . 'admin/food.php');  

        }
    }else{
        $image_name ="";

    }


    $sql= "INSERT INTO food_tbl set 
    title = '$title',
    description = '$description',
    prize = $prize,
    categery= '$categery',
    featured = '$featured',
    active = '$active',
    image_name = '$image_name'
    ";

    $res = mysqli_query($conn, $sql);
    if($res == true){
          $_SESSION['success']= '<div class="success-alert">data is  inserted succesfully </div>';
        header('location:'. SITEURL . 'admin/food.php');  
    }else{
           $_SESSION['success']= '<div class="error-alert">data is not inserted succesfully </div>';
        header('location:'. SITEURL . 'admin/food.php');  
    }


}




function getFoodData($conn){
        $sql = "SELECT * from food_tbl";
        $res = mysqli_query($conn, $sql);
        $count = mysqli_num_rows($res);
        $data = [];
        if($count > 0){
            while ($row = mysqli_fetch_assoc($res)){
                  $data[]= $row;

            }
        }
        return $data;
}



if(isset($_GET['did']) && isset($_GET['image_name'])){
    $id = $_GET['did'];
    $image = $_GET['image_name'];
    if($image != ""){
        $path = '../images/foodImage/'.$image;
        $remove = unlink($path);
        if($remove == false){
              $_SESSION['img-p']= '<div class="error-alert">image not deleted in folder</div>';
        header('location:'. SITEURL . 'admin/food.php'); 
        }
    }
    $sql  = "DELETE from  food_tbl where id = $id"; 
    $res = mysqli_query($conn, $sql);
    if($res == true){
     $_SESSION['delete-food']= '<div class="success-alert">data is successfully deleted</div>';
        header('location:'. SITEURL . 'admin/food.php'); }
        else{
            $_SESSION['delete-food']= '<div class="error-alert">data is not successfully deleted</div>';
        header('location:'. SITEURL . 'admin/food.php'); 
        }
}

function fillFoodData($conn, $id){
    if(empty($id)){
        return null;
    }

    $sql = "SELECT * FROM food_tbl WHERE id = $id";
    $res = mysqli_query($conn, $sql);

    if(mysqli_num_rows($res) > 0){
        return mysqli_fetch_assoc($res); 
    }

    return null;
}

if(isset($_POST['submit-updatefood'])){
    $id = $_POST['id'];
    $title = $_POST['title'];
    $categery = $_POST['categery'];
    $prize = $_POST['prize'];
    $description = $_POST['description'];
    $active = $_POST['active'];
    $featured = $_POST['featured'];
    $current_img = $_POST['current_image'];


    
if(isset($_FILES['image']['name']) && $_FILES['image']['name'] != ""){
        $image_name = $_FILES['image']['name'];
        $imgarr = explode('.', $image_name);
        $ext = end($imgarr);
        $image_name = 'foodImage'.rand(000,999).'.'.$ext;
        $source = $_FILES['image']['tmp_name']; 
        $dest = '../images/foodImage/'.$image_name; 
        $move = move_uploaded_file($source,$dest);
        if($move == false){
  $_SESSION['image-food']= '<div class="error-alert">image data is not successfully added</div>';
        header('location:'. SITEURL . 'admin/food.php'); 
        }
        $path = "../images/foodImage/".$current_img;

    $remove =  unlink($path);


        if($remove== false){
             $_SESSION['image-remove']= '<div class="error-alert">image data is not successfully deleted</div>';
        header('location:'. SITEURL . 'admin/food.php'); 
        }
    }else{
        $image_name= $current_img;
    }


    $sql = "UPDATE food_tbl SET
title='$title',
description='$description',
prize='$prize',
categery='$categery',
featured='$featured',
active='$active',
image_name='$image_name'
WHERE id=$id";

    $res = mysqli_query($conn, $sql);
    if($res== true){
         $_SESSION['update-food']= '<div class="success-alert">image data is not successfully added</div>';
        header('location:'. SITEURL . 'admin/food.php'); 
    }
    else{
          $_SESSION['update-food']= '<div class="error-alert">image data is not successfully added</div>';
        header('location:'. SITEURL . 'admin/food.php'); 
    }

}

function countFood($conn){
    $sql = "SELECT COUNT(*) AS TOTAL FROM food_tbl";
    $res = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($res);
    return $row['TOTAL'];
}


?>