<?php
// Capçalera de la part pública
$titol ??= 'TechLeads · Sol·licita informació';
require __DIR__ . '/head.php';
?>
<body class="min-h-full flex flex-col bg-slate-50 font-sans text-slate-800 antialiased selection:bg-brand-500 selection:text-white">

    <header class="sticky top-0 z-30 border-b border-slate-200/70 bg-white/80 backdrop-blur-lg">
        <div class="mx-auto flex max-w-5xl items-center justify-between px-4 py-3 sm:px-6">
            <a href="index.php" class="group flex items-center gap-2.5">
                <span class="logo-mark transition-transform group-hover:-rotate-6">TL</span>
                <span class="font-display text-lg font-bold tracking-tight text-slate-900">Tech<span class="text-brand-600">Leads</span></span>
            </a>

            <nav class="flex items-center gap-1 sm:gap-2">
                <a href="index.php" class="hidden rounded-lg px-3 py-1.5 text-sm font-medium text-slate-600 hover:bg-slate-100 hover:text-slate-900 sm:inline-flex">
                    Sol·licitud
                </a>
                <a href="dashboard/login.php" class="btn btn-sm btn-primary">
                    Accés equip
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </a>
            </nav>
        </div>
    </header>
