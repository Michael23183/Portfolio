<?php
$name = "I'm Toldanes, John Michael!";
$info = "I'm a third-year IT student passionate about coding, aiming to become
          a professional developer by building strong programming skills and
          gaining hands-on experience.";
?>

<!DOCTYPE html>
<html lang="en">
     <head>
          <meta charset="UTF-8">
          <meta name="viewport" content="width=device-width, initial-scale=1.0">
          <title>Home</title>
          <link rel="stylesheet" href="style.css">
     </head>
     <body>
          <?php include '../include/nav.php'; ?>

          <div class="container">
               <div class="image-box">
                    <img src="FB_IMG_1688771372258.jpg" alt="Image">
               </div>
               <div class="info-box">
                    <h2><?php echo htmlspecialchars($name); ?></h2>
                    <p>"<?php echo htmlspecialchars($info); ?>"</p>
                    <div class="button-group">
                         <a href="../project/" class="btn">Projects</a>
                         <a href="../contact/" class="btn">Get in Touch</a>
                    </div>
               </div>
          </div>

          <?php include '../include/footer.php'; ?>
     </body>
</html>