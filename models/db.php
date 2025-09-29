<?php
/**
 * Configuration et connexion à la base de données SQLite
 */
class Database {
    private $pdo;
    private $dbPath = __DIR__ . '/../notes.sqlite';
    
    public function __construct() {
        try {
            $this->pdo = new PDO('sqlite:' . $this->dbPath);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->createTable();
        } catch (PDOException $e) {
            die('Erreur de connexion à la base de données: ' . $e->getMessage());
        }
    }
    
    /**
     * Création de la table notes si elle n'existe pas
     */
    private function createTable() {
        $sql = "CREATE TABLE IF NOT EXISTS notes (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title VARCHAR(255) NOT NULL,
            content TEXT NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )";
        
        $this->pdo->exec($sql);
    }
    
    /**
     * Retourne l'instance PDO
     */
    public function getConnection() {
        return $this->pdo;
    }
}
?>