<?php
    class Animal{
        public function eat(){
            echo "Animal is eating<br>";
        }
    }
    class dog extends Animal{
        public function bark(){
            echo "dog is barking";
        }
    }

    $dog = new dog();
    $dog->eat();
    $dog->bark();
?>