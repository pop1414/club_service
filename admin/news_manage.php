<?php
require_once __DIR__ . '/../config/common.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: /club_service/login.html');
    exit;
}
if (empty($_SESSION['is_admin'])) {
    echo '无权限访问后台';
    exit;
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>新闻管理</title>
    <link rel="stylesheet" href="/club_service/static/css/admin.css">
</head>
<body>
    <div class="wrap">
        <h1>新闻管理</h1>

        <div class="panel grid">
            <div>
                <h3 id="formTitle">新增新闻</h3>
                <form id="newsForm">
                    <input id="newsId" type="hidden">
                    <div class="form-group">
                        <label>标题</label>
                        <input id="titleInput" type="text" placeholder="请输入标题" required>
                    </div>
                    <div class="form-group">
                        <label>内容</label>
                        <textarea id="contentInput" rows="6" placeholder="请输入内容" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>分类</label>
                        <select id="categorySelect"></select>
                    </div>
                    <div class="form-group">
                        <label>封面图片路径</label>
                        <input id="coverInput" type="text" placeholder="例如：uploads/cover1.png">
                        <div class="muted">文件需放在 uploads/ 目录下</div>
                    </div>
                    <div class="actions">
                        <button class="primary" type="submit">保存</button>
                        <button type="button" id="resetBtn">重置</button>
                    </div>
                </form>
            </div>
            <div>
                <h3>新闻列表</h3>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>标题</th>
                            <th>分类</th>
                            <th>时间</th>
                            <th>浏览</th>
                            <th>操作</th>
                        </tr>
                    </thead>
                    <tbody id="newsTbody"></tbody>
                </table>
                <div id="adminPagination" class="actions" style="margin-top:12px;"></div>
            </div>
        </div>
    </div>

    <script src="/club_service/static/js/common.js"></script>
    <script src="/club_service/static/js/admin.js"></script>
</body>
</html>
