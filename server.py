"""Local HTML preview server for the Paperclip PDF PHP site (no PHP required)."""

from http.server import HTTPServer, SimpleHTTPRequestHandler
from html import escape
from pathlib import Path
import re
from urllib.parse import parse_qs, urlparse

ROOT = Path(__file__).resolve().parent
HOST = "127.0.0.1"
PORT = 8080

TOOL_META = {
    "home": {
        "title": "All PDF Tools",
        "description": "Fast, private browser PDF tools—Merge, Extract, and Image to PDF—each on its own subdomain.",
    },
    "merge": {
        "title": "PDF Merge",
        "description": "Combine multiple PDFs into one tidy document in your browser.",
    },
    "extract": {
        "title": "PDF Extract",
        "description": "Select pages visually or by range to extract a clean subset from any PDF.",
    },
    "img2pdf": {
        "title": "Image to PDF",
        "description": "Convert JPG, PNG, or WebP images into a properly sized PDF with custom margins.",
    },
}

NAV_ITEMS = [
    ("merge", "Merge", "call_merge"),
    ("extract", "Extract", "content_cut"),
    ("img2pdf", "Image to PDF", "image"),
]


def detect_tool(host_header: str, path: str, query: str) -> str:
    host = host_header.split(":")[0].lower()
    for tool in ("merge", "extract", "img2pdf"):
        if host.startswith(f"{tool}."):
            return tool
    qs = parse_qs(query)
    if "tool" in qs and qs["tool"][0].lower() in TOOL_META:
        return qs["tool"][0].lower()
    seg = path.strip("/").lower()
    if seg in TOOL_META and seg != "home":
        return seg
    return "home"


def build_urls(host_header: str) -> tuple[str, dict[str, str], str]:
    port_suffix = f":{PORT}"
    host_no_port = host_header.split(":")[0].lower()
    base = host_no_port
    for prefix in ("merge.", "extract.", "img2pdf.", "www."):
        if base.startswith(prefix):
            base = base[len(prefix):]
            break

    is_ip = bool(re.fullmatch(r"\d+\.\d+\.\d+\.\d+", base))
    if is_ip:
        home_url = f"http://{base}{port_suffix}/"
        urls = {t: f"http://{base}{port_suffix}/?tool={t}" for t in ("merge", "extract", "img2pdf")}
    else:
        home_url = f"http://{base}{port_suffix}/"
        urls = {t: f"http://{t}.{base}{port_suffix}/" for t in ("merge", "extract", "img2pdf")}
    return home_url, urls, base


def render_head_from_php(title: str, description: str) -> str:
    raw = (ROOT / "includes" / "header.php").read_text(encoding="utf-8")
    m = re.search(r"<!DOCTYPE html>[\s\S]*?</head>", raw)
    head = m.group(0) if m else ""
    head = head.replace("<?= e($pageTitle) ?>", escape(title))
    head = head.replace("<?= e(SITE_NAME) ?>", "Paperclip PDF")
    head = head.replace("<?= e($pageDescription) ?>", escape(description))
    return head


def render_page(tool: str, host_header: str) -> bytes:
    meta = TOOL_META[tool]
    home_url, urls, base = build_urls(host_header)
    subdomain_label = base if tool == "home" else f"{tool}.{base}"

    head_html = render_head_from_php(meta["title"], meta["description"])

    nav_links = []
    for key, label, icon in NAV_ITEMS:
        is_current = tool == key
        aria = ' aria-current="page"' if is_current else ""
        cls = (
            "bg-accent text-on-accent"
            if is_current
            else "text-on-surface-variant hover:text-on-surface hover:bg-surface-container"
        )
        nav_links.append(
            f'<a href="{escape(urls[key])}"{aria} '
            f'class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full '
            f'font-label text-label-md transition-colors duration-state-change ease-state-change {cls}">'
            f'<span class="material-symbols-outlined text-body-lg" aria-hidden="true">{icon}</span>'
            f"<span>{escape(label)}</span></a>"
        )

    header_html = f"""<body class="bg-surface text-on-surface font-body antialiased">
  <div class="min-h-screen flex flex-col">
    <header class="border-b border-outline-variant bg-surface-container-lowest">
      <div class="max-w-6xl mx-auto px-gutter-md md:px-page-margin py-gutter-md flex flex-wrap items-center justify-between gap-gutter-md">
        <a href="{escape(home_url)}" class="inline-flex items-center gap-gutter-sm group">
          <span class="inline-flex items-center justify-center w-9 h-9 rounded-md bg-accent text-on-accent group-hover:bg-secondary-container transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">description</span>
          </span>
          <span class="font-display text-title-md text-on-surface">Paperclip PDF</span>
        </a>
        <nav aria-label="PDF tools" class="flex flex-wrap items-center gap-gutter-xs bg-surface-container-low p-gutter-xs rounded-full border border-outline-variant">
          {''.join(nav_links)}
        </nav>
      </div>
    </header>"""

    if tool == "home":
        cards = []
        home_cards = [
            ("merge", "Merge PDFs", "call_merge", "Combine multiple PDF documents into one file. Drag rows to set the exact page order.", "Open Merge"),
            ("extract", "Extract pages", "content_cut", "Pick pages visually or enter a range like 1–3, 6 to export a single PDF or separate files.", "Open Extract"),
            ("img2pdf", "Image to PDF", "image", "Turn JPG, PNG, or WebP scans into a crisp A4, Letter, or fitted PDF with custom margins.", "Open Image to PDF"),
        ]
        for key, title, icon, desc, cta in home_cards:
            cards.append(
                f"""<article class="bg-surface-container-lowest border border-outline-variant rounded-xl p-gutter-lg flex flex-col justify-between gap-gutter-lg workbench-shadow hover:border-primary transition-colors duration-state-change">
                  <div class="flex flex-col gap-gutter-md">
                    <div class="flex items-center justify-between gap-gutter-sm">
                      <span class="inline-flex items-center justify-center w-12 h-12 rounded-lg bg-accent text-on-accent">
                        <span class="material-symbols-outlined text-headline-md" aria-hidden="true">{icon}</span>
                      </span>
                      <span class="px-gutter-sm py-gutter-xs rounded-full bg-surface-container-low border border-outline-variant font-mono text-mono-sm text-on-surface-variant truncate max-w-[180px]">{escape(key + '.' + base)}</span>
                    </div>
                    <div class="flex flex-col gap-gutter-xs">
                      <h2 class="font-headline text-headline-md text-on-surface">{escape(title)}</h2>
                      <p class="font-body text-body-md text-on-surface-variant">{escape(desc)}</p>
                    </div>
                  </div>
                  <a href="{escape(urls[key])}" class="w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-gutter-sm rounded-md bg-primary text-on-primary font-label text-label-md hover:bg-primary-container transition-colors duration-state-change">
                    <span>{escape(cta)}</span>
                    <span class="material-symbols-outlined text-body-lg" aria-hidden="true">arrow_forward</span>
                  </a>
                </article>"""
            )
        body_html = f"""<main class="flex-1 max-w-6xl w-full mx-auto px-gutter-md md:px-page-margin py-gutter-xl flex flex-col gap-section">
          <section class="flex flex-col gap-gutter-md max-w-2xl">
            <h1 class="font-display text-display-lg-mobile md:text-display-lg text-on-surface text-balance">
              Simple PDF utilities, each on its own quiet subdomain.
            </h1>
            <p class="font-body text-body-lg text-on-surface-variant text-pretty">
              Drop your files, arrange pages the way you want, and download in seconds. Everything runs directly in your browser.
            </p>
          </section>
          <section aria-label="Available PDF tools" class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg">
            {''.join(cards)}
          </section>
        </main>"""
    else:
        raw_tool = (ROOT / "tools" / f"{tool}.php").read_text(encoding="utf-8")
        body_html = re.sub(r"^<\?php[\s\S]*?\?>\s*", "", raw_tool, count=1)

    footer_html = f"""
    <div id="toast-container" aria-live="polite" class="fixed bottom-gutter-lg right-gutter-lg z-50 flex flex-col gap-gutter-sm max-w-sm w-full pointer-events-none px-gutter-md sm:px-0"></div>
    <footer class="border-t border-outline-variant bg-surface-container-low">
      <div class="max-w-6xl mx-auto px-gutter-md md:px-page-margin py-gutter-md flex flex-col sm:flex-row items-center justify-between gap-gutter-sm">
        <p class="font-body text-body-md text-on-surface-variant">
          Paperclip PDF · Processed locally in your browser with zero server uploads.
        </p>
        <p class="font-mono text-mono-sm text-on-surface-variant flex items-center gap-gutter-sm">
          <a href="{escape(urls['merge'])}" class="hover:text-on-surface transition-colors duration-state-change">merge</a>
          <span aria-hidden="true">·</span>
          <a href="{escape(urls['extract'])}" class="hover:text-on-surface transition-colors duration-state-change">extract</a>
          <span aria-hidden="true">·</span>
          <a href="{escape(urls['img2pdf'])}" class="hover:text-on-surface transition-colors duration-state-change">img2pdf</a>
        </p>
      </div>
    </footer>
  </div>
  <script src="/assets/js/pdf-tools.js"></script>
</body>
</html>"""

    return f"{head_html}\n{header_html}\n{body_html}\n{footer_html}".encode("utf-8")


class PreviewHandler(SimpleHTTPRequestHandler):
    """Serve static assets directly and render PHP tool views as HTML for local testing."""

    def do_GET(self):
        parsed = urlparse(self.path)
        if parsed.path in ("/", "/index.php", "/merge", "/extract", "/img2pdf"):
            host_header = self.headers.get("Host", f"localhost:{PORT}")
            tool = detect_tool(host_header, parsed.path, parsed.query)
            payload = render_page(tool, host_header)
            self.send_response(200)
            self.send_header("Content-Type", "text/html; charset=utf-8")
            self.send_header("Content-Length", str(len(payload)))
            self.end_headers()
            self.wfile.write(payload)
            return
        return super().do_GET()


if __name__ == "__main__":
    server = HTTPServer((HOST, PORT), PreviewHandler)
    print(f"Paperclip PDF HTML preview running at http://localhost:{PORT}")
    server.serve_forever()
