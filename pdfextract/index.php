<?php
/**
 * Paperclip PDF — Standalone PDF Extract (pdfextract.omni2do.com)
 */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

$activeTool = 'extract';
$pageTitle = 'PDF Extract';
$pageDescription = 'Select pages visually or by range to extract a clean subset from any PDF.';

require __DIR__ . '/includes/header.php';
require __DIR__ . '/tool.php';
require __DIR__ . '/includes/footer.php';
