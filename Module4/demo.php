<?php
    class student{
        public $name;
        public $age;
        public $city;

        public function display(){
            echo "Name: ".$this->name."<br>";
            echo "Age: ". $this->age. "<br>";
            echo "city: ". $this->city;

        }
    }

    $student1 = new student();

    $student1->name = "Arjun";
    $student1->age = 23;
    $student1->city = "Pune";

    $student1->display();    
?>