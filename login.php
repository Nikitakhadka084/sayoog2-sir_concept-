<?php
require_once __DIR__ . '/config.php';

if (isset($_SESSION['user_id'])) {
    redirect('dashboard.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        setFlash('error', 'Email and password are required.');
    } else {
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            redirect('dashboard.php');
        }

        setFlash('error', 'Invalid email or password.');
    }
}

$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | <?= APP_NAME ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>
    <div class="auth-shell">
        <div class="auth-layout">
            <div class="auth-card">
                <div class="hero-badge">🔐 Welcome back</div>
                <h1>Sign in to continue</h1>
                <p>Access your community dashboard and help neighbors faster.</p>
                <?php if ($flash): ?>
                    <div class="message <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
                <?php endif; ?>
                <form method="post" class="form-grid" style="margin-top: 18px;">
                    <div class="input-group">
                        <label for="email">Email</label>
                        <input id="email" type="email" name="email" required>
                    </div>
                    <div class="input-group">
                        <label for="password">Password</label>
                        <input id="password" type="password" name="password" required>
                    </div>
                    <button type="submit">Log in</button>
                </form>
                <div class="link-row">
                    <a href="register.php" class="small">Need an account? Register</a>
                    <a href="index.php" class="small">Back home</a>
                </div>
            </div>
            <div class="auth-illustration">
                <div class="hero-badge">🤝 Community first</div>
                <h2>Share food with purpose</h2>
                <p>Create donations, respond to requests, and bring your neighborhood closer.</p>
                <ul class="feature-list">
                    <li class="feature-item">✅ Fast donation sharing</li>
                    <li class="feature-item">✅ Simple request tracking</li>
                    <li class="feature-item">✅ A trusted local network</li>
                </ul>
            </div>
        </div>
    </div>
</body>

</html>