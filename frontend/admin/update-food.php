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
    if(isset($_GET['id'])){
       $id = $_GET['id'];
    $foodData = fillFoodData($conn, $id);
    }
    ?>

    <!-- menu content -->
    <section class="menucontent">
        <div class="wrapper">
            <h1 class="item-center middle-text">update food</h1>
            <div class="addcat-box">
                <form action="../../backend/manageFood.php" method="post" enctype="multipart/form-data">
                    <table>
                        <tr>
                            <td>
                                Title:-
                            </td>
                            <td>
                                <input type="text" name="title" value="<?php  echo $foodData['title'];?>">
                            </td>
                        </tr>
                        <tr>
                            <td>
                                prize:-
                            </td>
                            <td>
                                <input type="text" name="prize" value="<?php  echo $foodData['prize'];?>">
                            </td>
                        </tr>
                        <tr>
                            <td>
                                description:-
                            </td>
                            <td>
                                <input type="text" name="description" value="<?php  echo $foodData['description'];?>">
                            </td>
                        </tr>
                        <tr>
                            <td>categery</td>
                            <td>
                                <select name="categery" id="categery">


                                    <?php
                                   $addcategery = addCat($conn);
                                   foreach($addcategery as $cat){
                                    $curent_cat = $foodData['categery'];
                                    ?>
                                    <option <?php if($curent_cat == $cat['id']){ echo "selected";}; ?> value="<?php echo $cat['id']?>"><?php echo $cat['title']?></option>

                                    <?php


                                   }
                                   ?>


                                </select>
                            </td>
                        </tr>
                         <tr>
                            <td>
                                current image:-
                            </td>
                            <td>
                                <img src="../../images/foodImage/<?php  echo $foodData['image_name'];?>" width="125px" alt="">
                            </td>
                        </tr>
                        <tr>
                            <td>
                              new   image:-
                            </td>
                            <td>
                                <input type="file" name="image">
                            </td>
                        </tr>
                        <tr>
                            <td>
                                featured:-
                            </td>
                            <td>
                                <input <?php if($foodData['featured'] == 'yes'){echo 'checked';}   ?> type="radio" name="featured" value="yes">yes
                                <input  <?php if($foodData['featured'] == 'no'){echo 'checked';}   ?> type="radio" name="featured" value="no">no

                            </td>
                        </tr>
                        <tr>
                            <td>
                                active:-
                            </td>
                            <td>
                                <input  <?php if($foodData['active'] == 'yes'){echo 'checked';}   ?> type="radio" name="active" value="yes">yes
                                <input  <?php if($foodData['active'] == 'no'){echo 'checked';}   ?> type="radio" name="active" value="no">no

                            </td>
                        </tr>
                        <tr>
                            <td colspan="2"><button type="submit" name="submit-updatefood">submit</button></td>
                        </tr>   <input type="hidden" name="id" value="<?php echo $foodData['id'];?>">
                            <input type="hidden" name="current_image" value="<?php echo $foodData['image_name'];?>">

                    </table>

                </form>
            </div>
        </div>
    </section>
    <?php include'./component/footer.php'; ?>
</body>

</html>