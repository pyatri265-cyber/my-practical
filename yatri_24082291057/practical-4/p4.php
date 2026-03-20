<?php
echo"--------------------------------------------------------------------------------------------------------------------------------------------------------<br>";
echo"Name:patel yatri<br>";
echo"enrollment number:24082291057<br>";
echo"4) Write a PHP script using switch-case to implement a simple menu-driven or calculator system.<br>";
echo"-------------------------------------------------------------------------------------------------------------------------------------------------------<br>";


//code

$a=10;
$b=5;
$op="+";

switch ($op) {
    case "+":
        echo"addition=".($a+$b);
        break;
    case "-":
        echo"subtraction=".($a-$b);
        break;
    case "*":
        echo"multiplicatin=".($a*$b);
        break;
    case "%":
        echo"remainder=".($a%$b);
        break;
    default:
        echo"invalid operater";
        break;
}



?>