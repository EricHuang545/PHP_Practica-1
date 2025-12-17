<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <?php

    $total = 0;
    $pares = 0;
    $impares = 0;

    while ($total<100) {
    $num = rand(0,20);
    $total += $num;
    echo $num . ", ";

    if ($num % 2==0){
        $pares++;
    } else {
        $impares++;
    }
    }
    echo "<br>";
    echo "The sum total is ".$total;
    echo "<br>";
    echo "There were ".$pares." numbers";
    echo "<br>";
    echo "There were ".$impares." numbers";

    
    ?>

</body>
</html>