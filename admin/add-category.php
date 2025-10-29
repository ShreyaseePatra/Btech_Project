<?php include('partials/menu1.php');?>
<?php include('config/constants.php')?>

   <div class="main-content">
       <div class="wrapper">
           <h1>Add Category</h1>
           <br> <br>

           <?php 
             
             if(isset($_SESSION['add']))
             {
                 echo $_SESSION['add'];
                 unset($_SESSION['add']);
             }

             if(isset($_SESSION['upload']))
             {
                 echo $_SESSION['upload'];
                 unset($_SESSION['upload']);
             }
            
            
           ?>
           <br><br>


           <form action="connect1.php" method="POST" enctype="multipart/form-data"><!-- enctype allows us to upload file or image -->
               <table class="tbl-30">
                   <tr>
                       <td>Title: </td>
                       <td>
                           <input type="text" name="title">
                        </td>
                     </tr>
                    
                     <tr>
                         <td>Select Image:</td>
                         <td>
                             <input type= "file" name="image">
                        </td>
                    <tr>
                        <td>Featured: </td>
                        <td>
                            <input type="radio" name="featured" value="yes">Yes
                            <input type="radio" name="featured" value="NO">NO
                        </td>
                    </tr>

                    <tr>
                        <td>Active: </td>
                        <td>
                            <input type="radio" name="active" value="Yes">Yes
                            <input type="radio" name="active" value="No">No
                        </td>
                    </tr>

                    <tr>
                        <td colspan= "2">
                            <input type="submit" name="submit" value="Add Category" class="btn-secondary">
                        </td>
                    </tr>
                            
                </table>
            </form>

        
        </div>
     </div>
<?php include('partials/footer.php');?>