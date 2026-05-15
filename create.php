<?php

require "db.php";
require "Student.php";

$errors = [];
$fullName = $email = $course = "";
$grade = "";

// If the form was submitted (POST request)
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // 1. Read submitted values (always trim to remove accidental whitespace)
    $fullName = trim($_POST["full_name"] ?? "");
    $email    = trim($_POST["email"] ?? "");
    $course   = trim($_POST["course"] ?? "");
    $grade    = trim($_POST["grade"] ?? "");

    // 2. Validate input
    if ($fullName === "") $errors[] = "Full name is required.";
    if ($email === "") {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email format is invalid.";
    }
    if ($course === "") $errors[] = "Course is required.";
    if ($grade === "" || !is_numeric($grade)) {
        $errors[] = "Grade must be a number.";
    } elseif ($grade < 0 || $grade > 100) {
        $errors[] = "Grade must be between 0 and 100.";
    }

    // 3. If no errors, save and redirect
    if (empty($errors)) {
        try {
            $student = new Student($pdo);
            $student->create($fullName, $email, $course, (float) $grade);

            // Redirect to home with success message
            header("Location: index.php?success=" . urlencode("Student added successfully!"));
            exit;
        } catch (PDOException $e) {
            // Most common error: duplicate email (we set the column as UNIQUE)
            if ($e->getCode() === "23000") {
                $errors[] = "That email is already in use.";
            } else {
                $errors[] = "Database error: " . $e->getMessage();
            }
        }
    }
}

require "header.php";
?>

<h1>Add New Student</h1>

<?php if (!empty($errors)): ?>
    <div class="alert alert-error">
        <?php foreach ($errors as $err): ?>
            <div><?= htmlspecialchars($err) ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="POST">
    <label>Full Name</label>
    <input type="text" name="full_name" value="<?= htmlspecialchars($fullName) ?>" required>

    <label>Email</label>
    <input type="email" name="email" value="<?= htmlspecialchars($email) ?>" required>

    <label>Course</label>
    <input type="text" name="course" value="<?= htmlspecialchars($course) ?>" required>

    <label>Grade (0–100)</label>
    <input type="number" name="grade" step="0.01" min="0" max="100" value="<?= htmlspecialchars($grade) ?>" required>

    <div class="actions">
        <button type="submit" class="btn btn-primary">Save Student</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
    </div>
</form>

<?php require "footer.php"; ?>
