<?php
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(['success' => false, 'message' => 'Method not allowed'], 405);
}

$input = getJsonInput();
$name = trim($input['name'] ?? '');
$course = trim($input['course'] ?? '');
$yearLevel = (int)($input['year_level'] ?? 0);

$stmt = $pdo->prepare('INSERT INTO students (name, course, year_level) VALUES (:name, :course, :year_level)');
$stmt->execute([
    ':name' => $name,
    ':course' => $course,
    ':year_level' => $yearLevel,
]);

respond([
    'success' => true,
    'message' => 'Student record created successfully',
    'id' => (int)$pdo->lastInsertId(),
], 201);