# MEISHUO 工业风格 PHP 模板 + 可视化内容管理后台（风格备用）

本模板提取并复刻自 `https://meishuo-minerals.com/` 的视觉设计规范，采用**零数据库原生 PHP + JSON 文件存储**构建，自带密码保护的可视化后台管理面板 `/admin/`，放到任意 PHP 7.4/8.x 空间即可直接编辑更新内容。

## 后台管理入口（`/admin/`）

- **访问地址**：`http://你的域名/admin/`（本地预览：`http://localhost:8080/admin/`）
- **默认账号**：`admin`
- **默认密码**：`Meishuo2026!`（登录后请第一时间在「账号与备份」中修改）

### 后台功能
1. **站点与首屏**：编辑品牌名、公司全称、SEO 描述、Hero 大标题/副标题/按钮文案/背景图、底部转化条及地址/电话/邮箱/Telegram。
2. **产品管理**：增删改 11+ 产品卡片（分类、系列、产能、简介），支持**直接上传图片**到 `assets/images/uploads/` 或下拉复用已有高清图。
3. **新闻动态**：发布、编辑、删除公司新闻与行业动态。
4. **关于与优势**：编辑「关于我们」文案、资质文档清单、以及 6 大核心优势板块。
5. **询盘记录**：查看前台报价/回调/代理表单提交的线索记录，支持一键清空。
6. **账号与备份**：修改管理员账号密码，一键下载 `storage/content.json` 内容备份。

## 目录结构

```text
meishuo-style-php/
├── admin/
│   ├── index.php        # 后台登录页与可视化管理面板
│   ├── api.php          # 受 Session + CSRF 保护的后台写入/上传接口
│   ├── admin.css        # 黑黄工业风格后台样式
│   └── logout.php       # 退出登录
├── config/
│   ├── content.php      # JSON CMS 读写、鉴权、CSRF、图片列表工具函数
│   └── site.php         # 前台站点配置（自动读取 storage/content.json）
├── data/
│   └── catalog.php      # 产品/新闻/优势动态加载器（自动读取 storage/content.json）
├── storage/
│   ├── .htaccess        # Apache 禁止直接通过浏览器访问数据文件
│   └── content.json     # 全站可编辑内容数据（首次修改自动持久化）
├── includes/            # header.php / footer.php / icons.php
├── api/inquiry.php      # 前台询盘表单接收接口（写入 storage/inquiries.jsonl）
├── assets/
│   ├── css/style.css    # 前台完整响应式样式
│   ├── js/main.js       # 筛选、弹窗、异步表单提交、语言记忆
│   └── images/          # 11 张独立高清设备实拍图 + uploads/ 上传目录
├── docs/                # GitHub Pages 静态预览版（纯 HTML/CSS/JS）
├── index.php            # 前台首页
├── catalog.php          # 前台产品目录页
└── about.php            # 前台关于我们与联系页
```

## 本地启动预览

```bash
cd C:\Users\WIT_User\.gemini\antigravity\scratch\meishuo-style-php
php -S localhost:8080
```

- 前台首页：`http://localhost:8080/`
- 内容后台：`http://localhost:8080/admin/`

> **提示**：GitHub Pages 仅支持静态 HTML/CSS/JS 预览，**无法运行 PHP 和后台 `/admin/`**。要使用可编辑后台，请将仓库根目录部署到任意支持 PHP 7.4/8.x 的虚拟主机、宝塔面板或云服务器，并确保 `storage/` 与 `assets/images/uploads/` 目录具有写入权限。
> 若使用 **Nginx**，请在站点配置中禁止直接访问 `/storage/`：
> ```nginx
> location ^~ /storage/ { deny all; }
> ```
