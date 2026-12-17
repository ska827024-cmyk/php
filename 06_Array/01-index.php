<?php

$dogName = ["aoao", "bobo", "coco", "dodo"];

echo $dogName[3]. "<br>";
echo $dogName[0]. "<br>". $dogName[1]. "<br>";
echo "<hr>";

// use for loop 

for ($i = 0; $i<count($dogName); $i++){
    echo 
    "My dog name is ". $dogName[$i]. "<br>";
}
echo "<hr>";

// use foreach loop 

foreach($dogName as $animal){
    echo "My dog name is ". $animal. "<br>";

}
echo "<hr>";

$num = [10, 20, 30, 40, 50, 60, 70, 80, 90, 100];
echo count($num);

echo "<hr>";

// array push
array_push($num, 100);

// array pop
array_pop($num);

// array unshift
array_unshift($num, "Hello cr");

// array shift
array_shift($num);

foreach ($num as $nums){
    echo $nums. "<br>";
}

?>