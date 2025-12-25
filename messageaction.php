<?php
require 'db_connection.php';
// getting all values from the HTML form

if (isset($_POST['submit'])) {
    $Name = $_POST['Name'];
    $Phone = $_POST['Phone'];
    $Email = $_POST['Email'];
    $D_email = $_POST['D_email'];
    $Address = $_POST['Address'];
    $Message = $_POST['Msg'];
    $Date_sent = Date("D-M-Y");
    $Date_replied = Date(" ");
    $id = $_POST['id'];
    $Status= "Pending";
    $Reply= " ";

$update="update msg_tab set Name='$Name',Message='$Message',Email='$Email', D_email='$D_email' where id='$id'";
$sql=$con->query($update);

$insert = "insert into  msg_tab(Name,Phone,Email,D_email,Address,Message,Date_sent,Status,Date_replied) VALUES('$Name','$Phone','$Email','$D_email','$Address','$Message','$Date_sent','$Status','$Date_replied')";
$sql = $con->query($insert);
if($sql){
header("location:message.php?action=Message Successfully Sent");
}
}