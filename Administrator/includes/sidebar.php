<div class="sidebar" id="sidebar">
    <div class="brand-wrap">
        <div class="brand-logo"><i class="bi bi-heart-pulse-fill"></i></div>
        <div><div class="brand-title">DiaSafe</div><div class="brand-subtitle">Admin Panel</div></div>
    </div>
    <?php $page = basename($_SERVER['PHP_SELF']); ?>
    <a class="nav-item-link <?= $page=='dashboard.php'?'active':'' ?>" href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a class="nav-item-link <?= $page=='users.php'?'active':'' ?>" href="users.php"><i class="bi bi-people"></i> Users</a>
    <a class="nav-item-link <?= $page=='patients.php'?'active':'' ?>" href="patients.php"><i class="bi bi-person-vcard"></i> Patients</a>
    <a class="nav-item-link <?= $page=='doctors_chart.php'?'active':'' ?>" href="doctors_chart.php"><i class="bi bi-bar-chart"></i> Doctors Chart</a>
    <a class="nav-item-link <?= $page=='readings.php'?'active':'' ?>" href="readings.php"><i class="bi bi-activity"></i> Readings</a>
    <a class="nav-item-link <?= $page=='alerts.php'?'active':'' ?>" href="alerts.php"><i class="bi bi-bell"></i> Alerts</a>
    <a class="nav-item-link <?= $page=='feedback.php'?'active':'' ?>" href="feedback.php"><i class="bi bi-chat-square-heart"></i> Feedback</a>
    <a class="nav-item-link <?= $page=='reports.php'?'active':'' ?>" href="reports.php"><i class="bi bi-file-earmark-medical"></i> Reports</a>
    <a class="nav-item-link" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div><div class="sidebar-overlay" id="sidebarOverlay"></div>
