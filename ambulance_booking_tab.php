<?php
require 'db_connection.php';

if (!$con) {
    die("Server connection failed");
}
$table = "Create table if not exists ambulance_bk_tab(id int(20)not null auto_increment primary key,
A_name varchar(100)not null,Location varchar(100)not null, A_phone varchar(16)not null,
 A_email varchar(50)not null,Name varchar(50)not null, Email varchar(50)not null,Phone varchar(50)not null, Address varchar(50)not null, Status varchar(100)not null)ENGINE=InnoDB;";
$menu = $con->query($table);
if ($menu) {
    echo "Table Created";
} else {
    echo "Failed";
}
?>