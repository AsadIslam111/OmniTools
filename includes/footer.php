    <!-- Toast Notification Container -->
    <div id="toast-container" aria-live="polite" class="fixed bottom-gutter-lg right-gutter-lg z-50 flex flex-col gap-gutter-sm max-w-sm w-full pointer-events-none px-gutter-md sm:px-0"></div>

    <?php
    $viewsFile = dirname(__DIR__) . '/storage/views.txt';
    $viewCount = 1;
    $fp = @fopen($viewsFile, 'c+');
    if ($fp && flock($fp, LOCK_EX)) {
        $raw = stream_get_contents($fp);
        $current = is_numeric(trim($raw)) ? (int) trim($raw) : 0;
        $viewCount = $current + 1;
        ftruncate($fp, 0);
        rewind($fp);
        fwrite($fp, (string) $viewCount);
        fflush($fp);
        flock($fp, LOCK_UN);
        fclose($fp);
    } elseif ($fp) {
        fclose($fp);
    }
    ?>
    <!-- Shared Footer -->
    <footer class="border-t border-outline-variant bg-surface-container-low">
      <div class="max-w-6xl mx-auto px-gutter-md md:px-page-margin py-gutter-md flex flex-col sm:flex-row items-center justify-between gap-gutter-sm">
        <div class="font-body text-body-md text-on-surface-variant flex items-center gap-gutter-sm">
          <span>Powered by</span>
          <a href="https://www.omni2do.com/" target="_blank" rel="noopener noreferrer" class="inline-flex items-center hover:opacity-85 transition-opacity duration-state-change">
            <img src="/assets/omni2do-logo.png" alt="OMNI2DO Software Solution" class="h-6 w-auto">
          </a>
        </div>
        <div class="font-mono text-mono-sm text-on-surface-variant flex flex-wrap items-center gap-gutter-sm">
          <span>Views: <?= number_format($viewCount) ?></span>
          <span aria-hidden="true">·</span>
          <a href="<?= e(tool_url('merge')) ?>" class="hover:text-on-surface transition-colors duration-state-change">merge</a>
          <span aria-hidden="true">·</span>
          <a href="<?= e(tool_url('extract')) ?>" class="hover:text-on-surface transition-colors duration-state-change">extract</a>
          <span aria-hidden="true">·</span>
          <a href="<?= e(tool_url('img2pdf')) ?>" class="hover:text-on-surface transition-colors duration-state-change">img2pdf</a>
        </div>
      </div>
    </footer>

  </div>

  <script src="/assets/js/pdf-tools.js"></script>
</body>
</html>
