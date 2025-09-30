<?php
require_once __DIR__ . '/../models/noteModel.php';

/**
 * Contrôleur pour la gestion des notes
 */
class NoteController {
    private $noteModel;
    
    public function __construct() {
        $this->noteModel = new NoteModel();
    }
    
    /**
     * Afficher la liste de toutes les notes
     */
    public function index() {
        $notes = $this->noteModel->getAll();
        include __DIR__ . '/../views/notes.php';
    }
    
    /**
     * Afficher le formulaire de création d'une note
     */
    public function create() {
        include __DIR__ . '/../views/form.php';
    }
    
    /**
     * Enregistrer une nouvelle note
     */
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = trim($_POST['title'] ?? '');
            $content = trim($_POST['content'] ?? '');
            
            // Validation
            if (empty($title) || empty($content)) {
                $error = 'Le titre et le contenu sont obligatoires.';
                include __DIR__ . '/../views/form.php';
                return;
            }
            
            if (strlen($title) > 255) {
                $error = 'Le titre ne peut pas dépasser 255 caractères.';
                include __DIR__ . '/../views/form.php';
                return;
            }
            
            // Création de la note
            if ($this->noteModel->create($title, $content)) {
                $this->redirectWithMessage('/', 'Note créée avec succès !', 'success');
            } else {
                $error = 'Erreur lors de la création de la note.';
                include __DIR__ . '/../views/form.php';
            }
        }
    }
    
    /**
     * Afficher le formulaire d'édition d'une note
     */
    public function edit($id) {
        $note = $this->noteModel->getById($id);
        
        if (!$note) {
            $this->redirectWithMessage('/', 'Note introuvable.', 'error');
            return;
        }
        
        include __DIR__ . '/../views/form.php';
    }
    
    /**
     * Mettre à jour une note
     */
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = intval($_POST['id'] ?? 0);
            $title = trim($_POST['title'] ?? '');
            $content = trim($_POST['content'] ?? '');
            
            // Validation
            if ($id <= 0) {
                $this->redirectWithMessage('/', 'ID invalide.', 'error');
                return;
            }
            
            if (empty($title) || empty($content)) {
                $note = $this->noteModel->getById($id);
                $error = 'Le titre et le contenu sont obligatoires.';
                include __DIR__ . '/../views/form.php';
                return;
            }
            
            if (strlen($title) > 255) {
                $note = $this->noteModel->getById($id);
                $error = 'Le titre ne peut pas dépasser 255 caractères.';
                include __DIR__ . '/../views/form.php';
                return;
            }
            
            // Mise à jour de la note
            if ($this->noteModel->update($id, $title, $content)) {
                $this->redirectWithMessage('/', 'Note mise à jour avec succès !', 'success');
            } else {
                $note = $this->noteModel->getById($id);
                $error = 'Erreur lors de la mise à jour de la note.';
                include __DIR__ . '/../views/form.php';
            }
        }
    }
    
    /**
     * Supprimer une note
     */
    public function delete($id) {
        if ($this->noteModel->delete($id)) {
            $this->redirectWithMessage('/', 'Note supprimée avec succès !', 'success');
        } else {
            $this->redirectWithMessage('/', 'Erreur lors de la suppression de la note.', 'error');
        }
    }
    
    /**
     * Rechercher des notes
     */
    public function search() {
        $query = trim($_GET['q'] ?? '');
        
        if (!empty($query)) {
            $notes = $this->noteModel->search($query);
        } else {
            $notes = $this->noteModel->getAll();
        }
        
        include __DIR__ . '/../views/notes.php';
    }
    
    /**
     * Redirection avec message flash
     */
    private function redirectWithMessage($url, $message, $type = 'info') {
        session_start();
        $_SESSION['flash_message'] = $message;
        $_SESSION['flash_type'] = $type;
        
        // Convertir les URLs simples pour le serveur PHP intégré
        if ($url === '/') {
            $url = 'index.php';
        } elseif (!str_starts_with($url, 'http') && !str_starts_with($url, 'index.php')) {
            $url = 'index.php?route=' . ltrim($url, '/');
        }
        
        header('Location: ' . $url);
        exit;
    }
}
?>