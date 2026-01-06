<?php
// app/models/Student.php

class Student
{
    private $db;

    public function __construct(mysqli $db)
    {
        $this->db = $db;
    }

    // a() Get all students
    public function all()
    {
        $sql = "SELECT * FROM student";
        $result = $this->db->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    // b) Get single student by ID
    public function find($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM student WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // c) Create new student
    public function create($name, $email, $course)
    {
        $stmt = $this->db->prepare(
            "INSERT INTO student (name, email, course) VALUES (?, ?, ?)"
        );
        $stmt->bind_param("sss", $name, $email, $course);
        return $stmt->execute();
    }

    // d) Update existing student
    public function update($id, $name, $email, $course)
    {
        $stmt = $this->db->prepare(
            "UPDATE student SET name = ?, email = ?, course = ? WHERE id = ?"
        );
        $stmt->bind_param("sssi", $name, $email, $course, $id);
        return $stmt->execute();
    }

    // e) Delete a student
    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM student WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
