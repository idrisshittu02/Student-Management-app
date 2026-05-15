<?php
/**
 * delete.php — Deletes a student and redirects back to the list. (the "D" in CRUD)
 *
 * via the JavaScript confirm() popup.
 */

require "db.php";
require "Student.php";

$id = (int) ($_GET["id"] ?? 0);
if ($id <= 0) {
    header("Location: index.php?error=" . urlencode("Invalid student ID."));
    exit;
}

$student = new Student($pdo);
$rowsDeleted = $student->delete($id);

if ($rowsDeleted > 0) {
    header("Location: index.php?success=" . urlencode("Student deleted successfully."));
} else {
    header("Location: index.php?error=" . urlencode("Student not found or already deleted."));
}
exit;
