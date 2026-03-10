<?php
require_once __DIR__ . '/../../config/common.php';

require_method('GET');

$limit = (int)get_get_param('limit', 0);
$limit_sql = '';
if ($limit > 0) {
    $limit_sql = " LIMIT {$limit}";
}

$sql = "SELECT id, title, content, publish_time, is_top
        FROM notices
        ORDER BY is_top DESC, publish_time DESC{$limit_sql}";
$result = mysqli_query($conn, $sql);

$list = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $list[] = $row;
    }
}

response(200, '获取成功', [
    'list' => $list
]);
?>
