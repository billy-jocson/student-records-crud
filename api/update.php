<?php
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
    respond(['success' => false, 'message' => 'Method not allowed'], 405);
}

$data = getJsonInput();

$id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);
$name = trim($data['name'] ?? '');
$course = trim($data['course'] ?? '');
$year_level = filter_var($data['year_level'] ?? null, FILTER_VALIDATE_INT);

if (!$id || $id <= 0 || $name === '' || $course === '' || $year_level === false || $year_level < 1 || $year_level > 5) {
    respond([
        'success' => false,
        'message' => 'Invalid input. ID, name, course, and year level (1-5) are required.'
    ], 400);
}

try {
    $checkStmt = $pdo->prepare("SELECT id FROM students WHERE id = ?");
    $checkStmt->execute([$id]);
    if (!$checkStmt->fetch()) {
        respond(['success' => false, 'message' => 'Student not found'], 404);
    }

    $stmt = $pdo->prepare("UPDATE students SET name = ?, course = ?, year_level = ? WHERE id = ?");
    $stmt->execute([$name, $course, $year_level, $id]);

    respond(['success' => true, 'message' => 'Student updated successfully'], 200);
} catch (PDOException $e) {
    respond(['success' => false, 'message' => 'Database error while updating student'], 500);
}
