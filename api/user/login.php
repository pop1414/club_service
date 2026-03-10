<?php
require_once __DIR__ . '/../../config/common.php';

require_method('POST');

$username = get_post_param('username');
$password = get_post_param('password');
$verify_code = get_post_param('verify_code');

if (!is_valid_username($username)) {
    response(400, '用户名格式错误（3-20位字母/数字/下划线）');
}
if (!is_valid_password($password)) {
    response(400, '密码格式错误（至少6位）');
}

$error_msg = '';
if (!check_verify_code($verify_code, $error_msg)) {
    response(400, $error_msg);
}

$username_safe = safe_input($username);
$sql = "SELECT id, username, password, is_admin FROM users WHERE username = '{$username_safe}' LIMIT 1";
$result = mysqli_query($conn, $sql);
if (!$result) {
    response(500, '登录失败');
}
$user = mysqli_fetch_assoc($result);
if (!$user || !verify_password($password, $user['password'])) {
    response(401, '用户名或密码错误');
}

$_SESSION['user_id'] = (int)$user['id'];
$_SESSION['username'] = $user['username'];
$_SESSION['is_admin'] = (int)$user['is_admin'];

response(200, '登录成功', [
    'user_id' => (int)$user['id'],
    'username' => $user['username'],
    'is_admin' => (int)$user['is_admin']
]);
?>
