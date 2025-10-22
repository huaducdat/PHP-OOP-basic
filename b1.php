<?php
class Student
{
    public $name;
    public $age;
    public $grade;

    public function __construct($name, $age, $grade)
    {
        $this->name = $name;
        $this->age = $age;
        $this->grade = $grade;
    }
    public function displayInfo()
    {
        echo "Name: " . $this->name . "<br>";
        echo "Age: " . $this->age . "<br>";
        echo "Grade: " . $this->grade . "<br>";
    }
}

$student1 = new Student("John", 20, "A");
$student2 = new Student("Alice", 19, "B");

$student1->displayInfo();
$student2->displayInfo();