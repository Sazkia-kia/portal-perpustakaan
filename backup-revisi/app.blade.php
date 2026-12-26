<!DOCTYPE html>
<html lang="id" dir="ltr">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title') - Portal Perpustakaan Cendekia</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
      /** @type {import('tailwindcss').Config} */
      globalThis.tailwind = globalThis.tailwind || {};
      globalThis.tailwind.config = {
        darkMode: 'class',
        theme: {
          extend: {
            colors: {
              'deep-navy': '#0F172A',
              'classic-navy': '#1E3A5F',
              'muted-blue': '#334E68',
              'soft-gray': '#E5E7EB',
              'light-gray': '#F3F4F6',
              'pure-white': '#FFFFFF',
              'primary': '#1E3A5F',
              'on-primary': '#FFFFFF',
              'primary-container': '#E2E8F0',
              'on-primary-container': '#0F172A',
              'secondary': '#334E68',
              'on-secondary': '#FFFFFF',
              'secondary-container': '#DCE5EE',
              'on-secondary-container': '#0F172A',
              'tertiary': '#0F172A',
              'on-tertiary': '#FFFFFF',
              'tertiary-container': '#F3F4F6',
              'on-tertiary-container': '#0F172A',
              'surface': '#F3F4F6',
              'surface-container-lowest': '#FFFFFF',
              'surface-container-low': '#F3F4F6',
              'surface-container': '#E5E7EB',
              'surface-container-high': '#D1D5DB',
              'on-surface': '#0F172A',
              'on-surface-variant': '#334E68',
              'outline': '#64748B',
              'outline-variant': '#E5E7EB',
              'error': '#991B1B',
              'on-error': '#FFFFFF',
              'error-container': '#FEE2E2',
              'on-error-container': '#7F1D1D',
              'success': '#1E3A5F',
              'on-success': '#FFFFFF',
              'success-container': '#E2E8F0',
              'on-success-container': '#0F172A',
              'warning': '#475569',
              'on-warning': '#FFFFFF',
              'warning-container': '#F3F4F6',
              'on-warning-container': '#0F172A',
            },
            borderRadius: {
              'sm': '6px',
              'DEFAULT': '8px',
              'md': '12px',
              'lg': '16px',
              'xl': '24px',
              'full': '9999px',
            },
            spacing: {
              'gutter-xs': '4px',
              'gutter-sm': '8px',
              'gutter-md': '16px',
              'gutter-lg': '24px',
              'gutter-xl': '32px',
              'section': '64px',
              'page-margin': '24px',
            },
            fontFamily: {
              'display': ['"Playfair Display"', 'sans-serif'],
              'headline': ['"Playfair Display"', 'sans-serif'],
              'title': ['"Plus Jakarta Sans"', 'sans-serif'],
              'body': ['"Plus Jakarta Sans"', 'sans-serif'],
              'label': ['"Plus Jakarta Sans"', 'sans-serif'],
            },
            fontSize: {
              'display-lg': ['52px', { lineHeight: '60px', letterSpacing: '-0.5px', fontWeight: '700' }],
              'display-lg-mobile': ['32px', { lineHeight: '38px', letterSpacing: '-0.25px', fontWeight: '700' }],
              'headline-lg': ['36px', { lineHeight: '44px', letterSpacing: '-0.25px', fontWeight: '700' }],
              'headline-lg-mobile': ['26px', { lineHeight: '32px', letterSpacing: '-0.2px', fontWeight: '700' }],
              'headline-md': ['28px', { lineHeight: '36px', letterSpacing: '-0.15px', fontWeight: '600' }],
              'headline-sm': ['22px', { lineHeight: '30px', letterSpacing: '0px', fontWeight: '600' }],
              'title-lg': ['20px', { lineHeight: '28px', letterSpacing: '0px', fontWeight: '600' }],
              'title-md': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '600' }],
              'body-lg': ['16px', { lineHeight: '26px', letterSpacing: '0px', fontWeight: '400' }],
              'body-md': ['14px', { lineHeight: '22px', letterSpacing: '0px', fontWeight: '400' }],
              'body-sm': ['12px', { lineHeight: '18px', letterSpacing: '0.1px', fontWeight: '400' }],
              'label-lg': ['14px', { lineHeight: '20px', letterSpacing: '0.1px', fontWeight: '600' }],
              'label-md': ['12px', { lineHeight: '16px', letterSpacing: '0.25px', fontWeight: '600' }],
              'label-sm': ['12px', { lineHeight: '14px', letterSpacing: '0.3px', fontWeight: '600' }],
            },
            transitionDuration: {
              'state-change': '150ms',
              'surface-enter': '250ms',
              'surface-exit': '180ms',
            },
            transitionDelay: {
              'state-change': '0ms',
              'surface-enter': '0ms',
              'surface-exit': '0ms',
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
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
    <style>
      .material-symbols-outlined, .material-symbols-rounded, .material-symbols-sharp, .material-icons {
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
      [hidden] { display: none !important; }
    </style>
    @yield('styles')
  </head>
  <body class="bg-pure-white text-on-surface font-body antialiased overflow-x-hidden">
    @include('components.navbar')
    
    <main>
      @yield('content')
    </main>
    
    @include('components.footer')
    
    @yield('scripts')
  </body>
</html>