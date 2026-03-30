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
    set_flash('error', 'You are not allowed to update this blog status.');
    redirect('/dashboard.php');
}

$nextStatus = (int) $blog['is_publish'] === 1 ? 0 : 1;
$stmt = db()->prepare('UPDATE blogs SET is_publish = ?, updated_at = NOW() WHERE id = ?');
$stmt->bind_param('ii', $nextStatus, $blogId);
$stmt->execute();
$stmt->close();

set_flash('success', $nextStatus === 1 ? 'Blog published successfully.' : 'Blog unpublished successfully.');
redirect('/dashboard.php');
