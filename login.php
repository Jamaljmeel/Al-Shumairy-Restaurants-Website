<?php

include 'config.php';
session_start();

if(isset($_POST['submit'])){
   //  mysqli_real_escape_string دالة تستخدم لتنظيف البيانات المدخلة قبل استخدامها في الاستعلام تقوم بتحويل الاحرف الخاصة  الى ترميز يمكن قراءته وفهمه
   $email = mysqli_real_escape_string($conn, $_POST['email']);
   $pass = mysqli_real_escape_string($conn, md5($_POST['password']));
  //die('query failed') يتم تنفيذه في حالة فشل الاستعلام تستخدم للتحقق من نجاح الاستعلام
   $select = mysqli_query($conn, "SELECT * FROM `users` WHERE email = '$email' AND password = '$pass'") or die('query failed');

   if(mysqli_num_rows($select) > 0){
      $row = mysqli_fetch_assoc($select);
      $_SESSION['user_id'] = $row['id'];
      header('location:index.php');
   }else{
      echo "<script>alert(' البريد الالكتروني او كلمة السر خاطئة')</script>";
   }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>login</title>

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
if(isset($message)){
   foreach($message as $message){
      echo '<div class="message" onclick="this.remove();">'.$message.'</div>';
   }
}
?>
   
<div class="form-container">

   <form action="" method="post">
      <h3>تسجيل الدخول</h3>
      <input type="email" name="email" required placeholder="البريد الالكتروني" class="box">
      <input type="password" name="password" required placeholder="كلمة المرور" class="box">
      <input type="submit" name="submit" class="btn" value="تسجيل الدخول">
      <p>هل تملك حساب بالفعل؟ <a href="register.php"> حساب جديد</a></p>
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