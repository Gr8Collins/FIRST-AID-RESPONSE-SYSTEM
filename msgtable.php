<?php
require 'db_connection.php';

if (!$con) {
    die("Server connection failed");
}
$table = "Create table if not exists msg_tab(id int(20)not null auto_increment primary key,
Name varchar(100)not null, Phone varchar(16)not null,
 Email varchar(50)not null,D_email varchar(50)not null,Address varchar(100)not null, Message varchar(100)not null,Reply varchar(100)not null, Date_sent varchar(100)not null, Status varchar(100)not null, Date_replied varchar(100)not null)ENGINE=InnoDB;";
$menu = $con->query($table);
if ($menu) {
    echo "Table Created";
} else {
    echo "Failed";
}
?>