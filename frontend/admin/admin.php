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
            include '../../backend/manageAdmin.php';
           $result = getAllAdmins($conn);
     ?>

     <!-- menu content -->
      <section class="menucontent">
        <div class="wrapper   ">
             <h1 class="item-center middle-text">manage admin</h1>
             <div class="admintasks ">
              <div class="item-center"> 
<a href="add-admin.php " >
              <button  class="btn1Hover btn1 br addbtn">
                
                  add admin
              </button>  </a>

              </div>
              
               <?php 
                  if(isset($_SESSION['add'])){
                    echo $_SESSION['add'];
                    unset($_SESSION['add']);
                  }
                  
                  ?>

              <table class="admintb">
                <tr>
                  <th>sr no</th>
                  <th>name</th>
                  <th>username</th>
                  <th>actions</th>
                </tr>
                  <?php
                 
                      $countsr = 1;
                     while( $row= mysqli_fetch_assoc($result)){
                      $id = $row['id'];
                      $fullname = $row['full_name']; 
                      $username = $row['username']; 
                     ?><tr>
                  <td><?php echo  $countsr++ ; ?></td>
                  <td><?php echo $fullname; ?></td>
                  <td><?php echo $username; ?></td>
                  <td class="up-delbtn">
                    <button type="submit" name="delete" class="deletebtn"><a href="../../backend/manageAdmin.php?aid=<?php echo $id; ?>">delete</a></button>

                    <button type="submit" name="update" class="updatebtn"><a href="./updateAdmin.php?uid=<?php echo $id; ?>">update</a></button>
                  </td>
                </tr>
                <?php
                     }  
                  
                  ?>

                
              </table>
             </div>
        </div>
      </section>


           <?php include'./component/footer.php'; ?>

</body>
</html>