 <?php
require_once 'requette.php';

/* =========================
   AJOUT D’UNE TÂCHE
   ========================= */
if (isset($_POST['action'])&& $_POST['action']=='ajouter') {
    addTache(
        $_POST['titre'],
        $_POST['description'],
        $_POST['priorite'],
        $_POST['date_limite'],
        $_POST['responsable']
    );
    header("Location: ../index.php?page=indextache");
    exit;
}

/* =========================
   SUPPRESSION D’UNE TÂCHE
   ========================= */
if (isset($_GET['supprimer'])) {
    deleteTache($_GET['supprimer']);
    header("Location: ../index.php?page=indextache");
    exit;
}

/* =========================
   CHANGEMENT DE STATUT
   ========================= */
if (isset($_GET['statut'])) {
    changerStatut($_GET['statut']);
    header("Location: ../index.php?page=indextache");
    exit;
}

/* =========================
   MODIFICATION D’UNE TÂCHE
   ========================= */
if (isset($_POST['action'])&& $_POST['action']=='modifier') {
    updateTache(
        $_POST['id'],
        $_POST['titre'],
        $_POST['description'],
        $_POST['priorite'],
        $_POST['date_limite']
    );
    header("Location: ../index.php?page=indextache");
    exit;
}
