<?php 
session_start();
require 'db_connection.php';

// Redirect if already logged in
if(isset($_SESSION['user_id'])) {
    header("Location: user_dashboard.php");
    exit();
}

// Generate CSRF token if not exists
if(!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Dashboard</title>
   
</head>

<body>
    <div class="container">
        <a href="index.php" class="back-button">← Back to Home</a>
    </div>

    <?php if (isset($_GET['action'])) { ?>
        <div id="notification" class="error">
            <?php echo htmlspecialchars($_GET['action']); ?>
        </div>
    <?php } ?>

    <?php if (isset($_GET['error'])) { ?>
        <div id="notification" class="error">
            <?php echo htmlspecialchars($_GET['error']); ?>
        </div>
    <?php } ?>

    <?php if (isset($_GET['success'])) { ?>
        <div id="notification" class="success">
            <?php echo htmlspecialchars($_GET['success']); ?>
        </div>
    <?php } ?>

    <?php if (isset($_GET['failed'])) { ?>
        <div id="notification" class="error">
            <?php echo htmlspecialchars($_GET['failed']); ?>
        </div>
    <?php } ?>

    <script>
        // Hide the notification after 3 seconds (3000 milliseconds)
        setTimeout(function() {
            var notifications = document.querySelectorAll('#notification');
            notifications.forEach(function(notification) {
                notification.style.display = 'none';
            });
        }, 3000);
    </script>

    <form action="user_loginaction.php" class="form" method="POST">
        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
        
        <div class="form-input">
            <label for="email">Email:</label>
            <input type="email" id="email" placeholder="Enter Email Address" name="Email" required 
                   value="<?php echo isset($_COOKIE['remember_email']) ? htmlspecialchars($_COOKIE['remember_email']) : ''; ?>">
        </div>
        <div class="form-input">
            <label for="password">Password:</label>
            <input type="password" id="password" placeholder="Enter Password" name="Password" required>
        </div>
        <div class="form-input">
            <label>
                <input type="checkbox" name="remember_me"> Remember me
            </label>
        </div>
        <div class="button-group">
            <button class="buton" name="submit" type="submit">Login</button>
            <button class="buton2"><a href="user_register.php">Register</a></button>
        </div>
        <div style="text-align: center; margin-top: 15px;">
            <a href="forgot_password.php">Forgot Password?</a>
        </div>
    </form>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background-color: #f5f5f5;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .container {
            width: 100%;
            padding: 15px;
            background-color: #333;
        }

        .back-button {
            color: white;
            text-decoration: none;
            font-size: 16px;
            padding: 8px 12px;
            border-radius: 4px;
            transition: background-color 0.3s;
        }

        .back-button:hover {
            background-color: #555;
        }

        #notification {
            margin: 20px auto;
            padding: 15px;
            text-align: center;
            color: white;
            width: 90%;
            max-width: 500px;
            border-radius: 4px;
            font-weight: bold;
        }

        .error {
            background-color: #f44336;
        }

        .success {
            background-color: #4CAF50;
        }

        .form {
            background-color: white;
            width: 90%;
            max-width: 500px;
            margin: 30px auto;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .form-input {
            margin-bottom: 20px;
        }

        .form-input label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #333;
        }

        .form-input input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
        }

        .form-input input:focus {
            border-color: #555;
            outline: none;
        }

        button {
            border: none;
            padding: 12px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s;
            width: 100%;
            margin-bottom: 10px;
        }

        .buton {
            background-color: #333;
            color: white;
        }

        .buton:hover {
            background-color: #555;
        }

        .buton2 {
            background-color: #4CAF50;
            color: white;
        }

        .buton2:hover {
            background-color: #45a049;
        }

        .buton2 a {
            color: white;
            text-decoration: none;
            display: block;
        }

        @media (min-width: 768px) {
            .form {
                padding: 40px;
            }
            
            .button-group {
                display: flex;
                gap: 10px;
            }
            
            button {
                width: auto;
                flex: 1;
                margin-bottom: 0;
            }
        }
    </style>
</body>

</html>