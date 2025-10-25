<!DOCTYPE html>
<html lang="en">
     <head>
          <meta charset="UTF-8">
          <title>Footer Only</title>
          <style>
               * {
                    margin: 0;
                    padding: 0;
                    box-sizing: border-box;
               }

               body {
                    font-family: 'Inter', sans-serif;
                    background-color: #f9f9f9;
                    line-height: 1.6;
               }

               footer {
                    background-color: #004080;
                    color: white;
                    text-align: center;
                    padding: 1rem 2rem;
                    height: 75px;
               }

               footer p {
                    margin: 0.5rem 0;
                    font-size: 0.95rem;
                    color: #ddd;
               }

               footer a {
                    color: #ffcc00;
                    text-decoration: none;
                    font-weight: 500;
               }

               footer a:hover {
                    text-decoration: underline;
               }
          </style>
     </head>
     <body>
          
          <footer>
               <p>&copy; <?php echo date("Y"); ?> All rights reserved by Toldanes, John Michael.</p>
          </footer>

     </body>
</html>