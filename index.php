
<?php
// Princess Catherine S. Cuevas - Portfolio
?>


<?php
require_once "config/db.php";

// Get personal information
$personal_result = $conn->query(
    "SELECT * FROM personal_info ORDER BY id ASC LIMIT 1"
);
$personal = $personal_result->fetch_assoc() ?? [];

// Get skills
$skills_result = $conn->query(
    "SELECT * FROM skills ORDER BY id ASC"
);

// Get projects
$projects_result = $conn->query(
    "SELECT * FROM projects ORDER BY id DESC"
);

// Get experience
$experience_result = $conn->query(
    "SELECT * FROM experience ORDER BY start_date DESC"
);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Princess Catherine S. Cuevas | Portfolio</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body>

<!-- NAVIGATION -->
<header class="navbar">
    <div class="container nav-content">

        <a href="#home" class="logo">PC<span>.</span></a>

        <nav>
    <a href="#home">Home</a>
    <a href="#about">About</a>
    <a href="#skills">Skills</a>
    <a href="#projects">Projects</a>
    <a href="#activities">Activities</a>
    <a href="#experience">Experience</a>
    <a href="#contact">Contact</a>
</nav>

        <a href="#contact" class="nav-button">Let's Talk</a>

    </div>
</header>

<!-- HOME / HERO -->
<section id="home" class="hero">
    <div class="container hero-content">

        <div class="hero-text">

            <p class="intro">HELLO, WELCOME TO MY PORTFOLIO</p>

            <h1>
                Hi, I'm <span>Princess Catherine</span>
            </h1>

            <h2>BS Information Technology Student</h2>

            <p class="hero-description">
                I am Princess Catherine S. Cuevas, an Information
                Technology student passionate about technology,
                creativity, and learning new skills.
                Welcome to my personal portfolio website.
            </p>

            <div class="hero-buttons">
                <a href="#projects" class="primary-button">
                    View My Work
                </a>

                <a href="#contact" class="secondary-button">
                    Contact Me
                </a>
            </div>

        </div>

        
<div class="profile-card">
    <div class="profile-circle">
        <img src="images/profile.jpg"
             alt="Princess Catherine S. Cuevas">
    </div>
 
<h1>
    <?php echo htmlspecialchars($personal["full_name"] ?? "Your Name"); ?>
</h1>

<p>
    <?php echo htmlspecialchars($personal["job_title"] ?? "IT Student"); ?>
</p>

    <span class="status">● Student Portfolio</span>
</div>

    </div>
</section>


<!-- ABOUT -->

<section id="about" class="section">

    <h2>About Me</h2>

    <div class="about-card">

        <p>
            <?php
            echo nl2br(htmlspecialchars(
                $personal["about"] ?? "Welcome to my portfolio!"
            ));
            ?>
        </p>

    </div>

</section>


<!-- SKILLS -->

<section id="skills" class="section">
    <h2>My Skills</h2>

    <div class="skills-container">
        <?php if ($skills_result->num_rows > 0): ?>

            <?php while ($skill = $skills_result->fetch_assoc()): ?>

                <?php $level = (int)$skill["proficiency"]; ?>

                <div class="skill-card">
                    <div class="skill-info">
                        <span>
                            <?php echo htmlspecialchars($skill["skill_name"]); ?>
                        </span>

                        <span><?php echo $level; ?>%</span>
                    </div>

                    <div class="skill-bar">
                        <div class="skill-progress"
                            style="width: <?php echo $level; ?>%;">
                        </div>
                    </div>
                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <p>No skills added yet.</p>

        <?php endif; ?>
    </div>
</section>

<!-- PROJECTS -->

<section id="projects" class="section">
    <h2>My Projects</h2>

    <div class="projects-container">

        <?php if ($projects_result->num_rows > 0): ?>

            <?php while ($project = $projects_result->fetch_assoc()): ?>

                <div class="project-card">

                    <?php if (!empty($project["project_image"])): ?>
                        <img
                            src="images/<?php echo rawurlencode(basename($project["project_image"])); ?>"
                            alt="<?php echo htmlspecialchars($project["project_title"]); ?>"
                        >
                    <?php endif; ?>

                    <h3>
                        <?php echo htmlspecialchars($project["project_title"]); ?>
                    </h3>

                    <p>
                        <?php echo nl2br(htmlspecialchars($project["description"])); ?>
                    </p>

                    <p class="project-technologies">
                        <strong>Technologies:</strong>
                        <?php echo htmlspecialchars($project["technologies"]); ?>
                    </p>

                    <?php if (!empty($project["project_link"])): ?>
                        <a
                            href="<?php echo htmlspecialchars($project["project_link"]); ?>"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            View Project
                        </a>
                    <?php endif; ?>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <p>No projects added yet.</p>

        <?php endif; ?>

    </div>
</section>


<!-- ACTIVITIES -->

<section id="activities" class="section">
    <h2>My Compiled Activities</h2>

    <p>
        Here are my academic activities and outputs.
        Click each activity to view its corresponding file.
    </p>

    <div class="activities-container">

        <ul class="activities-list">

            <li>
                <a href="https://drive.google.com/file/d/1wn_Qadqh0lAb35FFiQXe14vyZFYjcOEL/view?usp=classroom_web&authuser=1"
                   target="_blank"
                   rel="noopener noreferrer">
                    Activity 1: Personal Profile Website
                </a>
            </li>

            <li>
                <a href="https://drive.google.com/file/d/1B1bU_PZmfbnSpRutSavc41lJzIFWA55J/view?usp=classroom_web&authuser=1"
                   target="_blank"
                   rel="noopener noreferrer">
                    Activity 2: PHP Strings, Numbers, and Math
                </a>
            </li>

            <li>
                <a href="https://drive.google.com/file/d/1tS_KX_3mdhom0y8gw_tAvnrZOGl6SzNb/view?usp=classroom_web&authuser=1"
                   target="_blank"
                   rel="noopener noreferrer">
                    Activity 3: Conditional Statements and Switch
                </a>
            </li>

            <li>
                <a href="https://drive.google.com/file/d/1_PhXki2SD7ymH3oVFnVbEOG2Bt66EskH/view?usp=classroom_web&authuser=1"
                   target="_blank"
                   rel="noopener noreferrer">
                    Activity 4: Array
                </a>
            </li>

            <li>
                <a href="https://drive.google.com/file/d/1cIEcoU5nZ7szAYmKn_jvbvZnxFmr096w/view?usp=classroom_web&authuser=1"
                   target="_blank"
                   rel="noopener noreferrer">
                    Activity 5: PHP Forms
                </a>
            </li>

            <li>
                <a href="https://drive.google.com/file/d/1qgjKUYv0j8SQss8nbi1TsjKnyDJT52Rj/view?usp=classroom_web&authuser=1"
                   target="_blank"
                   rel="noopener noreferrer">
                    Activity 6: Php Date & Time, Handling, & Include
                </a>
            </li>

            <li>
                <a href="https://drive.google.com/file/d/1QpI2uWMCwvmvs-rEY47-GCFwiStRcqme/view?usp=classroom_web&authuser=1"
                   target="_blank"
                   rel="noopener noreferrer">
                    Activity 7: PHP FILE UPLOAD, COOKIES, SESSIONS, AND INTRODUCTION TO JAVASCRIPT
                </a>
            </li>

            <li>
                <a href="https://drive.google.com/file/d/17z4IPjIZTHj8mocP1MFwU6qvkiAoeBuI/view?usp=classroom_web&authuser=1"
                   target="_blank"
                   rel="noopener noreferrer">
                    Assignment 1: PHP Operators
                </a>
            </li>

            <li>
                <a href="https://drive.google.com/file/d/1Xsx0I57NYSHyu1Ut_qNTxnvmVxiiAf5N/view?usp=classroom_web&authuser=1"
                   target="_blank"
                   rel="noopener noreferrer">
                    Assignment 2: Loops and Functions
                </a>
            </li>

            <li>
                <a href="https://drive.google.com/file/d/1ccjpNTz7l-N_73TKWTke01eOOI-3Igzu/view?usp=classroom_web&authuser=1"
                   target="_blank"
                   rel="noopener noreferrer">
                    Assignment 3: Array
                </a>
            </li>

        </ul>

    </div>
</section>


<!-- EXPERIENCE -->

<section id="experience" class="section">
    <h2>My Experience</h2>

    <div class="experience-container">

        <?php if ($experience_result->num_rows > 0): ?>

            <?php while ($experience = $experience_result->fetch_assoc()): ?>

                <div class="experience-card">

                    <h3>
                        <?php echo htmlspecialchars($experience["title"]); ?>
                    </h3>

                    <h4>
                        <?php echo htmlspecialchars($experience["organization"]); ?>
                    </h4>

                    <p>
                        <?php echo nl2br(htmlspecialchars($experience["description"])); ?>
                    </p>

                    <p class="experience-date">
                        <?php echo htmlspecialchars($experience["start_date"]); ?>
                        –
                        <?php echo !empty($experience["end_date"])
                            ? htmlspecialchars($experience["end_date"])
                            : "Present"; ?>
                    </p>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <p>No experience added yet.</p>

        <?php endif; ?>

    </div>
</section>

<!-- CONTACT -->
<section id="contact" class="section">
    <div class="container contact-content">

        <p class="section-label">GET IN TOUCH</p>
        <h2 class="section-title">Let's <span>Connect</span></h2>

        <p>
            Thank you for visiting my portfolio!
            Feel free to connect with me.
        </p>

        <a href="mailto:" class="primary-button">
            Contact Me
        </a>

    </div>
</section>

<!-- FOOTER -->
<footer>
    <p>
        © 2026 Princess Catherine S. Cuevas.
        All Rights Reserved.
    </p>
    <p>BS Information Technology</p>
</footer>

</body>
</html>
