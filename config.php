<?php
/**
 * Paperclip PDF — Global Configuration & Subdomain Router Helpers
 */

declare(strict_types=1);

// Optional: set your root domain explicitly in production (e.g., 'yourdomain.com').
// Leave empty ('') to auto-detect from the incoming HTTP_HOST.
const SITE_ROOT_DOMAIN = 'omni2do.com';
const SITE_NAME = 'OMNI TOOLS';

// Subdomain prefixes for each tool
const TOOL_SUBDOMAINS = [
    'merge'   => 'pdfmerge',
    'extract' => 'pdfextract',
    'img2pdf' => 'img2pdf',
];

/**
 * Return the current host without port, lowercase.
 */
function current_host(): string
{
    $raw = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $parts = explode(':', $raw);
    return strtolower(trim($parts[0]));
}

/**
 * Return current port suffix (e.g. ':8080') if non-standard, otherwise ''.
 */
function current_port_suffix(): string
{
    $raw = $_SERVER['HTTP_HOST'] ?? '';
    if (strpos($raw, ':') !== false) {
        $parts = explode(':', $raw, 2);
        $port = $parts[1];
        if ($port !== '80' && $port !== '443' && ctype_digit($port)) {
            return ':' . $port;
        }
    }
    return '';
}

/**
 * Return current URL scheme ('http' or 'https').
 */
function current_scheme(): string
{
    if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
        return 'https';
    }
    if (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') {
        return 'https';
    }
    return 'http';
}

/**
 * Determine the base domain (without tool subdomain or www).
 */
function base_domain(): string
{
    if (SITE_ROOT_DOMAIN !== '') {
        return strtolower(SITE_ROOT_DOMAIN);
    }

    $host = current_host();

    // Strip known tool subdomain prefix
    foreach (TOOL_SUBDOMAINS as $prefix) {
        if (strpos($host, $prefix . '.') === 0) {
            return substr($host, strlen($prefix) + 1);
        }
    }

    // Strip www.
    if (strpos($host, 'www.') === 0) {
        return substr($host, 4);
    }

    return $host;
}

/**
 * Detect active route: 'merge', 'extract', 'img2pdf', or 'home'.
 */
function detect_active_tool(): string
{
    $host = current_host();

    // 1. Subdomain detection (highest priority)
    foreach (TOOL_SUBDOMAINS as $tool => $prefix) {
        if (strpos($host, $prefix . '.') === 0) {
            return $tool;
        }
    }

    // 2. Query parameter fallback (?tool=merge)
    if (isset($_GET['tool']) && is_string($_GET['tool'])) {
        $q = strtolower(trim($_GET['tool']));
        if (array_key_exists($q, TOOL_SUBDOMAINS)) {
            return $q;
        }
    }

    // 3. Clean path fallback (/merge, /extract, /img2pdf)
    $uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $segment = trim($uriPath, '/');
    if (array_key_exists($segment, TOOL_SUBDOMAINS)) {
        return $segment;
    }

    return 'home';
}

/**
 * Build URL for a specific tool subdomain (or query fallback when accessed via IP).
 */
function tool_url(string $tool): string
{
    if (!array_key_exists($tool, TOOL_SUBDOMAINS)) {
        return home_url();
    }

    $base = base_domain();
    $scheme = current_scheme();
    $port = current_port_suffix();

    if (filter_var($base, FILTER_VALIDATE_IP)) {
        return $scheme . '://' . $base . $port . '/?tool=' . urlencode($tool);
    }

    $prefix = TOOL_SUBDOMAINS[$tool];
    return $scheme . '://' . $prefix . '.' . $base . $port . '/';
}

/**
 * Build URL for the main hub home page.
 */
function home_url(): string
{
    $host = current_host();
    $scheme = current_scheme();
    $port = current_port_suffix();

    if ($host === 'localhost' || filter_var($host, FILTER_VALIDATE_IP)) {
        return $scheme . '://' . $host . $port . '/';
    }

    return $scheme . '://home.' . base_domain() . $port . '/';
}

/**
 * Return display label for current subdomain pill in the header.
 */
function current_subdomain_label(string $activeTool): string
{
    $base = base_domain();
    if ($activeTool === 'home') {
        return $base;
    }
    return TOOL_SUBDOMAINS[$activeTool] . '.' . $base;
}

/**
 * HTML-escape helper.
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
