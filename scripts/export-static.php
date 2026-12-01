<?php

declare(strict_types=1);

use App\Http\Controllers\HomeController;
use Illuminate\Contracts\Console\Kernel;

require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

$controller = $app->make(HomeController::class);
$rootDir = dirname(__DIR__);
$distDir = $rootDir . DIRECTORY_SEPARATOR . 'dist';
$publicDir = $rootDir . DIRECTORY_SEPARATOR . 'public';

$removeDir = static function (string $dir) use (&$removeDir): void {
    if (!is_dir($dir)) {
        return;
    }
    $items = new FilesystemIterator($dir, FilesystemIterator::SKIP_DOTS);
    foreach ($items as $item) {
        if ($item->isDir() && !$item->isLink()) {
            $removeDir($item->getPathname());
        } else {
            unlink($item->getPathname());
        }
    }
    rmdir($dir);
};

$copyDir = static function (string $src, string $dst) use (&$copyDir): void {
    if (!is_dir($src)) {
        return;
    }
    if (!is_dir($dst)) {
        mkdir($dst, 0755, true);
    }
    $items = new FilesystemIterator($src, FilesystemIterator::SKIP_DOTS);
    foreach ($items as $item) {
        $target = $dst . DIRECTORY_SEPARATOR . $item->getFilename();
        if ($item->isDir()) {
            $copyDir($item->getPathname(), $target);
        } else {
            copy($item->getPathname(), $target);
        }
    }
};

$writeHtml = static function (string $relativePath, string $html) use ($distDir): void {
    $fullPath = $distDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, ltrim($relativePath, '/'));
    $dir = dirname($fullPath);
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    file_put_contents($fullPath, $html);
    echo "Exported: {$relativePath} (" . strlen($html) . " bytes)\n";
};

$removeDir($distDir);
mkdir($distDir, 0755, true);

// Copy static assets and robots.txt only (never PHP or .htaccess files)
$copyDir($publicDir . DIRECTORY_SEPARATOR . 'assets', $distDir . DIRECTORY_SEPARATOR . 'assets');
if (file_exists($publicDir . DIRECTORY_SEPARATOR . 'robots.txt')) {
    copy($publicDir . DIRECTORY_SEPARATOR . 'robots.txt', $distDir . DIRECTORY_SEPARATOR . 'robots.txt');
}

foreach (['manifest.webmanifest', 'sw.js', 'offline.html'] as $file) {
    $source = $publicDir . DIRECTORY_SEPARATOR . $file;
    if (!is_file($source) || !copy($source, $distDir . DIRECTORY_SEPARATOR . $file)) {
        throw new RuntimeException("Unable to copy PWA file: {$file}");
    }
}

$routes = [
    'index.html'      => fn () => $controller->beranda()->render(),
    'beranda.html'    => fn () => $controller->beranda()->render(),
    'kegiatan.html'   => fn () => $controller->kegiatan()->render(),
    'berita.html'     => fn () => $controller->berita()->render(),
    'informasi.html'  => fn () => $controller->informasi()->render(),
    'profil.html'     => fn () => $controller->profil()->render(),
    'kabinet.html'    => fn () => $controller->kabinet()->render(),
    'departemen.html' => fn () => $controller->departemen()->render(),
    'lembaga.html'    => fn () => $controller->lembaga()->render(),
    'store-ukki.html' => fn () => $controller->storeUkki()->render(),
    'donasi.html'     => fn () => $controller->donasi()->render(),
    'lainnya.html'    => fn () => $controller->lainnya()->render(),
    '404.html'        => fn () => view('pages.404', [
        'pageTitle'  => '404 Halaman Tidak Ditemukan - UKKI UNNES',
        'activePage' => '',
    ])->render(),
];

foreach ($routes as $file => $renderer) {
    $writeHtml($file, $renderer());
}

foreach ($controller->getDepartmentsData() as $dept) {
    $slug = $dept['slug'];
    $writeHtml("departemen/{$slug}.html", $controller->departemenDetail($slug)->render());
}

echo "Static export complete -> {$distDir}\n";
