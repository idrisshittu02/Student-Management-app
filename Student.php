<?php
/**
 * Student.php — OOP class that handles all database operations for students.
 *
 * This is what "Clean Architecture" looks like in baby form:
 * - The UI files (index.php, create.php, etc.) don't talk to the database directly.
 * - They use this Student class as a middleman.
 * - If we ever switched from MySQL to something else, only this file changes.
 */

class Student
{
    public function __construct(private PDO $pdo) {}

    /**
     * Get every student in the database, newest first.
     * Returns: array of associative arrays
     */
    public function getAll(): array
    {
        $stmt = $this->pdo->query("SELECT * FROM students ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    /**
     * Get one student by their ID.
     * Returns: associative array, or false if not found
     */
    public function getById(int $id): array|false
    {
        $stmt = $this->pdo->prepare("SELECT * FROM students WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Create a new student.
     * Returns: the new student's ID
     */
    public function create(string $fullName, string $email, string $course, float $grade): int
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO students (full_name, email, course, grade) VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([$fullName, $email, $course, $grade]);
        return (int) $this->pdo->lastInsertId();
    }

    /**
     * Update an existing student by ID.
     * Returns: number of rows affected (should be 1 if successful)
     */
    public function update(int $id, string $fullName, string $email, string $course, float $grade): int
    {
        $stmt = $this->pdo->prepare(
            "UPDATE students SET full_name = ?, email = ?, course = ?, grade = ? WHERE id = ?"
        );
        $stmt->execute([$fullName, $email, $course, $grade, $id]);
        return $stmt->rowCount();
    }

    /**
     * Delete a student by ID.
     * Returns: number of rows affected
     */
    public function delete(int $id): int
    {
        $stmt = $this->pdo->prepare("DELETE FROM students WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->rowCount();
    }
}
