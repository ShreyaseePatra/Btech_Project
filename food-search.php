<?php include('partials-front/menu.php');?>
<!--<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Resturant Website</title>

        <link rel="stylesheet" href="css/style.css">
    </head>

    <body>
        <section class="navbar">
            <div class="container">
                <div class="logo">
                    <a href="#" title="logo">
                        <img src="images/cemk5.png" alt="Resturant Logo" class="img-responsive">
                    </a>
                </div>

            <div class="menu text-right">
                <ul>
                    <li>
                        <a href="index.html">Home</a>
                    </li>

                     <li>
                         <a href="categories.html">Categories</a>
                     </li>
                     <li>
                         <a href="foods.html">Foods</a>
                     </li>
                   
                     <li>
                         <a href="#">Contact</a>
                     </li>
                </ul>
            </div>

            <div class="clearfix"></div>
            </div>
        </section>-->

        <section class="food-search ">
            <div class="container">
                <form action="food-search.html" method="POST">
                    <input type="search" name="search"placeholder="Search for Food" required>
                    <input type="submit" name="submit" value="Search" class="btn btn-primary">
                </form>
            </div>
        </section>

        <section class="food-menu">
            <div class="container">
                <h2 class="text-center">Food Menu</h2>

                <div class="food-menu-box">
                    <div class="food-menu-img1">
                        <img src="images/Hyderabadi_Chicken_Biryani.jpg" alt="Chicken Biriyani" class="img-responsive img-curve">
                    </div>

                <div class="food-menu-desc">
                    <h4>Food Title</h4>
                    <p class="food-price">Rs300</p>
                    <p class="food-detail">
                        Contains Basmati Rice,Chicken,Potato,Raita
                    </p>
                    <br>

                    <a href="#" class="btn btn-primary">Order Now</a>
                </div>
                </div>

                <div class="food-menu-box">
                    <div class="food-menu-img1">
                        <img src="images/burger.jpg" alt="Chicken Biriyani" class="img-responsive img-curve">
                     </div>

                <div class="food-menu-desc">
                    <h4>Chicken Burger</h4>
                    <p >Rs 200</p>
                    <p class="food-detail">Contains cheese ,bread,chicken,cabbaage
                    </p>
                    <br>
                    <a href="#" class="btn btn-primary">Order Now</a>
                </div>
            </div>

            <div class="food-menu-box">
                <div class="food-menu-img1">
                    <img src="images/momo.png" alt="Chicken Momo" class="img-responsive img-curve">
                 </div>

            <div class="food-menu-desc">
                <h4>Momo</h4>
                <p >Rs 100</p>
                <p class="food-detail">Contains chicken,Sauce
                </p>
                <br>
                <a href="#" class="btn btn-primary">Order Now</a>
            </div>
          </div>

          <div class="food-menu-box">
            <div class="food-menu-img1">
                <img src="images/pasta1.jpg" alt="Pasta" class="img-responsive img-curve">
             </div>

        <div class="food-menu-desc">
            <h4>Pasta</h4>
            <p >Rs 150</p>
            <p class="food-detail">Contains chicken, White Sauce
            </p>
            <br>
            <a href="#" class="btn btn-primary">Order Now</a>
        </div>
      </div>

      <div class="food-menu-box">
        <div class="food-menu-img1">
            <img src="images/noodles.jfif" alt="Pasta" class="img-responsive img-curve">
         </div>

    <div class="food-menu-desc">
        <h4>Hakka Noodles</h4>
        <p >Rs 250</p>
        <p class="food-detail">Contains Noodles,chicken,Green Vegetables
        </p>
        <br>
        <a href="#" class="btn btn-primary">Order Now</a>
    </div>
  </div>
   
  <div class="food-menu-box">
    <div class="food-menu-img1">
        <img src="images/chickennuggets.jfif" alt="Chicken Nuggets" class="img-responsive img-curve">
     </div>

<div class="food-menu-desc">
    <h4>Chicken Nuggets</h4>
    <p >Rs 90</p>
    <p class="food-detail">Contains chicken, Red Sauce
    </p>
    <br>
    <a href="#" class="btn btn-primary">Order Now</a>
</div>
</div>
 

<div class="food-menu-box">
    <div class="food-menu-img1">
        <img src="images/cemk2.jpg" alt="Bengali Thali" class="img-responsive img-curve">
     </div>

<div class="food-menu-desc">
    <h4>Bengali Thali</h4>
    <p >Rs 600</p>
    <p class="food-detail">Contains Rice,Hilsha Fish,Ruhu Fish,Chicken,Mix Veg,Chatni,Dahi,Papad
    </p>
    <br>
    <a href="#" class="btn btn-primary">Order Now</a>
</div>
</div>


<div class="food-menu-box">
    <div class="food-menu-img1">
        <img src="images/cemk3.jpg" alt="North Indian Thali" class="img-responsive img-curve">
     </div>

<div class="food-menu-desc">
    <h4>North Indian Thali</h4>
    <p >Rs 500</p>
    <p class="food-detail">Contains Naan,Chicken Butter Masala,Butter Paneer,Chole Bhature,Malai ki Kheer,Rogan Josh
    </p>
    <br>
    <a href="#" class="btn btn-primary">Order Now</a>
</div>
</div>



            </div>
        </section>

    </body>
</html>
