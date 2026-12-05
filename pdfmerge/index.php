<?php
/**
 * Paperclip PDF — Standalone PDF Merge (pdfmerge.omni2do.com)
 */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

$activeTool = 'merge';
$pageTitle = 'PDF Merge';
$pageDescription = 'Combine multiple PDFs into one tidy document in your browser.';

require __DIR__ . '/includes/header.php';
require __DIR__ . '/tool.php';
require __DIR__ . '/includes/footer.php';
