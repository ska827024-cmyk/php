<?php
// function rectangle(float $w, float $h){
//     $area = $w*$h;
//     echo"<h1>Area = $area</h1>";
// }
// rectangle(50,100);
// rectangle(100,200);
// rectangle(200,100);

function square(int $a ){
    $area = $a*$a;
    echo"<h1>Area of square is = $area</h1>";
}
function triangle(int $b, int $h ){
    $area1 =0.5*$b*$h;
    echo"<h1>Area of triangle is = $area1</h1>";
}
function cricle(int $r, int $p){
    $area2 = $p*($r*$r);
    echo"<h1>Area of cricle is = $area2</h1>";
}
function eclipse(int $b, int $a, int $p){
    $area3 = $p*$a*$b;
    echo"<h1>Area of  eclipse is = $area3</h1>";
}
function trapezoid(int $b, int $a, int $h){
    $area4 = ($a*$b)*0.5*$h;
    echo"<h1>Area of  trapezoid is = $area4</h1>";
}

square(2);
triangle(0.5, 2, 4);
cricle(10, 3.14);
eclipse(3.14, 10, 2);
trapezoid(10, 2, 2);

<style></style>

?>
