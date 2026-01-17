<?php
if(!isset($_SESSION['admin'])){    
header('location:'.SITEURL.'admin/login.php');
}
?>