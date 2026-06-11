<?php
require_once __DIR__ . '/config.php';
requireLogin();

$user = currentUser();
$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile | <?= APP_NAME ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>
    <div class="dashboard-layout">
        <?php $activePage = 'profile';
        include __DIR__ . '/includes/sidebar.php'; ?>
        <main class="main-panel page-shell">
            <section class="hero-banner">
                <div class="profile-identity">
                    <div class="avatar"><?= e(substr($user['name'] ?? 'U', 0, 1)) ?></div>
                    <div>
                        <div class="hero-badge">🌟 Personal profile</div>
                        <h2><?= e($user['name'] ?? 'Member') ?></h2>
                        <p>Keep your details current and stay connected.</p>
                    </div>
                </div>
                <div class="hero-actions">
                    <a href="dashboard.php" class="btn-link secondary">Open dashboard</a>
                </div>
            </section>

            <?php if ($flash): ?>
                <div class="message <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
            <?php endif; ?>

            <section class="profile-grid">
                <div class="feed-card profile-card-surface">
                    <div class="section-title">
                        <h3>Profile details</h3>
                        <span class="badge approved">Verified</span>
                    </div>
                    <div class="info-row"><span class="info-label">Name</span><strong><?= e($user['name'] ?? '-') ?></strong></div>
                    <div class="info-row"><span class="info-label">Email</span><strong><?= e($user['email'] ?? '-') ?></strong></div>
                    <div class="info-row"><span class="info-label">Address</span><strong><?= e($user['address'] ?? '-') ?></strong></div>
                    <div class="info-row"><span class="info-label">Phone</span><strong><?= e($user['phone'] ?? '-') ?></strong></div>
                </div>
                <div class="feed-card profile-card-surface">
                    <div class="section-title">
                        <h3>Quick actions</h3>
                        <span class="small">Quick start</span>
                    </div>
                    <p class="small">Use the dashboard to create donations, request food, and manage incoming requests.</p>
                    <div class="hero-actions" style="margin-top: 12px;">
                        <a href="create_donation.php" class="btn-link">Create donation</a>
                        <a href="request_food.php" class="btn-link ghost">Request food</a>
                    </div>
                </div>
            </section>
        </main>
    </div>
</body>

</html>