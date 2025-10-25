<?php
require '../db.php';
session_start();

// Check if ID is passed
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die('Invalid project ID.');
}

$id = (int)$_GET['id'];

// Fetch the project from the database
$query = "SELECT * FROM projects WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Project not found.");
}

$project = $result->fetch_assoc();
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo htmlspecialchars($project['title']); ?></title>
        <style>
            body {
                font-family: Arial, sans-serif;
                margin: 0;
                padding: 0;
                text-align: center;
            }

            .content {
                width: 100%;
                height: 700px;
                background-color: #00bcd4;
            }

            h2 {
                font-size: 36px;
                margin-bottom: 20px;
                color: black;
            }

            .project-image {
                width: 90%;
                height: 500px;
                object-fit: cover;
                border-radius: 50px;
                margin-bottom: 20px;
                border: 2px solid black;
            }

            p {
                font-size: 18px;
                color: #fff;
                margin-bottom: 10px;
            }

            .category {
                font-weight: bold;
                margin-bottom: 20px;
                color: #f8f8f8;
            }

            .button-group {
                margin-top: 10px;
                display: flex;
                justify-content: center;
                gap: 20px;
            }

            .btn {
                padding: 12px 30px;
                background-color: #007bff;
                color: white;
                border: none;
                border-radius: 25px;
                font-size: 18px;
                text-decoration: none;
                display: inline-block;
                transition: background-color 0.3s ease;
            }

            .btn:hover {
                background-color: #0056b3;
            }

            .btn-edit {
                background-color: #4CAF50;
            }

            .btn-edit:hover {
                background-color: #388e3c;
            }
        </style>
    </head>
    <body>

        <?php include '../include/nav.php'; ?>

        <div class="content">
            <h2><?php echo htmlspecialchars($project['title']); ?></h2>

            <img class="project-image" src="../Images/<?php echo htmlspecialchars($project['picture']); ?>"
                alt="<?php echo htmlspecialchars($project['title']); ?>">

            <div class="button-group">
                <a href="edit.php?id=<?php echo $project['id']; ?>" class="btn btn-edit">Edit</a>
                <a href="delete.php?id=<?php echo $project['id']; ?>" class="btn btn-edit">Delete</a>
                <a href="index.php" class="btn">Back</a>
            </div>
        </div>

        <?php include '../include/footer.php'; ?>

    </body>
</html>