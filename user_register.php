<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }
        
        body {
            margin: 0;
            padding: 20px;
            background-color: #f5f5f5;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .back-button {
            display: inline-block;
            padding: 8px 16px;
            background-color: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        
        .back-button:hover {
            background-color: #45a049;
        }
        
        .form {
            max-width: 600px;
            margin: 0 auto;
            background-color: white;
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
        }
        
        .form-input input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
        }
        
        .buton, .buton2 {
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s;
        }
        
        .buton {
            background-color: #4CAF50;
            color: white;
        }
        
        .buton:hover {
            background-color: #45a049;
        }
        
        .buton2 {
            background-color: #2196F3;
            margin-left: 15px;
        }
        
        .buton2:hover {
            background-color: #0b7dda;
        }
        
        .buton2 a {
            color: white;
            text-decoration: none;
        }
        
        .form-title {
            text-align: center;
            font-size: 24px;
            margin-bottom: 30px;
            color: #333;
        }
        
        .message {
            text-align: center;
            font-size: 1.5rem;
            margin-bottom: 5vh;
        }
        
        .success {
            color: green;
        }
        
        .fail {
            color: red;
        }
        
        @media (max-width: 768px) {
            .form {
                padding: 20px;
            }
            
            .button-group {
                display: flex;
                flex-direction: column;
            }
            
            .buton2 {
                margin-left: 0;
                margin-top: 10px;
            }
        }
        
        @media (max-width: 480px) {
            .form {
                padding: 15px;
            }
            
            .form-input input {
                padding: 8px;
                font-size: 14px;
            }
            
            .buton, .buton2 {
                padding: 8px 16px;
                font-size: 14px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <a href="index.php" class="back-button">← Back to Home</a>
    </div>
    
    <?php if(isset($_GET['success'])): ?>
        <div class="message success"><?php echo $_GET['success']; ?></div>
    <?php elseif(isset($_GET['fail'])): ?>
        <div class="message fail"><?php echo $_GET['fail']; ?></div>
    <?php endif; ?>
    
    <form name="myform" class="form" action="regaction.php" method="POST" onsubmit="return validateForm()">
        <h2 class="form-title">Users Register Here</h2>
        
        <div class="form-input">
            <label for="Name">Name:</label>
            <input type="text" id="Name" placeholder="Enter Full Name" name="Name">
        </div>
     
        <div class="form-input">
            <label for="Phone">Phone:</label>
            <input type="number" id="Phone" placeholder="Enter Phone Number" name="Phone" maxlength="11">
        </div>
        
        <div class="form-input">
            <label for="Email">Email:</label>
            <input type="email" id="Email" placeholder="Enter Email Address" name="Email">
        </div>
        
        <div class="form-input">
            <label for="Password">Password:</label>
            <input type="password" id="Password" placeholder="Enter Password" name="Password">
        </div>

        <div class="button-group">
            <button class="buton" name="submit" type="submit">Sign Up</button>
            <button class="buton2" type="button" onclick="window.location.href='user_login.php'">Already Have an Account? Login</button>
        </div>
    </form>

    <script>
        function validateForm() {
            var Name = document.myform.Name.value;
            var Password = document.myform.Password.value;
            var Phone = document.myform.Phone.value;
            var Email = document.myform.Email.value;
            
            if(Name == null || Name == ""){
                alert("Name can't be empty");
                return false;
            }
            
            if(Phone.length < 11){
                alert("Phone Number Must Be 11 Digits");
                return false;
            }
            
            if(Phone.length > 11){
                alert("Phone Number Must Not Be More Than 11 Digits");
                return false;
            }

            if(Email == null || Email == ""){
                alert("Email Can't be empty");
                return false;
            }

            if(Password == null || Password == ""){
                alert("Password Can't Be Empty");
                return false;
            }
            else if(Password.length < 4){
                alert("Password must be at least 4 characters");
                return false;
            }

            return true;
        }
    </script>
</body>
</html>