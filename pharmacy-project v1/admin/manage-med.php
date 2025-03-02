<?php include("partails/menu.php"); ?>

<div class="main-contant">
        <div class="wrapper"><h1>MANAGE med</h1></div>
</div>
        <br><br>
        <?php
           if(isset($_SESSION['add']))
           {
               echo $_SESSION['add'];
               unset($_SESSION['add']);
           }
           if(isset($_SESSION['upload']))
           {
               echo $_SESSION['upload'];
               unset($_SESSION['upload']);
           }
           if(isset($_SESSION['delete']))
           {
               echo $_SESSION['delete'];
               unset($_SESSION['delete']);
           }
           if(isset($_SESSION['remove']))
           {
               echo $_SESSION['remove'];
               unset($_SESSION['remove']);
           }
           if(isset($_SESSION['remove_image']))
           {
               echo $_SESSION['remove_image'];
               unset($_SESSION['remove_image']);
           }
           if(isset($_SESSION['update']))
           {
               echo $_SESSION['update'];
               unset($_SESSION['update']);
           }
        ?><br><br>
        <a href="<?php echo SITEURL;?>admin/add-med.php" class="btn-primary">Add med</a>
        <br><br><br>
        <Table class="tbl-full">
            <tr>
                <th>S.N.</th>
                <th>titlie</th>
                <th>price</th>
                <th>image</th>
                <th>featured</th>
                <th>Actions</th>
            </tr>
            <?php
            //create a sql query to get all the med
            $sql="SELECT * FROM tbl_med";

            $res=mysqli_query($conn,$sql);

            $count= mysqli_num_rows($res);
               //create serial number
               $sn=1;


            if($count>0)
            {
                //get data and display
                while($row=mysqli_fetch_assoc($res))
                {
                    $id = $row['id'];
                    $title=$row['title'];
                    $price=$row['price'];
                    $image_name=$row['image_name'];
                    $featured=$row['featured'];
                    $active=$row['active'];
                    
                    ?>
                    <tr>
                        <td><?php echo $sn++ ?></td>
                        <td><?php echo $title ?></td>
                        <td><?php echo $price ?></td>

                        <td>
                            <?php
                            //check image name available
                            if($image_name!="")
                            {
                                ?>
                                <img src="<?php echo SITEURL;?>images/med/<?php echo $image_name ?>"width="50px">
                                <?php

                            }
                            else
                            {
                                echo "<div class='error'>no image addded</div>";
                            }

                            ?>
                        </td>

                        <td><?php echo $featured ?></td>
                        <td><?php echo $active ?></td>

                        <td>
                        <a href="<?php echo SITEURL; ?>admin/update_med.php?id=<?php echo $id;?>" class="btn-secondary">update med</a>
                        <a href="<?php echo SITEURL; ?>admin/delete_med.php?id=<?php echo $id;?>&image_name=<?php echo $image_name;?>" class="btn-danger">delete med</a>
                        </td>
                <?php
            }
                
            }
            else
            {
            //do not have data
            
             echo "<tr><td colspan='7'><div class='error'>no med added</div></td></tr>";

            }
            ?>
         
     
        </Table>



