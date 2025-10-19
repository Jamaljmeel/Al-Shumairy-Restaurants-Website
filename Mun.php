<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>قائمة الطعام</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="Css/all.min.css">
    <link rel="stylesheet" href="Css/css/bootstrap.css">
     <style>
        .card{
            float: right;
            margin-top: 20px;
            margin-left: 10px;
            margin-right: 10px;
        }
        .card img{
            width: 100%;
            height: 200px;
        }
        main{
            width: 80%;
        }
    </style>
    </head>
 <body>
    <section id="menu">

    <nav class="navbar navbar-expand-lg navbar-light bg-light text-white"> 
        <div class="container-fluid">
       <br> <a class="navbar-brand"  href="log.php">admin</a>
             <a  href="#"> <img src="img/fhj (5).jpg" alt="مطاعم الشميري رويال" width="60px" height="60px"></a>
           
              <button class="navbar-toggler"
               type="button"
                data-bs-toggle="collapse"
                 data-bs-target="#navbarNavAltMarkup"
                  aria-controls="navbarNavAltMarkup"
                   aria-expanded="false"
                    aria-label="Toggle navigation">
                 <span class="navbar-toggler-icon"></span>
                 </button>
                  <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
                     <div class="navbar-nav" style="margin-left: 50%; font-weight: bold; font-size: 17px;"> 
                        <a class="nav-link" href="cont.php" style="padding-right: 20px;">اتواصل معنا</a>
                        <a class="nav-link" href="login.php" style="padding-right: 20px;">تسجيل الدخول</a>
                        <a class="nav-link" href="about.php" style="padding-right: 20px;">معلومات حولنا</a>
                        <a class="nav-link" href="Mun.php" style="padding-right: 20px;">قائمة الطعام</a>
                        <a class="nav-link active" aria-current="page" href="Indexx.php" style="padding-right: 20px;">الصفحة الرئسية</a> 
                       </div> 
                    </div> 
                    <a href="login.php"><i class="fa-solid fa-cart-shopping" style=" font-size: 20px; "></i></a>
                </div>
             </nav>
    <script src="js/bootstrap.bundle.min.js"></script>

       
        <div class="title">
            <h2>قائمة الطعام </h2>
            <p>كل ما تشتهي يوجد معنا</p>
        </div>
        <?php
       $con = mysqli_connect('localhost','root','','shop_db');
        $result = mysqli_query($con, "SELECT * FROM prod");
        while($row = mysqli_fetch_array($result)){
            echo "
            <center>
            <main>
                <div class='card' style='width: 17rem;'>
                    <img src='admin/$row[image]' class='card-img-top'>
                    <div class='card-body'>
                        <h5 class='card-title'>$row[name]</h5>
                        <p class='card-text'>$row[price]</p>
                        <a href='login.php' class='btn btn-dark'> اضافة الى السلة</a>
                       
                    </div>
                </div>
            </main>
            <center>
            ";
        }
        ?>

</body>
</html>