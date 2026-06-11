<?php
require_once __DIR__ . '/config.php';
requireLogin();

$user = currentUser();
$flash = getFlash();

$stmt = $pdo->prepare('SELECT r.*, d.food_item, d.pickup_address, u.name AS donor_name FROM requests r JOIN donations d ON d.id = r.donation_id JOIN users u ON u.id = d.donor_id WHERE r.consumer_id = :user_id ORDER BY r.created_at DESC');
$stmt->execute([':user_id' => $user['id']]);
$requests = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Requests | <?= APP_NAME ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>
    <div class="dashboard-layout">
        <?php $activePage = 'track-requests';
        include __DIR__ . '/includes/sidebar.php'; ?>
        <main class="main-panel page-shell">
            <section class="hero-banner">
                <div>
                    <div class="hero-badge">🚚 Request journey</div>
                    <h2>Track our requests</h2>
                    <p>Follow the journey of every request you submitted.</p>
                </div>
                <div class="hero-actions">
                    <a href="my_requests.php" class="btn-link secondary">View request list</a>
                </div>
            </section>

            <?php if ($flash): ?>
                <div class="message <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
            <?php endif; ?>

            <section class="feed-card">
                <div class="section-title">
                    <h3>Tracking overview</h3>
                    <span class="badge approved">Updated status</span>
                </div>
                <?php if (!$requests): ?>
                    <div class="empty-state">There are no tracked requests yet.</div>
                <?php else: ?>
                    <div class="table-wrap">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Food</th>
                                    <th>Donor</th>
                                    <th>Requested Qty</th>
                                    <th>Created</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($requests as $request): ?>
                                    <tr>
                                        <td><?= e($request['food_item']) ?><br><span class="small"><?= e($request['pickup_address']) ?></span></td>
                                        <td><?= e($request['donor_name']) ?></td>
                                        <td><?= e($request['quantity_requested']) ?></td>
                                        <td><?= e($request['created_at']) ?></td>
                                        <td><span class="badge <?= e($request['status']) ?>"><?= e(ucfirst($request['status'])) ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </section>
        </main>
    </div>
</body>

</html>