<?php

declare(strict_types=1);

$pageTitle = 'Home';
require_once __DIR__ . '/includes/header.php';

$sql = 'SELECT blogs.*, users.name AS author_name,
               (SELECT COUNT(*) FROM comments WHERE comments.blog_id = blogs.id) AS comment_count
        FROM blogs
        INNER JOIN users ON users.id = blogs.user_id
        WHERE blogs.is_publish = 1
        ORDER BY blogs.created_at DESC';
$blogs = db()->query($sql)->fetch_all(MYSQLI_ASSOC);
?>

<div class="page-header">
    <div>
        <h1>Published Blogs</h1>
        <p>Read the latest published blog posts from the community.</p>
    </div>
    <?php if (is_logged_in()): ?>
        <a class="btn" href="blog_create.php">Create New Blog</a>
    <?php endif; ?>
</div>

<?php if (!$blogs): ?>
    <div class="empty">No published blogs available yet.</div>
<?php else: ?>
    <div class="grid">
        <?php foreach ($blogs as $blog): ?>
            <article class="blog-card">
                <span class="badge"><?= e(blog_publish_label((int) $blog['is_publish'])) ?></span>
                <h3><?= e($blog['title']) ?></h3>
                <p class="meta">By <?= e($blog['author_name']) ?> on <?= e(date('M d, Y', strtotime($blog['created_at']))) ?></p>
                <p><?= e($blog['short_description']) ?></p>
                <p class="meta"><?= (int) $blog['comment_count'] ?> comments</p>
                <a class="btn" href="blog_show.php?id=<?= (int) $blog['id'] ?>">View Details</a>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
