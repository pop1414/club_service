<?php
require_once __DIR__ . '/../../config/common.php';

require_method('POST');
require_admin();

$id = (int)get_post_param('id', 0);
$title = get_post_param('title', null);
$content = get_post_param('content', null);
$category_id = get_post_param('category_id', null);
$cover_img = get_post_param('cover_img', null);

if ($id <= 0) {
    response(400, '参数错误');
}

$sets = [];
if ($title !== null) {
    $title = trim($title);
    if ($title === '') {
        response(400, '标题不能为空');
    }
    $sets[] = "title='" . safe_input($title) . "'";
}
if ($content !== null) {
    $content = trim($content);
    if ($content === '') {
        response(400, '内容不能为空');
    }
    $sets[] = "content='" . safe_input($content) . "'";
}
if ($category_id !== null) {
    $category_id = (int)$category_id;
    if ($category_id <= 0) {
        response(400, '分类不能为空');
    }
    $sets[] = "category_id={$category_id}";
}
if ($cover_img !== null) {
    $sets[] = "cover_img='" . safe_input($cover_img) . "'";
}

if (count($sets) === 0) {
    response(400, '未提供可更新字段');
}

$sql = "UPDATE news SET " . implode(', ', $sets) . " WHERE id = {$id}";
$result = mysqli_query($conn, $sql);
if (!$result) {
    response(500, '修改失败');
}

response(200, '修改成功');
?>
