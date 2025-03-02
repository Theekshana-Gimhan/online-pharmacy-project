<?php
include('../config/constants.php');

echo $id= $_GET['id'];

$sql = "DELETE FROM tbl_admin WHERE id=$id";

$res = mysqli_query($conn,$sql);

if($res=true){
    $_SESSION['delete'] = "<div class='success'>admin deleted successfully</div>";
    header("location:".SITEURL.'admin/manage-admin.php');
 }
 else{
    $_SESSION['add'] = "<div class='error'>failed to delete admin</div>";
    header("location:".SITEURL.'admin/add-admin.php');

 }

?>