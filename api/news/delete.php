<?php
require_once __DIR__ . '/../../config/common.php';

require_method('POST');
require_admin();

$id = (int)get_post_param('id', 0);
if ($id <= 0) {
    response(400, '参数错误');
}

$sql = "DELETE FROM news WHERE id = {$id}";
$result = mysqli_query($conn, $sql);
if (!$result) {
    response(500, '删除失败');
}

response(200, '删除成功');
?>
