<?php
echo"--------------------------------------------------------------------------------------------------------------------------------------------------------<br>";
echo"Name:patel yatri<br>";
echo"enrollment number:24082291057<br>";
echo"10) Write a PHP script to create associative arrays and apply sorting functions such as asort()and ksort().<br>";
echo"-------------------------------------------------------------------------------------------------------------------------------------------------------<br>";


//code
$marks_array=array("yatri"=>85,"amit"=>90,"riya"=>80);
  asort($marks_array);
  echo"after asort:<br>";
   foreach($marks_array as $name=>$mark){
    echo $name."=" .$mark."<br>";
   }
    ksort($marks_array);
    echo"after ksort:<br>";
     foreach($marks_array as $name=>$mark){
        echo $name."=" .$mark."<br>";
     }
?>