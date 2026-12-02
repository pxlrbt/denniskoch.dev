<?php

error_reporting(E_ALL);
require_once __DIR__ . '/../vendor/autoload.php';

const PUBLIC_PATH = __DIR__ . '/';
const ASSETS_PATH = __DIR__ . '/assets';
const VIEW_PATH = __DIR__ . '/../resources/views/pages/';

$requestUri = $_SERVER['REQUEST_URI'];
$path = parse_url($requestUri, PHP_URL_PATH);
$query = parse_url($requestUri, PHP_URL_QUERY)
    ? '?' . parse_url($requestUri, PHP_URL_QUERY)
    : '';

// Old .php Redirect
if (($index = stripos($path, '.php')) !== false) {
    $path = substr($path, 0, $index) . '/';
    header('Location: ' . $path . $query);
    exit;
}

if ($path === '/sitemap.xml') {
    include VIEW_PATH . 'sitemap.php';
    exit;
}

// Trailing Slash Redirect
if (! str_ends_with($path, '/')) {
    header('Location: ' . $path . '/' . $query);
    exit;
}

$uri = $path ?: '/';


match (true) {
    $uri === '/' => include VIEW_PATH . 'home.php',
    $uri === '/projects/' => include VIEW_PATH . 'projects.php',
    $uri === '/imprint/' => include VIEW_PATH . 'imprint.php',
    $uri === '/privacy/' => include VIEW_PATH . 'privacy.php',
    $uri === '/feed/' => include VIEW_PATH . 'atom.php',
    $uri === '/uses/' => include VIEW_PATH . 'uses.php',
    $uri === '/wally/' => include VIEW_PATH . 'wally.php',
    $uri === '/articles/' => include VIEW_PATH . 'articles.php',
    str_starts_with($uri, '/articles/') => include VIEW_PATH . 'article.php',

    default => include VIEW_PATH . '404.php',
};
