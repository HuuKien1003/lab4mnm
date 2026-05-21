<?php
$base      = "";
$pageTitle = "Sách theo chủ đề - Nhà sách ABC";
include "include/header.php";
?>

<!-- CENTER -->
<section id="center">
    <?php
    $id_subject = (int)$_GET["id_subject"];

    // Lấy tên chủ đề
    $sqlname = "select name_subject from tblsubject where id_subject=$id_subject";
    $rsname  = mysqli_query($conn, $sqlname);
    $rowname = mysqli_fetch_array($rsname);
    ?>
    <div class="section-title">Sách chủ đề: <?= $rowname['name_subject'] ?></div>
    <div class="sach-grid">
    <?php
    $sql   = "select * from tblbooks where id_subject=$id_subject";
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
        echo "<p class='no-book'>Hiện tại không có sách trong chủ đề này!</p>";
    endif;
    ?>
    </div>
</section>

<?php include "include/footer.php"; ?>
