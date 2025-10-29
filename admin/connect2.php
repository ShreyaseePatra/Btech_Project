<?php include('config/constants.php')?>
<?php

        if(isset($_POST['submit']))
        {
            $title=$_POST['title'];
            $description=$_POST['description'];
            $price=$_POST['price'];
            $category=$_POST['category'];

            if(isset($_POST['featured']))
            {
                $featured=$_POST['featured'];
            }
            else{
                $featured="NO";
            }

            if(isset($_POST['active']))
            {
                $active=$_POST['active'];
            }
            else{
                $active="NO";
            }

            // checking whether select image is clicked or not
            if(isset($_FILES['image']['name']))
            {
                //get the details of the selected image
                $image_name=$_FILES['image']['name'];

                //check whether the image is selected or not and upload image only if selected
                if($image_name!="")
                {
                    // get the extension of the selected image like jpg,png,gif etc
                    $ext=end(explode('.',$image_name));

                    //create new name for image
                    $image_name= "Food-Name".rand(0000,9999).".".$ext;

                    $src=$_FILES['image']['tmp_name'];
                    $dst="../images/food/".$image_name;

                    //upload the food image
                    $upload= move_uploaded_file($src,$dst);

                    //check whether image uploaded or not
                    if($upload==false)
                    {
                        // failed to upload the image and hence redirect to add food page with error message
                        $_SESSION['upload']="<div>Failed to upload image</div>";
                        header('location:'.SITEURL.'admin/add-food.php');

                        die();
                    }
                }
            }

            else{
                $image_name="";
            }

            //creating sql query to add or save data
            // for numerical value we do not need to pass value inside quotes but for string value it is compulsory to add quotes

            $sql2="INSERT INTO tbl_food SET
            title='$title',
            description='$description',
            price=$price,
            image_name='$image_name',
            category_id=$category,
            featured='$featured',
            active='$active'
            ";

            //execute the query
            $res2=  mysqli_query($conn,$sql2);

            // check whether data inserted or not

            if($res2==true)
            {
                $_SESSION['add']="<div>Food Added Successfully</div>";
                header('location:'.SITEURL.'admin/manage-food.php');

            }
            else{

                $_SESSION['add']="<div>Failed to add Food</div>";
                header('location:'.SITEURL.'admin/manage-food.php');

            

            }
        }
        ?>