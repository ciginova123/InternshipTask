<?php

class Employee
{
    public $id;
    public $emp_name;
    public $emp_dep;
    public $emp_salary;

    public function __construct($id, $emp_name, $emp_dep, $emp_salary)
    {
        $this->id = $id;
        $this->emp_name = $emp_name;
        $this->emp_dep = $emp_dep;
        $this->emp_salary = $emp_salary;
    }

    public function displayDetails()
    {
        echo "Employee ID: " . $this->id . "<br>";
        echo "Employee Name: " . $this->emp_name . "<br>";
        echo "Employee Department: " . $this->emp_dep . "<br>";
        echo "Employee Salary: " . $this->emp_salary . "<br>";
    }
}

$employee = new Employee(1,"Arjun","Developer",40000);
$employee->displayDetails();
?>