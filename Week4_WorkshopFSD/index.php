<?php
require __DIR__ . '/connect.php';

$stmt = $pdo->prepare(
    'SELECT CourseID, CourseTitle, CourseDescription, CourseImage
     FROM Course
     ORDER BY CourseID DESC'
);
$stmt->execute();
$courses = $stmt->fetchAll();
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
                <?php if (!$courses): ?>
                    <p>No records found.</p>
                <?php else: ?>
                    <?php foreach ($courses as $course): ?>
                        <article class="course-card">
                            <?php if (!empty($course['CourseImage'])): ?>
                                <img
                                    src="uploads/<?= rawurlencode($course['CourseImage']) ?>"
                                    alt=""
                                >
                            <?php endif; ?>

                            <div class="card-content">
                                <span class="category">Course</span>

                                <h3><?= htmlspecialchars($course['CourseTitle']) ?></h3>

                                <p><?= htmlspecialchars($course['CourseDescription'] ?? '') ?></p>

                                <a href="#resources">Explore Resources</a>

                                <a href="delete.php?id=<?= (int) $course['CourseID'] ?>">
                                    Delete
                                </a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>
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
        <p>&copy; <?= date('Y') ?> First Choice Student Learning Hub</p>
    </footer>

</body>
</html>