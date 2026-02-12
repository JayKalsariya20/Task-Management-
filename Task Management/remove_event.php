<?php
header('Content-Type: application/json');

// Check if the event ID is provided
if (!isset($_GET['id'])) {
    echo json_encode(['status' => 'error', 'message' => 'No event ID provided.']);
    exit;
}

// Database connection (replace with your own connection details)
$host = 'localhost';
$db = 'task_manager';
$user = 'rad';
$pass = 'phnx';

$eventId = intval($_GET['id']); // Securely retrieve the event ID

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Prepare and execute the deletion query
    $stmt = $pdo->prepare('DELETE FROM events WHERE id = :id');
    $stmt->bindParam(':id', $eventId, PDO::PARAM_INT);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        // If the event was successfully deleted
        echo json_encode(['status' => 'success']);
    } else {
        // If no event was found with the provided ID
        echo json_encode(['status' => 'error', 'message' => 'Event not found.']);
    }

} catch (PDOException $e) {
    // Return an error if something goes wrong with the database
    echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
}
?>