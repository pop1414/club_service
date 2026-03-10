<?php
require_once __DIR__ . '/config/common.php';
$is_logged = isset($_SESSION['user_id']);
$username = $is_logged ? $_SESSION['username'] : '';
$is_admin = $is_logged && !empty($_SESSION['is_admin']);
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>新闻详情</title>
    <link rel="stylesheet" href="/club_service/static/css/style.css">
</head>
<body>
    <div class="container">
        <div class="topbar">
            <div class="brand">社团服务平台</div>
            <div class="nav">
                <a href="/club_service/index.php">首页</a>
                <?php if ($is_logged): ?>
                    <span>你好，<?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?></span>
                    <?php if ($is_admin): ?>
                        <a href="/club_service/admin/news_manage.php">后台管理</a>
                    <?php endif; ?>
                    <a href="javascript:void(0);" id="logoutBtn">退出</a>
                <?php else: ?>
                    <a href="/club_service/login.html">登录</a>
                    <a href="/club_service/register.html">注册</a>
                <?php endif; ?>
            </div>
        </div>

        <div class="card">
            <h2 id="detailTitle">加载中...</h2>
            <div id="detailMeta" class="meta"></div>
            <img id="detailCover" class="news-cover" style="display:none;margin:12px 0;" alt="">
            <div id="detailContent" style="line-height:1.8;"></div>
        </div>
    </div>

    <script src="/club_service/static/js/common.js"></script>
    <script src="/club_service/static/js/detail.js"></script>
    <script>bindLogout();</script>
</body>
</html>
