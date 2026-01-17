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
     <?php include'./component/menubar.php'; ?>

     <!-- menu content -->
      <section class="menucontent">
        <div class="wrapper ">
             <h1 class="middle-text text-center">manage admin</h1>
             <form action="../../backend/manageAdmin.php" method="post">

 <table class="tbl-addadmin">
            <tr>
                <td class="label-add">full name:</td>
                <td>
                    <input type="text" class="tb-in" placeholder="enter full name" name="fullname">
                </td>
                </tr>
                <tr>

                <td class="label-add">username:</td>
                <td>
                    <input type="text" class="tb-in" placeholder="enter username" name="username">
                </td>
                </tr>
                 <tr>
                    <td class="label-add">password:</td>
 <td>
                    <input type="password" class="tb-in" placeholder="enter password" name="password">
                </td>
                 </tr>
                <tr >
                   
                 <td colspan="2">
                    <input type="submit"  value="add " name="add-admin" >
                </td>
            </tr>
        </table>
             

             </form>
       
        </div>
      </section>
      


           <?php include'./component/footer.php'; ?>

</body>
</html>