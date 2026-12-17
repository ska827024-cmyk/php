<?php
//abstract ka jom nam rbos vea kue mean keyword abstract pi muk 
//abstract method jea abstract mean tea kbal

abstract class Shape{
    abstract public function area();

    function display(){
        echo "This is a shape<br>";
    
    }
}
class Circle extends Shape{
    public function area(){
        $r = 4;
        $area = 3.14 * $r * $r;
        echo "Area of Circle is : ".$area."<br>";

    }
}
class Square extends shape{
    public function area(){
        $s = 2;
        $area = $s * $s;
        echo "Area of Square is : ".$area."<br>";
    }
}

$c = new Circle();
$s = new Square();
$c->area();
$s->area();
?>