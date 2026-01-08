<DOCTYPE html>
    <html lang="en">
        <head>
</head>
<body>
<?php 
$number1 = 1 ;
$number2 = 5 ;

echo "The numbers are " . $number1 . " and " . $number2. "<br>";
$resultSum = $number1 + $number2;
$resultSub = $number1 - $number2;
$resultMulti = $number1 * $number2;
$resultDivi = $number1 / $number2;
$area = ($number1 * $number2) / 2;
echo "The sum of  " . $number1 . " + " . $number2 . " = " . $resultSum. "<br>";
echo "The sub of  " . $number1 . " - " . $number2 . " = " . $resultSub. "<br>";
echo "The mul of  " . $number1 . " * " . $number2 . " = " . $resultMulti. "<br>";
echo "The division of  " . $number1 . " / " . $number2 . " = " . $resultDivi. "<br>";

if ($number1 > $number2){
    echo "the " . $number1 . "is greater than " . $number2."<br>";

}
else if ($number2 > $number1) {
    echo "the " . $number2 . " is greater than " . $number1."<br>";
}
else if ($number1 == $number2){
 echo "the number " . $number2 . " is equal to " . $number1."<br>";   
}
"<br>";
if ($number1 > 1 && $number2 > 1) {
echo "The triangle area is " . $area ;
}







?>







</body>