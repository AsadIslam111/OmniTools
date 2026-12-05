<?php
/**
 * PDF Merge Tool — merge.yourdomain.com
 */
?>
<main class="flex-1 max-w-5xl w-full mx-auto px-gutter-md md:px-page-margin py-gutter-xl flex flex-col gap-gutter-lg">

  <!-- Title & Step Strip -->
  <section class="flex flex-col lg:flex-row lg:items-end justify-between gap-gutter-md">
    <div class="flex flex-col gap-gutter-xs">
      <h1 class="font-display text-display-lg-mobile md:text-display-lg text-on-surface text-balance">
        Merge PDF files
      </h1>
      <p class="font-body text-body-lg text-on-surface-variant text-pretty max-w-prose">
        Combine multiple PDFs into one tidy document. Drag rows or use arrows to set the exact page order.
      </p>
    </div>
  </section>

  <!-- Main Paper Workbench -->
  <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-gutter-lg md:p-gutter-xl flex flex-col gap-gutter-lg workbench-shadow">

    <!-- Dropzone Strip -->
    <div id="merge-dropzone" class="border-2 border-dashed border-outline-variant bg-surface-container-low hover:border-accent hover:bg-accent-soft transition-colors duration-state-change ease-state-change rounded-xl p-gutter-lg flex flex-col sm:flex-row items-center justify-between gap-gutter-md">
      <div class="flex items-center gap-gutter-md">
        <div class="w-12 h-12 rounded-lg bg-accent text-on-accent flex items-center justify-center shrink-0">
          <span class="material-symbols-outlined text-headline-md" aria-hidden="true">upload_file</span>
        </div>
        <div class="flex flex-col gap-gutter-xs text-center sm:text-left">
          <p class="font-title text-title-md text-on-surface">Drop PDF files here</p>
          <p class="font-body text-body-md text-on-surface-variant">Files stay in your browser—fast, private, up to 100 MB each.</p>
        </div>
      </div>

      <input id="merge-file-input" type="file" accept="application/pdf,.pdf" multiple class="hidden">
      <button id="add-pdfs-btn" type="button" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-md rounded-md bg-accent text-on-accent font-label text-label-lg hover:bg-secondary-container transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary shrink-0">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
        <span>Add PDF files</span>
      </button>
    </div>

    <!-- Queue Header -->
    <div class="flex flex-wrap items-center justify-between gap-gutter-md">
      <div class="flex items-center gap-gutter-sm">
        <h2 class="font-headline text-headline-md text-on-surface">Document order</h2>
        <span id="file-count-pill" class="px-gutter-md py-gutter-xs rounded-full bg-accent-soft text-on-accent-soft font-mono text-mono-sm tabular-nums">
          0 files · 0 pages
        </span>
      </div>

      <div class="flex items-center gap-gutter-xs">
        <button id="reverse-order-btn" type="button" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full bg-surface-container-low border border-outline-variant text-on-surface font-label text-label-md hover:bg-surface-container transition-colors duration-state-change ease-state-change disabled:opacity-40" disabled>
          <span class="material-symbols-outlined text-body-lg" aria-hidden="true">swap_vert</span>
          <span>Reverse order</span>
        </button>
        <button id="clear-queue-btn" type="button" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full bg-surface-container-low border border-outline-variant text-on-surface-variant font-label text-label-md hover:bg-error-container hover:text-on-error-container hover:border-error transition-colors duration-state-change ease-state-change disabled:opacity-40" disabled>
          <span class="material-symbols-outlined text-body-lg" aria-hidden="true">delete_sweep</span>
          <span>Clear</span>
        </button>
      </div>
    </div>

    <!-- Empty Queue State -->
    <div id="merge-empty-state" class="rounded-lg border border-outline-variant bg-surface-container-low p-gutter-xl text-center flex flex-col items-center gap-gutter-sm">
      <span class="material-symbols-outlined text-display-lg text-outline" aria-hidden="true">library_add</span>
      <p class="font-title text-title-md text-on-surface">No PDFs added yet</p>
      <p class="font-body text-body-md text-on-surface-variant max-w-md">
        Select two or more PDF files above to arrange their sequence and combine them into a single file.
      </p>
    </div>

    <!-- Ordered PDF List -->
    <ul id="merge-queue" class="hidden flex flex-col gap-gutter-sm"></ul>

    <!-- Export Action Footer -->
    <div class="pt-gutter-md border-t border-outline-variant flex flex-col md:flex-row md:items-center justify-between gap-gutter-md">
      <div class="flex flex-col sm:flex-row sm:items-center gap-gutter-sm flex-1">
        <label for="output-filename" class="font-label text-label-md text-on-surface-variant shrink-0">Output file</label>
        <input id="output-filename" type="text" value="Merged_Document.pdf" class="w-full max-w-sm rounded-md border border-outline-variant bg-surface-container-low px-gutter-md py-gutter-sm font-mono text-mono-md text-on-surface focus:border-primary focus:ring-2 focus:ring-accent focus:outline-none">
      </div>

      <div class="flex items-center justify-between md:justify-end gap-gutter-md">
        <span id="total-summary" class="font-mono text-mono-sm text-on-surface-variant tabular-nums">0 pages · 0 KB</span>
        <button id="merge-cta" type="button" disabled class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-md rounded-md bg-primary text-on-primary font-label text-label-lg hover:bg-primary-container transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 focus-visible:ring-offset-surface disabled:opacity-40 disabled:cursor-not-allowed">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">call_merge</span>
          <span id="merge-cta-label">Merge PDFs</span>
        </button>
      </div>
    </div>

  </section>
</main>

<script src="https://unpkg.com/pdf-lib@1.17.1/dist/pdf-lib.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
  const { formatBytes, sanitizePdfFilename, downloadBlob, showToast, wireDropzone, updateStepStrip } = window.PaperclipPDF;

  const fileInput = document.getElementById('merge-file-input');
  const addBtn = document.getElementById('add-pdfs-btn');
  const dropzone = document.getElementById('merge-dropzone');
  const queueList = document.getElementById('merge-queue');
  const emptyState = document.getElementById('merge-empty-state');
  const countPill = document.getElementById('file-count-pill');
  const totalSummary = document.getElementById('total-summary');
  const reverseBtn = document.getElementById('reverse-order-btn');
  const clearBtn = document.getElementById('clear-queue-btn');
  const mergeCta = document.getElementById('merge-cta');
  const mergeCtaLabel = document.getElementById('merge-cta-label');
  const outputFilenameInput = document.getElementById('output-filename');

  /** @type {Array<{id: string, name: string, size: number, pages: number, bytes: Uint8Array}>} */
  let pdfItems = [];
  let dragSourceId = null;

  addBtn.addEventListener('click', () => fileInput.click());
  fileInput.addEventListener('change', (e) => {
    const files = Array.from(e.target.files || []);
    if (files.length) handleFiles(files);
    fileInput.value = '';
  });

  wireDropzone(dropzone, handleFiles);

  async function handleFiles(files) {
    let added = 0;
    for (const file of files) {
      const isPdf = file.type === 'application/pdf' || file.name.toLowerCase().endsWith('.pdf');
      if (!isPdf) {
        showToast(`Skipped "${file.name}" (not a PDF).`, 'error');
        continue;
      }
      try {
        const buffer = await file.arrayBuffer();
        const bytes = new Uint8Array(buffer);
        const doc = await PDFLib.PDFDocument.load(bytes, { ignoreEncryption: false });
        pdfItems.push({
          id: `${Date.now()}-${Math.random().toString(36).slice(2, 8)}`,
          name: file.name,
          size: file.size,
          pages: doc.getPageCount(),
          bytes,
        });
        added++;
      } catch (err) {
        showToast(`Could not read "${file.name}" (encrypted or invalid PDF).`, 'error');
      }
    }
    if (added > 0) {
      showToast(`Added ${added} ${added === 1 ? 'PDF' : 'PDFs'}.`, 'success');
      renderQueue();
    }
  }

  function renderQueue() {
    queueList.innerHTML = '';
    const hasItems = pdfItems.length > 0;
    emptyState.classList.toggle('hidden', hasItems);
    queueList.classList.toggle('hidden', !hasItems);

    let totalPages = 0;
    let totalBytes = 0;

    pdfItems.forEach((item, idx) => {
      totalPages += item.pages;
      totalBytes += item.size;

      const li = document.createElement('li');
      li.draggable = true;
      li.dataset.id = item.id;
      li.className = 'merge-row flex items-center justify-between gap-gutter-md p-gutter-md rounded-lg bg-surface-container-low border border-outline-variant hover:border-primary transition-colors duration-state-change ease-state-change';

      li.innerHTML = `
        <div class="flex items-center gap-gutter-md min-w-0">
          <span class="material-symbols-outlined text-on-surface-variant cursor-grab shrink-0" aria-hidden="true">drag_indicator</span>
          <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-accent text-on-accent font-mono text-mono-sm font-bold shrink-0 tabular-nums">${String(idx + 1).padStart(2, '0')}</span>
          <div class="w-10 h-12 rounded-sm bg-surface-container-lowest border border-outline-variant flex items-center justify-center shrink-0">
            <span class="font-mono text-mono-sm text-secondary font-bold">PDF</span>
          </div>
          <div class="min-w-0">
            <p class="font-title text-title-md text-on-surface truncate file-name"></p>
            <p class="font-mono text-mono-sm text-on-surface-variant tabular-nums">${item.pages} ${item.pages === 1 ? 'page' : 'pages'} · ${formatBytes(item.size)}</p>
          </div>
        </div>
        <div class="flex items-center gap-gutter-xs shrink-0">
          <button type="button" data-action="up" aria-label="Move up" ${idx === 0 ? 'disabled' : ''} class="inline-flex items-center justify-center w-9 h-9 rounded-md text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-colors duration-state-change disabled:opacity-30">
            <span class="material-symbols-outlined text-title-md">arrow_upward</span>
          </button>
          <button type="button" data-action="down" aria-label="Move down" ${idx === pdfItems.length - 1 ? 'disabled' : ''} class="inline-flex items-center justify-center w-9 h-9 rounded-md text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-colors duration-state-change disabled:opacity-30">
            <span class="material-symbols-outlined text-title-md">arrow_downward</span>
          </button>
          <button type="button" data-action="remove" aria-label="Remove file" class="inline-flex items-center justify-center w-9 h-9 rounded-md text-on-surface-variant hover:bg-error-container hover:text-on-error-container transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-md">close</span>
          </button>
        </div>
      `;

      li.querySelector('.file-name').textContent = item.name;

      li.querySelector('[data-action="up"]').addEventListener('click', () => moveItem(idx, -1));
      li.querySelector('[data-action="down"]').addEventListener('click', () => moveItem(idx, 1));
      li.querySelector('[data-action="remove"]').addEventListener('click', () => {
        pdfItems.splice(idx, 1);
        renderQueue();
      });

      // Drag-and-drop reordering
      li.addEventListener('dragstart', () => {
        dragSourceId = item.id;
        li.classList.add('opacity-50');
      });
      li.addEventListener('dragend', () => {
        dragSourceId = null;
        li.classList.remove('opacity-50');
      });
      li.addEventListener('dragover', (e) => {
        e.preventDefault();
        li.classList.add('border-accent');
      });
      li.addEventListener('dragleave', () => {
        li.classList.remove('border-accent');
      });
      li.addEventListener('drop', (e) => {
        e.preventDefault();
        li.classList.remove('border-accent');
        if (!dragSourceId || dragSourceId === item.id) return;
        const fromIdx = pdfItems.findIndex((p) => p.id === dragSourceId);
        const toIdx = pdfItems.findIndex((p) => p.id === item.id);
        if (fromIdx === -1 || toIdx === -1) return;
        const [moved] = pdfItems.splice(fromIdx, 1);
        pdfItems.splice(toIdx, 0, moved);
        renderQueue();
      });

      queueList.appendChild(li);
    });

    const count = pdfItems.length;
    countPill.textContent = `${count} ${count === 1 ? 'file' : 'files'} · ${totalPages} ${totalPages === 1 ? 'page' : 'pages'}`;
    totalSummary.textContent = `${totalPages} ${totalPages === 1 ? 'page' : 'pages'} · ${formatBytes(totalBytes)}`;
    mergeCtaLabel.textContent = count > 0 ? `Merge ${count} ${count === 1 ? 'PDF' : 'PDFs'}` : 'Merge PDFs';

    reverseBtn.disabled = count < 2;
    clearBtn.disabled = count === 0;
    mergeCta.disabled = count === 0;

    updateStepStrip('merge-steps', count > 0 ? 2 : 1);
  }

  function moveItem(index, delta) {
    const target = index + delta;
    if (target < 0 || target >= pdfItems.length) return;
    [pdfItems[index], pdfItems[target]] = [pdfItems[target], pdfItems[index]];
    renderQueue();
  }

  reverseBtn.addEventListener('click', () => {
    pdfItems.reverse();
    renderQueue();
  });

  clearBtn.addEventListener('click', () => {
    pdfItems = [];
    renderQueue();
  });

  mergeCta.addEventListener('click', async () => {
    if (!pdfItems.length) return;
    mergeCta.disabled = true;
    const originalText = mergeCtaLabel.textContent;
    mergeCtaLabel.textContent = 'Merging...';

    try {
      const mergedPdf = await PDFLib.PDFDocument.create();
      for (const item of pdfItems) {
        const srcDoc = await PDFLib.PDFDocument.load(item.bytes);
        const copiedPages = await mergedPdf.copyPages(srcDoc, srcDoc.getPageIndices());
        copiedPages.forEach((page) => mergedPdf.addPage(page));
      }

      const mergedBytes = await mergedPdf.save();
      const outName = sanitizePdfFilename(outputFilenameInput.value, 'Merged_Document.pdf');
      const blob = new Blob([mergedBytes], { type: 'application/pdf' });
      downloadBlob(blob, outName);

      updateStepStrip('merge-steps', 3);
      showToast(`Downloaded "${outName}" (${formatBytes(blob.size)}).`, 'success');
    } catch (err) {
      showToast('Failed to merge PDFs. One of the files may be corrupted.', 'error');
    } finally {
      mergeCta.disabled = pdfItems.length === 0;
      mergeCtaLabel.textContent = originalText;
    }
  });
});
</script>
