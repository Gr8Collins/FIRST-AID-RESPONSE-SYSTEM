<?php
  session_start();
error_reporting (0);
  require 'db_connection.php';
 
	
   if(isset($_FILES['image'])){
      $errors= array();
      $file_name = $_FILES['image']['name'];
      $file_size =$_FILES['image']['size'];
      $file_tmp =$_FILES['image']['tmp_name'];
      $file_type=$_FILES['image']['type'];
      $file_ext=strtolower(end(explode('.',$_FILES['image']['name'])));

      	$path = $new;
       
			$Name =  @$_POST['Name'];
			$Phone =@$_POST['Phone'];
			$Email =@$_POST['Email'];
            $Reg= @$_POST['Reg'];
            $Clinic = @$_POST['Clinic'];
            $Password = @$_POST['Password'];
			$Did = rand(1000,100);
     

$gen = rand();
$hash = hash('sha256', $gen);
$new = "F_aid " . $Did . $hash . ".png";

      
      $extensions= array("jpeg","jpg","png","pdf","doc");
      
      if(in_array($file_ext,$extensions)=== false){
         $errors[]="extension not allowed, please choose a JPEG or PNG, PDF, O file.";
      }
      
      if($file_size > 209715200){
         $errors[]='File size must be excately 200 MB';
      }
      
      if(empty($errors)==true){
   $con->query("INSERT INTO `doc_tb` VALUES('','$new','$Name','$Phone','$Email','$Reg', '$Clinic','$Password','$Did')") or die(mysqli_error($con));
         move_uploaded_file($file_tmp,"../upload/".$new);
         header("location:reg.php?success=Registration Successfully");
      }else{
        header("location:reg.php?fail=Registration Failed ");
      }
   }
?>