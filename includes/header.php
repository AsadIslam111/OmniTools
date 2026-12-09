<?php
/**
 * Shared HTML Head & Subdomain Header — Paperclip PDF (Ivory Studio)
 * Expects: $activeTool ('home'|'merge'|'extract'|'img2pdf'), $pageTitle (string), $pageDescription (string)
 */
$activeTool = $activeTool ?? 'home';
$pageTitle = $pageTitle ?? SITE_NAME;
$pageDescription = $pageDescription ?? 'Fast, private browser PDF utilities on clean subdomains.';
$subdomainLabel = current_subdomain_label($activeTool);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?> — <?= e(SITE_NAME) ?></title>
  <meta name="description" content="<?= e($pageDescription) ?>">
  <link rel="icon" type="image/png" href="/assets/omnitools-logo.png">
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">
    globalThis.tailwind = globalThis.tailwind || {};
    globalThis.tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: {
            'primary': '#1F1D1A',
            'on-primary': '#FFFFFF',
            'primary-container': '#32302D',
            'on-primary-container': '#F6F0EA',
            'secondary': '#9A3412',
            'on-secondary': '#FFFFFF',
            'secondary-container': '#FB923C',
            'on-secondary-container': '#1F1D1A',
            'accent': '#F97316',
            'on-accent': '#1F1D1A',
            'accent-soft': '#FFEDD5',
            'on-accent-soft': '#431407',
            'error': '#BA1A1A',
            'on-error': '#FFFFFF',
            'error-container': '#FFDAD6',
            'on-error-container': '#93000A',
            'background': '#FCF9F0',
            'on-background': '#1C1C17',
            'surface': '#FCF9F0',
            'surface-dim': '#DCDAD1',
            'surface-bright': '#FCF9F0',
            'surface-container-lowest': '#FFFFFF',
            'surface-container-low': '#F6F3EB',
            'surface-container': '#F1EEE5',
            'surface-container-high': '#EBE8DF',
            'surface-container-highest': '#E5E2DA',
            'on-surface': '#1C1C17',
            'on-surface-variant': '#4A463F',
            'outline': '#7C766E',
            'outline-variant': '#CDC5BC',
          },
          borderRadius: {
            'sm': '6px',
            'DEFAULT': '10px',
            'md': '10px',
            'lg': '14px',
            'xl': '24px',
            'full': '9999px',
          },
          spacing: {
            'gutter-xs': '4px',
            'gutter-sm': '8px',
            'gutter-md': '16px',
            'gutter-lg': '24px',
            'gutter-xl': '32px',
            'section': '48px',
            'page-margin': '32px',
          },
          fontFamily: {
            'display': ['"Space Grotesk"', 'sans-serif'],
            'headline': ['"Space Grotesk"', 'sans-serif'],
            'title': ['"Space Grotesk"', 'sans-serif'],
            'body': ['"Public Sans"', 'sans-serif'],
            'label': ['"Public Sans"', 'sans-serif'],
            'mono': ['"Space Mono"', 'monospace'],
          },
          fontSize: {
            'display-lg': ['40px', { lineHeight: '46px', letterSpacing: '-0.75px', fontWeight: '700' }],
            'display-lg-mobile': ['30px', { lineHeight: '36px', letterSpacing: '-0.5px', fontWeight: '700' }],
            'headline-lg': ['28px', { lineHeight: '34px', letterSpacing: '-0.4px', fontWeight: '700' }],
            'headline-md': ['22px', { lineHeight: '28px', letterSpacing: '-0.2px', fontWeight: '600' }],
            'title-md': ['18px', { lineHeight: '24px', letterSpacing: '-0.1px', fontWeight: '600' }],
            'body-lg': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '400' }],
            'body-md': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '400' }],
            'label-lg': ['15px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '600' }],
            'label-md': ['13px', { lineHeight: '18px', letterSpacing: '0.1px', fontWeight: '600' }],
            'label-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.15px', fontWeight: '500' }],
            'mono-md': ['13px', { lineHeight: '18px', letterSpacing: '0px', fontWeight: '400' }],
            'mono-sm': ['12px', { lineHeight: '16px', letterSpacing: '0px', fontWeight: '400' }],
          },
          transitionDuration: {
            'state-change': '120ms',
            'surface-enter': '220ms',
            'surface-exit': '150ms',
          },
          transitionTimingFunction: {
            'state-change': 'ease-out',
            'surface-enter': 'cubic-bezier(0.2, 0, 0, 1)',
            'surface-exit': 'cubic-bezier(0.3, 0, 1, 1)',
          },
        },
      },
    };
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
  <style>
    .material-symbols-outlined {
      display: inline-block;
      width: 1em;
      height: 1em;
      line-height: 1 !important;
      box-sizing: content-box;
      overflow: hidden;
      white-space: nowrap;
      direction: ltr;
      vertical-align: middle;
    }
    .workbench-shadow {
      box-shadow: 0 12px 32px -12px rgba(31, 29, 26, 0.08);
    }
    @keyframes promoSlide {
      0% { transform: translateX(0); }
      100% { transform: translateX(-50%); }
    }
    .promo-slide-viewport {
      container-type: inline-size;
      overflow: hidden;
    }
    .promo-slide-track {
      display: flex;
      width: max-content;
      white-space: nowrap;
      will-change: transform;
      animation: promoSlide 22s linear infinite;
    }
    .promo-slide-item {
      display: inline-flex;
      align-items: center;
      flex-shrink: 0;
      min-width: 100cqi;
      padding-right: 4rem;
    }
    .promo-slide-wrap:hover .promo-slide-track {
      animation-play-state: paused;
    }
    @media (prefers-reduced-motion: reduce) {
      *, *::before, *::after {
        transition-duration: 0.01ms !important;
        animation-duration: 0.01ms !important;
      }
      .promo-slide-track {
        animation: none;
        transform: none;
      }
    }
  </style>
</head>
<body class="bg-surface text-on-surface font-body antialiased">
  <div class="min-h-screen flex flex-col">

    <!-- Small Promo Slide -->
    <div class="promo-slide-wrap bg-primary text-on-primary text-xs font-label py-1.5 overflow-hidden border-b border-outline-variant">
      <div class="max-w-6xl mx-auto px-gutter-md md:px-page-margin promo-slide-viewport">
        <div class="promo-slide-track">
          <a href="https://www.omni2do.com/" target="_blank" rel="noopener noreferrer" class="promo-slide-item hover:underline">
            ✨ Get 10% discount on your first order — Build your website, app, or custom software with OMNI2DO →
          </a>
          <a href="https://www.omni2do.com/" target="_blank" rel="noopener noreferrer" class="promo-slide-item hover:underline" aria-hidden="true">
            ✨ Get 10% discount on your first order — Build your website, app, or custom software with OMNI2DO →
          </a>
        </div>
      </div>
    </div>

    <!-- Shared Subdomain Header -->
    <header class="border-b border-outline-variant bg-surface-container-lowest">
      <div class="max-w-6xl mx-auto px-gutter-md md:px-page-margin py-gutter-md flex flex-wrap items-center justify-between gap-gutter-md">
        <a href="<?= e(home_url()) ?>" class="inline-flex items-center">
          <img src="/assets/omnitools-logo.png" alt="<?= e(SITE_NAME) ?>" class="h-10 w-auto">
        </a>
      </div>
    </header>
