

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> اقتراحات العملاء</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="../Css/all.min.css">
    <link rel="stylesheet" href="../Css/css/bootstrap.css">
    <style>
          #tbl{
            direction:rtl;
            padding:20px;
            font-size:20px;
            width:100%;
            margin-top:30px;
            text-align:center;

        }
        #tbl th,td{
            padding:10px;
        }
        #tbl th{
            background-color:#333333;
            font-weight: bold;
            color: #fff;
        }
        h1{
            text-align: center;
            margin-top: 50px;
            font-weight: bold;
        }
        #a{
            margin-top: 20px;
            font-weight: bold;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light text-white"> 
        <div class="container-fluid">
            <a class="navbar-brand"  href="../log.php">admin</a>
             <a  href="#"> <img src="../img/fhj (5).jpg" alt="مطاعم الشميري رويال" width="60px" height="60px"></a>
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
                    <a href="login.php"><i class="fa-solid fa-cart-shopping" style=" font-size: 20px; "></i></a>
                </div>
             </nav>
             <h1> أقتراحات العملاء</h1>
             <script src="../js/bootstrap.bundle.min.js"></script>

             
             <table id="tbl" >
 <tr> 
 <th>  اسم المستخدم</th>
 <th> البريد الالكتروني</th>
 <th> رقم التلفون</th>
 <th> الاقتراحات</th>
 <th> حذف</th>
 
 </tr>
 
 <?php
 include('config.php');
 $res=mysqli_query($con,"select * from conte");
while( $row= mysqli_fetch_array($res)){
    echo "<tr>";
    echo "<th>".$row['name']."</th>";
    echo "<th>".$row['email']."</th>";
    echo "<th>".$row['phon']."</th>";
    echo "<th>".$row['message']."</th>";
    echo "<th> <a href='sugges.php? remove=$row[id]' class='btn btn-danger'>حذف </a></th>";
    echo "</tr>";
}
    ?>
    <?php

     include('config.php');
     if(isset($_GET['remove'])){
        $remove_id = $_GET['remove'];
        mysqli_query($con, "DELETE FROM `conte` WHERE id = '$remove_id'") or die('query failed');
        header('location:sugges.php');
     }

    ?>
    </table>
    <center id="a">
    <a href='../admin.php' class='btn btn-dark'> رجوع</a>
   </center>
</body>
</html>