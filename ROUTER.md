# Routes de l'application Gestionnaire de Notes

## Routes disponibles

### Pages principales
- `GET /` ou `GET /index` - Liste de toutes les notes
- `GET /create` - Formulaire de création d'une note
- `GET /edit/:id` - Formulaire d'édition d'une note (ex: /edit/1)

### Actions CRUD
- `POST /store` - Enregistrer une nouvelle note
- `POST /update` - Mettre à jour une note existante
- `GET /delete/:id` - Supprimer une note (ex: /delete/1)
- `POST /delete` - Supprimer une note (via formulaire)

### Fonctionnalités
- `GET /search` - Recherche dans les notes (avec paramètre ?q=terme)

## Exemples d'URLs

### Navigation avec serveur PHP intégré
```
http://localhost:8000/                           # Liste des notes
http://localhost:8000/index.php?route=create     # Créer une note
http://localhost:8000/index.php?route=edit&id=5  # Modifier la note #5
http://localhost:8000/index.php?route=delete&id=5 # Supprimer la note #5
http://localhost:8000/index.php?route=search&q=markdown # Rechercher "markdown"
```

### Compatibilité avec l'ancien système
Le router maintient la compatibilité avec l'ancien système basé sur les paramètres `action` :
```
http://localhost:8000/?action=create      # Compatible
http://localhost:8000/?action=edit&id=5   # Compatible
```

## Configuration pour serveur PHP intégré

**Aucune configuration Apache nécessaire !** 

Le système fonctionne directement avec :
```bash
php -S localhost:8000
```

Le router gère automatiquement :
- Le routage via paramètre `route`
- La compatibilité avec l'ancien système
- La gestion des erreurs
- Les redirections

## Avantages du nouveau système

1. **URLs propres et SEO-friendly**
2. **Architecture MVC respectée**
3. **Facilité de maintenance**
4. **Extensibilité pour de nouvelles fonctionnalités**
5. **Compatibilité avec l'ancien système**
6. **Gestion centralisée des routes**
7. **Meilleure organisation du code**