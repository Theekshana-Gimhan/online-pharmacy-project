<?php include('partials-front/menu.php'); ?>

    <!-- med sEARCH Section Starts Here -->
    <section class="med-search text-center">
        <div class="container">
            <?php
              // get the search key word
              $search=mysqli_real_escape_string($conn,$_POST['search']);

            ?>
            
            <h2>meds on Your Search <a href="#" class="text-white">"<?php echo $search; ?>"</a></h2>

        </div>
    </section>
    <!-- med sEARCH Section Ends Here -->



    <!-- med MEnu Section Starts Here -->
    <section class="med-menu">
        <div class="container">
            <h2 class="text-center">med Menu</h2>
            <?php
              
                // search base on search keyword
                $sql="SELECT * FROM tbl_med WHERE title LIKE '%$search%' OR description LIKE '%$search%'";

                $res=mysqli_query($conn,$sql);

                $count=mysqli_num_rows($res);

                if($count>0)
                {
                    while($row=mysqli_fetch_assoc($res))
                    {
                        $id=$row['id'];
                        $title=$row['title'];
                        $description=$row['description'];
                        $price=$row['price'];
                        $image_name=$row['image_name'];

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
                                        <img src="<?php echo SITEURL; ?>images/med/<?php echo $image_name; ?>" alt="Pizza" class="img-responsive img-curve">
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
                    echo '<div class="error">no match found</div>';
                }
            ?>

            <div class="clearfix"></div>

            

        </div>

    </section>
    <!-- med Menu Section Ends Here -->

    <?php include('partials-front/footer.php'); ?>