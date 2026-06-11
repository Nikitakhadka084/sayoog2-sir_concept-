<?php
require_once __DIR__ . '/config.php';
requireLogin();

$user = currentUser();
$flash = getFlash();

$stmt = $pdo->prepare('SELECT * FROM donations WHERE donor_id = :user_id ORDER BY created_at DESC');
$stmt->execute([':user_id' => $user['id']]);
$donations = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Donations | <?= APP_NAME ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>
    <div class="dashboard-layout">
        <?php $activePage = 'track-donations';
        include __DIR__ . '/includes/sidebar.php'; ?>
        <main class="main-panel">
            <section class="page-header">
                <div>
                    <h1>Track our donations</h1>
                    <p>Monitor the status of every donation you have shared.</p>
                </div>
            </section>

            <?php if ($flash): ?>
                <div class="message <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
            <?php endif; ?>

            <section class="feed-card">
                <?php if (!$donations): ?>
                    <p class="small">You have not created any donations yet.</p>
                <?php else: ?>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Food</th>
                                <th>Qty</th>
                                <th>Pickup</th>
                                <th>Expiry</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($donations as $donation): ?>
                                <tr>
                                    <td><?= e($donation['food_item']) ?><br><span class="small"><?= e($donation['description'] ?: 'No note') ?></span></td>
                                    <td><?= e($donation['quantity']) ?></td>
                                    <td><?= e($donation['pickup_address']) ?></td>
                                    <td><?= e(!empty($donation['expiry_time']) ? date('M j, Y H:i', strtotime($donation['expiry_time'])) : '—') ?></td>
                                    <td><span class="badge <?= e($donation['status']) ?>"><?= e(ucfirst($donation['status'])) ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </section>
        </main>
    </div>
</body>

</html>