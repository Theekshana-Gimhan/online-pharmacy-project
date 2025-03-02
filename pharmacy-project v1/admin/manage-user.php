<?php include("partails/menu.php"); ?>

<div class="main-contant">
        <div class="wrapper"><h1>MANAGE user</h1></div>
</div>
        <br><br>
        <?php
        if(isset($_SESSION['add']))
        {
            echo $_SESSION['add'];
            unset($_SESSION['add']);
        }
        if(isset($_SESSION['delete']))
        {
            echo $_SESSION['delete'];
            unset($_SESSION['delete']);
        }
        if(isset($_SESSION['update']))
        {
            echo $_SESSION['update'];
            unset($_SESSION['update']);
        }
        if(isset($_SESSION['user-not-found']))
        {
            echo $_SESSION['user-not-found'];
            unset($_SESSION['user-not-found']);
        }
        if(isset($_SESSION['pwd-not-match']))
        {
            echo $_SESSION['pwd-not-match'];
            unset($_SESSION['pwd-not-match']);
        }
        if(isset($_SESSION['change-pwd']))
        {
            echo $_SESSION['change-pwd'];
            unset($_SESSION['change-pwd']);
        }
     
        ?>
        <br><br><br>



<a href="add-user.php" class="btn-primary">Add user</a>
<br><br><br>
<Table class="tbl-full">
    <tr>
        <th>S.N.</th>
        <th>UserName</th>
        <th>email</th>
        <th>Actions</th>
    </tr>
    <?php
    $sql = "SELECT * FROM tbl_user";
    $res = mysqli_query($conn,$sql);

    if($res==TRUE){
        $cont = mysqli_num_rows($res);

        $sn=1;

        if($cont>0){
            while($rows=mysqli_fetch_assoc($res)){
                $id=$rows['id'];
                $user_name=$rows['user_name'];
                $email=$rows['email'];

                ?>
                <tr>
                    <td><?php echo $sn++; ?></td>
                    <td><?php echo $user_name; ?></td>
                    <td><?php echo $email; ?></td>
                    <td>
                        <a href="<?php echo SITEURL; ?>admin/update-user-password.php?id=<?php echo $id; ?>" class="btn-primary">update password</a>
                        <a href="<?php echo SITEURL; ?>admin/update_user.php?id=<?php echo $id; ?>" class="btn-secondary">update user</a>
                        <a href="<?php echo SITEURL; ?>admin/delete_user.php?id=<?php echo $id; ?>" class="btn-danger">delete user</a>
                    </td>

                </tr>


                <?php
            }


        }
        else{

        }
    }
    
    ?>

</Table>

