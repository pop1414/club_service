<?php
require_once __DIR__ . '/../../config/common.php';

require_method('GET');

$id = (int)get_get_param('id', 0);
if ($id <= 0) {
    response(400, '参数错误');
}

$update_sql = "UPDATE news SET view_count = view_count + 1 WHERE id = {$id}";
mysqli_query($conn, $update_sql);

$detail_sql = "SELECT n.id, n.title, n.content, n.cover_img, n.category_id, c.name AS category_name, n.create_time, n.view_count
               FROM news n
               LEFT JOIN categories c ON n.category_id = c.id
               WHERE n.id = {$id}
               LIMIT 1";
$detail_result = mysqli_query($conn, $detail_sql);
if (!$detail_result) {
    response(500, '获取失败');
}
$detail = mysqli_fetch_assoc($detail_result);
if (!$detail) {
    response(404, '新闻不存在');
}

response(200, '获取成功', $detail);
?>
