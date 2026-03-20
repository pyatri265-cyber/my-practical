<?php
echo"--------------------------------------------------------------------------------------------------------------------------------------------------------<br>";
echo"Name:patel yatri<br>";
echo"enrollment number:24082291057<br>";
echo"6) Write a PHP script to demonstrate the use of while, do-while and foreach loops.<br>";
echo"-------------------------------------------------------------------------------------------------------------------------------------------------------<br>";


//code

$i=1;
while($i<=3){
    echo"while:$i<br>";
    $i++;
}

$j=1;
do{
    echo"do-while:$j<br>";
    $j++;
}while ($j<=3);
   $Fruits=array("APPLE","BANANA","MANGO");
   foreach ($Fruits as $f) {
    echo"fruits:$f<br>";
   }


?>