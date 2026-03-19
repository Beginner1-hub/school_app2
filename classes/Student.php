<?php
class Student {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // 1. Get all students
    public function getAll() {
        $stmt = $this->pdo->query("SELECT * FROM students ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    // 2. Get single student by ID
    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM students WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // 3. Add new student
    public function add($student_number, $first_name, $last_name, $email, $course, $level) {
        $stmt = $this->pdo->prepare("INSERT INTO students (student_number, first_name, last_name, email, course, level) VALUES (?, ?, ?, ?, ?, ?)");
        return $stmt->execute([$student_number, $first_name, $last_name, $email, $course, $level]);
    }

    // 4. Update student
    public function update($id, $student_number, $first_name, $last_name, $email, $course, $level) {
        $stmt = $this->pdo->prepare("UPDATE students SET student_number=?, first_name=?, last_name=?, email=?, course=?, level=? WHERE id=?");
        return $stmt->execute([$student_number, $first_name, $last_name, $email, $course, $level, $id]);
    }

    // 5. Delete student
    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM students WHERE id=?");
        return $stmt->execute([$id]);
    }
}