<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>



    <?php
    //Declare dos variables numéricas, las sume, reste, dividí y muestre los valores de las variables y los resultados de sus operaciones. 
    //input
    $number1 = 4;
    $number2 = 5;

    //logic
    $resultSum = $number1 + $number2;
    $resultSub = $number1 - $number2;
    $resultMul = $number1 * $number2;
    $resultDiv = $number1 / $number2;

    //output
    echo "The numbers are " . $number1 . " and " . $number2 . "<br>";
    echo "The sum of " . $number1 . " + " . $number2 . " = " . $resultSum . "<br>";
    echo "The sub of " . $number1 . " - " . $number2 . " = " . $resultSub . "<br>";
    echo "The mul of " . $number1 . " * " . $number2 . " = " . $resultMul . "<br>";
    echo "The mul of " . $number1 . " / " . $number2 . " = " . $resultDiv . "<br>";

    if ($number1 > $number2) {
        # code...
        echo "the " . $number1 . " greater " . $number2."<br>";
    } else {
        # code...
        echo "the " . $number2 . " greater " . $number1."<br>";
    }
    
    if ($number1>1 & $number2>1){
        $area = ($number1*$number2)/2;
        echo "the tiangle area is ".$area."<br>";
    } 
    ?>



</body>
</html>