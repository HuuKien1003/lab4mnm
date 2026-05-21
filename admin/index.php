<?php session_start(); ?>
<?php
if (isset($_POST["txtusername"])) {
    include("../include/connect.inc");
    $username = $_POST["txtusername"];
    $password = md5($_POST["txtpassword"]);

    $sql = "select username, pass from tblusers where username='$username' and pass='$password'";
    $rs  = mysqli_query($conn, $sql);

    if (mysqli_num_rows($rs) > 0) {
        $_SESSION["username"] = $username;
        header("location:main.php");
        exit();
    } else {
        echo "<script>alert('Tài khoản hoặc mật khẩu không tồn tại!')</script>";
    }
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Đăng nhập trang quản trị</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
</head>
<script>
function checkLogin() {
    if (document.frmLogin.txtusername.value == "") {
        alert("Xin vui lòng nhập tài khoản");
        document.frmLogin.txtusername.focus();
        return;
    }
    if (document.frmLogin.txtpassword.value == "") {
        alert("Xin vui lòng nhập mật khẩu");
        document.frmLogin.txtpassword.focus();
        return;
    }
    document.frmLogin.submit();
}
</script>
<body>
<center>
<form name="frmLogin" method="post">
    <div class="panel panel-primary" style="width:30%; margin-top:100px;">
        <div class="panel-heading">Đăng nhập</div>
        <div>
            <table class="table table-hover">
                <tbody>
                    <tr>
                        <td>Tài khoản</td>
                        <td><input type="text" class="form-control" name="txtusername"></td>
                    </tr>
                    <tr>
                        <td>Mật khẩu</td>
                        <td><input type="password" class="form-control" name="txtpassword"></td>
                    </tr>
                    <tr>
                        <td></td>
                        <td>
                            <button type="button" class="btn btn-primary"
                                    onclick="checkLogin()">Đăng nhập</button>
                            &nbsp;
                            <button type="reset" class="btn btn-warning">Làm lại</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</form>
</center>
</body>
</html>
