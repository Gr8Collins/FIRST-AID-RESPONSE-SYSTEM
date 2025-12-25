<?php
session_start();
// error_reporting(0);
require 'db_connection.php';
error_reporting(0);

if (!isset($_SESSION['id'])) {
  header("location:user_login.php");
}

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

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
  <title>Book An Ambulance</title>
</head>
<body>
<div class="container">
        <div class="contents">
            <a href="index.php"><font color="red" size="10vh"> &#8629;</font></a>
        </div>

</div>
  <?php
  $id = $_POST['id'];

  $select = "SELECT * FROM ambulance_tab WHERE id ='$id'";
  $sql = $con->query($select);


  $id = $_SESSION['id'];

  $selectx = "SELECT * FROM user_table WHERE id ='$id'";
  $sqlx = $con->query($selectx);

  $rowx = $sqlx->fetch_object();
  ?>

  <main>
  
    
<center><h3>Book AN Ambulance System Here</h3>
<?php while ($row = $sql->fetch_object()) { ?>
      <form action="" method="POST" class="form">
        <div class="msgx">
       
          <input type=""  name="A_name" value="<?php echo $row->A_name; ?>" readonly>
          <br>
          <input type=""  name="A_phone" value="<?php echo $row->A_phone; ?>" readonly>
          <br>
          <input type=""  name="A_email" value="<?php echo $row->A_email; ?>" readonly>
          <input type=""  name="Location" value="<?php echo $row->Location; ?>" readonly>
          <input type=""  name="Status" value="<?php echo $row->Status; ?>" readonly>
          <input type=""  name="Name" value="<?php echo $rowx->Name; ?>" readonly>
          <input type=""  name="Email" value="<?php echo $rowx->Email; ?>" readonly>
          <input type=""  name="Phone" value="<?php echo $rowx->Phone; ?>" readonly>
         
</div>
          <div class="form2-input" >
            <textarea placeholder="Describe Your Location" name="Address" required></textarea><br>
            <button class="butonx" name="submit">Book Now</button>
</div>
          <input type="hidden" name="id" value="<?php echo $row->id; ?>">
        
      
        
        <!-- <div class="form1-input">
          <br>
          <textarea placeholder="Describe the Health Condition" name="Msg" required style="height:100px"></textarea><br>
        </div> -->
     
       
      </form>
      <?php } ?>
    </center>
  </main>
 
  <style>
    /* Base Styles */
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      background:grey;
    }
    .notification {
            text-align: center;
            color: green;
            font-size: 1rem;
            margin-bottom: 5vh;
            background:#fff;
            width: 30%;
            padding:5px;
        }
        .form2-input{
margin:10px auto;
        }

    main {
      padding: 20px;
    }

    textarea,
    input {
      width: 100%;
      max-width: 500px;
      height: 40px;
      border-radius: 10px;
      padding: 10px;
      outline: none;
      margin-top: 20px;
      border: 1px solid #ccc;
    }

    textarea {
      height: 100px;
    }

    .butonx {
      color: #f5f3f3;
      background: green;
      border: none;
      border-radius: 70px;
      cursor: pointer;
      padding: 10px 20px;
      margin: 10px;
      width: 100%;
      max-width: 200px;
    }
    .butonx:hover {
       background:#056;
      }
    .msgx {
      display: none;
      flex-direction: column;
      align-items: center;
    }

    /* Responsive Styles */
    @media (max-width: 768px) {
      textarea,
      input {
        max-width: 90%;
      }

      .butonx {
        max-width: 150px;
      }
      
    }

    @media (max-width: 480px) {
      textarea,
      input {
        max-width: 100%;
      }

      .butonx {
        max-width: 100%;
      }
    }
  </style>
</body>
</html>