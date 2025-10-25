<!DOCTYPE html>
<html lang="en">
     <head>
          <meta charset="UTF-8" />
          <meta name="viewport" content="width=device-width, initial-scale=1.0" />
          <title>Education</title>
          <link rel="stylesheet" href="style.css" />
     </head>

     <body>

          <?php include '../include/nav.php'; ?>

          <div class="content">
               <h2>My Education</h2>

               <div class="edu-card">
                    <h3>Bachelor of Science in Information Technology</h3>
                    <p><strong>2023 - Present</strong></p>
                    <div class="edu-details" id="edu1">
                         <p><strong>Camarines Sur Polytechnic Colleges</strong></p>
                         <p><strong>Address:</strong> Nabua, Camarines Sur, Philippines</p>
                    </div>
                    <button class="toggle-btn" onclick="toggleDetails('edu1', this)">See More</button>
               </div>

               <div class="edu-card">
                    <h3>General Academic Strand (GAS)</h3>
                    <p><strong>2021 - 2023</strong></p>
                    <div class="edu-details" id="edu2">
                         <p><strong>Nabua National High School</strong></p>
                         <p><strong>Address:</strong> San Miguel, Nabua, Camarines Sur, Philippines</p>
                    </div>
                    <button class="toggle-btn" onclick="toggleDetails('edu2', this)">See More</button>
               </div>

               <div class="edu-card">
                    <h3>Junior High School</h3>
                    <p><strong>2017 - 2021</strong></p>
                    <div class="edu-details" id="edu3">
                         <p><strong>Salvacion National High School</strong></p>
                         <p><strong>Address:</strong> Salvacion, Bato, Camarines Sur, Philippines</p>
                    </div>
                    <button class="toggle-btn" onclick="toggleDetails('edu3', this)">See More</button>
               </div>

               <div class="edu-card">
                    <h3>Elementary</h3>
                    <p><strong>2011 - 2017</strong></p>
                    <div class="edu-details" id="edu4">
                         <p><strong>Cristo Rey Elementary School</strong></p>
                         <p><strong>Address:</strong> Cristo Rey, Bato, Camarines Sur, Philippines</p>
                    </div>
                    <button class="toggle-btn" onclick="toggleDetails('edu4', this)">See More</button>
               </div>

               <div class="edu-card">
                    <h3>Pre-school</h3>
                    <p><strong>2010 - 2011</strong></p>
                    <div class="edu-details" id="edu5">
                         <p><strong>Nagotgot Elementary School</strong></p>
                         <p><strong>Address:</strong> Nagotgot, Manito, Albay, Philippines</p>
                    </div>
                    <button class="toggle-btn" onclick="toggleDetails('edu5', this)">See More</button>
               </div>

               <div class="edu-card">
                    <h3>Kinder</h3>
                    <p><strong>2009 - 2010</strong></p>
                    <div class="edu-details" id="edu6">
                         <p><strong>Cristo Rey Day Care Center</strong></p>
                         <p><strong>Address:</strong> Cristo Rey, Bato, Camarines Sur, Philippines</p>
                    </div>
                    <button class="toggle-btn" onclick="toggleDetails('edu6', this)">See More</button>
               </div>
          </div>

          <?php include '../include/footer.php'; ?>

          <script>
               function toggleDetails ( id, btn )
               {
                    const section = document.getElementById( id );
                    const isVisible = section.style.display === "block";
                    section.style.display = isVisible ? "none" : "block";
                    btn.textContent = isVisible ? "See More" : "See Less";
               }
          </script>

     </body>
</html>