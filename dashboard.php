<?php
require_once __DIR__ . '/config.php';
requireLogin();

$user = currentUser();
if (!$user || !is_array($user)) {
    redirect('login.php');
}

$flash = getFlash();

$stmt = $pdo->prepare('SELECT COUNT(*) FROM donations');
$stmt->execute();
$totalDonations = $stmt->fetchColumn();

$stmt = $pdo->prepare('SELECT COUNT(*) FROM donations WHERE donor_id = :user_id');
$stmt->execute([':user_id' => $user['id']]);
$myDonations = $stmt->fetchColumn();

$stmt = $pdo->prepare('SELECT COUNT(*) FROM requests r JOIN donations d ON d.id = r.donation_id WHERE d.donor_id = :user_id AND r.status = "pending"');
$stmt->execute([':user_id' => $user['id']]);
$pendingRequests = $stmt->fetchColumn();

$stmt = $pdo->prepare('SELECT r.id, r.status, r.quantity_requested, r.created_at, d.food_item, d.pickup_address, u.name AS consumer_name FROM requests r JOIN donations d ON d.id = r.donation_id JOIN users u ON u.id = r.consumer_id WHERE d.donor_id = :user_id ORDER BY r.created_at DESC LIMIT 8');
$stmt->execute([':user_id' => $user['id']]);
$incoming = $stmt->fetchAll();

$stmt = $pdo->prepare('SELECT d.*, u.name AS donor_name FROM donations d JOIN users u ON u.id = d.donor_id ORDER BY d.created_at DESC LIMIT 10');
$stmt->execute();
$feed = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | <?= APP_NAME ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>
    <div class="dashboard-layout">
        <?php $activePage = 'dashboard';
        include __DIR__ . '/includes/sidebar.php'; ?>
        <main class="main-panel page-shell">
            <section class="hero-banner">
                <div>
                    <div class="hero-badge">🌱 Community care in motion</div>
                    <h2>Welcome back, <?= e($user['name'] ?? 'User'); ?> 👋</h2>
                    <p>Your community food network is active today.</p>
                </div>
                <div class="hero-actions">
                    <a href="create_donation.php" class="btn-link">+ Create donation</a>
                    <a href="incoming_requests.php" class="btn-link secondary">Review requests</a>
                </div>
            </section>

            <?php if ($flash && is_array($flash)): ?>
                <div class="message <?= e($flash['type'] ?? 'info') ?>"><?= e($flash['message'] ?? '') ?></div>
            <?php endif; ?>

            <section class="stats-row">
                <div class="dashboard-card metric-card">
                    <div class="stat-label">Community donations</div>
                    <div class="stat-value"><?= e($totalDonations ?? 0) ?></div>
                </div>
                <div class="dashboard-card metric-card">
                    <div class="stat-label">Your donations</div>
                    <div class="stat-value"><?= e($myDonations ?? 0) ?></div>
                </div>
                <div class="dashboard-card metric-card">
                    <div class="stat-label">Pending requests</div>
                    <div class="stat-value"><?= e($pendingRequests ?? 0) ?></div>
                </div>
            </section>

            <section class="grid-2">
                <div class="feed-card">
                    <div class="section-title">
                        <h3>Live feed</h3>
                        <span class="small">Fresh updates</span>
                    </div>
                    <?php if ($feed && count($feed) > 0): ?>
                        <?php foreach ($feed as $donation): ?>
                            <div class="activity-card">
                                <div class="activity-meta">
                                    <div>
                                        <strong><?= e($donation['food_item'] ?? 'Unknown') ?></strong>
                                        <div class="meta">Posted by <?= e($donation['donor_name'] ?? 'Unknown') ?> • <?= e($donation['created_at'] ?? 'Unknown') ?></div>
                                    </div>
                                    <span class="badge <?= e($donation['status'] ?? 'unknown') ?>"><?= e(ucfirst($donation['status'] ?? 'Unknown')) ?></span>
                                </div>
                                <p><?= e($donation['description'] ?: 'No extra notes provided.') ?></p>
                                <div class="chips">
                                    <span class="chip">Qty: <?= e($donation['quantity'] ?? 'N/A') ?></span>
                                    <span class="chip">Pickup: <?= e($donation['pickup_address'] ?? 'N/A') ?></span>
                                    <span class="chip">Expiry: <?= e($donation['expiry_time'] ?? 'N/A') ?></span>
                                </div>
                                <a href="request_food.php?donation_id=<?= e($donation['id'] ?? '') ?>" class="btn-link secondary">Request this food</a>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="empty-state">No donations yet. Be the first to share food!</div>
                    <?php endif; ?>
                </div>

                <div class="feed-card">
                    <div class="section-title">
                        <h3>Incoming activity</h3>
                        <span class="small">Needs review</span>
                    </div>
                    <?php if (!$incoming || count($incoming) === 0): ?>
                        <div class="empty-state">No requests yet. Share a donation to start the conversation.</div>
                    <?php else: ?>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Consumer</th>
                                    <th>Food</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($incoming as $request): ?>
                                    <tr>
                                        <td><?= e($request['consumer_name'] ?? 'Unknown') ?></td>
                                        <td><?= e($request['food_item'] ?? 'Unknown') ?></td>
                                        <td><span class="badge <?= e($request['status'] ?? 'unknown') ?>"><?= e(ucfirst($request['status'] ?? 'Unknown')) ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </section>
        </main>
    </div>
</body>

</html>