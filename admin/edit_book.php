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
    <title>Chỉnh sửa sách</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/sb-admin-2.css" rel="stylesheet">
    <link href="../css/font-awesome.min.css" rel="stylesheet">
    <script src="../ckeditor/ckeditor.js"></script>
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
                    <h1 class="page-header">Chỉnh sửa sách</h1>
                </div>
            </div>
            <?php
            include("../include/connect.inc");
            if (isset($_POST["cbosubject"])) {
                $id_book    = $_POST["txtidbook"];
                $id_subject = $_POST["cbosubject"];
                $title      = $_POST["txttitle"];
                $des        = $_POST["txtdes"];
                $price      = $_POST["txtprice"];
                $image      = $_FILES["txtimages"]["name"];
                $name_tmp   = $_FILES["txtimages"]["tmp_name"];

                if ($image != "") {
                    $sql = "update tblbooks set id_subject=$id_subject, name_book='$title', price=$price, images='$image', des='$des' where id_book=$id_book";
                } else {
                    $sql = "update tblbooks set id_subject=$id_subject, name_book='$title', price=$price, des='$des' where id_book=$id_book";
                }

                $rs = mysqli_query($conn, $sql);
                if ($rs) {
                    if ($image != "") {
                        // Xóa ảnh cũ
                        unlink("../uploads/" . $_POST["txtimage"]);
                        move_uploaded_file($name_tmp, "../uploads/" . $image);
                    }
                    echo "<script>window.location.href='list_books.php'</script>";
                } else {
                    echo "<script>alert('Thêm sách không thành công')</script>";
                }
            } else {
                $sql       = "select * from tblbooks where id_book=" . $_GET["id"];
                $rs        = mysqli_query($conn, $sql);
                $row       = mysqli_fetch_array($rs);
                $name_book = $row["name_book"];
                $price     = $row["price"];
                $des       = $row["des"];
                $image     = $row["images"];
            }
            ?>
            <form method="post" enctype="multipart/form-data">
                <table class="table table-striped table-bordered table-hover" style="width:90%" align="center">
                    <tbody>
                        <tr>
                            <input type="hidden" name="txtidbook" value="<?= $_GET["id"] ?>">
                            <input type="hidden" name="txtimage" value="<?= $image ?>">
                            <td>Tên chủ đề(*):</td>
                            <td>
                                <select class="form-control" name="cbosubject">
                                <?php
                                $sql2 = "select * from tblsubject";
                                $rs2  = mysqli_query($conn, $sql2);
                                while ($row2 = mysqli_fetch_array($rs2)) {
                                    if ($_GET["idsubject"] == $row2[0])
                                        echo "<option value='" . $row2[0] . "' selected>" . $row2[1] . "</option>";
                                    else
                                        echo "<option value='" . $row2[0] . "'>" . $row2[1] . "</option>";
                                }
                                ?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td>Tiêu đề sách:</td>
                            <td><input class="form-control" name="txttitle" value="<?= $name_book ?>"></td>
                        </tr>
                        <tr>
                            <td>Giá:</td>
                            <td><input class="form-control" name="txtprice" value="<?= $price ?>"></td>
                        </tr>
                        <tr>
                            <td>Hình:</td>
                            <td>
                                <?php if (!empty($image)): ?>
                                    <img src="../uploads/<?= $image ?>" width="80" height="80"><br>
                                <?php endif; ?>
                                <input type="file" name="txtimages">
                            </td>
                        </tr>
                        <tr>
                            <td>Mô tả:</td>
                            <td><textarea class="form-control" name="txtdes" id="txtdes" rows="6"><?= $des ?></textarea></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td>
                                <button type="submit" class="btn btn-primary">Sửa</button>
                                <button type="reset" class="btn btn-warning" style="margin-left:10px">Làm lại</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </form>
        </div>
    </div>
</div>
<!-- /#page-wrapper -->
<script>
CKEDITOR.replace('txtdes');
</script>
</div>
<script src="../js/jquery.min.js"></script>
<script src="../js/bootstrap.min.js"></script>
<script src="../js/sb-admin-2.js"></script>
</body>
</html>
