<?php
require_once __DIR__ . '/../../config/common.php';

require_method('POST');

$username = get_post_param('username');
$password = get_post_param('password');
$phone = get_post_param('phone');
$verify_code = get_post_param('verify_code');

if (!is_valid_username($username)) {
    response(400, '用户名格式错误（3-20位字母/数字/下划线）');
}
if (!is_valid_password($password)) {
    response(400, '密码格式错误（至少6位）');
}
if (!is_valid_phone($phone)) {
    response(400, '手机号格式错误');
}

$error_msg = '';
if (!check_verify_code($verify_code, $error_msg)) {
    response(400, $error_msg);
}

$username_safe = safe_input($username);
$phone_safe = safe_input($phone);

$check_sql = "SELECT id FROM users WHERE username = '{$username_safe}' LIMIT 1";
$check_result = mysqli_query($conn, $check_sql);
if ($check_result && mysqli_fetch_assoc($check_result)) {
    response(409, '用户名已存在');
}

$hash = hash_password($password);
$hash_safe = safe_input($hash);

$insert_sql = "INSERT INTO users (username, password, phone) VALUES ('{$username_safe}', '{$hash_safe}', '{$phone_safe}')";
$insert_result = mysqli_query($conn, $insert_sql);
if (!$insert_result) {
    //response(500, '注册失败');
    response(500, '注册失败: ' . mysqli_error($conn));
}

response(200, '注册成功');
?>
