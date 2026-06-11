<?php
require_once __DIR__ . '/config.php';

if (isset($_SESSION['user_id'])) {
    redirect('dashboard.php');
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME ?> - Share Food, Build Community</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>
    <div class="landing-shell">
        <div class="landing-card">
            <nav class="landing-navbar">
                <div class="nav-brand">
                    <div class="brand-mark">S</div>
                    <span>Sayog Connect</span>
                </div>
                <div class="nav-links">
                    <a href="index.php">Home</a>
                    <a href="food_donation_features.php">About</a>
                    <a href="food_donation_features.php">Story</a>
                    <a href="login.php">Login</a>
                    <a href="register.php" class="btn-link" style="padding: 8px 12px; box-shadow: none;">Get Started</a>
                </div>
            </nav>

            <section class="landing-hero">
                <div>
                    <div class="hero-badge">🌍 Share food. Strengthen community.</div>
                    <h1>Sayog Connect</h1>
                    <p>Bring food donors and receivers together through one warm, modern dashboard designed for community care.</p>
                    <div class="hero-actions">
                        <a href="register.php" class="btn-link">Create account</a>
                        <a href="food_donation_features.php" class="btn-link secondary">Explore features</a>
                    </div>
                    <div class="pill-row">
                        <span class="feature-pill">Live feed</span>
                        <span class="feature-pill">Donation sharing</span>
                        <span class="feature-pill">Request tracking</span>
                    </div>
                </div>
                <div class="landing-preview">
                    <div class="preview-card">
                        <div class="preview-header">Community activity</div>
                        <div class="preview-item"><strong>Fresh rice packs</strong><span>2m ago</span></div>
                        <div class="preview-item"><strong>Vegetable boxes</strong><span>15m ago</span></div>
                        <div class="preview-item"><strong>Milk and bread</strong><span>1h ago</span></div>
                    </div>
                </div>
            </section>

            <section class="landing-stats">
                <div class="dashboard-card metric-card">
                    <div class="stat-label">Community reach</div>
                    <div class="stat-value">24/7</div>
                </div>
                <div class="dashboard-card metric-card">
                    <div class="stat-label">Active donors</div>
                    <div class="stat-value">Fast</div>
                </div>
                <div class="dashboard-card metric-card">
                    <div class="stat-label">Request updates</div>
                    <div class="stat-value">Live</div>
                </div>
            </section>

            <section class="feature-grid">
                <article class="feature-card">
                    <div class="feature-icon">🍲</div>
                    <h3>Create donations</h3>
                    <p>Post food details, quantities, pickup info, and notes in a few simple steps.</p>
                </article>
                <article class="feature-card">
                    <div class="feature-icon">🧾</div>
                    <h3>Request food</h3>
                    <p>Browse available food items and send requests directly to donors in the community.</p>
                </article>
                <article class="feature-card">
                    <div class="feature-icon">📈</div>
                    <h3>Track activity</h3>
                    <p>Keep requests, donations, and statuses organized in one clean social-style dashboard.</p>
                </article>
            </section>

            <section class="support-grid">
                <div class="support-card">
                    <div class="hero-badge">💛 Why it matters</div>
                    <h3>Built for people who want to help</h3>
                    <p>Sayog Connect makes food sharing feel welcoming, transparent, and easy to manage for donors and receivers alike.</p>
                </div>
                <div class="support-card">
                    <div class="hero-badge">🚀 Ready to begin?</div>
                    <h3>Start helping today</h3>
                    <p>Create your account, publish a donation, or explore the full feature experience.</p>
                    <div class="hero-actions" style="margin-top: 12px;">
                        <a href="register.php" class="btn-link">Join now</a>
                        <a href="login.php" class="btn-link secondary">Log in</a>
                    </div>
                </div>
            </section>
        </div>
    </div>
</body>

</html>