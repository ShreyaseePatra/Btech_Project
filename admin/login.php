<?php include('config/constants.php')?>
<html>
    <head>
        <title>Login Food Order System</title>
        <link rel="stylesheet" href="../css/admin1.css">
</head>

 <body>
    <div class="login">
        <h2 class="text-center">Login</h2>

        <?php
        if(isset($_SESSION['login']))
        {
            echo $_SESSION['login'];
            unset($_SESSION['login']);
        }

        ?>
        <br> <br>
    
        <form action=" " method="POST">
            Username:<br>
            <input type="text" name="username" ><br><br>

            password:<br>
            <input type="password" name="password"><br><br>

            <input type="submit" name="submit" value="Login" class="btn-primary">
        </form>
        <p class="text-center">Created BY- <a href="www.shreyaseepatra.com">Shreyasee Patra</a></p>
    </div>
 </body>
</html>

<?php
if(isset($_POST['submit']))
{
     $username=$_POST['username'];
    $password=$_POST['password'];

    $sql = "SELECT * FROM tbl_admin WHERE username='$username' AND password='$password'";
    $res=mysqli_query($conn,$sql);

    $count=mysqli_num_rows($res);
    if($count==1)
    {
        //user availableand login success
        $_SESSION['login']="<div > Login Successful</div>";
        //$_SESSION['user']=$username; //To check whether the user is logged in or not and logout will unset it

        //redirect to Home Page
        header("location:".SITEURL.'admin/index.php');
    }
    else{
        //user available and login fail
        $_SESSION['login']="<div > Login Unsuccessful</div>";

        //redirect to Home Page
        header("location:".SITEURL.'admin/login.php');
    }

}
?>