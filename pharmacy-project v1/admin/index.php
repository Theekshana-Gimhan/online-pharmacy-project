<?php include("partails/menu.php"); ?>
        

    <div class="main-contant">
        <div class="wrapper"><h1>DASHBOARD</h1>
        <br>
        <?php
           if(isset($_SESSION['login']))
           {
               echo $_SESSION['login'];
               unset($_SESSION['login']);
           }
        ?><br>
        <div class="cal-4">

        <?php
            $sql="SELECT * FROM tbl_category";

            $res=mysqli_query($conn,$sql);

            $count=mysqli_num_rows($res);

        ?>

            <h1><?php echo $count; ?></h1>
            <br>
            category
        </div>
        <div class="cal-4">

        <?php
            $sql2="SELECT * FROM tbl_med";

            $res2=mysqli_query($conn,$sql2);

            $count2=mysqli_num_rows($res2);

        ?>
            <h1><?php echo $count2; ?></h1>
            <br>
            meds
        </div>
        <div class="cal-4">

        <?php
            $sql3="SELECT * FROM tbl_order";

            $res3=mysqli_query($conn,$sql3);

            $count3=mysqli_num_rows($res3);

        ?>
            <h1><?php echo $count3 ?></h1>
            <br>
            total orders
        </div>
        <div class="cal-4">

        <?php
            $sql4="SELECT SUM(total) AS total FROM tbl_order WHERE status='delivered'";

            $res4=mysqli_query($conn,$sql4);

            $row4=mysqli_fetch_assoc($res4);

            $total_revenue=$row4['total'];

        ?>
            <h1><?php echo $total_revenue; ?></h1>
            <br>
            Revenue Genarated
        </div>
        <div class="clearfix"></div>
    </div>
    </div>
    <?php include("partails/footer.php"); ?>