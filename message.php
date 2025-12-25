<?php
session_start();
error_reporting(0);
require 'db_connection.php';

if (!isset($_SESSION['id'])) {
  header("location:user_login.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
  <title>Message</title>
</head>
<body>
  <?php
  $postId = $_SESSION['id'];
  $select = "select * from user_table where id ='$postId'";
  $sql = $con->query($select);
  $row = $sql->fetch_object();
  ?>
   <?php
   
$id = $_POST['id'];
$select = "select * from doc_tb WHERE id = '$id' ";
$sql = $con->query($select);

?>
  <main>
    <center>
     <?php if (isset($_GET['action']) || isset($_GET['fail'])) : ?>
        <div id="notification" class="notification">
            <?php
            if (isset($_GET['action'])) {
                echo ($_GET['action']);
            }
            ?>
        </div>
        </div>
        <script>
            // Hide the notification after 3 seconds (3000 milliseconds)
            setTimeout(function() {
                document.getElementById('notification').style.display = 'none';
                
                // Redirect to the login page after hiding the notification
                window.location.href = 'user_dashboard.php'; // Replace 'login.php' with your login page URL
            }, 2000);
        </script>
    <?php endif; ?>
    <?php
while ($rowxx = $sql->fetch_object()) { ;
    ?>
<center><h3>Message A Health Professional Here</h3></center>
      <form action="messageaction.php" method="POST" class="form">
        <div class="msgx">
        <input type="hidden" name="id" value="<?php echo $rowxx->D_id; ?>">
        <input type="hidden"  name="D_email" value="<?php echo $rowxx->D_email; ?>" readonly>
        <br>
          <input type="hidden" placeholder="Enter Your Full Name" name="Name" value="<?php echo $row->Name; ?>" readonly>
          <br>
          <input type="hidden" placeholder="Enter Your Phone Number" name="Phone" value="<?php echo $row->Phone; ?>" readonly>
          <br>
          <input type="hidden" placeholder="Enter Your Email Address" name="Email" value="<?php echo $row->Email; ?>" readonly>
          <br>
 
          <div class="form2-input">
            
            <br>
            <textarea placeholder="Type Your Address" name="Address" required></textarea><br>
          </div>
          <input type="hidden" name="id" value="<?php echo $row->id; ?>">
        </div>
        
        <div class="form1-input">
          <br>
          <textarea placeholder="Describe the Health Condition" name="Msg" required style="height:100px"></textarea><br>
        </div>
        <br>
        <button class="butonx" name="submit">Send</button>
      </form>
    </center>
  </main>
  <?php } ?>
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
      display: flex;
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