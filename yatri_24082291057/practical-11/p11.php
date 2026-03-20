<?php
echo"--------------------------------------------------------------------------------------------------------------------------------------------------------<br>";
echo"Name:patel yatri<br>";
echo"enrollment number:24082291057<br>";
echo"11) Write a PHP script to demonstrate the concept of class and object in PHP.<br>";
echo"-------------------------------------------------------------------------------------------------------------------------------------------------------<br>";


//code
class student{
    public $name;
    public $age;
    function setdata($n,$a){
        $this->name=$n;
        $this->age=$a;
    }  
        function display(){
            echo"name=".$this->name."<br>";
            echo"age=".$this->age."<br>";
        }
}


   $stu=new student();
   $stu->setdata("yatri",20);
   $stu->display();

?>