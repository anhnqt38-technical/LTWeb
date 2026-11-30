<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <?php include_once "in_form.php"; ?>
</head>
<body>
    <form action="" method="post">
        Xin chào

        <input type="text" name="name">

        <button type="submit">OK</button>

        <p>
            Kết quả:

            <?php
            if (isset($_POST["name"])) {
                $xinchao = $_POST["name"];
                echo hienthi($xinchao);
            }
            ?>
        </p>
    </form>
</body>
</html>