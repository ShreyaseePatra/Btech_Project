<?php include('partials/menu1.php');?>
<?php include('config/constants.php')?>


        <div class="main-content">
            <div class="wrapper">
                <h1>Manage Category</h1>
                <br> <br> <br>

                <?php 
             
             if(isset($_SESSION['add']))
             {
                 echo $_SESSION['add'];
                 unset($_SESSION['add']);
             }
            
           ?>
           <br><br>

                <a href="add-category.php" class="btn-primary">Add Category</a>
                <br> <br> <br>

                <table style="width: 100%">
                    <tr>
                        <th style="border-bottom: 1px solid black ;padding:1%;text-align:left"> Serial Number</th>
                        <th style="border-bottom: 1px solid black;padding:1%;text-align:left">Title</th>
                        <th style="border-bottom: 1px solid black;padding:1%;text-align:left">Image</th>
                        <th style="border-bottom: 1px solid black;padding:1%;text-align:left">Featured</th>
                        
                        <th style="border-bottom: 1px solid black;padding:1%;text-align:left">Active</th>

                        <!--<th style="border-bottom: 1px solid black;padding:1%;text-align:left">Actions</th>-->
                    </tr>

                    <?php
                       //Query To get all Categories from Database
                       $sql="SELECT * FROM tbl_category";

                       //Execute Query
                       $res= mysqli_query($conn,$sql);

                       $count = mysqli_num_rows($res);

                       $sn=1;

                       //chech whether we have data in the database or not

                       if($count>0)
                       {
                           while($row=mysqli_fetch_assoc($res))
                           {
                               $id= $row['id'];
                               $title= $row['title'];
                               $image_name=$row['image_name'];
                               $feature= $row['featured'];
                               $active=$row['active'];

                               ?>

                           <tr>
                               <td><?php echo $sn++;?></td>
                               <td><?php echo $title;?></td>
                               <td> <?php echo $image_name;?></td>
                               <!--<td>
                                   <?php
                                    if($image_name!="")
                                    {
                                        ?>
                                        <img src="<?php echo SITEURL ;?> images/category/<?php echo $image_name;?>">
                                        <?php
                                    }

                                    else{
                                        echo "Image Not Added";
                                    }
                                    ?>
                                    </td>-->
                                <td><?php echo $feature;?></td>
                                 <td><?php echo $active;?></td>
                        <!--<td>
                            <a href="#" class="btn-secondary"> Update Admin</a>
                            <a href="#" class="btn-danger"> Delete Admin</a>
                         </td>-->
                            </tr>

                               <?php

                           }


                       }

                       else{

                        ?>
                        <tr>
                            <td colspan="6"><div>No Category Added</div></td>
                       </tr>

                        <?php
                       }


                    ?>

                    <!--<tr>
                        <td>1</td>
                        <td>Shreyasee Patra</td>
                        <td> Shreyasee Patra</td>
                        <td></td>
                        <td></td>
                        <td>
                            <a href="#" class="btn-secondary"> Update Admin</a>
                            <a href="#" class="btn-danger"> Delete Admin</a>
                         </td>
                    </tr>-->


                    <!--<tr>
                        <td>2</td>
                        <td>Shreyasee Patra</td>
                        <td> Shreyasee Patra</td>
                        <td>
                        <a href="#" class="btn-secondary"> Update Admin</a>
                            <a href="#" class="btn-danger"> Delete Admin</a>
                         </td>
                    </tr>

                    <tr>
                        <td>3</td>
                        <td>Shreyasee Patra</td>
                        <td> Shreyasee Patra</td>
                        <td>
                        <a href="#" class="btn-secondary"> Update Admin</a>
                            <a href="#" class="btn-danger"> Delete Admin</a>
                         </td>
                    </tr>--->


                </table>
                 

            </div>
        </div>

<?php include('partials/footer.php');?>