<?php
function e($str){ return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8'); }
function set_flash($key, $msg){ if (session_status()===PHP_SESSION_NONE) session_start(); $_SESSION[$key] = $msg; }
function show_flash(){
    if (session_status()===PHP_SESSION_NONE) session_start();
    foreach (['success','error'] as $type){
        if (!empty($_SESSION[$type])) {
            $msg = json_encode($_SESSION[$type]);
            echo "<script>alert($msg);</script>";
            unset($_SESSION[$type]);
        }
    }
}
function admin_count($conn, $table){
    $allowed = ['users','patients','glucose_readings','alerts','reports'];
    if (!in_array($table, $allowed, true)) return 0;
    $res = $conn->query("SELECT COUNT(*) c FROM $table");
    $row = $res ? $res->fetch_assoc() : ['c'=>0];
    return (int)$row['c'];
}





?>
