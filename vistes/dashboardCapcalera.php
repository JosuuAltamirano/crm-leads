<?php
// Capçalera del panell (requereix sessió iniciada)
$titol ??= 'TechLeads · Panell';
$esAdminCapcalera = ($_SESSION['rol'] ?? '') === 'administrador';
require __DIR__ . '/head.php';
?>
<body class="min-h-full flex flex-col bg-slate-100/70 font-sans text-slate-800 antialiased selection:bg-brand-500 selection:text-white">

    <header class="sticky top-0 z-30 bg-ink-900 text-white shadow-lg shadow-ink-950/20">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-3 px-4 py-3 sm:px-6">
            <div class="flex items-center gap-6">
                <a href="leads.php" class="group flex items-center gap-2.5">
                    <span class="logo-mark transition-transform group-hover:-rotate-6">TL</span>
                    <span class="font-display text-lg font-bold tracking-tight">Tech<span class="text-brand-300">Leads</span></span>
                </a>
                <nav class="hidden sm:block">
                    <a href="leads.php" class="rounded-lg px-3 py-1.5 text-sm font-medium text-slate-300 hover:bg-white/10 hover:text-white">Leads</a>
                </nav>
            </div>

            <div class="flex items-center gap-2 sm:gap-3">
                <div class="flex items-center gap-2 rounded-xl bg-white/5 px-2.5 py-1.5 ring-1 ring-white/10">
                    <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-brand-500/20 text-xs font-bold uppercase text-brand-200">
                        <?= e(mb_substr($_SESSION['usuari'] ?? '?', 0, 1)) ?>
                    </span>
                    <div class="hidden leading-tight sm:block">
                        <div class="text-sm font-semibold"><?= e($_SESSION['usuari'] ?? '') ?></div>
                        <div class="text-[11px] text-slate-400"><?= $esAdminCapcalera ? 'Administrador' : 'Comercial' ?></div>
                    </div>
                </div>
                <a href="logout.php" title="Tancar sessió"
                    class="inline-flex items-center gap-1.5 rounded-xl px-3 py-2 text-sm font-medium text-slate-300 ring-1 ring-white/10 hover:bg-white/10 hover:text-white">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    <span class="hidden sm:inline">Sortir</span>
                </a>
            </div>
        </div>
    </header>
