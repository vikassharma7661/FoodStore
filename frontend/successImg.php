<!DOCTYPE html>
<html>
<head>
    <title>Order Success</title>

    <style>
        body{
            margin: 0;
        }

       .success-screen{
    width: 100%;
    height: 100vh;
    background-color: white;
    background: url("../images/conf2.gif") no-repeat center;
    background-size: 70%;
    background-color: #ffffffff; /* blank space ka color */
}
.success-msg{
    position: absolute;
    top: 50%;
    right: -400px;   /* start outside screen */
    transform: translateY(-50%);
    background: rgba(0, 0, 0, 0.7);
    color: #fff;
    padding: 15px 25px;
    border-radius: 5px;
    font-size: 18px;
    white-space: nowrap;

    animation: slideIn 1s ease forwards;
    animation-delay: 0.5s;
}

/* SLIDE FROM RIGHT */
@keyframes slideIn{
    from{
        right: -400px;
        opacity: 0;
    }
    to{
        right: 30px;
        opacity: 1;
    }
}

    </style>

    <script>
        setTimeout(function(){
            window.location.href = "./index.php"; // main page
        }, 3000);
    </script>
</head>
<body>

<div class="success-screen"> <div class="success-msg">
        ✅ Your order has been successfully placed!
    </div></div>

</body>
</html>
