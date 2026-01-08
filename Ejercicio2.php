<DOCTYPE html>
    <html lang="en">
        <head>
</head>
<body>
<?php 
$dia = 18;
if ($dia >= 1 && $dia <=7) {
 
    switch ($dia) {
    case '1':
    echo "Today is Monday";
        break;
    case '2':
    echo "Today is Tuesday";
        break;
    case '3':
    echo "Today is Wednesday";
        break;
    case '4':
    echo "Today is Thursday";
        break;
    case '5':
    echo "Today is Friday";
        break;
    case '6':
    echo "Today is Saturday";
        break;
    case '7':
    echo "Today is Sunday";
        break;
    
}   # code...

}else 

echo "The value does not corresponding with any day"








?>







</body>