<?php
require '../db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST['title']);

    // Handle image upload
    $pic = $_FILES['pic']['name'];
    $target = "../Images/" . basename($pic);

    if (move_uploaded_file($_FILES['pic']['tmp_name'], $target)) {
        // Insert into `pro` table
        $stmt = $conn->prepare("INSERT INTO projects (title, picture) VALUES (?, ?)");
        if ($stmt === false) {
            die("Prepare failed: " . $conn->error);
        }
        $stmt->bind_param("ss", $title, $pic);
        $execute_ok = $stmt->execute();
        if (!$execute_ok) {
            die("Execute failed: " . $stmt->error);
        }
        $stmt->close();

        header("Location: index.php");
        exit;
    } else {
        die("Failed to move uploaded file.");
    }
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Add Project</title>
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

            .form-section h1 {
                margin-bottom: 30px;
                font-size: 28px;
                color: #333;
                text-align: center;
            }

            .form-section label {
                display: block;
                margin-bottom: 15px;
                color: #333;
                font-weight: 500;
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
                width: 50%;
                max-height: 200px;
                border-radius: 10px;
                border: 1px solid #ccc;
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
                <h1>Add Project</h1>
                <form action="" method="post" enctype="multipart/form-data">
                    <label>Title:
                        <input type="text" name="title" required>
                    </label>

                    <label>
                        Image:
                        <input type="file" name="pic" accept="Image/*" required>
                    </label>

                    <div class="button-group">
                        <button type="submit" class="btn btn-update">Add Project</button>
                        <a href="index.php" class="btn btn-cancel">Cancel</a>
                    </div>
                </form>
            </section>
        </div>

        <?php include '../include/footer.php'; ?>
    </body>
</html>