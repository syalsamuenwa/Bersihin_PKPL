<?php
// helpers.php
require_once __DIR__ . '/config.php';

function flash($msg){
    $_SESSION['flash'] = $msg;
}

function get_flash(){
    $m = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $m;
}

function find_user_by_email($email){
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    return $stmt->fetch();
}

function add_notification($user_id, $message){
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO notifications (user_id, message) VALUES (?, ?)");
    $stmt->execute([$user_id, $message]);
}

function calculate_distance_dummy($lat1, $lon1, $lat2, $lon2){
    return rand(1,20);
}
