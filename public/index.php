<?php

use App\Model\Lead;

require_once __DIR__ . '/../config/bootstrap.php';

//Comprovem si el formulari ha sigut correcte
$formularioEnviado = $_GET['enviat'] ?? 0;

//Arrepleguem errors i dades enviades (old)
$errorsFormulario = $_SESSION['errors'] ?? [];
$old    = $_SESSION['old'] ?? [
        'nom' => '', 'email' => '', 'telefon' => '', 'empresa' => '',
        'serveis' => [], 'pressupost' => '', 'missatge' => '', 'termes' => ''
    ];

//Netegem les dades de la sessió
unset($_SESSION['errors']);
unset($_SESSION['old']);

require_once __DIR__ . '/../vistes/capcalera.php';
?>

<main class="relative flex-1">
    <!-- Fons decoratiu -->
    <div class="pointer-events-none absolute inset-x-0 top-0 -z-10 h-[28rem] bg-gradient-to-b from-brand-100/70 via-brand-50/40 to-transparent"></div>

    <div class="mx-auto grid max-w-5xl gap-10 px-4 py-10 sm:px-6 lg:grid-cols-5 lg:py-16">

        <!-- Presentació -->
        <section class="space-y-6 lg:col-span-2 lg:pt-4">
            <span class="badge border-brand-200 bg-white text-brand-700">
                <span class="h-1.5 w-1.5 rounded-full bg-brand-500 animate-pulse"></span>
                Resposta en menys de 24 h
            </span>
            <h1 class="font-display text-4xl font-bold leading-tight tracking-tight text-slate-900 sm:text-5xl">
                Explica'ns el teu <span class="text-brand-600">projecte</span>
            </h1>
            <p class="text-base leading-relaxed text-slate-600">
                Omple el formulari i el nostre equip comercial et prepararà una proposta a mida, sense compromís.
            </p>

            <ul class="space-y-3 text-sm text-slate-700">
                <?php foreach (['Pressupost detallat i sense sorpreses', 'Un comercial assignat al teu cas', 'Web, apps, SEO i cloud'] as $punt): ?>
                    <li class="flex items-center gap-3">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-brand-600 text-white">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        <?= e($punt) ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>

        <!-- Formulari -->
        <section class="space-y-4 lg:col-span-3">

            <?php if ($formularioEnviado): ?>
                <div class="alert alert-ok">
                    <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    <div>
                        <p class="font-semibold">Sol·licitud enviada correctament!</p>
                        <p class="text-emerald-700">Ens posarem en contacte amb tu molt prompte.</p>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (!empty($errorsFormulario)): ?>
                <div class="alert alert-error">
                    <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M5.07 19h13.86c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.34 16c-.77 1.33.19 3 1.73 3z"/></svg>
                    <div>
                        <p class="font-semibold">Cal que revises les dades del formulari:</p>
                        <ul class="mt-1 list-inside list-disc text-rose-700">
                            <?php foreach ($errorsFormulario as $error): ?>
                                <li><?= e($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            <?php endif; ?>

            <form method="POST" action="processar_lead.php" enctype="multipart/form-data" class="card space-y-6 p-6 sm:p-8">

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label for="nom" class="label">Nom i cognoms <span class="text-brand-600">*</span></label>
                        <input type="text" id="nom" name="contacte[nom]" value="<?= e($old['nom']) ?>" placeholder="Joan Garcia" maxlength="100" required class="input">
                    </div>
                    <div>
                        <label for="email" class="label">Email <span class="text-brand-600">*</span></label>
                        <input type="email" id="email" name="contacte[email]" value="<?= e($old['email']) ?>" placeholder="nom@empresa.com" maxlength="150" required class="input">
                    </div>
                    <div>
                        <label for="telefon" class="label">Telèfon <span class="font-normal normal-case text-slate-400">(opcional)</span></label>
                        <input type="tel" id="telefon" name="contacte[telefon]" value="<?= e($old['telefon']) ?>" placeholder="600 123 456" maxlength="20" class="input">
                    </div>
                    <div>
                        <label for="empresa" class="label">Empresa <span class="font-normal normal-case text-slate-400">(opcional)</span></label>
                        <input type="text" id="empresa" name="contacte[empresa]" value="<?= e($old['empresa']) ?>" placeholder="Nom de la companyia" maxlength="100" class="input">
                    </div>
                </div>

                <fieldset>
                    <legend class="label">Serveis d'interés</legend>
                    <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                        <?php foreach (Lead::SERVEIS as $servei): ?>
                            <label class="cursor-pointer">
                                <input type="checkbox" name="serveis[]" value="<?= e($servei) ?>" class="peer sr-only"
                                    <?= in_array($servei, $old['serveis'], true) ? 'checked' : '' ?>>
                                <span class="flex items-center justify-center rounded-xl border border-slate-200 bg-slate-50/60 px-3 py-2.5 text-sm font-medium text-slate-700 transition hover:border-brand-300 peer-checked:border-brand-500 peer-checked:bg-brand-50 peer-checked:text-brand-700 peer-focus-visible:ring-4 peer-focus-visible:ring-brand-500/20">
                                    <?= e($servei) ?>
                                </span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </fieldset>

                <div>
                    <label for="pressupost" class="label">Pressupost estimat <span class="text-brand-600">*</span></label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 font-medium text-slate-400">€</span>
                        <input type="number" id="pressupost" name="pressupost" value="<?= e($old['pressupost']) ?>" placeholder="5000" min="1" step="0.01" required class="input pl-9">
                    </div>
                </div>

                <div>
                    <label for="missatge" class="label">Descripció del projecte</label>
                    <textarea id="missatge" name="missatge" rows="4" placeholder="Què necessites, terminis, funcionalitats clau..." class="input resize-y"><?= e($old['missatge']) ?></textarea>
                </div>

                <div>
                    <label for="document" class="label">Document de requisits <span class="font-normal normal-case text-slate-400">(opcional)</span></label>
                    <input id="document" name="document" type="file" accept=".pdf,.jpg,.jpeg,.png"
                        class="block w-full rounded-xl border-2 border-dashed border-slate-200 bg-slate-50/60 p-3 text-sm text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-brand-50 file:px-3 file:py-1.5 file:text-sm file:font-semibold file:text-brand-700 hover:border-brand-300">
                    <p class="mt-1.5 text-xs text-slate-400">PDF, JPG o PNG · màxim 2 MB</p>
                </div>

                <label class="flex cursor-pointer items-start gap-3">
                    <input type="checkbox" name="termes" <?= $old['termes'] ? 'checked' : '' ?> class="mt-0.5 h-4 w-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                    <span class="text-xs leading-relaxed text-slate-600">
                        Accepte que TechLeads utilitze estes dades exclusivament per a contactar-me i gestionar esta sol·licitud.
                    </span>
                </label>

                <button type="submit" class="btn btn-primary w-full py-3 sm:w-auto">
                    Enviar sol·licitud
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </button>
            </form>
        </section>
    </div>
</main>

<?php require_once __DIR__ . '/../vistes/peu.php';
