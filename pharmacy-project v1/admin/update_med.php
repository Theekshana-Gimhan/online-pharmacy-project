<?php include("partails/menu.php"); ?>

<?php
        //check whether id is set or not
        if(isset($_GET['id']))
        {
            $id=$_GET["id"];

            $sql2="SELECT * FROM tbl_med WHERE id =$id";

            $res2=mysqli_query($conn,$sql2);
            //count the row to check id valid

            $row2=mysqli_fetch_assoc($res2);

            $title = $row2['title'];
            $description=$row2['description'];
            $price=$row2['price'];
            $current_image = $row2['image_name'];
            $current_category=$row2['category_id'];
            $featured=$row2['featured'];
            $active=$row2['active'];


        }
       else
       {
            header("location:".SITEURL.'admin/manage-med.php');
        }

     ?>


<div class="main-content">
    <div class="wrapper">
        <h1>update med</h1>


        <br><br>
        <form action="" method="post" enctype="multipart/form-data" ><!--to upload images -->
            <table class="tbl-20">
                <tr>
                    <td>title </td>
                    <td>
                        <input type="text" name="title" value="<?php echo $title; ?>">
                    </td>
                </tr>
                <tr>
                    <td>description</td>
                    <td>
                        <textarea name="description" cols="30" rows="5"><?php echo $description; ?></textarea>
                    </td>
                </tr>
                <tr>
                    <td>price</td>
                    <td>
                        <input type="number" name="price" value="<?php echo $price; ?>">
                    </td>
                </tr>
                <tr>
                    <td>current image</td>
                    <td>
                    <?php
                        if($current_image!='')
                        {
                            ?>
                             <img src="<?php echo SITEURL;?>images/med/<?php echo $current_image; ?>"width="150px">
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
                    <td>select image</td>
                    <td>
                        <input type="file" name="image">
                    </td>
                </tr>
                <tr>
                    <td>category</td>
                    <td>
                        <select name="category">

                        <?php
                                //create php code to display categories form database
                                //create sql to get all active categorys form database
                                $sql = "SELECT * FROM  tbl_category WHERE active ='yes'";

                                $res = mysqli_query($conn,$sql);

                                $count = mysqli_num_rows($res);

                                if($count>0)
                                {
                                    while($row=mysqli_fetch_assoc($res))
                                    {
                                        $category_title=$row['title'];
                                        $category_id=$row['id'];
                                        //echo "<option value='$category_id'>$category_title</option>"; 
                                        ?>
                                        <option <?php if($current_category==$category_id){echo "selected";}?> value="<?php echo $category_id; ?>"><?php echo $category_title; ?></option>
                                        <?php 
                                    }

                                }
                                else
                                {
                                    
                                    echo '<option value="0">no category found</option>';
                                    
                                }
                            ?>

                        </select>
                    </td>
                </tr>
                <tr>
                    <td>featured </td>
                    <td>
                        <input <?php if($featured=="yes"){echo "checked";}?> type="radio" name="featured" value="yes"> yes
                        <input <?php if($featured=="no"){echo "checked";}?> type="radio" name="featured" value="no"> no
                    </td>
                </tr>
                <tr>
                    <td>active </td>
                    <td>
                        <input <?php if($active=="yes"){echo "checked";}?> type="radio" name="active" value="yes"> yes
                        <input <?php if($active=="no"){echo "checked";}?> type="radio" name="active" value="no"> no
                    </td>
                </tr>
                <tr>
                    <td colspan="2" >
                        <input type="hidden" name="id"value="<?php echo $id; ?>">
                        <input type="hidden" name="current_image"value="<?php echo $current_image; ?>">
                        
                        <input type="submit" name="submit" value="add med" class="btn-secondary">
                    </td>
                </tr>
            </table>
        </form>
        <?php
            if(isset($_POST['submit']))
            {
             //get values from our form
              //get values from our form
              $id=$_POST['id'];
              $title = $_POST['title'];
              $description=$_POST['description'];
              $price=$_POST['price'];
              $current_image = $_POST['current_image'];
              $category=$_POST['category'];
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
                        $image_name="med_name_".rand(000,999).'.'.$est;
        
        
                        $source_path=$_FILES['image']['tmp_name'];
                        $destination_path="../images/med/".$image_name;
        
                        $upload=move_uploaded_file($source_path,$destination_path);
                                
        
                        if($upload==false)
                        {
                            $_SESSION['upload']="<div class='error'>upload fail.</div>";
        
                           header("location:".SITEURL.'admin/manage-med.php');
                           die();
                        }
                       //delete current image
                       if($current_image!="")
                       {
                           $remove_path="../images/med/".$current_image;
                           $remove=unlink($remove_path);
                           //check image remove 
                           if($remove==false)
                            {
                                $_SESSION['remove_image']="<div class='error'>remove fail.</div>";
            
                               header("location:".SITEURL.'admin/manage-med.php');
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
               $sql3 ="UPDATE tbl_med SET
               title='$title',
               description='$description',
               price=$price,
               image_name='$image_name',
               category_id='$category',
               featured='$featured',
               active='$active'
               WHERE id=$id
               ";

                $res3=mysqli_query($conn,$sql3);
                if($res3==true)
                {
                $_SESSION['update'] =  "<div class='success'>med updated successfully</div>";
                header("location:".SITEURL.'admin/manage-med.php');

                }
                else
                {
                $_SESSION['update'] = "<div class='error'>failed to update med</div>";
                header("location:".SITEURL.'admin/manage-med.php');

                }

        

            }
           ?>
    </div>
</div>