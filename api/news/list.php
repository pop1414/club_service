<?php
require_once __DIR__ . '/../../config/common.php';

require_method('GET');

$page = (int)get_get_param('page', 1);
$page_size = (int)get_get_param('page_size', 10);
$category_id = (int)get_get_param('category_id', 0);
$keyword = get_get_param('keyword', '');

if ($page < 1) {
    $page = 1;
}
if ($page_size <= 0) {
    $page_size = 10;
}
if ($page_size > 50) {
    $page_size = 50;
}

$where = '1=1';
if ($category_id > 0) {
    $where .= " AND n.category_id = {$category_id}";
}
if ($keyword !== '') {
    $keyword_safe = safe_input($keyword);
    $like = '%' . $keyword_safe . '%';
    $where .= " AND (n.title LIKE '{$like}' OR n.content LIKE '{$like}')";
}

$count_sql = "SELECT COUNT(*) AS total FROM news n WHERE {$where}";
$count_result = mysqli_query($conn, $count_sql);
$count_row = $count_result ? mysqli_fetch_assoc($count_result) : null;
$total = $count_row ? (int)$count_row['total'] : 0;

$total_pages = $total > 0 ? (int)ceil($total / $page_size) : 0;
$offset = ($page - 1) * $page_size;

$list_sql = "SELECT n.id, n.title, n.cover_img, n.category_id, c.name AS category_name, n.create_time, n.view_count
             FROM news n
             LEFT JOIN categories c ON n.category_id = c.id
             WHERE {$where}
             ORDER BY n.create_time DESC
             LIMIT {$offset}, {$page_size}";
$list_result = mysqli_query($conn, $list_sql);

$list = [];
if ($list_result) {
    while ($row = mysqli_fetch_assoc($list_result)) {
        $list[] = $row;
    }
}

response(200, '获取成功', [
    'list' => $list,
    'page' => $page,
    'page_size' => $page_size,
    'total' => $total,
    'total_pages' => $total_pages,
    'category_id' => $category_id,
    'keyword' => $keyword
]);
?>
