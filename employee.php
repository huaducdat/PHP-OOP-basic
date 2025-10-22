<?php
class Employee
{
    public $empName;
    public $empDept;
    public $empSalary;

    public function __construct($empName, $empDept, $empSalary)
    {
        $this->empName = $empName;
        $this->empDept = $empDept;
        $this->empSalary = $empSalary;
    }

    public function showEmployee()
    {
        echo "Name: " . $this->empName . "<br>";
        echo "Department: " . $this->empDept . "<br>";
        echo "Salary: " . $this->empSalary . "<br>";
    }
}

$emp1 = new Employee("Alice", "HR", 50000);
$emp2 = new Employee("Bob", "IT", 75000);

$emp1->showEmployee();
$emp2->showEmployee();