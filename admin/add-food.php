<?php include('partials/menu1.php');?>
<?php include('config/constants.php')?>


<div class="main-content">
    <div class="wrapper">
        <h1>Add Food</h1>

        <br> <br>

        <?php

         if(isset($_SESSION['upload']))
         {
             echo $_SESSION['upload'];
             unset($_SESSION['upload']);
         }
        ?>
        
        <form action="connect2.php" method="POST" enctype="multipart/form-data">
       
         <table class="tbl-30">
             <tr>
                 <td>Title: </td>
                 <td>
                     <input type="text" name="title">
                 </td>
             </tr>

             <tr>
                 <td>Description: </td>
                 <td>
                     <textarea name="description"  cols="30" rows="5"></textarea>
                 </td>
             </tr>

             <tr>
                 <td>Price: </td>
                 <td>
                     <input type="number" name="price">
                 </td>
             </tr>

             <tr>
                 <td>Select Image:</td>
                 <td>
                     <input type="file" name="image">
                 </td>
             </tr>

             <tr>
                 <td>Category: </td>
                 <td>
                     <select name="category">

                         <?php

                          //create sql to get all active categories from database 
                          $sql="SELECT * FROM tbl_category WHERE active='yes'";


                          //Exexuting query
                          $res=mysqli_query($conn,$sql);

                          //Count rows to check whether we have categories or not
                          $count= mysqli_num_rows($res);

                          //if count is greater than zero we have categories else we do not have any category
                          if($count>0)
                          {

                            while($row=mysqli_fetch_assoc($res))
                            {
                                //get the details of categories
                                $id= $row['id'];
                                $title=$row['title'];
                                ?>

                              <option value="<?php echo $id;?>"><?php echo $title; ?></option>

                                <?php
                            }

                          }
                          else{
                              ?>
                                <option value="0">No Category Found</option>
                              <?php
                          }
                         ?>

                     </select>
                 </td>
             </tr>

             <tr>
                 <td>Featured: </td>
                 <td>
                     <input type="radio"  name="featured" value="yes">yes
                     <input type="radio" name="featured" value="No">NO
                 </td>
             </tr>

             <tr>
                 <td>Active:</td>
                 <td>
                 <input type="radio"  name="active" value="yes">yes
                     <input type="radio" name="active" value="No">NO
                 </td>
             </tr>

             <tr>
                        <td colspan= "2">
                            <input type="submit" name="submit" value="Add Food" class="btn-secondary">
                        </td>
            </tr>

           </table>
                    
        </form>

        
    </div>
</div>
<?php include('partials/footer.php');?>