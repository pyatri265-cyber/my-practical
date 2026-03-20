<?php
echo"--------------------------------------------------------------------------------------------------------------------------------------------------------<br>";
echo"Name:patel yatri<br>";
echo"enrollment number:24082291057<br>";
echo"14) Write a PHP script to demonstrate multiple inheritance using traits<br>";
echo"-------------------------------------------------------------------------------------------------------------------------------------------------------<br>";


//code
  trait TraitA{
    public function messageA(){
        echo"message for TraitA<br>";
    }
}
trait TraitB{
    public function messageB(){
        echo"message for TraitB<br>";
    }
}
class myclass{
    use TraitA,TraitB{
       
    }
}
$obj=new myclass();
$obj->messageA ();
$obj->messageB ();

?>