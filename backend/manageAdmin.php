<?php
include_once __DIR__ . '/connection/sqlconn.php';

// this code add admin
      if(isset($_POST['add-admin'])){
       
        $full_name= $_POST['fullname'];
      $username = trim($_POST['username']);
$password = md5(trim($_POST['password']));

        $sql="INSERT into admin_tbl set 
        full_name='$full_name',
                username='$username',
        password='$password'
        ";
        $res=mysqli_query($conn,$sql);
        if($res==true){
           $_SESSION['add']="data is inserted";
           header("location:".SITEURL."admin/admin.php");
        }else{
             $_SESSION['add']="data is  not inserted";
           header("location:".SITEURL."admin/add-admin.php");
        }





        
      }



      function getAllAdmins($conn){
        $sql = "SELECT * from admin_tbl";
        return mysqli_query($conn, $sql);
      }


// this code is delete admin
      if(isset($_GET['aid'])){
       $id = $_GET['aid'];
       $sql = "DELETE FROM `admin_tbl` WHERE `admin_tbl`.`id` = $id";
       $res = mysqli_query($conn, $sql);
       if($res){
        return header('location:'.SITEURL.'admin/admin.php');
       }
      }

// fill the form
      if(isset($_GET['uid'])){
        $id = $_GET['uid'];
        $sql = "SELECT * from admin_tbl where id ='$id'";
        $res = mysqli_query($conn, $sql);
        if($res && mysqli_num_rows($res) > 0){
            $rows= mysqli_fetch_assoc($res);
            // header('location:'.SITEURL.'admin/updateAdmin.php');
        }else{
            echo "no data found";
        }
      }

      // update data
      if(isset($_POST['update-admin'])){
        $id= $_POST['id'];
        $fullname = $_POST['fullname'];
        $username = $_POST['username'];
        $password = $_POST['password'];
$sql = "UPDATE admin_tbl SET full_name='$fullname', username='$username', password='$password' WHERE id='$id'";
        $res = mysqli_query($conn, $sql);
        if($res){
            header('location:'.SITEURL.'admin/admin.php');
        }
        else{
            echo "the data is not updated";
        }
      }

      if(isset($_POST['login-submit'])){
       $username = trim($_POST['username']);
$password = md5(trim($_POST['password']));

      
        $sql= "SELECT * FROM admin_tbl where username='$username' and password ='$password'";
        $res = mysqli_query($conn , $sql);
        $count = mysqli_num_rows($res);
        if($count > 0){
        $_SESSION['admin']= $username;
        header('location:'.SITEURL.'admin/index.php');
        }else{
          $_SESSION['login-not']= '<div class="error-alert">something went wrong....</div>';

          header('location:'.SITEURL.'admin/login.php');

        }

      }


      function countAdmin($conn){
    $sql = "SELECT COUNT(*) AS TOTAL FROM admin_tbl";
    $res = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($res);
    return $row['TOTAL'];
}
      ?>