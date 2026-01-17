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
     include '../../backend/manageCategery.php';
     $categories = getCategery($conn);
     ?>

     <!-- menu content -->
      <section class="menucontent">
        <div class="wrapper">
             <h1 class="item-center middle-text">manage category</h1>
             <div class="admintasks ">
              <?php 
              if(isset($_SESSION['inserted'])){
                echo $_SESSION['inserted'];
                unset($_SESSION['inserted']);
              }
              
                if(isset($_SESSION['remove'])){
                echo $_SESSION['remove'];
                unset($_SESSION['remove']);
              }
                if(isset($_SESSION['done'])){
                echo $_SESSION['done'];
                unset($_SESSION['done']);
              }
              if(isset($_SESSION['data-u'])){
                echo $_SESSION['data-u'];
                unset($_SESSION['data-u']);
              }
              ?>
              <div class="item-center"> 
<a href="add-categeries.php " >
              <button  class="btn1Hover btn1 br addbtn">
                
                  add category
              </button>  </a>

              </div>
              
               <?php 
                  // if(isset($_SESSION['add'])){
                  //   echo $_SESSION['add'];
                  //   unset($_SESSION['add']);
                  // }
                  
                  ?>

              <table class="admintb">
                <tr>
                  <th>sr no</th>
                  <th>title</th>
                  <th>img</th>
                  <th>featured</th>
                  <th> active</th>
                  <th>actions</th>
                </tr>
                
                  <?php
                  $SR = 1;
                  foreach($categories as $cat){  ?>
                   <tr>
                  <td><?php echo  $SR++ ;  ?></td>

                  <td><?php echo $cat['title'] ;  ?></td>
                  <td><img src="../../images/categeryimage/<?php echo $cat['image_name'];?>" alt="not found" width="100px" srcset="">   </td>
                  <td><?php echo $cat['featured'] ; ?></td>
                   <td><?php echo $cat['active'] ; ?></td>



   
                  <td class="up-delbtn">
                    <button type="submit" name="delete" class="deletebtn"><a href="../../backend/manageCategery.php?did=<?php echo $cat['id']; ?>&image_name=<?php echo $cat['image_name'];?>">delete</a></button>

                    <button type="submit" name="update" class="updatebtn"><a href="./update-Categery.php?id=<?php echo $cat['id']; ?>">update</a></button>
                  </td>
                </tr>

                <?php  }
                  ?>
               
            

                
              </table>
             </div>
        </div>
      </section>


           <?php include'./component/footer.php'; ?>

</body>
</html>