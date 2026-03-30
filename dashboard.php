<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
require_login();
refresh_session_user();

$user = current_user();

if (is_admin()) {
    $sql = 'SELECT blogs.*, users.name AS author_name
            FROM blogs
            INNER JOIN users ON users.id = blogs.user_id
            ORDER BY blogs.created_at DESC';
    $blogs = db()->query($sql)->fetch_all(MYSQLI_ASSOC);
} else {
    $stmt = db()->prepare(
        'SELECT blogs.*, users.name AS author_name
         FROM blogs
         INNER JOIN users ON users.id = blogs.user_id
         WHERE blogs.user_id = ?
         ORDER BY blogs.created_at DESC'
    );
    $stmt->bind_param('i', $user['id']);
    $stmt->execute();
    $blogs = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}

$pageTitle = 'Dashboard';
require_once __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <div>
        <h1>Dashboard</h1>
        <p>Welcome <?= e($user['name']) ?>. Your role is <strong><?= e($user['user_type']) ?></strong>.</p>
    </div>
    <a class="btn" href="blog_create.php">Create Blog</a>
</div>

<div class="card">
    <h2><?= is_admin() ? 'All Blogs' : 'My Blogs' ?></h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <?php if (is_admin()): ?>
                        <th>Author</th>
                    <?php endif; ?>
                    <th>Status</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$blogs): ?>
                    <tr>
                        <td colspan="<?= is_admin() ? '5' : '4' ?>">No blogs found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($blogs as $blog): ?>
                        <tr>
                            <td><?= e($blog['title']) ?></td>
                            <?php if (is_admin()): ?>
                                <td><?= e($blog['author_name']) ?></td>
                            <?php endif; ?>
                            <td>
                                <span class="badge <?= (int) $blog['is_publish'] === 1 ? '' : 'badge-unpublished' ?>">
                                    <?= e(blog_publish_label((int) $blog['is_publish'])) ?>
                                </span>
                            </td>
                            <td><?= e(date('M d, Y', strtotime($blog['created_at']))) ?></td>
                            <td>
                                <div class="actions">
                                    <a class="btn" href="blog_show.php?id=<?= (int) $blog['id'] ?>">Details</a>
                                    <a class="btn btn-secondary" href="blog_edit.php?id=<?= (int) $blog['id'] ?>">Edit</a>
                                    <a class="btn <?= (int) $blog['is_publish'] === 1 ? 'btn-danger' : '' ?>" href="blog_toggle.php?id=<?= (int) $blog['id'] ?>">
                                        <?= (int) $blog['is_publish'] === 1 ? 'Unpublish' : 'Publish' ?>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
