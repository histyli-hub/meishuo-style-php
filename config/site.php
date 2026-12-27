<?php
/**
 * Site configuration & brand tokens (Style Backup Template).
 * Edit this file to rebrand the entire site in seconds.
 */

$SITE = [
    'brand'        => 'MIDAS',
    'legal_name'   => 'MIDAS Engineering Machinery and Equipment Co. Ltd',
    'tagline'      => 'Innovative crushing and screening technologies',
    'description'  => 'Manufacturer of professional mobile and modular crushing, screening, washing, and conveying plants for mining, aggregates, and recycling.',
    'lang'         => 'en',
    'year'         => date('Y'),
    'contact'      => [
        'address'  => 'No. 10, No. 5288, Heshuo Avenue, Wuzhi County, Jiaozuo City, Henan Province, China',
        'phone'    => '+86 371 55597999',
        'phone_hr' => '+8637155597999',
        'email'    => 'info@midas-minerals.com',
        'telegram' => 'https://t.me/Midas_Mineralsbot',
    ],
    // Supported languages for the switcher UI (extend with i18n JSON/arrays as needed)
    'languages' => [
        ['code' => 'en', 'label' => 'EN', 'name' => 'English'],
        ['code' => 'zh', 'label' => 'ZH', 'name' => '中文'],
        ['code' => 'ru', 'label' => 'RU', 'name' => 'Русский'],
        ['code' => 'de', 'label' => 'DE', 'name' => 'Deutsch'],
        ['code' => 'fr', 'label' => 'FR', 'name' => 'Français'],
        ['code' => 'tr', 'label' => 'TR', 'name' => 'Türkçe'],
    ],
    'nav' => [
        ['label' => 'Home', 'href' => 'index.php', 'key' => 'home'],
        [
            'label' => 'Catalogue',
            'href'  => 'catalog.php',
            'key'   => 'catalog',
            'children' => [
                ['label' => 'Crawler-mounted mobile', 'href' => 'catalog.php?cat=crawler'],
                ['label' => 'Wheel-mounted mobile', 'href' => 'catalog.php?cat=wheeled'],
                ['label' => 'Modular plants', 'href' => 'catalog.php?cat=modular'],
                ['label' => 'Washing equipment', 'href' => 'catalog.php?cat=washing'],
                ['label' => 'Dust extraction', 'href' => 'catalog.php?cat=dust'],
                ['label' => 'Special equipment', 'href' => 'catalog.php?cat=special'],
            ],
        ],
        ['label' => 'Solutions', 'href' => 'index.php#strengths', 'key' => 'solutions'],
        ['label' => 'News', 'href' => 'index.php#news', 'key' => 'news'],
        ['label' => 'About', 'href' => 'about.php', 'key' => 'about'],
        ['label' => 'Contacts', 'href' => 'about.php#contacts', 'key' => 'contacts'],
    ],
    'footer_company' => [
        ['label' => 'Company history', 'href' => 'about.php'],
        ['label' => 'Company news', 'href' => 'index.php#news'],
        ['label' => 'Completed projects', 'href' => 'about.php#presence'],
        ['label' => 'Documents & certificates', 'href' => 'about.php#certificates'],
        ['label' => 'Become a dealer', 'href' => '#quote', 'modal' => 'dealer'],
    ],
    'footer_service' => [
        ['label' => 'Genuine spare parts', 'href' => 'about.php#service'],
        ['label' => 'Telematics Link Pro', 'href' => 'about.php#service'],
        ['label' => 'Service & warranty', 'href' => 'about.php#service'],
        ['label' => 'Training programs', 'href' => 'about.php#service'],
        ['label' => 'Request a callback', 'href' => '#quote', 'modal' => 'callback'],
    ],
    'policies' => [
        'Privacy policy',
        'Cookie policy',
        'Terms of use',
        'Personal data consent',
    ],
];

/**
 * Simple helper to escape output safely.
 */
function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
