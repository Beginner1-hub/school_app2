<?php
require __DIR__ . '/includes/header.php';
require __DIR__ . '/config/db.php';
require __DIR__ . '/classes/Student.php';

$db = new Database();
$studentObj = new Student($db->pdo);

$id = $_GET['id'] ?? null;
$student = $studentObj->getById($id);

if (!$student) {
    die("Student not found");
}
?>

<div class="container">
<h2>Student Details</h2>
<p><strong>ID:</strong> <?= $student['id'] ?></p>
<p><strong>Student Number:</strong> <?= htmlspecialchars($student['student_number']) ?></p>
<p><strong>Name:</strong> <?= htmlspecialchars($student['first_name'] . " " . $student['last_name']) ?></p>
<p><strong>Email:</strong> <?= htmlspecialchars($student['email']) ?></p>
<p><strong>Course:</strong> <?= htmlspecialchars($student['course']) ?></p>
<p><strong>Level:</strong> <?= htmlspecialchars($student['level']) ?></p>

<a href="index.php">⬅ Back to list</a>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>