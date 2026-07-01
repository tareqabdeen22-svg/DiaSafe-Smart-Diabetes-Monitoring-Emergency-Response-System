<?php
function e($str) {
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

function set_flash($key, $msg) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $_SESSION[$key] = $msg;
}

function show_flash() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    foreach (['success', 'error'] as $type) {
        if (!empty($_SESSION[$type])) {
            $class = $type === 'success' ? 'success' : 'danger';
            echo '<div class="alert alert-' . $class . ' alert-dismissible fade show" role="alert">'
                . e($_SESSION[$type]) .
                '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
            unset($_SESSION[$type]);
        }
    }
}

function doctor_count($conn, $table, $doctor_id) {
    $doctor_id = (int)$doctor_id;

    if ($table === 'patients') {
        $sql = "SELECT COUNT(*) c FROM patients WHERE doctor_id = $doctor_id";
    } elseif ($table === 'glucose_readings') {
        $sql = "
            SELECT COUNT(g.reading_id) c
            FROM glucose_readings g
            INNER JOIN patients p ON g.patient_id = p.patient_id
            WHERE p.doctor_id = $doctor_id
        ";
    } elseif ($table === 'alerts') {
        $sql = "
            SELECT COUNT(a.alert_id) c
            FROM alerts a
            INNER JOIN patients p ON a.patient_id = p.patient_id
            WHERE p.doctor_id = $doctor_id
        ";
    } elseif ($table === 'reports') {
        $sql = "
            SELECT COUNT(r.report_id) c
            FROM reports r
            INNER JOIN patients p ON r.patient_id = p.patient_id
            WHERE p.doctor_id = $doctor_id
        ";
    } elseif ($table === 'medical_consultations') {
        $sql = "SELECT COUNT(*) c FROM medical_consultations WHERE doctor_id = $doctor_id";
    } elseif ($table === 'diet_plans') {
        $sql = "SELECT COUNT(*) c FROM diet_plans WHERE doctor_id = $doctor_id";
    } else {
        return 0;
    }

    $res = $conn->query($sql);
    $row = $res ? $res->fetch_assoc() : ['c' => 0];

    return (int)$row['c'];
}
?>
