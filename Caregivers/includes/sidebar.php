<div class="sidebar" id="sidebar">
    <div class="brand-wrap">
        <div class="brand-logo">
            <i class="bi bi-heart-pulse-fill"></i>
        </div>

        <div>
            <div class="brand-title">DiaSafe</div>
            <div class="brand-subtitle">Caregiver Panel</div>
        </div>
    </div>

    <a class="nav-item-link <?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>" href="dashboard.php">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>

    <a class="nav-item-link <?= basename($_SERVER['PHP_SELF']) == 'health_chart.php' ? 'active' : '' ?>" href="health_chart.php">
        <i class="bi bi-graph-up"></i> Health Chart
    </a>

    <a class="nav-item-link" href="logout.php">
        <i class="bi bi-box-arrow-right"></i> Logout
    </a>
</div>

<div class="sidebar-overlay" id="sidebarOverlay"></div>
