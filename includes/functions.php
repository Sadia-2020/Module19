<?php

declare(strict_types=1);

require_once __DIR__ . '/db.php';

function redirect(string $path): void
{
    header('Location: ' . BASE_URL . $path);
    exit;
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

function get_flash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    return $flash;
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function is_logged_in(): bool
{
    return current_user() !== null;
}

function is_admin(): bool
{
    return is_logged_in() && (current_user()['user_type'] ?? '') === 'admin';
}

function require_guest(): void
{
    if (is_logged_in()) {
        redirect('/dashboard.php');
    }
}

function require_login(): void
{
    if (!is_logged_in()) {
        set_flash('error', 'Please login first.');
        redirect('/login.php');
    }
}

function old(string $key, string $default = ''): string
{
    return $_POST[$key] ?? $default;
}

function find_user_by_email(string $email): ?array
{
    $stmt = db()->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc() ?: null;
    $stmt->close();

    return $user;
}

function find_user_by_id(int $id): ?array
{
    $stmt = db()->prepare('SELECT id, name, email, phone, user_type, created_at FROM users WHERE id = ? LIMIT 1');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc() ?: null;
    $stmt->close();

    return $user;
}

function refresh_session_user(): void
{
    if (!is_logged_in()) {
        return;
    }

    $user = find_user_by_id((int) current_user()['id']);

    if ($user !== null) {
        $_SESSION['user'] = $user;
    }
}

function authenticate_user(array $user): void
{
    $_SESSION['user'] = [
        'id' => (int) $user['id'],
        'name' => $user['name'],
        'email' => $user['email'],
        'phone' => $user['phone'],
        'user_type' => $user['user_type'],
        'created_at' => $user['created_at'] ?? null,
    ];
}

function blog_publish_label(int $isPublish): string
{
    return $isPublish === 1 ? 'Published' : 'Unpublished';
}

function upload_image(array $file): string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Image upload failed.');
    }

    $tmpPath = $file['tmp_name'];
    $imageInfo = @getimagesize($tmpPath);

    if ($imageInfo === false) {
        throw new RuntimeException('Uploaded file must be an image.');
    }

    $allowedExtensions = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'image/webp' => 'webp',
    ];

    $mime = $imageInfo['mime'] ?? '';

    if (!isset($allowedExtensions[$mime])) {
        throw new RuntimeException('Only JPG, PNG, GIF, and WEBP images are allowed.');
    }

    $filename = uniqid('blog_', true) . '.' . $allowedExtensions[$mime];
    $destination = UPLOAD_DIR . '/' . $filename;

    if (!move_uploaded_file($tmpPath, $destination)) {
        throw new RuntimeException('Failed to save uploaded image.');
    }

    return $filename;
}

function delete_image_if_exists(?string $filename): void
{
    if (!$filename) {
        return;
    }

    $path = UPLOAD_DIR . '/' . $filename;

    if (is_file($path)) {
        unlink($path);
    }
}

function can_manage_blog(array $blog): bool
{
    $user = current_user();

    if ($user === null) {
        return false;
    }

    return is_admin() || (int) $blog['user_id'] === (int) $user['id'];
}

function fetch_blog_by_id(int $id): ?array
{
    $sql = 'SELECT blogs.*, users.name AS author_name, users.email AS author_email
            FROM blogs
            INNER JOIN users ON users.id = blogs.user_id
            WHERE blogs.id = ?
            LIMIT 1';
    $stmt = db()->prepare($sql);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $blog = $result->fetch_assoc() ?: null;
    $stmt->close();

    return $blog;
}

function fetch_comments_for_blog(int $blogId): array
{
    $stmt = db()->prepare(
        'SELECT comments.*, users.name AS commenter_name
         FROM comments
         INNER JOIN users ON users.id = comments.user_id
         WHERE comments.blog_id = ?
         ORDER BY comments.created_at DESC'
    );
    $stmt->bind_param('i', $blogId);
    $stmt->execute();
    $result = $stmt->get_result();
    $comments = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    return $comments;
}
