<?php
interface Person{
    function walk();
    function eat();
}
interface Teacher{
    function speak();
}
class Student implements Person{
    function walk()
    {
        echo "Student is walking<br>";
    }
    function eat()
    {
        echo "Student is eatting<br>";
    }
    function speak()
    {
        echo "Teacher is speaking sl ke tea eg <br>";
    }

    

}
$std = new Student ();
$std->walk();
$std->eat();
$std->speak();

?>