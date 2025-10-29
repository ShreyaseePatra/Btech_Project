<?php include('partials/menu1.php');?>
<?php include('config/constants.php')?>

        <div class="main-content">
            <div class="wrapper">
                <h1>Manage Admin</h1>
                <br> <br> <br>

                <?php
                if(isset($_SESSION['add']))
                {
                    echo $_SESSION['add'];//Displaying the session Message
                    unset($_SESSION['add']);// Removing the Session Message
                }
                ?>

                <a href="add-admin.php" class="btn-primary">Add Admin</a>
                <br> <br> <br>

                
                <table style="width: 100%">
                    <tr>
                        <th style="border-bottom: 1px solid black ;padding:1%;text-align:left"> Serial Number</th>
                        <th style="border-bottom: 1px solid black;padding:1%;text-align:left">Full Name</th>
                        <th style="border-bottom: 1px solid black;padding:1%;text-align:left">User Name</th>
                        <!--<th style="border-bottom: 1px solid black;padding:1%;text-align:left">Actions</th>--->
                    </tr>

                    <?php
                    $sql="SELECT * FROM tbl_admin";
                    $res=mysqli_query($conn,$sql);

                    if($res==TRUE)
                    {
                        $count=mysqli_num_rows($res);
                        $sn=1;

                        if($count>0){
                            
                            while($rows=mysqli_fetch_assoc($res))
                            {
                                $id=$rows['id'];
                                $full_name=$rows['full_name'];
                                $username=$rows['username'];

                                ?>
                                 <tr>
                        <td><?php echo $sn++; ?></td>
                        <td><?php echo $full_name; ?></td>
                        <td> <?php echo $username; ?></td>
                        <!--<td>
                            <a href="#" class="btn-secondary"> Update Admin</a>
                            <a href="#" class="btn-danger"> Delete Admin</a>
                         </td>-->
                    </tr>
                                <?php
                            }
                        }

                        else{
                            echo "NO data in Database";
                        }
                    }
                    ?>

                    <!--<tr>
                        <td>1</td>
                        <td>Shreyasee Patra</td>
                        <td> Shreyasee Patra</td>
                        <td>
                            <a href="#" class="btn-secondary"> Update Admin</a>
                            <a href="#" class="btn-danger"> Delete Admin</a>
                         </td>
                    </tr>


                    <tr>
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