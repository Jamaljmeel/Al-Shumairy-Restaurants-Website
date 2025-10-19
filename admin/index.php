
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri&family=Cairo:wght@200&family=Poppins:wght@100;200;300&family=Tajawal:wght@300&display=swap" rel="stylesheet">
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shope online | اضافة وجبات</title>
    <link rel="stylesheet" href="css/index.css">
    <link rel="stylesheet" href="../Css/all.min.css">
    <link rel="stylesheet" href="../Css/css/bootstrap.css">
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
        <div class="main">
            <form action="insert.php" method="post" enctype="multipart/form-data">
                <h2>اضافة وجبة</h2>
                <img src="fhj (14).jpg" alt="logo" width="390px">
                <br><br>
                <input type="text" name='name' placeholder=" اسم الوجبة">
                <br>
                <input type="text" name='price' placeholder=" سعر الوجبة">
                <br>
                <input type="file" id="file" name='image' style='display:none;'>
                <label for="file"> اختيار صورة للوجبة</label>
                <button type="submit" name='upload'>رفع الوجبة ✅</button><br>
                <a href="../admin.php" > رجوع</a>
            </form>
        </div>
        
    </center>
</body>
</html>