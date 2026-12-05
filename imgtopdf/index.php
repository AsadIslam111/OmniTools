<?php
/**
 * Paperclip PDF — Standalone Image to PDF (imgtopdf.omni2do.com)
 */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

$activeTool = 'img2pdf';
$pageTitle = 'Image to PDF';
$pageDescription = 'Convert JPG, PNG, or WebP images into a properly sized PDF with custom margins.';

require __DIR__ . '/includes/header.php';
require __DIR__ . '/tool.php';
require __DIR__ . '/includes/footer.php';
