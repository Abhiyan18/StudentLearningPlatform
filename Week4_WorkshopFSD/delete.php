<?php
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT CourseID, CourseTitle FROM Course WHERE CourseID = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();

if (!$record) {
    exit('Course not found.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $stmt = $pdo->prepare(
            'DELETE FROM Course WHERE CourseID = :id'
        );
        $stmt->execute(['id' => $id]);

        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        $error = 'This course could not be deleted.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Course | First Choice</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="section-padding">
        <h1>Delete Course</h1>

        <?php if ($error): ?>
            <p><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <p>
            Are you sure you want to delete
            <strong><?= htmlspecialchars($record['CourseTitle']) ?></strong>?
        </p>

        <form method="post">
            <button type="submit">Yes, delete</button>
            <a href="index.php">Cancel</a>
        </form>
    </main>
</body>
</html>