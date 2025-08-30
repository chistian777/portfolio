

  <!-- Education Section -->
  <section class="education-section" id="education">
    <h2 class="section-title">Education</h2>
    <div class="education-container">
      <div class="edu-card">
        <i class="fa-solid fa-graduation-cap edu-icon"></i>
        <div>
          <h3>3rd Year BS Computer Science</h3>
          <p>University of St. La Sallee</p>
          <span>2022 - 2025 present</span>
          <p>Relevant Coursework: Data Structures and Algorithms, Object-Oriented Programming, Unity 2D,3D , Database Management Systems, Web Developer.</p>
        
        </div>
      </div>
      <div class="edu-card">
        <i class="fa-solid fa-school edu-icon"></i>
        <div>
          <h3>Senior High School</h3>
          <p>FR. GRATIAN MURRAY, AFSC INTEGRATED SCHOOL</p>
          <span>2020 - 2022</span>
          <p> TVL- Technical-Vocational-Livelihood.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- About Section -->
  <section class="about-section" id="about">
    <div class="about-container">
      <div class="about-content">
        <h2>About <span>Me</span></h2>
        <p>
        "Hi! I'm Christian Berny G, Javellana, a Computer Science student with a passion for building interactive experiences and exploring creative coding. I'm an aspiring web developer and a 3D artist who enjoys bringing ideas to life, from crafting responsive websites with modern web technologies to designing immersive environments in Blender and Unity. I love to learn and am always looking for the next challenge."
        </p>
        <ul class="about-list">
          <li><b>Location:</b> Bacolod City, Negros Occidental, Philippines</li>
          <li><b>Interests:</b> Coding,Unity, 3D modeling, Learning new tech</li>
          <li><b>Current Goal:</b> Mastering modern web development,Unity and Blender</li>
        </ul>
      </div>
    </div>
  </section>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Portfolio Website</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <a href="#" class="logo">My Portfolio</a>
    <nav>
      <a href="#home" class="active">Home</a>
      <a href="#skills">Skills</a>
      <a href="#education">Education</a>
      <a href="#about">About</a>
      <a href="#contact">Contact</a>
    </nav>
  </header>

  <!-- Home Section -->
  <section class="home" id="home">
    <div class="home-img">
      <div class="img-bg">
        <img src="\xampp\heisenburg.jpg" alt="profile">
      </div>
    </div>
    <div class="home-content">
      <h1>Hi, it's <span class="highlight">Javellana</span></h1>
      <h2>I'm a <span class="highlight" id="typed"></span></h2>
      <div class="social-icons">
        <a href="https://www.linkedin.com/in/christian-berny-javellana-470abb32b/"><i class="fa-brands fa-linkedin-in"></i></a>
        <a href="https://github.com/chistian777"><i class="fa-brands fa-github"></i></a>
        <a href="#"><i class="fa-brands fa-x-twitter"></i></a>
        <a href="https://www.instagram.com/burn0.00"><i class="fa-brands fa-instagram"></i></a>
      </div>
      <a href="#" class="btn">hire me</a>
    </div>
  </section>

<!-- Skills Section -->
<section class="skills-section" id="skills">
  <h2 class="section-title">My <span>Skills</span></h2>
  <div class="skills-box-wrapper">
    <!-- Example Skill Group Box (can add more boxes like this below) -->
    <div class="skills-box">
      <div class="skills-icons-row">
        <div class="skill-icon-box">
          <i class="fa-brands fa-html5"></i>
          <span>HTML</span>
        </div>
        <div class="skill-icon-box">
          <i class="fa-brands fa-css3-alt"></i>
          <span>CSS</span>
        </div>
        <div class="skill-icon-box">
          <i class="fa-brands fa-js-square"></i>
          <span>JavaScript</span>
        </div>
      </div>
      <div class="skills-description">
        <h3>Web Development</h3>
        <p>Building responsive and interactive websites using modern web technologies.</p>
      </div>
    </div>
    <!-- Add another box for Blender & Unity -->
    <div class="skills-box">
      <div class="skills-icons-row">
        <div class="skill-icon-box">
          <i class="fa-solid fa-cube"></i>
          <span>Blender 3D</span>
        </div>
        <div class="skill-icon-box">
          <i class="fa-brands fa-unity"></i>
          <span>Unity</span>
        </div>
      </div>
      <div class="skills-description">
        <h3>3D & Game Development</h3>
        <p>Creating 3D models and developing interactive experiences with Blender and Unity.</p>
      </div>
    </div>
  </div>
</section>
  <!-- Contact Section -->
  <section class="contact-section" id="contact">
    <h2 class="section-title">Contact <span>Me</span></h2>
    <div class="contact-container">
      <form class="contact-form">
        <input type="text" placeholder="Your Name" required>
        <input type="email" placeholder="Your Email" required>
        <textarea rows="4" placeholder="Your Message" required></textarea>
        <button type="submit" class="btn">Send</button>
      </form>
      <div class="contact-info">
        <p><i class="fa-solid fa-envelope"></i> Christianbernyjavellana@gmail.com</p>
        <p><i class="fa-solid fa-phone"></i> +63 9120169334</p>
      </div>
    </div>
  </section>

  <script src="script.js"></script>
</body>
</html>