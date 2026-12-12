<?php
require_once 'functions.php';

$featuredCourses = [
    [
        "title" => "Web Development",
        "description" => "Learn HTML, CSS and website development through practical lessons and projects.",
        "image" => "https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=800&q=85",
        "alt" => "Computer and web development workspace",
        "category" => [
            "Name" => "Technology",
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],
    [
        "title" => "Mathematics",
        "description" => "Improve your mathematical knowledge, logical thinking and problem-solving skills.",
        "image" => "https://images.unsplash.com/photo-1635070041078-e363dbe005cb?auto=format&fit=crop&w=800&q=85",
        "alt" => "Mathematical equations and calculations",
        "category" => [
            "Name" => "Mathematics",
            "Level" => "Beginner",
            "Length" => "8 weeks"
        ]
    ],
    [
        "title" => "Science Fundamentals",
        "description" => "Understand scientific ideas through useful explanations and interactive activities.",
        "image" => "https://images.unsplash.com/photo-1532094349884-543bc11b234d?auto=format&fit=crop&w=800&q=85",
        "alt" => "Scientific research equipment in a laboratory",
        "category" => [
            "Name" => "Science",
            "Level" => "Intermediate",
            "Length" => "5 weeks"
        ]
    ]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>First Choice | Student Learning Hub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <section class="opening-scene" aria-label="Welcome to First Choice">
        <div class="opening-content">
            <p class="opening-kicker">A NEW WORLD OF LEARNING</p>
            <h1>First <span>Choice</span></h1>
            <p class="opening-caption">Explore new ideas. Discover your future.</p>
            <a href="#home" class="opening-button">
                START EXPLORING <span aria-hidden="true">↓</span>
            </a>
        </div>
    </section>

    <header class="header">
        <div class="header-inner">
            <a href="#home" class="logo">First <span>Choice</span></a>

            <nav class="navbar">
                <a href="#home">Home</a>
                <a href="#courses">Courses</a>
                <a href="#beginner">Beginner Courses</a>
                <a href="#overview">Course Overview</a>
                <a href="#resources">Resources</a>
            </nav>

            <a href="#courses" class="header-btn">Explore Learning</a>
        </div>
    </header>

    <main>
        <section id="home" class="hero">
            <div class="hero-inner">
                <div class="hero-content">
                    <p class="tagline">A BETTER WAY TO LEARN</p>
                    <h1>Your Ideas.<br>Your Learning.<br><span>Your Future.</span></h1>
                    <p class="hero-description">
                        Find helpful study materials, explore free online courses
                        and discover new ways to improve your knowledge and skills.
                    </p>
                    <a href="#courses" class="primary-btn">Explore Courses</a>
                </div>

                <div class="hero-image">
                    <img
                        src="https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1100&q=85"
                        alt="Scenic landscape"
                    >
                </div>
            </div>
        </section>

        <section id="courses" class="courses section-padding">
            <div class="section-heading">
                <p class="tagline">FIND YOUR INTEREST</p>
                <h2>Explore Learning Areas</h2>
                <p>Start with a subject that interests you and build your knowledge step by step.</p>
            </div>

            <div class="course-grid">
                <?php foreach ($featuredCourses as $course): ?>
                    <article class="course-card">
                        <img
                            src="<?= htmlspecialchars($course["image"]) ?>"
                            alt="<?= htmlspecialchars($course["alt"]) ?>"
                        >
                        <div class="card-content">
                            <span class="category">
                                <?= htmlspecialchars($course["category"]["Name"]) ?>
                            </span>
                            <h3><?= htmlspecialchars($course["title"]) ?></h3>
                            <p><?= htmlspecialchars($course["description"]) ?></p>
                            <p>
                                <?= htmlspecialchars($course["category"]["Level"]) ?>
                                ·
                                <?= htmlspecialchars($course["category"]["Length"]) ?>
                            </p>
                            <a href="#resources">Explore Resources</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section id="beginner" class="section-padding">
            <div class="section-heading">
                <p class="tagline">START HERE</p>
                <h2>Beginner Courses</h2>
                <p>These courses are marked for beginners.</p>
            </div>

            <div class="course-grid">
                <?php foreach ($beginnerCourses as $course): ?>
                    <article class="course-card">
                        <img
                            src="<?= htmlspecialchars($course["image"]) ?>"
                            alt="<?= htmlspecialchars($course["alt"]) ?>"
                        >
                        <div class="card-content">
                            <span class="category">
                                <?= htmlspecialchars($course["category"]["Name"]) ?>
                            </span>
                            <h3><?= htmlspecialchars($course["title"]) ?></h3>
                            <p><?= htmlspecialchars($course["description"]) ?></p>
                            <p>
                                Course length:
                                <?= htmlspecialchars($course["category"]["Length"]) ?>
                            </p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section id="overview" class="section-padding">
            <div class="section-heading">
                <p class="tagline">PLAN YOUR LEARNING</p>
                <h2>Course Overview</h2>
            </div>

            <div class="overview-card">
                <h3>Course at a glance</h3>
                <ul class="glance-list">
                    <?php foreach ($courseSummaries as $summary): ?>
                        <li><?= htmlspecialchars($summary) ?></li>
                    <?php endforeach; ?>
                </ul>

                <p class="total-time">
                    Total study time:
                    <?= htmlspecialchars(formatDuration($totalWeeks)) ?>
                </p>
            </div>
        </section>

        <section id="resources" class="resources section-padding">
            <div class="section-heading">
                <p class="tagline">LEARN WITHOUT LIMITS</p>
                <h2>Free Learning Resources</h2>
                <p>Explore trusted websites with free educational materials.</p>
            </div>

            <div class="resource-grid">
                <article class="resource-card">
                    <span class="resource-label">University Courses</span>
                    <h3>MIT OpenCourseWare</h3>
                    <p>Access free course materials, lecture notes and assignments from MIT.</p>
                    <a href="https://ocw.mit.edu/" target="_blank" rel="noopener noreferrer">
                        Visit MIT OpenCourseWare
                    </a>
                </article>

                <article class="resource-card">
                    <span class="resource-label">Online Learning</span>
                    <h3>Khan Academy</h3>
                    <p>Learn mathematics, science and other subjects through free lessons and practice.</p>
                    <a href="https://www.khanacademy.org/" target="_blank" rel="noopener noreferrer">
                        Visit Khan Academy
                    </a>
                </article>

                <article class="resource-card">
                    <span class="resource-label">Technology</span>
                    <h3>MDN Web Docs</h3>
                    <p>Use reference guides and tutorials to learn web technologies.</p>
                    <a href="https://developer.mozilla.org/" target="_blank" rel="noopener noreferrer">
                        Visit MDN Web Docs
                    </a>
                </article>
            </div>
        </section>

        <section id="about" class="about section-padding">
            <div class="section-heading">
                <p class="tagline">ABOUT THE PLATFORM</p>
                <h2>Keep Learning</h2>
                <p>
                    First Choice brings courses and learning resources together
                    to help students explore new subjects and build skills.
                </p>
            </div>
        </section>
    </main>

    <footer class="footer">
        <p>&copy; <?= date("Y") ?> First Choice Student Learning Hub</p>
    </footer>

</body>
</html>