<?php
require __DIR__ . '/includes/header.php';
require __DIR__ . '/config/db.php';
require __DIR__ . '/classes/Student.php';

$db = new Database();
$studentObj = new Student($db->pdo);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $studentObj->add(
        $_POST['student_number'] ?? '',
        $_POST['first_name'] ?? '',
        $_POST['last_name'] ?? '',
        $_POST['email'] ?? '',
        $_POST['course'] ?? '',
        $_POST['level'] ?? ''
    );
    header("Location: index.php?success=Student added successfully");
    exit;
}
?>

<div class="container">
<h2>Add Student</h2>

<form method="post">
    <label>Student Number</label><br>
    <input type="text" name="student_number" required><br>

    <label>First Name</label><br>
    <input type="text" name="first_name" required><br>

    <label>Last Name</label><br>
    <input type="text" name="last_name" required><br>

    <label>Email</label><br>
    <input type="email" name="email" required><br>

    <label>Course</label><br>
    <input type="text" name="course" required><br>

    <label>Level</label><br>
    <input type="text" name="level" required><br><br>

    <button type="submit">Add Student</button>
</form>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>