<?php

$students = [
    [
        "id" => "001",
        "name"=> "Aoao",
        "gender" => "male",
        "age" => "20",
        "subject" => "python",
        "score" => "90"
    ],
    [
        "id" => "002",
        "name"=> "Bobo",
        "gender" => "female",
        "age" => "22",
        "subject" => "php",
        "score" => "95"
    ],

];
echo $students[0]['subject'];
echo "<hr>";

foreach($students as $key =>$value){
    echo  $value['id'] ."<br>";
    echo  $value['name'] ."<br>";
    echo  $value['gender'] ."<br>";
    echo  $value['age'] ."<br>";
    echo  $value['subject'] ."<br>";
    echo  $value['score'] ."<br>";

    echo "<hr>";
}

?>