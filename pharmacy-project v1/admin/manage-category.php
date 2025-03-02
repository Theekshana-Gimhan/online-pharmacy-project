<?php include("partails/menu.php"); ?>

<div class="main-contant">
        <div class="wrapper"><h1>MANAGE CATEGORY</h1></div>
</div>
        <br><br>
        <?php
            if(isset($_SESSION['add']))
            {
                echo $_SESSION['add'];
                unset($_SESSION['add']);
            }
            if(isset($_SESSION['remove']))
            {
                echo $_SESSION['remove'];
                unset($_SESSION['remove']);
            }
            if(isset($_SESSION['delete']))
            {
                echo $_SESSION['delete'];
                unset($_SESSION['delete']);
            }
            if(isset($_SESSION['no-category-found']))
            {
                echo $_SESSION['no-category-found'];
                unset($_SESSION['no-category-found']);
            }
            if(isset($_SESSION['update']))
            {
                echo $_SESSION['update'];
                unset($_SESSION['update']);
            }
            if(isset($_SESSION['upload']))
            {
                echo $_SESSION['upload'];
                unset($_SESSION['upload']);
            }
            if(isset($_SESSION['remove_image']))
            {
                echo $_SESSION['remove_image'];
                unset($_SESSION['remove_image']);
            }
        ?><br><br>


        <a href="<?php echo SITEURL;?>admin/add-category.php" class="btn-primary">Add category</a>
        <br><br><br>
        <Table class="tbl-full">
            <tr>
                <th>S.N.</th>
                <th>Title</th>
                <th>image</th>
                <th>featured</th>
                <th>Active</th>
                <th>Actions</th>

            </tr>
            <?php 
                $sql="SELECT * FROM tbl_category";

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
                        $image_name=$row['image_name'];
                        $featured=$row['featured'];
                        $active=$row['active'];

                        ?>
                            <tr>
                                <td><?php echo $sn++; ?></td>
                                <td><?php echo $title; ?></td>


                                <td>
                                    <?php
                                    //check image name available
                                    if($image_name!="")
                                    {
                                        ?>
                                        <img src="<?php echo SITEURL;?>images/category/<?php echo $image_name ?>"width="50px">
                                        <?php

                                    }
                                    else
                                    {
                                        echo "<div class='error'>no image addded</div>";
                                    }

                                     ?>
                                </td>


                                <td><?php echo $featured; ?></td>
                                <td><?php echo $active; ?></td>
                                <td>
                                <a href="<?php echo SITEURL; ?>admin/update_category.php?id=<?php echo $id;?>" class="btn-secondary">update category</a>
                                <a href="<?php echo SITEURL; ?>admin/delete_category.php?id=<?php echo $id;?>&image_name=<?php echo $image_name;?>" class="btn-danger">delete category</a>
                                </td>

                            </tr>



                        <?php
                    }

                }
                else
                {
                    //do not have data
                    ?>
                    <tr>
                        <td colspan="6"><div class="error">no category added</div></td>
                    </tr>
                    <?php
                }
            
            
            
            ?>

        </Table>
