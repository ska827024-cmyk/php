<?php
/*
$arrayName = [
        "key1" => value1,
        "key2" => value2,
        ........
];
*/
$teacher = [
        "id" => "001",
        "name" => "BOBO",
        "gender" => "Female",
        "age" => "24",
        "phone" => "098765432",
        "address" => "PV",
        "subject" => "Database",
        "salary" => "1500$",
];
// update
$teacher['name']= "som bo";
// add element
$teacher['email']="sombo123@gmail.com";
echo "ID : ".$teacher['id']."<br>";
echo "Name : ".$teacher['name']."<br>";
echo "Gender : ".$teacher['gender']."<br>";
echo "Age : ".$teacher['age']."<br>";
echo "Phone : ".$teacher['phone']."<br>";
echo "Address : ".$teacher['address']."<br>";
echo "Subject : ".$teacher['subject']."<br>";
echo "Salary : ".$teacher['salary']."<br>";
echo "Email : ".$teacher['email']."<br>";
echo "<hr>";

foreach($teacher as $key => $value){
    echo $key . " : " . $value . "<br>";
}
?>