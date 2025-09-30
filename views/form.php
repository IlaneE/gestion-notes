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
                        <label for="content" class="form-label">
                            Contenu *
                            <small id="editor-status" class="text-muted"></small>
                        </label>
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
    let simplemde;
    let formElement;
    
    // Initialisation après chargement complet de la page
    window.addEventListener('load', function() {
        // Obtenir les éléments
        formElement = document.querySelector('form');
        const contentTextarea = document.getElementById('content');
        
        if (!formElement || !contentTextarea) {
            console.error('Éléments du formulaire non trouvés');
            return;
        }
        
        // Initialiser SimpleMDE si disponible
        if (typeof SimpleMDE !== 'undefined') {
            try {
                simplemde = new SimpleMDE({
                    element: contentTextarea,
                    spellChecker: false,
                    status: false,
                    placeholder: "Rédigez votre note ici... Vous pouvez utiliser Markdown pour le formatage.",
                    toolbar: [
                        "bold", "italic", "heading", "|",
                        "quote", "unordered-list", "ordered-list", "|",
                        "link", "image", "|",
                        "preview", "side-by-side", "fullscreen", "|",
                        "guide"
                    ]
                });
                
                console.log('✅ SimpleMDE initialisé avec succès');
                
                // Mettre à jour le statut
                const statusElement = document.getElementById('editor-status');
                if (statusElement) {
                    statusElement.textContent = '(Éditeur Markdown activé)';
                    statusElement.className = 'text-success';
                }
                
                // Synchronisation continue (plus robuste)
                setInterval(synchronizeEditor, 500);
                
            } catch (error) {
                console.error('❌ Erreur SimpleMDE:', error);
                simplemde = null;
            }
        } else {
            console.warn('⚠️ SimpleMDE non disponible, utilisation du textarea standard');
            const statusElement = document.getElementById('editor-status');
            if (statusElement) {
                statusElement.textContent = '(Textarea standard)';
                statusElement.className = 'text-warning';
            }
        }
        
        // Ajouter l'événement de soumission APRÈS l'initialisation
        setupFormSubmission();
    });
    
    // Fonction de synchronisation
    function synchronizeEditor() {
        if (simplemde && simplemde.value && document.getElementById('content')) {
            try {
                document.getElementById('content').value = simplemde.value();
            } catch (error) {
                console.error('Erreur de synchronisation:', error);
            }
        }
    }
    
    // Configuration de la soumission du formulaire
    function setupFormSubmission() {
        if (!formElement) return;
        
        // Utiliser une approche différente : modifier les valeurs AVANT que le navigateur ne traite la soumission
        formElement.addEventListener('submit', function(e) {
            try {
                // Synchronisation finale forcée
                if (simplemde && typeof simplemde.value === 'function') {
                    const editorContent = simplemde.value();
                    document.getElementById('content').value = editorContent;
                }
                
                // Validation
                const title = document.getElementById('title').value.trim();
                const content = document.getElementById('content').value.trim();
                
                if (!title) {
                    alert('Le titre est obligatoire !');
                    e.preventDefault();
                    return false;
                }
                
                if (!content) {
                    alert('Le contenu est obligatoire !');
                    e.preventDefault();
                    return false;
                }
                
                // Tout est OK, laisser la soumission se faire
                console.log('✅ Formulaire validé et prêt pour soumission');
                
                // Ne pas empêcher la soumission par défaut
                return true;
                
            } catch (error) {
                console.error('❌ Erreur lors de la validation:', error);
                alert('Une erreur est survenue. Veuillez recharger la page.');
                e.preventDefault();
                return false;
            }
        });
        
        // Événement de sauvegarde avant déchargement de la page (sécurité)
        window.addEventListener('beforeunload', function() {
            synchronizeEditor();
        });
    }
    
    // Fonction utilitaire pour synchronisation manuelle (debugging)
    function forceSync() {
        synchronizeEditor();
        console.log('Synchronisation forcée effectuée');
    }
</script>


<?php include 'footer.php'; ?>