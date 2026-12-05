<?php
/**
 * Paperclip PDF — Front Controller & Subdomain Router
 */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

$activeTool = detect_active_tool();

$meta = [
    'home' => [
        'title'       => 'All PDF Tools',
        'description' => 'Fast, private browser PDF tools—Merge, Extract, and Image to PDF—each on its own subdomain.',
        'view'        => __DIR__ . '/tools/home.php',
    ],
    'merge' => [
        'title'       => 'PDF Merge',
        'description' => 'Combine multiple PDFs into one tidy document in your browser.',
        'view'        => __DIR__ . '/tools/merge.php',
    ],
    'extract' => [
        'title'       => 'PDF Extract',
        'description' => 'Select pages visually or by range to extract a clean subset from any PDF.',
        'view'        => __DIR__ . '/tools/extract.php',
    ],
    'img2pdf' => [
        'title'       => 'Image to PDF',
        'description' => 'Convert JPG, PNG, or WebP images into a properly sized PDF with custom margins.',
        'view'        => __DIR__ . '/tools/img2pdf.php',
    ],
];

$route = $meta[$activeTool] ?? $meta['home'];
$pageTitle = $route['title'];
$pageDescription = $route['description'];

require __DIR__ . '/includes/header.php';
require $route['view'];
require __DIR__ . '/includes/footer.php';
