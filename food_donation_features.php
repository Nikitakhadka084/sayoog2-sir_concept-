<?php
require_once __DIR__ . '/config.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food Donation Features | <?= APP_NAME ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>
    <div class="landing-shell">
        <div class="landing-card">
            <section class="landing-hero">
                <div>
                    <div class="hero-badge">🍽️ Food donation features</div>
                    <h1>Everything you need to share food with care</h1>
                    <p>From posting donations to tracking requests, this experience is built to feel simple, friendly, and impactful.</p>
                    <div class="hero-actions">
                        <a href="register.php" class="btn-link">Get started</a>
                        <a href="index.php" class="btn-link secondary">Back home</a>
                    </div>
                </div>
                <div class="landing-preview">
                    <div class="preview-card">
                        <div class="preview-header">How the flow works</div>
                        <div class="preview-item"><strong>1. Create donation</strong><span>Post details</span></div>
                        <div class="preview-item"><strong>2. Share to feed</strong><span>Visible to all</span></div>
                        <div class="preview-item"><strong>3. Receive requests</strong><span>Status updates</span></div>
                    </div>
                </div>
            </section>

            <section class="feature-grid">
                <article class="feature-card">
                    <div class="feature-icon">📝</div>
                    <h3>Publish donation</h3>
                    <p>Add food item, quantity, expiry, pickup address, contact and description in one clear form.</p>
                </article>
                <article class="feature-card">
                    <div class="feature-icon">📣</div>
                    <h3>Show on feed</h3>
                    <p>Every donation appears in the live feed so nearby members can discover and request it quickly.</p>
                </article>
                <article class="feature-card">
                    <div class="feature-icon">🔄</div>
                    <h3>Manage requests</h3>
                    <p>Approve, reject, or complete incoming requests and keep everything organized in real time.</p>
                </article>
            </section>

            <section class="support-grid">
                <div class="support-card">
                    <div class="hero-badge">🌱 Built for impact</div>
                    <h3>Make sharing feel effortless</h3>
                    <p>Whether you are donating extra food or requesting a meal for someone in need, the experience stays clear and compassionate.</p>
                </div>
                <div class="support-card">
                    <div class="hero-badge">🤝 Community ready</div>
                    <h3>Join the movement</h3>
                    <p>Register today and start making a difference through simple, modern food sharing.</p>
                    <div class="hero-actions" style="margin-top: 12px;">
                        <a href="register.php" class="btn-link">Register now</a>
                        <a href="login.php" class="btn-link secondary">Login</a>
                    </div>
                </div>
            </section>
        </div>
    </div>
</body>

</html>