<?php

class Animal{
    public function eat(){
        echo "Animal is eating <br>";
    }
}
class Cat extends Animal{
    function eat(){
        echo "Cat is eating<br>";
    }
}
class Dog extends Cat{
    function eat(){
        echo "Dog is eating<br>";
    }
}
class pig extends Dog{
    function eat(){
        echo "Pig is eating<br>";
    }
}
class Cow extends Animal{}
class Goat extends Animal{}

$a = new Animal();
$c = new Cat();
$d = new Dog();
$p = new Pig();

echo $a->eat();
echo $c->eat();
echo $d->eat();
echo $p->eat();
?>