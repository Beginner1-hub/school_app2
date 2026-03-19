<?php
require __DIR__ . '/includes/header.php';
require __DIR__ . '/config/db.php';
require __DIR__ . '/classes/Student.php';

// Create database and student objects
$db = new Database();
$studentObj = new Student($db->pdo);

// Fetch all students
$students = $studentObj->getAll();
?>

<div class="container">
<h2>Students</h2>
<a href="create.php">➕ Add Student</a><br><br>

<?php if(isset($_GET['success'])): ?>
<p class="success"><?= htmlspecialchars($_GET['success']) ?></p>
<?php endif; ?>

<table>
<tr>
    <th>ID</th>
    <th>Student No</th>
    <th>Name</th>
    <th>Email</th>
    <th>Course</th>
    <th>Level</th>
    <th>Action</th>
</tr>

<?php foreach($students as $s): ?>
<tr>
    <td><?= $s['id'] ?></td>
    <td><?= htmlspecialchars($s['student_number']) ?></td>
    <td><?= htmlspecialchars($s['first_name'] . " " . $s['last_name']) ?></td>
    <td><?= htmlspecialchars($s['email']) ?></td>
    <td><?= htmlspecialchars($s['course']) ?></td>
    <td><?= htmlspecialchars($s['level']) ?></td>
    <td>
        <a href="show.php?id=<?= $s['id'] ?>">View</a>
        <a href="edit.php?id=<?= $s['id'] ?>">Edit</a>
        <a href="delete.php?id=<?= $s['id'] ?>" onclick="return confirm('Delete?')">Delete</a>
    </td>
</tr>
<?php endforeach; ?>
</table>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>