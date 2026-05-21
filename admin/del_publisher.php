<?php
session_start();
if (isset($_SESSION["username"]))
    $username = $_SESSION["username"];
else
    header("location:index.php");

include("../include/connect.inc");
$id = $_GET["id"];

// Xóa nhà xuất bản (không xóa sách, chỉ set null)
$sql = "update tblbooks set id_publisher=NULL where id_publisher=$id";
mysqli_query($conn, $sql);

$sql = "delete from tblpublisher where id_publisher=$id";
$rs  = mysqli_query($conn, $sql);

if ($rs)
    header("location:list_publishers.php");
?>
