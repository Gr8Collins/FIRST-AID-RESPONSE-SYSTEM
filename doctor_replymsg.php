<?php
require 'db_connection.php';
session_start();
error_reporting(0);

if (!isset($_SESSION['id'])) {
    header("location:login.php");
}


if(isset($_POST['submit'])){
    $Name = $_POST['Name'];
    $Phone = $_POST['Phone'];
    $Reply = $_POST['Reply'];
    $Email = $_POST['Email'];
    $D_email = $_POST['D_email'];
    $Address = $_POST['Address'];
    $Message = $_POST['Message'];
    $Date_sent = $_POST['Date_sent'];
    $Date_replied = Date("D-M-Y");
    $Status = "Replied";
    $id = $_POST['id'];   
    
    
    $update="UPDATE msg_tab set Reply='$Reply',Date_replied=NOW(),Status='$Status' WHERE id = '$id'";
    $sql=$con->query($update);
    if($sql){
        header("location:doctor_dashboard.php?action=Message Successfully Sent");
    }else{
        header("location:doctor_replymsg.php?error=Message Sending Failed");
    }
    
    $insert= "insert into msg_tab(Name,Email,D_email,Message,Reply,Date_replied,Status) VALUES('$Name','$Email','$D_email','$Message','$Reply','$Date_replied','$Status' where id='$id')";
    $sql = $con->query($insert);
    }
    
?> 




<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

</head>
<body>


<?php
$id = $_POST['id'];

$select = "SELECT * FROM msg_tab WHERE id='$id'";
$sql = $con->query($select);
?>
<center>
<div class="container">
    <table border='0' cellspacing="5" cellpadding="10">
        <tr>
            <?php while ($row = $sql->fetch_object()) { ?>
            <form action="" method="POST">

            
                    <br>
                <div class="msgx">
                    <br>
                    <label>Email: </label>
                    <br>
                    <input type="hidden" name="Email" value="<?php echo $row->Email; ?>">
                    <br>
                    <input type="hidden" name="D_email" value="<?php echo $row->D_email; ?>">
                    
                    <label>Message: </label>
                    <br>
                    <input type="hidden" name="Message" value="<?php echo $row->Message; ?>">
                    <br>
                    <label>Date_sent: </label>
                    <br>
                    <input type="hidden" name="Date_sent" value="<?php echo $row->Date_sent; ?>">
                    <br>
                </div>

                <div class="message">
                    <textarea name="Reply" id="msgd" cols="50" rows="10" placeholder="Type Your Message Here" value="<?php echo $row->Reply; ?>" required></textarea><br>
                    <button class="but" name="submit" onclick="return(congratulation())">Reply Message</button>
                </div>
                <input type="hidden" name="id" value="<?php echo $row->id; ?>">
            </form>
            <?php } ?>
        </tr>
    </table>
</div>
</center>
<style>
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    .container {
        background: #4567;
        border-radius: 10px;
        padding: 20px;
        margin: 20px auto;
        max-width: 90%;
        width: 100%;
        height:100vh;
    }

    table {
        width: 100%;
        max-width: 700px;
        margin: 0 auto;
    }

    .msgx {
        display: none;
        flex-direction: column;
        gap: 10px;
    }

    .msgx input {
        width: 100%;
        padding: 10px;
        box-sizing: border-box;
    }
    

    .message textarea input {
        width: 100%;
        padding: 10px;
        box-sizing: border-box;
        resize: vertical;
    }

    .but {
        background-color: green;
        padding: 10px 20px;
        border-radius: 5px;
        border: none;
        outline: none;
        color: #fff;
        cursor: pointer;
        margin-top: 10px;
    }

    .but:hover {
        background-color: darkgreen;
    }

    @media (max-width: 768px) {
        .container {
            padding: 10px;
        }

        table {
            width: 100%;
        }

        .msgx input, .message textarea {
            width: 100%;
        }
    }

    @media (max-width: 480px) {
        .container {
            margin: 10px;
            padding: 10px;
        }

        .but {
            width: 100%;
        }
    }
</style>
</style>
</body>
</html>