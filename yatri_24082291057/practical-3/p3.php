<?php
echo"--------------------------------------------------------------------------------------------------------------------------------------------------------<br>";
echo"Name:patel yatri<br>";
echo"enrollment number:24082291057<br>";
echo"3) Write a PHP script to demonstrate decision making in PHP using if–else and switch–case statements.<br>";
echo"-------------------------------------------------------------------------------------------------------------------------------------------------------<br>";


//code
  $day=2;
  if ($day=="monday"){
    echo"today is monday<br>";
  }
else {
    echo"today is not monday<br>";
}

   switch($day){
    case 1:
        echo"start of week";
        break;
    case 2:
        echo"end of week";
        break;
        default:
        echo"mid week";
   }

?>