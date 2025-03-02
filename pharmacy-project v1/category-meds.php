<?php include('partials-front/menu.php'); ?>

<?php
 //check id pass or not
 if(isset($_GET['category_id']))
 {
    $category_id=$_GET['category_id'];

    $sql="SELECT title FROM tbl_category WHERE id=$category_id";

    $res=mysqli_query($conn,$sql);

    $row=mysqli_fetch_assoc($res);

    $category_title=$row['title'];



 }
 else
 {
    header('location:'.SITEURL);

 }
?>

    <!-- sEARCH Section Starts Here -->
    <section class="med-search text-center">
        <div class="container">
            
            <h2>meds on <a href="#" class="text-white">"<?php echo $category_title; ?>"</a></h2>

        </div>
    </section>
    <!-- med sEARCH Section Ends Here -->



    <!-- med MEnu Section Starts Here -->
    <section class="med-menu">
        <div class="container">
            <h2 class="text-center">med Menu</h2>

            <?php
            // to get med base on selected category
            $sql2="SELECT * FROM tbl_med WHERE category_id=$category_id";

            $res2=mysqli_query($conn,$sql2);

            $count=mysqli_num_rows($res2);

            if($count>0)
            {
                while($row2=mysqli_fetch_assoc($res2))
                {
                    $id=$row2['id'];
                    $title=$row2['title'];
                    $price=$row2['price'];
                    $description=$row2['description'];
                    $image_name=$row2['image_name'];

                    ?>
                        <div class="med-menu-box">
                            <div class="med-menu-img">
                                <?php
                                if($image_name=="")
                                {
                                    echo '<div class="error">no image</div>';

                                }
                                else
                                {
                                    ?>
                                     <img src="<?php echo SITEURL; ?>images/med/<?php echo $image_name; ?>" alt="Chicke Hawain Pizza" class="img-responsive img-curve">
                                    <?php
                                }
                                ?>
                               
                            </div>

                            <div class="med-menu-desc">
                                <h4><?php echo $title; ?></h4>
                                <p class="med-price"><?php echo $price; ?></p>
                                <p class="med-detail">
                                    <?php echo $description; ?>
                                </p>
                                <br>

                                <a href="<?php echo SITEURL; ?>order.php?med_id=<?php echo $id; ?>" class="btn btn-primary">Order Now</a>
                            </div>
                        </div>

                    <?php

                }

            }
            else
            {
                echo '<div class="error">med not available</div>';
            }
            ?>

            <div class="clearfix"></div>         

        </div>

    </section>
    <!-- med Menu Section Ends Here -->

    <?php include('partials-front/footer.php'); ?>