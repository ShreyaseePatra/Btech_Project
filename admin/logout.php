<?php
  include('config/constants.php');

session_destroy(); //Destroy the session Created

header('location:'.SITEURL.'admin/login.php');
?>