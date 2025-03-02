<?php
include('../config/constants.php');

echo $id= $_GET['id'];

$sql = "DELETE FROM tbl_user WHERE id=$id";

$res = mysqli_query($conn,$sql);

if($res=true){
    $_SESSION['delete'] = "<div class='success'>user deleted successfully</div>";
    header("location:".SITEURL.'admin/manage-user.php');
 }
 else{
    $_SESSION['add'] = "<div class='error'>failed to delete user</div>";
    header("location:".SITEURL.'admin/add-user.php');

 }

?>