
<?php

// - Person class, Super class, Base class 
// - child class, Sub class, Derived class
// extends keyword is used to inheritance the properties and menthod

// type of inheritance : 
// 1. Single inheritance 
// 2. Multiple level inheritance
// 3. Hirachical inheritance 
// 4. Multiple inheritance


class Person{
    public string $name;
    public int $age;
    public string $gender;

}
class Student extends Person{
    public string $id;
    public string $score;
    public string $semaster;

}
$p = new Person();
$std = new Student();
$p-> name = "bobo";
$p-> age = 20;
$p-> gender= "female";

$std-> name = "Dodo" ;
$std-> age = 19 ;
$std-> gender = "male" ;
$std-> id = 001 ;
$std-> score = 80.50 ;
$std-> semaster = "5th" ;

echo "=================<||PERSON||>===================<br>";
echo "Name :".$p->name."<br>";
echo "Age :".$p->age."<br>";
echo "Gender :".$p->gender."<br>";
echo "=====================<||>===================<br>";

echo "=================<||STUDENT||>===================<br>";
echo "Name :".$std->name."<br>";
echo "Age :".$std->age."<br>";
echo "Gender :".$std->gender."<br>";
echo "ID :".$std->id."<br>";
echo "Score :".$std->score."<br>";
echo "Semaster :".$std->semaster."<br>";
echo "=====================<||>===================<br>";


?>