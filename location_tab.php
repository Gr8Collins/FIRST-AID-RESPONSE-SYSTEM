
<?php
require 'db_connection.php';

if (!$con) {
    die("Server connection failed");
}
$table = "Create table if not  exists locations(id int(20)not null auto_increment primary key,
location varchar(100)not nul,details varchar(16)not null)ENGINE=InnoDB;";
$menu = $con->query($table);
if ($menu) {
    echo "Table Created";
} else {
    echo "Failed";
}
?>