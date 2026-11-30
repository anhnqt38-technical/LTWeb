<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        $courses = array(
            'FRONTEND' => array(
                'title'=> 'Khóa học Frontend',
                'fee' => 120000000
                ),

            'PHP-MYSQL' => array(
                'title'=> 'Khóa học PHP-MySQL',
                'fee' => 150000000
                )
        );
        foreach ($courses as $key => $value) {
            echo "{$key} <br>";
            echo "Khóa học: " . $value['title'] . "<br>";
            echo "Học phí: " . number_format($value['fee'], 0, ',', '.') . " VNĐ<br><br>";
        }
    ?>
</body>
</html>