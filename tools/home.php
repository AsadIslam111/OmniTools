<?php
/**
 * Paperclip PDF — Main Hub Landing Page (root domain)
 */
$tools = [
    [
        'key'         => 'merge',
        'title'       => 'Merge PDFs',
        'subdomain'   => TOOL_SUBDOMAINS['merge'] . '.' . base_domain(),
        'url'         => 'https://pdfmerge.omni2do.com/',
        'icon'        => 'call_merge',
        'description' => 'Combine multiple PDF documents into one file. Drag rows to set the exact page order.',
        'cta'         => 'Open Merge',
    ],
    [
        'key'         => 'extract',
        'title'       => 'Extract pages',
        'subdomain'   => TOOL_SUBDOMAINS['extract'] . '.' . base_domain(),
        'url'         => 'https://pdfextract.omni2do.com/',
        'icon'        => 'content_cut',
        'description' => 'Pick pages visually or enter a range like 1–3, 6 to export a single PDF or separate files.',
        'cta'         => 'Open Extract',
    ],
    [
        'key'         => 'img2pdf',
        'title'       => 'Image to PDF',
        'subdomain'   => TOOL_SUBDOMAINS['img2pdf'] . '.' . base_domain(),
        'url'         => 'https://img2pdf.omni2do.com/',
        'icon'        => 'image',
        'description' => 'Turn JPG, PNG, or WebP scans into a crisp A4, Letter, or fitted PDF with custom margins.',
        'cta'         => 'Open Image to PDF',
    ],
];
?>
<main class="flex-1 max-w-6xl w-full mx-auto px-gutter-md md:px-page-margin py-gutter-xl flex flex-col gap-section">

  <!-- Hero Section -->
  <section class="flex flex-col gap-gutter-md max-w-2xl">
    <h1 class="font-display text-display-lg-mobile md:text-display-lg text-on-surface text-balance">
      Simple PDF utilities.
    </h1>
    <p class="font-body text-body-lg text-on-surface-variant text-pretty">
      Drop your files, arrange pages the way you want, and download in seconds. Everything runs directly in your browser.
    </p>
  </section>

  <!-- Tool Cards Grid -->
  <section aria-label="Available PDF tools" class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg">
    <?php foreach ($tools as $tool): ?>
      <article class="bg-surface-container-lowest border border-outline-variant rounded-xl p-gutter-lg flex flex-col justify-between gap-gutter-lg workbench-shadow hover:border-primary transition-colors duration-state-change">
        <div class="flex flex-col gap-gutter-md">
          <div class="flex items-center gap-gutter-sm">
            <span class="inline-flex items-center justify-center w-12 h-12 rounded-lg bg-accent text-on-accent">
              <span class="material-symbols-outlined text-headline-md" aria-hidden="true"><?= e($tool['icon']) ?></span>
            </span>
          </div>

          <div class="flex flex-col gap-gutter-xs">
            <h2 class="font-headline text-headline-md text-on-surface"><?= e($tool['title']) ?></h2>
            <p class="font-body text-body-md text-on-surface-variant"><?= e($tool['description']) ?></p>
          </div>
        </div>

        <a href="<?= e($tool['url']) ?>" class="w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-gutter-sm rounded-md bg-primary text-on-primary font-label text-label-md hover:bg-primary-container transition-colors duration-state-change">
          <span><?= e($tool['cta']) ?></span>
          <span class="material-symbols-outlined text-body-lg" aria-hidden="true">arrow_forward</span>
        </a>
      </article>
    <?php endforeach; ?>
  </section>

</main>
