<?php
require 'db_connection.php';

if (!$con) {
    die("Server connection failed");
}
$tb = "Create table if not exists doc_tb(id int(20)not null auto_increment primary key,image varchar(100)not null,
Name varchar(100)not null, Phone varchar(16)not null, Gender varchar(16)not null,
 D_email varchar(50)not null, Qualification varchar(16)not null,DOB varchar(16)not null,Specialization varchar(16)not null,Address varchar(16)not null,Reg varchar(100)not null,Clinic varchar(100)not null, Password varchar(100)not null,D_id varchar(100)not null)ENGINE=InnoDB;";
$menu = $con->query($tb);
if ($menu) {
    echo "Table Created";
} else {
    echo "Failed";
}
?>