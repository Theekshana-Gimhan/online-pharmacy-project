<?php
if(!isset($_SESSION['user'])){

    $_SESSION['no-login-massage']="<div class='error'>please login to access admin panel.</div>";

    header("location:".SITEURL.'admin/login.php');

}


?>