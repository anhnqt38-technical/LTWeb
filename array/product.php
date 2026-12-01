
<?php

// Đọc dữ liệu sản phẩm từ file JSON
$file = __DIR__ . "/products.json";

$products = [];

if (file_exists($file)) {
    $jsonData = file_get_contents($file);
    $products = json_decode($jsonData, true);

    if (!is_array($products)) {
        $products = [];
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <div class="container">
        <h2 class="section-title">Sản phẩm bán chạy</h2>

        <div class="product-grid">

            <?php foreach($products as $key => $value): ?>

                <div class="product-card">

                    <img src="<?php echo htmlspecialchars($value['img'] ?? ''); ?>"
                         alt="<?php echo htmlspecialchars($value['name'] ?? ''); ?>">

                    <div class="product-name">
                        <?php echo htmlspecialchars($value['name'] ?? ''); ?>
                    </div>

                    <div class="product-price">
                        <?php echo number_format((float)($value['price'] ?? 0), 0, ',', '.'); ?> VNĐ
                    </div>

                </div>

            <?php endforeach; ?>

        </div>
    </div>

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #fff;
            margin: 0;
            padding: 30px 50px;
        }

        .section-title {
            font-size: 24px;
            font-weight: 400;
            color: #333;
            margin-bottom: 25px;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 25px;
        }

        .product-card {
            border: 1px solid #e0e0e0;
            padding: 12px 12px 18px 12px;
            text-align: center;
        }

        .product-card:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .product-card img {
            width: 100%;
            height: 500px;
            object-fit: cover;
            display: block;
            margin-bottom: 12px;
        }

        .product-name {
            font-size: 16px;
            color: #000000;
            margin: 8px 0;
            font-weight: 400;
        }

        .product-price {
            font-size: 14px;
            color: #443838;
            margin: 6px 0 12px 0;
        }

        /* Responsive cho màn hình nhỏ hơn */

        @media (max-width: 992px) {
            .product-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 576px) {
            .product-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

</body>
</html>
