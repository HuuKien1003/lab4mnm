<?php
session_start();
if (isset($_SESSION["username"]))
    $username = $_SESSION["username"];
else
    header("location:index.php");

include("../include/connect.inc");
$id = $_GET["id"];

// Xóa sách thuộc chủ đề này trước
$sql = "delete from tblbooks where id_subject=$id";
$rs  = mysqli_query($conn, $sql);

// Xóa chủ đề
$sql = "delete from tblsubject where id_subject=$id";
$rs  = mysqli_query($conn, $sql);

if ($rs)
    header("location:list_subjects.php");
?>
