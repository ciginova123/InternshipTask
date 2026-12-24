<?php

require_once "app/models/Student.php";

class StudentController {

    public function index() {

        $studentModel = new Student();

        $student = $studentModel->getStudent();

        require "app/views/student.php";

    }

}