<?php

spl_autoload_register(function ($className) {

    require_once "./AutoLoading" . $className . ".php";

});

$student = new Student();

$employee = new Employee();

$student->display();

echo "<br>";

$employee->display();

?>