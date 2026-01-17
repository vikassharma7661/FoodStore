<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/adminStyle.css">
</head>
<body>
   <div class="login-cont">
   
    <h1 class="item-center padding-bottom">
        Login Admin
    </h1>
     <?php
     include '../../backend/connection/sqlconn.php';
    if(isset($_SESSION['login-not'])){
      echo  $_SESSION['login-not'];
    //   unset($_SESSION['login-not']);
    }
    
    ?>
    <form action="../../backend/manageAdmin.php" method="post">
 <div class=" item-center padding-bottom">      
        <label for="">Username:</label>
        <input type="text" name="username" id="username" placeholder="enter your username">
    </div>
    <div class="item-center padding-bottom">
          <label for="">Password:</label>
        <input type="password" name="password" id="password" placeholder="enter your password">
    </div>
    <div class="item-center padding-bottom">
 <button 

   type="submit" name="login-submit">  Login Now   </button>
    </div>
  
    </form>
   
   </div>
   

</body>
</html>