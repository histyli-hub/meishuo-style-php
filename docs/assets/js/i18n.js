/**
 * MEISHUO Multilingual Engine (EN default + complete ZH translation + preserved RU/DE/FR/TR switcher).
 * Translates visible text nodes & placeholders instantly with zero reload and persists selection.
 */
(() => {
  'use strict';

  const ZH_MAP = {
    // Navigation & Header
    'Home': '首页',
    'Catalogue': '产品目录',
    'Solutions': '解决方案',
    'News': '新闻动态',
    'About': '关于我们',
    'Contacts': '联系我们',
    'Get a quote': '获取报价',
    'All equipment': '全部设备',
    'Crawler-mounted mobile': '履带式移动站',
    'Wheel-mounted mobile': '轮胎式移动站',
    'Modular plants': '模块化产线',
    'Washing equipment': '洗砂脱水设备',
    'Dust extraction': '环保除尘系统',
    'Special equipment': '特种及辅助设备',

    // Hero
    'Innovative crushing and screening technologies': '创新矿山破碎与筛分技术',
    'Professional mobile, wheeled, and modular plants engineered for high-output mining, aggregates, and recycling operations.': '专业履带式、轮胎式移动及模块化破筛生产线，面向高产能矿山开采、砂石骨料与建筑垃圾再生。',
    'Explore product range': '浏览全系设备',
    'Welcome to the world of MEISHUO': '欢迎来到 MEISHUO 世界',
    'Manufacturer of professional crushing and screening equipment': '专业矿山破碎与筛分装备制造商',
    'Equipment series': '设备系列',
    'Max plant capacity': '最高产线产能',
    'Regional support hubs': '区域服务中心',
    '4 countries': '4 个国家',
    'View all →': '查看全部 →',
    'Full-line crushing, screening, washing, and material-handling equipment organized by plant type.': '按设备结构与底盘类型分区展示全套破碎、筛分、洗砂与输送装备。',

    // Product Range Section
    'Product range': '全系产品',
    'Full-line crushing, screening, washing, and material-handling equipment designed for continuous quarry duty.': '专为严苛矿山连续作业设计的全套破碎、筛分、洗砂与输送装备。',
    'Request specs & quote →': '获取参数与报价 →',
    'Request specs & quote': '获取参数与报价',

    // 11 Products
    'Tracked jaw crushers': '履带式移动颚式破碎机',
    'High-throughput primary crushing on heavy-duty crawler tracks for quarries and demolition recycling.': '重型履带底盘高产粗碎设备，适用于硬岩矿山及拆除混凝土再生。',
    'Tracked impact crushers': '履带式移动反击式破碎机',
    'Versatile HSI rotors engineered for limestone, asphalt, and reinforced concrete recycling.': '高性能反击转子结构，专为石灰岩、沥青与钢筋混凝土再生打造。',
    'Tracked cone crushers': '履带式移动圆锥破碎机',
    'Precision secondary and tertiary crushing for hard abrasive rock with automated CSS control.': '高硬度耐磨岩石中细碎利器，配备自动化排料口控制系统。',
    'Tracked VSI cubizer crushers': '履带式 VSI 制砂整形机',
    'Superior cubical aggregate shaping and manufactured sand production on a mobile chassis.': '移动式优质立方体粒型整形与机制砂高效生产机组。',
    'Crushing and screening complexes': '一体化破筛联合作业站',
    'Integrated single-machine plant enabling crushing and sizing without intermediate rehandling.': '单机集成破碎与筛分流程，无需二次倒运，大幅降低油耗。',
    'Tracked scalping and inclined screens': '履带式重型/倾斜筛分站',
    'Multi-deck screening units built for high-volume separation of aggregates, ore, and soil.': '多层振动筛网设计，适用于骨料、矿石与土方的大产能分级筛分。',
    'Wheel-mounted jaw crushing plants': '轮胎式移动颚破站',
    'Road-towable crushing stations combining rapid highway relocation with compact site setup.': '可上路牵引移动式破碎站，兼顾高速转场效率与紧凑现场布置。',
    'Modular crushing plants': '模块化破碎生产线',
    'Skid-mounted jaw, impact, and cone stations designed for fast foundation-free assembly.': '撬装式颚破、反击破及圆锥破模块，免浇筑基础快速拼装投产。',
    'Washing and dewatering plants': '洗砂与高频脱水设备',
    'Closed-loop aggregate rinsing, fines recovery, and high-frequency dewatering screens.': '闭环骨料水洗、细砂回收及高频脱水筛分系统。',
    'Dust extraction systems': '脉冲袋式除尘系统',
    'Industrial pulse-jet filtration and spray suppression keeping quarry operations compliant.': '工业脉冲袋式除尘与喷雾抑尘装置，保障矿山环保达标运行。',
    'Conveyors, feeders, and cabins': '履带堆料皮带机与控制室',
    'Tracked stackers, trommels, magnetic separators, diesel generators, and operator control cabins.': '履带式堆料机、滚筒筛、除铁器、柴油发电机组及操作控制室。',

    // Capacities
    'Up to 450 t/h': '最高 450 t/h',
    'Up to 400 t/h': '最高 400 t/h',
    'Up to 380 t/h': '最高 380 t/h',
    'Up to 280 t/h': '最高 280 t/h',
    'Up to 350 t/h': '最高 350 t/h',
    'Up to 600 t/h': '最高 600 t/h',
    'Up to 320 t/h': '最高 320 t/h',
    '150 to 500 t/h': '150–500 t/h',
    'Up to 250 t/h': '最高 250 t/h',
    'Custom airflow': '按工况定制风量',
    'Full plant range': '全产线配套',

    // Strengths
    'Trusted by customers': '客户信赖之选',
    'Engineered, load-tested, and supported across production facilities and regional service hubs.': '自有基地研发制造、出厂满载测试，并由区域服务中心全程保障。',
    'Manufacturing and quality control': '精密制造与质量控制',
    'End-to-end steel fabrication, machining, assembly, and load testing inside our Jiaozuo production base.': '焦作生产基地实现钢结构焊接、精密机加、总装与满载试机全流程品控。',
    'Crushing and screening expertise': '破筛工艺专家团队',
    'Process engineers match jaw, impact, cone, and screen configurations directly to your rock profile and output targets.': '工艺工程师根据岩性、进料尺寸与目标级配为您定制最优选型方案。',
    'Service and spare parts': '售后服务与原厂备件',
    'Regional stock of genuine wear liners, belts, bearings, and hydraulic components backed by rapid dispatch.': '区域备件库常备耐磨衬板、皮带、轴承及液压件，极速响应发运。',
    'Presence in four countries': '四国本地化服务网络',
    'Sales, commissioning, and dealer support hubs spanning key mining and infrastructure corridors.': '销售、安装调试与代理商网络覆盖核心矿业与基建市场。',
    'Documents and certificates': '完备资质与技术文档',
    'Complete technical manuals, compliance certificates, and factory inspection documentation with every delivery.': '随设备交付完整技术手册、合规认证与出厂检验报告。',
    'Training and commissioning': '现场培训与安装调试',
    'On-site start-up, operator instruction, and preventive maintenance handover so plants reach rated capacity fast.': '驻场指导开机、操作培训与预防性维护交接，助力快速达产。',

    // News
    'News and updates': '新闻与动态',
    'Recent plant commissionings, technical guides, and exhibition highlights.': '最新生产线投产案例、技术选型指南与行业展会速递。',
    'December 2026': '2026年12月',
    'November 2026': '2026年11月',
    'October 2026': '2026年10月',
    'September 2026': '2026年9月',
    'August 2026': '2026年8月',
    'July 2026': '2026年7月',
    'Season greetings to partners and quarry operators worldwide': '致全球合作伙伴与矿山客户的年度问候',
    'Thank you for trusting our engineering and service teams across demanding aggregate and mining projects this year.': '感谢您过去一年在严苛骨料与矿山项目中对我们工程及服务团队的信任。',
    'SS3618 Rinser delivers precision sorting with integrated washing': 'SS3618 洗砂筛分一体机实现高精度分级与水洗',
    'Engineered for washed crushed stone lines where clean gradation and low moisture content drive final material quality.': '专为高洁净度与低含水率要求的精品水洗碎石生产线设计。',
    'TX4 mobile complex: one machine, one operator, zero rehandling': 'TX4 移动联合作业站：单机单人操作，零二次倒运',
    'Combining crushing and screening on a single tracked frame cuts fuel consumption and speeds up site mobilization.': '将破碎与筛分集成于同一履带车架，显著降低能耗并加快转场部署。',
    '350 t/h crushing and screening line commissioned in record time': '350 t/h 破碎筛分生产线高效交付投产',
    'Full turnkey delivery including layout engineering, operator training, and telematics onboarding on site.': '提供含场地规划、操作培训与远程遥测上线的一站式交钥匙服务。',
    'How to size equipment for hard-rock quarries and recycling': '硬岩矿山与建筑垃圾再生项目如何科学选型',
    'Key considerations covering feed size, moisture, abrasiveness, mobility, and closed-circuit screening ratios.': '从进料粒度、含水率、磨蚀性、机动性及闭路筛分比例解析选型要点。',
    'Showcasing next-generation mobile crushers at Central Asia expo': '新一代移动破碎装备亮相中亚矿业展',
    'Live walk-arounds, service diagnostics, and technical consultations with our engineering specialists.': '工程专家现场演示设备结构、维保诊断并提供定制技术咨询。',

    // CTA Band
    'Planning a crushing or screening line?': '正在规划破碎或筛分生产线？',
    'Send your feed material, target capacity, and site requirements to receive a tailored equipment layout.': '发送您的物料类型、目标产能及场地需求，获取定制化设备配置方案。',
    'Need a custom plant configuration?': '需要定制整套生产线配置？',
    'Our engineers prepare flow-sheet diagrams and capacity calculations based on your rock hardness and gradation goals.': '我们的工程师将根据岩石硬度与级配目标为您绘制工艺流程图并核算产能。',
    'Consult an engineer': '咨询工程师',

    // Catalog & About Pages
    'Equipment catalogue': '全系设备目录',
    'Browse mobile crawler units, wheeled crushing stations, modular plants, washing lines, and support systems.': '浏览履带移动机组、轮胎移动站、模块化厂站、洗砂生产线及配套系统。',
    'Manufacturing built for demanding quarries': '为严苛矿山工况打造的硬核制造实力',
    'Located in Wuzhi County, Jiaozuo City, Henan Province, our manufacturing base covers steel fabrication, CNC machining, hydraulic integration, and full factory load testing before shipment.': '生产基地位于河南省焦作市武陟县，涵盖钢结构制造、CNC 精密加工、液压集成及出厂前全套满载测试。',
    'We supply aggregate producers, mining contractors, and recycling operators with turnkey mobile and modular lines supported by regional spare parts hubs.': '为砂石骨料生产商、矿山承包商与再生资源企业提供交钥匙移动及模块化生产线，并配备区域备件中心保障。',
    'Documentation and compliance': '资质文档与合规保障',
    'Factory acceptance inspection reports': '出厂验收检验报告',
    'Operator, safety, and maintenance manuals': '操作、安全与维护保养手册',
    'Electrical and hydraulic schematic packages': '电气与液压原理图纸包',
    'Spare parts catalogues with serial tracking': '带序列号追踪的备件目录',
    'Lifecycle service and support': '全生命周期服务与支持',
    'Contact us': '联系我们',
    'Reach our export engineering desk directly for quotations, dealer inquiries, or technical specifications.': '直接联系我们的出口工程团队，获取报价、代理合作或技术参数资料。',
    'Head office': '总部地址',
    'Phone (China)': '联系电话（中国）',
    'Email': '电子邮箱',
    'Send a direct inquiry': '提交在线询盘',
    'Submit inquiry': '提交询盘',
    'Requirements': '项目需求',

    // Footer
    'Equipment': '设备分类',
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

    // Modal & Cookie Bar
    'Order MEISHUO equipment': '订购 MEISHUO 设备',
    'Share your material, target capacity, and contact details for a tailored proposal.': '请填写物料类型、目标产能与联系方式，我们将为您提供定制方案。',
    'Full name': '姓名',
    'Phone / WhatsApp': '电话 / 微信 / WhatsApp',
    'Business email': '企业邮箱',
    'Project details': '项目详情',
    'Send request': '提交请求',
    'We use essential cookies to keep this site reliable and remember your language preference.': '我们使用必要的 Cookie 以确保网站正常运行并记住您的语言偏好。',
    'Accept': '同意',
  };

  // Light chrome translations for preserved RU / DE / FR / TR options
  const EXTRA_CHROME = {
    RU: { 'Home': 'Главная', 'Catalogue': 'Каталог', 'Solutions': 'Решения', 'News': 'Новости', 'About': 'О компании', 'Contacts': 'Контакты', 'Get a quote': 'Запросить цену' },
    DE: { 'Home': 'Startseite', 'Catalogue': 'Katalog', 'Solutions': 'Lösungen', 'News': 'Neuigkeiten', 'About': 'Über uns', 'Contacts': 'Kontakt', 'Get a quote': 'Angebot anfordern' },
    FR: { 'Home': 'Accueil', 'Catalogue': 'Catalogue', 'Solutions': 'Solutions', 'News': 'Actualités', 'About': 'À propos', 'Contacts': 'Contact', 'Get a quote': 'Demander un devis' },
    TR: { 'Home': 'Ana Sayfa', 'Catalogue': 'Katalog', 'Solutions': 'Çözümler', 'News': 'Haberler', 'About': 'Hakkımızda', 'Contacts': 'İletişim', 'Get a quote': 'Teklif Al' },
  };

  // Snapshot original English text once on load so switching back is exact
  const originalNodes = [];
  function captureOriginals() {
    if (originalNodes.length) return;
    const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT, {
      acceptNode(node) {
        const tag = node.parentElement ? node.parentElement.tagName : '';
        if (['SCRIPT', 'STYLE', 'NOSCRIPT'].includes(tag)) return NodeFilter.FILTER_REJECT;
        const trimmed = node.nodeValue.trim();
        return trimmed ? NodeFilter.FILTER_ACCEPT : NodeFilter.FILTER_REJECT;
      },
    });
    let n;
    while ((n = walker.nextNode())) {
      originalNodes.push({
        node: n,
        raw: n.nodeValue,
        trimmed: n.nodeValue.trim(),
      });
    }
  }

  function translateText(trimmed, lang) {
    if (lang === 'ZH') {
      if (ZH_MAP[trimmed]) return ZH_MAP[trimmed];
      // Handle compound "Series · Capacity" meta strings
      if (trimmed.includes('·')) {
        const parts = trimmed.split('·').map((s) => s.trim());
        const mapped = parts.map((p) => ZH_MAP[p] || p);
        return mapped.join(' · ');
      }
      return trimmed;
    }
    if (EXTRA_CHROME[lang] && EXTRA_CHROME[lang][trimmed]) {
      return EXTRA_CHROME[lang][trimmed];
    }
    return trimmed;
  }

  window.applyLanguage = function applyLanguage(lang) {
    captureOriginals();
    const code = (lang || 'EN').toUpperCase();
    document.documentElement.lang = code === 'ZH' ? 'zh-CN' : code.toLowerCase();

    originalNodes.forEach(({ node, raw, trimmed }) => {
      if (code === 'EN') {
        node.nodeValue = raw;
        return;
      }
      const next = translateText(trimmed, code);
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
