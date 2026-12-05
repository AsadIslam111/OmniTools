/**
 * Shared client-side utilities for Paperclip PDF
 */
window.PaperclipPDF = (() => {
  function formatBytes(bytes) {
    if (!Number.isFinite(bytes) || bytes <= 0) return '0 KB';
    if (bytes < 1024 * 1024) {
      return `${Math.max(1, Math.round(bytes / 1024))} KB`;
    }
    return `${(bytes / (1024 * 1024)).toFixed(1)} MB`;
  }

  function sanitizePdfFilename(name, fallback = 'document.pdf') {
    const cleaned = (name || '').trim().replace(/[<>:"/\\|?*\x00-\x1F]/g, '_');
    if (!cleaned) return fallback;
    return cleaned.toLowerCase().endsWith('.pdf') ? cleaned : `${cleaned}.pdf`;
  }

  function downloadBlob(blob, filename) {
    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    link.download = filename;
    document.body.appendChild(link);
    link.click();
    link.remove();
    setTimeout(() => URL.revokeObjectURL(url), 1000);
  }

  function showToast(message, type = 'info') {
    const container = document.getElementById('toast-container');
    if (!container) return;

    const palette =
      type === 'error'
        ? 'bg-error-container text-on-error-container border-error'
        : type === 'success'
          ? 'bg-primary text-on-primary border-primary'
          : 'bg-surface-container-lowest text-on-surface border-outline-variant';

    const icon =
      type === 'error' ? 'error' : type === 'success' ? 'check_circle' : 'info';

    const toast = document.createElement('div');
    toast.className = `pointer-events-auto flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded-lg border shadow-md transition-opacity duration-surface-enter ${palette}`;
    toast.innerHTML = `
      <span class="material-symbols-outlined text-body-lg shrink-0" aria-hidden="true">${icon}</span>
      <span class="font-body text-body-md flex-1"></span>
    `;
    toast.querySelector('span:last-child').textContent = message;
    container.appendChild(toast);

    setTimeout(() => {
      toast.style.opacity = '0';
      setTimeout(() => toast.remove(), 200);
    }, 3600);
  }

  function wireDropzone(dropzoneEl, onFiles) {
    if (!dropzoneEl) return;
    const highlight = (active) => {
      dropzoneEl.classList.toggle('border-accent', active);
      dropzoneEl.classList.toggle('bg-accent-soft', active);
    };

    ['dragenter', 'dragover'].forEach((evt) => {
      dropzoneEl.addEventListener(evt, (e) => {
        e.preventDefault();
        highlight(true);
      });
    });

    ['dragleave', 'drop'].forEach((evt) => {
      dropzoneEl.addEventListener(evt, (e) => {
        e.preventDefault();
        highlight(false);
      });
    });

    dropzoneEl.addEventListener('drop', (e) => {
      const files = Array.from(e.dataTransfer?.files || []);
      if (files.length) onFiles(files);
    });
  }

  function updateStepStrip(stepListId, activeStep) {
    const list = document.getElementById(stepListId);
    if (!list) return;
    const items = Array.from(list.querySelectorAll('li[data-step]'));
    items.forEach((li) => {
      const step = Number(li.dataset.step);
      const checkIcon = li.querySelector('.step-check');
      li.classList.remove('bg-accent', 'text-on-accent', 'text-on-surface-variant');
      if (step < activeStep) {
        li.classList.add('text-on-surface-variant');
        if (checkIcon) checkIcon.classList.remove('hidden');
      } else if (step === activeStep) {
        li.classList.add('bg-accent', 'text-on-accent');
        if (checkIcon) checkIcon.classList.add('hidden');
      } else {
        li.classList.add('text-on-surface-variant');
        if (checkIcon) checkIcon.classList.add('hidden');
      }
    });
  }

  /**
   * Parse range expressions like "1-3, 6, 8-10" into sorted unique 1-based page numbers.
   */
  function parsePageRanges(input, maxPages) {
    const selected = new Set();
    const parts = (input || '').split(',');
    for (const rawPart of parts) {
      const part = rawPart.trim();
      if (!part) continue;
      const rangeMatch = part.match(/^(\d+)\s*[-–]\s*(\d+)$/);
      if (rangeMatch) {
        let start = Number(rangeMatch[1]);
        let end = Number(rangeMatch[2]);
        if (start > end) [start, end] = [end, start];
        for (let p = Math.max(1, start); p <= Math.min(maxPages, end); p++) {
          selected.add(p);
        }
      } else if (/^\d+$/.test(part)) {
        const p = Number(part);
        if (p >= 1 && p <= maxPages) selected.add(p);
      }
    }
    return Array.from(selected).sort((a, b) => a - b);
  }

  return {
    formatBytes,
    sanitizePdfFilename,
    downloadBlob,
    showToast,
    wireDropzone,
    updateStepStrip,
    parsePageRanges,
  };
})();
