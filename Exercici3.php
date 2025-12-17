<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <?php
    for ($number = 0; $number <= 20;$number+=2){
        echo $number.", ";
    } 

    echo "<br>";
    $number1 = 20;
    while ($number1 >= 0){
        echo $number1.", ";
        $number1--;
    }

    echo "<br>";
    $number2 = 12;

    do {
        echo $number2.", ";
        $number2++;
    } while ($number2 <= 15);
    echo "<br>";

    $number3 = 12;
    do {
        echo $number3.", ";
        $number3++;
    } while ($number3 <= 6);

    ?>

</body>
</html>