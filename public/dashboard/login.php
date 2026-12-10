<?php

require_once __DIR__ . '/../../config/bootstrap.php';

// Si l'usuari ja està autenticat, anem directament al panell
if (!empty($_SESSION['usuari_id'])) {
    header('Location: leads.php');
    exit;
}

$errorBD = null;
$usuarioValido = true;

// «Recorda'm» només recorda el nom d'usuari per a omplir el camp.
// No inicia sessió sola: una cookie la pot crear qualsevol des del navegador.
$usuari = is_string($_COOKIE['usuari'] ?? null) ? $_COOKIE['usuari'] : '';

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $usuari = trim($_POST['usuari'] ?? '');
        $contrasenya = $_POST['contrasenya'] ?? '';

        $usuariBD = $usuariDAO->findByUsuari($usuari);

        if ($usuariBD !== null && $usuariBD->verificarContrasenya($contrasenya)) {
            session_regenerate_id(true);
            $_SESSION['usuari_id'] = $usuariBD->getId();
            $_SESSION['usuari'] = $usuariBD->getUsuari();
            $_SESSION['rol'] = $usuariBD->getRol();

            if (!empty($_POST['recordam'])) {
                setcookie('usuari', $usuariBD->getUsuari(), time() + 3600 * 24 * 30, '/', secure: false, httponly: true);
            } else {
                setcookie('usuari', '', time() - 3600, '/');
            }

            header('Location: leads.php');
            exit;
        }

        $usuarioValido = false;
    }
} catch (PDOException $e) {
    error_log($e->getMessage());
    $errorBD = 'No s\'ha pogut accedir a la base de dades.';
}

$titol = 'TechLeads · Accés equip';
require __DIR__ . '/../../vistes/head.php';
?>
<body class="min-h-full bg-ink-950 font-sans text-slate-800 antialiased selection:bg-brand-500 selection:text-white">

    <!-- Fons amb degradat -->
    <div class="pointer-events-none fixed inset-0 bg-[radial-gradient(ellipse_at_top,rgba(112,71,255,0.35),transparent_60%)]"></div>

    <main class="relative flex min-h-screen items-center justify-center p-4 sm:p-6">
        <div class="w-full max-w-md space-y-6">

            <div class="space-y-2 text-center">
                <a href="../index.php" class="group inline-flex items-center gap-2.5">
                    <span class="logo-mark h-11 w-11 text-base transition-transform group-hover:-rotate-6">TL</span>
                    <span class="font-display text-2xl font-bold tracking-tight text-white">Tech<span class="text-brand-300">Leads</span></span>
                </a>
                <p class="text-sm text-slate-400">Panell de gestió comercial</p>
            </div>

            <div class="card space-y-5 p-6 sm:p-8">
                <h1 class="font-display text-xl font-bold text-slate-900">Inicia sessió</h1>

                <?php if (!$usuarioValido): ?>
                    <div class="alert alert-error">Usuari o contrasenya incorrectes.</div>
                <?php endif; ?>

                <?php if ($errorBD !== null): ?>
                    <div class="alert alert-error"><?= e($errorBD) ?></div>
                <?php endif; ?>

                <form method="POST" action="login.php" class="space-y-4">
                    <div>
                        <label for="usuari" class="label">Usuari</label>
                        <input type="text" id="usuari" name="usuari" value="<?= e($usuari) ?>" placeholder="Nom d'usuari" autocomplete="username" required class="input">
                    </div>

                    <div>
                        <label for="contrasenya" class="label">Contrasenya</label>
                        <input type="password" id="contrasenya" name="contrasenya" placeholder="••••••••" autocomplete="current-password" required class="input">
                    </div>

                    <label class="flex cursor-pointer items-center gap-2.5">
                        <input type="checkbox" name="recordam" <?= $usuari !== '' ? 'checked' : '' ?> class="h-4 w-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                        <span class="text-sm text-slate-600">Recorda el meu usuari</span>
                    </label>

                    <button type="submit" class="btn btn-primary w-full py-3">Entrar al panell</button>
                </form>

                <!-- Usuaris de demostració (projecte de portfolio) -->
                <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50 p-3 text-xs text-slate-600">
                    <p class="mb-1.5 font-semibold text-slate-500">Usuaris de prova</p>
                    <p><span class="font-mono font-semibold text-brand-700">ana</span> / <span class="font-mono">Comercial2026!</span> · comercial</p>
                    <p><span class="font-mono font-semibold text-brand-700">marc</span> / <span class="font-mono">Admin2026!</span> · administrador</p>
                </div>
            </div>

            <p class="text-center">
                <a href="../index.php" class="text-sm font-medium text-slate-400 hover:text-white">&larr; Tornar al formulari públic</a>
            </p>
        </div>
    </main>

</body>
</html>
