<?php
echo"--------------------------------------------------------------------------------------------------------------------------------------------------------<br>";
echo"Name:patel yatri<br>";
echo"enrollment number:24082291057<br>";
echo"15) Write a PHP script to demonstrate polymorphism using method overriding in PHP.<br>";
echo"-------------------------------------------------------------------------------------------------------------------------------------------------------<br>";


//code
class shapes {
    public function area(){
        echo"area of shapes<br>";
    }
}
class rectangle extends shapes{
    public function area(){
        echo"area of rectangles:".(10*5)."<br>";
    }
}
class circle extends shapes {
    public function area(){
        echo"area of circle:".(3.14*5*5)."<br>";
    }
}
$shapes=array(new rectangle(),new circle());
 foreach ($shapes as $s) {
    $s->area();
 }

?>