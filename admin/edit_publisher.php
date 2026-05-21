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
    <title>Sửa nhà xuất bản</title>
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
                    <h1 class="page-header">Sửa nhà xuất bản</h1>
                </div>
            </div>
            <?php
            include("../include/connect.inc");
            if (isset($_POST["txtpublisher"])) {
                $id   = $_POST["txtid"];
                $name = $_POST["txtpublisher"];
                $sql  = "update tblpublisher set name_publisher='$name' where id_publisher=$id";
                $rs   = mysqli_query($conn, $sql);
                if ($rs)
                    echo "<script>window.location.href='list_publishers.php'</script>";
            } else {
                $id  = $_GET["id"];
                $sql = "select * from tblpublisher where id_publisher=$id";
                $rs  = mysqli_query($conn, $sql);
                $row = mysqli_fetch_array($rs);
                $name = $row["name_publisher"];
            }
            ?>
            <form method="post">
                <table class="table table-striped table-bordered table-hover" style="width:50%" align="center">
                    <tbody>
                        <tr>
                            <td>Tên nhà xuất bản(*):</td>
                            <td>
                                <input class="form-control" name="txtpublisher" value="<?= $name ?>">
                                <input type="hidden" name="txtid" value="<?= $id ?>">
                            </td>
                        </tr>
                        <tr>
                            <td></td>
                            <td>
                                <button type="submit" class="btn btn-primary">Cập nhật</button>
                                <button type="reset" class="btn btn-warning" style="margin-left:10px">Làm lại</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </form>
        </div>
    </div>
</div>
<script src="../js/jquery.min.js"></script>
<script src="../js/bootstrap.min.js"></script>
<script src="../js/sb-admin-2.js"></script>
</body>
</html>
