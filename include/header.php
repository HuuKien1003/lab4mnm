<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title><?= isset($pageTitle) ? $pageTitle : 'Nhà sách ABC' ?></title>
    <link rel="stylesheet" href="<?= $base ?>css/style.css">
</head>
<body>

<!-- HEADER -->
<header id="header">
    <div id="logo">
        <a href="<?= $base ?>index.php">
            <img src="<?= $base ?>Images/logo.png" alt="Nhà sách ABC"
                 onerror="this.style.display='none'; this.nextElementSibling.style.display='block'">
            <span style="display:none; font-size:22px; font-weight:bold; color:#4CAF50;">📚 NHÀ SÁCH ABC</span>
        </a>
    </div>
    <div id="topright">
        <?php if (isset($_SESSION["user_username"])): ?>
            <a href="#">👤 <?= $_SESSION["user_username"] ?></a> |
            <a href="<?= $base ?>logout.php">Đăng xuất</a>
        <?php else: ?>
            <a href="<?= $base ?>dangnhap.php">🔑 Đăng nhập</a> &nbsp;
            <a href="<?= $base ?>dangky.php">🛒 Giỏ hàng(Trống)</a>
        <?php endif; ?>
    </div>
</header>

<!-- NAV -->
<nav id="nav">
    <ul>
        <li><a href="<?= $base ?>index.php">» TRANG CHỦ</a></li>
        <li><a href="#">» GIỚI THIỆU</a></li>
        <li><a href="#">» LIÊN HỆ</a></li>
    </ul>
    <div id="search">
        <form method="get" action="<?= $base ?>search.php">
            <input type="text" name="keyword" placeholder="Hãy nhập tên sách cần tìm..."
                   value="<?= isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword']) : '' ?>">
            <button type="submit">Tìm sách</button>
        </form>
    </div>
</nav>

<!-- BANNER -->
<div id="banner">
    <img src="<?= $base ?>Images/banner.jpg" alt="Banner"
         onerror="this.style.background='linear-gradient(135deg,#1565C0,#4CAF50)'; this.style.height='150px'; this.removeAttribute('onerror')">
</div>

<!-- MAIN -->
<div id="main">

<!-- LEFT SIDEBAR -->
<aside id="left">
    <?php
    include_once $base . "include/connect.inc";
    ?>
    <div class="menu-box">
        <div class="menu-title">SÁCH THEO CHỦ ĐỀ</div>
        <ul>
        <?php
        $sql_sub = "select * from tblsubject";
        $rs_sub  = mysqli_query($conn, $sql_sub);
        while ($r = mysqli_fetch_array($rs_sub))
            echo "<li><a href='{$base}show_subject.php?id_subject={$r['id_subject']}'>{$r['name_subject']}</a></li>";
        ?>
        </ul>
    </div>
    <div class="menu-box">
        <div class="menu-title">SÁCH THEO NHÀ XUẤT BẢN</div>
        <ul>
        <?php
        $sql_pub = "select * from tblpublisher";
        $rs_pub  = mysqli_query($conn, $sql_pub);
        while ($r = mysqli_fetch_array($rs_pub))
            echo "<li><a href='{$base}show_publisher.php?id_publisher={$r['id_publisher']}'>{$r['name_publisher']}</a></li>";
        ?>
        </ul>
    </div>
</aside>
