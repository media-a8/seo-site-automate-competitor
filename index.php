<?php

declare(strict_types=1);

$root = __DIR__;

require $root . '/includes/helpers.php';

$site = load_json($root . '/config/site.json');
$slug = resolve_slug($_SERVER['REQUEST_URI'] ?? '/');

// /login and /register always send visitors to the signup link (af_link in site.json),
// even when pages/login.html or pages/register.html exist. Headers mirror Pretty Links,
// minus its branding and click cookies. Falls back to the default link when af_link is
// empty or not an http(s) URL.
if ($slug === 'login' || $slug === 'register') {
    $target = trim((string) ($site['af_link'] ?? ''));
    if (preg_match('#^https?://\S+$#i', $target) !== 1) {
        $target = 'https://cutt.ly/xydl3Akk';
    }
    header('Location: ' . $target, true, 307);
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
    header('Expires: 0');
    header('X-Robots-Tag: noindex, nofollow');
    exit;
}
$articles = list_articles($root);

$isNotFound = false;

$missing = $slug === '' || !page_exists($root, $slug);
if ($slug === 'articles') {
    $missing = $articles === [];
}

if ($missing) {
    $isNotFound = true;
    http_response_code(404);
    $slug = page_exists($root, 'notfound') ? 'notfound' : '';
}

if ($slug === '') {
    http_response_code(404);
    header('Content-Type: text/html; charset=utf-8');
    echo '<!DOCTYPE html><html lang="th"><head><meta charset="utf-8"><title>404</title></head><body><h1>404 Not Found</h1></body></html>';
    exit;
}

$pageFile = resolve_page_basename($root, $slug);
$metaFile = resolve_meta_basename($root, $slug);

$meta = $metaFile !== '' ? load_json($root . '/' . $metaFile) : [];
if ($meta === [] && $slug === 'notfound') {
    $meta = [
        'meta_title' => 'ไม่พบหน้า | ' . ($site['brand'] ?? ''),
        'meta_description' => 'ไม่พบหน้าที่คุณต้องการ',
        'social_tags' => [
            'og_title' => 'ไม่พบหน้า',
            'og_description' => 'ไม่พบหน้าที่คุณต้องการ',
            'og_image' => (string) ($site['logo_url'] ?? ''),
            'og_type' => 'website',
        ],
    ];
}
if ($meta === [] && $slug === 'articles') {
    $brand = (string) ($site['brand'] ?? '');
    $meta = [
        'meta_title' => 'บทความ | ' . $brand,
        'meta_description' => 'รวมบทความจาก ' . $brand,
        'social_tags' => [
            'og_title' => 'บทความ | ' . $brand,
            'og_description' => 'รวมบทความจาก ' . $brand,
            'og_image' => (string) ($site['logo_url'] ?? ''),
            'og_type' => 'website',
        ],
    ];
}

$navPath = $root . '/partials/nav.html';
$footerPath = $root . '/partials/footer.html';
$bodyPath = $pageFile !== '' ? ($root . '/' . $pageFile) : '';

$navHtml = is_file($navPath) ? (string) file_get_contents($navPath) : '';
if ($articles !== []) {
    $navHtml = inject_articles_nav($navHtml);
}
$footerHtml = is_file($footerPath) ? (string) file_get_contents($footerPath) : '';
$bodyHtml = ($bodyPath !== '' && is_file($bodyPath))
    ? (string) file_get_contents($bodyPath)
    : '<p>เนื้อหาว่าง</p>';

if ($slug === 'articles') {
    if ($bodyPath === '' || !is_file($bodyPath)) {
        $bodyHtml = '<div id="page-articles"><section class="page-hero"><div class="shell"><h1>บทความ</h1></div></section><section class="section"><div class="shell"><!--ARTICLE_LIST--></div></section></div>';
    }

    $cards = '';
    foreach ($articles as $article) {
        $cover = '';
        if ($article['image'] !== '') {
            $cover = '<img class="card__cover" src="' . e($article['image']) . '" alt="' . e($article['title']) . '">';
        }
        $cards .= '<a class="card" href="/articles/' . e($article['slug']) . '">'
            . $cover
            . '<h3>' . e($article['title']) . '</h3>'
            . '<p>' . e($article['description']) . '</p>'
            . '</a>';
    }
    $listHtml = '<style>.card__cover{display:block;width:100%;height:180px;object-fit:cover}</style>'
        . '<div class="feature-row">' . $cards . '</div>';

    $marker = '<!--ARTICLE_LIST-->';
    if (strpos($bodyHtml, $marker) !== false) {
        $bodyHtml = str_replace($marker, $listHtml, $bodyHtml);
    } else {
        $bodyHtml .= $listHtml;
    }
}

header('Content-Type: text/html; charset=utf-8');
require $root . '/includes/layout.php';
