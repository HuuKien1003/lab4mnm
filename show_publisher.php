<?php
$base      = "";
$pageTitle = "Sách theo nhà xuất bản - Nhà sách ABC";
include "include/header.php";
?>

<!-- CENTER -->
<section id="center">
    <?php
    $id_publisher = (int)$_GET["id_publisher"];

    $sqlname = "select name_publisher from tblpublisher where id_publisher=$id_publisher";
    $rsname  = mysqli_query($conn, $sqlname);
    $rowname = mysqli_fetch_array($rsname);
    ?>
    <div class="section-title">NXB: <?= $rowname['name_publisher'] ?></div>
    <div class="sach-grid">
    <?php
    $sql   = "select * from tblbooks where id_publisher=$id_publisher";
    $rs    = mysqli_query($conn, $sql);
    $count = mysqli_num_rows($rs);

    if ($count > 0):
        while ($row = mysqli_fetch_array($rs)):
    ?>
        <div class="sach">
            <p class="tensach"><a href="chitietsanpham.php?id=<?= $row['id_book'] ?>"><?= $row['name_book'] ?></a></p>
            <img class="hinhsach" src="uploads/<?= $row['images'] ?>" alt="<?= $row['name_book'] ?>">
            <p class="dongia">Đơn giá:<span class="gia"><?= number_format($row['price']) ?></span> VNĐ</p>
            <a class="btn-chonmua" href="#">Chọn mua</a>
        </div>
    <?php
        endwhile;
    else:
        echo "<p class='no-book'>Hiện tại không có sách của nhà xuất bản này!</p>";
    endif;
    ?>
    </div>
</section>

<?php include "include/footer.php"; ?>
