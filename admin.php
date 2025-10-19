<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="Css/all.min.css">
    <link rel="stylesheet" href="Css/css/bootstrap.css">
    <style>
        .sss {
            margin-top: 3%;
            
        }
        .sss a{
            font-weight: bold;
            padding: 15px;
            margin: 20px;
        }
        h1{
            text-align: center;
            margin-top: 20px;
            font-weight: bold;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light text-white"> 
        <div class="container-fluid">
            <a class="navbar-brand"  href="log.php">admin</a>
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
             <center><img src="img/الحلول-العملية-عند-تعذر-تسجيل-الدخول-إلى-لوحة-تحكم-الووردبريس-01-2-1600x900.png" alt="control" width="500px" style="margin-top:50px;"></center>
             <h1>لوحة تحكم الادمن</h1>
             <div class="sss">
             <center>
             <a href='admin/index.php' class='btn btn-dark'>اضافة وجبات </a>
             <a href='admin/products.php' class='btn btn-dark'>حذف او تعدل الوجبات </a>
             <a href='admin/acounts.php' class='btn btn-dark'> حسابات عملائنا</a>
             <a href='admin/sugges.php' class='btn btn-dark'> اقتراحات العملاء</a>
            
            </center>
        </div>
    <script src="js/bootstrap.bundle.min.js"></script>
    
</body>
</html>