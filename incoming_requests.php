<?php
require_once __DIR__ . '/config.php';
requireLogin();

$user = currentUser();
$flash = getFlash();

$stmt = $pdo->prepare('SELECT r.id, r.status, r.quantity_requested, r.message, r.created_at, d.food_item, d.pickup_address, u.name AS consumer_name, u.phone AS consumer_phone FROM requests r JOIN donations d ON d.id = r.donation_id JOIN users u ON u.id = r.consumer_id WHERE d.donor_id = :user_id ORDER BY r.created_at DESC');
$stmt->execute([':user_id' => $user['id']]);
$requests = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Incoming Requests | <?= APP_NAME ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>
    <div class="dashboard-layout">
        <?php $activePage = 'incoming';
        include __DIR__ . '/includes/sidebar.php'; ?>
        <main class="main-panel">
            <section class="page-header">
                <div>
                    <h1>Manage incoming requests</h1>
                    <p>Approve, reject, or complete requests for your donated food.</p>
                </div>
            </section>

            <?php if ($flash): ?>
                <div class="message <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
            <?php endif; ?>

            <section class="feed-card">
                <?php if (!$requests): ?>
                    <p class="small">No requests have arrived yet.</p>
                <?php else: ?>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Consumer</th>
                                <th>Food</th>
                                <th>Quantity</th>
                                <th>Message</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($requests as $request): ?>
                                <tr>
                                    <td><?= e($request['consumer_name']) ?><br><span class="small"><?= e($request['consumer_phone']) ?></span></td>
                                    <td><?= e($request['food_item']) ?><br><span class="small"><?= e($request['pickup_address']) ?></span></td>
                                    <td><?= e($request['quantity_requested']) ?></td>
                                    <td><?= e($request['message'] ?: 'No extra note') ?></td>
                                    <td><span class="badge <?= e($request['status']) ?>"><?= e(ucfirst($request['status'])) ?></span></td>
                                    <td>
                                        <?php if ($request['status'] === 'pending'): ?>
                                            <form action="handle_request.php" method="post" style="display:inline-block; margin:2px;">
                                                <input type="hidden" name="request_id" value="<?= e($request['id']) ?>">
                                                <input type="hidden" name="action" value="approve">
                                                <button type="submit" class="success">Approve</button>
                                            </form>
                                            <form action="handle_request.php" method="post" style="display:inline-block; margin:2px;">
                                                <input type="hidden" name="request_id" value="<?= e($request['id']) ?>">
                                                <input type="hidden" name="action" value="reject">
                                                <button type="submit" class="danger">Reject</button>
                                            </form>
                                        <?php elseif ($request['status'] === 'approved'): ?>
                                            <form action="handle_request.php" method="post" style="display:inline-block; margin:2px;">
                                                <input type="hidden" name="request_id" value="<?= e($request['id']) ?>">
                                                <input type="hidden" name="action" value="complete">
                                                <button type="submit" class="secondary">Complete</button>
                                            </form>
                                        <?php else: ?>
                                            <span class="small">No action needed</span>
                                        <?php endif; ?>
                                    </td>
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