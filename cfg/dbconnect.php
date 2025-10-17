<?php 
$server = "localhost";
$userid = "root";
$password = "";
$dbname = "test";

$connect = new mysqli($server, $userid, $password, $dbname);
if ($connect->connect_error)
    die("Connection Error" .$connect->connect_error);
?>