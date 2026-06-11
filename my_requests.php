<?php
require_once __DIR__ . '/config.php';
requireLogin();

$user = currentUser();
$flash = getFlash();

$stmt = $pdo->prepare('SELECT r.id, r.status, r.quantity_requested, r.message, r.created_at, d.food_item, d.pickup_address, u.name AS donor_name FROM requests r JOIN donations d ON d.id = r.donation_id JOIN users u ON u.id = d.donor_id WHERE r.consumer_id = :user_id ORDER BY r.created_at DESC');
$stmt->execute([':user_id' => $user['id']]);
$requests = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Requests | <?= APP_NAME ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>
    <div class="dashboard-layout">
        <?php $activePage = 'my-requests';
        include __DIR__ . '/includes/sidebar.php'; ?>
        <main class="main-panel page-shell">
            <section class="hero-banner">
                <div>
                    <div class="hero-badge">🧾 Request history</div>
                    <h2>Our requests</h2>
                    <p>Keep track of every food request you have made.</p>
                </div>
                <div class="hero-actions">
                    <a href="request_food.php" class="btn-link">Make a request</a>
                </div>
            </section>

            <?php if ($flash): ?>
                <div class="message <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
            <?php endif; ?>

            <section class="feed-card">
                <div class="section-title">
                    <h3>Your request list</h3>
                    <span class="badge approved">Active requests</span>
                </div>
                <?php if (!$requests): ?>
                    <div class="empty-state">You have not made any requests yet.</div>
                <?php else: ?>
                    <div class="table-wrap">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Food</th>
                                    <th>Donor</th>
                                    <th>Quantity</th>
                                    <th>Status</th>
                                    <th>Message</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($requests as $request): ?>
                                    <tr>
                                        <td><?= e($request['food_item']) ?><br><span class="small"><?= e($request['pickup_address']) ?></span></td>
                                        <td><?= e($request['donor_name']) ?></td>
                                        <td><?= e($request['quantity_requested']) ?></td>
                                        <td><span class="badge <?= e($request['status']) ?>"><?= e(ucfirst($request['status'])) ?></span></td>
                                        <td><?= e($request['message'] ?: 'No note') ?></td>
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