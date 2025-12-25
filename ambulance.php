<?php 
session_start();
require 'db_connection.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book an Ambulance</title>
    
</head>
<body>
 
    <div class="container">
        
        <?php
        $select = "SELECT * FROM ambulance_tab";
        $result = $con->query($select);
        ?>
        <table>
            <tr>
            <a href="index.php"><font color="red" size="10vh"> &#8629;</font></a>
            </tr>
          
            <tr style="font-size:2rem">
           

            </tr>
            <thead>
                <tr>
                    <th>S/N</th>
                    <th>Ambulance Name</th>
                    <th>Location</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $a = 1;
                while ($rows = $result->fetch_object()) {
                ?>
                <tr>
                    <td data-label="S/N"><?php echo $a++; ?></td>
                    <td data-label="Ambulance Name"><?php echo $rows->A_name; ?></td>
                    <td data-label="Location"><?php echo $rows->Location; ?></td>
                    <td data-label="Phone"><?php echo $rows->A_phone; ?></td>
                    <td data-label="Email"><?php echo $rows->A_email; ?></td>
                    <td data-label="Status"><?php echo $rows->Status;?></td>
                    <td data-label="Action">
                        <form action="ambulance_booking.php" method="POST">
                            <input type="hidden" name="id" value="<?php echo $rows->id; ?>">
                            <button type="submit" onclick="return confirm('Are you sure you want to book this ambulance?')" class="reply">Book Now</button>
                        </form>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            background-color: #f0f0f0; /* Optional: Add a background color */
            font-family: Arial, sans-serif;
        }
        .container {
            width: 90%;
            max-width: 1000px;
            background-color: #fff;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            overflow-x: auto; /* Enable horizontal scrolling for small screens */
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 0 auto;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: ;
        }
        th {
            background-color: #f2f2f2;
        }
        .reply {
            cursor: pointer;
            background: #056;
            border: none;
            padding: 10px;
            color: #fff;
            width: 100%;
            border-radius: 5px;
        }
        .reply:hover {
            background: #034;
        }
a{
    text-decoration:none;
}
        /* Responsive Table Styling */
        @media (max-width: 768px) {
            table, thead, tbody, th, td, tr {
                display: block;
            }
            th {
                position: absolute;
                top: -9999px;
                left: -9999px;
            }
            tr {
                border: 1px solid #ccc;
                margin-bottom: 10px;
            }
            td {
                border: none;
                border-bottom: 1px solid #eee;
                position: relative;
                padding-left: 50%;
                text-align: right;
            }
            td::before {
                content: attr(data-label);
                position: absolute;
                left: 10px;
                width: 45%;
                padding-right: 10px;
                white-space: nowrap;
                text-align: left;
                font-weight: bold;
            }
            .reply {
                width: auto;
                margin-top: 10px;
            }
        }
    </style>
</body>
</html>