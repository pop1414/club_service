<?php
require_once __DIR__ . '/../../config/common.php';

require_method('POST');
require_admin();

$title = get_post_param('title');
$content = get_post_param('content');
$category_id = (int)get_post_param('category_id', 0);
$cover_img = get_post_param('cover_img');

if ($title === '' || $content === '') {
    response(400, '标题或内容不能为空');
}
if ($category_id <= 0) {
    response(400, '分类不能为空');
}

$title_safe = safe_input($title);
$content_safe = safe_input($content);
$cover_img_safe = safe_input($cover_img);

$sql = "INSERT INTO news (title, content, cover_img, category_id)
        VALUES ('{$title_safe}', '{$content_safe}', '{$cover_img_safe}', {$category_id})";
$result = mysqli_query($conn, $sql);
if (!$result) {
    response(500, '新增失败');
}

response(200, '新增成功', [
    'id' => (int)mysqli_insert_id($conn)
]);
?>
