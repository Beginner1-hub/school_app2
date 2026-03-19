<?php
require __DIR__ . '/config/db.php';
require __DIR__ . '/classes/Student.php';

$db = new Database();
$studentObj = new Student($db->pdo);

$id = $_GET['id'] ?? null;

if ($id) {
    $studentObj->delete($id);
    header("Location: index.php?success=Student deleted successfully");
    exit;
} else {
    die("No student ID provided");
}