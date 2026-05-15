<?php
/**
 * index.php — Home page. Lists all students. (the "R" in CRUD)
 */

require "db.php";
require "Student.php";

$student = new Student($pdo);
$students = $student->getAll();

// Read flash messages from the URL (set by other pages after redirect)
$success = $_GET["success"] ?? null;
$error   = $_GET["error"]   ?? null;

require "header.php";
?>

<h1>All Students</h1>

<?php if ($success): ?>
    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<?php if (count($students) === 0): ?>
    <div class="empty">
        <p>No students yet.</p>
        <a href="create.php" class="btn btn-primary">Add the first one</a>
    </div>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Course</th>
                <th>Grade</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($students as $s): ?>
                <tr>
                    <td><?= $s["id"] ?></td>
                    <td><?= htmlspecialchars($s["full_name"]) ?></td>
                    <td><?= htmlspecialchars($s["email"]) ?></td>
                    <td><?= htmlspecialchars($s["course"]) ?></td>
                    <td><?= number_format($s["grade"], 2) ?></td>
                    <td class="actions">
                        <a href="edit.php?id=<?= $s["id"] ?>" class="btn btn-warning">Edit</a>
                        <a href="delete.php?id=<?= $s["id"] ?>"
                           class="btn btn-danger"
                           onclick="return confirm('Are you sure you want to delete this student?')">
                            Delete
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php require "footer.php"; ?>
