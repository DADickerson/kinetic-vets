<?php
// LOCAL PREVIEW ONLY - see mock-wp.php
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if ($path !== '/' && file_exists(dirname(__DIR__) . $path) && !is_dir(dirname(__DIR__) . $path)) return false; // static files
$GLOBALS['__page'] = $path === '/' ? 'home' : ($path === '/page' ? 'page' : '404');
require __DIR__ . '/mock-wp.php';
if ($GLOBALS['__page'] === 'home') require TEMPLATEPATH . '/template-home.php';
elseif ($GLOBALS['__page'] === 'page') require TEMPLATEPATH . '/page.php';
else { http_response_code(404); require TEMPLATEPATH . '/404.php'; }
