<?php

require 'db_connection.php';
// getting all values from the HTML form
if (isset($_POST['submit'])) {
    $A_name = $_POST['A_name'];
    $A_phone = $_POST['A_phone'];
    $A_email = $_POST['A_email'];
    $Address = $_POST['Address'];
    $Location = $_POST['Location'];
    $Status = $_POST['Status'];
    $Name = $_POST['Name'];
    $Email = $_POST['Email'];
    $Phone = $_POST['Phone'];
    $id = $_POST['id'];

    $insert = "INSERT INTO ambulance_bk_tab(A_name,A_phone,A_email,Address,Location,Status,Name,Email,Phone) VALUES('$A_name','$A_phone','$A_email','$Address','$Location','$Status','$Name','$Email','$Phone')";
    $sqlx = $con->query($insert);


$update="UPDATE ambulance_bk_tab set Address='$Address' WHERE id='$id'";
  $sql=$con->query($update);
    if($sql){
        header("location:ambulance.php?action=You have Successfully booked an ambulance ");
    }else{
        header("location:ambulance.php?error=Ambulance booking Failed");
   
}
}