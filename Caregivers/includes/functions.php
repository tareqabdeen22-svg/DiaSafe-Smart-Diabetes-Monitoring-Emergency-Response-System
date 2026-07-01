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

function caregiver_count($conn, $table, $caregiver_user_id) {
    $caregiver_user_id = (int)$caregiver_user_id;

    if ($table === 'patients') {
        $sql = "SELECT COUNT(*) c FROM patients WHERE caregiver_user_id = $caregiver_user_id";
    } elseif ($table === 'alerts') {
        $sql = "
            SELECT COUNT(a.alert_id) c
            FROM alerts a
            INNER JOIN patients p ON a.patient_id = p.patient_id
            WHERE p.caregiver_user_id = $caregiver_user_id
        ";
    } elseif ($table === 'glucose_readings') {
        $sql = "
            SELECT COUNT(g.reading_id) c
            FROM glucose_readings g
            INNER JOIN patients p ON g.patient_id = p.patient_id
            WHERE p.caregiver_user_id = $caregiver_user_id
        ";
    } else {
        return 0;
    }

    $res = $conn->query($sql);
    $row = $res ? $res->fetch_assoc() : ['c' => 0];

    return (int)$row['c'];
}

/* Backward compatibility if old dashboard still calls family_count */
function family_count($conn, $table, $caregiver_user_id) {
    return caregiver_count($conn, $table, $caregiver_user_id);
}
?>
