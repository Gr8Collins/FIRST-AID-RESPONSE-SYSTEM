
<?php
session_start();
error_reporting(0);
if (!isset($_SESSION['id'])) {
    header("location:login.php");
}
?>


<center>
<?php
require 'db_connection.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        :root {
            --primary-color: #3498db;
            --secondary-color: #2ecc71;
            --dark-color: #2c3e50;
            --light-color: #ecf0f1;
            --danger-color: #e74c3c;
            --warning-color: #f39c12;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.6;
        }
        
        #log {
            text-align: right;
            padding: 15px 20px;
            background-color: var(--dark-color);
        }
        
        #log a {
            color: white;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 4px;
            background-color: var(--danger-color);
            transition: all 0.3s ease;
        }
        
        #log a:hover {
            background-color: #c0392b;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .dashboard-header {
            text-align: center;
            margin-bottom: 30px;
            color: var(--dark-color);
        }
        
        .dashboard-header h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        
        .menu {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }
        
        #sidebar1 {
            flex: 1;
            min-width: 300px;
            background-color: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: var(--shadow);
        }
        
        #sidebar2 {
            flex: 2;
            min-width: 300px;
            background-color: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: var(--shadow);
            overflow-x: auto;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        #sidebar1 table td, #sidebar1 table th {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        
        #sidebar1 table th {
            color: var(--dark-color);
            font-weight: 600;
        }
        
        #sidebar1 table tr:last-child td {
            border-bottom: none;
        }
        
        #sidebar1 img {
            border-radius: 50%;
            border: 3px solid var(--primary-color);
            display: block;
            margin: 0 auto;
        }
        
        #sidebar1 tr:first-child td {
            text-align: center;
            font-weight: bold;
            font-size: 1.2rem;
            color: var(--dark-color);
        }
        
        #sidebar2 table {
            width: 100%;
            min-width: 800px;
        }
        
        #sidebar2 th {
            background-color: var(--primary-color);
            color: white;
            padding: 12px;
            text-align: left;
        }
        
        #sidebar2 td {
            padding: 10px 12px;
            border-bottom: 1px solid #eee;
        }
        
        #sidebar2 tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        
        #sidebar2 tr:hover {
            background-color: #f1f1f1;
        }
        
        .reply {
            background-color: var(--secondary-color);
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .reply:hover {
            background-color: #27ae60;
        }
        
        @media (max-width: 768px) {
            .menu {
                flex-direction: column;
            }
            
            #sidebar1, #sidebar2 {
                width: 100%;
            }
            
            #sidebar2 {
                overflow-x: auto;
            }
            
            .dashboard-header h1 {
                font-size: 2rem;
            }
        }
        
        /* Responsive table */
        @media (max-width: 600px) {
            #sidebar1 table, #sidebar1 thead, #sidebar1 tbody, #sidebar1 th, #sidebar1 td, #sidebar1 tr {
                display: block;
            }
            
            #sidebar1 thead tr {
                position: absolute;
                top: -9999px;
                left: -9999px;
            }
            
            #sidebar1 tr {
                margin-bottom: 15px;
                border: 1px solid #ddd;
                border-radius: 5px;
                padding: 10px;
            }
            
            #sidebar1 td {
                border: none;
                position: relative;
                padding-left: 50%;
                text-align: right;
            }
            
            #sidebar1 td:before {
                content: attr(data-label);
                position: absolute;
                left: 10px;
                width: 45%;
                padding-right: 10px;
                font-weight: bold;
                text-align: left;
            }
            
            #sidebar1 tr:first-child td {
                text-align: center;
                padding-left: 10px;
            }
            
            #sidebar1 tr:first-child td:before {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div id="log"><a href="logout.php">Logout</a></div>
    
    <div class="container">
        <div class="dashboard-header">
            <h1>Doctor Dashboard</h1>
            <p>Welcome back, Dr. <?php echo $_SESSION['Name']; ?></p>
        </div>

        <?php
       
        
        $select = "SELECT * FROM doc_tb WHERE D_email = '" . $_SESSION['D_email'] . "'";
        $result = $con->query($select);
        ?>
        <div class="menu">
            <div id="sidebar1">
                <table>
                    <?php
                    $a = $rows = mysqli_fetch_assoc($result);
                    ?>
                    <tr>
                        <td><img src="../upload/<?php echo $rows['image']; ?>" alt="passport" width="150px"></td>
                    </tr>
                    <tr>
                        <td colspan="2">Dr. <?php echo $_SESSION['Name']; ?></td>
                    </tr>
                    <tr>
                        <th data-label="Phone">Phone</th>
                        <td><?php echo $rows['Phone']; ?></td>
                    </tr>
                    <tr>
                        <th data-label="Email">Email</th>
                        <td><?php echo $rows['D_email']; ?></td>
                    </tr>
                    <tr>
                        <th data-label="Reg.No">BMDC Registration</th>
                        <td><?php echo $rows['Reg']; ?></td>
                    </tr>
                    <tr>
                        <th data-label="Clinic">Clinic</th>
                        <td><?php echo $rows['Clinic']; ?></td>
                    </tr>
                    <tr>
                        <th data-label="Clinic">Qualification</th>
                        <td><?php echo $rows['Qualification']; ?></td>
                    </tr>
                    <tr>
                        <th data-label="Clinic">Date Of Birth</th>
                        <td><?php echo $rows['DOB']; ?></td>
                    </tr>
                    <tr>
                        <th data-label="Clinic">Specialization</th>
                        <td><?php echo $rows['Specialization']; ?></td>
                    </tr>
                    <tr>
                        <th data-label="Clinic">Address</th>
                        <td><?php echo $rows['Address']; ?></td>
                    </tr>
                </table>
            </div>
            <div id="sidebar2">
                <h2>Patient Messages</h2>
                <table>
                    <?php
                    $selectx = "SELECT * FROM msg_tab WHERE D_email = '" . $_SESSION['D_email'] . "'";
                    $sql = $con->query($selectx);
                    ?>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Address</th>
                            <th>Message</th>
                            <th>Response</th>
                            <th>Date Sent</th>
                            <th>Status</th>
                            <th>Date Replied</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        while ($rowx = $sql->fetch_object()) {
                        ?>
                            <tr>
                                <td data-label="Name"><?php echo $rowx->Name; ?></td>
                                <td data-label="Phone"><?php echo $rowx->Phone; ?></td>
                                <td data-label="Email"><?php echo $rowx->Email; ?></td>
                                <td data-label="Address"><?php echo $rowx->Address; ?></td>
                                <td data-label="Message"><?php echo substr($rowx->Message, 0, 30) . (strlen($rowx->Message) > 30 ? '...' : ''); ?></td>
                                <td data-label="Response"><?php echo substr($rowx->Reply, 0, 30) . (strlen($rowx->Reply) > 30 ? '...' : ''); ?></td>
                                <td data-label="Date Sent"><?php echo $rowx->Date_sent; ?></td>
                                <td data-label="Status"><span style="color: <?php echo $rowx->Status == 'Replied' ? 'var(--secondary-color)' : 'var(--warning-color)'; ?>"><?php echo $rowx->Status; ?></span></td>
                                <td data-label="Date Replied"><?php echo $rowx->Date_replied; ?></td>
                                <td data-label="Action">
                                    <form action="doctor_replymsg.php" method="POST">
                                        <input type="hidden" name="id" value="<?php echo $rowx->id; ?>">
                                        <button type="submit" onclick="return confirm('Are you sure You Want To Respond?')" class="reply">Reply</button>
                                    </form>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>