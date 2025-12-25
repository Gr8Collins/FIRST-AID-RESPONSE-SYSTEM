<?php
session_start();
session_unset();
session_destroy();
header("location:user_login.php? error=Your Login session has expired");
?>