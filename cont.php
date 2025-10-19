<?php  

 include 'config.php';

if(isset($_POST['name'])){
 $name=$_POST['name'];
}
if(isset($_POST['email'])){
 $email=$_POST['email'];
}
if(isset($_POST['phone'])){
 $phone=$_POST['phone'];
}
if(isset($_POST['message'])){
    $message=$_POST['message'];
   }
$sqls='';
if(isset($_POST['submit'])){
 $sqls="insert into conte (name,email,phon,message) values('$name','$email','$phone','$message')";
 mysqli_query($conn,$sqls);
 header("location: cont.php");
}
 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="Css/all.min.css">
    <link rel="stylesheet" href="Css/css/bootstrap.css">
    <title>اتواصل معنا</title>
</head>
<body>
    <div id="bod">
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
    <div class="worp">

        <div class="right">

            <h2>اتصل بنا <b></b><i></i></h2>
            <form method="POST" >

                <label>
                    <span>Name</span>
                    <input type="text" name="name" placeholder="اكتب اسمك" style="text-align: right;">
                </label>
                <label>
                    <span>Email</span>
                    <input type="email" name="email" placeholder="email">
                </label>
                <label>
                    <span>Phone</span>
                    <input type="text" name="phone" placeholder="اكتب رقم التلفون">
                </label>
                <label>
                    <span>Message</span>

                    <textarea   name="message" placeholder="اكتب الرسالة"></textarea>
                </label>
                <button type="submit" name="submit">ارسال</button>
                <!-- <input type="submit" > -->
            </form>
            
        </div>

        <div class="left">
           
            <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d15513.274697290495!2d44.005087!3d13.577332!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x161c6fc3d881766d%3A0xf57706042dfd1afc!2z2YXYt9in2LnZhSDYp9mE2LTZhdmK2LHZiiDYsdmI2YrYp9mE!5e0!3m2!1sar!2sus!4v1701454728962!5m2!1sar!2sus" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            
        </div>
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
                    <label>Copyright &copy; 2023</label>
                </div>
                <div class="brand">
                    <label>  مطعم<span> الشميري رويال </span></label>
                </div>
            </div>
        </div>
    </footer>

   
</body>
</html>