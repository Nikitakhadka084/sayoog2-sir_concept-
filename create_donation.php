<?php
require_once __DIR__ . '/config.php';
requireLogin();

$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Donation | <?= APP_NAME ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>
    <div class="dashboard-layout">
        <?php $activePage = 'create';
        include __DIR__ . '/includes/sidebar.php'; ?>
        <main class="main-panel page-shell">
            <section class="hero-banner">
                <div>
                    <div class="hero-badge">🍲 Share nourishment</div>
                    <h2>Create a donation</h2>
                    <p>Share food that is fresh, safe, and ready for pickup.</p>
                </div>
                <div class="hero-actions">
                    <a href="dashboard.php" class="btn-link secondary">Back to feed</a>
                </div>
            </section>

            <?php if ($flash): ?>
                <div class="message <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
            <?php endif; ?>

            <section class="form-card" style="padding: 24px;">
                <div class="section-title">
                    <h3>Donation details</h3>
                    <span class="badge approved">Ready to publish</span>
                </div>
                <form action="submit_donation.php" method="post" class="form-grid two-col">
                    <div class="input-group">
                        <label for="food_item">Food item</label>
                        <input id="food_item" type="text" name="food_item" required>
                    </div>
                    <div class="input-group">
                        <label for="quantity">Quantity</label>
                        <input id="quantity" type="text" name="quantity" placeholder="e.g. 10 packs" required>
                    </div>
                    <div class="input-group">
                        <label for="expiry_time">Expiry time</label>
                        <input id="expiry_time" type="datetime-local" name="expiry_time" required>
                    </div>
                    <div class="input-group">
                        <label for="pickup_address">Pickup address</label>
                        <input id="pickup_address" type="text" name="pickup_address" required>
                    </div>
                    <div class="input-group">
                        <label for="phone">Contact phone</label>
                        <input id="phone" type="text" name="phone" required>
                    </div>
                    <div class="input-group full-span">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" rows="4"></textarea>
                    </div>
                    <div class="form-actions full-span">
                        <button type="submit">Publish donation</button>
                        <a href="dashboard.php" class="btn-link ghost">Cancel</a>
                    </div>
                </form>
            </section>
        </main>
    </div>
</body>

</html>