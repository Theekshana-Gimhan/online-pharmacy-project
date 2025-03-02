<?php include("partails/menu.php"); ?>

<div class="main-content">
    <div class="wrapper">
        <h1>update order</h1>
        <br><br>

        <?php
        if(isset($_GET['id']))
        {
            $id=$_GET['id'];

            $sql="SELECT * FROM tbl_order WHERE id=$id";

            $res=mysqli_query($conn,$sql);

            $count=mysqli_num_rows($res);

            if($count==1)
            {
                $row=mysqli_fetch_assoc($res);
                $med=$row['med'];
                $price=$row['price'];
                $qty=$row['Qty'];
                $status=$row['status'];
                $customer_name=$row['customer_name'];
                $customer_contact=$row['customer_contact'];
                $customer_email=$row['customer_email'];
                $customer_address=$row['customer_address'];


            }
            else
            {
                header('location:'.SITEURL.'admin/manage-order.php');

            }



        }
        else
        {
            header('location:'.SITEURL.'admin/manage-order.php');
        }
        ?>

        <form action="" method="POST">
            <Table class="tbl-20" >
                <tr>
                    <td>med name</td>
                    <td><b><?php echo $med; ?></b></td>
                </tr>
                <tr>
                    <td>price</td>
                    <td>RS <?php echo $price; ?></td>
                </tr>
                <tr>
                    <td>qty</td>
                    <td>
                        <input type="number" name="qty" value="<?php echo $qty; ?>">
                    </td>
                </tr>
                <tr>
                    <td>status</td>
                    <td>
                        <select name="status">
                            <option <?php if($status=="ordered"){echo "selected";} ?> value="ordered">ordered</option>
                            <option <?php if($status=="on delivery"){echo "selected";} ?> value="on delivery">on delivery</option>
                            <option <?php if($status=="delivered"){echo "selected";} ?> value="delivered">delivered</option>
                            <option <?php if($status=="cancelled"){echo "selected";} ?> value="cancelled">cancelled</option>

                        </select>
                    </td>
                </tr>
                <tr>
                    <td>customer name:</td>
                    <td>
                        <input type="text" name="customer_name" value="<?php echo $customer_name; ?>">
                    </td>
                </tr>
                <tr>
                    <td>customer name:</td>
                    <td>
                        <input type="text" name="customer_contact" value="<?php echo $customer_contact; ?>">
                    </td>
                </tr>
                <tr>
                    <td>customer name:</td>
                    <td>
                        <input type="text" name="customer_email" value="<?php echo $customer_email; ?>">
                    </td>
                </tr>
                <tr>
                    <td>customer name:</td>
                    <td>
                        <textarea name="customer_address" cols="30" rows="5"><?php echo $customer_address; ?></textarea>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" >
                        <input type="hidden" name="id" value="<?php echo $id; ?>">
                        <input type="hidden" name="price" value="<?php echo $price; ?>">
                        <input type="submit" name="submit" value="update order" class="btn-secondary">
                    </td>
                </tr>
            </Table>
        </form>
        <?php
        if(isset($_POST['submit']))
        {
            $id=$_POST['id'];
            $price=$_POST['price'];
            $qty=$_POST['qty'];
            $total=$price * $qty;
            $status=$_POST['status'];
            $customer_name=$_POST['customer_name'];
            $customer_contact=$_POST['customer_contact'];
            $customer_email=$_POST['customer_email'];
            $customer_address=$_POST['customer_address'];

            $sql2="UPDATE tbl_order SET
                Qty=$qty,
                total=$total,
                status='$status',
                customer_name='$customer_name',
                customer_contact='$customer_contact',
                customer_email='$customer_email',
                customer_address='$customer_address'
                WHERE id =$id
            ";

            $res2=mysqli_query($conn,$sql2);

            if($res2==true)
            { 
                $_SESSION['update']='<div class="success">updated successfully</div>';
                header('location:'.SITEURL.'admin/manage-order.php');
            }
            else
            {
                $_SESSION['update']='<div class="error">updated failed</div>';
                header('location:'.SITEURL.'admin/manage-order.php');
            }

        }
        ?>
    </div>
</div>




<?php include("partails/footer.php"); ?>