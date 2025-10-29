<?php include('partials/menu1.php');?>
<?php include('config/constants.php')?>
<div class="main-content">
    <div class="wrapper">
        <h1>Add Admin</h1>

        <?php
          if(isset($_SESSION['add']))// checking whether the session is set or not
          {
              echo $_SESSION['add']; // Display the session message if set
              unset($_SESSION['add']);// Remove session message
          }
          ?>

        <form action="connect.php " method="post">
            <table >
                <tr>
                    <td>Full Name:</td>
                    <td><input type="text" name="full_name"></td>
                </tr>

                <tr>
                    <td>User Name:</td>
                    <td><input type="text" name="username"></td>
                </tr>

                <tr>
                    <td>Password:</td>
                    <td><input type="password" name="password"></td>
                </tr>

                <tr>
                    <td  colspan="2"> 
                        <input type="submit" name="submit" value="Add Admin" class="btn-secondary">
                    </td>
                </tr>

                </table>

        </form>

    </div>
</div>

<?php include('partials/footer.php');?>
