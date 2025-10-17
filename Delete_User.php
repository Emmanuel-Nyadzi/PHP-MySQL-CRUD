<?php
session_start();
include "cfg/dbconnect.php";

if(isset($_REQUEST['id'])){
    $id = $_REQUEST['id'];

    $sql = "Delete from users where id = ?";
    $stmt = $connect->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $_SESSION['succ_msg'] = "User Deleted Successfully";
    header("location:index.php");
}

?>