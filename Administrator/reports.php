<?php
require_once 'includes/auth.php';
require_once 'config/db.php';
require_once 'includes/functions.php';

$page_title = 'Reports';
include 'includes/header.php';
include 'includes/sidebar.php';

$totalPatients = (int)$conn->query("SELECT COUNT(*) c FROM patients")->fetch_assoc()['c'];
$totalDoctors = (int)$conn->query("SELECT COUNT(*) c FROM users WHERE role='doctor'")->fetch_assoc()['c'];
$totalCaregivers = (int)$conn->query("SELECT COUNT(*) c FROM users WHERE role='caregiver'")->fetch_assoc()['c'];
$totalAlerts = (int)$conn->query("SELECT COUNT(*) c FROM alerts")->fetch_assoc()['c'];

$approval = $conn->query("
    SELECT patient_approval_status, COUNT(*) total
    FROM patients
    GROUP BY patient_approval_status
");

$generatedDate = date('Y-m-d h:i A');
?>

<style>
    .report-header-box {
        background: #ffffff;
        border-radius: 16px;
        padding: 22px;
        margin-bottom: 22px;
        box-shadow: 0 4px 18px rgba(0, 0, 0, 0.06);
        border: 1px solid #eef0f3;
    }

    .report-title {
        font-weight: 800;
        margin-bottom: 6px;
    }

    .report-subtitle {
        color: #6c757d;
        margin-bottom: 0;
    }

    .report-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        flex-wrap: wrap;
    }

    .print-btn {
        border: 0;
        border-radius: 10px;
        padding: 10px 18px;
        font-weight: 700;
        background: #0d6efd;
        color: #ffffff;
    }

    .print-btn:hover {
        background: #0b5ed7;
        color: #ffffff;
    }

    .report-print-area {
        background: #fff;
    }

    .print-only {
        display: none;
    }

    .summary-card {
        min-height: 125px;
    }

    .summary-card h6 {
        color: #6c757d;
        font-weight: 700;
    }

    .summary-card h2 {
        font-weight: 800;
        margin-bottom: 0;
    }

    @media print {
        @page {
            size: A4;
            margin: 14mm;
        }

        body {
            background: #ffffff !important;
            color: #000000 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
            font-size: 12px;
        }

        .sidebar,
        .topbar,
        .navbar,
        .report-actions,
        .no-print,
        footer,
        .footer {
            display: none !important;
        }

        .main-content {
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
        }

        .container-fluid {
            width: 100% !important;
            max-width: 100% !important;
            padding: 0 !important;
            margin: 0 !important;
        }

        .print-only {
            display: block !important;
        }

        .report-header-box,
        .card,
        .card-soft,
        .form-card {
            box-shadow: none !important;
            border: 1px solid #cccccc !important;
            border-radius: 8px !important;
            page-break-inside: avoid;
        }

        .report-header-box {
            padding: 15px !important;
            margin-bottom: 15px !important;
        }

        .row {
            display: flex !important;
            flex-wrap: wrap !important;
        }

        .col-md-3 {
            width: 25% !important;
            flex: 0 0 25% !important;
        }

        .col-12,
        .col-lg-6 {
            width: 50% !important;
            flex: 0 0 50% !important;
        }

        .card {
            margin-bottom: 12px !important;
        }

        .table {
            width: 100% !important;
            border-collapse: collapse !important;
        }

        .table th,
        .table td {
            border: 1px solid #999999 !important;
            padding: 8px !important;
        }

        .table thead th {
            background: #f1f1f1 !important;
            color: #000000 !important;
        }

        .display-5 {
            font-size: 28px !important;
        }

        h2 {
            font-size: 24px !important;
        }
    }
</style>

<div class="main-content">
    <?php include 'includes/topbar.php'; ?>

    <div class="container-fluid report-print-area" id="printReportArea">
        <div class="report-header-box">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h3 class="report-title">DiaSafe System Report</h3>
                    <p class="report-subtitle">General statistics, diabetes prevalence indicator, and patient approval summary.</p>
                    <p class="print-only mt-2 mb-0"><strong>Generated Date:</strong> <?= e($generatedDate) ?></p>
                </div>

                <div class="col-md-4 report-actions no-print">
                    <button type="button" class="print-btn" onclick="window.print()">
                        Print Report
                    </button>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card card-soft p-3 summary-card">
                    <h6>Patients</h6>
                    <h2><?= e($totalPatients) ?></h2>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card card-soft p-3 summary-card">
                    <h6>Doctors</h6>
                    <h2><?= e($totalDoctors) ?></h2>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card card-soft p-3 summary-card">
                    <h6>Caregivers</h6>
                    <h2><?= e($totalCaregivers) ?></h2>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card card-soft p-3 summary-card">
                    <h6>Alerts</h6>
                    <h2><?= e($totalAlerts) ?></h2>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-12 col-lg-6">
                <div class="card card-soft form-card p-3">
                    <h5 class="fw-bold mb-3">Jordan Diabetes Prevalence</h5>
                    <div class="display-5 fw-bold text-primary">20.5%</div>
                    <p class="mb-1 mt-2">
                        Adults aged 20–79, based on the International Diabetes Federation country profile for Jordan, 2024.
                    </p>
                    <small class="text-secondary">
                        This value is used in DiaSafe as a national reference indicator inside the report page.
                    </small>
                </div>
            </div>

            <div class="col-12 col-lg-6">
                <div class="card card-soft form-card p-3">
                    <h5 class="fw-bold mb-3">Patient Approval Summary</h5>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Status</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($approval && $approval->num_rows > 0): ?>
                                    <?php while ($r = $approval->fetch_assoc()): ?>
                                        <tr>
                                            <td><?= e(ucfirst($r['patient_approval_status'])) ?></td>
                                            <td><?= e($r['total']) ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="2" class="text-center">No approval data available</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="print-only mt-4">
            <p class="mb-0"><strong>Report Note:</strong> This report was generated from the DiaSafe admin dashboard database.</p>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
