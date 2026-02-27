<?php include "includes/header.php"; ?>

<body>

 <div class="wrapper">
     
<?php include "includes/nav.php"; ?>

<header class="hero">
    <div class="hero-inner">
        <h1>My Portfolio</h1>
        <h2>welcome to my portfolio</h2>
        <p>Designing and building accessible, fast, and beautiful web experiences.</p>
        <a href="#projects" class="cta-btn">View Projects</a>
    </div>
</header>

<section id="projects" class="bowls-section projects-section">
    <div class="bowls-header">
        <h3>Selected Projects</h3>
        <p>— A few highlights</p>
    </div>

    <div class="projects">
        <div class="project-card">
            <div class="project-image"><img src="2.png" alt="Project 1"></div>
            <h4>Project One</h4>
            <p>Short description of project one — what it does and the tech used.</p>
            <a href="folders.php" class="btn-folders">View</a>
        </div>

        <div class="project-card">
            <div class="project-image"><img src="2.png" alt="Project 2"></div>
            <h4>Project Two</h4>
            <p>Short description of project two — a quick highlight.</p>
            <a href="#" class="btn-folders">View</a>
        </div>

        <div class="project-card">
            <div class="project-image"><img src="2.png" alt="Project 3"></div>
            <h4>Project Three</h4>
            <p>Short description of project three — outcomes and link.</p>
            <a href="#" class="btn-folders">View</a>
        </div>
    </div>
</section>

<section class="mid-section about" id="about">
    <h2>About Me</h2>
    <p>I’m a developer focused on creating thoughtful, accessible interfaces. I enjoy solving problems and learning new technologies.</p>
    <a href="contact.php" class="cta-btn">Let's Talk</a>
</section>

<?php include "includes/footer.php"; ?>

</div>

</body>
</html>