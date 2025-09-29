<?php
require_once __DIR__ . '/db.php';

/**  
 * Modèle pour la gestion des notes 
 */

class NoteModel {
    private $db;
    
    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }
    
    /**
     * Créer une nouvelle note
     * @param string $title
     * @param string $content
     * @return bool
     */
    public function create($title, $content) {
        error_log('DEBUG: NoteModel::create() appelée avec title="' . $title . '"');
        
        try {
            $sql = "INSERT INTO notes (title, content) VALUES (:title, :content)";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':title', $title, PDO::PARAM_STR);
            $stmt->bindParam(':content', $content, PDO::PARAM_STR);
            
            error_log('DEBUG: Exécution de la requête SQL...');
            $result = $stmt->execute();
            
            error_log('DEBUG: Résultat de execute(): ' . ($result ? 'true' : 'false'));
            
            if ($result) {
                $lastId = $this->db->lastInsertId();
                error_log('DEBUG: Note créée avec ID: ' . $lastId);
            }
            
            return $result;
        } catch (PDOException $e) {
            error_log('DEBUG: Erreur PDO lors de la création de la note: ' . $e->getMessage());
            error_log('Erreur lors de la création de la note: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Récupérer toutes les notes
     * @return array
     */
    public function getAll() {
        try {
            $sql = "SELECT * FROM notes ORDER BY created_at DESC";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log('Erreur lors de la récupération des notes: ' . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Récupérer une note par son ID
     * @param int $id
     * @return array|false
     */
    public function getById($id) {
        try {
            $sql = "SELECT * FROM notes WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log('Erreur lors de la récupération de la note: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Mettre à jour une note
     * @param int $id
     * @param string $title
     * @param string $content
     * @return bool
     */
    public function update($id, $title, $content) {
        try {
            $sql = "UPDATE notes SET title = :title, content = :content WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->bindParam(':title', $title, PDO::PARAM_STR);
            $stmt->bindParam(':content', $content, PDO::PARAM_STR);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log('Erreur lors de la mise à jour de la note: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Supprimer une note
     * @param int $id
     * @return bool
     */
    public function delete($id) {
        try {
            $sql = "DELETE FROM notes WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log('Erreur lors de la suppression de la note: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Rechercher des notes par titre ou contenu
     * @param string $search
     * @return array
     */
    public function search($search) {
        try {
            $sql = "SELECT * FROM notes WHERE title LIKE :search OR content LIKE :search ORDER BY created_at DESC";
            $stmt = $this->db->prepare($sql);
            $searchTerm = '%' . $search . '%';
            $stmt->bindParam(':search', $searchTerm, PDO::PARAM_STR);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log('Erreur lors de la recherche: ' . $e->getMessage());
            return [];
        }
    }
}
?>