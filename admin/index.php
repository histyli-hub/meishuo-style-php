<?php
/**
 * MEISHUO CMS Admin Panel (zero-database PHP flat-file backend).
 * Default login: admin / Meishuo2026!  (please change immediately after login)
 */
require_once __DIR__ . '/../config/content.php';

session_start();

$loginError = '';
if (!is_admin_logged_in() && $_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['login_submit'] ?? '') === '1') {
    $auth = load_auth();
    $u = trim((string)($_POST['username'] ?? ''));
    $p = (string)($_POST['password'] ?? '');
    if ($u === $auth['username'] && password_verify($p, $auth['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['meishuo_admin_user'] = $u;
        header('Location: index.php');
        exit;
    }
    $loginError = '用户名或密码错误';
}

function h(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

if (!is_admin_logged_in()):
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>登录后台 | MEISHUO CMS</title>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700&family=Rubik:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="admin.css">
</head>
<body class="login-page">
  <form class="login-card" method="post" action="index.php">
    <div class="login-brand" style="background:#171A1D;padding:12px 16px;border-radius:6px;justify-content:center;">
      <img src="../assets/images/logo-meishuo.png" alt="MEISHUO" style="height:40px;width:auto;object-fit:contain;">
      <span style="color:#fff;">内容后台</span>
    </div>
    <?php if ($loginError): ?>
      <p class="err-msg"><?= h($loginError) ?></p>
    <?php endif; ?>
    <input type="hidden" name="login_submit" value="1">
    <div class="field">
      <label for="u">管理员账号</label>
      <input id="u" name="username" type="text" required autocomplete="username" placeholder="admin">
    </div>
    <div class="field">
      <label for="p">密码</label>
      <input id="p" name="password" type="password" required autocomplete="current-password" placeholder="请输入密码">
    </div>
    <button class="btn btn-primary btn-block" type="submit">登录后台</button>
    <p class="login-hint">默认账号：<code>admin</code> &nbsp;/&nbsp; 默认密码：<code>Meishuo2026!</code>（登录后请立即修改）</p>
  </form>
</body>
</html>
<?php
exit;
endif;

$content   = load_content();
$site      = $content['site'];
$about     = $content['about'];
$cats      = $content['categories'];
$products  = $content['products'];
$news      = $content['news'];
$strengths = $content['strengths'];
$inquiries = load_inquiries();
$images    = list_project_images();
$csrf      = csrf_token();
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>内容管理后台 | <?= h($site['brand']) ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&family=Rubik:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="admin.css">
</head>
<body>
<div class="admin-shell">
  <aside class="sidebar">
    <div class="sidebar-brand" style="background:transparent;padding:4px 8px;justify-content:center;">
      <img src="../assets/images/logo-meishuo.png" alt="<?= h($site['brand']) ?>" style="height:44px;width:auto;object-fit:contain;">
    </div>
    <nav class="sidebar-nav" aria-label="后台导航">
      <button type="button" class="nav-btn is-active" data-tab="site">站点与首屏</button>
      <button type="button" class="nav-btn" data-tab="products">产品管理 (<?= count($products) ?>)</button>
      <button type="button" class="nav-btn" data-tab="news">新闻动态 (<?= count($news) ?>)</button>
      <button type="button" class="nav-btn" data-tab="about">关于与优势</button>
      <button type="button" class="nav-btn" data-tab="inquiries">询盘记录 (<?= count($inquiries) ?>)</button>
      <button type="button" class="nav-btn" data-tab="settings">账号与备份</button>
    </nav>
    <div class="sidebar-footer">
      <a class="sidebar-link" href="../index.php" target="_blank">预览前台首页 &rarr;</a>
      <a class="sidebar-link" href="logout.php">退出登录</a>
    </div>
  </aside>

  <main class="main-area">
    <div class="topbar">
      <h1>网站内容管理后台</h1>
      <span style="color:var(--muted);font-size:13px;">当前管理员：<strong><?= h($_SESSION['meishuo_admin_user']) ?></strong></span>
    </div>

    <!-- 1. Site & Hero -->
    <section class="tab-pane is-active" id="tab-site">
      <form class="panel" id="siteForm">
        <h2>品牌信息与首屏 Hero 设置</h2>
        <div class="grid-2">
          <div class="field"><label>品牌名称</label><input name="brand" value="<?= h($site['brand']) ?>" required></div>
          <div class="field"><label>公司全称</label><input name="legal_name" value="<?= h($site['legal_name']) ?>"></div>
        </div>
        <div class="field"><label>SEO 描述</label><textarea name="description" rows="2"><?= h($site['description']) ?></textarea></div>
        <div class="field"><label>首屏大标题 (Hero H1)</label><input name="hero_title" value="<?= h($site['hero_title']) ?>" required></div>
        <div class="field"><label>首屏副标题</label><textarea name="hero_copy" rows="2"><?= h($site['hero_copy']) ?></textarea></div>
        <div class="grid-2">
          <div class="field"><label>首屏按钮文字</label><input name="hero_cta" value="<?= h($site['hero_cta']) ?>"></div>
          <div class="field">
            <label>首屏背景图</label>
            <div class="img-picker">
              <select name="hero_image" id="heroImageSelect">
                <?php foreach ($images as $img): ?>
                  <option value="<?= h($img) ?>" <?= $site['hero_image'] === $img ? 'selected' : '' ?>><?= h($img) ?></option>
                <?php endforeach; ?>
              </select>
              <button type="button" class="btn btn-ghost" data-upload-target="heroImageSelect">上传</button>
            </div>
          </div>
        </div>
        <div class="grid-2">
          <div class="field"><label>底部转化条标题</label><input name="cta_title" value="<?= h($site['cta_title']) ?>"></div>
          <div class="field"><label>底部转化条文案</label><input name="cta_copy" value="<?= h($site['cta_copy']) ?>"></div>
        </div>
        <h2 style="margin-top:24px;">联系方式</h2>
        <div class="field"><label>总部地址</label><input name="address" value="<?= h($site['contact']['address']) ?>"></div>
        <div class="grid-3">
          <div class="field"><label>电话</label><input name="phone" value="<?= h($site['contact']['phone']) ?>"></div>
          <div class="field"><label>邮箱</label><input name="email" type="email" value="<?= h($site['contact']['email']) ?>"></div>
          <div class="field"><label>Telegram / 社媒链接</label><input name="telegram" value="<?= h($site['contact']['telegram']) ?>"></div>
        </div>
        <button type="submit" class="btn btn-primary">保存站点设置</button>
      </form>
    </section>

    <!-- 2. Products -->
    <section class="tab-pane" id="tab-products">
      <div class="panel">
        <h2 id="prodFormTitle">添加 / 编辑产品</h2>
        <form id="productForm">
          <input type="hidden" name="id" id="prodId">
          <div class="grid-3">
            <div class="field">
              <label>所属分类</label>
              <select name="cat" id="prodCat">
                <?php foreach ($cats as $slug => $label): if ($slug === 'all') continue; ?>
                  <option value="<?= h($slug) ?>"><?= h($label) ?> (<?= h($slug) ?>)</option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="field"><label>系列型号</label><input name="series" id="prodSeries" placeholder="如 MJ Series" required></div>
            <div class="field"><label>产能标注</label><input name="capacity" id="prodCapacity" placeholder="如 Up to 450 t/h"></div>
          </div>
          <div class="field"><label>产品名称</label><input name="title" id="prodTitle" placeholder="如 Tracked jaw crushers" required></div>
          <div class="field"><label>产品简介</label><textarea name="summary" id="prodSummary" rows="2"></textarea></div>
          <div class="field">
            <label>产品图片（可下拉选择已有图，或点击上传新图）</label>
            <div class="img-picker">
              <img id="prodPreview" class="img-preview" src="../assets/images/jaw-crusher.jpg" alt="preview">
              <select name="image" id="prodImage">
                <?php foreach ($images as $img): ?>
                  <option value="<?= h($img) ?>"><?= h($img) ?></option>
                <?php endforeach; ?>
              </select>
              <button type="button" class="btn btn-ghost" data-upload-target="prodImage">上传新图</button>
            </div>
          </div>
          <div class="actions">
            <button type="submit" class="btn btn-primary">保存产品</button>
            <button type="button" class="btn btn-ghost" id="prodResetBtn">清空表单</button>
          </div>
        </form>
      </div>

      <div class="panel">
        <h2>现有产品列表</h2>
        <div class="table-wrap">
          <table>
            <thead><tr><th>图片</th><th>系列</th><th>名称</th><th>分类</th><th>产能</th><th>操作</th></tr></thead>
            <tbody>
              <?php foreach ($products as $p): ?>
                <tr>
                  <td><img class="thumb" src="../<?= h($p['image']) ?>" alt=""></td>
                  <td><strong><?= h($p['series']) ?></strong></td>
                  <td><?= h($p['title']) ?></td>
                  <td><?= h($p['cat']) ?></td>
                  <td><?= h($p['capacity']) ?></td>
                  <td class="actions">
                    <button type="button" class="btn btn-ghost" data-edit-product='<?= h(json_encode($p, JSON_UNESCAPED_UNICODE)) ?>'>编辑</button>
                    <button type="button" class="btn btn-danger" data-del-product="<?= h($p['id']) ?>">删除</button>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </section>

    <!-- 3. News -->
    <section class="tab-pane" id="tab-news">
      <div class="panel">
        <h2 id="newsFormTitle">发布 / 编辑新闻</h2>
        <form id="newsForm">
          <input type="hidden" name="index" id="newsIndex">
          <div class="grid-2">
            <div class="field"><label>日期</label><input name="date" id="newsDate" placeholder="如 December 2026" value="<?= h(date('F Y')) ?>"></div>
            <div class="field"><label>新闻标题</label><input name="title" id="newsTitle" required></div>
          </div>
          <div class="field"><label>摘要</label><textarea name="excerpt" id="newsExcerpt" rows="2"></textarea></div>
          <div class="actions">
            <button type="submit" class="btn btn-primary">保存新闻</button>
            <button type="button" class="btn btn-ghost" id="newsResetBtn">清空</button>
          </div>
        </form>
      </div>

      <div class="panel">
        <h2>新闻列表</h2>
        <div class="table-wrap">
          <table>
            <thead><tr><th>日期</th><th>标题</th><th>操作</th></tr></thead>
            <tbody>
              <?php foreach ($news as $idx => $n): ?>
                <tr>
                  <td style="white-space:nowrap;"><?= h($n['date']) ?></td>
                  <td><strong><?= h($n['title']) ?></strong></td>
                  <td class="actions">
                    <button type="button" class="btn btn-ghost" data-edit-news="<?= $idx ?>" data-news='<?= h(json_encode($n, JSON_UNESCAPED_UNICODE)) ?>'>编辑</button>
                    <button type="button" class="btn btn-danger" data-del-news="<?= $idx ?>">删除</button>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </section>

    <!-- 4. About & Strengths -->
    <section class="tab-pane" id="tab-about">
      <form class="panel" id="aboutForm">
        <h2>关于我们页面文案</h2>
        <div class="field"><label>主标题</label><input name="heading" value="<?= h($about['heading']) ?>"></div>
        <div class="field"><label>第一段介绍</label><textarea name="paragraph1" rows="3"><?= h($about['paragraph1']) ?></textarea></div>
        <div class="field"><label>第二段介绍</label><textarea name="paragraph2" rows="3"><?= h($about['paragraph2']) ?></textarea></div>
        <div class="field"><label>资质文档清单（每行一条）</label><textarea name="certs" rows="4"><?= h(implode("\n", $about['certs'])) ?></textarea></div>
        <h2 style="margin-top:24px;">核心优势（6 大板块）</h2>
        <div id="strengthsList">
          <?php foreach ($strengths as $s): ?>
            <div class="grid-2 strength-row">
              <div class="field"><label>标题</label><input class="st-title" value="<?= h($s['title']) ?>"></div>
              <div class="field"><label>说明</label><input class="st-text" value="<?= h($s['text']) ?>"></div>
            </div>
          <?php endforeach; ?>
        </div>
        <button type="submit" class="btn btn-primary">保存关于与优势</button>
      </form>
    </section>

    <!-- 5. Inquiries -->
    <section class="tab-pane" id="tab-inquiries">
      <div class="panel">
        <div class="topbar" style="margin-bottom:14px;">
          <h2 style="margin:0;">收到的客户询盘</h2>
          <?php if ($inquiries): ?>
            <button type="button" class="btn btn-danger" id="clearInqBtn">清空记录</button>
          <?php endif; ?>
        </div>
        <?php if (!$inquiries): ?>
          <p style="color:var(--muted);">暂无询盘记录。前台表单提交后会自动出现在这里。</p>
        <?php else: ?>
          <div class="table-wrap">
            <table>
              <thead><tr><th>时间 (UTC)</th><th>类型</th><th>姓名</th><th>电话</th><th>邮箱</th><th>详情</th></tr></thead>
              <tbody>
                <?php foreach ($inquiries as $row): ?>
                  <tr>
                    <td style="white-space:nowrap;"><?= h($row['timestamp'] ?? '') ?></td>
                    <td><?= h($row['type'] ?? '') ?></td>
                    <td><?= h($row['name'] ?? '') ?></td>
                    <td><?= h($row['phone'] ?? '') ?></td>
                    <td><?= h($row['email'] ?? '') ?></td>
                    <td><?= h($row['message'] ?? '') ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>
    </section>

    <!-- 6. Settings & Backup -->
    <section class="tab-pane" id="tab-settings">
      <form class="panel" id="pwdForm">
        <h2>修改管理员账号与密码</h2>
        <div class="grid-2">
          <div class="field"><label>新用户名</label><input name="username" value="<?= h($_SESSION['meishuo_admin_user']) ?>" required></div>
          <div class="field"><label>新密码（至少 6 位）</label><input name="new_password" type="password" minlength="6" required></div>
        </div>
        <button type="submit" class="btn btn-primary">更新账号密码</button>
      </form>
      <div class="panel">
        <h2>数据备份</h2>
        <p style="color:var(--muted);margin-top:0;">所有站点内容都保存在 <code>storage/content.json</code> 中，可随时一键导出备份。</p>
        <a class="btn btn-dark" href="api.php?action=export">下载 JSON 内容备份</a>
      </div>
    </section>
  </main>
</div>

<input type="file" id="hiddenFileInput" accept="image/jpeg,image/png,image/webp" hidden>

<script>
const CSRF = <?= json_encode($csrf) ?>;

function toast(msg, isErr = false) {
  const el = document.createElement('div');
  el.className = 'toast' + (isErr ? ' is-err' : '');
  el.textContent = msg;
  document.body.appendChild(el);
  setTimeout(() => el.remove(), 3200);
}

async function postApi(action, formData) {
  formData.append('action', action);
  formData.append('csrf_token', CSRF);
  const res = await fetch('api.php', { method: 'POST', body: formData });
  return res.json();
}

// Tabs
document.querySelectorAll('.nav-btn[data-tab]').forEach((btn) => {
  btn.addEventListener('click', () => {
    const t = btn.dataset.tab;
    document.querySelectorAll('.nav-btn').forEach((b) => b.classList.toggle('is-active', b === btn));
    document.querySelectorAll('.tab-pane').forEach((p) => p.classList.toggle('is-active', p.id === `tab-${t}`));
  });
});

// Site form
document.getElementById('siteForm')?.addEventListener('submit', async (e) => {
  e.preventDefault();
  const data = await postApi('save_site', new FormData(e.target));
  toast(data.message || data.error, !data.ok);
});

// Product image preview
const prodImage = document.getElementById('prodImage');
const prodPreview = document.getElementById('prodPreview');
if (prodImage && prodPreview) {
  const sync = () => { prodPreview.src = '../' + prodImage.value; };
  prodImage.addEventListener('change', sync);
  sync();
}

// Image upload
let uploadTargetSelect = null;
const fileInput = document.getElementById('hiddenFileInput');
document.querySelectorAll('[data-upload-target]').forEach((btn) => {
  btn.addEventListener('click', () => {
    uploadTargetSelect = document.getElementById(btn.dataset.uploadTarget);
    fileInput.click();
  });
});
fileInput.addEventListener('change', async () => {
  if (!fileInput.files[0] || !uploadTargetSelect) return;
  const fd = new FormData();
  fd.append('image', fileInput.files[0]);
  const data = await postApi('upload_image', fd);
  toast(data.message || data.error, !data.ok);
  if (data.ok && data.path) {
    const opt = document.createElement('option');
    opt.value = data.path;
    opt.textContent = data.path;
    uploadTargetSelect.appendChild(opt);
    uploadTargetSelect.value = data.path;
    uploadTargetSelect.dispatchEvent(new Event('change'));
  }
  fileInput.value = '';
});

// Product form
document.getElementById('productForm')?.addEventListener('submit', async (e) => {
  e.preventDefault();
  const data = await postApi('save_product', new FormData(e.target));
  toast(data.message || data.error, !data.ok);
  if (data.ok) setTimeout(() => location.reload(), 600);
});
document.getElementById('prodResetBtn')?.addEventListener('click', () => {
  document.getElementById('productForm').reset();
  document.getElementById('prodId').value = '';
  document.getElementById('prodFormTitle').textContent = '添加 / 编辑产品';
});
document.querySelectorAll('[data-edit-product]').forEach((btn) => {
  btn.addEventListener('click', () => {
    const p = JSON.parse(btn.dataset.editProduct);
    document.getElementById('prodId').value = p.id || '';
    document.getElementById('prodCat').value = p.cat || 'crawler';
    document.getElementById('prodSeries').value = p.series || '';
    document.getElementById('prodCapacity').value = p.capacity || '';
    document.getElementById('prodTitle').value = p.title || '';
    document.getElementById('prodSummary').value = p.summary || '';
    document.getElementById('prodImage').value = p.image || '';
    document.getElementById('prodImage').dispatchEvent(new Event('change'));
    document.getElementById('prodFormTitle').textContent = '正在编辑：' + (p.series || p.title);
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });
});
document.querySelectorAll('[data-del-product]').forEach((btn) => {
  btn.addEventListener('click', async () => {
    if (!confirm('确定删除该产品吗？')) return;
    const fd = new FormData();
    fd.append('id', btn.dataset.delProduct);
    const data = await postApi('delete_product', fd);
    toast(data.message || data.error, !data.ok);
    if (data.ok) setTimeout(() => location.reload(), 500);
  });
});

// News form
document.getElementById('newsForm')?.addEventListener('submit', async (e) => {
  e.preventDefault();
  const data = await postApi('save_news', new FormData(e.target));
  toast(data.message || data.error, !data.ok);
  if (data.ok) setTimeout(() => location.reload(), 600);
});
document.getElementById('newsResetBtn')?.addEventListener('click', () => {
  document.getElementById('newsForm').reset();
  document.getElementById('newsIndex').value = '';
});
document.querySelectorAll('[data-edit-news]').forEach((btn) => {
  btn.addEventListener('click', () => {
    const n = JSON.parse(btn.dataset.news);
    document.getElementById('newsIndex').value = btn.dataset.editNews;
    document.getElementById('newsDate').value = n.date || '';
    document.getElementById('newsTitle').value = n.title || '';
    document.getElementById('newsExcerpt').value = n.excerpt || '';
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });
});
document.querySelectorAll('[data-del-news]').forEach((btn) => {
  btn.addEventListener('click', async () => {
    if (!confirm('确定删除该新闻吗？')) return;
    const fd = new FormData();
    fd.append('index', btn.dataset.delNews);
    const data = await postApi('delete_news', fd);
    toast(data.message || data.error, !data.ok);
    if (data.ok) setTimeout(() => location.reload(), 500);
  });
});

// About & Strengths
document.getElementById('aboutForm')?.addEventListener('submit', async (e) => {
  e.preventDefault();
  const fd = new FormData(e.target);
  const rows = [...document.querySelectorAll('.strength-row')].map((r) => ({
    title: r.querySelector('.st-title').value.trim(),
    text: r.querySelector('.st-text').value.trim(),
  }));
  fd.append('strengths_json', JSON.stringify(rows));
  const data = await postApi('save_about', fd);
  toast(data.message || data.error, !data.ok);
});

// Clear inquiries
document.getElementById('clearInqBtn')?.addEventListener('click', async () => {
  if (!confirm('确定清空全部询盘记录吗？')) return;
  const data = await postApi('clear_inquiries', new FormData());
  toast(data.message || data.error, !data.ok);
  if (data.ok) setTimeout(() => location.reload(), 500);
});

// Change password
document.getElementById('pwdForm')?.addEventListener('submit', async (e) => {
  e.preventDefault();
  const data = await postApi('change_password', new FormData(e.target));
  toast(data.message || data.error, !data.ok);
  if (data.ok) e.target.reset();
});
</script>
</body>
</html>
