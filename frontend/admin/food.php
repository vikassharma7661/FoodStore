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
     include '../../backend/manageFood.php';
     $categories = addCat($conn);
     ?>

    <!-- menu content -->
    <section class="menucontent">
        <div class="wrapper">
            <?php
          if(isset($_SESSION['sent-img'])){
            echo $_SESSION['sent-img'];
            unset($_SESSION['sent-img']);
          }
          if(isset($_SESSION['success'])){
            echo $_SESSION['success'];
            unset($_SESSION['success']);
          }
          
          if(isset($_SESSION['delete-food'])){
             echo $_SESSION['delete-food'];
            unset($_SESSION['delete-food']);
          }
           if(isset($_SESSION['img-p'])){
             echo $_SESSION['img-p'];
            unset($_SESSION['img-p']);
          }
          if(isset($_SESSION['image-food'])){
             echo $_SESSION['image-food'];
            unset($_SESSION['image-food']);
          }
           if(isset($_SESSION['update-food'])){
             echo $_SESSION['update-food'];
            unset($_SESSION['update-food']);
          }
           if(isset($_SESSION['image-remove'])){
             echo $_SESSION['image-remove'];
            unset($_SESSION['image-remove']);
          }
          
          ?>
            <h1 class="item-center middle-text">manage food</h1>
            <div class="admintasks ">

                <div class="item-center">
                    <a href="add-food.php ">
                        <button class="btn1Hover btn1 br addbtn">

                            Add Food
                        </button> </a>

                </div>


                <table class="admintb">
                    <tr>
                        <th>sr no</th>
                        <th>title</th>
                        <th>img</th>
                        <th>description</th>
                        <th>prize</th>
                        <th>categery</th>
                        <th> active</th>
                        <th>featured</th>
                        <th>actions</th>
                    </tr>

                    <?php
                  $fooddata = getFoodData($conn);
                   $sr = 1;
                  foreach($fooddata as $food){
                   

?>
                    <tr>
                        <td><?php echo $sr++ ;  ?></td>

                        <td><?php echo $food['title'] ;  ?></td>
                        <td><img src="../../images/foodImage/<?php echo $food['image_name']; ?>" alt="not found"
                                width="100px"> </td>

                        <td><?php echo $food['description']; ?></td>

                        <td><?php echo $food['prize']; ?></td>

                        <td><?php echo $food['categery']; ?></td>
                        <td><?php echo $food['active'] ;?></td>

                        <td><?php echo $food['featured'] ?></td>

                        <td class="up-delbtn">
                            <button type="submit" name="delete" class="deletebtn"><a
                                    href="../../backend/manageFood.php?did=<?php echo $food['id']; ?>&image_name=<?php echo $food['image_name'];?>">delete</a></button>
                            <input type="hidden" name="id" value="<?php echo $food['id'];?>">
                            <input type="hidden" name="current_image" value="<?php echo $food['image_name'];?>">

                            <button type="submit" name="update" class="updatebtn">
                                <a href="./update-food.php?id=<?php echo $food['id'];?>">update</a></button>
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