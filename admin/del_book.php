<?php
session_start();
if (isset($_SESSION["username"]))
    $username = $_SESSION["username"];
else
    header("location:index.php");

include("../include/connect.inc");
$id = $_GET["id"];

// Lấy tên hình ảnh để xóa file
$sql = "select images from tblbooks where id_book=$id";
$rs  = mysqli_query($conn, $sql);
$row = mysqli_fetch_array($rs);
$image = $row["images"];

// Xóa file hình ảnh trong uploads
if (!empty($image) && file_exists("../uploads/" . $image)) {
    unlink("../uploads/" . $image);
}

// Xóa sách trong database
$sql = "delete from tblbooks where id_book=$id";
$rs  = mysqli_query($conn, $sql);

if ($rs)
    header("location:list_books.php");
?>
