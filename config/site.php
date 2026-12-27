<?php
/**
 * Site configuration & brand tokens (powered by storage/content.json + admin/).
 */
require_once __DIR__ . '/content.php';

$CMS = load_content();
$CMS_SITE = $CMS['site'];

$SITE = [
    'brand'        => $CMS_SITE['brand'],
    'legal_name'   => $CMS_SITE['legal_name'],
    'tagline'      => $CMS_SITE['tagline'],
    'description'  => $CMS_SITE['description'],
    'hero_title'   => $CMS_SITE['hero_title'],
    'hero_copy'    => $CMS_SITE['hero_copy'],
    'hero_cta'     => $CMS_SITE['hero_cta'],
    'hero_image'   => $CMS_SITE['hero_image'],
    'intro_heading'=> $CMS_SITE['intro_heading'] ?? 'Welcome to the world of MEISHUO',
    'intro_sub'    => $CMS_SITE['intro_sub'] ?? 'Manufacturer of professional crushing and screening equipment',
    'intro_text'   => $CMS_SITE['intro_text'] ?? '',
    'cta_title'    => $CMS_SITE['cta_title'],
    'cta_copy'     => $CMS_SITE['cta_copy'],
    'lang'         => 'en',
    'year'         => date('Y'),
    'contact'      => $CMS_SITE['contact'],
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
        ['label' => 'About', 'href' => 'about.php', 'key' => 'about'],
        ['label' => 'Support', 'href' => 'about.php#service', 'key' => 'support'],
        ['label' => 'Solutions', 'href' => 'index.php#strengths', 'key' => 'solutions'],
        [
            'label' => 'Contacts',
            'href'  => 'about.php#contacts',
            'key'   => 'contacts',
            'children' => [
                ['label' => 'Contacts', 'href' => 'about.php#contacts'],
                ['label' => 'Become a MEISHUO dealer', 'href' => 'dealer.php'],
                ['label' => 'Representative offices', 'href' => 'dealer.php#offices'],
            ],
        ],
        ['label' => 'Personal Center', 'href' => 'account.php', 'key' => 'account'],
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
