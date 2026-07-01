<div class="topbar">
    <button class="btn btn-light d-lg-none" id="menuBtn">
        <i class="bi bi-list"></i>
    </button>

    <div>
        <h4 class="page-title mb-0">
            <?= isset($page_title) ? e($page_title) : 'DiaSafe Caregivers' ?>
        </h4>
    </div>

    <div class="ms-auto d-flex align-items-center gap-2">
        <span class="badge text-bg-info px-3 py-2">Caregiver</span>
        <span class="fw-semibold">
            <?= e($_SESSION['caregiver_name'] ?? 'Caregiver') ?>
        </span>
    </div>
</div>
