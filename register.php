<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
require_guest();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['password_confirmation'] ?? '';

    if ($name === '') {
        $errors[] = 'Name is required.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'A valid email is required.';
    }

    if ($phone === '') {
        $errors[] = 'Phone is required.';
    }

    if (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters.';
    }

    if ($password !== $confirmPassword) {
        $errors[] = 'Password confirmation does not match.';
    }

    if (!$errors && find_user_by_email($email)) {
        $errors[] = 'This email is already registered.';
    }

    if (!$errors) {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $userType = 'user';
        $stmt = db()->prepare(
            'INSERT INTO users (name, email, phone, password, user_type) VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->bind_param('sssss', $name, $email, $phone, $passwordHash, $userType);

        if ($stmt->execute()) {
            $userId = (int) $stmt->insert_id;
            $stmt->close();
            $user = find_user_by_id($userId);

            if ($user !== null) {
                authenticate_user($user);
            }

            set_flash('success', 'Registration successful.');
            redirect('/dashboard.php');
        }

        $errors[] = 'Registration failed. Please try again.';
        $stmt->close();
    }
}

$pageTitle = 'Register';
require_once __DIR__ . '/includes/header.php';
?>

<div class="form-card">
    <h1>Create Account</h1>
    <p>Register with name, email, phone, and password.</p>

    <?php foreach ($errors as $error): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endforeach; ?>

    <form method="POST">
        <div class="form-group">
            <label for="name">Name</label>
            <input id="name" type="text" name="name" value="<?= e(old('name')) ?>" required>
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="<?= e(old('email')) ?>" required>
        </div>

        <div class="form-group">
            <label for="phone">Phone</label>
            <input id="phone" type="text" name="phone" value="<?= e(old('phone')) ?>" required>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>
        </div>

        <div class="form-group">
            <label for="password_confirmation">Confirm Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required>
        </div>

        <button type="submit">Register</button>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
