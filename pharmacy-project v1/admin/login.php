<?php include('../config/constants.php');?>
<html lang="en">
<head>
    <title>login-med order system</title>
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
    <div class="login">
        <h1 class="text-center">login</h1><br>

        <?php
           if(isset($_SESSION['login']))
           {
               echo $_SESSION['login'];
               unset($_SESSION['login']);
           }
           if(isset( $_SESSION['no-login-massage']))
           {
            echo  $_SESSION['no-login-massage'];
            unset( $_SESSION['no-login-massage']);

           }
        ?><br>

       

        <form action="" method="post" class="text-center">
            username:
            <br>
            <input type="text" name="username" placeholder="enter username">
            <br><br>
            password:
            <br>
            <input type="password" name="password" placeholder="enter password">
            <br><br>

            <input type="submit" name="submit" value="login" class="btn-primary">
            <br>
        </form>
        <br>
        <p class="text-center">created by theekshana </p>
    </div>
</body>
</html>
<?php
if(isset($_POST['submit'])){
    
   $username=mysqli_real_escape_string($conn,$_POST["username"]);
   $password=mysqli_real_escape_string($conn,md5($_POST["password"]));

   /*check user name and password */
   $sql= "SELECT * FROM tbl_admin WHERE user_name='$username' AND password='$password'";

   $res = mysqli_query($conn, $sql);

   $count = mysqli_num_rows($res);
   if($count==1){
    $_SESSION['login']="<div class='success'>login success</div>";
    $_SESSION['user']=$username;//check user is login
    header("location:".SITEURL.'admin/');

   }
   else{
    $_SESSION['login']="<div class='error'>login failed</div>";
    header("location:".SITEURL.'admin/login.php');

   }
}



?>