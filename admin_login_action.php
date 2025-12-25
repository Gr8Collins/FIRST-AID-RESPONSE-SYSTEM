<?php
session_start();
echo "Welcome " . $_SESSION['userame'];
require 'db_connection.php';
$username = trim($_POST['username']);
$password = trim($_POST['password']);
$sel = "select * from admin where username='$username' and password='$password'";
$sql = $con->query($sel);
$num = $sql->num_rows;
$row = $sql->fetch_object();
$_SESSION['id'] = $row->id;
$_SESSION['username'] = $row->username;
$_SESSION['password'] = $row->password;

if ($num >= 1) {
    header("location:admin_dashboard.php?action=login successful");
} else {
    header("location:admin_login.php?failed=Invalid Login Details" . $row->id);
}
?>