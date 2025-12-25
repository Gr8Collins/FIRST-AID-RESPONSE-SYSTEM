<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'db_connection.php';

if(isset($_POST['submit'])) {
    $errors = array();
    
    // Check if file was uploaded
    if(isset($_FILES['image'])) {
        $file_name = $_FILES['image']['name'];
        $file_size = $_FILES['image']['size'];
        $file_tmp = $_FILES['image']['tmp_name'];
        $file_type = $_FILES['image']['type'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        $extensions = array("jpeg", "jpg", "png");

        if(!in_array($file_ext, $extensions)) {
            $errors[] = "Extension not allowed, please choose a JPEG or PNG file.";
        }

        if($file_size > 2097152) { // 2MB max
            $errors[] = 'File size must be 2MB or less';
        }
    } else {
        $errors[] = "Passport photo is required";
    }

    // Get form data
    $Name = $_POST['Name'] ?? '';
    $Phone = $_POST['Phone'] ?? '';
    $D_email = $_POST['D_email'] ?? '';
    $Reg = $_POST['Reg'] ?? '';
    $Clinic = $_POST['Clinic'] ?? '';
    $Password = $_POST['Password'] ?? '';
    $D_id = rand(1000, 10000);
    $Gender = $_POST['Gender'] ?? '';
    $Qualification = $_POST['Qualification'] ?? '';
    $DOB = $_POST['DOB'] ?? '';
    $Specialization = $_POST['Specialization'] ?? '';
    $Address = $_POST['Address'] ?? '';

    // Validate required fields
    if(empty($Name)) $errors[] = "Full name is required";
    if(empty($Phone) || strlen($Phone) != 11) $errors[] = "Valid 11-digit phone number is required";
    if(empty($Gender)) $errors[] = "Gender is required";
    if(empty($D_email) || !filter_var($D_email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required";
    if(empty($Qualification)) $errors[] = "Qualification is required";
    if(empty($DOB)) $errors[] = "Date of birth is required";
    if(empty($Reg)) $errors[] = "Registration number is required";
    if(empty($Clinic)) $errors[] = "Clinic/hospital name is required";
    if(empty($Password) || strlen($Password) < 4) $errors[] = "Password must be at least 4 characters";
    if(empty($Specialization)) $errors[] = "Specialization is required";
    if(empty($Address)) $errors[] = "Address is required";

    if(empty($errors)) {
        // Check for duplicate phone number
        $check_phone = $con->prepare("SELECT D_id FROM doc_tb WHERE Phone = ?");
        $check_phone->bind_param("s", $Phone);
        $check_phone->execute();
        $check_phone->store_result();
        
        if($check_phone->num_rows > 0) {
            $errors[] = "Phone number already registered";
        }
        $check_phone->close();
        
        // Check for duplicate email
        $check_email = $con->prepare("SELECT D_id FROM doc_tb WHERE D_email = ?");
        $check_email->bind_param("s", $D_email);
        $check_email->execute();
        $check_email->store_result();
        
        if($check_email->num_rows > 0) {
            $errors[] = "Email address already registered";
        }
        $check_email->close();
    }

    if(empty($errors)) {
        // Generate unique filename
        $new_filename = "doc_" . $D_id . "_" . time() . "." . $file_ext;

        // Prepare SQL statement
        $stmt = $con->prepare("INSERT INTO doc_tb (D_id, image, Name, Phone, Gender, D_email, Qualification, DOB, Specialization, Address, Reg, Clinic, Password) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        $stmt->bind_param("sssssssssssss", $D_id, $new_filename, $Name, $Phone, $Gender, $D_email, $Qualification, $DOB, $Specialization, $Address, $Reg, $Clinic, $Password);

        if($stmt->execute()) {
            // Create upload directory if it doesn't exist
            if(!is_dir("../upload/")) {
                mkdir("../upload/", 0755, true);
            }
            
            // Move uploaded file
            if(move_uploaded_file($file_tmp, "../upload/".$new_filename)) {
                header("Location: reg.php?success=Registration Successful");
                exit();
            } else {
                $errors[] = "Failed to upload image";
            }
        } else {
            $errors[] = "Database error: " . $con->error;
        }
        $stmt->close();
    }

    // If there were errors, redirect back with error messages
    if(!empty($errors)) {
        header("Location: reg.php?fail=" . urlencode(implode(", ", $errors)));
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Registration</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f5f5;
            line-height: 1.6;
            padding: 20px;
        }
        
        .container {
            max-width: 100%;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            padding: 20px;
            overflow: hidden;
        }
        
        .back-button {
            display: inline-block;
            margin-bottom: 20px;
            color: #e74c3c;
            text-decoration: none;
            font-size: 1.2rem;
            font-weight: bold;
        }
        
        h1 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 30px;
            font-size: 1.8rem;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c3e50;
        }
        
        input[type="text"],
        input[type="number"],
        input[type="email"],
        input[type="date"],
        input[type="password"],
        input[type="file"],
        select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            transition: border 0.3s;
        }
        
        input:focus {
            border-color: #3498db;
            outline: none;
        }
        
        .radio-group {
            display: flex;
            gap: 15px;
            margin-top: 10px;
        }
        
        .radio-group label {
            display: flex;
            align-items: center;
            gap: 5px;
            font-weight: normal;
            cursor: pointer;
        }
        
        .radio-group input[type="radio"] {
            width: auto;
        }
        
        button {
            background-color: #3498db;
            color: white;
            border: none;
            padding: 15px;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            width: 100%;
            transition: background-color 0.3s;
        }
        
        button:hover {
            background-color: #2980b9;
        }
        
        .notification {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            text-align: center;
            font-weight: bold;
            position: relative;
            opacity: 1;
            transition: opacity 0.5s ease-out;
        }
        
        .notification.fade-out {
            opacity: 0;
        }
        
        .success {
            background-color: #d4edda;
            color: #155724;
        }
        
        .error {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        .field-error {
            color: #e74c3c;
            font-size: 0.9rem;
            margin-top: 5px;
        }
        
        /* Tablet Styles */
        @media (min-width: 600px) {
            .container {
                padding: 30px;
            }
            
            .form-row {
                display: flex;
                gap: 20px;
            }
            
            .form-row .form-group {
                flex: 1;
            }
        }
        
        /* Desktop Styles */
        @media (min-width: 900px) {
            .container {
                max-width: 800px;
                margin: 30px auto;
            }
            
            h1 {
                font-size: 2.2rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="index.php" class="back-button">← Back to Home</a>
        
        <?php if (isset($_GET['success'])) : ?>
            <div class="notification success" id="success-notification">
                <?php echo htmlspecialchars($_GET['success']); ?>
            </div>
            <script>
                setTimeout(function() {
                    document.getElementById('success-notification').classList.add('fade-out');
                    setTimeout(function() {
                        window.location.href = 'login.php';
                    }, 500);
                }, 2000);
            </script>
        <?php elseif (isset($_GET['fail'])) : ?>
            <div class="notification error" id="error-notification">
                <?php echo htmlspecialchars($_GET['fail']); ?>
            </div>
            <script>
                setTimeout(function() {
                    document.getElementById('error-notification').classList.add('fade-out');
                }, 5000); // Disappears after 5 seconds
            </script>
        <?php endif; ?>
        
        <h1>Health Professional Registration</h1>
        
        <form name="myform" method="POST" onsubmit="return validateForm()" enctype="multipart/form-data">
            <div class="form-group">
                <label for="image">Passport Photo *</label>
                <input type="file" id="image" name="image" >
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="Name">Full Name *</label>
                    <input type="text" id="Name" name="Name" placeholder="Enter your full name" >
                </div>
                
                <div class="form-group">
                    <label for="Phone">Phone Number *</label>
                    <input type="number" id="Phone" name="Phone" placeholder="11-digit phone number" maxlength="11"
                        oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" >
                </div>
                
                <div class="form-group">
                    <label>Gender *</label>
                    <div class="radio-group">
                        <label><input type="radio" name="Gender" value="Male" > Male</label>
                        <label><input type="radio" name="Gender" value="Female"> Female</label>
                        <label><input type="radio" name="Gender" value="Other"> Other</label>
                    </div>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="D_email">Email Address *</label>
                    <input type="email" id="D_email" name="D_email" placeholder="Enter your email" >
                </div>
                
                <div class="form-group">
                    <label for="Qualification">Qualification *</label>
                    <input type="text" id="Qualification" name="Qualification" placeholder="Your qualifications" >
                </div>
                
                <div class="form-group">
                    <label for="Specialization">Specialization *</label>
                    <input type="text" id="Specialization" name="Specialization" >
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="DOB">Date of Birth *</label>
                    <input type="date" id="DOB" name="DOB" >
                </div>
                
                <div class="form-group">
                    <label for="Reg">BMDC Registration *</label>
                    <input type="text" id="Reg" name="Reg" placeholder="Registration number" >
                </div>

                <div class="form-group">
                    <label for="Address">Address *</label>
                    <input type="text" id="Address" name="Address" >
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="Clinic">Hospital/Clinic Name *</label>
                    <input type="text" id="Clinic" name="Clinic" placeholder="Where you practice" >
                </div>
                
                <div class="form-group">
                    <label for="Password">Password *</label>
                    <input type="password" id="Password" name="Password" placeholder="At least 4 characters" >
                </div>
            </div>
            
            <div class="form-group">
                <button type="submit" name="submit">Complete Registration</button>
            </div>
        </form>
    </div>

    <script>
        function validateForm() {
            // Clear previous errors
            document.querySelectorAll('.field-error').forEach(el => el.remove());
            document.querySelectorAll('input').forEach(input => {
                input.style.borderColor = '#ddd';
            });
            
            let isValid = true;
            
            // Validate required fields
            const requiredFields = [
                'Name', 'Phone', 'D_email', 'Qualification', 'DOB',
                'Reg', 'Clinic', 'Password', 'Specialization', 'Address'
            ];
            
            requiredFields.forEach(fieldId => {
                const field = document.querySelector(`[name="${fieldId}"]`);
                if (!field.value.trim()) {
                    showError(fieldId, 'This field is required');
                    isValid = false;
                }
            });
            
            // Validate phone number
            const phone = document.querySelector('[name="Phone"]');
            if (phone.value.length !== 11) {
                showError('Phone', 'Phone number must be 11 digits');
                isValid = false;
            }
            
            // Validate password
            const password = document.querySelector('[name="Password"]');
            if (password.value.length < 4) {
                showError('Password', 'Password must be at least 4 characters');
                isValid = false;
            }
            
            // Validate gender
            const genderSelected = document.querySelector('input[name="Gender"]:checked');
            if (!genderSelected) {
                showError('Gender', 'Please select your gender');
                isValid = false;
            }
            
            return isValid;
        }
        
        function showError(fieldId, message) {
            const field = document.querySelector(`[name="${fieldId}"]`);
            if (field) {
                field.style.borderColor = '#e74c3c';
                
                const errorDiv = document.createElement('div');
                errorDiv.className = 'field-error';
                errorDiv.textContent = message;
                
                if (fieldId === 'Gender') {
                    document.querySelector('.radio-group').after(errorDiv);
                } else {
                    field.after(errorDiv);
                }
            }
        }

        // Auto-hide any notifications after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const notifications = document.querySelectorAll('.notification');
            notifications.forEach(notification => {
                setTimeout(function() {
                    notification.classList.add('fade-out');
                }, 5000); // 5 seconds
            });
        });
    </script>
</body>
</html>