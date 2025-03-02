<?php include("partails/menu.php"); ?>

<div class="main-contant">
        <div class="wrapper"><h1>MANAGE ORDER</h1></div>
</div>  <br><br>
        <?php
        if(isset($_SESSION['update']))
        {
            echo $_SESSION['update'];
            unset($_SESSION['update']);
        }
        ?> 
        <br><br>     
       
        <Table class="tbl-full">
            <tr>
                <th>S.N.</th>
                <th>med</th>
                <th>price</th>
                <th>qty</th>
                <th>total</th>
                <th>order date</th>
                <th>status</th>
                <th>customer name</th>
                <th>customer contact</th>
                <th>email</th>
                <th>address</th>
                <th>action</th>

            </tr>
            <?php 
            //get all the orders from details
            $sql="SELECT * FROM tbl_order ORDER BY id DESC";//DISPLAY LATEST ORDER FIRST

            $res=mysqli_query($conn,$sql);

            $count=mysqli_num_rows($res);

            $sn=1; // serial number

            if($count>0)
            {
                while($row=mysqli_fetch_assoc($res))
                {
                    $id=$row['id'];
                    $med=$row['med'];
                    $price=$row['price'];
                    $qty=$row['Qty'];
                    $total=$row['total'];
                    $order_date=$row['order_date'];
                    $status=$row['status'];
                    $customer_name=$row['customer_name'];
                    $customer_contact=$row['customer_contact'];
                    $customer_email=$row['customer_email'];
                    $customer_address=$row['customer_address'];

                    ?>
                        <tr>
                            <td><?php echo $sn++; ?></td>
                            <td><?php echo $med; ?></td>
                            <td><?php echo $price; ?></td>
                            <td><?php echo $qty; ?></td>
                            <td><?php echo $total; ?></td>
                            <td><?php echo $order_date; ?></td>

                            <td>
                                <?php
                                if($status=="ordered")
                                {
                                    echo "<label style='color:blue;' >$status</label>";
                                }
                                elseif ($status=="on delivery") 
                                {
                                    echo "<label style='color:yellow;' >$status</label>";
                                }
                                elseif ($status=="delivered") 
                                {
                                    echo "<label style='color:green;' >$status</label>";
                                }
                                elseif ($status=="cancelled") 
                                {
                                    echo "<label style='color:red;' >$status</label>";

                                }
                                ?>
                            </td>
                            
                            <td><?php echo $customer_name; ?></td>
                            <td><?php echo $customer_contact; ?></td>
                            <td><?php echo $customer_email; ?></td>
                            <td><?php echo $customer_address; ?></td>
                            
                            
                            <td>
                            <a href="<?php echo SITEURL; ?>admin/order-update.php?id=<?php echo $id; ?>" class="btn-secondary">update order</a>
                            
                            </td>

                        </tr>
                    <?php
                }

            }
            else
            {
                echo "<tr><td colspan='12' class='error' >orders not aqvailable</td></tr>";
            }
            ?>
         
     
        </Table>



<?php include("partails/footer.php"); ?>