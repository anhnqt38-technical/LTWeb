<?php
    function dthcn() {
        $cd = $_POST['cd'] ;
        $cr = $_POST['cr'] ;
        return $cd * $cr;
    }

    $ket_qua = "";

    if (isset($_POST['btn_tinh'])) {
        $ket_qua = dthcn();
    }

    // if (isset($_POST['btn_tinh'])) {
    //     if ($ket_qua > 90) {
    //         echo "<h2>Xuat Sac</h2>";
    //     } else if ($ket_qua > 80) {
    //         echo "<h2>Gioi</h2>";
    //     } else if ($ket_qua > 70) {
    //         echo "<h2>Kha</h2>";
    //     } else if ($ket_qua > 60) {
    //         echo "<h2>Trung Binh</h2>";
    //     } else {
    //         echo "<h2>Kem</h2>";
    //     }
    // }

    if (isset($_POST['btn_tinh'])) {
        switch (true) {
            case ($ket_qua > 90):
                echo "<h2>Xuat Sac</h2>";
                break;
            case ($ket_qua > 80):
                echo "<h2>Gioi</h2>";
                break;
            case ($ket_qua > 70):
                echo "<h2>Kha</h2>";
                break;
            case ($ket_qua > 60):
                echo "<h2>Trung Binh</h2>";
                break;
            default:
                echo "<h2>Kem</h2>";
                break;
        }
    }   
?>