<nav class="mobile-bottom-nav">
    <a href="dashboard.php" class="<?= basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'active' : '' ?>">
        <i class="bi bi-house"></i>
        <span>Home</span>
    </a>

    <a href="readings.php" class="<?= basename($_SERVER['PHP_SELF']) === 'readings.php' ? 'active' : '' ?>">
        <i class="bi bi-droplet-half"></i>
        <span>Readings</span>
    </a>

    <a href="alerts.php" class="<?= basename($_SERVER['PHP_SELF']) === 'alerts.php' ? 'active' : '' ?>">
        <i class="bi bi-bell"></i>
        <span>Alerts</span>
    </a>

    <a href="messages.php" class="<?= basename($_SERVER['PHP_SELF']) === 'messages.php' ? 'active' : '' ?>">
        <i class="bi bi-envelope-heart"></i>
        <span>Messages</span>
    </a>

    <a href="profile.php" class="<?= basename($_SERVER['PHP_SELF']) === 'profile.php' ? 'active' : '' ?>">
        <i class="bi bi-person"></i>
        <span>Profile</span>
    </a>
</nav>
