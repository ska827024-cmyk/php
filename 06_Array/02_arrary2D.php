<?php
// arrayName[row][col];

// $num = [
//     [10, 20, 30, 40, 50],
//     [60, 70, 80, 90, 100],
//     [1, 2, 3, 4, 5],
// ];

// how to access element of array 2D
// echo $num[2][1];


// for($row = 0; $row<count($num); $row++){
//     for($col = 0; $col<count($num[$row]); $col++){
//         echo $num[$row][$col], " ";
//     }
//     echo "<br>";
// }

// foreach($num as $row){
//     foreach($row as $col){
//         echo $col, " " ;
//     }
//     echo "<br>";
// }

$student_List = [
    ["001", "aoao", "f", 50],
    ["002", "bobo", "m", 70],
    ["003", "coco", "f", 90],
    ["004", "dodo", "m", 60],
    ["005", "roro", "f", 100],

];
foreach($student_List as $student){
    foreach($student as $std){
        echo $std,"<br>";
    }
    echo "<hr>";
}

?>