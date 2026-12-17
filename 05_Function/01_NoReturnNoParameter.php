
<?php

/*
1. No Return function with no paramente 
    Syntax 

    Function functionName(){
        block of code ; 
    }

*/

// function Greet (){
//     echo "<h1> Hello love 😎</h1>";
// }
// Greet();
// Greet();
// Greet();
// Greet();

function rectangle(){
    $widht = 200;
    $height = 300;
    $area = $widht*$height;
    echo"<h1>The area of rectangle is : $area.</h1>";
}

function square (){
    $a = 4 ;
    $area1 = $a * $a ;
    echo"<h1>The area of square is : $area1.</h1>";
}

function Triangle (){
    $b = 2;
    $h = 4;
    $area2 = 0.5*($b * $h);
    echo"<h1>Area of triangle is : $area2.</h1>";
}

function Cricle (){
    $r = 10;
    $p = 3.14;
    $area3 = $p*($r*$r);
    echo"<h1>Area of cricle is : $area3.</h1>";
}

function Eclipse (){
    $b= 2;
    $a = 10;
    $p = 3.14;
    $area4 = $p*$a*$b;
    echo"<h1>Area of eclispe is : $area4.</h1>";
}

function Trapezoid (){
    $a = 10;
    $b = 2;
    $h = 2;
    $area4 = ($a*$b)/12*$h;
    echo"<h1>Area of trapezoid is : $area4.</h1>";
}
rectangle();
square();
Triangle ();
Cricle ();
Eclipse ();
Trapezoid ();








?>


