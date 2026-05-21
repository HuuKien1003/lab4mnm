<?php
$base      = "";
$pageTitle = "Tìm kiếm - Nhà sách ABC";
include "include/header.php";
?>

<!-- CENTER -->
<section id="center">
    <?php $keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : ''; ?>
    <div class="section-title">Kết quả tìm kiếm: "<?= htmlspecialchars($keyword) ?>"</div>
    <div class="sach-grid">
    <?php
    if (!empty($keyword)) {
        $kw    = mysqli_real_escape_string($conn, $keyword);
        $sql   = "select * from tblbooks where name_book like '%$kw%'";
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
            echo "<p class='no-book'>Không tìm thấy sách phù hợp với từ khóa \"" . htmlspecialchars($keyword) . "\"</p>";
        endif;
    }
    ?>
    </div>
</section>

<?php include "include/footer.php"; ?>
