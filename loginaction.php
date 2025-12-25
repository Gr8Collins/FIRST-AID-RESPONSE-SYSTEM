<?php
session_start();
echo "Welcome " . $_SESSION['Name'];
require 'db_connection.php';
$D_email = trim($_POST['D_email']);
$Password = trim($_POST['Password']);
$sel = "select * from doc_tb where D_email='$D_email' and Password='$Password'";
$sql = $con->query($sel);
$num = $sql->num_rows;
$row = $sql->fetch_object();
$_SESSION['id'] = $row->id;
$_SESSION['Name'] = $row->Name;
$_SESSION['Phone'] = $row->Phone;
$_SESSION['D_email'] = $row->D_email;
$_SESSION['Password'] = $row->Password;
$_SESSION['Message'] = $row->Message;
$_SESSION['Date_sent'] = $row->Date_sent;

if ($num >= 1) {
    header("location:doctor_dashboard.php?action=login successful");
} else {
    header("location:login.php?error=Invalid Login Details" . $row->id);
}
?>