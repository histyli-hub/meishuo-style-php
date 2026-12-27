/**
 * MEISHUO Multilingual Engine (EN default + complete ZH translation + preserved RU/DE/FR/TR switcher).
 */
(() => {
  'use strict';

  const ZH_MAP = {
    // Header & Navigation
    'PROFESSIONAL MANUFACTURER OF CRUSHING AND SCREENING EQUIPMENT': '专业矿山破碎与筛分装备制造商',
    'Home': '首页',
    'Catalogue': '产品目录',
    'Solutions': '解决方案',
    'News': '新闻动态',
    'About': '关于我们',
    'Support': '支持',
    'Contacts': '联系方式',
    'Personal Center': '个人中心',
    'Become a MEISHUO dealer': '成为 MEISHUO 经销商',
    'Representative offices': '代表处',
    'Partnership': '合作申请',
    'Application': '申请',
    'Our dealers': '我们的经销商',
    'All regions': '所有区域',
    'CIS': '独联体',
    'Middle East': '中东',
    'South Asia': '南亚',
    'View on map': '在地图上查看',
    'Completed 0 / 4': '已完成 0 / 4',
    'Company basic information': '贵公司基本信息',
    'Basic information about your company': '贵公司基本信息',
    'Company *': '公司 *',
    'Country *': '国家 *',
    'City *': '城市 *',
    'Company website': '公司网站',
    'Contact person': '联系人',
    'Primary representative for partnership inquiries': '负责合作对接的主要联系人',
    'Full name *': '姓名 *',
    'Position': '职位',
    'Phone / WhatsApp *': '电话 / WhatsApp *',
    'Business email *': '企业邮箱 *',
    'Region & capability': '区域与服务能力',
    'Territory coverage and technical service readiness': '代理区域覆盖及技术服务能力',
    'Target region *': '目标区域 *',
    'Select region': '请选择区域',
    'Years in machinery industry': '机械行业从业年限',
    'After-sales & spare parts capacity': '售后及备件仓储能力',
    'Cooperation details': '合作意向',
    'Share target equipment lines and annual plan': '填写意向产品系列与年度销售计划',
    'Additional notes *': '补充说明 *',
    'Submit dealer application': '提交经销商申请',
    'Sign in': '登录',
    'Create account': '注册账号',
    'Sign in to MEISHUO': '登录 MEISHUO 个人中心',
    'Register client account': '注册客户账号',
    'Register account': '立即注册',
    'Email *': '邮箱 *',
    'Password *': '密码 *',
    'Password (6+ chars) *': '密码（至少 6 位）*',
    'Profile info': '个人信息',
    'Profile information': '个人信息',
    'My Account': '我的账号',
    'Browse equipment': '浏览设备',
    'Save changes': '保存修改',
    'Sign out': '退出登录',
    'Sign in, register a client account, manage your company profile, and track equipment inquiries.': '登录或注册客户账号，管理企业资料并跟踪您的设备询盘与合作申请。',
    'Join our regional sales and service network across CIS, Middle East, South Asia, and global mining markets.': '加入覆盖独联体、中东、南亚及全球矿业市场的 MEISHUO 销售与服务网络。',
    'Get a quote': '获取报价',
    'CONTACT US': '联系我们',
    'Open full catalogue': '浏览全部产品目录',
    'All equipment': '全部设备',
    'Crawler-mounted mobile': '履带式移动设备',
    'Wheel-mounted mobile': '轮胎式移动设备',
    'Modular plants': '模块化产线',
    'Washing equipment': '洗砂设备',
    'Dust extraction': '除尘设备',
    'Special equipment': '特种及辅助设备',
    'Crawler-mounted mobile equipment': '履带式移动破碎筛分设备',
    'Wheel-mounted mobile equipment': '轮胎式移动破碎筛分设备',
    'Modular crushing and screening equipment': '模块化破碎筛分设备',
    'Dust extraction equipment': '除尘设备',

    // Hero
    'Meishuo crushing and screening plants': 'MEISHUO 破碎与筛分联合设备',
    'INNOVATIVE CRUSHING AND SCREENING TECHNOLOGIES': '创新矿山破碎与筛分技术',

    // Welcome
    'Welcome to the world of MEISHUO': '欢迎来到 MEISHUO 世界',
    'Manufacturer of professional crushing and screening equipment': '专业破碎与筛分装备制造商',
    'MEISHUO specializes in the manufacture of crushing and screening complexes, following the philosophy of "Innovation, intelligence, efficiency and leadership". Our headquarters, founded in 2008, covers a production area of 80,000 square meters. Our range includes eight series with more than 30 patented technologies for the production of non-metallic materials, the mining industry and construction waste processing.': 'MEISHUO 专注于破碎筛分成套装备研发制造，秉承“创新、智能、高效、领先”理念。总部始建于 2008 年，生产基地占地 80,000 平方米，产品涵盖八大系列、30 余项专利技术，广泛服务于砂石骨料、矿山开采及建筑垃圾再生利用领域。',

    // Product Range Categories
    'Product range': '全系产品',
    'Mobile crushing and screening plants on crawler chassis': '履带底盘移动式破碎筛分站',
    'Mobile crushing and screening plants on a wheeled chassis': '轮胎底盘移动式破碎筛分站',
    'Modular crushing and screening plants': '模块化破碎筛分生产线',

    // 31 Real Product Titles
    'Tracked jaw crushers, MJ series': 'MJ 系列履带式颚式破碎机',
    'MI series tracked impact crushers': 'MI 系列履带式反击式破碎机',
    'MC series crawler-mounted cone crushers': 'MC 系列履带式圆锥破碎机',
    'Tracked VSI cubizer crusher': '履带式 VSI 制砂整形破碎机',
    'TX series tracked crushing and screening complexes': 'TX 系列履带式一体化破筛站',
    'MBC and MHF series tracked conveyors': 'MBC / MHF 系列履带式输送机',
    'MSZ series crawler-mounted scalping screens': 'MSZ 系列履带式重型预筛分站',
    'MDS series crawler-mounted inclined screens': 'MDS 系列履带式倾斜筛分站',
    'MS series tracked inclined screening plants': 'MS 系列履带式倾斜振动筛分站',
    'MSH series tracked horizontal screens': 'MSH 系列履带式水平筛分站',
    'Wheeled jaw crushers of the CJ series': 'CJ 系列轮胎式移动颚破站',
    'SJ series modular jaw crushing plants': 'SJ 系列模块化颚式破碎站',
    'Modular impact (HSI) crushing plants of the SI series': 'SI 系列模块化反击破（HSI）站',
    'Modular cone crushing plants of the SC series': 'SC 系列模块化圆锥破碎站',
    'Modular impact (VSI) crushing plants of the SV series': 'SV 系列模块化制砂整形（VSI）站',
    'Modular inclined screening plants, SS series': 'SS 系列模块化倾斜筛分站',
    'Modular inclined screening plants of the SSZ series': 'SSZ 系列模块化重型筛分站',
    'Modular horizontal screening plants of the SSH series': 'SSH 系列模块化水平筛分站',
    'LDT series crawler-mounted washing equipment': 'LDT 系列履带式洗砂设备',
    'High-frequency dewatering screens': '高频脱水筛',
    'Crushed stone washing plants': '碎石水洗成套设备',
    'Modular SSF series plants for screening and washing of crushed stone': 'SSF 系列模块化碎石筛分水洗站',
    'Modular plants for screening and washing of crushed stone, SS series': 'SS 系列模块化碎石水洗筛分站',
    'Dust extraction systems': '工业脉冲除尘系统',
    'Trommels': '滚筒筛',
    'Conveyors': '皮带输送机',
    'Magnetic separators': '磁选除铁器',
    'Modular belt feeders': '模块化皮带给料机',
    'Diesel generators': '柴油发电机组',
    'Control cabins': '操作控制室',

    // News
    'Thank you for being with us! MEISHUO wishes customers and partners a Merry Christmas and a Happy New Year': '感谢一路相伴！MEISHUO 祝全球客户与合作伙伴新年快乐',
    'MEISHUO SS3618 Rinser — professional material sorting with washing': 'MEISHUO SS3618 水洗筛分机 — 专业物料分级与冲洗方案',
    'MEISHUO TX4 — one machine, one control panel, one operator. Crushing without rehandling.': 'MEISHUO TX4 — 一机一屏一人操作，破碎筛分无需二次倒运',
    'MEISHUO put into operation a crushing and screening plant with a capacity of 350 t/h in the Novosibirsk region': 'MEISHUO 新西伯利亚 350 t/h 破碎筛分生产线正式投产',
    'How to Choose Crushing and Screening Equipment for a Quarry and Construction Waste Recycling': '矿山开采与建筑垃圾再生项目如何选择破碎筛分设备',
    'Mining and Metals Central Asia 2026': '2026 中亚国际矿业与金属展回顾',

    // Trusted (.mtrust)
    'Trusted by customers': '客户信赖之选',
    'MEISHUO is a crushing and screening equipment manufacturer with in-house engineering and service support.': 'MEISHUO 是拥有自主研发制造能力与全流程服务体系的破碎筛分设备制造商。',
    'countries': '覆盖国家',
    'equipment series': '核心设备系列',
    'models in catalog': '目录在售机型',
    'support languages': '支持语言数量',
    'Manufacturing and quality control': '精密制造与质量控制',
    'MEISHUO manufacturing and control of key equipment components.': '自主加工制造，严格把控核心零部件品质。',
    'Crushing and screening expertise': '破碎筛分行业专长',
    'Solutions for mining, construction and processing industries.': '面向矿山、基建与资源再生领域的专业工艺方案。',
    'Service and spare parts': '售后服务与原厂备件',
    'Genuine parts, maintenance schedules and service engineer support.': '原厂耐磨备件供应、维保计划与工程师驻场支持。',
    'Presence in 4 countries': '四国本地化服务网络',
    'Russia, Kazakhstan, India and the UAE — official MEISHUO representatives.': '俄罗斯、哈萨克斯坦、印度及阿联酋设有官方代表处。',
    'Documents and certificates': '资质文档与认证',
    'Conformity documents and technical documentation in the documents section.': '随货提供完整合规证书与技术图纸档案。',
    'Training and commissioning': '安装调试与操作培训',
    'Operator training and equipment commissioning support.': '专业团队负责现场调试与操作员技能培训。',
    'Our clients': '合作客户',
    'Partners & suppliers': '核心合作伙伴与供应商',

    // Catalog & About
    'Equipment catalogue': '全系设备目录',
    'Browse mobile crawler units, wheeled crushing stations, modular plants, washing lines, and support systems.': '浏览履带移动机组、轮胎移动站、模块化厂站、洗砂生产线及配套系统。',
    'Request specs & quote →': '获取参数与报价 →',
    'View specs & models →': '查看机型与参数 →',
    'Request full datasheet & quote': '获取完整参数表与报价',
    'Back to category': '返回分类目录',
    'Capacity, t/h': '产能，t/h',
    'Operating weight, t': '工作重量，t',
    'Max feed size, mm': '最大给料粒度，mm',
    'Crusher motor power, kW': '破碎机电机功率，kW',
    'Diesel power, kW': '柴油机功率，kW',
    'Installed power, kW': '装机功率，kW',
    'Read more...': '阅读更多...',
    'Order': '订购',
    'Working principle diagram': '工作原理图',
    'Related equipment': '同系列相关设备',
    'Technical highlights': '技术亮点',
    'Heavy-duty structural frame built for quarry & mining shifts': '高强度重型机架结构，适应矿山连续重载作业',
    'High-efficiency hydraulic & electrical drive protection': '高效液压与电控系统多重安全保护',
    'Quick transport mobilization and simplified maintenance access': '快捷转场运输与人性化检修维护通道',
    'Full commissioning, spare parts, and operator training support': '提供全流程安装调试、原厂备件与操作培训支持',
    'The MJ series tracked crushing plants feature high-performance jaw crushers for efficient primary crushing of hard rock including granite, basalt, and diabase, as well as construction demolition waste (reinforced concrete, concrete, bricks) and metallurgical slag. E-series models include a vibrating grizzly feeder to pre-screen fines discharged via a side conveyor, while RE models add a detachable single-deck hanging screen and return conveyor.': 'MJ 系列履带式破碎设备配备高性能颚式破碎机，可对各种类型的岩石进行高效粗碎，包括花岗岩、玄武岩、辉绿岩等高强度岩石，也可处理建筑垃圾（钢筋混凝土、混凝土、砖块）和冶金渣。E 系列机型配备振动格筛，可预先筛除细料并通过侧卸料输送机排出；RE 机型另配独立悬挂式单层筛分机和附加回料输送带。',
    'Manufacturing built for demanding quarries': '为严苛矿山打造的制造实力',
    'Documentation and compliance': '资质文档与合规保障',
    'Factory acceptance inspection reports': '出厂验收检验报告',
    'Operator, safety, and maintenance manuals': '操作、安全与维护保养手册',
    'Electrical and hydraulic schematic packages': '电气与液压原理图纸包',
    'Spare parts catalogues with serial tracking': '带序列号追踪的备件目录',
    'Lifecycle service and support': '全生命周期服务与支持',
    'Contact us': '联系我们',
    'Reach our export engineering desk directly for quotations, dealer inquiries, or technical specifications.': '直接联系出口工程团队获取报价、代理合作或技术资料。',
    'Head office': '总部地址',
    'Head office:': '总部地址：',
    'Phone / Fax': '电话 / 传真',
    'Phone / Fax:': '电话 / 传真：',
    'Mobile': '手机',
    'Mobile:': '手机：',
    'WhatsApp': 'WhatsApp',
    'WhatsApp:': 'WhatsApp：',
    'Address': '地址',
    'Address:': '地址：',
    'Sishui Industrial Park, Zhengzhou, Henan, China': '中国河南省郑州市荥阳市汜水工业园',
    'Phone in China:': '中国联系电话：',
    'Phone (China)': '联系电话（中国）',
    'Email': '电子邮箱',
    'Email:': '电子邮箱：',
    'Send a direct inquiry': '提交在线询盘',
    'Submit inquiry': '提交询盘',
    'Requirements': '项目需求',
    'Need a custom plant configuration?': '需要定制整套生产线配置？',
    'Our engineers prepare flow-sheet diagrams and capacity calculations based on your rock hardness and gradation goals.': '工程师团队可根据您的岩石硬度与级配目标绘制工艺流程图并核算产能。',
    'Consult an engineer': '咨询工程师',

    // Footer & Modal
    'Company': '关于公司',
    'Service & support': '服务与支持',
    'Company history': '发展历程',
    'Company news': '公司新闻',
    'Completed projects': '工程案例',
    'Documents & certificates': '资质认证',
    'Become a dealer': '成为代理商',
    'Genuine spare parts': '原厂备件',
    'Telematics Link Pro': '远程遥测系统',
    'Service & warranty': '服务与质保',
    'Training programs': '操作培训',
    'Request a callback': '预约回电',
    'Privacy policy': '隐私政策',
    'Cookie policy': 'Cookie 政策',
    'Terms of use': '使用条款',
    'Personal data consent': '个人数据授权',
    'Order MEISHUO equipment': '订购 MEISHUO 设备',
    'Share your material, target capacity, and contact details for a tailored proposal.': '请填写物料类型、目标产能与联系方式，我们将提供定制化报价方案。',
    'Full name': '姓名',
    'Phone / WhatsApp': '电话 / 微信 / WhatsApp',
    'Business email': '企业邮箱',
    'Project details': '项目详情',
    'Send request': '提交请求',
    'We use essential cookies to keep this site reliable and remember your language preference.': '我们使用必要的 Cookie 以确保网站正常运行并记住您的语言偏好。',
    'Accept': '同意',
  };

  const EXTRA_CHROME = {
    RU: { 'Home': 'Главная', 'Catalogue': 'Каталог', 'Solutions': 'Решения', 'News': 'Новости', 'About': 'О компании', 'Contacts': 'Контакты', 'Get a quote': 'Запросить цену' },
    DE: { 'Home': 'Startseite', 'Catalogue': 'Katalog', 'Solutions': 'Lösungen', 'News': 'Neuigkeiten', 'About': 'Über uns', 'Contacts': 'Kontakt', 'Get a quote': 'Angebot anfordern' },
    FR: { 'Home': 'Accueil', 'Catalogue': 'Catalogue', 'Solutions': 'Solutions', 'News': 'Actualités', 'About': 'À propos', 'Contacts': 'Contact', 'Get a quote': 'Demander un devis' },
    TR: { 'Home': 'Ana Sayfa', 'Catalogue': 'Katalog', 'Solutions': 'Çözümler', 'News': 'Haberler', 'About': 'Hakkımızda', 'Contacts': 'İletişim', 'Get a quote': 'Teklif Al' },
  };

  let originalNodes = [];
  function captureOriginals(forceRescan) {
    if (originalNodes.length && !forceRescan) return;
    originalNodes = [];
    const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT, {
      acceptNode(node) {
        const tag = node.parentElement ? node.parentElement.tagName : '';
        if (['SCRIPT', 'STYLE', 'NOSCRIPT'].includes(tag)) return NodeFilter.FILTER_REJECT;
        return node.nodeValue.trim() ? NodeFilter.FILTER_ACCEPT : NodeFilter.FILTER_REJECT;
      },
    });
    let n;
    while ((n = walker.nextNode())) {
      originalNodes.push({ node: n, raw: n.nodeValue, trimmed: n.nodeValue.trim() });
    }
  }

  window.applyLanguage = function applyLanguage(lang, forceRescan = false) {
    captureOriginals(forceRescan);
    const code = (lang || 'EN').toUpperCase();
    document.documentElement.lang = code === 'ZH' ? 'zh-CN' : code.toLowerCase();
    originalNodes.forEach(({ node, raw, trimmed }) => {
      if (code === 'EN') { node.nodeValue = raw; return; }
      const next = code === 'ZH' ? (ZH_MAP[trimmed] || trimmed) : ((EXTRA_CHROME[code] && EXTRA_CHROME[code][trimmed]) || trimmed);
      if (next !== trimmed) {
        const leading = raw.match(/^\s*/)[0];
        const trailing = raw.match(/\s*$/)[0];
        node.nodeValue = leading + next + trailing;
      } else {
        node.nodeValue = raw;
      }
    });
  };
})();
