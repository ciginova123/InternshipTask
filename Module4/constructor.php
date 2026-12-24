<?php
    class Student{
        public $name;
        public $age;
        public $city;

        public function __construct($name, $age, $city){
            $this->name = $name;
            $this->age = $age;
            $this->city = $city;

        }

        public function display(){
            echo "Name: ". $this->name."<br>";
            echo "Age: ". $this->age."<br>";
            echo "City: ". $this->city;
        }
    }

    $std = new Student("Arjun",23, "Pune");
    $std->display();
?>