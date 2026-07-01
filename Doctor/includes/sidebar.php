<div class="sidebar" id="sidebar">
    <div class="brand-wrap">
        <div class="brand-logo">
            <i class="bi bi-heart-pulse-fill"></i>
        </div>

        <div>
            <div class="brand-title">DiaSafe</div>
            <div class="brand-subtitle">Doctor Panel</div>
        </div>
    </div>

    <a class="nav-item-link <?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>" href="dashboard.php">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>

    <a class="nav-item-link <?= basename($_SERVER['PHP_SELF']) == 'patients.php' ? 'active' : '' ?>" href="patients.php">
        <i class="bi bi-person-vcard"></i> My Patients
    </a>

    <a class="nav-item-link <?= basename($_SERVER['PHP_SELF']) == 'medical_consultations.php' ? 'active' : '' ?>" href="medical_consultations.php">
        <i class="bi bi-chat-dots"></i> Consultations
    </a>

    <a class="nav-item-link <?= basename($_SERVER['PHP_SELF']) == 'diet_plans.php' ? 'active' : '' ?>" href="diet_plans.php">
        <i class="bi bi-clipboard2-heart"></i> Diet Plans
    </a>

    <a class="nav-item-link <?= basename($_SERVER['PHP_SELF']) == 'posts.php' ? 'active' : '' ?>" href="posts.php">
        <i class="bi bi-megaphone"></i> Doctor Posts
    </a>

    <a class="nav-item-link" href="logout.php">
        <i class="bi bi-box-arrow-right"></i> Logout
    </a>
</div>

<div class="sidebar-overlay" id="sidebarOverlay"></div>
