# Repository Guidelines

## 项目结构与模块组织
`api/` 存放按功能划分的 PHP 接口：`api/user/`（登录/注册/验证码）、`api/news/`（新闻列表/详情）、`api/notice/`（通知列表）。配置在 `config/`，其中 `db.php` 负责数据库连接，`common.php` 负责 Session 与公共方法。静态资源在 `static/`（CSS/JS），上传目录为 `uploads/`，数据库脚本在 `sql/`（`new_db.sql`、`old_db.sql`）。入口页面为 `index.php`、`login.html`、`register.html`，后台页面放在 `admin/`。

## 构建、测试与开发命令
本项目为 XAMPP 下的 PHP + MySQL，无需构建。常见本地流程：
1. 在 XAMPP 中启动 Apache 与 MySQL。
2. 导入数据库：`mysql -u admin -p club_service < sql/new_db.sql`（或用 phpMyAdmin）。
3. 如有需要，修改 `config/db.php` 中的账号密码。
4. 访问 `http://localhost/club_service/`。
仓库未配置包管理或构建脚本。

## 代码风格与命名约定
遵循 `config/db.php` 的风格：4 空格缩进、同一行大括号，函数使用 `snake_case`（例如 `safe_input`）。文件名使用 `snake_case` 并按模块归类（例如 `api/news/detail.php`）。接口返回保持 JSON，并复用 `config/common.php` 中的统一返回方法。

## 测试指南
仓库内暂无自动化测试框架，使用手动验证：
- `test_db.php` 用于数据库连通性检查。
- API 冒烟测试如 `api/user/get_verify_code.php`、`api/news/list.php`、`api/news/detail.php?id=1`。
如新增测试，请放入 `tests/` 并补充运行说明。

## 提交与 PR 规范
当前仓库未初始化 Git。如需初始化，提交信息建议短小、动词开头（例如 `Add news list API`），并保持单一职责。PR 需包含：
- 变更摘要。
- 测试或手动验证步骤。
- UI 变更的截图。
- 数据库结构/种子数据的变更说明。

## 安全与配置提示
不要提交真实账号密码。`config/db.php` 使用本地环境配置即可，并在文档说明必要的环境准备。若涉及上传功能，请确保 `uploads/` 对 Web 服务可写。
