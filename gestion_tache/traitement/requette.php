<?php
/****************************************
 * MINI PROJET PHP L2 – GESTION DES TÂCHES
 * Stockage : fichier JSON
 ****************************************/

define('FICHIER_JSON', __DIR__ . '/tache.json');

/* =========================
   AJOUT D’UNE TÂCHE
   (remplace addAssurance)
   ========================= */
function addTache($titre, $description, $priorite, $date_limite, $responsable){
    $taches = file_exists(FICHIER_JSON)
        ? json_decode(file_get_contents(FICHIER_JSON), true)
        : [];

    $taches[] = [
        "id" => time(),
        "titre" => $titre,
        "description" => $description,
        "priorite" => $priorite,
        "statut" => "à faire",
        "date_creation" => date("Y-m-d"),
        "date_limite" => $date_limite,
        "responsable" => $responsable
    ];

    file_put_contents(FICHIER_JSON, json_encode($taches, JSON_PRETTY_PRINT));
}

/* =========================
   SUPPRIMER UNE TÂCHE
   (remplace deleteAssurance)
   ========================= */
function deleteTache($id){
    $taches = json_decode(file_get_contents(FICHIER_JSON), true);

    $taches = array_filter($taches, function($tache) use ($id){
        return $tache['id'] != $id;
    });

    file_put_contents(FICHIER_JSON, json_encode(array_values($taches), JSON_PRETTY_PRINT));
}

/* =========================
   MODIFIER UNE TÂCHE
   (remplace updateAssurance)
   ========================= */
function updateTache($id, $titre, $description, $priorite, $date_limite){
    $taches = json_decode(file_get_contents(FICHIER_JSON), true);

    foreach($taches as &$tache){
        if($tache['id'] == $id && $tache['statut'] != "terminée"){
            $tache['titre'] = $titre;
            $tache['description'] = $description;
            $tache['priorite'] = $priorite;
            $tache['date_limite'] = $date_limite;
        }
    }

    file_put_contents(FICHIER_JSON, json_encode($taches, JSON_PRETTY_PRINT));
}

/* =========================
   AFFICHER TOUTES LES TÂCHES
   (remplace getAllAssurance)
   ========================= */
function getAllTaches(){
    if(!file_exists(FICHIER_JSON)){
        return [];
    }
    return json_decode(file_get_contents(FICHIER_JSON), true);
}

/* =========================
   RÉCUPÉRER UNE TÂCHE
   (remplace getAssurance)
   ========================= */
function getTache($id){
    $taches = getAllTaches();

    foreach($taches as $tache){
        if($tache['id'] == $id){
            return $tache;
        }
    }
    return null;
}

/* =========================
   CHANGEMENT DE STATUT
   ========================= */
function changerStatut($id){
    $taches = getAllTaches();

    foreach($taches as &$tache){
        if($tache['id'] == $id){
            if($tache['statut'] == "à faire"){
                $tache['statut'] = "en cours";
            }elseif($tache['statut'] == "en cours"){
                $tache['statut'] = "terminée";
            }
        }
    }

    file_put_contents(FICHIER_JSON, json_encode($taches, JSON_PRETTY_PRINT));
}

/* =========================
   TÂCHE EN RETARD ?
   ========================= */
function isEnRetard($tache){
    return $tache['statut'] != "terminée"
        && strtotime($tache['date_limite']) < time();
}


function statsTaches() {
    $taches = getAllTaches(); // récupère toutes les tâches depuis le JSON
    $total = count($taches);
    $terminees = 0;
    $retard = 0;

    foreach($taches as $tache){
        if($tache['statut'] === "terminée") {
            $terminees++;
        }
        // Détection des tâches en retard
        if($tache['statut'] !== "terminée" && strtotime($tache['date_limite']) < time()){
            $retard++;
        }
    }

    // Calcul du pourcentage terminé
    $pourcentage = $total > 0 ? round(($terminees / $total) * 100, 2) : 0;

    return [
        "total" => $total,
        "terminée" => $terminees,
        "pourcentage" => $pourcentage,
        "retard" => $retard
    ];
}
?>


