<?php
/**
 * edit.php — Edit an existing student. (the "U" in CRUD)
 *
 * Loaded via URL like: edit.php?id=3
 */

require "db.php";
require "Student.php";

$student = new Student($pdo);

// 1. Get the ID from the URL
$id = (int) ($_GET["id"] ?? 0);
if ($id <= 0) {
    header("Location: index.php?error=" . urlencode("Invalid student ID."));
    exit;
}

// 2. Fetch the student record
$existing = $student->getById($id);
if (!$existing) {
    header("Location: index.php?error=" . urlencode("Student not found."));
    exit;
}

$errors = [];
// Pre-fill form variables with existing data
$fullName = $existing["full_name"];
$email    = $existing["email"];
$course   = $existing["course"];
$grade    = $existing["grade"];

// 3. If the form was submitted, process the update
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fullName = trim($_POST["full_name"] ?? "");
    $email    = trim($_POST["email"] ?? "");
    $course   = trim($_POST["course"] ?? "");
    $grade    = trim($_POST["grade"] ?? "");

    // Same validation as create.php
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

    if (empty($errors)) {
        try {
            $student->update($id, $fullName, $email, $course, (float) $grade);
            header("Location: index.php?success=" . urlencode("Student updated successfully!"));
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() === "23000") {
                $errors[] = "That email is already used by another student.";
            } else {
                $errors[] = "Database error: " . $e->getMessage();
            }
        }
    }
}

require "header.php";
?>

<h1>Edit Student #<?= $id ?></h1>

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
        <button type="submit" class="btn btn-primary">Save Changes</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
    </div>
</form>

<?php require "footer.php"; ?>
