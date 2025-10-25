<?php
require '../db.php';
session_start();

// Validate and get project ID from URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die('Invalid or missing project ID.');
}

$id = (int)$_GET['id'];

// Fetch existing project data
$query = "SELECT * FROM projects WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Project not found.");
}

$project = $result->fetch_assoc();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $newPicture = $_FILES['picture'];

    // Validate title
    if (empty($title)) {
        die('Title cannot be empty.');
    }

    // If a new picture is uploaded
    if (!empty($newPicture['name'])) {
        $targetDir = "../Images/";
        $filename = basename($newPicture["name"]);
        $targetFile = $targetDir . $filename;

        // Optionally: validate file type/size here

        if (move_uploaded_file($newPicture["tmp_name"], $targetFile)) {
            // Update with image
            $update = "UPDATE projects SET title = ?, picture = ? WHERE id = ?";
            $stmt = $conn->prepare($update);
            $stmt->bind_param("ssi", $title, $filename, $id);
        } else {
            die("Image upload failed.");
        }
    } else {
        // Update only title
        $update = "UPDATE projects SET title = ? WHERE id = ?";
        $stmt = $conn->prepare($update);
        $stmt->bind_param("si", $title, $id);
    }

    // Execute update and redirect
    if ($stmt->execute()) {
        header("Location: view.php?id=" . $id); // ✅ pass ID on redirect
        exit;
    } else {
        echo "Update failed: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Project</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f0f4f7;
        }

        .content {
            width: 100%;
            min-height: 100vh;
            background: linear-gradient(to right, #00bcd4, #0097a7);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 0;
        }

        .form-section {
            background-color: #fff;
            padding: 40px;
            border-radius: 16px;
            width: 550px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .form-section h2 {
            margin-bottom: 30px;
            font-size: 28px;
            color: #333;
            text-align: center;
        }

        .form-section label {
            display: block;
            margin-bottom: 15px;
            color: #333;
            font-weight: bold;
            font-size: 20px;
        }

        .form-section input[type="text"],
        .form-section textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            margin-top: 6px;
            font-size: 16px;
        }

        .form-section input[type="file"] {
            margin-top: 10px;
            font-size: 14px;
        }

        .current-image {
            margin: 20px 0;
            text-align: center;
        }

        .current-image img {
            width: 90%;
            height: 300px;
            border-radius: 10px;
            border: 2px solid black;
        }

        .button-group {
            margin-top: 30px;
            display: flex;
            justify-content: space-between;
        }

        .btn {
            padding: 12px 24px;
            font-size: 16px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .btn-update {
            background-color: #4CAF50;
            color: white;
        }

        .btn-update:hover {
            background-color: #45a049;
        }

        .btn-cancel {
            background-color: #f44336;
            color: white;
        }

        .btn-cancel:hover {
            background-color: #d32f2f;
        }
    </style>
</head>
<body>
    <?php include '../include/nav.php'; ?>

    <div class="content">
        <section class="form-section">
            <h2>Edit Project</h2>
            <form action="" method="post" enctype="multipart/form-data">
                <label>Title:
                    <input type="text" name="title" value="<?php echo htmlspecialchars($project['title']); ?>" required>
                </label>

                <label>Upload New Image:
                    <input type="file" name="picture">
                </label>

                <?php if (!empty($project['picture'])): ?>
                <div class="current-image">
                    <p>Current Image:</p>
                    <img src="../Images/<?php echo htmlspecialchars($project['picture']); ?>" alt="Current Project Image">
                </div>
                <?php endif; ?>

                <div class="button-group">
                    <button type="submit" class="btn btn-update">Update Project</button>
                    <a href="view.php?id=<?php echo $id; ?>" class="btn btn-cancel">Cancel</a>
                </div>
            </form>
        </section>
    </div>

    <?php include '../include/footer.php'; ?>
</body>
</html>
