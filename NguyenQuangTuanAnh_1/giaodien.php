<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thông báo thanh toán</title>
    <style>
        :root {
            --primary: #5b5fef;
            --primary-dark: #4649cb;
            --text: #24243a;
            --muted: #77778f;
            --line: #e7e7f2;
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
            overflow-x: hidden;
            color: var(--text);
            font-family: "Segoe UI", Arial, sans-serif;
        }

        .payment-card {
            position: relative;
            width: min(440px, 100%);
            padding: 38px;
            border: 1px solid rgba(255, 255, 255, 0.9);
            border-radius: 24px;
            background: rgba(255, 255, 255, 0.92);
        }

        .payment-card h2 {
            margin: 0 0 28px;
            font-size: 28px;
            line-height: 1.2;
            letter-spacing: -0.5px;
        }

        .field {
            display: block;
            margin-bottom: 20px;
            color: var(--muted);
            font-size: 14px;
            font-weight: 700;
        }

        .field input,
        .payment-card select {
            width: 100%;
            height: 52px;
            margin-top: 8px;
            padding: 0 16px;
            border: 1px solid var(--line);
            border-radius: 12px;
            outline: none;
            color: var(--text);
            font: inherit;
            font-size: 16px;
            background: #fafaff;
        }

        .field input:focus,
        .payment-card select:focus {
            border-color: var(--primary);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(91, 95, 239, 0.11);
        }

        .payment-card select {
            margin: 0 0 24px;
            cursor: pointer;
        }

        .payment-card button {
            width: 100%;
            height: 54px;
            border: 0;
            border-radius: 12px;
            color: #fff;
            cursor: pointer;
            font: inherit;
            font-size: 16px;
            font-weight: 800;
            background: linear-gradient(135deg, var(--primary), #7771eb);
            box-shadow: 0 12px 24px rgba(91, 95, 239, 0.25);
        }

        .payment-card button:active {
            transform: translateY(0);
        }

        @media (max-width: 480px) {
            body {
                padding: 16px;
            }

            .payment-card {
                padding: 30px 22px;
                border-radius: 20px;
            }
        }
    </style>
</head>
<body>
    <main class="payment-card">
        <form action="result.php" method="post">
            <h2>Thông báo</h2>
            <label class="field">
                Amount:
                <input type="number" name="amount" placeholder="Nhập số tiền" required>
            </label>

            <select name="payment_method">
                <option value="Visa">Visa</option>
                <option value="PayPal">PayPal</option>
                <option value="Momo">Momo</option>
            </select>
            <button type="submit" name="submit">OK</button>
        </form>
    </main>
</body>
</html>