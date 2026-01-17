<?php
// include "./connection/sqlconn.php";
include_once __DIR__ . '/connection/sqlconn.php';
if(isset($_POST['submit-category'])){ 
    $title = $_POST['title']; 
    $featured= $_POST['featured']; 
    $active= $_POST['active'];
    $image_name = $_FILES['image']['name'];
$img_arr = explode('.', $image_name); // pehle variable
$ext = end($img_arr);                 // ab last value
$image_name = "CatgeryImage". rand(000, 999) . ".". $ext ;
$source_address = $_FILES['image']['tmp_name'];
$destination = "../images/categeryimage/" . $image_name;
$sent = move_uploaded_file($source_address, $destination);
$sql = "INSERT INTO categery_tbl SET 
    title = '$title',
    featured = '$featured', 
    active = '$active', 
    image_name = '$image_name' 
";
$res = mysqli_query($conn, $sql); 
    if($res == true){
        $_SESSION['inserted']= '<div class="success-alert">data is inserted successfully</div>';
        header('location:'. SITEURL . 'admin/categery.php');  
    }else{
        $_SESSION['inserted']= '<div class="error-alert">data is not inserted  successfully</div>';
                header('location:'. SITEURL . 'admin/categery.php');  
    }
}
function getCategery($conn){
    $sql = "SELECT * FROM categery_tbl";
    $res = mysqli_query($conn, $sql);
    $data= [];
    if($res && mysqli_num_rows($res) > 0){
      while($row = mysqli_fetch_assoc($res)){
        $data[]= $row;        
      }  
    }
return $data;
}
if(isset($_GET['did']) && isset($_GET['image_name'])){
    $id = $_GET['did'];
    $img = $_GET['image_name'];
if($img != ""){
    $path = "../images/categeryimage/".$img;
    $remove= unlink($path);
    if($remove == false){
        $_SESSION['remove']='<div class="error-alert">image not remove in the folder</div>';
                        header('location:'. SITEURL . 'admin/categery.php');  

    }
}
    $sql= "DELETE from categery_tbl where id = $id";
    $res = mysqli_query($conn,$sql);

if($res== true){
            $_SESSION['done']='<div class="success-alert">the entery is successfully remove</div>';
                        header('location:'. SITEURL . 'admin/categery.php');  
}else{
        $_SESSION['done']='<div class="success-alert">the entery is successfully remove</div>';
                        header('location:'. SITEURL . 'admin/categery.php');  
}
}
function fillCat($conn, $id){
    $sql = "SELECT * FROM categery_tbl WHERE id = $id";
    $res = mysqli_query($conn, $sql);

    $count = mysqli_num_rows($res);

    if($count > 0){
        $row = mysqli_fetch_assoc($res);
        return $row;
    }
    return null;
}

if(isset($_POST['submit-updated'])){
$id = $_POST['id'];
$current_img = $_POST['image_name'];
$title = $_POST['title'];
$featured = $_POST['featured'];
$active = $_POST['active'];
if(isset($_FILES['image']['name'])){
    $image_name = $_FILES['image']['name'];
    if($image_name != ""){
 $img_arr = explode('.', $image_name); // pehle variable
$ext = end($img_arr);                 // ab last value
$image_name = "CatgeryImage". rand(000, 999) . ".". $ext ;
$source_address = $_FILES['image']['tmp_name'];
$destination = "../images/categeryimage/" . $image_name;
$sent = move_uploaded_file($source_address, $destination);
if($sent == false){
        $_SESSION['sent']= '<div class="error-alert">the entery is successfully remove</div>';
                                header('location:'. SITEURL . 'admin/categery.php');  

}
  $path = "../images/categeryimage/".$current_img;
    $remove= unlink($path);
    if($remove == false){
        $_SESSION['remove']='<div class="error-alert">image not remove in the folder</div>';
                        header('location:'. SITEURL . 'admin/categery.php');  

    }


    }else{
       $image_name =  $current_img ;
    }
 

}else{
     $image_name = $current_img ;
}





$sql= "UPDATE categery_tbl set
title = '$title',
image_name = '$image_name',
featured = '$featured',
active = '$active' 
where id = $id
";


$res= mysqli_query($conn, $sql);
if($res == true){
 $_SESSION['data-u']='<div class="success-alert">the entery is successfully updated</div>';
                        header('location:'. SITEURL . 'admin/categery.php');  
}

}


function countCategery($conn){
    $sql = "SELECT COUNT(*) AS TOTAL FROM categery_tbl";
    $res = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($res);
    return $row['TOTAL'];
}


?>