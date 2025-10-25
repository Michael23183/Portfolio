<?php
require '../db.php';
session_start();

// Fetch all videos from the database
$query = "SELECT * FROM projects";
$result = $conn->query($query);

// Check for errors in the query
if (!$result) {
    die("Database query failed: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
     <head>
          <meta charset="UTF-8">
          <meta name="viewport" content="width=device-width, initial-scale=1.0">
          <title>Projects</title>
          <style>
               body {
                    font-family: Arial, sans-serif;
                    margin: 0;
                    padding: 0;
               }

               .library {
                    width: 100%;
                    height: auto;
                    padding: 20px;
                    background: #00bcd4;
               }

               h2 {
                    font-size: 50px;
                    color: black;
                    text-align: center;
               }

               .grid {
                    display: flex;
                    flex-wrap: wrap;
                    justify-content: center;
                    gap: 60px;
               }

               .card {
                    overflow: hidden;
                    width: 333px;
                    height: 350px;
                    transition: transform 0.3s ease;
                    background-color: #004080;
                    border-radius: 50px;
                    border: 2px solid black;
               }

               .card:hover {
                    transform: scale(1.03);
               }

               .card img {
                    width: 100%;
                    height: 90%;
                    object-fit: cover;
                    border-top-left-radius: 15px;
                    border-top-right-radius: 15px;
               }

               .card h3 {
                    margin-top: 0;
                    font-size: 18px;
                    color: black;
                    text-align: center;
               }

               a {
                    text-decoration: none;
               }

               .button-group {
                    margin-top: 20px;
                    display: flex;
                    justify-content: center;
                    gap: 20px;
               }

               .btn {
                    padding: 12px 30px;
                    background-color: #4CAF50;
                    color: white;
                    border: none;
                    border-radius: 25px;
                    font-size: 18px;
                    text-decoration: none;
                    display: inline-block;
                    transition: background-color 0.3s ease;
               }

               @media (max-width: 768px) {
                    .card {
                         border: 2px solid black;
                         overflow: hidden;
                         width: 450px;
                         height: 350px;
                         transition: transform 0.3s ease;
                         background-color: #004080;
                         border-radius: 50px;
                    }
               }
          </style>
     </head>
     <body>

          <?php include '../include/nav.php'; ?>

          <section class="library">
               <h2>Projects</h2>
               <div class="grid">
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="card">
                         <a href="view.php?id=<?php echo $row['id']; ?> ">
                              <img src="../Images/<?php echo htmlspecialchars($row['picture']); ?>"
                                   alt="<?php echo htmlspecialchars($row['title']); ?>">
                              <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                         </a>
                    </div>
                    <?php endwhile; ?>
               </div>

               <div class="button-group">
                    <a href="add.php" class="btn">Add</a>
               </div>
          </section>

          <?php include '../include/footer.php'; ?>

     </body>
</html>