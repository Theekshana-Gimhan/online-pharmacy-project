<?php include('partials-front/menu.php'); ?>
    <!--sEARCH Section Starts Here -->
    <section class="med-search text-center">
        <div class="container">
            
            <form action="<?php echo SITEURL; ?>med-search.php" method="POST">
                <input type="search" name="search" placeholder="Search for med.." required>
                <input type="submit" name="submit" value="Search" class="btn btn-primary">
            </form>

        </div>
    </section>
    <!-- sEARCH Section Ends Here -->

    <?php
    if(isset($_SESSION['order']))
    {
        echo $_SESSION['order'];
        unset($_SESSION['order']);
    }
    ?>

    <!-- CAtegories Section Starts Here -->
    <section class="categories">
        <div class="container">
            <h2 class="text-center">Explore meds</h2>

            <?php
            //get data from database
            $sql="SELECT * FROM tbl_category WHERE active='yes' AND featured='yes' LIMIT 3";

            $res=mysqli_query($conn,$sql);

            $count=mysqli_num_rows($res);

            if($count>0)
            {
                while($row=mysqli_fetch_assoc($res))
                {
                    $id=$row['id'];
                    $title=$row['title'];
                    $image_name=$row['image_name'];
                    ?>
                    <a href="<?php echo SITEURL;?>category-meds.php?category_id=<?php echo $id ?>">
                    <div class="box-3 float-container">
                        <?php
                        if($image_name=="")
                        {
                            echo '<div class="error">image not available</div>';
                        }
                        else
                        {
                            ?>
                            <img src="<?php echo SITEURL; ?>images/category/<?php echo $image_name;?>" alt="Panadol" class="img-responsive img-curve">
                            <?php
                        }
                        ?>
                        

                        <h3 class="float-text text-white"><?php echo $title ?></h3>
                    </div>
                    </a>
                    <?php
                }


            }
            else
            {
                echo '<div class="error"> no category </div>';

            }
            ?>

          

            <div class="clearfix"></div>
        </div>
    </section>
    <!-- Categories Section Ends Here -->

    <!-- MEnu Section Starts Here -->
    <section class="med-menu">
        <div class="container">
            <h2 class="text-center">med Menu</h2>

        <?php
        $sql2="SELECT * FROM tbl_med WHERE active='yes' AND featured='yes' LIMIT 6";

        $res2=mysqli_query($conn,$sql2);

        $count2=mysqli_num_rows($res2);

        if($count2>0)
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
                        <div class="medd-menu-img">
                            <?php
                            if($image_name=="")
                            {
                                echo '<div class="error">no image</div>';

                            }
                            else
                            {
                                ?>
                                <img src="<?php echo SITEURL; ?>images/med/<?php echo $image_name;?>" alt="Chicke Hawain Pizza" class="img-responsive img-curve">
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
            echo '<div class="error">no meds found</div>';
        }
        ?>


            <div class="clearfix"></div>

            

        </div>

        <p class="text-center">
            <a href="#">See All meds</a>
        </p>
    </section>
    <!-- Menu Section Ends Here -->
    <?php include('partials-front/footer.php'); ?>

   