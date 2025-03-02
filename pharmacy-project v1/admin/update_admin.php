<?php include("partails/menu.php"); ?>
<div class="main-contant">
    <div class="wrapper"><h1>Update Admin</h1>
        <br><br>

        <?php
            $id=$_GET["id"];

            $sql="SELECT * FROM tbl_admin WHERE id =$id";

            $res=mysqli_query($conn,$sql);

            if($res==true){

                $count=mysqli_num_rows($res);

                if($count==1){
                    $row=mysqli_fetch_assoc($res);

                    $full_name = $row['full_name'];
                    $username = $row['user_name'];

                }
                else{
                    header("location:".SITEURL.'admin/manage-admin.php');
                }

            }
        
        ?>

        <form action="#" method="post">
            <table class="tbl-20">
                <tr>
                    <td>Full Name: </td>
                    <td><input type="text" name="full_name" value="<?php echo $full_name ?>" ></td>
                </tr>
                <tr>
                    <td>UserName: </td>
                    <td><input type="text" name="username" value="<?php echo $username ?>" ></td>
                </tr>
                <tr>
                    <td colspan="2">
                        <input type="submit" name="submit" value="update admin" class="btn-secondary"></td>
                        <input type="hidden" name="id" value="<?php echo $id?>"></td>
                </tr>
            </table>
        </form> 
    </div>
</div>
<?php
if(isset($_POST['submit'])){

    $id=$_POST['id'];
    $full_name = $_POST['full_name'];
    $username = $_POST['username'];

    $sql = "UPDATE tbl_admin SET
        full_name='$full_name',
        user_name='$username'
        WHERE id=$id ";

$res= mysqli_query($conn,$sql);
if($res=true){
    $_SESSION['update'] =  "<div class='success'>admin updated successfully</div>";
    header("location:".SITEURL.'admin/manage-admin.php');
 }
 else{
    $_SESSION['update'] = "<div class='error'>failed to update admin</div>";
    header("location:".SITEURL.'admin/manage-admin.php');

 }
}
?>
        
  




<?php include("partails/footer.php"); ?>
