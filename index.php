<?php include('partials-front/menu.php');?>
<section class="food-search text-center">
        <div class="container">
       
         <form action="" style="display:flex;justify-content:center;align-items:center;">
             <div class="search-input" style="position:relative;display:flex;flex-direction:column;justify-content:center;align-items:center;width:30%;">
                 <input type="search" name="search" placeholder="Search  Food" id="search-field">
                 <div id="drop-down-menu" style="border-radius:5px;width:100%;display:none; background-color:white;padding-top:5px;padding-bottom:5px;position:absolute;bottom:-140px;"></div>
            </div>
             <input type="submit"  name="submit"  value="search" class="btn btn-primary" style="margin-left:5px;">
         </form>

        </div>
    </section>
<!--<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Resturant Website</title>
    <link rel="stylesheet" href="css/style.css" >
</head>

<body>
    <section class="navbar">
        <div class="container">
        <div class="logo">
            <img src="images/cemk5.png" alt="Resturant Logo"  class="img-responsive">
        </div>

        <div class="menu text-right">
            <ul>
                <li>
                <a href="#">Home</a>
                </li>

                <li>
                <a href="#">Categories</a>
                </li>

                <li>
                <a href="#">Foods</a>
                </li>

                <li>
                <a href="#">Contact</a>
                </li>
            </ul>
        </div>
        </div>
    </section>-->

    <!--<section class="food-search text-center">
        <div class="container">
       
         <form action="">
             <input type="search" name="search" placeholder="Search For Food">
             <input type="submit"  name="submit"  value="search" class="btn btn-primary">
         </form>-->

        </div>
    </section>

    <?php
       if(isset($_SESSION['order']))
       {
        echo $_SESSION['order'];
        unset($_SESSION['order']);
       }
    ?>

    <section class="categories">
        </section>
        <div class="container">
       <h1 class="text-center">Categories</h1>
       
             
       <div class="box-3 float-container">
        <img src="images/cemki.jfif" alt="Biriyani" class="img-responsive img-curve">
        <h3 >Biriyani</h3>
    </div>

    <div class="box-3">
        <img src="images/cemk2.jpg" alt="Biriyani" class="img-responsive img-curve">
        <h3 class>Bengali Thali</h3>
    </div>
       
    <div class="box-3">
        <img src="images/cemk3.jpg" alt="Biriyani" class="img-responsive img-curve">
        <h3 class>NorthIndian Thali</h3>
    </div>
    <div class="clearfix"></div>
       </div>
    </section>

    <section class="food-menu">
        <div class="container">
         <h2 class="text-center">Explore Foods</h2>

         <?php

          $sql2="SELECT * FROM tbl_food WHERE active='yes' AND featured='yes'";

          //execute the query
          $res2=mysqli_query($conn,$sql2);

          //count rows
          $count2= mysqli_num_rows($res2);

          //check whether food available or not
          if($count2>0)

          {
            while($row=mysqli_fetch_assoc($res2))
            {
                $id=$row['id'];
                $title=$row['title'];
                $price=$row['price'];
                $description=$row['description'];
                $image_name=$row['image_name'];
                ?>
                <div class="food-menu-box">
             <div class="food-menu-img1">
                <?php

                  //check whether image available or not
                  if($image_name=="")
                  {
                    //image not available
                    echo "image not available";
                  }
                  else{
                    ?>
                    <img src="<?php echo SITEURL;?>images/food/<?php echo $image_name;?> "
                    <?php
                  }
                ?>
                 <img src="images/cemki.jfif"  alt="Chicken Biriyani" class="img-responsive">
             </div>
             <div class="food-menu-desc">
                 <h4><?php echo $title; ?></h4>
                 <p><?php echo $price; ?></p>
                 <p><?php echo $description; ?></p>
                 <br>
                 <a href="<?php echo SITEURL; ?>order.php?food_id=<?php echo $id; ?>" class="btn btn-primary">Order Now</a>
             </div>
         </div>
                <?php
            }

          }
          else
          {
            echo "<div class='error'>Food not available</div>";
          }
         ?>
         </div>
        

        <!-- <div class="food-menu-box">
             <div class="food-menu-img1">
                 <img src="images/cemki.jfif"  alt="Chicken Biriyani" class="img-responsive">
             </div>
             <div class="food-menu-desc">
                 <h4>Food Title</h4>
                 <p>Rs 300</p>
                 <p>Chicken Biriyani</p>
                 <br>
                 <a href="#" class="btn btn-primary">Order Now</a>
             </div>
         </div>

         <div class="food-menu-box">
            <div class="food-menu-img">
                <img src="images/cemk2.jpg"  alt="Bengali Thali" class="img-resonsive img-curve">
            </div>
            <div class="food-menu-desc">
                <h4>Food Title</h4>
                <p>Rs 600</p>
                <p>Bengali Thali</p>
                <br>
                <a href="#" class="btn btn-primary">Order Now</a>
            </div>
        </div>

        <div class="food-menu-box">
            <div class="food-menu-img1">
                <img src="images/cemk3.jpg"  alt="North Indian Thali" class="img-responsive img-curve">
            </div>
            <div class="food-menu-desc">
                <h4>Food Title</h4>
                <p>Rs 500</p>
                <p>North I ndian Thali</p>
                <br>
                <a href="#" class="btn btn-primary">Order Now</a>
            </div>
        </div>

        <div class="food-menu-box">
           <div class="food-menu-img1">
                <img src="images/cemk1.webp"  alt="North Indian Thali" class="img-responsive img-curve">
            </div>
            <div class="food-menu-desc">
                <h4>Food Title</h4>
                <p>Rs 800</p>
                <p>Chicken Pizza</p>
                <br>
                <a href="#" class="btn btn-primary">Order Now</a>
            </div>
        </div>-->
        <div class="clearfix"></div>

         </div>
    </section>



   <!--- <section class="social">
        <div class="container">
            <h1>Social</h1>
            <ul> 
                <a href="#"> Facebook</a><br>
                <a href="#"> Instragram</a><br>
                <a href="#"> Twitter</a>
            </ul>
         
        </div>
    </section>--->

    <!--<section class="footer">
        <div class="container">
        
        <p>All rights are reserved .Designed by <a href="#">Shreyasee Patra</a></p>
        </div>
    </section>
</body>
</html>-->
<script>
    console.log('hello');
    const menu =['Chicken Pizza', 'North Indian Thali', 'Bangali Thali', 'Chicken Biriyani'];
    const drop_down_menu = document.getElementById("drop-down-menu");
    console.log(drop_down_menu);
    drop_down_menu.innerHTML = menu.map((item)=>{
        return `<div>${item}</div>`
    });
    const search_field = document.getElementById('search-field');
    var change = true;
    search_field.addEventListener('click',()=>{
        drop_down_menu.style.display=change?'block':'none';
        change=!change;
    })
</script>

<?php include('partials-front/footer.php');?>

