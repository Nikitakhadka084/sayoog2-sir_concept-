<?php
require_once __DIR__ . '/config.php';
requireLogin();

$user = currentUser();
$flash = getFlash();

$stmt = $pdo->prepare('SELECT r.id, r.status, r.quantity_requested, r.created_at, d.food_item, u.name AS consumer_name FROM requests r JOIN donations d ON d.id = r.donation_id JOIN users u ON u.id = r.consumer_id WHERE d.donor_id = :user_id ORDER BY r.created_at DESC LIMIT 10');
$stmt->execute([':user_id' => $user['id']]);
$notifications = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications & Profile | <?= APP_NAME ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>
    <div class="dashboard-layout">
        <?php $activePage = 'notifications';
        include __DIR__ . '/includes/sidebar.php'; ?>
        <main class="main-panel page-shell">
            <section class="hero-banner">
                <div>
                    <div class="hero-badge">🔔 Activity center</div>
                    <h2>Notifications</h2>
                    <p>Stay updated on requests and response activity.</p>
                </div>
                <div class="hero-actions">
                    <a href="dashboard.php" class="btn-link secondary">Back to home</a>
                </div>
            </section>

            <?php if ($flash): ?>
                <div class="message <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
            <?php endif; ?>

            <section class="feed-card">
                <div class="section-title">
                    <h3>Latest notifications</h3>
                    <span class="badge approved">Live updates</span>
                </div>
                <?php if (!$notifications): ?>
                    <div class="empty-state">No updates yet. New requests will appear here.</div>
                <?php else: ?>
                    <?php foreach ($notifications as $notification): ?>
                        <?php $badgeClass = $notification['status'] ?? 'pending'; ?>
                        <div class="activity-card">
                            <div class="activity-meta">
                                <div>
                                    <strong><?= e($notification['consumer_name']) ?></strong>
                                    <div class="meta">Requested <?= e($notification['quantity_requested']) ?> of <?= e($notification['food_item']) ?>.</div>
                                </div>
                                <span class="badge <?= e($badgeClass) ?>"><?= e(ucfirst($notification['status'] ?? 'Pending')) ?></span>
                            </div>
                            <div class="small">Status updated • <?= e($notification['created_at']) ?></div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </section>
        </main>
    </div>
</body>

</html>