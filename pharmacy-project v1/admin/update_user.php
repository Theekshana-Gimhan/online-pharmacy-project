<?php include("partails/menu.php"); ?>
<div class="main-contant">
    <div class="wrapper"><h1>Update user</h1>
        <br><br>

        <?php
            $id=$_GET["id"];

            $sql="SELECT * FROM tbl_user WHERE id =$id";

            $res=mysqli_query($conn,$sql);

            if($res==true){

                $count=mysqli_num_rows($res);

                if($count==1){
                    $row=mysqli_fetch_assoc($res);

                    $user_name = $row['user_name'];
                    $email = $row['email'];

                }
                else{
                    header("location:".SITEURL.'admin/manage-user.php');
                }

            }
        
        ?>

        <form action="#" method="post">
            <table class="tbl-20">
                <tr>
                    <td>user name: </td>
                    <td><input type="text" name="user_name" value="<?php echo $user_name ?>" ></td>
                </tr>
                <tr>
                    <td>email: </td>
                    <td><input type="text" name="email" value="<?php echo $email ?>" ></td>
                </tr>
                <tr>
                    <td colspan="2">
                        <input type="submit" name="submit" value="update user" class="btn-secondary"></td>
                        <input type="hidden" name="id" value="<?php echo $id?>"></td>
                </tr>
            </table>
        </form> 
    </div>
</div>
<?php
if(isset($_POST['submit'])){

    $id=$_POST['id'];
    $user_name = $_POST['user_name'];
    $email = $_POST['email'];

    $sql = "UPDATE tbl_user SET
        user_name='$user_name',
        email='$email'
        WHERE id=$id ";

$res= mysqli_query($conn,$sql);
if($res=true){
    $_SESSION['update'] =  "<div class='success'>user updated successfully</div>";
    header("location:".SITEURL.'admin/manage-user.php');
 }
 else{
    $_SESSION['update'] = "<div class='error'>failed to update user</div>";
    header("location:".SITEURL.'admin/manage-user.php');

 }
}
?>
        
  




<?php include("partails/footer.php"); ?>