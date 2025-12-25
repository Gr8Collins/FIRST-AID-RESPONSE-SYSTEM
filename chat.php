<?php 
session_start();
require 'db_connection.php';
if (!isset($_SESSION['id'])) {
    header("location:user_login.php? action=You Must Login First");
    
  }
  
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>chat</title>
    <link rel="stylesheet" href="stylex.css">
    
</head>
<body>
    
    <div class="container">
    <a href="index.php" class="back-button">← Back to Home</a>
        <h2 style="color:#056">Message A Health Professional</h2>
    </div>

    <?php
        
    $select = "SELECT * FROM doc_tb ";
    $result = $con->query($select);
    ?>

    <div style="overflow:auto">
        <table cellspacing="10" cellpadding="10">
            <tr>
                <!-- Table headers can go here if needed -->
            </tr>
            <?php
            $a = 1;
            while ($rows = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><img src="../upload/<?php echo $rows['image'] ?>" alt="passport" width="90px" style="margin-left:5vh;"></td>
                </tr>
                <tr>
                    <td>Dr. <?php echo $rows['Name']; ?></td>
                </tr>
                <tr>
                    <th>BMDC Registration No</th>
                    <td><?php echo $rows['Reg']; ?></td>
                </tr>
                <tr>
                    <th>Current Clinic/Hospita</th>
                    <td><?php echo $rows['Clinic']; ?></td>
                </tr>
                <tr>
                    <th>Phone No.</th>
                    <td><?php echo $rows['Phone']; ?></td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td><?php echo $rows['D_email']; ?></td>
                </tr>
                <tr>
                    <th>Pecialization</th>
                    <td><?php echo $rows['Specialization']; ?></td>
                </tr>
                <tr>
                    <th>Qualification</th>
                    <td><?php echo $rows['Qualification']; ?></td>
                </tr>
                <tr>
                    <th>Address</th>
                    <td><?php echo $rows['Address']; ?></td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>Currently Available</td>
                </tr>
                <tr>
                    <td>
                        <form action="message.php" method="POST">
                            <input type="hidden" name="id" value="<?php echo $rows['id']; ?>">
                            <button type="submit" onclick="return confirm('Are you sure you want to message this doctor?')" class="reply">Message Me</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            height: 100vh;
            margin: 0;
            font-family: Arial, sans-serif;
        }
        .container {
            text-align: center;
        }
        .contents {
            margin-bottom: 20px;
        }
        table {
            width: 80%;
            margin: 0 auto;
            border-collapse: collapse;
        }
        table, th, td {
            border: none;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
        .reply {
            cursor: pointer;
            background: #056;
            margin: 10px;
            padding: 10px;
            border: 0;
            color: #fff;
        }
        .reply:hover {
            background: green;
        }
        a {
            text-decoration: none;
        }
    </style>
</body>
</html>