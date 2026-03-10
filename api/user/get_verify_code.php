<?php
require_once __DIR__ . '/../../config/common.php';

require_method('GET');

$code = str_pad((string)random_int(0, 9999), 4, '0', STR_PAD_LEFT);
set_verify_code($code);

response(200, '验证码生成成功', [
    'verify_code' => $code,
    'expire_time' => 600
]);
?>
