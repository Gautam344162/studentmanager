<?php
// app/controllers/StudentController.php

require_once __DIR__ . '/../../db.php';
require_once __DIR__ . '/../models/Student.php';

class StudentController
{
    private $students;
    private $blade;

    public function __construct(Student $students, $blade)
    {
        $this->students = $students;
        $this->blade    = $blade;
    }

    // a) list all students
    public function index()
    {
        $all = $this->students->all();
        echo $this->blade->make('students.index', ['students' => $all])->render();
    }

    // b) show create form
    public function create()
    {
        echo $this->blade->make('students.create')->render();
    }

    // c) store new student
    public function store()
    {
        $name   = $_POST['name']   ?? '';
        $email  = $_POST['email']  ?? '';
        $course = $_POST['course'] ?? '';

        $this->students->create($name, $email, $course);
        header('Location: index.php?page=students');
        exit;
    }

    // d) show edit form
    public function edit($id)
    {
        $student = $this->students->find($id);
        echo $this->blade->make('students.edit', ['student' => $student])->render();
    }

    // e) update existing student
    public function update($id)
    {
        $name   = $_POST['name']   ?? '';
        $email  = $_POST['email']  ?? '';
        $course = $_POST['course'] ?? '';

        $this->students->update($id, $name, $email, $course);
        header('Location: index.php?page=students');
        exit;
    }

    // f) delete student
    public function delete($id)
    {
        $this->students->delete($id);
        header('Location: index.php?page=students');
        exit;
    }
}
