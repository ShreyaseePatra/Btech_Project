
<?php include('config/constants.php')?>
<?php
             
             if(isset($_POST['submit']))
             {
                 $title =$_POST['title'];
                 if(isset($_POST['featured']))
                 {
                     // Get the value from form
                     $featured=$_POST['featured'];
                 }

                 else{
                     // set the default value
                     $featured="NO";
                 }

                 if(isset($_POST['active']))
                 {
                     $active=$_POST['active'];
                 }

                 else{
                     $active ="No";
                 }
                 //check whether image is selected or not
                 //print_r($_FILES['image']);
                 //die();
                 if(isset($_FILES['image']['name']))
                 {
                    //Upload the image
                    $image_name=$_FILES['image']['name'];

                    $ext= end(explode('.',$image_name));
                    $image_name= "Food-Category".rand(0000,9999).".".$ext;



                    $source_path=$_FILES['image']['tmp_name'];

                    $destination_path="../images/category/".$image_name;

                    //upload the image
                    $upload=move_uploaded_file($source_path,$destination_path);

                    //check whether the image is uploaded or not
                    // if image is not uploaded we will stop the process and redirect with error message

                    if($upload==false)
                    {
                        $_SESSION['upload']="<div>Failed to upload image</div>";

                        header('location:'.SITEURL.'admin/add-category.php');

                        die();
                    }


                 }
                 else
                 {
                     //Dont upload the imager and set imagename space as blank
                     $image_name="";

                 }

                 // Createing an Sql Query to insert data into database
                 $sql= "INSERT INTO tbl_category SET
                 title='$title',
                 image_name='$image_name',
                 featured='$featured',
                 active='$active'
                 ";

                 //Execute the Query and save in Database
                 $res=mysqli_query($conn,$sql);

                 //Check whether the query is executed or not and data added or not
                 if($res==true)
                 {
                     //Query Executed and Category Added
                     $_SESSION['add']= "<div> Category Added Successfully</div>";

                     //Redirect to Manage Category Page
                     header('location:'.SITEURL.'admin/manage-category.php');
                 }
                 else{
                     //Failed to add category
                     $_SESSION['add']= "<div> Failed to Add Category </div>";

                     //Redirect to Manage Category Page
                     header('location:'.SITEURL.'admin/add-category.php');
                 }
             }
            ?>
        <!--</div>
     </div>--->
