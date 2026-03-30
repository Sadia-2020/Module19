<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

$blogId = (int) ($_GET['id'] ?? 0);
$blog = fetch_blog_by_id($blogId);

if ($blog === null) {
    set_flash('error', 'Blog not found.');
    redirect('/index.php');
}

$isOwnerOrAdmin = is_logged_in() && can_manage_blog($blog);
$canView = (int) $blog['is_publish'] === 1 || $isOwnerOrAdmin;

if (!$canView) {
    set_flash('error', 'This blog is not published.');
    redirect('/index.php');
}

$comments = fetch_comments_for_blog($blogId);
$pageTitle = $blog['title'];
require_once __DIR__ . '/includes/header.php';
?>

<article class="card">
    <div class="page-header">
        <div>
            <span class="badge <?= (int) $blog['is_publish'] === 1 ? '' : 'badge-unpublished' ?>">
                <?= e(blog_publish_label((int) $blog['is_publish'])) ?>
            </span>
            <h1><?= e($blog['title']) ?></h1>
            <p class="meta">
                By <?= e($blog['author_name']) ?> on <?= e(date('M d, Y H:i', strtotime($blog['created_at']))) ?>
            </p>
        </div>

        <?php if ($isOwnerOrAdmin): ?>
            <div class="actions">
                <a class="btn btn-secondary" href="blog_edit.php?id=<?= (int) $blog['id'] ?>">Edit</a>
                <a class="btn <?= (int) $blog['is_publish'] === 1 ? 'btn-danger' : '' ?>" href="blog_toggle.php?id=<?= (int) $blog['id'] ?>">
                    <?= (int) $blog['is_publish'] === 1 ? 'Unpublish' : 'Publish' ?>
                </a>
            </div>
        <?php endif; ?>
    </div>

    <?php if (!empty($blog['image'])): ?>
        <img class="blog-image" src="<?= e(UPLOAD_URL . '/' . $blog['image']) ?>" alt="<?= e($blog['title']) ?>">
    <?php endif; ?>

    <h3>Short Description</h3>
    <p><?= nl2br(e($blog['short_description'])) ?></p>

    <h3>Long Description</h3>
    <p><?= nl2br(e($blog['long_description'])) ?></p>
</article>

<section class="card">
    <h2>Comments</h2>

    <?php if (is_logged_in() && (int) current_user()['id'] !== (int) $blog['user_id']): ?>
        <form method="POST" action="comment_store.php">
            <input type="hidden" name="blog_id" value="<?= (int) $blog['id'] ?>">
            <div class="form-group">
                <label for="comment">Add Comment</label>
                <textarea id="comment" name="comment" required></textarea>
            </div>
            <button type="submit">Post Comment</button>
        </form>
    <?php elseif (!is_logged_in()): ?>
        <p class="meta">Login to comment on this blog.</p>
    <?php else: ?>
        <p class="meta">You cannot comment on your own blog.</p>
    <?php endif; ?>

    <hr>

    <?php if (!$comments): ?>
        <p class="meta">No comments yet.</p>
    <?php else: ?>
        <?php foreach ($comments as $comment): ?>
            <div class="comment-card">
                <p><?= nl2br(e($comment['comment'])) ?></p>
                <p class="meta">By <?= e($comment['commenter_name']) ?> on <?= e(date('M d, Y H:i', strtotime($comment['created_at']))) ?></p>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
