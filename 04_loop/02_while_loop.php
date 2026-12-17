<?php
// $i = 10;
// while($i<=200){
//     echo $i, "" ;
//     $i+= 10;
// }

$num = 5;
$result  = 1;
while($num >=1){
    $result = $num * $result;
    $result --;

}
echo "5! = 5x4x3x2x1 = 120".$result;
?>