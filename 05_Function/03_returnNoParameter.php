<?php
function square(){
    $a = 200;
    $area = $a*$a ;
    return $area;
}
echo square()+10000;

// function message (){
//     return "Hello cr" ;
// }
// $message = message();
// echo $message+23;

function triangle(){
    $b =  2;
    $h = 4;
    return 0.5/$b*$h;
}
function cricle(){
    $r = 2; 
    $p = 3.14;
    return  $p*($r*$r);
}
function eclipse(){
    $a = 2;
    $b = 4;
    $p = 3.14;
    return $p*$a*$b;
}
function trapezoip(){
    $a = 10;
    $b = 2;
    $h  = 4;
    return ($a*$b)/12*$h;
}
function rectangle(){
    $w = 4;
    $h = 2;
    return ($w*$h);
}
echo triangle(), "<br>";
echo cricle(), "<br>";
echo eclipse(), "<br>";
echo trapezoip(), "<br>";
echo rectangle(), "<br>";







?>