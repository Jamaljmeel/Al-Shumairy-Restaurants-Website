<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="../Css/css/bootstrap.css">
    <link rel="stylesheet" href="../Css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri&family=Cairo:wght@200&family=Poppins:wght@100;200;300&family=Tajawal:wght@300&display=swap" rel="stylesheet">
    <meta charset="UTF-8">

    <title>Products | المنتجات </title>
    <style>
        h3{
            font-family: 'Cairo', sans-serif;
            font-weight: bold;
            margin-top:20px;
        }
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
        #a{
            margin-top: 20px;
            font-weight: bold;
        }
        main{
            width: 80%;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light text-white"> 
        <div class="container-fluid">
       <br> <a class="navbar-brand"  href="../log.php">admin</a>
             <a  href="#"> <img src="images/fhj (5).jpg" alt="مطاعم الشميري رويال" width="60px" height="60px"></a>
           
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
                        <a class="nav-link" href="../cont.php" style="padding-right: 20px;">اتواصل معنا</a>
                        <a class="nav-link" href="../login.php" style="padding-right: 20px;">تسجيل الدخول</a>
                        <a class="nav-link" href="../about.php" style="padding-right: 20px;">معلومات حولنا</a>
                        <a class="nav-link" href="../Mun.php" style="padding-right: 20px;">قائمة الطعام</a>
                        <a class="nav-link active" aria-current="page" href="../Indexx.php" style="padding-right: 20px;">الصفحة الرئسية</a> 
                       </div> 
                    </div> 
                    <a href="../login.php"><i class="fa-solid fa-cart-shopping" style=" font-size: 20px; "></i></a>
                </div>
             </nav>
    <script src="../js/bootstrap.bundle.min.js"></script>
    <center>
        <h3> حذف او تعديل وجبة</h3>
        <center id="a">
    <a href='../admin.php' class='btn btn-dark'> رجوع</a>
   </center>
    </center>
    <?php
    include('config.php');
    $result = mysqli_query($con, "SELECT * FROM prod");
    while($row = mysqli_fetch_array($result)){
        echo "
        <center>
        <main>
            <div class='card' style='width: 15rem;'>
                <img src='$row[image]' class='card-img-top'>
                <div class='card-body'>
                    <h5 class='card-title'>$row[name]</h5>
                    <p class='card-text'>$row[price]</p>
                    <a href='delete.php? id=$row[id]' class='btn btn-danger'>حذف منتج</a>
                    <a href='update.php? id=$row[id]' class='btn btn-primary'>تعديل منتج</a>
                </div>
            </div>
        </main>
        <center>
        ";
    }
    ?>
  
</body>
</html>