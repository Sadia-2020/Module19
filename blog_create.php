<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
require_login();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $shortDescription = trim($_POST['short_description'] ?? '');
    $longDescription = trim($_POST['long_description'] ?? '');
    $isPublish = isset($_POST['is_publish']) && $_POST['is_publish'] === '1' ? 1 : 0;

    if ($title === '') {
        $errors[] = 'Title is required.';
    }

    if ($shortDescription === '') {
        $errors[] = 'Short description is required.';
    }

    if ($longDescription === '') {
        $errors[] = 'Long description is required.';
    }

    if (!isset($_FILES['image']) || ($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        $errors[] = 'Image is required.';
    }

    if (!$errors) {
        try {
            $image = upload_image($_FILES['image']);
            $userId = (int) current_user()['id'];

            $stmt = db()->prepare(
                'INSERT INTO blogs (user_id, title, short_description, long_description, image, is_publish)
                 VALUES (?, ?, ?, ?, ?, ?)'
            );
            $stmt->bind_param('issssi', $userId, $title, $shortDescription, $longDescription, $image, $isPublish);
            $stmt->execute();
            $stmt->close();

            set_flash('success', 'Blog created successfully.');
            redirect('/dashboard.php');
        } catch (Throwable $exception) {
            $errors[] = $exception->getMessage();
        }
    }
}

$pageTitle = 'Create Blog';
require_once __DIR__ . '/includes/header.php';
?>

<div class="form-card">
    <h1>Create Blog</h1>

    <?php foreach ($errors as $error): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endforeach; ?>

    <form method="POST" enctype="multipart/form-data">
        <?php require __DIR__ . '/blog_form.php'; ?>
        <button type="submit">Save Blog</button>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
