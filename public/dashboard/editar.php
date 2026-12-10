<?php

use App\Model\Lead;

require_once __DIR__ . '/../../config/bootstrap.php';

requereixLogin();


if (!isset($_GET['id']) || !ctype_digit($_GET['id']) || (int) $_GET['id'] <= 0) {
    header('Location: leads.php');
    exit;
}

$id = (int) $_GET['id'];

$errorBD = null;
$errors = [];
$lead = null;

try {
    $lead = $leadDAO->findById($id);
} catch (PDOException $e) {
    error_log($e->getMessage());
    $errorBD = 'No s\'ha pogut accedir a la base de dades.';
}

if ($lead === null && $errorBD === null) {
    http_response_code(404);
}

if ($lead !== null) {
    // Valors inicials del formulari: les dades actuals del lead
    $valors = [
        'nom'        => $lead->getNom(),
        'email'      => $lead->getEmail(),
        'telefon'    => $lead->getTelefon() ?? '',
        'empresa'    => $lead->getEmpresa() ?? '',
        'serveis'    => $lead->getServeis(),
        'pressupost' => $lead->getPressupost(),
        'missatge'   => $lead->getMissatge() ?? '',
    ];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Si s'ha enviat el formulari, els valors són els enviats
        $valors = [
            'nom'        => trim($_POST['contacte']['nom'] ?? ''),
            'email'      => trim($_POST['contacte']['email'] ?? ''),
            'telefon'    => trim($_POST['contacte']['telefon'] ?? ''),
            'empresa'    => trim($_POST['contacte']['empresa'] ?? ''),
            'serveis'    => filtrarServeis($_POST['serveis'] ?? []),
            'pressupost' => $_POST['pressupost'] ?? '',
            'missatge'   => trim($_POST['missatge'] ?? ''),
        ];

        $errors = validarDadesLead($valors['nom'], $valors['email'], $valors['pressupost'], $valors['telefon'], $valors['empresa']);
        $nouDocument = null;

        // Si s'ha triat un document nou, el pugem (només si no hi ha errors)
        if (empty($errors)) {
            try {
                $nouDocument = pujarArxiu($_FILES['document'] ?? [], CARPETA_PUJADES);
            } catch (RuntimeException $e) {
                $errors['document'] = $e->getMessage();
            }
        }

        if (empty($errors)) {
            // L'id, l'estat, important i arxivat es conserven; el document, si no se'n puja un de nou
            $leadActualitzat = new Lead(
                nom: $valors['nom'],
                email: $valors['email'],
                telefon: nullSiBuit($valors['telefon']),
                empresa: nullSiBuit($valors['empresa']),
                serveis: $valors['serveis'],
                pressupost: (float) $valors['pressupost'],
                missatge: nullSiBuit($valors['missatge']),
                document: $nouDocument ?? $lead->getDocument(),
                id: $lead->getId(),
                estat: $lead->getEstat(),
                important: $lead->getImportant(),
                arxivat: $lead->isArxivat()
            );

            try {
                $leadDAO->update($leadActualitzat);

                // Si s'ha substituït el document, eliminem l'anterior
                if ($nouDocument !== null) {
                    eliminarArxiu(CARPETA_PUJADES, $lead->getDocument());
                }

                header('Location: lead.php?id=' . $lead->getId() . '&desat=1');
                exit;
            } catch (PDOException $e) {
                // No s'ha guardat: el document nou quedaria orfe
                eliminarArxiu(CARPETA_PUJADES, $nouDocument);
                error_log($e->getMessage());
                $errors['bd'] = 'No s\'han pogut desar els canvis. Torna-ho a provar més tard.';
            }
        }
    }
}

$classeLabel = 'label';
$classeInput = 'input';

$titol = 'TechLeads - Editar lead';
require_once __DIR__ . '/../../vistes/dashboardCapcalera.php';
?>
<main class="mx-auto w-full max-w-3xl flex-1 space-y-6 px-4 py-8 sm:px-6">

    <a href="<?= $lead !== null ? 'lead.php?id=' . $lead->getId() : 'leads.php' ?>"
        class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-brand-700">
        &larr; Tornar
    </a>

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
        <h1 class="font-display text-2xl font-bold tracking-tight text-slate-900">Editar lead #<?= $lead->getId() ?></h1>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-error flex-col gap-1">
                <p class="font-semibold">Cal que revises les dades del formulari:</p>
                <ul class="list-disc list-inside mt-1">
                    <?php foreach ($errors as $error): ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="editar.php?id=<?= $lead->getId() ?>" enctype="multipart/form-data"
            class="card space-y-5 p-6 sm:p-8">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="nom" class="<?= $classeLabel ?>">Nom *</label>
                    <input type="text" id="nom" name="contacte[nom]" value="<?= e($valors['nom']) ?>" class="<?= $classeInput ?>">
                </div>
                <div>
                    <label for="email" class="<?= $classeLabel ?>">Correu electrònic *</label>
                    <input type="email" id="email" name="contacte[email]" value="<?= e($valors['email']) ?>" class="<?= $classeInput ?>">
                </div>
                <div>
                    <label for="telefon" class="<?= $classeLabel ?>">Telèfon</label>
                    <input type="text" id="telefon" name="contacte[telefon]" value="<?= e($valors['telefon']) ?>" class="<?= $classeInput ?>">
                </div>
                <div>
                    <label for="empresa" class="<?= $classeLabel ?>">Empresa</label>
                    <input type="text" id="empresa" name="contacte[empresa]" value="<?= e($valors['empresa']) ?>" class="<?= $classeInput ?>">
                </div>
            </div>

            <fieldset>
                <legend class="<?= $classeLabel ?>">Serveis</legend>
                <div class="flex flex-wrap gap-4 text-sm text-slate-700">
                    <?php foreach (Lead::SERVEIS as $servei): ?>
                        <label class="inline-flex items-center gap-2">
                            <input type="checkbox" name="serveis[]" value="<?= e($servei) ?>"
                                <?= in_array($servei, $valors['serveis'], true) ? 'checked' : '' ?>
                                class="h-4 w-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                            <?= e($servei) ?>
                        </label>
                    <?php endforeach; ?>
                </div>
            </fieldset>

            <div>
                <label for="pressupost" class="<?= $classeLabel ?>">Pressupost (€) *</label>
                <input type="text" id="pressupost" name="pressupost" value="<?= e((string) $valors['pressupost']) ?>" class="<?= $classeInput ?>">
            </div>

            <div>
                <label for="missatge" class="<?= $classeLabel ?>">Missatge</label>
                <textarea id="missatge" name="missatge" rows="4" class="<?= $classeInput ?>"><?= e($valors['missatge']) ?></textarea>
            </div>

            <div>
                <label for="document" class="<?= $classeLabel ?>">Document</label>
                <?php if (!empty($lead->getDocument())): ?>
                    <p class="text-sm text-slate-600 mb-2">
                        Document actual:
                        <a href="../pujades/<?= e($lead->getDocument()) ?>" class="text-brand-700 hover:underline"><?= e($lead->getDocument()) ?></a>
                    </p>
                <?php endif; ?>
                <input type="file" id="document" name="document" class="block w-full text-sm text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-brand-50 file:px-3 file:py-1.5 file:text-sm file:font-semibold file:text-brand-700">
                <p class="text-xs text-slate-400 mt-1">Opcional. Si en tries un, substituirà l'actual (JPG, PNG o PDF, màxim 2 MB).</p>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="lead.php?id=<?= $lead->getId() ?>" class="btn btn-outline">
                    Cancel·lar
                </a>
                <button type="submit" class="btn btn-primary">
                    Desar canvis
                </button>
            </div>
        </form>
    <?php endif; ?>

</main>

<?php require_once __DIR__ . '/../../vistes/dashboardPeu.php';
