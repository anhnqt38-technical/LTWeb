<?php 
$arr = array("Nam", "Cường", "Hùng", "Hải", "Huy", "Hạnh", "Hằng", "Hương", "Hải", "Hà", "Ngọc", "Ngân", "Nguyên", "Ngọc", "Ngân", "Nguyên", "Ngọc", "Ngân");
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $search = $_POST['search'];
    $found = false;
    foreach ($arr as $value) {
        if (in_array(needle: $search, haystack: $arr)) {
            echo 'Tìm thấy: ' .$search;
            $found = true;
            break;
        }
    }
    if (!$found) {
        echo 'Không tìm thấy: ' .$search;
    }
}

// session_start();

// if (isset($_SESSION['products'])) 
//     {

//     }
// foreach ($SESSION['products'] as $index => $item) {
//     echo "Sản phẩm" . ($index + 1) . ":<br>";
//     echo "Tên: " . $item['name'] . "<br>";
//     echo "Giá: " . number_format($item['price']) . " VNĐ <br>";
//     echo "<img src='" . $item['image'] . "' width='100'> <br><br>";
// }
?>