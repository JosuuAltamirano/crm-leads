<?php

require_once __DIR__ . '/../../config/bootstrap.php';

requereixLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: leads.php');
    exit;
}

$notaId = (int) ($_POST['nota_id'] ?? 0);
$leadId = (int) ($_POST['lead_id'] ?? 0);

try {
    $nota = $notaId > 0 ? $notaDAO->findById($notaId) : null;

    // Només l'administrador o l'autor de la nota la poden eliminar
    $potEliminar = $nota !== null && (
        ($_SESSION['rol'] ?? '') === 'administrador'
        || $nota->getUsuariId() === (int) $_SESSION['usuari_id']
    );

    if ($potEliminar) {
        $notaDAO->delete($notaId);
        $leadId = $nota->getLeadId();
        $_SESSION['missatge_nota'] = 'Nota eliminada.';
    } else {
        $_SESSION['error_nota'] = 'No pots eliminar esta nota.';
    }
} catch (PDOException $e) {
    error_log($e->getMessage());
    $_SESSION['error_nota'] = 'No s\'ha pogut eliminar la nota.';
}

header('Location: lead.php?id=' . $leadId . '#notes');
exit;
