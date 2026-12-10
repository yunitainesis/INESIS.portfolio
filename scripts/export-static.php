<?php

declare(strict_types=1);

/**
 * Export the rendered Laravel portfolio page and its static assets
 * into a self-contained directory suitable for GitHub Pages.
 */

$rootDir = dirname(__DIR__);
$outDir = $argv[1] ?? ($rootDir . DIRECTORY_SEPARATOR . 'dist');

require $rootDir . '/vendor/autoload.php';

$app = require $rootDir . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$request = Illuminate\Http\Request::create('/', 'GET');
$response = $kernel->handle($request);

if ($response->getStatusCode() !== 200) {
    fwrite(STDERR, "Expected HTTP 200 from '/', got " . $response->getStatusCode() . PHP_EOL);
    exit(1);
}

$html = (string) $response->getContent();

// Rewrite generated absolute asset URLs to relative paths so the site works
// on both https://<user>.github.io/<repo>/ and custom root domains.
$appUrl = rtrim((string) config('app.url'), '/');
$prefixes = array_unique(array_filter([
    $appUrl !== '' ? $appUrl . '/' : null,
    $appUrl !== '' ? preg_replace('#^http://#', 'https://', $appUrl) . '/' : null,
    $appUrl !== '' ? preg_replace('#^https://#', 'http://', $appUrl) . '/' : null,
    'http://localhost/',
    'https://localhost/',
    'http://127.0.0.1:8000/',
    'https://127.0.0.1:8000/',
]));

foreach ($prefixes as $prefix) {
    $html = str_replace($prefix . 'assets/', './assets/', $html);
    $html = str_replace($prefix . 'build/', './build/', $html);
}

function removeDirRecursive(string $dir): void
{
    if (!is_dir($dir)) {
        return;
    }
    $items = scandir($dir);
    if ($items === false) {
        return;
    }
    foreach ($items as $item) {
        if ($item === '.' || $item === '..') {
            continue;
        }
        $path = $dir . DIRECTORY_SEPARATOR . $item;
        if (is_dir($path)) {
            removeDirRecursive($path);
        } else {
            unlink($path);
        }
    }
    rmdir($dir);
}

function copyDirRecursive(string $src, string $dst): void
{
    if (!is_dir($src)) {
        return;
    }
    if (!is_dir($dst)) {
        mkdir($dst, 0775, true);
    }
    $items = scandir($src);
    if ($items === false) {
        return;
    }
    foreach ($items as $item) {
        if ($item === '.' || $item === '..') {
            continue;
        }
        $from = $src . DIRECTORY_SEPARATOR . $item;
        $to = $dst . DIRECTORY_SEPARATOR . $item;
        if (is_dir($from)) {
            copyDirRecursive($from, $to);
        } else {
            copy($from, $to);
        }
    }
}

removeDirRecursive($outDir);
mkdir($outDir, 0775, true);

file_put_contents($outDir . DIRECTORY_SEPARATOR . 'index.html', $html);
file_put_contents($outDir . DIRECTORY_SEPARATOR . '.nojekyll', '');

copyDirRecursive($rootDir . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'assets', $outDir . DIRECTORY_SEPARATOR . 'assets');
copyDirRecursive($rootDir . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'build', $outDir . DIRECTORY_SEPARATOR . 'build');

// Verify all referenced local assets exist in the exported directory.
preg_match_all('~(?:href|src|data-pdf)=["\'](\./(?:assets|build)/[^"\'?#]+|assets/[^"\'?#]+)["\']~', $html, $matches);
$missing = [];
foreach (array_unique($matches[1]) as $relPath) {
    $clean = preg_replace('~^\./~', '', $relPath);
    $full = $outDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $clean);
    if (!file_exists($full)) {
        $missing[] = $clean;
    }
}

if ($missing !== []) {
    fwrite(STDERR, "Missing exported assets:\n- " . implode("\n- ", $missing) . PHP_EOL);
    exit(1);
}

echo "Static export complete: {$outDir}" . PHP_EOL;
echo "Verified " . count(array_unique($matches[1])) . " local asset references." . PHP_EOL;
