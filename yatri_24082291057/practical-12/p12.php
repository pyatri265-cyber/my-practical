<?php
echo"--------------------------------------------------------------------------------------------------------------------------------------------------------<br>";
echo"Name:patel yatri<br>";
echo"enrollment number:24082291057<br>";
echo"12) Write a PHP script to demonstrate the use of constructor and destructor in PHP.<br>";
echo"-------------------------------------------------------------------------------------------------------------------------------------------------------<br>";


//code
class person{
public $name;

 function __construct($n){
     $this->name = $n;
    echo"construct called<br>";
 }

   function __destruct(){
       echo"destruct called<br>";
    }
    function show(){
        echo"name:".$this->name."<br>";
    }
}
  $p1=new person("yatri");
  $p1->show();
?>