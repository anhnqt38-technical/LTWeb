<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="post">
        id: <input type="text" name="id"><br>
        name: <input type="text" name="name"><br>
        image: <input type="text" name="image"><br>
        price: <input type="text" name="price"><br>
        <button type="submit">OK</button>
    </form>

    <?php
        $products = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $products = (object)(
                'id' => $_POST['id'],
                'name' => $_POST['name'],
                'image' => $_POST['image'],
                'price' => $_POST['price']
            );

            array_push($products, $object);
        }

    ?>
</body>
</html>