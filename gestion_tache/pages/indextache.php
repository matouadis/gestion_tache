 <h1 class="text-center mb-4">Gestion des Tâches</h1>

        <!-- ==== FORMULAIRE AJOUT / MODIFICATION ==== -->
        <div class="card mb-4 col-md-6 offset-3">
            <div class="card-header bg-primary text-white">
                <?= $tache_a_modifier ? "Modifier une tâche" : "Ajouter une tâche" ?>
            </div>

            <div class="card-body">
            
                <form method="POST" action="traitement/action.php">

                    <input type="hidden" name="action" value="<?= $tache_a_modifier ? "modifier" : "ajouter" ?>">

                    <?php if ($tache_a_modifier): ?>
                        <input type="hidden" name="id" value="<?= $tache_a_modifier['id'] ?>">
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label">Titre</label>
                        <input type="text" class="form-control" name="titre" required
                            value="<?= $tache_a_modifier['titre'] ?? '' ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="3"><?= $tache_a_modifier['description'] ?? '' ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Prioriter</label>
                        <select class="form-select" name="priorite">
                            <option value="BaSse" <?= isset($tache_a_modifier) && $tache_a_modifier['Prioriter'] == "BaSse" ? "selected" : "" ?>>Basse</option>
                            <option value="Moyenne" <?= isset($tache_a_modifier) && $tache_a_modifier['Prioriter'] == "Moyenne" ? "selected" : "" ?>>Moyenne</option>
                             <option value="Haute" <?= isset($tache_a_modifier) && $tache_a_modifier['Prioriter'] == "Haute" ? "selected" : "" ?>>Haute</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Date Limite</label>
                        <input type='text' class="form-control" name="date_limite" placeholder='aaaa-mm-jj' ><?= $tache_a_modifier['Datelimite'] ?? '' ?></input>
                    </div>
                    <input type="hidden" name="statut" value="Terminée">
                    <input type="hidden" name="responsable" value="yamal">
                    <button type="submit" class="btn btn-success">
                        <?= $tache_a_modifier ? "Enregistrer les modifications" : "Ajouter la tâche" ?>
                    </button>

                    <?php if ($tache_a_modifier): ?>
                        <a href="index.php" class="btn btn-secondary">Annuler</a>
                    <?php endif; ?>

                </form>
            </div>
        </div>

        <!-- ==== LISTE DES TÂCHES ==== -->
        <h2 class="mb-3">Liste des tâches</h2>

        <div class="row">
            <?php foreach ($taches as $tache): ?>
                <div class="col-md-4">
                    <div class="card mb-3 shadow-sm">
                        <div class="card-body">
                           <span class='badge bg-danger'><?= $tache['responsable'] ?></span>
                           <hr>
                            <h5 class="card-title">
                                <?= htmlspecialchars($tache['titre']) ?>
                            </h5>

                            <p class="card-text">
                                <?= htmlspecialchars($tache['description']) ?>
                            </p>

                            <span class="badge bg-<?= $tache['statut'] == "terminée" ? "success" : "warning" ?>">
                                <?= $tache['statut'] ?>
                            </span>
                            <span class='badge bg-primary'><?= $tache['date_limite'] ?></span>
                            <span class='badge bg-warning text-dark'><?= $tache['priorite'] ?></span>
                            <hr>

                            <a href="?modifier=<?= $tache['id'] ?>" class="btn btn-sm btn-primary">
                                Modifier
                            </a>

                            <a href="?supprimer=<?= $tache['id'] ?>"
                                class="btn btn-sm btn-danger"
                                onclick="return confirm('Supprimer cette tâche ?');">
                                Supprimer
                            </a>

                        </div>
                      </div>
                </div>
            <?php endforeach; ?>
        </div>


