<?php

session_start();
define('SITEURL','http://localhost/pharmacy-project/');
define('LOCALHOST','localhost');
define('DB_ROOT','root');
define('DB_PASSWORD','');
define('DB_NAME','pharmacy-system');


$conn =mysqli_connect(LOCALHOST,DB_ROOT,DB_PASSWORD) or die(mysqli_error());
$db_select = mysqli_select_db($conn,DB_NAME) or die(mysqli_error());

?>