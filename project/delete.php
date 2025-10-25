<?php
require '../db.php';
session_start();

// Check if ID is passed and valid
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die('Invalid project ID.');
}

$id = (int)$_GET['id'];

// Fetch project to check if it exists and optionally delete image
$query = "SELECT picture FROM projects WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Project not found.");
}

$project = $result->fetch_assoc();

// Optionally delete the image file
$imagePath = "../Images/" . $project['picture'];
if (file_exists($imagePath)) {
    unlink($imagePath);
}

// Delete the project from the database
$deleteQuery = "DELETE FROM projects WHERE id = ?";
$deleteStmt = $conn->prepare($deleteQuery);
$deleteStmt->bind_param("i", $id);

if ($deleteStmt->execute()) {
    // Redirect to index or show a success message
    header("Location: index.php?msg=Project+deleted+successfully");
    exit;
} else {
    echo "Error deleting project: " . $conn->error;
}
?>
