<?php
require_once 'xuly.php';

$amount = $_POST['amount'];
$paymentMethod = $_POST['payment_method'];

if ($paymentMethod === 'Visa') {
    $payment = new VisaPayment($amount);
} elseif ($paymentMethod === 'PayPal') {
    $payment = new PayPalPayment($amount);
} elseif ($paymentMethod === 'Momo') {
    $payment = new MomoPayment($amount);
} else {
    echo "Phương thức thanh toán không hợp lệ.";
    exit;
}

?> 

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kết quả thanh toán</title>
    <style>
        :root {
            --primary: #5b5fef;
            --text: #24243a;
            --muted: #77778f;
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            display: grid;
            place-items: center;
            padding: 24px;
            color: var(--text);
            font-family: "Segoe UI", Arial, sans-serif;
        }

        .result-card {
            position: relative;
            width: min(440px, 100%);
            padding: 38px;
            border: 1px solid rgba(255, 255, 255, 0.9);
            border-radius: 24px;
            text-align: center;
            background: rgba(255, 255, 255, 0.92);
            box-shadow: 0 22px 55px rgba(56, 54, 99, 0.13);
            backdrop-filter: blur(12px);
        }

        .status-icon {
            width: 72px;
            height: 72px;
            margin: 0 auto 18px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            color: #fff;
            font-size: 34px;
            background: linear-gradient(145deg, #7779ff, #8f67e8);
            box-shadow: 0 12px 28px rgba(91, 95, 239, 0.22);
        }

        .title {
            margin: 0 0 16px;
            font-size: 28px;
            letter-spacing: -0.5px;
        }

        .result-message {
            min-height: 54px;
            margin: 0 0 24px;
            display: grid;
            place-items: center;
            padding: 12px 16px;
            border: 1px solid #e7e7f2;
            border-radius: 12px;
            color: black;
            font-size: 16px;
            line-height: 1.5;
            background: #fafaff;
        }

        .result-card a {
            display: inline-flex;
            width: 100%;
            height: 54px;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            color: #fff;
            text-decoration: none;
            font-size: 16px;
            font-weight: 800;
            background: linear-gradient(135deg, var(--primary), #7771eb);
            box-shadow: 0 12px 24px rgba(91, 95, 239, 0.25);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .result-card a:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 28px rgba(91, 95, 239, 0.32);
        }

        @media (max-width: 480px) {
            body {
                padding: 16px;
            }

            .result-card {
                padding: 30px 22px;
                border-radius: 20px;
            }
        }
    </style>
</head>
<body>
    <main class="result-card">
        <div class="status-icon" aria-hidden="true">&#10003;</div>
        <form action="result.php" method="post">
            <h2 class="title">Kết quả</h2>
            <div class="result-message">
                <?php
                    $payment->pay($amount);
                    $paymentMethod;
                ?>
            </div>
            <a href="giaodien.php">Thanh toán lại</a>
        </form>
    </main>
</body>
</html>