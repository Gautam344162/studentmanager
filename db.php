<?php
$hostname = "localhost";
$db_user  = "root";
$db_pass  = "";          
$db_name  = "school_db"; 

$db_conn = mysqli_connect($hostname, $db_user, $db_pass, $db_name);


if (!$db_conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>