<?php
require_once __DIR__ . '/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function require_method($method) {
    if ($_SERVER['REQUEST_METHOD'] !== $method) {
        response(405, '请求方式错误');
    }
}

function get_post_param($key, $default = '') {
    return isset($_POST[$key]) ? trim($_POST[$key]) : $default;
}

function get_get_param($key, $default = '') {
    return isset($_GET[$key]) ? trim($_GET[$key]) : $default;
}

function is_valid_username($username) {
    return preg_match('/^[a-zA-Z0-9_]{3,20}$/', $username);
}

function is_valid_password($password) {
    return strlen($password) >= 6;
}

function is_valid_phone($phone) {
    if ($phone === '' || $phone === null) {
        return true;
    }
    return preg_match('/^1\d{10}$/', $phone);
}

function is_valid_verify_code($code) {
    return preg_match('/^\d{4}$/', $code);
}

function set_verify_code($code) {
    $_SESSION['verify_code'] = $code;
    $_SESSION['verify_code_expire'] = time() + 600;
}

function check_verify_code($input_code, &$error_msg) {
    if (!is_valid_verify_code($input_code)) {
        $error_msg = '验证码格式错误';
        return false;
    }
    if (!isset($_SESSION['verify_code']) || !isset($_SESSION['verify_code_expire'])) {
        $error_msg = '验证码不存在，请先获取验证码';
        return false;
    }
    if (time() > $_SESSION['verify_code_expire']) {
        unset($_SESSION['verify_code'], $_SESSION['verify_code_expire']);
        $error_msg = '验证码已过期，请重新获取';
        return false;
    }
    if ($input_code !== $_SESSION['verify_code']) {
        $error_msg = '验证码错误';
        return false;
    }
    unset($_SESSION['verify_code'], $_SESSION['verify_code_expire']);
    return true;
}

function hash_password($password) {
    return password_hash($password, PASSWORD_BCRYPT);
}

function verify_password($password, $hash) {
    return password_verify($password, $hash);
}

function require_login() {
    if (!isset($_SESSION['user_id'])) {
        response(401, '请先登录');
    }
}

function require_admin() {
    require_login();
    if (empty($_SESSION['is_admin'])) {
        response(403, '无权限');
    }
}
?>
