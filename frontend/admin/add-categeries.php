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
    
    
    
    ?>

    <!-- menu content -->
    <section class="menucontent">
        <div class="wrapper">
            <h1 class="item-center middle-text">manage category</h1>
            <div class="addcat-box">
                <form action="../../backend/manageCategery.php" method="post" enctype="multipart/form-data">
                    <table>
                        <tr>
                            <td>
                                Title:-
                            </td>
                            <td>
                                <input type="text" name="title">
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
                                <input type="radio" name="featured" value="yes">yes
                                <input type="radio" name="featured" value="no">no

                            </td>
                        </tr>
                        <tr>
                            <td>
                                active:-
                            </td>
                            <td>
                                <input type="radio" name="active" value="yes">yes
                                <input type="radio" name="active" value="no">no

                            </td>
                        </tr>
                        <tr>
                            <td colspan="2"><button type="submit" name="submit-category">submit</button></td>
                        </tr>

                    </table>

                </form>
            </div>
        </div>
    </section>
    <?php include'./component/footer.php'; ?>
</body>

</html>