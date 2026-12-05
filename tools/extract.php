<?php
/**
 * PDF Extract Tool — extract.yourdomain.com
 */
?>
<main class="flex-1 max-w-5xl w-full mx-auto px-gutter-md md:px-page-margin py-gutter-xl flex flex-col gap-gutter-lg">

  <!-- Title & Step Strip -->
  <section class="flex flex-col lg:flex-row lg:items-end justify-between gap-gutter-md">
    <div class="flex flex-col gap-gutter-xs">
      <h1 class="font-display text-display-lg-mobile md:text-display-lg text-on-surface text-balance">
        Extract PDF pages
      </h1>
      <p class="font-body text-body-lg text-on-surface-variant text-pretty max-w-prose">
        Click pages to include them, or type a range like 1–3, 6 to pull out a clean subset.
      </p>
    </div>

    <!-- Horizontal Step Strip -->
    <ol id="extract-steps" aria-label="Extract progress" class="inline-flex items-center gap-gutter-xs bg-surface-container-low p-gutter-xs rounded-full border border-outline-variant self-start shrink-0">
      <li data-step="1" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full bg-accent text-on-accent font-label text-label-sm shrink-0">
        <span class="step-check hidden material-symbols-outlined text-body-md text-secondary" aria-hidden="true">check_circle</span>
        <span>1. Load PDF</span>
      </li>
      <li data-step="2" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full text-on-surface-variant font-label text-label-sm shrink-0">
        <span class="step-check hidden material-symbols-outlined text-body-md text-secondary" aria-hidden="true">check_circle</span>
        <span>2. Pick pages</span>
      </li>
      <li data-step="3" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full text-on-surface-variant font-label text-label-sm shrink-0">
        <span class="step-check hidden material-symbols-outlined text-body-md text-secondary" aria-hidden="true">check_circle</span>
        <span>3. Extract</span>
      </li>
    </ol>
  </section>

  <!-- Main Paper Workbench -->
  <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-gutter-lg md:p-gutter-xl flex flex-col gap-gutter-lg workbench-shadow">
    <input id="extract-file-input" type="file" accept="application/pdf,.pdf" class="hidden">

    <!-- Initial Dropzone (shown when no PDF is loaded) -->
    <div id="extract-dropzone" class="border-2 border-dashed border-outline-variant bg-surface-container-low hover:border-accent hover:bg-accent-soft transition-colors duration-state-change ease-state-change rounded-xl p-gutter-xl flex flex-col items-center justify-center text-center gap-gutter-md">
      <div class="w-14 h-14 rounded-lg bg-accent text-on-accent flex items-center justify-center">
        <span class="material-symbols-outlined text-headline-lg" aria-hidden="true">content_cut</span>
      </div>
      <div class="flex flex-col gap-gutter-xs">
        <p class="font-title text-title-md text-on-surface">Drop a PDF file here</p>
        <p class="font-body text-body-md text-on-surface-variant">We'll render every page preview right in your browser.</p>
      </div>
      <button id="choose-pdf-btn" type="button" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-md rounded-md bg-accent text-on-accent font-label text-label-lg hover:bg-secondary-container transition-colors duration-state-change ease-state-change">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">upload_file</span>
        <span>Choose PDF</span>
      </button>
    </div>

    <!-- Loaded Workspace (hidden until PDF is loaded) -->
    <div id="extract-workspace" class="hidden flex flex-col gap-gutter-lg">

      <!-- Loaded File Banner -->
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md p-gutter-md rounded-lg bg-surface-container-low border border-outline-variant">
        <div class="flex items-center gap-gutter-md min-w-0">
          <div class="w-10 h-12 rounded-sm bg-accent text-on-accent flex items-center justify-center shrink-0">
            <span class="font-mono text-mono-sm font-bold">PDF</span>
          </div>
          <div class="min-w-0">
            <p id="loaded-pdf-name" class="font-title text-title-md text-on-surface truncate"></p>
            <p id="loaded-pdf-meta" class="font-mono text-mono-sm text-on-surface-variant tabular-nums"></p>
          </div>
        </div>

        <button id="change-pdf-btn" type="button" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-gutter-sm rounded-md bg-surface-container-lowest text-on-surface border border-outline-variant font-label text-label-md hover:bg-surface-container transition-colors duration-state-change ease-state-change self-start sm:self-center shrink-0">
          <span class="material-symbols-outlined text-body-lg" aria-hidden="true">swap_horiz</span>
          <span>Change PDF</span>
        </button>
      </div>

      <!-- Range Input & Preset Chips -->
      <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-gutter-md">
        <div class="flex flex-wrap items-center gap-gutter-sm">
          <label for="page-range-input" class="font-label text-label-md text-on-surface-variant">Pages</label>
          <input id="page-range-input" type="text" placeholder="e.g. 1-3, 6" aria-label="Page range" class="w-48 rounded-md border border-outline-variant bg-surface-container-low px-gutter-md py-gutter-xs font-mono text-mono-md text-on-surface focus:border-primary focus:ring-2 focus:ring-accent focus:outline-none">
          <button type="button" data-preset="all" class="preset-btn px-gutter-md py-gutter-xs rounded-full bg-surface-container-lowest border border-outline-variant text-on-surface font-label text-label-md hover:bg-accent-soft hover:border-accent transition-colors duration-state-change">All</button>
          <button type="button" data-preset="odd" class="preset-btn px-gutter-md py-gutter-xs rounded-full bg-surface-container-lowest border border-outline-variant text-on-surface font-label text-label-md hover:bg-accent-soft hover:border-accent transition-colors duration-state-change">Odd</button>
          <button type="button" data-preset="even" class="preset-btn px-gutter-md py-gutter-xs rounded-full bg-surface-container-lowest border border-outline-variant text-on-surface font-label text-label-md hover:bg-accent-soft hover:border-accent transition-colors duration-state-change">Even</button>
          <button type="button" data-preset="none" class="preset-btn px-gutter-md py-gutter-xs rounded-full bg-surface-container-lowest border border-outline-variant text-on-surface-variant font-label text-label-md hover:bg-surface-container transition-colors duration-state-change">Clear</button>
        </div>

        <span id="selected-count-pill" class="px-gutter-md py-gutter-xs rounded-full bg-accent-soft text-on-accent-soft font-mono text-mono-sm tabular-nums self-start lg:self-center">
          0 pages selected
        </span>
      </div>

      <!-- Page Thumbnail Grid -->
      <div id="page-grid" class="grid grid-cols-2 sm:grid-cols-4 gap-gutter-md"></div>

      <!-- Export Action Footer -->
      <div class="pt-gutter-md border-t border-outline-variant flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
        <div class="flex items-center gap-gutter-sm">
          <span class="font-label text-label-md text-on-surface-variant">Output:</span>
          <div class="inline-flex items-center gap-gutter-xs bg-surface-container-low p-gutter-xs rounded-full border border-outline-variant">
            <button type="button" data-mode="single" class="mode-btn px-gutter-md py-gutter-xs rounded-full bg-accent text-on-accent font-label text-label-sm">Single PDF</button>
            <button type="button" data-mode="separate" class="mode-btn px-gutter-md py-gutter-xs rounded-full text-on-surface-variant font-label text-label-sm hover:text-on-surface">Separate PDFs (ZIP)</button>
          </div>
        </div>

        <button id="extract-cta" type="button" disabled class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-md rounded-md bg-primary text-on-primary font-label text-label-lg hover:bg-primary-container transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 focus-visible:ring-offset-surface disabled:opacity-40 disabled:cursor-not-allowed">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">content_cut</span>
          <span id="extract-cta-label">Extract pages</span>
        </button>
      </div>

    </div>
  </section>
</main>

<script src="https://unpkg.com/pdf-lib@1.17.1/dist/pdf-lib.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
<script src="https://unpkg.com/jszip@3.10.1/dist/jszip.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
  const { formatBytes, downloadBlob, showToast, wireDropzone, updateStepStrip, parsePageRanges } = window.PaperclipPDF;

  if (window.pdfjsLib) {
    pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
  }

  const fileInput = document.getElementById('extract-file-input');
  const dropzone = document.getElementById('extract-dropzone');
  const chooseBtn = document.getElementById('choose-pdf-btn');
  const changeBtn = document.getElementById('change-pdf-btn');
  const workspace = document.getElementById('extract-workspace');
  const loadedNameEl = document.getElementById('loaded-pdf-name');
  const loadedMetaEl = document.getElementById('loaded-pdf-meta');
  const pageGrid = document.getElementById('page-grid');
  const rangeInput = document.getElementById('page-range-input');
  const countPill = document.getElementById('selected-count-pill');
  const extractCta = document.getElementById('extract-cta');
  const extractCtaLabel = document.getElementById('extract-cta-label');

  let currentPdfBytes = null;
  let currentFileName = 'document.pdf';
  let totalPages = 0;
  let selectedPages = new Set();
  let outputMode = 'single';

  chooseBtn.addEventListener('click', () => fileInput.click());
  changeBtn.addEventListener('click', () => fileInput.click());

  fileInput.addEventListener('change', (e) => {
    const file = e.target.files?.[0];
    if (file) loadPdf(file);
    fileInput.value = '';
  });

  wireDropzone(dropzone, (files) => {
    if (files[0]) loadPdf(files[0]);
  });

  async function loadPdf(file) {
    const isPdf = file.type === 'application/pdf' || file.name.toLowerCase().endsWith('.pdf');
    if (!isPdf) {
      showToast('Please choose a valid PDF file.', 'error');
      return;
    }

    try {
      const buffer = await file.arrayBuffer();
      currentPdfBytes = new Uint8Array(buffer);
      currentFileName = file.name;

      const pdfDoc = await PDFLib.PDFDocument.load(currentPdfBytes);
      totalPages = pdfDoc.getPageCount();

      loadedNameEl.textContent = file.name;
      loadedMetaEl.textContent = `${totalPages} ${totalPages === 1 ? 'page' : 'pages'} · ${formatBytes(file.size)}`;

      dropzone.classList.add('hidden');
      workspace.classList.remove('hidden');
      updateStepStrip('extract-steps', 2);

      // Select all pages initially
      selectedPages = new Set(Array.from({ length: totalPages }, (_, i) => i + 1));
      await renderThumbnails(currentPdfBytes);
      syncUI();
      showToast(`Loaded "${file.name}" (${totalPages} pages).`, 'success');
    } catch (err) {
      showToast('Could not open PDF. Make sure it is not password-protected.', 'error');
    }
  }

  async function renderThumbnails(bytes) {
    pageGrid.innerHTML = '';
    const loadingTask = pdfjsLib.getDocument({ data: bytes.slice() });
    const pdf = await loadingTask.promise;

    for (let pageNum = 1; pageNum <= pdf.numPages; pageNum++) {
      const card = document.createElement('div');
      card.setAttribute('role', 'button');
      card.setAttribute('tabindex', '0');
      card.dataset.page = String(pageNum);
      card.className = 'page-card flex flex-col gap-gutter-sm p-gutter-md rounded-lg bg-accent-soft border-2 border-accent cursor-pointer transition-colors duration-state-change';

      card.innerHTML = `
        <div class="flex items-center justify-between">
          <span class="font-mono text-mono-sm text-on-surface font-bold tabular-nums">Page ${String(pageNum).padStart(2, '0')}</span>
          <span class="check-badge inline-flex items-center justify-center w-6 h-6 rounded-full bg-accent text-on-accent">
            <span class="material-symbols-outlined text-body-md">check</span>
          </span>
        </div>
        <div class="aspect-[3/4] rounded-sm bg-surface-container-lowest border border-outline-variant overflow-hidden flex items-center justify-center">
          <canvas class="max-w-full max-h-full object-contain"></canvas>
        </div>
      `;

      const toggle = () => {
        if (selectedPages.has(pageNum)) selectedPages.delete(pageNum);
        else selectedPages.add(pageNum);
        syncUI();
      };

      card.addEventListener('click', toggle);
      card.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          toggle();
        }
      });

      pageGrid.appendChild(card);

      // Render thumbnail asynchronously
      const page = await pdf.getPage(pageNum);
      const viewport = page.getViewport({ scale: 0.45 });
      const canvas = card.querySelector('canvas');
      canvas.width = viewport.width;
      canvas.height = viewport.height;
      await page.render({ canvasContext: canvas.getContext('2d'), viewport }).promise;
    }
  }

  function syncUI(fromInput = false) {
    const cards = Array.from(pageGrid.querySelectorAll('.page-card'));
    cards.forEach((card) => {
      const pageNum = Number(card.dataset.page);
      const isSelected = selectedPages.has(pageNum);
      const badge = card.querySelector('.check-badge');
      if (isSelected) {
        card.classList.remove('bg-surface-container-low', 'border-outline-variant', 'border');
        card.classList.add('bg-accent-soft', 'border-2', 'border-accent');
        badge.classList.remove('bg-surface-container-lowest', 'border', 'border-outline-variant', 'text-transparent');
        badge.classList.add('bg-accent', 'text-on-accent');
      } else {
        card.classList.remove('bg-accent-soft', 'border-2', 'border-accent');
        card.classList.add('bg-surface-container-low', 'border', 'border-outline-variant');
        badge.classList.remove('bg-accent', 'text-on-accent');
        badge.classList.add('bg-surface-container-lowest', 'border', 'border-outline-variant', 'text-transparent');
      }
    });

    const sorted = Array.from(selectedPages).sort((a, b) => a - b);
    if (!fromInput) {
      rangeInput.value = sorted.join(', ');
    }

    const n = sorted.length;
    countPill.textContent = `${n} ${n === 1 ? 'page' : 'pages'} selected`;
    extractCtaLabel.textContent = n > 0 ? `Extract ${n} ${n === 1 ? 'page' : 'pages'}` : 'Extract pages';
    extractCta.disabled = n === 0;
  }

  rangeInput.addEventListener('input', () => {
    const parsed = parsePageRanges(rangeInput.value, totalPages);
    selectedPages = new Set(parsed);
    syncUI(true);
  });

  document.querySelectorAll('.preset-btn').forEach((btn) => {
    btn.addEventListener('click', () => {
      const preset = btn.dataset.preset;
      selectedPages = new Set();
      for (let p = 1; p <= totalPages; p++) {
        if (preset === 'all') selectedPages.add(p);
        else if (preset === 'odd' && p % 2 === 1) selectedPages.add(p);
        else if (preset === 'even' && p % 2 === 0) selectedPages.add(p);
      }
      syncUI();
    });
  });

  document.querySelectorAll('.mode-btn').forEach((btn) => {
    btn.addEventListener('click', () => {
      outputMode = btn.dataset.mode;
      document.querySelectorAll('.mode-btn').forEach((b) => {
        b.classList.remove('bg-accent', 'text-on-accent');
        b.classList.add('text-on-surface-variant');
      });
      btn.classList.add('bg-accent', 'text-on-accent');
      btn.classList.remove('text-on-surface-variant');
    });
  });

  extractCta.addEventListener('click', async () => {
    const sorted = Array.from(selectedPages).sort((a, b) => a - b);
    if (!sorted.length || !currentPdfBytes) return;

    extractCta.disabled = true;
    const prevLabel = extractCtaLabel.textContent;
    extractCtaLabel.textContent = 'Extracting...';

    try {
      const srcDoc = await PDFLib.PDFDocument.load(currentPdfBytes);
      const baseName = currentFileName.replace(/\.pdf$/i, '');

      if (outputMode === 'single' || sorted.length === 1) {
        const outDoc = await PDFLib.PDFDocument.create();
        const indices = sorted.map((p) => p - 1);
        const copied = await outDoc.copyPages(srcDoc, indices);
        copied.forEach((p) => outDoc.addPage(p));
        const outBytes = await outDoc.save();
        const outFile = `${baseName}_extracted.pdf`;
        downloadBlob(new Blob([outBytes], { type: 'application/pdf' }), outFile);
        showToast(`Downloaded "${outFile}".`, 'success');
      } else {
        const zip = new JSZip();
        for (const pageNum of sorted) {
          const singleDoc = await PDFLib.PDFDocument.create();
          const [copied] = await singleDoc.copyPages(srcDoc, [pageNum - 1]);
          singleDoc.addPage(copied);
          const singleBytes = await singleDoc.save();
          zip.file(`${baseName}_page_${String(pageNum).padStart(2, '0')}.pdf`, singleBytes);
        }
        const zipBlob = await zip.generateAsync({ type: 'blob' });
        const zipName = `${baseName}_pages.zip`;
        downloadBlob(zipBlob, zipName);
        showToast(`Downloaded "${zipName}" (${sorted.length} PDFs).`, 'success');
      }

      updateStepStrip('extract-steps', 3);
    } catch (err) {
      showToast('Failed to extract pages.', 'error');
    } finally {
      extractCta.disabled = selectedPages.size === 0;
      extractCtaLabel.textContent = prevLabel;
    }
  });
});
</script>
