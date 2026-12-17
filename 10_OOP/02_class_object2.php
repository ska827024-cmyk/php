
<?php
// class Student {
//     public string $name;
//     public int $age;
//     public string $gender;
//     public float $marks;

//     public function __construct(string $name, int $age, string $gender, float $marks) {
//         $this->name = $name;
//         $this->age = $age;
//         $this->gender = $gender;
//         $this->marks = $marks;
//     }
// }


// $std = new Student("kaka", 20, "Female", 90.99);


// echo "Name: " . $std->name . "<br>";
// echo "Age: " . $std->age . "<br>";
// echo "Gender: " . $std->gender . "<br>";
// echo "Marks: " . $std->marks . "<br>";


class Student {
    public string $name;
    public int $age;
    public string $gender;
    public float $marks;

    // Constructor
    public function __construct(string $name="", int $age=0, string $gender="", float $marks=50) {
        $this->name = $name;
        $this->age = $age;
        $this->gender = $gender;
        $this->marks = $marks;
    }
}

// Create Object
$std = new Student("kaka",  "Female" );

// Display Information
echo "Name: " . $std->name . "<br>";
echo "Age: " . $std->age . "<br>";
echo "Gender: " . $std->gender . "<br>";
echo "Marks: " . $std->marks . "<br>";
?>

