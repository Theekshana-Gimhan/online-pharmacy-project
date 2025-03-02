<?php include("partails/menu.php"); ?>
<div class="main-contant">
        <div class="wrapper"><h1>Add Admin</h1>
        <br><br>
        <?php
        if(isset($_SESSION['add'])) //show session msg
        {
            echo $_SESSION['add'];
            unset($_SESSION['add']);
        }

        ?>

        <form action="#" method="post">
            <table class="tbl-20">
                <tr>
                    <td>Full Name: </td>
                    <td><input type="text" name="full_name" placeholder="enter you name" ></td>
                </tr>
                <tr>
                    <td>UserName: </td>
                    <td><input type="text" name="username" placeholder="enter you username" ></td>
                </tr>
                <tr>
                    <td>password: </td>
                    <td><input type="password" name="password" placeholder="enter you password" ></td>
                </tr>
                <tr>
                    <td colspan="2">
                        <input type="submit" name="submit" value="add admin" class="btn-secondary"></td>
                </tr>
            </table>
        </form>
    </div>
</div>



<?php include("partails/footer.php"); ?>
<?php
if(isset($_POST['submit'])){
    //echo "click";

 $full_name = $_POST['full_name'];
 $username = $_POST['username'];
 $password = md5($_POST['password']);

 $sql = "INSERT INTO tbl_admin SET
        full_name='$full_name',
        user_name='$username',
        password='$password'
    ";
 
 $res= mysqli_query($conn,$sql) or die(mysqli_error());

 if($res=true){
    $_SESSION['add'] =  "<div class='success'>admin added successfully</div>";
    header("location:".SITEURL.'admin/manage-admin.php');
 }
 else{
    $_SESSION['add'] = "<div class='error'>failed to add admin</div>";
    header("location:".SITEURL.'admin/add-admin.php');

 }
}



?>