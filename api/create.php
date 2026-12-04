<?php

require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(['success' => false, 'message' => 'Method not allowed'], 405);
}

$input = getJsonInput();
$name = trim($input['name'] ?? '');
$course = trim($input['course'] ?? '');
$yearLevel = filter_var($input['year_level'] ?? null, FILTER_VALIDATE_INT);

if ($name === '' || $course === '' || $yearLevel === false || $yearLevel < 1 || $yearLevel > 5) {
    respond([
        'success' => false,
        'message' => 'Valid name, course, and year level (1-5) are required',
    ], 400);
}

try {
    $stmt = $pdo->prepare('INSERT INTO students (name, course, year_level) VALUES (:name, :course, :year_level)');
    $stmt->execute([
        ':name' => $name,
        ':course' => $course,
        ':year_level' => $yearLevel,
    ]);

    $id = (int)$pdo->lastInsertId();
    $fetch = $pdo->prepare('SELECT id, name, course, year_level, created_at FROM students WHERE id = :id');
    $fetch->execute([':id' => $id]);

    respond([
        'success' => true,
        'message' => 'Student record created successfully',
        'data' => $fetch->fetch(),
    ], 201);
} catch (PDOException $e) {
    respond(['success' => false, 'message' => 'Failed to create student record'], 500);
}

