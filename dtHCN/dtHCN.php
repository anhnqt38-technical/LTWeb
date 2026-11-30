<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diện Tích Hình Chữ Nhật</title>
    <?php include_once "xuly.php"; ?>
</head>
<body>
    <h1>Diện Tích Hình Chữ Nhật</h1>
    <form action="" method="post">
        Chiều dài:
        <input type="number" name="cd" >
        <br>
        Chiều rộng:
        <input type="number" name="cr" >
        <br>
        Diện tích:
        <input type="number" name="dt" value="<?php echo $ket_qua; ?>" readonly>
        <br>
        <button type="submit" name="btn_tinh">Tính</button>
    </form>
</body>
</html>