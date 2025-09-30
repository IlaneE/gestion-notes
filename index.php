<?php
/**
 * Point d'entrée principal de l'application
 * Gestionnaire de Notes - PHP Procédural avec PDO
 */

// Gestion des erreurs
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Démarrage de session pour les messages flash
session_start();

// Inclusion du contrôleur et du modèle
require_once __DIR__ . '/controllers/noteController.php';
require_once __DIR__ . '/models/noteModel.php';

// Récupération de l'action demandée
$action = $_GET['action'] ?? $_POST['action'] ?? 'index';
$id = intval($_GET['id'] ?? 0);

// Instanciation du contrôleur
$noteController = new NoteController();

// Gestion des messages flash
function displayFlashMessage() {
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        $type = $_SESSION['flash_type'] ?? 'info';
        
        $alertClass = match($type) {
            'success' => 'alert-success',
            'error' => 'alert-danger',
            'warning' => 'alert-warning',
            default => 'alert-info'
        };
        
        echo '<div class="alert ' . $alertClass . ' alert-dismissible fade show" role="alert">';
        echo htmlspecialchars($message);
        echo '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
        echo '</div>';
        
        // Supprimer le message après affichage
        unset($_SESSION['flash_message']);
        unset($_SESSION['flash_type']);
    }
}

// Routage des actions
try {
    switch ($action) {
        case 'index':
        default:
            $notes = (new NoteModel())->getAll();
            include __DIR__ . '/views/notes.php';
            break;
            
        case 'create':
            include __DIR__ . '/views/form.php';
            break;
            
        case 'store':
            $noteController->store();
            break;
            
        case 'edit':
            if ($id > 0) {
                $noteController->edit($id);
            } else {
                header('Location: index.php');
                exit;
            }
            break;
            
        case 'update':
            $noteController->update();
            break;
            
        case 'delete':
            if ($id > 0) {
                $noteController->delete($id);
            } else {
                header('Location: index.php');
                exit;
            }
            break;
            
        case 'search':
            $noteController->search();
            break;
    }
    
} catch (Exception $e) {
    // Gestion des erreurs
    error_log('Erreur dans l\'application: ' . $e->getMessage());
    $_SESSION['flash_message'] = 'Une erreur est survenue. Veuillez réessayer.';
    $_SESSION['flash_type'] = 'error';
    header('Location: index.php');
    exit;
}
?>