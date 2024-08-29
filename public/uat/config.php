<?php
/* Database credentials. Assuming you are running MySQL
server with default setting (user 'root' with no password) */
define('DB_SERVER', 'ls-2089c2d1d9eae7359f6d186083bd9027fe2f83fc.c6iquokcznhv.ap-south-1.rds.amazonaws.com');
define('DB_USERNAME', 'dbmasteruser');
define('DB_PASSWORD', '_UgwFq5Q#R4XFfq<=Pe_xzc2tBED45xo');
define('DB_NAME', 'admin_staging');
 
/* Attempt to connect to MySQL database */
$link = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);
 
// Check connection
if($link === false){
    die("ERROR: Could not connect. " . mysqli_connect_error());
}
?>