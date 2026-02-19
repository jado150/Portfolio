<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>My Portfolio</title>

  <link rel="stylesheet" href="css/styles.css">
</head>

<body>

<header>

  <nav class="navbar">

    <div class="logo">Jean</div>

    <div class="menu-toggle" id="menuToggle">☰</div>

    <ul class="nav-links" id="navLinks">

      <li><a href="#hero">Home</a></li>
      <li><a href="#about">About</a></li>
      <li><a href="#skills">Skills</a></li>
      <li><a href="#projects">Projects</a></li>
      <li><a href="#calculator">Calculator</a></li>
      <li><a href="#cv">CV</a></li>
      <li><a href="#contact">Contact</a></li>

    </ul>

  </nav>

</header>

<section id="hero">

  <img src="assets/images/jado.jpg" alt="Profile">

  <h1>Iyandemye Jean de Dieu</h1>

  <p class="role">Frontend Developer</p>

  <p class="tagline">Building modern and responsive websites</p>

  <button id="viewWorkBtn">View My Work</button>

</section>


<section id="about">

  <h2>About Me</h2>

  <p>
    I am a Year 2 Computer Science student passionate about web development.
    My goal is to become a professional software engineer.
  </p>

</section>

<section id="skills">

  <h2>Technical Skills</h2>

  <div class="skills-container">

    <div class="skill">HTML</div>
    <div class="skill">CSS</div>
    <div class="skill">JavaScript</div>
    <div class="skill">GitHub</div>
    <div class="skill">Bootstrap</div>

  </div>

</section>


<section id="projects">

  <h2>Projects</h2>

  <div class="projects-container">

    <div class="project-card">

      <img src="assets/images/st.png">

      <h3>Student System</h3>

      <p><b>Problem:</b> Manual student records</p>

      <p><b>Tech:</b> HTML, CSS, PHP</p>

      <a href="https://github.com/jado150">GitHub</a>

    </div>


    <div class="project-card">

      <img src="assets/images/gpa.png">

      <h3>GPA Calculator</h3>

      <p><b>Problem:</b> GPA calculation</p>

      <p><b>Tech:</b> JavaScript</p>

      <a href="https://github.com/jado150">GitHub</a>

    </div>


    <div class="project-card">

      <img src="assets/images/wc.png">

      <h3>Company Website</h3>

      <p><b>Problem:</b> No online presence</p>

      <p><b>Tech:</b> HTML, CSS</p>

      <a href="https://github.com/jado150">GitHub</a>

    </div>

  </div>

</section>

<section id="calculator">

  <h2>GPA Calculator</h2>

  <div class="calculator-box">

    <input type="number" id="mark1" placeholder="Course 1 Mark">

    <input type="number" id="mark2" placeholder="Course 2 Mark">

    <input type="number" id="mark3" placeholder="Course 3 Mark">

    <button id="calcBtn">Calculate GPA</button>

    <p id="gpaResult"></p>

  </div>

</section>



<section id="cv">

  <h2>My CV</h2>

  <a href="assets/cv/cv jado.PDF" download>
    <button>Download CV</button>
  </a>

</section>

<section id="contact">

  <h2>Contact Me</h2>

  <p>Email:jeandedieuiyandemye@gmail.com</p>
  <p>Phone:+250783539548</p>
  <p>GitHub: github.com/jado150</p>

  <form id="contactForm">

    <input type="text" id="name" placeholder="Your Name">

    <input type="email" id="email" placeholder="Your Email">

    <textarea id="message" placeholder="Message"></textarea>

    <button type="submit">Send</button>

  </form>

</section>



<footer>

  <p>© <span id="year"></span> My Portfolio</p>

</footer>



<script src="js/main.js"></script>

</body>
</html>
