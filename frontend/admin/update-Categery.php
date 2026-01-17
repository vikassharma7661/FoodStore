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
    include "../../backend/manageCategery.php" ;
   $fill = fillCat($conn, $_GET['id']);



    ?>

    <!-- menu content -->
    <section class="menucontent">
        <div class="wrapper">
            <h1 class="item-center middle-text">update category</h1>
            <div class="addcat-box">
                <form action="../../backend/manageCategery.php" method="post" enctype="multipart/form-data">
                    <table>
                        <tr>
                            <td>
                                Title:-
                            </td>
                            <td>
                                <input type="text" name="title" value="<?php echo $fill['title'];?>">
                            </td>
                        </tr>
                        <tr>
                            <td>
                                current:-
                            </td>
                            <td>
                                <img src="../../images/categeryimage/<?php echo $fill['image_name'];?>" alt="" width="125px" srcset="">
                            </td>
                        </tr>
                        <tr>
                            <td>
                                image:-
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
                                <input <?php if($fill['featured'] == "yes"){echo "checked";}?> type="radio"
                                    name="featured" value="yes">yes
                                <input <?php if($fill['featured'] == "no"){echo "checked";}?> type="radio"
                                    name="featured" value="no">no

                            </td>
                        </tr>
                        <tr>
                            <td>
                                active:-
                            </td>
                            <td>
                                <input <?php if($fill['active'] == "yes"){echo "checked";}?> type="radio" name="active"
                                    value="yes">yes
                                <input <?php if($fill['active'] == "no"){echo "checked";}?> type="radio" name="active"
                                    value="no">no

                            </td>
                        </tr>
                        <tr>
                            <input type="hidden" name="image_name" value="<?php echo $fill['image_name'] ?>">
                            <input type="hidden" name="id" value="<?php echo $fill['id'] ?>">

                            <td colspan="2"><button type="submit" name="submit-updated">submit</button></td>
                        </tr>

                    </table>

                </form>
            </div>
        </div>
    </section>
    <?php include'./component/footer.php'; ?>
</body>

</html>