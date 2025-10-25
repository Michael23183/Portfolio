<?php
include '../db.php'; // provides $conn

$success = '';
$error = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $subject = htmlspecialchars(trim($_POST['subject']));
    $message = htmlspecialchars(trim($_POST['message']));

    if (!empty($name) && !empty($email) && !empty($subject) && !empty($message)) {
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {

            $stmt = $conn->prepare("INSERT INTO messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
            if ($stmt) {
                $stmt->bind_param("ssss", $name, $email, $subject, $message);
                if ($stmt->execute()) {
                    $success = "Message saved successfully!";
                    $name = $email = $subject = $message = '';
                } else {
                    $error = "Failed to save message: " . $stmt->error;
                }
                $stmt->close();
            } else {
                $error = "Prepare failed: " . $conn->error;
            }

        } else {
            $error = "Invalid email address.";
        }
    } else {
        $error = "All fields are required.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Contact</title>
    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</head>
<body>

    <?php include '../include/nav.php'; ?>

    <main>
        <!-- Contact Information -->
        <section class="left">
            <h2>Contact</h2>
            <div class="info">
                <p>
                      <i class="fab fa-facebook-f"></i> John Michael Moral Toldanes
                </p>
                <p>
                      <i class="fab fa-instagram"></i> John Michael Toldanes
                </p>
                <p>
                      <i class="fas fa-envelope"></i> johnmichaeltoldanes8@gmail.com
                </p>
                <p>
                    <i class="fas fa-phone"></i> +63 991 682 6907
                </p>
                <p>
                    <i class="fas fa-map-marker-alt"></i> Zone 3, Cristo Rey, Bato, Camarines Sur
                </p>
            </div>
        </section>

        <!-- Contact Form -->
        <section class="right">
            <?php if ($success): ?>
                <p style="color: green; font-weight: bold;"><?php echo $success; ?></p>
            <?php elseif ($error): ?>
                <p style="color: red; font-weight: bold;"><?php echo $error; ?></p>
            <?php endif; ?>

            <form action="index.php" method="post">
                <input type="text" id="name" name="name" placeholder="Your Name" required
                    value="<?php echo isset($name) ? $name : ''; ?>">

                <input type="email" id="email" name="email" placeholder="Your Email" required
                    value="<?php echo isset($email) ? $email : ''; ?>">

                <input type="text" id="subject" name="subject" placeholder="Subject" required
                    value="<?php echo isset($subject) ? $subject : ''; ?>">

                <textarea id="message" name="message" rows="5" placeholder="Type your message here..." required><?php
                    echo isset($message) ? $message : '';
                ?></textarea>

                <button type="submit">Send Message</button>
            </form>
        </section>
    </main>

    <?php include '../include/footer.php'; ?>

</body>
</html>
