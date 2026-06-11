<?php
$activePage = $activePage ?? 'dashboard';
$user = currentUser();
?>
<aside class="sidebar">
    <div class="brand">
        <div class="brand-mark">S</div>
        <div>
            <h3>Sayog Connect</h3>
            <p>Food sharing hub</p>
        </div>
    </div>

    <nav class="nav-links">
        <a class="nav-link <?= $activePage === 'dashboard' ? 'active' : '' ?>" href="dashboard.php">🏠 Home Feed</a>
        <a class="nav-link <?= $activePage === 'create' ? 'active' : '' ?>" href="create_donation.php">➕ Create Donation</a>
        <a class="nav-link <?= $activePage === 'request' ? 'active' : '' ?>" href="request_food.php">🍽️ Request Food</a>
        <a class="nav-link <?= $activePage === 'incoming' ? 'active' : '' ?>" href="incoming_requests.php">📥 Manage Incoming Requests</a>
        <a class="nav-link <?= $activePage === 'my-requests' ? 'active' : '' ?>" href="my_requests.php">🧾 Our Requests</a>
        <a class="nav-link <?= $activePage === 'track-donations' ? 'active' : '' ?>" href="track_donations.php">📦 Track Our Donations</a>
        <a class="nav-link <?= $activePage === 'track-requests' ? 'active' : '' ?>" href="track_requests.php">🚚 Track Our Requests</a>
        <a class="nav-link <?= $activePage === 'notifications' ? 'active' : '' ?>" href="notifications.php">🔔 Notifications</a>
        <a class="nav-link <?= $activePage === 'profile' ? 'active' : '' ?>" href="profile.php">👤 Profile</a>
    </nav>

    <div class="sidebar-foot">
        <a class="nav-link danger" href="logout.php">🚪 Log out</a>
    </div>
</aside>