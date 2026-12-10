<?php

use App\Model\Lead;

require_once __DIR__ . '/../../config/bootstrap.php';

//Comprobar el usuario está autenticado
requereixLogin();

$errorBD = null;
$llistaLeads = [];
$missatge = $_SESSION['missatge'] ?? '';
unset($_SESSION['missatge']);
$usuariRol = $_SESSION['rol'] ?? '';

// Filtres (vénen de la URL): només acceptem valors coneguts
$estatsValids = [Lead::ESTAT_NOU, Lead::ESTAT_CONTACTAT, Lead::ESTAT_TANCAT];
$filtreEstat = in_array($_GET['estat'] ?? '', $estatsValids, true) ? $_GET['estat'] : '';
$filtreArxivat = in_array($_GET['arxivat'] ?? '', ['actius', 'arxivats', 'tots'], true) ? $_GET['arxivat'] : 'actius';

// Per a tornar al mateix llistat després d'una acció
$queryFiltres = http_build_query(['estat' => $filtreEstat, 'arxivat' => $filtreArxivat]);

try {
    // Accions dels botons (formularis POST)
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $accio = $_POST['accio'] ?? '';
        $idLead = (int) ($_POST['id'] ?? 0);
        $lead = $idLead > 0 ? $leadDAO->findById($idLead) : null;

        if ($lead !== null && $accio === 'avancar') {
            $lead->avancarEstat();
            $leadDAO->update($lead);
            $_SESSION['missatge'] = "Lead avançat d'estat correctament.";
        } elseif ($lead !== null && $accio === 'arxivar') {
            $lead->canviarArxivat();
            $leadDAO->update($lead);
            $_SESSION['missatge'] = $lead->isArxivat() ? 'Lead arxivat.' : 'Lead recuperat de l\'arxiu.';
        } elseif ($lead !== null && $accio === 'eliminar') {
            $leadDAO->delete($idLead);

            // Primer la fila de la base de dades; després l'arxiu
            eliminarArxiu(CARPETA_PUJADES, $lead->getDocument());
            $_SESSION['missatge'] = 'Lead eliminat correctament.';
        } elseif ($usuariRol === 'administrador' && $lead !== null && $accio === 'important') {
            $lead->marcarImportant();
            $leadDAO->update($lead);
            $_SESSION['missatge'] = $lead->getImportant() === Lead::IMPORTANT_SI
                ? 'Lead marcat com a important.'
                : 'Lead desmarcat com a important.';
        }

        header('Location: leads.php?' . $queryFiltres);
        exit;
    }

    // null = sense filtre
    $arxivat = match ($filtreArxivat) {
        'actius'   => false,
        'arxivats' => true,
        default    => null,
    };

    $llistaLeads = $leadDAO->findAmbFiltres($filtreEstat ?: null, $arxivat);
} catch (PDOException $e) {
    error_log($e->getMessage());
    $errorBD = 'No s\'ha pogut accedir a la base de dades.';
}

$titol = 'TechLeads - Panell de leads';
require_once __DIR__ . '/../../vistes/dashboardCapcalera.php';

?>

<?php
// Xicotetes estadístiques del llistat que es mostra
$comptar = fn(string $estat): int => count(array_filter($llistaLeads, fn($l) => $l->getEstat() === $estat));
$targetes = [
    ['Total',      count($llistaLeads),                 'text-slate-900',   'bg-slate-400'],
    ['Nous',       $comptar(Lead::ESTAT_NOU),           'text-emerald-700', 'bg-emerald-500'],
    ['Contactats', $comptar(Lead::ESTAT_CONTACTAT),     'text-amber-700',   'bg-amber-500'],
    ['Tancats',    $comptar(Lead::ESTAT_TANCAT),        'text-sky-700',     'bg-sky-500'],
];
?>
<main class="mx-auto w-full max-w-6xl flex-1 space-y-6 px-4 py-8 sm:px-6">

    <?php if ($errorBD !== null): ?>
        <div class="alert alert-error"><?= e($errorBD) ?></div>
    <?php endif; ?>

    <!-- Capçalera de pàgina -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="font-display text-3xl font-bold tracking-tight text-slate-900">Leads</h1>
            <p class="mt-1 text-sm text-slate-500">Seguiment de les sol·licituds rebudes pel formulari públic.</p>
        </div>
        <a href="../index.php" target="_blank" class="btn btn-outline w-fit">
            Veure formulari públic
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
        </a>
    </div>

    <!-- Estadístiques -->
    <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
        <?php foreach ($targetes as [$nom, $valor, $colorText, $colorPunt]): ?>
            <div class="card p-4 sm:p-5">
                <div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <span class="h-2 w-2 rounded-full <?= $colorPunt ?>"></span>
                    <?= e($nom) ?>
                </div>
                <div class="mt-2 font-display text-3xl font-bold <?= $colorText ?>"><?= $valor ?></div>
            </div>
        <?php endforeach; ?>
    </div>

    <?php if ($missatge !== ''): ?>
        <div class="alert alert-ok">
            <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            <span class="font-medium"><?= e($missatge) ?></span>
        </div>
    <?php endif; ?>

    <!-- Filtres -->
    <form method="GET" action="leads.php" class="card flex flex-col gap-3 p-4 sm:flex-row sm:items-end">
        <div class="sm:w-56">
            <label for="estat" class="label">Estat</label>
            <select id="estat" name="estat" class="input py-2">
                <option value="" <?= $filtreEstat === '' ? 'selected' : '' ?>>Tots els estats</option>
                <?php foreach ($estatsValids as $estat): ?>
                    <option value="<?= $estat ?>" <?= $filtreEstat === $estat ? 'selected' : '' ?>><?= ucfirst($estat) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="sm:w-56">
            <label for="arxivat" class="label">Arxiu</label>
            <select id="arxivat" name="arxivat" class="input py-2">
                <option value="actius" <?= $filtreArxivat === 'actius' ? 'selected' : '' ?>>No arxivats</option>
                <option value="arxivats" <?= $filtreArxivat === 'arxivats' ? 'selected' : '' ?>>Arxivats</option>
                <option value="tots" <?= $filtreArxivat === 'tots' ? 'selected' : '' ?>>Tots</option>
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="btn btn-primary">Filtrar</button>
            <a href="leads.php" class="btn btn-outline">Netejar</a>
        </div>
    </form>

    <!-- Taula de leads -->
    <?php if (count($llistaLeads) > 0): ?>
        <div class="card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-slate-200 bg-slate-50 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Lead</th>
                            <th class="hidden px-4 py-3 lg:table-cell">Serveis</th>
                            <th class="px-4 py-3 text-right">Pressupost</th>
                            <th class="hidden px-4 py-3 md:table-cell">Doc.</th>
                            <th class="px-4 py-3">Estat</th>
                            <th class="px-4 py-3 text-right">Accions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php foreach ($llistaLeads as $lead):
                            $color = colorEstat($lead->getEstat());
                            $esImportant = $lead->getImportant() === Lead::IMPORTANT_SI;
                        ?>
                            <tr class="align-middle transition-colors hover:bg-brand-50/40 <?= $lead->isArxivat() ? 'opacity-60' : '' ?>">
                                <td class="px-4 py-3.5">
                                    <div class="flex items-center gap-2">
                                        <span class="font-mono text-xs text-slate-400">#<?= $lead->getId() ?></span>
                                        <a href="lead.php?id=<?= $lead->getId() ?>" class="font-semibold text-slate-900 hover:text-brand-700"><?= e($lead->getNom()) ?></a>
                                        <?php if ($esImportant): ?>
                                            <span title="Important" class="text-amber-500">★</span>
                                        <?php endif; ?>
                                        <?php if ($lead->isArxivat()): ?>
                                            <span class="chip text-[10px] uppercase">Arxivat</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="mt-0.5 text-xs text-slate-500"><?= e($lead->getEmpresa() ?? $lead->getEmail()) ?></div>
                                </td>
                                <td class="hidden px-4 py-3.5 lg:table-cell">
                                    <div class="flex flex-wrap gap-1">
                                        <?php foreach ($lead->getServeis() as $servei): ?>
                                            <span class="chip"><?= e($servei) ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3.5 text-right font-semibold tabular-nums text-slate-900">
                                    <?= e(number_format($lead->getPressupost(), 0, ',', '.')) ?> €
                                </td>
                                <td class="hidden px-4 py-3.5 md:table-cell">
                                    <?php if (!empty($lead->getDocument())): ?>
                                        <a href="../pujades/<?= e($lead->getDocument()) ?>" target="_blank" title="<?= e($lead->getDocument()) ?>" class="inline-flex text-brand-600 hover:text-brand-800">
                                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.59a1 1 0 01.7.29l5.42 5.42a1 1 0 01.29.7V19a2 2 0 01-2 2z"/></svg>
                                        </a>
                                    <?php else: ?>
                                        <span class="text-slate-300">—</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="badge border-<?= $color ?>-200 bg-<?= $color ?>-50 text-<?= $color ?>-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-<?= $color ?>-500"></span>
                                        <?= e($lead->getEstat()) ?>
                                    </span>
                                </td>
                                <td class="px-4 py-3.5">
                                    <div class="flex flex-wrap items-center justify-end gap-1.5">
                                        <?php if ($usuariRol === 'administrador'): ?>
                                            <form method="POST" action="leads.php?<?= e($queryFiltres) ?>">
                                                <input type="hidden" name="id" value="<?= $lead->getId() ?>">
                                                <button type="submit" name="accio" value="important" title="<?= $esImportant ? 'Desmarcar important' : 'Marcar com a important' ?>"
                                                    class="btn btn-sm <?= $esImportant ? 'border border-amber-200 bg-amber-50 text-amber-500' : 'btn-outline text-slate-300 hover:text-amber-400' ?>">★</button>
                                            </form>
                                        <?php endif; ?>

                                        <?php if ($lead->getEstat() !== Lead::ESTAT_TANCAT): ?>
                                            <form method="POST" action="leads.php?<?= e($queryFiltres) ?>">
                                                <input type="hidden" name="id" value="<?= $lead->getId() ?>">
                                                <button type="submit" name="accio" value="avancar" class="btn btn-sm btn-soft">Avança</button>
                                            </form>
                                        <?php endif; ?>

                                        <form method="POST" action="leads.php?<?= e($queryFiltres) ?>">
                                            <input type="hidden" name="id" value="<?= $lead->getId() ?>">
                                            <button type="submit" name="accio" value="arxivar" class="btn btn-sm btn-outline">
                                                <?= $lead->isArxivat() ? 'Desarxivar' : 'Arxivar' ?>
                                            </button>
                                        </form>

                                        <form method="POST" action="leads.php?<?= e($queryFiltres) ?>" onsubmit="return confirm('Segur que vols eliminar este lead? No es pot desfer.');">
                                            <input type="hidden" name="id" value="<?= $lead->getId() ?>">
                                            <button type="submit" name="accio" value="eliminar" class="btn btn-sm btn-danger">Eliminar</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php else: ?>
        <div class="card space-y-3 p-12 text-center">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-50 text-brand-600">
                <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.59a1 1 0 00-.7.29l-2.42 2.42a1 1 0 01-.7.29h-3.18a1 1 0 01-.7-.29l-2.42-2.42A1 1 0 006.59 13H4"/></svg>
            </div>
            <h2 class="font-display text-lg font-bold text-slate-900">No hi ha cap lead amb estos filtres</h2>
            <p class="mx-auto max-w-sm text-sm text-slate-500">Prova a canviar els filtres o espera noves sol·licituds del formulari públic.</p>
        </div>
    <?php endif; ?>

</main>

<?php require_once __DIR__ . '/../../vistes/dashboardPeu.php';
