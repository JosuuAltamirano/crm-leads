<?php

use App\Model\Nota;

require_once __DIR__ . '/../../config/bootstrap.php';

requereixLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: leads.php');
    exit;
}

$leadId = (int) ($_POST['lead_id'] ?? 0);
$text = trim(is_string($_POST['text'] ?? null) ? $_POST['text'] : '');

// Validació
$error = null;
if ($text === '') {
    $error = 'La nota no pot estar buida.';
} elseif (mb_strlen($text) > 500) {
    $error = 'La nota no pot superar els 500 caràcters.';
}

try {
    // El lead ha d'existir
    if ($leadId <= 0 || $leadDAO->findById($leadId) === null) {
        header('Location: leads.php');
        exit;
    }

    if ($error === null) {
        $notaDAO->insert(new Nota(
            lead_id: $leadId,
            usuari_id: (int) $_SESSION['usuari_id'],
            text: $text
        ));
        $_SESSION['missatge_nota'] = 'Nota afegida.';
    }
} catch (PDOException $e) {
    error_log($e->getMessage());
    $error = 'No s\'ha pogut guardar la nota.';
}

if ($error !== null) {
    // Tornem el text perquè l'usuari no el perda
    $_SESSION['error_nota'] = $error;
    $_SESSION['text_nota'] = $text;
}

header('Location: lead.php?id=' . $leadId . '#notes');
exit;
