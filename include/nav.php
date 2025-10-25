<!DOCTYPE html>
<html lang="en">
<head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>My Portfolio</title>
     <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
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

          nav {
               background-color: #004080;
               color: white;
               padding: 1rem 2rem;
               display: flex;
               justify-content: space-between;
               align-items: center;
               position: sticky;
               height: 75px;
               top: 0;
               z-index: 1000;
          }

          nav h1 {
               font-size: 20px;
          }

          nav ul {
               list-style: none;
               display: flex;
               gap: 1.5rem;
          }

          nav ul li a {
               color: white;
               font-weight: 600;
               transition: color 0.3s;
               text-decoration: none;
          }

          nav ul li a:hover {
               color: #ffcc00;
          }

          nav ul li a.active {
               text-decoration: underline;
               color: #ffcc00;
          }

          .hamburger {
               display: none;
               flex-direction: column;
               cursor: pointer;
               gap: 5px;
          }

          .hamburger div {
               width: 25px;
               height: 3px;
               background-color: white;
               border-radius: 2px;
               transition: transform 0.3s, opacity 0.3s;
          }

          .hamburger.close div:nth-child(1) {
               transform: rotate(45deg) translate(5px, 5px);
          }
          .hamburger.close div:nth-child(2) {
               opacity: 0;
          }
          .hamburger.close div:nth-child(3) {
               transform: rotate(-45deg) translate(6px, -6px);
          }

          @media (max-width: 768px) {
               nav ul {
                    position: absolute;
                    top: 75px;
                    right: 0;
                    width: 120px;
                    background-color: #004080;
                    flex-direction: column;
                    align-items: flex-start;
                    padding: 1rem;
                    gap: 1rem;
                    display: none;
                    border-radius: 0 0 0 8px;
                    box-shadow: -2px 2px 10px rgba(0, 0, 0, 0.2);
               }

               nav ul.show {
                    display: flex;
               }

               .hamburger {
                    display: flex;
               }
          }
     </style>
</head>
<body>

     <nav>
          <h1>My Portfolio</h1>
          <div class="hamburger" id="hamburger">
               <div></div>
               <div></div>
               <div></div>
          </div>
          <ul id="nav-links">
               <li><a href="/portfolio/home/">Home</a></li>
               <li><a href="/portfolio/project/">Projects</a></li>
               <li><a href="/portfolio/education/">Education</a></li>
               <li><a href="/portfolio/contact/">Contact</a></li>
          </ul>
     </nav>

     <script>
          document.addEventListener("DOMContentLoaded", function () {
               const links = document.querySelectorAll("nav ul li a");
               const currentPath = window.location.pathname;

               links.forEach(link => {
                    const linkPath = link.getAttribute("href");
                    if (linkPath === currentPath || currentPath === linkPath + "/") {
                         link.classList.add("active");
                    }
               });

               const hamburger = document.getElementById("hamburger");
               const navLinks = document.getElementById("nav-links");

               hamburger.addEventListener("click", () => {
                    navLinks.classList.toggle("show");
                    hamburger.classList.toggle("close");
               });
          });
     </script>

</body>
</html>
