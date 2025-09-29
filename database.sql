-- Structure de la db pour l'app de gestion des notes

-- Table des notes
CREATE TABLE IF NOT EXISTS notes (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Index pour opti les recherches
CREATE INDEX IF NOT EXISTS idx_notes_title ON notes(title);
CREATE INDEX IF NOT EXISTS idx_notes_created_at ON notes(created_at);

-- Données d'exemple
INSERT OR IGNORE INTO notes (id, title, content, created_at) VALUES 
(1, 'Première note', 'Ceci est le contenu de ma première note de test.', '2025-09-29 10:00:00'),
(2, 'Note avec Markdown', '# Titre principal\n\nCeci est une note avec du **texte en gras** et de l''*italique*.\n\n## Liste à puces\n- Premier élément\n- Deuxième élément\n- Troisième élément', '2025-09-29 11:30:00'),
(3, 'Idées pour le projet', 'Liste des fonctionnalités à implémenter :\n\n1. Système d''authentification\n2. Catégories pour les notes\n3. Export en PDF\n4. Partage de notes', '2025-09-29 14:15:00');