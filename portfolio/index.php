
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="styles.css">
  <title>Portfolio Project</title>
</head>

<body>
  <!-- Header -->
  <section id="header">
    <div class="header container">
      <div class="nav-bar">
        <div class="brand">
          <a href="#hero">
            <h1><span>P</span>ortfolio</h1>
          </a>
        </div>
        <div class="nav-list">
          <div class="hamburger">
            <div class="bar"></div>
          </div>
          <ul>
            <li><a href="#hero" data-after="Home">Home</a></li>
            <li><a href="#skills" data-after="Skills">Skills</a></li>
            <li><a href="#projects" data-after="Projects">Projects</a></li>
            <li><a href="#about" data-after="About">About</a></li>
            <li><a href="#contact" data-after="Contact">Contact</a></li>
          </ul>
        </div>
      </div>
    </div>
  </section>
  <!-- End Header -->

  <!-- Hero Section  -->
  <section id="hero">
    <div class="hero container">
      <div>
        <h1>Hello, <span></span></h1>
        <h1>I'm <span></span></h1>
        <h1>Nathaniel <span></span></h1>
        <a href="#projects" type="button" class="cta">Portfolio</a>
      </div>
    </div>
  </section>
  <!-- End Hero Section  -->

  <!-- Skills Section -->
  <section id="skills">
    <div class="skills container">
      <div class="skills-top">
        <h1 class="section-title">Ski<span>ll</span>s</h1>
        <p>Here are some of my key technical skills and areas of expertise that I've developed through hands-on experience and continuous learning.</p>
      </div>
      <div class="skills-bottom">
        <div class="skills-item">
          <div class="icon"><img src="https://img.icons8.com/bubbles/100/000000/code.png" /></div>
          <h2>Frontend Development</h2>
          <p>Proficient in HTML5, CSS3, and JavaScript. Experienced in creating responsive and user-friendly web interfaces with modern frameworks.</p>
        </div>
        <div class="skills-item">
          <div class="icon"><img src="https://img.icons8.com/bubbles/100/000000/react.png" /></div>
          <h2>Python Programming</h2>
          <p>Python is generally considered an easier language to learn compared to many other programming languages, particularly for beginners.</p>
        </div>
        <div class="skills-item">
          <div class="icon"><img src="https://img.icons8.com/bubbles/100/000000/api.png" /></div>
          <h2>Database</h2>
          <p>A database is an organized collection of structured information, or data, typically stored electronically in a computer system.</p>
        </div>
        <div class="skills-item">
          <div class="icon"><img src="https://img.icons8.com/bubbles/100/000000/web.png" /></div>
          <h2>Java Programming</h2>
          <p>The Java main method is usually the first method you learn about when you start programming in Java because its the entry point for executing a Java program.</p>
        </div>
      </div>
    </div>
  </section>
  <!-- End Skills Section -->

  <!-- Projects Section -->
  <section id="projects">
    <div class="projects container">
      <div class="projects-header">
        <h1 class="section-title">Recent <span>Projects</span></h1>
      </div>
      <div class="all-projects">
        <div class="project-item">
          <div class="project-info">
            <h1>Project 1</h1>
            <h2>Brochure</h2>
            <p>A brochure is a short, printed, usually folded advertisement or informational leaflet designed to be distributed widely. It often serves as a concise, visually appealing introduction to a product, service, event, or organization, intended to pique interest and encourage further engagement. </p>
          </div>
          <div class="project-img">
            <img src="./img/p1.PNG" alt="img">
          </div>
        </div>
        <div class="project-item">
          <div class="project-info">
            <h1>Project 2</h1>
            <h2>Flower Shop</h2>
            <p>A flower shop project can involve various facets, including setting up a physical store, developing an online presence, creating unique floral arrangements, and providing exceptional customer service.</p>
          </div>
          <div class="project-img">
            <img src="./img/Screenshot (2).png" alt="img">
          </div>
        </div>
        <div class="project-item">
          <div class="project-info">
            <h1>Project 3</h1>
            <h2>Library Management System</h2>
            <p>A library management system is software that is designed to manage all the functions of a library. It helps librarian to maintain the database of new books and the books that are borrowed by members along with their due dates.</p>
          </div>
          <div class="project-img">
            <img src="./img/Screenshot (3).png" alt="img">
          </div>
        </div>
        <div class="project-item">
          <div class="project-info">
            <h1>Project 4</h1>
            <h2>Fortfolio</h2>
            <p>A library management system is software that is designed to manage all the functions of a library. It helps librarian to maintain the database of new books and the books that are borrowed by members along with their due dates.</p>
          </div>
          <div class="project-img">
            <img src="./img/Screenshot (4).png" alt="img">
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- End Projects Section -->

  <!-- About Section -->
  <section id="about">
    <div class="about container">
      <div class="col-left">
        <div class="about-img">
          <img src="./img/nm.jpg" alt="img">
        </div>
      </div>
      <div class="col-right">
        <h1 class="section-title">About <span>me</span></h1>
        <h2>Front End Developer</h2>
        <p>Front-end development is a crucial aspect of web development that focuses on the visual and interactive elements of a website. When you visit a website, everything you see and interact with—such as buttons, images, text, and navigation menus—is created by front-end developers. Me as a beginner, diving into front-end development can be both exciting and overwhelming, but with the right approach, anyone can learn the skills needed to create beautiful and functional websites.</p>
        <a href="#" class="cta" id="readMoreBtn">Read More</a>
      </div>
    </div>
  </section>

  <!-- Modal for Read More -->
  <div id="readMoreModal" class="modal">
    <div class="modal-content">
      <span class="close">&times;</span>
      <h2 id="modalTitle"></h2>
      <div id="modalContent"></div>
    </div>
  </div>
  <!-- End About Section -->

  <!-- Contact Section -->
  <section id="contact">
    <div class="contact container">
      <div>
        <h1 class="section-title">Contact <span>info</span></h1>
      </div>
      <div class="contact-items">
        <div class="contact-item">
          <div class="icon"><img src="https://img.icons8.com/bubbles/100/000000/phone.png" /></div>
          <div class="contact-info">
            <h1>Phone</h1>
            <h2>09855257301</h2>
          </div>
        </div>
        <div class="contact-item">
          <div class="icon"><img src="https://img.icons8.com/bubbles/100/000000/new-post.png" /></div>
          <div class="contact-info">
            <h1>Email</h1>
            <h2>nathaniel.mendez@csucc.edu.ph</h2>
          </div>
        </div>
        <div class="contact-item">
          <div class="icon"><img src="https://img.icons8.com/bubbles/100/000000/map-marker.png" /></div>
          <div class="contact-info">
            <h1>Address</h1>
            <h2>P-2 La Union, CBR City</h2>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- End Contact Section -->

  <!-- Footer -->
  <section id="footer">
    <div class="footer container">
      <div class="brand">
        <h1><span>N</span>athaniel <span>M</span>endez</h1>
      </div>
      <h2>Your Complete Web Solution</h2>
      <div class="social-icon">
        <div class="social-item">
          <a href="#"><img src="https://img.icons8.com/bubbles/100/000000/facebook-new.png" /></a>
        </div>
        <div class="social-item">
          <a href="#"><img src="https://img.icons8.com/bubbles/100/000000/instagram-new.png" /></a>
        </div>
        <div class="social-item">
          <a href="#"><img src="https://img.icons8.com/bubbles/100/000000/behance.png" /></a>
        </div>
      </div>
      <p>Copyright © 2025. All rights reserved By:Mendez</p>
    </div>
  </section>
  <!-- End Footer -->
  <script src="script.js"></script>
</body>

</html>