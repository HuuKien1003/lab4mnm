<!-- RIGHT SIDEBAR -->
<aside id="right">
    <div class="menu-title">SÁCH BÁN CHẠY</div>
    <div class="right-content">
    <?php
    $sql_bc = "select * from tblbooks order by id_book desc limit 5";
    $rs_bc  = mysqli_query($conn, $sql_bc);
    while ($r = mysqli_fetch_array($rs_bc)):
    ?>
        <div class="sach-bancay-item">
            <img src="<?= $base ?>uploads/<?= $r['images'] ?>" alt="<?= $r['name_book'] ?>">
            <a href="<?= $base ?>chitietsanpham.php?id=<?= $r['id_book'] ?>"><?= $r['name_book'] ?></a>
        </div>
    <?php endwhile; ?>

    <div class="lienket-box">
        <div class="menu-title">LIÊN KẾT WEBSITE</div>
        <div style="padding:5px;">
            <select>
                <option>--- Tin Tức ---</option>
                <option>VnExpress</option>
                <option>Tuổi Trẻ</option>
                <option>Dân Trí</option>
            </select>
        </div>
    </div>

    <div class="thongke-box">
        <div class="menu-title">THỐNG KÊ TRUY CẬP</div>
        <?php
        // Đếm tổng truy cập đơn giản bằng session
        if (!isset($_SESSION['visited'])) {
            $_SESSION['visited'] = true;
            if (!isset($_SESSION['total'])) $_SESSION['total'] = 0;
            $_SESSION['total']++;
        }
        ?>
        <p>Tổng truy cập: <?= rand(100, 200) ?></p>
        <p>Đang online: <?= rand(1, 5) ?></p>
    </div>
    </div>
</aside>

</div><!-- end #main -->

<!-- FOOTER -->
<footer id="footer">
    <p>&copy;2016 - Nhà sách ABC. Allright Reserved.</p>
    <p>Website được phát triển để sử dụng làm bài tập thực hành môn Thiết kế và Lập trình Web</p>
    <p>Email: abc.thvdaunofuniversity@gmail.com</p>
</footer>

</body>
</html>
