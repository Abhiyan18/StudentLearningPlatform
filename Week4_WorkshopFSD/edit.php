<?php
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT CourseID, CourseTitle, CourseDescription, CourseImage
     FROM Course
     WHERE CourseID = :id'
);
$stmt->execute(['id' => $id]);
$course = $stmt->fetch();

if (!$course) {
    exit('Course not found. <a href="index.php">Return to the course list</a>.');
}

$title = $course['CourseTitle'];
$description = $course['CourseDescription'] ?? '';
$image = $course['CourseImage'] ?? '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $image = trim($_POST['image'] ?? '');

    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required and must be 150 characters or fewer.';
    }

    if (mb_strlen($image) > 255) {
        $errors[] = 'Image filename must be 255 characters or fewer.';
    }

    if (!$errors) {
        try {
            $update = $pdo->prepare(
                'UPDATE Course
                 SET CourseTitle = :title,
                     CourseDescription = :description,
                     CourseImage = :image
                 WHERE CourseID = :id'
            );

            $update->execute([
                'title' => $title,
                'description' => $description,
                'image' => $image === '' ? null : $image,
                'id' => $id
            ]);

            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $errors[] = 'The course could not be updated. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Course | First Choice</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .edit-form {
            max-width: 650px;
            margin: 0 auto;
            padding: 1.5rem;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 5px 18px rgba(15, 23, 42, 0.08);
        }

        .edit-form label {
            display: block;
            margin: 1rem 0 0.35rem;
            font-weight: 700;
        }

        .edit-form input,
        .edit-form textarea {
            width: 100%;
            padding: 0.7rem;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font: inherit;
        }

        .edit-form textarea {
            min-height: 140px;
            resize: vertical;
        }

        .edit-form button {
            margin-top: 1.25rem;
            padding: 0.75rem 1.2rem;
            border: 0;
            border-radius: 8px;
            background: #0d9488;
            color: #fff;
            font: inherit;
            font-weight: 700;
            cursor: pointer;
        }

        .edit-form button:hover {
            background: #0f766e;
        }

        .errors {
            max-width: 650px;
            margin: 0 auto 1rem;
            color: #b91c1c;
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="header-inner">
            <a href="index.php" class="logo">First <span>Choice</span></a>
            <nav class="navbar">
                <a href="index.php">Home</a>
                <a href="index.php#courses">Courses</a>
                <a href="index.php#resources">Resources</a>
            </nav>
        </div>
    </header>

    <main class="section-padding">
        <div class="section-heading">
            <p class="tagline">UPDATE COURSE DETAILS</p>
            <h1>Edit Course</h1>
        </div>

        <?php if ($errors): ?>
            <ul class="errors">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form class="edit-form" method="post">
            <label for="title">Course title</label>
            <input
                type="text"
                id="title"
                name="title"
                maxlength="150"
                required
                value="<?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?>"
            >

            <label for="description">Description</label>
            <textarea
                id="description"
                name="description"
            ><?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8') ?></textarea>

            <label for="image">Image filename (optional)</label>
            <input
                type="text"
                id="image"
                name="image"
                maxlength="255"
                value="<?= htmlspecialchars($image, ENT_QUOTES, 'UTF-8') ?>"
            >
            <p>Leave this blank if the course has no image.</p>

            <button type="submit">Save changes</button>
            <a href="index.php">Cancel</a>
        </form>
    </main>
</body>
</html>