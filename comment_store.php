<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/index.php');
}

$blogId = (int) ($_POST['blog_id'] ?? 0);
$comment = trim($_POST['comment'] ?? '');
$blog = fetch_blog_by_id($blogId);

if ($blog === null) {
    set_flash('error', 'Blog not found.');
    redirect('/index.php');
}

if ((int) $blog['is_publish'] !== 1) {
    set_flash('error', 'Comments are allowed only on published blogs.');
    redirect('/blog_show.php?id=' . $blogId);
}

if ((int) $blog['user_id'] === (int) current_user()['id']) {
    set_flash('error', 'You cannot comment on your own blog.');
    redirect('/blog_show.php?id=' . $blogId);
}

if ($comment === '') {
    set_flash('error', 'Comment is required.');
    redirect('/blog_show.php?id=' . $blogId);
}

$userId = (int) current_user()['id'];
$stmt = db()->prepare('INSERT INTO comments (blog_id, user_id, comment) VALUES (?, ?, ?)');
$stmt->bind_param('iis', $blogId, $userId, $comment);
$stmt->execute();
$stmt->close();

set_flash('success', 'Comment added successfully.');
redirect('/blog_show.php?id=' . $blogId);
