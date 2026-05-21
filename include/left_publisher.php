<?php
// Danh sách nhà xuất bản
$sql2 = "select * from tblpublisher";
$rs2  = mysqli_query($conn, $sql2);
while ($row2 = mysqli_fetch_array($rs2)) {
    echo "<li><i><a href=\"show_publisher.php?id_publisher=" . $row2['id_publisher'] . "\">" . $row2['name_publisher'] . "</a></i></li>";
}
?>
