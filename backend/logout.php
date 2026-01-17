<?php
include './connection/sqlconn.php';
session_start();


session_destroy();

header('location:'.SITEURL.'admin/index.php');

?>
