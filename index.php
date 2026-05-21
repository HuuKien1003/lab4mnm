<?php
$base      = "";
$pageTitle = "Nhà sách ABC - Trang chủ";
include "include/header.php";
?>

<!-- CENTER -->
<section id="center">
    <div class="section-title">Sách mới</div>
    <div class="sach-grid">
    <?php
    $sql = "select * from tblbooks limit 0, 12";
    $rs  = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_array($rs)):
    ?>
        <div class="sach">
            <p class="tensach"><a href="chitietsanpham.php?id=<?= $row['id_book'] ?>"><?= $row['name_book'] ?></a></p>
            <img class="hinhsach" src="uploads/<?= $row['images'] ?>" alt="<?= $row['name_book'] ?>">
            <p class="dongia">Đơn giá:<span class="gia"><?= number_format($row['price']) ?></span> VNĐ</p>
            <a class="btn-chonmua" href="#">Chọn mua</a>
        </div>
    <?php endwhile; ?>
    </div>
</section>

<?php include "include/footer.php"; ?>
