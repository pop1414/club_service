<?php
// 关闭PHP错误提示（生产环境），开发时可打开
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

// 数据库配置
$DB_CONFIG = [
    'host' => 'localhost',
    'user' => 'admin',       // 你的数据库用户名
    'pwd'  => 'admin',       // 你的数据库密码
    'dbname' => 'club_service',
    'charset' => 'utf8mb4'
];

// 建立数据库连接
$conn = mysqli_connect(
    $DB_CONFIG['host'],
    $DB_CONFIG['user'],
    $DB_CONFIG['pwd'],
    $DB_CONFIG['dbname']
);

// 连接失败处理
if (!$conn) {
    die(json_encode([
        'code' => 500,
        'msg' => '数据库连接失败：' . mysqli_connect_error()
    ], JSON_UNESCAPED_UNICODE));
}

// 设置字符集
mysqli_set_charset($conn, $DB_CONFIG['charset']);

// 通用返回函数（简化接口返回）
function response($code, $msg, $data = []) {
    header('Content-Type: application/json; charset=utf-8');
    die(json_encode([
        'code' => $code,
        'msg' => $msg,
        'data' => $data
    ], JSON_UNESCAPED_UNICODE));
}

// 防止SQL注入（简单过滤）
function safe_input($input) {
    global $conn;
    return mysqli_real_escape_string($conn, trim($input));
}
?>