<?php
include('../config/constants.php');
//check id and image name set or not
if(isset($_GET['id']) AND isset($_GET['image_name']))
{
    $id =$_GET['id'];
    $image_name=$_GET['image_name'];

    if($image_name!="")
    {
        $path="../images/med/".$image_name;
        $remove=unlink($path);
        if($remove==false)
        {
            $_SESSION['remove'] = "<div class='error'>failed to remove med</div>";
            header("location:".SITEURL.'admin/manage-med.php');
            die();

        }
    }
    $sql="DELETE FROM tbl_med WHERE id=$id";

    $res = mysqli_query($conn,$sql);

    if($res=true){
        $_SESSION['delete'] = "<div class='success'>med deleted successfully</div>";
        header("location:".SITEURL.'admin/manage-med.php');
     }
     else{
        $_SESSION['delete'] = "<div class='error'>failed to delete med</div>";
        header("location:".SITEURL.'admin/manage-med.php');
    
     }

}
else
{
    header("location:".SITEURL.'admin/manage-med.php');

}

?>