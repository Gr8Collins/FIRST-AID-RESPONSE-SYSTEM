<?php
session_start();
echo "Welcome " . $_SESSION['Name'];
require 'db_connection.php';
$Email = trim($_POST['Email']);
$Password = trim($_POST['Password']);
$sel = "select * from user_table where Email='$Email' and Password='$Password'";
$sql = $con->query($sel);
$num = $sql->num_rows;
$row = $sql->fetch_object();
$_SESSION['id'] = $row->id;
$_SESSION['Name'] = $row->Name;
$_SESSION['Phone'] = $row->Phone;
$_SESSION['Email'] = $row->Email;
$_SESSION['Password'] = $row->Password;

if ($num >= 1) {
    header("location:user_dashboard.php?action=login successful");
} else {
    header("location:user_login.php?failed=Invalid Login Details" . $row->id);
}
?>