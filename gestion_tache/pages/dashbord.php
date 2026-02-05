<div class="container py-5">
    <h2 class="mb-4">Tableau de bord des tâches</h2>

    <div class="row g-4">

        <!-- Total des tâches -->
        <div class="col-md-3">
            <div class="card text-white bg-primary h-100">
                <div class="card-body text-center">
                    <h5 class="card-title">Total des tâches</h5>
                    <p class="display-5"><?= $stats['total'] ?></p>
                </div>
            </div>
        </div>

        <!-- Tâches terminées -->
        <div class="col-md-3">
            <div class="card text-white bg-success h-100">
                <div class="card-body text-center">
                    <h5 class="card-title">Tâches terminées</h5>
                    <p class="display-5"><?= $stats['terminée'] ?></p>
                </div>
            </div>
        </div>

        <!-- Pourcentage de tâches terminées -->
        <div class="col-md-3">
            <div class="card text-white bg-info h-100">
                <div class="card-body text-center">
                    <h5 class="card-title">Pourcentage terminé</h5>
                    <p class="display-5"><?= $stats['pourcentage'] ?>%</p>
                </div>
            </div>
        </div>

        <!-- Tâches en retard -->
        <div class="col-md-3">
            <div class="card text-white bg-danger h-100">
                <div class="card-body text-center">
                    <h5 class="card-title">Tâches en retard</h5>
                    <p class="display-5"><?= $stats['retard'] ?></p>
                </div>
            </div>
        </div>

    </div>
</div>