<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        $colours = array("red", "green", "blue", "yellow", "orange");
        foreach ($colours as $color) {
            echo "<span style='color: $color;'>$color</span><br>";
        }
        
        $ages = array("Peter" => 25, "Ben" => 24, "John" => 15);
        foreach ($ages as $name => $age) {
            echo "$name => $age <br>";
        }

    ?>
</body>
</html>