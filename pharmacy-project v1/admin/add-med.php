<?php include("partails/menu.php"); ?>

<div class="main-content">
    <div class="wrapper">
        <h1>add med</h1>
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
        ?><br><br>
        <form action="" method="post" enctype="multipart/form-data" ><!--to upload images -->
            <table class="tbl-20">
                <tr>
                    <td>title </td>
                    <td>
                        <input type="text" name="title" placeholder="title of med">
                    </td>
                </tr>
                <tr>
                    <td>description</td>
                    <td>
                        <textarea name="description" cols="30" rows="5"placeholder="description"></textarea>
                    </td>
                </tr>
                <tr>
                    <td>price</td>
                    <td>
                        <input type="number" name="price">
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
                                    $id=$row['id'];
                                    $title=$row['title'];
                                    ?>
                                    <option value="<?php echo $id; ?>"><?php echo $title; ?></option>
                                    <?php
                                }


                            }
                            else
                            {
                                ?>
                                <option value="1">no category found</option>
                                <?php

                            }
                            ?>


                          
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>featured </td>
                    <td>
                        <input type="radio" name="featured" value="yes"> yes
                        <input type="radio" name="featured" value="no"> no
                    </td>
                </tr>
                <tr>
                    <td>active </td>
                    <td>
                        <input type="radio" name="active" value="yes"> yes
                        <input type="radio" name="active" value="no"> no
                    </td>
                </tr>
                <tr>
                    <td colspan="2" >
                        <input type="submit" name="submit" value="add med" class="btn-secondary">
                    </td>
                </tr>
            </table>
        </form>
        <?php
            if(isset($_POST["submit"]))
            {
                //echo "clicked";
                $title=$_POST["title"];
                $description=$_POST['description'];
                $price=$_POST['price'];
                $category=$_POST['category'];

                if(isset($_POST["featured"]))
                {
                    $featured=$_POST["featured"];

                }
                else
                {
                    $featured="no";

                }
                if(isset($_POST["active"]))
                {
                    $active=$_POST["active"];

                }
                else
                {
                    $active="no";

                }
                //check image is selected
                //print_r($_FILES['image']);

                //die();
                if(isset($_FILES['image']['name']))
                {
                    $image_name=$_FILES['image']['name'];
                    //upload image if only image name is selected
                    if($image_name!='')
                    {

                    
                        //auto rename image
                        $est=end(explode('.',$image_name));
                        $image_name="med_name_".rand(000,999).'.'.$est;


                        $source_path=$_FILES['image']['tmp_name'];
                        $destination_path="../images/med/".$image_name;

                        $upload=move_uploaded_file($source_path,$destination_path);
                        

                        if($upload==false)
                        {
                            $_SESSION['upload']="<div class='error'>upload fail.</div>";

                            header("location:".SITEURL.'admin/add-med.php');
                            die();
                        }
                    }
                }
                else
                {
                    $image_name="";

                }


                $sql2="INSERT INTO tbl_med SET
                title='$title',
                description='$description',
                price=$price,
                image_name='$image_name',
                category_id='$category',
                featured='$featured',
                active='$active'
                ";

                $res2=mysqli_query($conn,$sql2);

                if($res2==true)
                {
                    $_SESSION['add']="<div class='success'>med add successfully.</div>";

                    header("location:".SITEURL.'admin/manage-med.php');

                }
                else
                {
                    $_SESSION['add']="<div class='error'>med add fail.</div>";

                    header("location:".SITEURL.'admin/add-med.php');

                }
                
            }
        ?>

    </div>
</div>

<?php include("partails/footer.php"); ?>