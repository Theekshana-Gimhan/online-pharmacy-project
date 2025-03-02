<?php include("partails/menu.php"); ?>

<div class="main-content">
    <div class="wrapper">
        <h1>add category</h1>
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
                        <input type="text" name="title" placeholder="category title">
                    </td>
                </tr>
                <tr>
                    <td>select image</td>
                    <td>
                        <input type="file" name="image">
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
                        <input type="submit" name="submit" value="add category" class="btn-secondary">
                    </td>
                </tr>
            </table>
        </form>
        <?php
            if(isset($_POST["submit"]))
            {
                //echo "clicked";
                $title=$_POST["title"];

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
                        $image_name="food_category_".rand(000,999).'.'.$est;


                        $source_path=$_FILES['image']['tmp_name'];
                        $destination_path="../images/category/".$image_name;

                        $upload=move_uploaded_file($source_path,$destination_path);
                        

                        if($upload==false)
                        {
                            $_SESSION['upload']="<div class='error'>upload fail.</div>";

                            header("location:".SITEURL.'admin/add-category.php');
                            die();
                        }
                    }
                }
                else
                {
                    $image_name="";

                }


                $sql="INSERT INTO tbl_category SET
                title='$title',
                image_name='$image_name',
                featured='$featured',
                active='$active'
                ";

                $res=mysqli_query($conn,$sql);

                if($res==true)
                {
                    $_SESSION['add']="<div class='success'>category add successfully.</div>";

                    header("location:".SITEURL.'admin/manage-category.php');

                }
                else
                {
                    $_SESSION['add']="<div class='error'>category add fail.</div>";

                    header("location:".SITEURL.'admin/add-category.php');

                }
                
            }
        ?>

    </div>
</div>

<?php include("partails/footer.php"); ?>