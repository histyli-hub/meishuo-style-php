# MIDAS 工业风格 PHP 模板（风格备用）

本模板提取并复刻自 `https://midas-minerals.com/` 的视觉设计规范与页面结构，采用零依赖原生 **PHP + CSS + Vanilla JS** 构建，方便作为外贸机械、矿山破碎、重工装备站点的风格备用模板。

## 视觉设计规范（提取自原站 CSS Token）

- **主品牌色（安全黄/工程金）**：`#FABE00`（Hover：`#CD9600` / 深金字：`#785700`）
- **深色炭灰底**：`#212529`（Header / Footer / Strengths）、`#2C2C2C`（下拉菜单 / 弹窗底）
- **浅色底**：`#FFFFFF`、`#FAFAFA`、`#F0F0F0`
- **字体组合**：`Rubik`（标题/按钮）+ `Manrope`（正文/UI）
- **版心宽度**：`1180px`（原站 Elementor 为 `1140px`）

## 目录结构

```text
midas-style-php/
├── config/site.php      # 品牌名、联系方式、导航、多语言列表（换皮只改这里）
├── data/catalog.php     # 产品分类、设备卡片、新闻、公司优势数据
├── includes/
│   ├── header.php       # 公共头部、吸顶导航、下拉菜单、语言切换
│   ├── footer.php       # 公共页脚、询盘/回调/代理弹窗、Cookie 提示条
│   └── icons.php        # 11 套重工设备线性 SVG 图标
├── api/inquiry.php      # 询盘表单 POST 接口（写入 storage/inquiries.jsonl）
├── assets/
│   ├── css/style.css    # 完整响应式样式（适配桌面至 390px 手机端）
│   └── js/main.js       # 分类筛选、弹窗预填、异步提交、语言记忆
├── index.php            # 首页（Hero + 产品筛选 + 优势 + 新闻 + CTA）
├── catalog.php          # 产品目录页（支持 ?cat=crawler 等参数）
└── about.php            # 关于我们 / 服务支持 / 联系表单页
```

## 本地启动预览

```bash
cd C:\Users\WIT_User\.gemini\antigravity\scratch\midas-style-php
php -S localhost:8080
```

浏览器访问 `http://localhost:8080/` 即可预览。

## 快速复用与换皮指南

1. **改品牌与联系方式**：编辑 `config/site.php`。
2. **改产品/新闻/优势**：编辑 `data/catalog.php`（后续可无缝改为 MySQL/PDO 查询）。
3. **改主色调**：编辑 `assets/css/style.css` 顶部的 `--color-accent`、`--color-dark` 等 CSS 变量。
4. **替换真实图片**：将 `includes/icons.php` 的 SVG 图标区域替换为产品实物图，并在 `.hero-backdrop` 添加矿山现场背景图即可。
5. **对接邮件或 CRM**：在 `api/inquiry.php` 中将文件写入逻辑替换为 `mail()` / PHPMailer / Webhook。
