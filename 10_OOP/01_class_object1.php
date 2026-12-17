<?php
    class Person{
        public string $name;
        public int $age;
        public string $gender;


        public function __constract(){
            $this->name = "null";
            $this->age = 0;
            $this->gender = "null";

        }
    }

    $p1 = new Person();
    $p1 -> name = "kakkk";   
    $p1 -> age = "19";   
    $p1 -> gender = "Male";   
    echo "name :". $p1->name."<br>";
    echo "age :". $p1->age."<br>";
    echo "gender :". $p1->gender."<br>";



    echo "<hr>";
    
?>