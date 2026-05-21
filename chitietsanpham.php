<?php
$base      = "";
$pageTitle = "Chi tiết sản phẩm - Nhà sách ABC";
include "include/header.php";
?>

<!-- CENTER -->
<section id="center">
    <?php
    $id  = (int)$_GET["id"];
    $sql = "select b.*, s.name_subject from tblbooks b
            left join tblsubject s on b.id_subject = s.id_subject
            where b.id_book=$id";
    $rs  = mysqli_query($conn, $sql);
    $row = mysqli_fetch_array($rs);
    ?>
    <div class="section-title">Chi tiết sách</div>
    <div id="chitietsach">
        <h2><?= $row['name_book'] ?></h2>
        <div style="display:flex; gap:20px; flex-wrap:wrap;">
            <div>
                <img src="uploads/<?= $row['images'] ?>" alt="<?= $row['name_book'] ?>"
                     style="width:180px; height:220px; object-fit:cover; border:1px solid #ccc;">
            </div>
            <div style="flex:1; min-width:200px;">
                <p class="info">Chủ đề: <b><?= $row['name_subject'] ?></b></p>
                <p class="info" style="margin-top:8px;">Giá bán:
                    <span class="gia"><?= number_format($row['price']) ?></span> VNĐ
                </p>
                <p style="margin-top:12px;"><b>Mô tả:</b></p>
                <div style="margin-top:6px; font-size:13px; line-height:1.7;">
                    <?= $row['des'] ?>
                </div>
                <div style="margin-top:15px;">
                    <a class="btn-chonmua" href="#" style="padding:6px 18px; font-size:13px;">🛒 Chọn mua</a>
                    &nbsp;&nbsp;
                    <a href="javascript:history.back()" style="color:#1565C0; font-size:12px;">« Quay lại</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include "include/footer.php"; ?>
