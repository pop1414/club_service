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
    <title>社团服务平台</title>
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

        <div class="hero">
            <h1>最新通知与新闻动态</h1>
            <p>聚合校园社团公告、活动通知、招新信息与行业动态。</p>
        </div>

        <div class="grid">
            <div class="card">
                <h2>通知</h2>
                <div id="noticeList" class="list"></div>
            </div>

            <div class="card">
                <h2>新闻</h2>
                <div class="filters">
                    <div id="categoryChips"></div>
                </div>
                <div class="filters">
                    <input id="keywordInput" type="text" placeholder="输入关键词搜索">
                    <button id="searchBtn" class="primary">搜索</button>
                </div>
                <div id="newsList" class="list"></div>
                <div id="pagination" class="pagination"></div>
            </div>
        </div>

        <div class="footer">社团服务平台 · PHP + MySQL</div>
    </div>

    <script src="/club_service/static/js/common.js"></script>
    <script src="/club_service/static/js/index.js"></script>
    <script>bindLogout();</script>
</body>
</html>
