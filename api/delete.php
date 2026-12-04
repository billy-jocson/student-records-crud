<?php
// Member 5: Delete feature
require_once '../config/db.php';

// Only allow DELETE
if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    respond(['success' => false, 'message' => 'Method not allowed'], 405);
}

// Read the JSON body
$input = getJsonInput();
$id = (int) ($input['id'] ?? 0);

if ($id <= 0) {
    respond(['success' => false, 'message' => 'Invalid id'], 400);
}

// Delete with a prepared statement
$stmt = $pdo->prepare('DELETE FROM students WHERE id = ?');
$stmt->execute([$id]);

// If no row was deleted, the id does not exist
if ($stmt->rowCount() === 0) {
    respond(['success' => false, 'message' => 'Student not found'], 404);
}

respond(['success' => true]);