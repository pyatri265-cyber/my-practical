<?php
echo"--------------------------------------------------------------------------------------------------------------------------------------------------------<br>";
echo"Name:patel yatri<br>";
echo"enrollment number:24082291057<br>";
echo"13) Write a PHP script to demonstrate inheritance and method overriding in PHP.<br>";
echo"-------------------------------------------------------------------------------------------------------------------------------------------------------<br>";


//code
class animal{
    public function sound(){
        echo"animal makes a sound<br>";
    }
}
class dog extends animal{
    public function sound(){
    echo"dog braks<br>";
    }

}



$animal=new animal();
$animal->sound();

$dog=new dog();
$dog->sound();




?>