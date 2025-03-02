<?php
//include constant.php for siteurl
include('../config/constants.php');
// destory the  session
session_destroy();
// ridirect to login page
header("location:".SITEURL.'admin/login.php');



?>