<?php
// 引入数据库配置
require_once "config/db.php";
// 测试查询
$sql = "SELECT DATABASE()";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_row($result);
echo "✅ 当前数据库：" . $row[0];
// 关闭连接（可选，PHP会自动关闭）
mysqli_close($conn);
?>