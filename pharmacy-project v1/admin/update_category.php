<?php include("partails/menu.php"); ?>
<div class="main-content">
    <div class="wrapper">
        <h1>update category</h1>


        <br><br>
        <?php
        //check whether id is set or not
        if(isset($_GET['id']))
        {
            $id=$_GET["id"];

            $sql="SELECT * FROM tbl_category WHERE id =$id";

            $res=mysqli_query($conn,$sql);
            //count the row to check id valid

            $count=mysqli_num_rows($res);

            if($count==1)
            {
                $row=mysqli_fetch_assoc($res);

                $title = $row['title'];
                $current_image = $row['image_name'];
                $featured=$row['featured'];
                $active=$row['active'];


            }
            else
            {
                $_SESSION['no-category-found'] = "<div class='error'>category not found</div>";
                header("location:".SITEURL.'admin/manage-category.php');
            }

        }
       else
       {
            header("location:".SITEURL.'admin/manage-category.php');
        }

        ?>
    <form action="" method="post" enctype="multipart/form-data" >
        <table class="tbl-20">
                <tr>
                    <td>title </td>
                    <td>
                        <input type="text" name="title" value="<?php echo $title ?>">
                    </td>
                </tr>
                <tr>
                    <td>current image</td>
                    <td>
                        <?php
                        if($current_image!='')
                        {
                            ?>
                             <img src="<?php echo SITEURL;?>images/category/<?php echo $current_image; ?>"width="150px">
                            <?php

                        }
                        else
                        {
                            echo "<div class='error'>image not added</div>";
                        }

                        ?>
                    </td>
                </tr>
                <tr>
                    <td>new image</td>
                    <td>
                        <input type="file" name="image">
                    </td>
                </tr>
                <tr>
                    <td>featured </td>
                    <td>
                        <input <?php if($featured=="yes"){echo "checked";} ?> type="radio" name="featured" value="yes"> yes
                        
                        <input <?php if($featured=="no"){echo "checked";} ?> type="radio" name="featured" value="no"> no

                      
                    </td>
                </tr>
                <tr>
                    <td>active </td>
                    <td>
                        <input <?php if($active=="yes"){echo "checked";} ?> type="radio" name="active" value="yes"> yes

                        <input <?php if($active=="no"){echo "checked";} ?> type="radio" name="active" value="no"> no
                    </td>
                </tr>
                <tr>
                    <td >
                        <input type="hidden" name="current_image"value="<?php echo $current_image; ?>">
                        <input type="hidden" name="id"value="<?php echo $id; ?>">
                        <input type="submit" name="submit" value="update category" class="btn-secondary">
                    </td>
                </tr>
            </table>
    </form>
           <?php
            if(isset($_POST['submit']))
            {
                //get values from our form
                $id=$_POST['id'];
                $title = $_POST['title'];
                $current_image = $_POST['current_image'];
                $featured=$_POST['featured'];
                $active=$_POST['active'];

                //check whether the image is selected or not
                if(isset($_FILES['image']['name']))
                {
                    $image_name=$_FILES['image']['name'];

                    if($image_name!="")
                    {
                        //upload new image
                         //auto rename image
                         $est=end(explode('.',$image_name));
                         $image_name="food_category_".rand(000,999).'.'.$est;
         
         
                        $source_path=$_FILES['image']['tmp_name'];
                         $destination_path="../images/category/".$image_name;
         
                         $upload=move_uploaded_file($source_path,$destination_path);
                                 
         
                         if($upload==false)
                         {
                             $_SESSION['upload']="<div class='error'>upload fail.</div>";
         
                            header("location:".SITEURL.'admin/manage-category.php');
                            die();
                        }
                        //delete current image
                        if($current_image!="")
                        {
                            $remove_path="../images/category/".$current_image;
                            $remove=unlink($remove_path);
                            //check image remove 
                            if($remove==false)
                             {
                                 $_SESSION['remove_image']="<div class='error'>remove fail.</div>";
             
                                header("location:".SITEURL.'admin/manage-category.php');
                                die();
                             }
                        }
                   



                    }
                    else
                    {
                        $image_name=$current_image;
                    }


                }
                else
                {
                    $image_name=$current_image;

                }

                //updating new image
                $sql2 ="UPDATE tbl_category SET
                    title='$title',
                    image_name='$image_name',
                    featured='$featured',
                    active='$active'
                    WHERE id=$id
                    
                    ";
                 $res2=mysqli_query($conn,$sql2);
                 if($res2==true)
                 {
                    $_SESSION['update'] =  "<div class='success'>category updated successfully</div>";
                    header("location:".SITEURL.'admin/manage-category.php');

                 }
                 else
                 {
                    $_SESSION['update'] = "<div class='error'>failed to update category</div>";
                    header("location:".SITEURL.'admin/manage-category.php');

                 }

            }
           ?>

    </div>

</div>