<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="stylex.css">
    <title>Dashboard</title>
    <style>
        body{
            background-image:url(img/h.jpg)
        }
        
    </style>
</head>

<body>
<div class="container">
        <div class="contents">
            <a href="index.php"><font color="red" size="10vh"> &#8629;</font></a>
        </div>

</div>
<center><font color="#fff">Register An Ambulance Service With Us</font></center>
    <form action="ambulancereg_action.php" class="form" method="POST">
        <div class="form-input">
            <lable id="label">Ambulance Name:</label>&nbsp;
                <input type="text" placeholder="Enter Ambulance Name" name="A_name" required></input>
        </div>
        <div class="form-input">
            <lable id="label">Ambulance Location: </label>&nbsp;
                <input type="text" placeholder="Enter Ambulance Location" name="Location" required><br>
        </div>
        <div class="form-input">
            <lable id="label">Ambulance Phone: </label>&nbsp;
            <input type="number" placeholder="Enter Phone Number" name="Phone" maxlength="11"
              oninput="javascript: if (this.value.length >
               this.maxLength) this.value = this.value.slice(0, this.maxLength);">
        </div>
        <div class="form-input">
            <lable id="label"> Ambulance Email: </label>&nbsp;
                <input type="email" placeholder="Enter Ambulance Email" name="A_email" required><br>
        </div>

        <div>
            <button class="buton" name="submit">Register
        </div>
    </form>
    <style>
        .form1-input {
            display: none;
        }
    </style>
</body>

</html>