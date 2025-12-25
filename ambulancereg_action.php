<?php
 require 'db_connection.php';
// getting all values from the HTML form
session_start();
if (isset($_POST['submit'])) {
    $A_name = $_POST['A_name'];
    $Location = $_POST['Location'];
    $A_phone = $_POST['A_phone'];
    $A_email = $_POST['A_email'];
    $Address = $_POST['Address'];
    $Status ="Available";

}
$insert = "insert into  ambulance_tab(A_name,Location,A_phone,A_email, Address, Status) VALUES('$A_name','$Location','$A_phone','$A_email','$Address','$Status')";
$sql = $con->query($insert);
if($sql)
header("location:Ambulance_reg.php? action= Ambulance Registered Successfully");
?>
</body>

</html>