-- --------------------------------------------------------
-- 1. 创建数据库
-- --------------------------------------------------------
CREATE DATABASE IF NOT EXISTS `club_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `club_db`;

-- --------------------------------------------------------
-- 2. 用户表（注册登录）
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT '用户ID',
  `username` varchar(50) NOT NULL COMMENT '用户名',
  `password` varchar(255) NOT NULL COMMENT '加密后的密码',
  `phone` varchar(20) DEFAULT NULL COMMENT '手机号',
  `email` varchar(100) DEFAULT NULL COMMENT '邮箱',
  `create_time` datetime DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
  `is_admin` tinyint(1) DEFAULT 0 COMMENT '是否管理员（1=是）',
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='用户表';

-- --------------------------------------------------------
-- 3. 分类表（用于新闻分类显示）
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT '分类ID',
  `name` varchar(50) NOT NULL COMMENT '分类名称',
  `sort` int(11) DEFAULT 0 COMMENT '排序顺序',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='新闻分类表';

-- --------------------------------------------------------
-- 4. 新闻表（列表+详情+分页）
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `news` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT '新闻ID',
  `title` varchar(255) NOT NULL COMMENT '新闻标题',
  `content` text NOT NULL COMMENT '新闻内容',
  `cover_img` varchar(255) DEFAULT NULL COMMENT '封面图片路径',
  `category_id` int(11) NOT NULL COMMENT '关联分类ID',
  `create_time` datetime DEFAULT CURRENT_TIMESTAMP COMMENT '发布时间',
  `view_count` int(11) DEFAULT 0 COMMENT '浏览量',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='新闻表';

-- --------------------------------------------------------
-- 5. 通知表（通知显示功能）
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `notices` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT '通知ID',
  `title` varchar(255) NOT NULL COMMENT '通知标题',
  `content` text NOT NULL COMMENT '通知内容',
  `publish_time` datetime DEFAULT CURRENT_TIMESTAMP COMMENT '发布时间',
  `is_top` tinyint(1) DEFAULT 0 COMMENT '是否置顶（1=是）',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='通知表';

-- --------------------------------------------------------
-- 6. 插入测试数据
-- --------------------------------------------------------
-- 插入分类
INSERT INTO `categories` (`name`, `sort`) VALUES 
('社团公告', 1), ('活动通知', 2), ('招新信息', 3), ('行业动态', 4);

-- 插入通知数据
INSERT INTO `notices` (`title`, `content`, `is_top`) VALUES 
('关于2026年社团招新的通知', '2026年社团招新将于9月1日开始，请及时报名。', 1),
('社团评优结果公示', '优秀社团为：编程社、音乐社、篮球社。', 0),
('社团活动场地调整通知', '活动场地调整至体育馆2楼。', 0),
('中秋社团联欢活动通知', '9月17日晚7点，学校大礼堂举办联欢活动。', 0),
('社团经费申请截止提醒', '经费申请截止日期为9月15日。', 0),
('新社团成立审批结果', '新增社团：书法社、摄影社、手工社。', 0),
('社团干部培训通知', '9月5日下午2点，行政楼301室培训。', 0),
('社团安全管理规定修订通知', '新版管理规定已于9月1日生效。', 0),
('校外社团交流活动通知', '10月1日-5日，组织代表前往交流。', 0),
('社团文化节筹备通知', '10月20日举办，请各社团9月20日前提交方案。', 0);

-- 插入新闻数据
INSERT INTO `news` (`title`, `content`, `cover_img`, `category_id`) VALUES 
('编程社招新宣讲会圆满结束', '宣讲会吸引了200余名新生参加。', 'uploads/news1.png', 3),
('音乐社校园演唱会精彩回顾', '演唱了20首经典歌曲。', 'uploads/news2.png', 1),
('篮球社校赛夺冠！', '荣获高校篮球联赛冠军。', 'uploads/news3.png', 2),
('书法社首次作品展成功举办', '展出作品50余幅。', 'uploads/news4.png', 1),
('摄影社校园之美大赛启动', '摄影大赛启动，奖品丰厚。', 'uploads/news5.png', 2),
('手工社DIY活动深受欢迎', '每周五下午开展DIY活动。', 'uploads/news6.png', 3),
('编程社参加省赛获二等奖', '在编程竞赛中荣获团体二等奖。', 'uploads/news7.png', 4),
('音乐社与外校交流演出', '增进校际友谊，演出圆满成功。', 'uploads/news8.png', 4),
('篮球社招新测试确定', '招新测试将于9月8日下午4点进行。', 'uploads/news9.png', 3),
('社团联合会换届选举通知', '将于9月20日进行换届选举。', 'uploads/news10.png', 1),
('手工社作品入选校文创展', '入选作品将在图书馆展出。', 'uploads/news11.png', 4),
('摄影社户外采风活动', '前往郊野公园开展采风。', 'uploads/news12.png', 2),
('编程社开设Python入门课', '每周三晚7点在机房开课。', 'uploads/news13.png', 3),
('音乐社招新要求公布', '面试时间9月5日。', 'uploads/news14.png', 1),
('社团文化节赞助洽谈成功', '获得物资支持。', 'uploads/news15.png', 4);