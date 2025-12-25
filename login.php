<?php 
session_start();
$con = new mysqli("localhost", "root", "", "firstaid_db");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Dashboard</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }
        
        body {
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
        }
        
        .container {
            width: 100%;
            padding: 20px;
        }
        
        .back-button {
            display: inline-block;
            padding: 8px 15px;
            background-color: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        
        .back-button:hover {
            background-color: #45a049;
        }
        
        .alert {
            margin: 20px auto;
            padding: 15px;
            text-align: center;
            max-width: 400px;
            width: 90%;
            border-radius: 4px;
        }
        
        .alert-error {
            color: #721c24;
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
        }
        
        .alert-info {
            color: #0c5460;
            background-color: #d1ecf1;
            border: 1px solid #bee5eb;
        }
        
        h2 {
            text-align: center;
            color: #333;
            margin: 20px 0;
        }
        
        .form {
            max-width: 400px;
            width: 90%;
            margin: 0 auto;
            padding: 20px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        
        .form-input {
            margin-bottom: 15px;
        }
        
        .form-input label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }
        
        .form-input input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
        }
        
        .buton, .buton2 {
            display: inline-block;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            text-align: center;
            text-decoration: none;
            margin-top: 10px;
        }
        
        .buton {
            background-color: #4CAF50;
            color: white;
            width: 100%;
        }
        
        .buton:hover {
            background-color: #45a049;
        }
        
        .buton2 {
            background-color: #f44336;
            color: white;
            width: 100%;
        }
        
        .buton2:hover {
            background-color: #d32f2f;
        }
        
        .buton2 a {
            color: white;
            text-decoration: none;
        }
        
        /* Responsive adjustments */
        @media (min-width: 600px) {
            .form {
                width: 400px;
            }
            
            .buton, .buton2 {
                width: auto;
            }
            
            .buton {
                margin-right: 10px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <a href="index.php" class="back-button">← Back to Home</a>
    </div>
    
    <?php if (isset($_GET['error'])) { ?>
        <div class="alert alert-error">
            <?php echo htmlspecialchars($_GET['error']); ?>
        </div>
    <?php } ?>
    
    <?php if (isset($_GET['action'])) { ?>
        <div class="alert alert-info">
            <?php echo htmlspecialchars($_GET['failed']); ?>
        </div>
    <?php } ?>
    
    <h2>Doctor's Login Page</h2>
    
    <form action="loginaction.php" class="form" method="POST">
        <div class="form-input">
            <label for="D_email">Email:</label>
            <input type="email" id="D_email" placeholder="Enter Email Address" name="D_email" required>
        </div>
        
        <div class="form-input">
            <label for="Password">Password:</label>
            <input type="password" id="Password" placeholder="Enter Password" name="Password" required>
        </div>
        
        <div>
            <button class="buton" name="submit" type="submit">Login</button>
            <button class="buton2"><a href="reg.php">Don't Have Account? Register</a></button>
        </div>
    </form>
</body>

</html>