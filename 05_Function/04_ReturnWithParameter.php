<?php
function cricle (float  $r){
    return 3.14*$r*$r;
}
function square(float $a){
    return $a*$a;
}
function triangle(float $b, float $h ){
   return 0.5*$b*$h;

}
function rectangle(float $w,float $h){
    return $w*$h;
}
function eclipse(float $b, float $a, float $p){
    return $p*$a*$b;

}
function trapezoip(float $b, float $a, float $h){
    return ($a*$b)*0.5*$h;

}

echo cricle(20), "<br>";;
echo square(4), "<br>";;
echo triangle(0,5, 2, 4), "<br>";
echo rectangle(4, 6), "<br>";
echo eclipse(3.14, 10, 4), "<br>";
echo trapezoip(2,4,4), "<br>";

?>