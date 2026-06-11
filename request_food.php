<?php
require_once __DIR__ . '/config.php';
requireLogin();

$user = currentUser();
$flash = getFlash();

$stmt = $pdo->prepare('SELECT d.*, u.name AS donor_name FROM donations d JOIN users u ON u.id = d.donor_id WHERE d.status = "available" AND d.donor_id != :user_id ORDER BY d.created_at DESC');
$stmt->execute([':user_id' => $user['id']]);
$donations = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $donationId = (int) ($_POST['donation_id'] ?? 0);
    $quantityRequested = trim($_POST['quantity_requested'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($donationId <= 0 || $quantityRequested === '') {
        setFlash('error', 'Please choose a donation and enter the quantity requested.');
    } else {
        $stmt = $pdo->prepare('SELECT id, donor_id, status FROM donations WHERE id = :donation_id LIMIT 1');
        $stmt->execute([':donation_id' => $donationId]);
        $donation = $stmt->fetch();

        if (!$donation || $donation['donor_id'] == $user['id']) {
            setFlash('error', 'That donation is not available for request.');
        } else {
            $stmt = $pdo->prepare('SELECT id FROM requests WHERE donation_id = :donation_id AND consumer_id = :consumer_id AND status IN ("pending", "approved") LIMIT 1');
            $stmt->execute([':donation_id' => $donationId, ':consumer_id' => $user['id']]);
            if ($stmt->fetch()) {
                setFlash('error', 'You already have a pending or approved request for that donation.');
            } else {
                $stmt = $pdo->prepare('INSERT INTO requests (donation_id, consumer_id, quantity_requested, message, status) VALUES (:donation_id, :consumer_id, :quantity_requested, :message, "pending")');
                $stmt->execute([
                    ':donation_id' => $donationId,
                    ':consumer_id' => $user['id'],
                    ':quantity_requested' => $quantityRequested,
                    ':message' => $message,
                ]);

                $pdo->prepare('UPDATE donations SET status = "requested" WHERE id = :donation_id')->execute([':donation_id' => $donationId]);
                setFlash('success', 'Your request was submitted successfully.');
            }
        }
    }

    header('Location: request_food.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Food | <?= APP_NAME ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>
    <div class="dashboard-layout">
        <?php $activePage = 'request';
        include __DIR__ . '/includes/sidebar.php'; ?>
        <main class="main-panel">
            <section class="page-header">
                <div>
                    <h1>Request food</h1>
                    <p>Choose an available donation and send a short request note.</p>
                </div>
            </section>

            <?php if ($flash): ?>
                <div class="message <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
            <?php endif; ?>

            <section class="form-card" style="padding: 24px;">
                <form method="post" class="form-grid">
                    <div class="input-group">
                        <label for="donation_id">Donation</label>
                        <select id="donation_id" name="donation_id" required>
                            <option value="">Select a donation</option>
                            <?php foreach ($donations as $donation): ?>
                                <option value="<?= e($donation['id']) ?>"><?= e($donation['food_item']) ?> - <?= e($donation['quantity']) ?> by <?= e($donation['donor_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="input-group">
                        <label for="quantity_requested">Quantity requested</label>
                        <input id="quantity_requested" type="text" name="quantity_requested" required>
                    </div>
                    <div class="input-group">
                        <label for="message">Message</label>
                        <textarea id="message" name="message" rows="4"></textarea>
                    </div>
                    <button type="submit">Send request</button>
                </form>
            </section>

            <section class="feed-card">
                <h3>Available donations</h3>
                <?php if (!$donations): ?>
                    <p class="small">There are no available donations right now. Please check back later.</p>
                <?php else: ?>
                    <?php foreach ($donations as $donation): ?>
                        <div class="feed-card" style="padding: 16px; border: 1px solid var(--border);">
                            <div class="page-header" style="align-items: flex-start;">
                                <div>
                                    <strong><?= e($donation['food_item']) ?></strong>
                                    <div class="meta">From <?= e($donation['donor_name']) ?> • <?= e($donation['created_at']) ?></div>
                                </div>
                                <span class="badge available">Available</span>
                            </div>
                            <p><?= e($donation['description'] ?: 'No extra notes provided.') ?></p>
                            <div class="chips">
                                <span class="chip">Qty: <?= e($donation['quantity']) ?></span>
                                <span class="chip">Pickup: <?= e($donation['pickup_address']) ?></span>
                                <span class="chip">Expiry: <?= e($donation['expiry_time']) ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </section>
        </main>
    </div>
</body>

</html>