<?php
require __DIR__ . '/connect.php';

function characterLength(string $value): int
{
    $length = preg_match_all('/./us', $value);
    return $length === false ? strlen($value) : $length;
}

$title = '';
$description = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($title === '' || characterLength($title) > 150) {
        $errors[] = 'Title is required and must be 150 characters or fewer.';
    }

    $imageFile = null;
    $imagePath = null;
    $file = $_FILES['file'] ?? null;
    $maxSize = 2 * 1024 * 1024;

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    if (!$errors && $file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] === UPLOAD_ERR_INI_SIZE ||
            $file['error'] === UPLOAD_ERR_FORM_SIZE ||
            $file['size'] > $maxSize) {
            $errors[] = 'File is too large. Maximum size is 2 MB.';
        } elseif ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);

            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG, or WEBP images are allowed.';
            } else {
                $uploadDir = __DIR__ . '/uploads';

                if (!is_dir($uploadDir) || !is_writable($uploadDir)) {
                    $errors[] = 'The uploads folder is unavailable.';
                } else {
                    $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
                    $imagePath = $uploadDir . '/' . $imageFile;

                    if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
                        $errors[] = 'The image could not be saved.';
                        $imageFile = null;
                        $imagePath = null;
                    }
                }
            }
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO Course
                    (CourseTitle, CourseDescription, CourseImage)
                 VALUES
                    (:title, :description, :image)'
            );

            $stmt->execute([
                'title' => $title,
                'description' => $description,
                'image' => $imageFile,
            ]);

            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }

            error_log($e->getMessage());
            $errors[] = 'The course could not be added. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Course | First Choice</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .course-form {
            max-width: 650px;
            margin: 0 auto;
            padding: 1.5rem;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 5px 18px rgba(15, 23, 42, 0.08);
        }

        .course-form label {
            display: block;
            margin: 1rem 0 0.35rem;
            font-weight: 700;
        }

        .course-form input,
        .course-form textarea {
            width: 100%;
            padding: 0.7rem;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font: inherit;
        }

        .course-form textarea {
            min-height: 140px;
            resize: vertical;
        }

        .course-form button {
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

        .course-form button:hover {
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
            <p class="tagline">ADD A NEW COURSE</p>
            <h1>Add Course</h1>
        </div>

        <?php if ($errors): ?>
            <ul class="errors">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form class="course-form" method="post" enctype="multipart/form-data">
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

            <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
            <input
                type="file"
                id="file"
                name="file"
                accept="image/jpeg,image/png,image/webp"
            >

            <button type="submit">Add course</button>
            <a href="index.php">Cancel</a>
        </form>
    </main>
</body>
</html>