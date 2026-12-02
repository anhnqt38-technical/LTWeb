
<?php
session_start();

if (!isset($_SESSION['products'])) {
    $_SESSION['products'] = array(
        [
            'name' => 'Sản phẩm 1',
            'price' => 140000
        ],
        [
            'name' => 'Sản phẩm 2',
            'price' => 120000
        ],
        [
            'name' => 'Sản phẩm 3',
            'price' => 170000
        ]
    );
}

echo "<h2>Danh sách sản phẩm:</h2>";
echo "<ul>";

foreach ($_SESSION['products'] as $product) {
    echo "<li>";
    echo "Tên: " . $product['name'];
    echo " - Giá: " . number_format($product['price']) . " VNĐ";
    echo "</li>";
}

echo "</ul>";
?>
