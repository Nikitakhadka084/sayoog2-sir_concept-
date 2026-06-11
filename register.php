<?php
require_once __DIR__ . '/config.php';

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if ($name === '' || $email === '' || $address === '' || $phone === '' || $password === '' || $confirm === '') {
        setFlash('error', 'All fields are required.');
    } elseif ($password !== $confirm) {
        setFlash('error', 'Passwords do not match.');
    } else {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);
        if ($stmt->fetch()) {
            setFlash('error', 'An account with that email already exists.');
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO users (name, email, address, phone, password) VALUES (:name, :email, :address, :phone, :password)');
            $stmt->execute([
                ':name' => $name,
                ':email' => $email,
                ':address' => $address,
                ':phone' => $phone,
                ':password' => $hashed,
            ]);

            setFlash('success', 'Registration successful. You can now log in.');
            header('Location: login.php');
            exit;
        }
    }
}

$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | <?= APP_NAME ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>
    <div class="auth-shell">
        <div class="auth-layout">
            <div class="auth-card">
                <div class="hero-badge">🌱 Join Sayog</div>
                <h1>Create your account</h1>
                <p>Join the Sayog community and start sharing food with care.</p>
                <?php if ($flash): ?>
                    <div class="message <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
                <?php endif; ?>
                <form method="post" class="form-grid two-col" style="margin-top: 18px;">
                    <div class="input-group">
                        <label for="name">Full name</label>
                        <input id="name" type="text" name="name" required>
                    </div>
                    <div class="input-group">
                        <label for="email">Email</label>
                        <input id="email" type="email" name="email" required>
                    </div>
                    <div class="input-group">
                        <label for="address">Address</label>
                        <input id="address" type="text" name="address" required>
                    </div>
                    <div class="input-group">
                        <label for="phone">Phone</label>
                        <input id="phone" type="text" name="phone" required>
                    </div>
                    <div class="input-group">
                        <label for="password">Password</label>
                        <input id="password" type="password" name="password" required>
                    </div>
                    <div class="input-group">
                        <label for="confirm_password">Confirm password</label>
                        <input id="confirm_password" type="password" name="confirm_password" required>
                    </div>
                    <div class="form-actions full-span">
                        <button type="submit">Register</button>
                    </div>
                </form>
                <div class="link-row">
                    <a href="login.php" class="small">Already registered? Login</a>
                    <a href="index.php" class="small">Back home</a>
                </div>
            </div>
            <div class="auth-illustration">
                <div class="hero-badge">💛 Kindness network</div>
                <h2>Be part of something meaningful</h2>
                <p>Your account helps donors and receivers meet in a safe, reliable way.</p>
                <ul class="feature-list">
                    <li class="feature-item">✅ Create your profile in seconds</li>
                    <li class="feature-item">✅ Share or request food easily</li>
                    <li class="feature-item">✅ Stay connected through updates</li>
                </ul>
            </div>
        </div>
    </div>
</body>

</html>