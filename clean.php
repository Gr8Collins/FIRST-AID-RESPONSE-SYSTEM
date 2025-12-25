<?php

function clean($data){
    $con = new mysqli("localhost", "root", "", "laravest_database"); 
    $data = trim($data);
    $data = stripcslashes($data);
    $data = htmlspecialchars($data);
    $data = mysqli_real_escape_string($con,$data);
    return $data;
}
