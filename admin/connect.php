<?php include('config/constants.php')?>

<?php

 $full_name= $_POST['full_name'];
$username=$_POST['username'];
$password=$_POST['password'];

$sql="INSERT INTO tbl_admin SET
full_name='$full_name',
username='$username',
password='$password'
";
//$conn=mysqli_connect('localhost','root','') or die(mysqli_error());
//$db_select = mysqli_select_db($conn,'food-order') or die(mysqli_error());
$res = mysqli_query($conn,$sql) or die(mysqli_error());

if($res==TRUE)
{
    $_SESSION['add']= "Admin Added Successfully";
    header("location:".SITEURL.'admin/manage-admin.php');
    
}

else
{$_SESSION['add']= "Failed to Add Admin";
    header("location:".SITEURL.'admin/add-admin.php');
    }

?>


