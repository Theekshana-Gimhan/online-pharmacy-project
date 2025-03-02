<?php include('config/constants.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/home.css">
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
    <div class="loader_bg">
        <div class="loader"></div>
    </div>
    <header>
        <a href="home.html"><img src="images/peththa.png" alt="no logo" class="logo2"></a>
        <nav class="navigation">
            <a href="<?php echo SITEURL; ?>">Home</a>
            <a href="<?php echo SITEURL; ?>categories.php">Categories</a>
            <a href="<?php echo SITEURL; ?>meds.php">meds</a>
            <a href="#">contact</a>
            <button class="btnlogin-popup">Login</button>
        </nav>
    </header>
    <?php
        if(isset($_SESSION['add'])) //show session msg
        {
            echo $_SESSION['add'];
            unset($_SESSION['add']);
        }
        if(isset($_SESSION['login']))
           {
               echo $_SESSION['login'];
               unset($_SESSION['login']);
           }
        ?>
    
    <div class="wrapper">
        <span class="icon-close"><ion-icon name="close"></ion-icon></span>



        <div class="from-box login">
            <h2>login</h2>
            <form action="#" method="post">
                <div class="input-box">
                    <span class="icon"><ion-icon name="mail"></ion-icon></span>
                    <input type="email" name="email" required>
                    <label>Email</label>
                </div>
                <div class="input-box">
                    <span class="icon"><ion-icon name="lock-closed"></ion-icon></span>
                    <input type="password" name="password" required>
                    <label>Password</label>  
                </div>
                <div class="remember-forgot">
                    <label>
                        <input type="checkbox"> Remember me
                    </label>
                    <a href="#">Forgot password?</a>
                </div>
                <input type="submit" name="submit2" value="login" class="btn">
                <div class="login-register">
                    <p>Don't have an account?<a href="#" class="register-link">Register</a></p>
                </div>
            </form>
       

        </div>

        <div class="from-box register">
            <h2>Registion</h2>
            <form action="#" method="post">
                <div class="input-box">
                    <span class="icon"><ion-icon name="close" ></ion-icon></span>
                    <input type="text" name="user_name" required>
                    <label>Username</label>
                </div>
                <div class="input-box">
                    <span class="icon"><ion-icon name="mail" ></ion-icon></span>
                    <input type="email" name="email" required>
                    <label>Email</label>
                </div>
                <div class="input-box">
                    <span class="icon"><ion-icon name="lock-closed" ></ion-icon></span>
                    <input type="password" name="password" required>
                    <label>Password</label>  
                </div>
                <div class="remember-forgot">
                    <label>
                        <input type="checkbox"> I agree to the terms & conditions
                    </label>
                    <a href="#"></a>
                </div>
                <input type="submit" name="submit" value="sign in" class="btn">
                <div class="login-register">
                    <p>Already have an account?<a href="#" class="login-link">Login</a></p>
                </div>
            </form>

        </div>
    </div>
    <?php
    if(isset($_POST['submit'])){
        //echo "click";
    
        $user_name =mysqli_real_escape_string($conn,$_POST['user_name']);
        $email =mysqli_real_escape_string($conn,$_POST['email']);
        $password = md5($_POST['password']);
        
        $sql = "INSERT INTO tbl_user SET
                user_name='$user_name',
                email='$email',
                password='$password'
            ";
        
        $res= mysqli_query($conn,$sql) or die(mysqli_error());
        
        if($res=true)
        {
            $_SESSION['add'] =  "<div class='success'>user added successfully</div>";
            header("location:".SITEURL.'signin.php');
        }
        else
        {
            $_SESSION['add'] = "<div class='error'>failed to add user</div>";
            header("location:".SITEURL.'signin.php');
        
        }
    }
    
    ?>
         <?php 
                if(isset($_POST['submit2']))
                {
                   // echo "log2";
                    
                $email=mysqli_real_escape_string($conn,$_POST["email"]);
                $password=mysqli_real_escape_string($conn,md5($_POST["password"]));

                /*check user name and password */
                $sql2= "SELECT * FROM tbl_user WHERE email='$email' AND password='$password'";

                $res2 = mysqli_query($conn, $sql2);

                $count2 = mysqli_num_rows($res2);
                    if($count2==1){
                        $_SESSION['login']="<div class='success'>login success</div>";
                        $_SESSION['user']=$email;//check user is login
                        header("location:".SITEURL.'signin.php');

                    }
                    else
                    {
                        $_SESSION['login']="<div class='error'>login failed</div>";
                        header("location:".SITEURL.'signin.php');

                    }
                }



            ?>

    <?php echo '<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>';?>
    <?php echo '<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>';?>
    <?php echo '<script src="login.js"></script>'; ?>
    <?php echo '<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>';?>
    <?php echo "<script>
        setTimeout(function(){
            $('.loader_bg').fadeToggle();
        }, 1500);
    </script>";?>
</body>
</html>