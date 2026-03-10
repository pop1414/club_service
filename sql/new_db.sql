-- 1. 用户表（注册登录）
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT '用户ID',
  `username` varchar(50) NOT NULL COMMENT '用户名',
  `password` varchar(255) NOT NULL COMMENT '加密密码',
  `phone` varchar(20) DEFAULT NULL COMMENT '手机号',
  `email` varchar(100) DEFAULT NULL COMMENT '邮箱',
  `verify_code` varchar(4) DEFAULT NULL COMMENT '4位验证码',
  `create_time` datetime DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
  `is_admin` tinyint(1) DEFAULT 0 COMMENT '是否管理员（1=是）',
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='用户表';

-- 2. 分类表（分类显示功能）
CREATE TABLE `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT '分类ID',
  `name` varchar(50) NOT NULL COMMENT '分类名称（如：社团公告、活动通知、行业新闻）',
  `sort` int(11) DEFAULT 0 COMMENT '排序（数字越小越靠前）',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='新闻分类表';

-- 3. 新闻表（新闻列表+详情+分页）
CREATE TABLE `news` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT '新闻ID',
  `title` varchar(255) NOT NULL COMMENT '新闻标题',
  `content` text NOT NULL COMMENT '新闻内容',
  `cover_img` varchar(255) DEFAULT NULL COMMENT '封面图片路径',
  `category_id` int(11) NOT NULL COMMENT '分类ID',
  `create_time` datetime DEFAULT CURRENT_TIMESTAMP COMMENT '发布时间',
  `view_count` int(11) DEFAULT 0 COMMENT '浏览量',
  PRIMARY KEY (`id`),
  KEY `category_id` (`category_id`),
  CONSTRAINT `news_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='新闻表';

-- 4. 通知表（通知显示功能）
CREATE TABLE `notices` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT '通知ID',
  `title` varchar(255) NOT NULL COMMENT '通知标题',
  `content` text NOT NULL COMMENT '通知内容',
  `publish_time` datetime DEFAULT CURRENT_TIMESTAMP COMMENT '发布时间',
  `is_top` tinyint(1) DEFAULT 0 COMMENT '是否置顶（1=是）',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='通知表';

-- 5. 上传文件表（存储图片/文件路径）
CREATE TABLE `files` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT '文件ID',
  `file_name` varchar(255) NOT NULL COMMENT '原文件名',
  `file_path` varchar(255) NOT NULL COMMENT '文件存储路径',
  `upload_time` datetime DEFAULT CURRENT_TIMESTAMP COMMENT '上传时间',
  `related_id` int(11) DEFAULT NULL COMMENT '关联新闻/通知ID',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='文件表';

-- 插入测试数据（满足20+条要求）
-- 先插分类
INSERT INTO `categories` (`name`, `sort`) VALUES 
('社团公告', 1), ('活动通知', 2), ('招新信息', 3), ('行业动态', 4);

-- 插10条通知
INSERT INTO `notices` (`title`, `content`, `is_top`) VALUES 
('关于2026年社团招新的通知', '各位同学：2026年社团招新将于9月1日开始，报名截止9月10日，请有意向的同学及时报名。', 1),
('社团评优结果公示', '2025-2026学年社团评优结果已出，优秀社团为：编程社、音乐社、篮球社。', 0),
('社团活动场地调整通知', '因学校装修，9月份社团活动场地调整至体育馆2楼，请各社团注意。', 0),
('中秋社团联欢活动通知', '9月17日晚7点，学校大礼堂将举办中秋社团联欢活动，各社团需准备节目。', 0),
('社团经费申请截止提醒', '本学期社团经费申请截止日期为9月15日，请未提交的社团尽快提交。', 0),
('新社团成立审批结果', '本学期新增3个社团：书法社、摄影社、手工社，即日起可开展活动。', 0),
('社团干部培训通知', '9月5日下午2点，行政楼301室开展社团干部培训，请各社团负责人参加。', 0),
('社团安全管理规定修订通知', '新版社团安全管理规定已于9月1日生效，请各社团严格遵守。', 0),
('校外社团交流活动通知', '10月1日-5日，我校将组织社团代表前往XX大学交流，有意向的同学可报名。', 0),
('社团文化节筹备通知', '10月20日将举办社团文化节，各社团需在9月20日前提交活动方案。', 0);

-- 插15条新闻（满足20+条，加上通知已超20）
INSERT INTO `news` (`title`, `content`, `cover_img`, `category_id`) VALUES 
('编程社2026招新宣讲会圆满结束', '9月1日，编程社招新宣讲会在教学楼101室举办，吸引了200余名新生参加，现场氛围热烈。', 'uploads/cover1.png', 3),
('音乐社校园演唱会精彩回顾', '8月28日，音乐社举办的校园演唱会圆满落幕，演唱了20首经典歌曲，获得师生一致好评。', 'uploads/cover2.png', 1),
('篮球社校赛夺冠！', '我校篮球社在2026年高校篮球联赛中击败XX大学，荣获冠军，为校争光。', 'uploads/cover3.png', 2),
('书法社首次作品展成功举办', '9月5日，新成立的书法社在图书馆举办首次作品展，展出作品50余幅。', 'uploads/cover4.png', 1),
('摄影社“校园之美”摄影大赛启动', '摄影社即日起启动“校园之美”摄影大赛，截止日期10月1日，奖品丰厚。', 'uploads/cover5.png', 2),
('手工社DIY活动深受女生欢迎', '手工社每周五下午开展DIY手工活动，制作书签、手链等，吸引了大量女生参与。', 'uploads/cover6.png', 3),
('编程社参加省赛获二等奖', '我校编程社组队参加2026年省大学生编程竞赛，荣获团体二等奖。', 'uploads/cover7.png', 4),
('音乐社与外校社团交流演出', '9月10日，音乐社前往XX学院与当地音乐社团开展交流演出，增进校际友谊。', 'uploads/cover8.png', 4),
('篮球社招新测试时间确定', '篮球社招新测试将于9月8日下午4点在篮球场进行，欢迎报名。', 'uploads/cover9.png', 3),
('社团联合会换届选举通知', '社团联合会将于9月20日进行换届选举，各社团可推荐候选人。', 'uploads/cover10.png', 1),
('手工社作品入选校文创展', '手工社制作的校园主题书签入选学校文创展，将在图书馆展出1个月。', 'uploads/cover11.png', 4),
('摄影社开展户外采风活动', '9月12日，摄影社组织社员前往郊野公园开展户外采风活动，提升拍摄技巧。', 'uploads/cover12.png', 2),
('编程社开设Python入门课程', '编程社每周三晚7点在机房开设Python入门课程，面向全校学生开放。', 'uploads/cover13.png', 3),
('音乐社招新要求公布', '音乐社2026招新要求：有乐器基础或声乐特长，面试时间9月5日。', 'uploads/cover14.png', 1),
('社团文化节赞助洽谈成功', '社团文化节已与XX商家达成赞助合作，将为活动提供物资支持。', 'uploads/cover15.png', 4);