<?php
/**
 * Point d'entrée principal de l'application
 * Gestionnaire de Notes - PHP avec Router MVC
 */

// Gestion des erreurs
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Démarrage de session pour les messages flash
session_start();

// Inclusion du router
require_once __DIR__ . '/router.php';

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

// Initialiser et lancer le router
try {
    $router = new Router();
    $router->dispatch();
    
} catch (Exception $e) {
    // Gestion des erreurs globales
    error_log('Erreur dans l\'application: ' . $e->getMessage());
    $_SESSION['flash_message'] = 'Une erreur est survenue. Veuillez réessayer.';
    $_SESSION['flash_type'] = 'error';
    
    // Rediriger vers la page d'accueil en cas d'erreur
    header('Location: /');
    exit;
}
?>