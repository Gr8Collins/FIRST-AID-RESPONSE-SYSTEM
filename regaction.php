<?php
 require 'db_connection.php';
// getting all values from the HTML form
session_start();
if (isset($_POST['submit'])) {
    $Name = $_POST['Name'];
    $Phone = $_POST['Phone'];
    $Email = $_POST['Email'];
    $Password = $_POST['Password'];

}
$insert = "insert into  user_table(Name,Phone,Email,Password) VALUES('$Name','$Phone','$Email','$Password')";
$sql = $con->query($insert);

if($sql){
    ("header:locaton:user_login.php? success= You Have successfully Registered");
}else{
    ("header:locaton:user_register.php? failed= Registration not successfully");
}

$select = "select * user_table";
$sql = $con->query($select);
header("location:user_login.php");
?>
</body>

</html>