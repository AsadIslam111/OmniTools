    <!-- Toast Notification Container -->
    <div id="toast-container" aria-live="polite" class="fixed bottom-gutter-lg right-gutter-lg z-50 flex flex-col gap-gutter-sm max-w-sm w-full pointer-events-none px-gutter-md sm:px-0"></div>

    <!-- Shared Footer -->
    <footer class="border-t border-outline-variant bg-surface-container-low">
      <div class="max-w-6xl mx-auto px-gutter-md md:px-page-margin py-gutter-md flex flex-col sm:flex-row items-center justify-between gap-gutter-sm">
        <p class="font-body text-body-md text-on-surface-variant">
          <?= e(SITE_NAME) ?> · Processed locally in your browser with zero server uploads.
        </p>
        <p class="font-mono text-mono-sm text-on-surface-variant flex items-center gap-gutter-sm">
          <a href="<?= e(tool_url('merge')) ?>" class="hover:text-on-surface transition-colors duration-state-change">merge</a>
          <span aria-hidden="true">·</span>
          <a href="<?= e(tool_url('extract')) ?>" class="hover:text-on-surface transition-colors duration-state-change">extract</a>
          <span aria-hidden="true">·</span>
          <a href="<?= e(tool_url('img2pdf')) ?>" class="hover:text-on-surface transition-colors duration-state-change">img2pdf</a>
        </p>
      </div>
    </footer>

  </div>

  <script src="/assets/js/pdf-tools.js"></script>
</body>
</html>
