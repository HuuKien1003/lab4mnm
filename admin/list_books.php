<?php
session_start();
if (isset($_SESSION["username"]))
    $username = $_SESSION["username"];
else
    header("location:index.php");
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Danh mục sách</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/sb-admin-2.css" rel="stylesheet">
    <link href="../css/font-awesome.min.css" rel="stylesheet">
</head>
<body>
<div id="wrapper">
    <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
        <div class="navbar-header">
            <a class="navbar-brand" href="main.php">Admin</a>
        </div>
        <ul class="nav navbar-nav navbar-left navbar-top-links">
            <li><a href="../index.php"><i class="fa fa-home fa-fw"></i> Website</a></li>
        </ul>
        <ul class="nav navbar-right navbar-top-links">
            <li class="dropdown">
                <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                    <i class="fa fa-user fa-fw"></i><?= $username ?><b class="caret"></b>
                </a>
                <ul class="dropdown-menu dropdown-user">
                    <li><a href="index.php"><i class="fa fa-sign-out fa-fw"></i> Logout</a></li>
                </ul>
            </li>
        </ul>
        <?php include "../include/left_admin.php"; ?>
    </nav>

    <div id="page-wrapper">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">Danh mục sách</h1>
                    <button type="button" class="btn btn-success" style="margin-bottom:20px"
                        onclick="javascript:window.location.href='insert_book.php'">Thêm sách</button>
                </div>
            </div>

            <div class="table-responsive table-bordered">
                <table class="table">
                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Tên sách</th>
                            <th>Giá</th>
                            <th>Hình</th>
                            <th>Sửa</th>
                            <th>Xóa</th>
                        </tr>
                    </thead>
                    <script>
                    function del_confirm(strlink) {
                        var ok = confirm("Bạn có muốn xóa không?");
                        if (ok != 0)
                            window.location.href = strlink;
                    }
                    </script>
                    <tbody>
                    <?php
                    include("../include/connect.inc");
                    $sql   = "select * from tblbooks";
                    $rs    = mysqli_query($conn, $sql);
                    $count = mysqli_num_rows($rs);

                    // Phân trang
                    $pageSize = 5;
                    $pos = (isset($_GET["page"])) ? ($_GET["page"] - 1) * $pageSize : 0;
                    $sql = "select * from tblbooks limit $pos, $pageSize";
                    $rs  = mysqli_query($conn, $sql);
                    $i   = 1 + $pos;

                    while ($row = mysqli_fetch_array($rs)) {
                        echo "<tr>";
                        echo "<td>" . $i . "</td>";
                        echo "<td>" . $row["name_book"] . "</td>";
                        echo "<td>" . $row["price"] . "</td>";
                        echo "<td><img src='../uploads/" . $row["images"] . "' width=100 height=100></td>";
                        echo "<td><a href='edit_book.php?id=" . $row["id_book"] . "&idsubject=" . $row["id_subject"] . "'>Sửa</a></td>";
                        echo "<td><a href='javascript:del_confirm(\"del_book.php?id=" . $row["id_book"] . "\")'>Xóa</a></td>";
                        echo "</tr>";
                        $i++;
                    }
                    ?>
                    <tr>
                        <th colspan="6">
                        <?php
                        for ($i = 1; $i <= ceil($count / $pageSize); $i++)
                            echo "<a href='list_books.php?page=$i'>" . $i . "</a>&nbsp;&nbsp;";
                        ?>
                        </th>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script src="../js/jquery.min.js"></script>
<script src="../js/bootstrap.min.js"></script>
<script src="../js/sb-admin-2.js"></script>
</body>
</html>
