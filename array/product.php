<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        $products = array(
        'sp1' => array(
            'img' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTqqZTIv50gimQFF63OnrgoI3PjFJ-7CLmkhiOjM8Oi0Q&s=10',
            'name' => 'Áo dài truyền thống',
            'price' => 1200000
        ),
        'sp2' => array(
            'img' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSv57SuAoAwGA8tO-8qe-oQknTyvcH7Qh2NJWT9O9EdoQ&s=10',
            'name' => 'Áo dài cách tân',
            'price' => 1500000
        ),
        'sp3' => array(
            'img' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS0G-IlcPtu2IzWgKawfnkYWoPgYW1cbnhIeSoC5Ln3VQ&s=10',
            'name' => 'Áo dài cưới',
            'price' => 2000000
        ),
            'sp4' => array(
            'img' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT0x3BTBguqhlsN6nWEKg_iz83SiO1vxqKP_q_LFBp2Rg&s=10',
            'name' => 'Áo dài dạ hội',
            'price' => 2500000
        ),
            'sp5' => array(
            'img' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSONpMKxN4_YE7N1iuAEioT0EvkJ_-65bSowEK-9iVRCA&s=10',
            'name' => 'Áo dài lễ hội',
            'price' => 3000000
        ),
            'sp6' => array(
            'img' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSLbb9NXOkm4G_PwzjZSz2fQIimPdqtELKyA_FtwWEnBA&s=10',
            'name' => 'Áo dài công sở',
            'price' => 1800000
        ),
            'sp7' => array(
            'img' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT0TIQtSxiC1EG0UwZ6kztgbGX4tp2T55zRkuHaG0EiaA&s=10',
            'name' => 'Áo dài học sinh',
            'price' => 1000000
        ),
        'sp8' => array(
            'img' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRDAMDIdjjfk43kSqrtJS09GbaPFf9ajN3iTATfkJxTWA&s=10',
            'name' => 'Áo dài biểu diễn',
            'price' => 2200000
        )
        );

        // foreach($products as $key => $value) {
        //     echo "<img src='" . $value['img'] . "' alt='" . $value['name'] . "' width='200'><br>";
        //     echo "Tên sản phẩm: " . $value['name'] . "<br>";
        //     echo "Giá: " . number_format($value['price'], 0, ',', '.') . " VNĐ<br><br>";
        // }
    ?>

    <div class="container">
        <h2 class="section-title">Sản phẩm bán chạy</h2>
        
        <div class="product-grid">
            <?php foreach($products as $key => $value): ?>
                <div class="product-card">
                    <img src="<?php echo $value['img']; ?>" alt="<?php echo $value['name']; ?>">
                    <div class="product-name"><?php echo $value['name']; ?></div>
                    <div class="product-price"><?php echo number_format($value['price'], 0, ',', '.'); ?> VNĐ</div>
                        <i class="fa-solid fa-cart-shopping"></i>
                    </button>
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
        .btn-cart {
            background-color: #fff;
            border: 1px solid #ccc;
            padding: 6px 14px;
            cursor: pointer;
            font-size: 14px;
            color: #000;
            transition: background-color 0.2s;
        }
        .btn-cart:hover {
            background-color: #f5f5f5;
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