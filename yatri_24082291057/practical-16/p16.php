<?php
echo"--------------------------------------------------------------------------------------------------------------------------------------------------------<br>";
echo"Name:patel yatri<br>";
echo"enrollment number:24082291057<br>";
echo"16) Write a PHP script to demonstrate encapsulation using private data members and public getter and setter methods.<br>";
echo"-------------------------------------------------------------------------------------------------------------------------------------------------------<br>";


//code
class student{
    private $name;
    private $age;

    public function setname($n){
        $this->name=$n;
    }
    public function setage($a){
        $this->age=$a;
    }
public function getname(){
       return $this->name;
    }
public function getage(){
       return $this->age;
    }

}
$stud=new student();
$stud->setname("yatri");
$stud->setage(20);

echo"name:".$stud->getname()."<br>";
echo"age:".$stud->getage()."<br>";





?>