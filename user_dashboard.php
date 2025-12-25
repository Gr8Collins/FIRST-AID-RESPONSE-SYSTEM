<?php
    session_start();
    require 'db_connection.php';
    error_reporting(0);

    if (!isset($_SESSION['id'])) {
        header("location:user_login.php");
    }
      
    $select = "SELECT * FROM user_table WHERE Email = '" . $_SESSION['Email'] . "'";
    $result = $con->query($select);
    $rows = $result->fetch_object();

    $Email = $_SESSION['Email'];
    $selectx = "SELECT * FROM msg_tab WHERE Email='$Email ' order by Date_sent ASC";
    $resultx = $con->query($selectx);

    $D_email = $_SESSION['D_email'];
    $selectxx = "SELECT * FROM doc_tb WHERE D_email='$D_email'";
    $rowxxx = $result->fetch_object();

    echo $rowxxx->D_email;
    ?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User's Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #4361ee;
            --secondary-color: #3f37c9;
            --accent-color: #4895ef;
            --light-color: #f8f9fa;
            --dark-color: #212529;
            --success-color: #4cc9f0;
            --warning-color: #f72585;
            --sidebar-width: 280px;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f7fa;
            color: var(--dark-color);
            line-height: 1.6;
        }
        
        .dashboard-container {
            display: flex;
            min-height: 100vh;
            flex-direction: column;
        }
        
        .sidebar {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 20px;
            width: 100%;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            z-index: 1000;
            transform: translateX(-100%);
            transition: transform 0.3s ease;
            display: flex;
            flex-direction: column;
        }
        
        .sidebar.active {
            transform: translateX(0);
        }
        
        .sidebar-header {
            display: flex;
            align-items: center;
            padding: 20px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 30px;
        }
        
        .user-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 15px;
            border: 3px solid rgba(255, 255, 255, 0.2);
        }
        
        .user-info h3 {
            font-size: 1.2rem;
            margin-bottom: 5px;
        }
        
        .user-info p {
            font-size: 0.8rem;
            opacity: 0.8;
        }
        
        .menu-item {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            margin-bottom: 5px;
            border-radius: 5px;
            color: white;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .menu-item:hover, .menu-item.active {
            background-color: rgba(255, 255, 255, 0.1);
            transform: translateX(5px);
        }
        
        .menu-item i {
            margin-right: 10px;
            font-size: 1.1rem;
        }
        
        .main-content {
            flex: 1;
            padding: 20px;
            margin-left: 0;
            transition: margin-left 0.3s ease;
        }
        
        .main-content.active {
            margin-left: var(--sidebar-width);
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 20px;
            background-color: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
            border-radius: 8px;
        }
        
        .menu-toggle {
            background: none;
            border: none;
            font-size: 1.5rem;
            color: var(--primary-color);
            cursor: pointer;
        }
        
        .page-title {
            font-size: 1.5rem;
            color: var(--dark-color);
            font-weight: 600;
        }
        
        .card {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            padding: 25px;
            margin-bottom: 30px;
        }
        
        .card-title {
            font-size: 1.2rem;
            margin-bottom: 20px;
            color: var(--primary-color);
            font-weight: 600;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        
        th {
            background-color: var(--primary-color);
            color: white;
        }
        
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        tr:hover {
            background-color: #f1f1f1;
        }
        a{
            text-decoration:none;
            color:#fff;
        }
        
        .btn {
            display: inline-block;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 0.9rem;
            margin-right: 10px;
            margin-bottom: 10px;
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            color: white;
        }
        
        .btn-primary:hover {
            background-color: var(--secondary-color);
            transform: translateY(-2px);
        }
        
        .btn-danger {
            background-color: var(--warning-color);
            color: white;
        }
        
        .btn-danger:hover {
            background-color: #d91a6b;
            transform: translateY(-2px);
        }
        
        .btn-logout {
            background-color: #6c757d;
            color: white;
        }
        
        .btn-logout:hover {
            background-color: #5a6268;
            transform: translateY(-2px);
        }
        
        .btn-group {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin: 20px 0;
        }
        
        .emergency-chatbot {
            background-color: var(--warning-color);
            color: white;
            padding: 15px;
            border-radius: 8px;
            margin-top: 30px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .emergency-chatbot:hover {
            background-color: #d91a6b;
            transform: translateY(-3px);
        }
        
        .emergency-chatbot i {
            font-size: 1.5rem;
            margin-bottom: 10px;
        }
        
        .sidebar-footer {
            margin-top: auto;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        /* Password toggle styles */
        .password-input {
            outline: none;
            cursor: default;
            color: inherit;
            font-family: inherit;
            border: none;
            background: transparent;
            width: 100px;
        }
        
        .password-input:focus {
            box-shadow: none;
        }
        
        .password-toggle-btn {
            padding: 5px 10px;
            font-size: 0.8rem;
            margin-left: 10px;
        }
        
        @media (min-width: 992px) {
            .dashboard-container {
                flex-direction: row;
            }
            
            .sidebar {
                width: var(--sidebar-width);
                transform: translateX(0);
                position: relative;
            }
            
            .main-content {
                margin-left: var(--sidebar-width);
                padding: 30px;
            }
            
            .main-content.active {
                margin-left: var(--sidebar-width);
            }
            
            .menu-toggle {
                display: none;
            }
        }
        
        /* Responsive table */
        @media (max-width: 768px) {
            table {
                display: block;
                overflow-x: auto;
                white-space: nowrap;
            }
            
            .btn-group {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
                margin-right: 0;
            }
        }
        
        /* Animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .card {
            animation: fadeIn 0.5s ease forwards;
        }
        
        .card:nth-child(2) {
            animation-delay: 0.1s;
        }
        
        .card:nth-child(3) {
            animation-delay: 0.2s;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <div class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <img src="img/user.png" alt="User" class="user-avatar">
                <div class="user-info">
                    <h3>Welcome <?php echo $rows->Name; 
                    ?></h3>

                    
                </div>
            </div>
            
            <a href="index.php" class="menu-item active">
                <i class="fas fa-home"></i> Home
            </a>
            
            <a href="chat.php" class="menu-item">
                <i class="fas fa-comment-medical"></i> Contact Doctor
            </a>
            
            <a href="response.php" class="menu-item">
                <i class="fas fa-ambulance"></i> Quick Response Search
            </a>
            
            <div class="emergency-chatbot" >
                
                <i class="fas fa-robot"></i>
                <div><a href="chatbot.php">Emergency Chatbot</a></div>
                
            </div>
            
            <!-- Logout Button in Sidebar Footer -->
            <div class="sidebar-footer">
                <a href="user_logout.php" class="menu-item btn-logout">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="main-content" id="main-content">
            <div class="header">
                <button class="menu-toggle" id="menu-toggle">
                    <i class="fas fa-bars"></i>
                </button>
                <h1 class="page-title">Patient Dashboard</h1>
                <div></div> <!-- Empty div for alignment -->
            </div>
             <!-- Messages Card -->
             <div class="card">
                <h2 class="card-title">Your Messages</h2>
                <?php if ($resultx->num_rows > 0): ?>
                    <div style="overflow-x: auto;">
                        <table>
                            <thead>
                                <tr>
                                    <th>S/N</th>
                                    <th>Your Message</th>
                                    <th>Doctor's Response</th>
                                    <th>Message Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $a = 1; while ($rowx = $resultx->fetch_object()): ?>
                                    <tr>
                                        <td><?php echo $a++; ?></td>
                                        <td><?php echo $rowx->Message; ?></td>
                                        <td><?php echo $rowx->Reply; ?></td>
                                        <td><?php echo $rowx->Status; ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>

                      
                         
                    </div>
                <?php else: ?>
                    <p>No messages found. Start a conversation with a health professional.</p>
                <?php endif; ?>
            </div>
            
            <!-- User Details Card -->
            <div class="card">
                <h2 class="card-title">Your Profile Information</h2>
                <table>
                    <tr>
                        <th>Name:</th>
                        <td><?php echo $rows->Name; ?></td>
                    </tr>
                    <tr>
                        <th>Phone:</th>
                        <td><?php echo $rows->Phone; ?></td>
                    </tr>
                    <tr>
                        <th>Email:</th>
                        <td><?php echo $rows->Email; ?></td>
                    </tr>
                    <tr>
                        <th>Password:</th>
                        <td>
                            <input type="password" id="passwordField" value="<?php echo $rows->Password; ?>" readonly class="password-input">
                            <button type="button" id="togglePassword" class="btn btn-primary password-toggle-btn">
                                <i class="fas fa-eye"></i> Show
                            </button>
                        </td>
                    </tr>
                </table>
                
                <!-- <div class="btn-group">
                    <a href="chat.php" class="btn btn-primary">
                        <i class="fas fa-comment-medical"></i> Contact Health Professional
                    </a>
                    <a href="response.php" class="btn btn-danger">
                        <i class="fas fa-ambulance"></i> Book Emergency Response
                    </a>
                </div> -->
            </div>
            
        </div>
    </div>
    
    <script>
        // Toggle sidebar on mobile
        document.getElementById('menu-toggle').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('active');
            document.getElementById('main-content').classList.toggle('active');
        });
        
        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebar');
            const menuToggle = document.getElementById('menu-toggle');
            
            if (window.innerWidth < 992 && 
                !sidebar.contains(event.target) && 
                event.target !== menuToggle && 
                !menuToggle.contains(event.target)) {
                sidebar.classList.remove('active');
                document.getElementById('main-content').classList.remove('active');
            }
        });

        // Toggle password visibility
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordField = document.getElementById('passwordField');
            const icon = this.querySelector('i');
            
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
                this.innerHTML = '<i class="fas fa-eye-slash"></i> Hide';
            } else {
                passwordField.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
                this.innerHTML = '<i class="fas fa-eye"></i> Show';
            }
        });
    </script>
</body>
</html>