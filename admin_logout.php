<?php
session_start();
session_unset();
session_destroy();
header("location:Admin_login.php? error=You have successfully logged out, login Again to continue");
?>