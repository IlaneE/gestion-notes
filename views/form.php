<?php $pageTitle = isset($note) ? 'Modifier la note' : 'Nouvelle note'; ?>
<?php include 'header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card note-card">
            <div class="card-body">
                <h2 class="card-title"><?php echo isset($note) ? 'Modifier la note' : 'Créer une nouvelle note'; ?></h2>
                <form method="POST" action="index.php">
                    <?php if (isset($note)): ?>
                        <input type="hidden" name="action" value="update">
                        <input type="hidden" name="id" value="<?php echo htmlspecialchars($note['id']); ?>">
                    <?php else: ?>
                        <input type="hidden" name="action" value="store">
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <label for="title" class="form-label">Titre de la note *</label>
                        <input type="text" 
                               class="form-control" 
                               id="title" 
                               name="title" 
                               required 
                               maxlength="255"
                               value="<?php echo isset($note) ? htmlspecialchars($note['title']) : ''; ?>"
                               placeholder="Entrez le titre de votre note">
                    </div>
                    
                    <div class="mb-3">
                        <label for="content" class="form-label">Contenu *</label>
                        <textarea class="form-control" 
                                  id="content" 
                                  name="content" 
                                  required 
                                  rows="10"
                                  placeholder="Rédigez le contenu de votre note... (Support Markdown)"><?php echo isset($note) ? htmlspecialchars($note['content']) : ''; ?></textarea>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="index.php" class="btn btn-secondary">
                            ← Retour
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <?php echo isset($note) ? 'Mettre à jour' : 'Créer la note'; ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Initialisation de SimpleMDE
    var simplemde = new SimpleMDE({ 
        element: document.getElementById("content"),
        spellChecker: false,          // plus discret pour débuter
        status: false,                // cache la barre de statut
        placeholder: "Rédigez votre note ici... Vous pouvez utiliser Markdown pour le formatage.",
        toolbar: ["bold", "italic", "heading", "|", "quote", "unordered-list", "ordered-list", "|", "link", "image", "|", "preview", "side-by-side", "fullscreen", "|", "guide"]
    });
</script>


<?php include 'footer.php'; ?>