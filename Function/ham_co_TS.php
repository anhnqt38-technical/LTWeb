<?php
function ham_co_thamso($a) {
    $hi  = "xin chào $a";
    return $hi;
}

echo ham_co_thamso("PNV");

echo "<br>";

function ham_khong_thamso() {
    echo "xin chào PNV";
}

ham_khong_thamso(); 
?>