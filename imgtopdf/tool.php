<?php
/**
 * Image to PDF Tool — img2pdf.yourdomain.com
 */
?>
<main class="flex-1 max-w-6xl w-full mx-auto px-gutter-md md:px-page-margin py-gutter-xl flex flex-col gap-gutter-lg">

  <!-- Title & Step Strip -->
  <section class="flex flex-col lg:flex-row lg:items-end justify-between gap-gutter-md">
    <div class="flex flex-col gap-gutter-xs">
      <h1 class="font-display text-display-lg-mobile md:text-display-lg text-on-surface text-balance">
        Convert images to PDF
      </h1>
      <p class="font-body text-body-lg text-on-surface-variant text-pretty max-w-prose">
        Turn JPG, PNG, or WebP scans into a crisp, properly sized PDF with custom margins.
      </p>
    </div>
  </section>

  <!-- Two-Column Workbench -->
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">

    <!-- Left: Image Queue & Dropzone -->
    <section class="lg:col-span-8 bg-surface-container-lowest border border-outline-variant rounded-xl p-gutter-lg flex flex-col gap-gutter-lg workbench-shadow">
      <div id="img-dropzone" class="border-2 border-dashed border-outline-variant bg-surface-container-low hover:border-accent hover:bg-accent-soft transition-colors duration-state-change rounded-xl p-gutter-md flex flex-col sm:flex-row items-center justify-between gap-gutter-md">
        <div class="flex items-center gap-gutter-md">
          <div class="w-11 h-11 rounded-lg bg-accent text-on-accent flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">add_photo_alternate</span>
          </div>
          <div>
            <p class="font-title text-title-md text-on-surface">Drop JPG, PNG, or WebP files</p>
            <p class="font-body text-body-md text-on-surface-variant">Each image becomes one page in the final PDF.</p>
          </div>
        </div>
        <input id="img-file-input" type="file" accept="image/jpeg,image/png,image/webp,.jpg,.jpeg,.png,.webp" multiple class="hidden">
        <button id="add-imgs-btn" type="button" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-gutter-sm rounded-md bg-accent text-on-accent font-label text-label-md hover:bg-secondary-container transition-colors duration-state-change shrink-0">
          <span class="material-symbols-outlined text-body-lg" aria-hidden="true">add</span>
          <span>Add images</span>
        </button>
      </div>

      <div class="flex items-center justify-between gap-gutter-sm">
        <div class="flex items-center gap-gutter-sm">
          <h2 class="font-headline text-headline-md text-on-surface">Image sequence</h2>
          <span id="img-count-pill" class="px-gutter-md py-gutter-xs rounded-full bg-accent-soft text-on-accent-soft font-mono text-mono-sm tabular-nums">0 images</span>
        </div>
        <button id="clear-imgs-btn" type="button" disabled class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full bg-surface-container-low border border-outline-variant text-on-surface-variant font-label text-label-sm hover:bg-error-container hover:text-on-error-container hover:border-error transition-colors duration-state-change disabled:opacity-40">
          <span class="material-symbols-outlined text-body-md" aria-hidden="true">delete_sweep</span>
          <span>Clear</span>
        </button>
      </div>

      <!-- Empty State -->
      <div id="img-empty-state" class="rounded-lg border border-outline-variant bg-surface-container-low p-gutter-xl text-center flex flex-col items-center gap-gutter-sm">
        <span class="material-symbols-outlined text-display-lg text-outline" aria-hidden="true">photo_library</span>
        <p class="font-title text-title-md text-on-surface">No images queued yet</p>
        <p class="font-body text-body-md text-on-surface-variant max-w-md">
          Add JPG, PNG, or WebP images above to reorder, rotate, and export them into a single PDF.
        </p>
      </div>

      <!-- 2-Column Image Cards Grid -->
      <div id="image-grid" class="hidden grid grid-cols-1 sm:grid-cols-2 gap-gutter-md"></div>
    </section>

    <!-- Right: Page Setup & Export -->
    <aside class="lg:col-span-4 bg-surface-container-lowest border border-outline-variant rounded-xl p-gutter-lg flex flex-col gap-gutter-lg workbench-shadow">
      <div class="flex items-center justify-between">
        <h2 class="font-headline text-headline-md text-on-surface">Page setup</h2>
        <span id="setup-summary-label" class="font-mono text-mono-sm text-on-surface-variant">A4 · Portrait</span>
      </div>

      <!-- Live Page Ratio Preview -->
      <div class="bg-surface-container-low border border-outline-variant rounded-lg p-gutter-lg flex items-center justify-center min-h-[196px]">
        <div id="paper-preview" class="w-28 h-40 bg-surface-container-lowest border border-outline-variant rounded-sm p-gutter-md flex items-center justify-center shadow-sm transition-all duration-state-change">
          <div class="w-full h-full rounded-sm bg-accent-soft border border-accent flex items-center justify-center">
            <span class="material-symbols-outlined text-headline-md text-secondary" aria-hidden="true">image</span>
          </div>
        </div>
      </div>

      <!-- Paper Size -->
      <div class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-md text-on-surface-variant">Paper size</span>
        <div class="grid grid-cols-3 gap-gutter-xs">
          <button type="button" data-group="size" data-value="a4" class="setup-chip size-chip px-gutter-sm py-gutter-xs rounded-md bg-accent text-on-accent font-label text-label-sm border border-accent">A4</button>
          <button type="button" data-group="size" data-value="letter" class="setup-chip size-chip px-gutter-sm py-gutter-xs rounded-md bg-surface-container-low text-on-surface font-label text-label-sm border border-outline-variant hover:border-primary">Letter</button>
          <button type="button" data-group="size" data-value="fit" class="setup-chip size-chip px-gutter-sm py-gutter-xs rounded-md bg-surface-container-low text-on-surface font-label text-label-sm border border-outline-variant hover:border-primary">Fit</button>
        </div>
      </div>

      <!-- Orientation -->
      <div class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-md text-on-surface-variant">Orientation</span>
        <div class="grid grid-cols-2 gap-gutter-xs">
          <button type="button" data-group="orient" data-value="portrait" class="setup-chip orient-chip px-gutter-sm py-gutter-xs rounded-md bg-accent text-on-accent font-label text-label-sm border border-accent">Portrait</button>
          <button type="button" data-group="orient" data-value="landscape" class="setup-chip orient-chip px-gutter-sm py-gutter-xs rounded-md bg-surface-container-low text-on-surface font-label text-label-sm border border-outline-variant hover:border-primary">Landscape</button>
        </div>
      </div>

      <!-- Margins -->
      <div class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-md text-on-surface-variant">Margins</span>
        <div class="grid grid-cols-3 gap-gutter-xs">
          <button type="button" data-group="margin" data-value="none" class="setup-chip margin-chip px-gutter-sm py-gutter-xs rounded-md bg-surface-container-low text-on-surface font-label text-label-sm border border-outline-variant hover:border-primary">None</button>
          <button type="button" data-group="margin" data-value="small" class="setup-chip margin-chip px-gutter-sm py-gutter-xs rounded-md bg-accent text-on-accent font-label text-label-sm border border-accent">Small</button>
          <button type="button" data-group="margin" data-value="wide" class="setup-chip margin-chip px-gutter-sm py-gutter-xs rounded-md bg-surface-container-low text-on-surface font-label text-label-sm border border-outline-variant hover:border-primary">Wide</button>
        </div>
      </div>

      <!-- Output Filename -->
      <div class="flex flex-col gap-gutter-xs">
        <label for="img-output-filename" class="font-label text-label-md text-on-surface-variant">Output file</label>
        <input id="img-output-filename" type="text" value="Paperclip_Images.pdf" class="w-full rounded-md border border-outline-variant bg-surface-container-low px-gutter-md py-gutter-sm font-mono text-mono-md text-on-surface focus:border-primary focus:ring-2 focus:ring-accent focus:outline-none">
      </div>

      <!-- Primary Convert CTA -->
      <button id="convert-cta" type="button" disabled class="w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-md rounded-md bg-primary text-on-primary font-label text-label-lg hover:bg-primary-container transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 focus-visible:ring-offset-surface disabled:opacity-40 disabled:cursor-not-allowed">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">picture_as_pdf</span>
        <span id="convert-cta-label">Convert images to PDF</span>
      </button>
    </aside>

  </div>
</main>

<script src="https://unpkg.com/pdf-lib@1.17.1/dist/pdf-lib.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
  const { formatBytes, sanitizePdfFilename, downloadBlob, showToast, wireDropzone, updateStepStrip } = window.PaperclipPDF;

  const fileInput = document.getElementById('img-file-input');
  const addBtn = document.getElementById('add-imgs-btn');
  const clearBtn = document.getElementById('clear-imgs-btn');
  const dropzone = document.getElementById('img-dropzone');
  const imageGrid = document.getElementById('image-grid');
  const emptyState = document.getElementById('img-empty-state');
  const countPill = document.getElementById('img-count-pill');
  const paperPreview = document.getElementById('paper-preview');
  const setupSummaryLabel = document.getElementById('setup-summary-label');
  const outputFilenameInput = document.getElementById('img-output-filename');
  const convertCta = document.getElementById('convert-cta');
  const convertCtaLabel = document.getElementById('convert-cta-label');

  /** @type {Array<{id: string, name: string, size: number, dataUrl: string, rotation: number}>} */
  let imageItems = [];
  const setup = {
    size: 'a4',
    orient: 'portrait',
    margin: 'small',
  };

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
      const isImg = /^image\/(jpeg|png|webp)$/i.test(file.type) || /\.(jpe?g|png|webp)$/i.test(file.name);
      if (!isImg) {
        showToast(`Skipped "${file.name}" (use JPG, PNG, or WebP).`, 'error');
        continue;
      }
      const dataUrl = await readAsDataUrl(file);
      imageItems.push({
        id: `${Date.now()}-${Math.random().toString(36).slice(2, 8)}`,
        name: file.name,
        size: file.size,
        dataUrl,
        rotation: 0,
      });
      added++;
    }
    if (added > 0) {
      showToast(`Added ${added} ${added === 1 ? 'image' : 'images'}.`, 'success');
      renderGrid();
    }
  }

  function readAsDataUrl(file) {
    return new Promise((resolve, reject) => {
      const reader = new FileReader();
      reader.onload = () => resolve(reader.result);
      reader.onerror = reject;
      reader.readAsDataURL(file);
    });
  }

  function renderGrid() {
    imageGrid.innerHTML = '';
    const hasItems = imageItems.length > 0;
    emptyState.classList.toggle('hidden', hasItems);
    imageGrid.classList.toggle('hidden', !hasItems);

    imageItems.forEach((item, idx) => {
      const card = document.createElement('article');
      card.className = 'img-card flex flex-col gap-gutter-sm p-gutter-md rounded-lg bg-surface-container-low border border-outline-variant';

      card.innerHTML = `
        <div class="flex items-center justify-between gap-gutter-sm">
          <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-accent text-on-accent font-mono text-mono-sm font-bold tabular-nums">${String(idx + 1).padStart(2, '0')}</span>
          <div class="flex items-center gap-gutter-xs">
            <button type="button" data-action="left" aria-label="Move earlier" ${idx === 0 ? 'disabled' : ''} class="w-8 h-8 rounded-md inline-flex items-center justify-center text-on-surface-variant hover:bg-surface-container hover:text-on-surface disabled:opacity-30">
              <span class="material-symbols-outlined text-body-lg">arrow_back</span>
            </button>
            <button type="button" data-action="right" aria-label="Move later" ${idx === imageItems.length - 1 ? 'disabled' : ''} class="w-8 h-8 rounded-md inline-flex items-center justify-center text-on-surface-variant hover:bg-surface-container hover:text-on-surface disabled:opacity-30">
              <span class="material-symbols-outlined text-body-lg">arrow_forward</span>
            </button>
            <button type="button" data-action="rotate" aria-label="Rotate image" class="w-8 h-8 rounded-md inline-flex items-center justify-center text-on-surface-variant hover:bg-surface-container hover:text-on-surface">
              <span class="material-symbols-outlined text-body-lg">rotate_right</span>
            </button>
            <button type="button" data-action="remove" aria-label="Remove image" class="w-8 h-8 rounded-md inline-flex items-center justify-center text-on-surface-variant hover:bg-error-container hover:text-on-error-container">
              <span class="material-symbols-outlined text-body-lg">close</span>
            </button>
          </div>
        </div>
        <div class="aspect-[4/3] rounded-sm bg-surface-container-lowest border border-outline-variant p-gutter-sm flex items-center justify-center overflow-hidden">
          <img alt="" class="max-w-full max-h-full object-contain transition-transform duration-state-change" />
        </div>
        <div class="flex items-center justify-between gap-gutter-sm">
          <p class="font-label text-label-md text-on-surface truncate img-name"></p>
          <span class="font-mono text-mono-sm text-on-surface-variant shrink-0 tabular-nums">${formatBytes(item.size)}</span>
        </div>
      `;

      const imgEl = card.querySelector('img');
      imgEl.src = item.dataUrl;
      imgEl.alt = item.name;
      imgEl.style.transform = `rotate(${item.rotation}deg)`;
      card.querySelector('.img-name').textContent = item.name;

      card.querySelector('[data-action="left"]').addEventListener('click', () => {
        if (idx > 0) {
          [imageItems[idx - 1], imageItems[idx]] = [imageItems[idx], imageItems[idx - 1]];
          renderGrid();
        }
      });
      card.querySelector('[data-action="right"]').addEventListener('click', () => {
        if (idx < imageItems.length - 1) {
          [imageItems[idx + 1], imageItems[idx]] = [imageItems[idx], imageItems[idx + 1]];
          renderGrid();
        }
      });
      card.querySelector('[data-action="rotate"]').addEventListener('click', () => {
        item.rotation = (item.rotation + 90) % 360;
        imgEl.style.transform = `rotate(${item.rotation}deg)`;
      });
      card.querySelector('[data-action="remove"]').addEventListener('click', () => {
        imageItems.splice(idx, 1);
        renderGrid();
      });

      imageGrid.appendChild(card);
    });

    const n = imageItems.length;
    countPill.textContent = `${n} ${n === 1 ? 'image' : 'images'}`;
    convertCtaLabel.textContent = n > 0 ? `Convert ${n} ${n === 1 ? 'image' : 'images'} to PDF` : 'Convert images to PDF';
    clearBtn.disabled = n === 0;
    convertCta.disabled = n === 0;
    updateStepStrip('img2pdf-steps', n > 0 ? 2 : 1);
  }

  clearBtn.addEventListener('click', () => {
    imageItems = [];
    renderGrid();
  });

  document.querySelectorAll('.setup-chip').forEach((btn) => {
    btn.addEventListener('click', () => {
      const group = btn.dataset.group;
      setup[group] = btn.dataset.value;

      document.querySelectorAll(`.${group}-chip`).forEach((el) => {
        el.classList.remove('bg-accent', 'text-on-accent', 'border-accent');
        el.classList.add('bg-surface-container-low', 'text-on-surface', 'border-outline-variant');
      });
      btn.classList.remove('bg-surface-container-low', 'text-on-surface', 'border-outline-variant');
      btn.classList.add('bg-accent', 'text-on-accent', 'border-accent');

      syncSetupPreview();
    });
  });

  function syncSetupPreview() {
    paperPreview.classList.remove('w-28', 'h-40', 'w-40', 'h-28', 'p-0', 'p-gutter-md', 'p-gutter-lg');
    if (setup.orient === 'landscape' && setup.size !== 'fit') {
      paperPreview.classList.add('w-40', 'h-28');
    } else {
      paperPreview.classList.add('w-28', 'h-40');
    }

    if (setup.margin === 'none') paperPreview.classList.add('p-0');
    else if (setup.margin === 'wide') paperPreview.classList.add('p-gutter-lg');
    else paperPreview.classList.add('p-gutter-md');

    const sizeLabel = setup.size === 'a4' ? 'A4' : setup.size === 'letter' ? 'Letter' : 'Fit';
    const orientLabel = setup.size === 'fit' ? 'Auto' : (setup.orient === 'landscape' ? 'Landscape' : 'Portrait');
    setupSummaryLabel.textContent = `${sizeLabel} · ${orientLabel}`;
  }

  /**
   * Draw the image onto a canvas (handling rotation and WebP->PNG/JPEG conversion)
   * and return { bytes, format, width, height }.
   */
  function renderNormalizedImage(dataUrl, rotationDeg) {
    return new Promise((resolve, reject) => {
      const img = new Image();
      img.onload = () => {
        const swap = rotationDeg === 90 || rotationDeg === 270;
        const w = swap ? img.height : img.width;
        const h = swap ? img.width : img.height;

        const canvas = document.createElement('canvas');
        canvas.width = w;
        canvas.height = h;
        const ctx = canvas.getContext('2d');
        ctx.translate(w / 2, h / 2);
        ctx.rotate((rotationDeg * Math.PI) / 180);
        ctx.drawImage(img, -img.width / 2, -img.height / 2);

        const isJpeg = dataUrl.startsWith('data:image/jpeg') || dataUrl.startsWith('data:image/jpg');
        const mime = isJpeg ? 'image/jpeg' : 'image/png';
        canvas.toBlob((blob) => {
          if (!blob) return reject(new Error('Canvas export failed'));
          blob.arrayBuffer().then((buf) => {
            resolve({ bytes: new Uint8Array(buf), format: isJpeg ? 'jpg' : 'png', width: w, height: h });
          });
        }, mime, 0.92);
      };
      img.onerror = reject;
      img.src = dataUrl;
    });
  }

  convertCta.addEventListener('click', async () => {
    if (!imageItems.length) return;
    convertCta.disabled = true;
    const prevLabel = convertCtaLabel.textContent;
    convertCtaLabel.textContent = 'Creating PDF...';

    try {
      const pdfDoc = await PDFLib.PDFDocument.create();
      const marginMap = { none: 0, small: 24, wide: 56 };
      const margin = marginMap[setup.margin] ?? 24;

      // PDF points (72 dpi)
      const paperSizes = {
        a4: [595.28, 841.89],
        letter: [612, 792],
      };

      for (const item of imageItems) {
        const norm = await renderNormalizedImage(item.dataUrl, item.rotation);
        const embedded = norm.format === 'jpg'
          ? await pdfDoc.embedJpg(norm.bytes)
          : await pdfDoc.embedPng(norm.bytes);

        let pageW;
        let pageH;
        if (setup.size === 'fit') {
          pageW = norm.width + margin * 2;
          pageH = norm.height + margin * 2;
        } else {
          const [baseW, baseH] = paperSizes[setup.size] || paperSizes.a4;
          if (setup.orient === 'landscape') {
            pageW = baseH;
            pageH = baseW;
          } else {
            pageW = baseW;
            pageH = baseH;
          }
        }

        const page = pdfDoc.addPage([pageW, pageH]);
        const maxW = Math.max(10, pageW - margin * 2);
        const maxH = Math.max(10, pageH - margin * 2);
        const scale = Math.min(maxW / norm.width, maxH / norm.height);
        const drawW = norm.width * scale;
        const drawH = norm.height * scale;

        page.drawImage(embedded, {
          x: (pageW - drawW) / 2,
          y: (pageH - drawH) / 2,
          width: drawW,
          height: drawH,
        });
      }

      const pdfBytes = await pdfDoc.save();
      const outName = sanitizePdfFilename(outputFilenameInput.value, 'Paperclip_Images.pdf');
      const blob = new Blob([pdfBytes], { type: 'application/pdf' });
      downloadBlob(blob, outName);

      updateStepStrip('img2pdf-steps', 3);
      showToast(`Downloaded "${outName}" (${formatBytes(blob.size)}).`, 'success');
    } catch (err) {
      showToast('Could not build PDF from images.', 'error');
    } finally {
      convertCta.disabled = imageItems.length === 0;
      convertCtaLabel.textContent = prevLabel;
    }
  });
});
</script>
