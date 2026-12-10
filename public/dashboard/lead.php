<?php

require_once __DIR__ . '/../../config/bootstrap.php';

requereixLogin();

// L'id ve de la URL: s'ha de validar com a enter
if (!isset($_GET['id']) || !ctype_digit($_GET['id']) || (int) $_GET['id'] <= 0) {
    header('Location: leads.php');
    exit;
}


$id = (int) $_GET['id'];

// Missatges de les notes (venen d'afegir_nota.php / eliminar_nota.php)
$missatgeNota = $_SESSION['missatge_nota'] ?? null;
$errorNota = $_SESSION['error_nota'] ?? null;
$textNota = $_SESSION['text_nota'] ?? '';
unset($_SESSION['missatge_nota'], $_SESSION['error_nota'], $_SESSION['text_nota']);

$esAdmin = ($_SESSION['rol'] ?? '') === 'administrador';
$usuariId = (int) $_SESSION['usuari_id'];

$errorBD = null;
$lead = null;
$notes = [];
try {
    $lead = $leadDAO->findById($id);
    $notes = $notaDAO->findByLead($id);
} catch (PDOException $e) {
    error_log($e->getMessage());
    $errorBD = 'No s\'ha pogut accedir a la base de dades.';
}

if ($lead === null && $errorBD === null) {
    http_response_code(404);
}

$titol = 'TechLeads - Detall del lead';
require_once __DIR__ . '/../../vistes/dashboardCapcalera.php';
?>
<main class="mx-auto w-full max-w-3xl flex-1 space-y-6 px-4 py-8 sm:px-6">

    <a href="leads.php" class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-brand-700">
        &larr; Tornar al llistat
    </a>

    <?php if (isset($_GET['desat'])): ?>
        <div class="alert alert-ok font-medium">
            Els canvis s'han desat correctament.
        </div>
    <?php endif; ?>


    <?php if ($errorBD !== null): ?>
        <div class="alert alert-error">
            <?= e($errorBD) ?>
        </div>

    <?php elseif ($lead === null): ?>
        <div class="card space-y-2 p-12 text-center">
            <h1 class="font-display text-xl font-bold text-slate-900">Lead no trobat</h1>
            <p class="text-sm text-slate-500">No existeix cap lead amb l'identificador indicat.</p>
        </div>

    <?php else: ?>
        <?php $color = colorEstat($lead->getEstat()); ?>
        <div class="card overflow-hidden">

            <div class="flex items-start justify-between gap-4 px-6 py-5 border-b border-slate-100">
                <div>
                    <div class="font-mono text-xs font-semibold text-slate-400">#<?= $lead->getId() ?></div>
                    <h1 class="font-display text-2xl font-bold tracking-tight text-slate-900"><?= e($lead->getNom()) ?></h1>
                    <?php if ($lead->isArxivat()): ?>
                        <span class="mt-1 inline-block px-1.5 py-0.5 rounded bg-slate-100 text-slate-500 text-[10px] font-semibold uppercase">Arxivat</span>
                    <?php endif; ?>
                </div>
                <span class="badge border-<?= $color ?>-200 bg-<?= $color ?>-50 text-<?= $color ?>-700">
                    <span class="h-1.5 w-1.5 rounded-full bg-<?= $color ?>-500"></span>
                    <?= e($lead->getEstat()) ?>
                </span>
            </div>

            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-5 px-6 py-6 text-sm">
                <div>
                    <dt class="label mb-0 text-slate-500">Correu electrònic</dt>
                    <dd class="mt-1">
                        <a href="mailto:<?= e($lead->getEmail()) ?>" class="text-brand-700 hover:underline"><?= e($lead->getEmail()) ?></a>
                    </dd>
                </div>
                <div>
                    <dt class="label mb-0 text-slate-500">Telèfon</dt>
                    <dd class="mt-1 text-slate-800"><?= e($lead->getTelefon() ?: '--') ?></dd>
                </div>
                <div>
                    <dt class="label mb-0 text-slate-500">Empresa</dt>
                    <dd class="mt-1 text-slate-800"><?= e($lead->getEmpresa() ?: '--') ?></dd>
                </div>
                <div>
                    <dt class="label mb-0 text-slate-500">Pressupost</dt>
                    <dd class="mt-1 font-bold text-slate-800"><?= e(number_format($lead->getPressupost(), 2, ',', '.')) ?> €</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="label mb-0 text-slate-500">Serveis</dt>
                    <dd class="mt-1 flex flex-wrap gap-1">
                        <?php foreach ($lead->getServeis() as $servei): ?>
                            <span class="chip"><?= e($servei) ?></span>
                        <?php endforeach; ?>
                    </dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="label mb-0 text-slate-500">Missatge</dt>
                    <dd class="mt-1 text-slate-800"><?= nl2br(e($lead->getMissatge() ?: '--')) ?></dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="label mb-0 text-slate-500">Document</dt>
                    <dd class="mt-1">
                        <?php if (!empty($lead->getDocument())): ?>
                            <a href="../pujades/<?= e($lead->getDocument()) ?>" class="text-brand-700 hover:underline"><?= e($lead->getDocument()) ?></a>
                        <?php else: ?>
                            <span class="text-slate-800">--</span>
                        <?php endif; ?>
                    </dd>
                </div>
            </dl>
            <div class="flex justify-end border-t border-slate-100 bg-slate-50/60 px-6 py-4">
                <a href="editar.php?id=<?= $lead->getId() ?>"
                    class="btn btn-primary">
                    Editar
                </a>
            </div>
        </div>

        <!-- Notes de seguiment -->
        <section id="notes" class="space-y-4">
            <h2 class="font-display text-lg font-bold text-slate-900">
                Notes de seguiment
                <span class="ml-1 text-sm font-medium text-slate-400"><?= count($notes) ?></span>
            </h2>

            <?php if ($missatgeNota !== null): ?>
                <div class="alert alert-ok font-medium">
                    <?= e($missatgeNota) ?>
                </div>
            <?php endif; ?>

            <!-- Formulari per afegir una nota -->
            <form action="afegir_nota.php" method="POST"
                class="card space-y-3 p-5">
                <input type="hidden" name="lead_id" value="<?= $lead->getId() ?>">

                <label for="text" class="label">Afig una nota</label>
                <textarea id="text" name="text" rows="3" maxlength="500" required
                    placeholder="Ex.: He telefonat al client, torne a cridar dijous."
                    class="input"><?= e($textNota) ?></textarea>

                <?php if ($errorNota !== null): ?>
                    <p class="text-sm text-rose-600"><?= e($errorNota) ?></p>
                <?php endif; ?>

                <div class="flex items-center justify-between">
                    <span class="text-xs text-slate-400">Màxim 500 caràcters</span>
                    <button type="submit"
                        class="btn btn-primary">
                        Afegir nota
                    </button>
                </div>
            </form>

            <!-- Historial de notes -->
            <?php if (empty($notes)): ?>
                <p class="rounded-2xl border border-dashed border-slate-300 p-6 text-center text-sm text-slate-500">
                    Encara no hi ha notes per a aquest lead.
                </p>
            <?php else: ?>
                <ul class="space-y-3">
                    <?php foreach ($notes as $nota): ?>
                        <li class="card p-5">
                            <div class="flex items-start justify-between gap-4">
                                <div class="text-xs text-slate-500">
                                    <span class="font-semibold text-slate-800"><?= e($nota->getAutor()) ?></span>
                                    ·
                                    <time datetime="<?= e($nota->getDataCreacio()) ?>">
                                        <?= e(date('d/m/Y H:i', strtotime($nota->getDataCreacio()))) ?>
                                    </time>
                                </div>

                                <?php if ($esAdmin || $nota->getUsuariId() === $usuariId): ?>
                                    <form action="eliminar_nota.php" method="POST"
                                        onsubmit="return confirm('Segur que vols eliminar aquesta nota?');">
                                        <input type="hidden" name="nota_id" value="<?= $nota->getId() ?>">
                                        <input type="hidden" name="lead_id" value="<?= $lead->getId() ?>">
                                        <button type="submit" class="btn btn-sm text-rose-600 hover:bg-rose-50">
                                            Eliminar
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>

                            <p class="mt-2 text-sm leading-relaxed text-slate-800 whitespace-pre-line"><?= e($nota->getText()) ?></p>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>
    <?php endif; ?>

</main>

<?php require_once __DIR__ . '/../../vistes/dashboardPeu.php';
