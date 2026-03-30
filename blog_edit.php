<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
require_login();

$blogId = (int) ($_GET['id'] ?? 0);
$blog = fetch_blog_by_id($blogId);

if ($blog === null) {
    set_flash('error', 'Blog not found.');
    redirect('/dashboard.php');
}

if (!can_manage_blog($blog)) {
    set_flash('error', 'You are not allowed to edit this blog.');
    redirect('/dashboard.php');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $shortDescription = trim($_POST['short_description'] ?? '');
    $longDescription = trim($_POST['long_description'] ?? '');
    $isPublish = isset($_POST['is_publish']) && $_POST['is_publish'] === '1' ? 1 : 0;
    $image = $blog['image'];

    if ($title === '') {
        $errors[] = 'Title is required.';
    }

    if ($shortDescription === '') {
        $errors[] = 'Short description is required.';
    }

    if ($longDescription === '') {
        $errors[] = 'Long description is required.';
    }

    if (!$errors) {
        try {
            if (isset($_FILES['image']) && ($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
                $newImage = upload_image($_FILES['image']);
                delete_image_if_exists($blog['image']);
                $image = $newImage;
            }

            $stmt = db()->prepare(
                'UPDATE blogs
                 SET title = ?, short_description = ?, long_description = ?, image = ?, is_publish = ?, updated_at = NOW()
                 WHERE id = ?'
            );
            $stmt->bind_param('ssssii', $title, $shortDescription, $longDescription, $image, $isPublish, $blogId);
            $stmt->execute();
            $stmt->close();

            set_flash('success', 'Blog updated successfully.');
            redirect('/blog_show.php?id=' . $blogId);
        } catch (Throwable $exception) {
            $errors[] = $exception->getMessage();
        }
    }
}

$pageTitle = 'Edit Blog';
require_once __DIR__ . '/includes/header.php';
?>

<div class="form-card">
    <h1>Edit Blog</h1>

    <?php if (!empty($blog['image'])): ?>
        <img class="blog-image" src="<?= e(UPLOAD_URL . '/' . $blog['image']) ?>" alt="<?= e($blog['title']) ?>">
    <?php endif; ?>

    <?php foreach ($errors as $error): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endforeach; ?>

    <form method="POST" enctype="multipart/form-data">
        <?php require __DIR__ . '/blog_form.php'; ?>
        <button type="submit">Update Blog</button>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
