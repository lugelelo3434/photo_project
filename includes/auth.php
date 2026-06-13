<?php
// ============================================
// includes/auth.php
// ============================================

require_once __DIR__ . '/config.php';

function registerUser($username, $email, $password, $full_name) {
    $db = getDB();
    
    // Check if username/email exists
    $stmt = $db->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$username, $email]);
    if ($stmt->fetch()) {
        return ['success' => false, 'message' => 'Username au email tayari ipo!'];
    }
    
    $hashed = password_hash($password, PASSWORD_BCRYPT);
    $stmt = $db->prepare("INSERT INTO users (username, email, password, full_name) VALUES (?, ?, ?, ?)");
    $stmt->execute([$username, $email, $hashed, $full_name]);
    
    return ['success' => true, 'message' => 'Umesajiliwa! Ingia sasa.'];
}

function loginUser($email, $password) {
    $db = getDB();
    
    $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if (!$user || !password_verify($password, $user['password'])) {
        return ['success' => false, 'message' => 'Email au nywila si sahihi!'];
    }
    
    if ($user['status'] === 'suspended') {
        return ['success' => false, 'message' => 'Akaunti yako imezuiwa. Wasiliana na admin.'];
    }
    
    $_SESSION['user_id']   = $user['id'];
    $_SESSION['username']  = $user['username'];
    $_SESSION['full_name'] = $user['full_name'];
    $_SESSION['avatar']    = $user['avatar'];
    $_SESSION['role']      = $user['role'];
    
    return ['success' => true, 'role' => $user['role']];
}

function logoutUser() {
    session_destroy();
    redirect(SITE_URL . '/login.php');
}

function getCurrentUser() {
    if (!isLoggedIn()) return null;
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}
