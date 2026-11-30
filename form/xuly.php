<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Lấy dữ liệu từ form
    $hk1 = $_POST['hk1'];
    $hk2 = $_POST['hk2'];
    $year = $_POST['year'];

    $dtb = ($hk1 + $hk2) / 2;

    if ($year == 1) {
        $yearName = "Năm 1";
    } else {
        $yearName = "Năm 2";
    }
    header("Location: diem.php?dtb=" . number_format($dtb, 2));
    exit;
}

?>