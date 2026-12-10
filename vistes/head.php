<?php
/**
 * <head> comú a totes les pàgines.
 * Abans d'incloure'l es pot definir $titol.
 */
?>
<!DOCTYPE html>
<html lang="ca" class="h-full scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titol ?? 'TechLeads') ?></title>

    <!-- Tipografia: Inter per al text, Space Grotesk per a títols i logo -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind per CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        display: ['"Space Grotesk"', 'sans-serif'],
                    },
                    colors: {
                        // Color de marca (violeta)
                        brand: {
                            50: '#f3f1ff', 100: '#e9e5ff', 200: '#d5ceff', 300: '#b6a6ff', 400: '#9175ff',
                            500: '#7047ff', 600: '#5f2af5', 700: '#5020d8', 800: '#421cb0', 900: '#371a8f',
                        },
                        // Fons foscos (capçalera del panell)
                        ink: { 800: '#151a2d', 900: '#0d1120', 950: '#080b16' },
                    },
                    boxShadow: {
                        card: '0 1px 2px rgb(15 23 42 / 0.04), 0 8px 24px -12px rgb(15 23 42 / 0.12)',
                    },
                },
            },
        };
    </script>

    <!-- Components reutilitzables: així les vistes no repeteixen classes llargues -->
    <style type="text/tailwindcss">
        @layer components {
            .card        { @apply bg-white rounded-2xl border border-slate-200/80 shadow-card; }
            .label       { @apply block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5; }
            .input       { @apply w-full rounded-xl border border-slate-300 bg-slate-50/60 px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 outline-none transition focus:bg-white focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15; }
            .btn         { @apply inline-flex items-center justify-center gap-1.5 rounded-xl px-4 py-2 text-sm font-semibold transition focus:outline-none focus-visible:ring-4 focus-visible:ring-brand-500/25 disabled:cursor-not-allowed disabled:opacity-50; }
            .btn-sm      { @apply rounded-lg px-3 py-1.5 text-xs; }
            .btn-primary { @apply bg-brand-600 text-white shadow-sm shadow-brand-600/30 hover:bg-brand-700; }
            .btn-soft    { @apply bg-brand-50 text-brand-700 border border-brand-200 hover:bg-brand-100; }
            .btn-outline { @apply bg-white text-slate-700 border border-slate-200 hover:bg-slate-50 hover:border-slate-300; }
            .btn-danger  { @apply bg-rose-50 text-rose-700 border border-rose-200 hover:bg-rose-100; }
            .badge       { @apply inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-semibold border; }
            .chip        { @apply rounded-md bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-700; }
            .alert       { @apply flex items-start gap-3 rounded-xl border px-4 py-3 text-sm; }
            .alert-ok    { @apply border-emerald-200 bg-emerald-50 text-emerald-800; }
            .alert-error { @apply border-rose-200 bg-rose-50 text-rose-800; }
            .logo-mark   { @apply flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-brand-500 to-brand-700 font-display text-sm font-bold text-white shadow-md shadow-brand-600/30; }
        }
    </style>
</head>
