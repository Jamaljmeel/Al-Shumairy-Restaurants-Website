

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>log</title>

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">
   <link rel="stylesheet" href="Css/all.min.css">
   <link rel="stylesheet" href="Css/css/bootstrap.css">
   <link rel="stylesheet" href="style.css">
   <style>
      input{
         text-align: center;
      }
   </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light text-white"> 
        <div class="container-fluid">
        <a class="navbar-brand"  href="log.php">admin</a>
             <a class="navbar-brand" href="#"> <img src="img/fhj (5).jpg" alt="مطاعم الشميري رويال" width="60px" height="60px"></a>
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

    <?php 
     session_start(); // 
     if(isset($_POST['login'])){
        include 'config.php';
        $name=$_POST['name'];
        $password=$_POST['password'];
        $stm ="select *  from admin where name='$name' and password='$password'";
        $result= mysqli_query($conn,$stm);
        $count=mysqli_num_rows($result);
        if($count==1){
          $_SESSION['name']=$name;
          $_SESSION['password']= $password;
            header('Location:admin.php');
        }
        else {
         
           echo "<script>alert('اسم المستخدم او كلمة السر خاطئة')</script>";
        }
     }
?>
   <div class="form-container">

<form action="" method="post">
   <h3>تسجيل الدخول</h3>
   <input type="name" name="name" required placeholder=" الاسم" class="box">
   <input type="password" name="password" required placeholder="كلمة المرور" class="box">
   <input type="submit" name="login" class="btn" value="تسجيل الدخول">
</form>

</div>

<footer>
      <div class="footer">
          <div class="footer-box">
              <div class="social-media">
                  <a href="#"><i class="fa-brands fa-facebook"></i></a>
                  <a href="#"><i class="fa-brands fa-instagram"></i></a>
                  <a href="#"><i class="fa-brands fa-twitter"></i></a>
                  <a href="#"><i class="fa-brands fa-youtube"></i></a>
              </div>
              <div class="copyright">
                  <p>Copyright &copy; 2023</p>
              </div>
              <div class="brand">
                  <p>مطعم<span> الشميري رويال </span></p>
              </div>
          </div>
      </div>
  </footer>
</body>
</html>