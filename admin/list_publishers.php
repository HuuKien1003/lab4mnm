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
    <title>Danh mục nhà xuất bản</title>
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
                    <h1 class="page-header">Danh mục nhà xuất bản</h1>
                    <button type="button" class="btn btn-success" style="margin-bottom:20px"
                        onclick="javascript:window.location.href='insert_publisher.php'">Thêm nhà xuất bản</button>
                </div>
            </div>

            <div class="table-responsive table-bordered">
                <table class="table">
                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Tên nhà xuất bản</th>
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
                    $sql   = "select * from tblpublisher";
                    $rs    = mysqli_query($conn, $sql);
                    $count = mysqli_num_rows($rs);

                    $pageSize = 5;
                    $pos = (isset($_GET["page"])) ? ($_GET["page"] - 1) * $pageSize : 0;
                    $sql = "select * from tblpublisher limit $pos, $pageSize";
                    $rs  = mysqli_query($conn, $sql);
                    $i   = 1 + $pos;

                    while ($row = mysqli_fetch_array($rs)) {
                        echo "<tr>";
                        echo "<td>" . $i . "</td>";
                        echo "<td>" . $row["name_publisher"] . "</td>";
                        echo "<td><a href='edit_publisher.php?id=" . $row["id_publisher"] . "'>Sửa</a></td>";
                        echo "<td><a href='javascript:del_confirm(\"del_publisher.php?id=" . $row["id_publisher"] . "\")'>Xóa</a></td>";
                        echo "</tr>";
                        $i++;
                    }
                    ?>
                    <tr>
                        <th colspan="4">
                        <?php
                        for ($i = 1; $i <= ceil($count / $pageSize); $i++)
                            echo "<a href='list_publishers.php?page=$i'>" . $i . "</a>&nbsp;&nbsp;";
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
