<?php include("partails/menu.php"); ?>
<div class="main-contant">
        <div class="wrapper"><h1>Add user</h1>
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
                    <td>User Name: </td>
                    <td><input type="text" name="user_name" placeholder="enter you user name" ></td>
                </tr>
                <tr>
                    <td>email: </td>
                    <td><input type="text" name="email" placeholder="enter you email" ></td>
                </tr>
                <tr>
                    <td>password: </td>
                    <td><input type="password" name="password" placeholder="enter you password" ></td>
                </tr>
                <tr>
                    <td colspan="2">
                        <input type="submit" name="submit" value="add user" class="btn-secondary"></td>
                </tr>
            </table>
        </form>
    </div>
</div>



<?php include("partails/footer.php"); ?>
<?php
if(isset($_POST['submit'])){
    //echo "click";

 $user_name = $_POST['user_name'];
 $email = $_POST['email'];
 $password = md5($_POST['password']);

 $sql = "INSERT INTO tbl_user SET
        user_name='$user_name',
        email='$email',
        password='$password'
    ";
 
 $res= mysqli_query($conn,$sql) or die(mysqli_error());

 if($res=true){
    $_SESSION['add'] =  "<div class='success'>user added successfully</div>";
    header("location:".SITEURL.'admin/manage-user.php');
 }
 else{
    $_SESSION['add'] = "<div class='error'>failed to add user</div>";
    header("location:".SITEURL.'admin/add-user.php');

 }
}



?>