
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
     include '../../backend/manageAdmin.php';?>
     <!-- menu content -->
      <section class="menucontent">
        <div class="wrapper">
             <h1 class=" middle-text text-center">Update Admin</h1>
             <form action="../../backend/manageAdmin.php" method="post">

 <table class="tbl-addadmin"> 
            <tr>
                <td class="label-add">full name:</td>
                <td> 
                                        <input type="hidden"  name="id" value="<?php echo $rows['id'];?>">

                    <input  class="tb-in" type="text" placeholder="enter full name" name="fullname" value="<?php echo $rows['full_name'];?>">
                </td>
                </tr>
                <tr>

                <td class="label-add">username:</td>
                <td>
                    <input  class="tb-in" type="text" placeholder="enter username" name="username" value="<?php echo $rows['username'];?>">
                </td>
                </tr>
                 <tr>
                    <td class="label-add">password:</td>
 <td>
                    <input  class="tb-in" type="password" placeholder="enter password" name="password" value="<?php echo $rows['password'];?>">
                </td>
                 </tr>
                <tr >
                   
                 <td colspan="2">
                  <input type="submit" value="update now" name="update-admin">
                </td>
            </tr>
        </table>
             

             </form>
       
        </div>
      </section>
      


           <?php include'./component/footer.php'; ?>

</body>
</html>