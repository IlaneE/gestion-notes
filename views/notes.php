<?php $pageTitle = 'Toutes les notes'; ?>
<?php include 'header.php'; ?>

<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Mes Notes</h1>
            <a href="index.php?route=create" class="btn btn-primary">
                + Nouvelle note
            </a>
        </div>
        
        <!-- Barre de recherche -->
        <div class="search-form">
            <form method="GET" action="index.php" class="d-flex">
                <input type="hidden" name="route" value="search">
                <input type="text" class="form-control me-2" name="q" 
                       placeholder="Rechercher dans les notes..." 
                       value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>">
                <button type="submit" class="btn btn-outline-secondary">Rechercher</button>
                <?php if (isset($_GET['q']) && !empty($_GET['q'])): ?>
                    <a href="index.php" class="btn btn-outline-danger ms-2">Effacer</a>
                <?php endif; ?>
            </form>
        </div>
        
        <?php if (isset($_GET['q']) && !empty($_GET['q'])): ?>
            <div class="alert alert-info">
                Résultats de recherche pour : <strong><?php echo htmlspecialchars($_GET['q']); ?></strong>
                (<?php echo count($notes); ?> note(s) trouvée(s))
            </div>
        <?php endif; ?>
        
        <?php if (empty($notes)): ?>
            <div class="empty-state">
                <h4>Aucune note trouvée</h4>
                <p>Commencez par créer votre première note !</p>
                <a href="index.php?route=create" class="btn btn-primary">Créer une note</a>
            </div>
        <?php else: ?>
            <div class="row">
                <?php foreach ($notes as $note): ?>
                    <div class="col-md-6 col-lg-4 mb-3">
                        <div class="card note-card h-100">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($note['title']); ?></h5>
                                <div class="note-content">
                                    <p class="card-text text-muted">
                                        <?php echo nl2br(htmlspecialchars(substr($note['content'], 0, 150))); ?>
                                        <?php if (strlen($note['content']) > 150): ?>...<?php endif; ?>
                                    </p>
                                </div>
                                <small class="text-muted">
                                    Créée le <?php echo date('d/m/Y à H:i', strtotime($note['created_at'])); ?>
                                </small>
                            </div>
                            <div class="card-footer bg-transparent">
                                <div class="btn-group w-100">
                                    <a href="index.php?route=edit&id=<?php echo $note['id']; ?>" 
                                       class="btn btn-outline-warning btn-sm">Modifier</a>
                                    <a href="index.php?route=delete&id=<?php echo $note['id']; ?>" 
                                       class="btn btn-outline-danger btn-sm"
                                       onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette note ?')">Supprimer</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'footer.php'; ?>