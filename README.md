# 📝 Gestionnaire de Notes

## Présentation de l'application

**Gestionnaire de Notes** est une application web moderne développée en PHP permettant de créer, modifier, supprimer et rechercher des notes personnelles. L'application offre une interface utilisateur élégante et responsive avec support du markdown pour la mise en forme des notes.

### Fonctionnalités principales :
- ✏️ **Création de notes** avec titre et contenu
- 🔍 **Recherche** dans les notes (titre et contenu)
- ✂️ **Édition** et suppression des notes existantes
- 📱 **Interface responsive** adaptée aux mobiles et tablettes (normalement, vu que j'ai essayer sur ma tablette et mon téléphone)
- 🎨 **Interface moderne** avec design gradient et animations (C'est beau, c'est cool)
- 📄 **Support Markdown** pour la mise en forme du texte
- 💾 **Stockage SQLite** pour une base de données légère
- 🔄 **Messages flash** pour le feedback utilisateur

## Pré-requis

### Logiciels nécessaires :
- **PHP 7.4 ou supérieur** avec les extensions :
  - PDO (PHP Data Objects)
  - SQLite3
- **Serveur web** (Apache, Nginx, ou serveur PHP intégré) (merci gpt pour l'info)
- **Navigateur web moderne** (Chrome, Firefox, Safari, Edge) (tout ça ?!)

### Extensions PHP requises :
```bash
php -m | grep -i pdo
php -m | grep -i sqlite
```

## Instructions d'installation et de lancement

### 1. Clonage du projet
```bash
git clone https://github.com/IlaneE/gestion-notes.git
cd gestion-notes
```

### 2. Configuration de la base de données
```bash
# Créer la base de données SQLite
sqlite3 notes.sqlite < database.sql
```

### 3. Configuration du serveur

#### Option A : Serveur PHP intégré (recommandé pour le développement)
```bash
php -S localhost:8000
```

#### Option B : Serveur Apache/Nginx
- Placez le dossier dans votre répertoire web (htdocs, www, etc.)
- Configurez un virtual host pointant vers le dossier du projet

### 4. Accès à l'application
Ouvrez votre navigateur et accédez à :
- **Serveur PHP intégré** : `http://localhost:8000`
- **Serveur local** : `http://localhost/gestion-notes`

## Captures d'écran de l'application

### Page d'accueil - Liste des notes
![Liste des notes](docs/screenshots/notes-list.png)
*Interface principale montrant la liste des notes avec possibilité de recherche*

### Création/Édition d'une note
![Formulaire de note](docs/screenshots/note-form.png)
*Formulaire de création/édition avec éditeur de texte enrichi*

### Recherche de notes
![Recherche](docs/screenshots/search-results.png)
*Résultats de recherche avec mise en évidence des termes trouvés*

## Arborescence du projet

```
gestion-notes/
├── 📄 database.sql           # Structure et données de la base SQLite
├── 🏠 index.php             # Point d'entrée principal (routeur)
├── 🗄️ notes.sqlite          # Base de données SQLite
├── 📖 README.md             # Documentation du projet
├── 📁 assets/               # Ressources statiques
│   ├── 🎨 css/
│   │   ├── simplemde.min.css # Styles pour l'éditeur Markdown
│   │   └── style.css         # Styles personnalisés de l'application
│   └── 📜 js/               # Scripts JavaScript (si nécessaire)
├── 🎮 controllers/          # Contrôleurs MVC
│   └── noteController.php    # Logique métier des notes
├── 📊 models/               # Modèles de données
│   ├── db.php               # Configuration de la base de données
│   └── noteModel.php        # Modèle des notes (CRUD)
└── 👁️ views/                # Vues et templates
    ├── footer.php           # Pied de page
    ├── form.php            # Formulaire de création/édition
    ├── header.php          # En-tête et navigation
    └── notes.php           # Liste des notes
```

## Architecture technique

### Modèle MVC (Model-View-Controller)
- **Models** : Gestion des données et interactions avec SQLite
- **Views** : Templates PHP pour l'affichage
- **Controllers** : Logique métier et traitement des requêtes

### Technologies utilisées
- **Backend** : PHP 7.4+ avec PDO
- **Base de données** : SQLite3
- **Frontend** : HTML5, CSS3 (avec variables CSS), JavaScript
- **Styles** : CSS Grid, Flexbox, animations CSS
- **Éditeur** : SimpleMDE pour le support Markdown

## Fonctionnalités avancées

### Sécurité
- Protection contre les injections SQL (prepared statements)
- Échappement des données utilisateur (htmlspecialchars)
- Gestion des erreurs avec logs

### Interface utilisateur
- Design responsive adaptatif
- Animations et transitions fluides
- Messages flash pour le feedback
- Recherche en temps réel
- Interface moderne avec dégradés

### Performance
- Index sur les colonnes de recherche
- Base de données SQLite optimisée
- CSS minifié et optimisé

## Développement futur

### Fonctionnalités prévues :
- 🔐 Système d'authentification utilisateur
- 📁 Catégories et tags pour organiser les notes
- 📄 Export des notes en PDF
- 🔗 Partage de notes via lien
- 🌙 Mode sombre/clair
- 📱 Application mobile (PWA)

## Auteur et équipe

**Développé par :**
- **Nom** : Ilane
- **Équipe** : Eklère
- **Projet** : Gestionnaire de Notes PHP/SQLite

---

*Application développée dans le cadre d'un projet de gestion de contenu personnel.*