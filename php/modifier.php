<?php

header('Content-Type: application/json; charset=utf-8');

$fichier = __DIR__ . '/../data/taches.json';

// Récupérer les données envoyées
$donnees = json_decode(file_get_contents('php://input'), true);

// Vérifier l'identifiant
if (!is_array($donnees) || empty($donnees['id'])) {
    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'Identifiant manquant.'
    ]);
    exit;
}

// Lire les tâches
$taches = json_decode(file_get_contents($fichier), true);

if (!is_array($taches)) {
    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Impossible de lire les tâches.'
    ]);
    exit;
}

$trouve = false;

// Rechercher la tâche
foreach ($taches as &$tache) {

    if ($tache['id'] === $donnees['id']) {

        // Modifier les informations envoyées
        foreach (['titre', 'description', 'priorite', 'statut', 'date_echeance'] as $champ) {

            if (isset($donnees[$champ])) {
                $tache[$champ] = $donnees[$champ];
            }
        }

        $trouve = true;
        break;
    }
}

unset($tache);

// Vérifier si la tâche existe
if (!$trouve) {
    http_response_code(404);

    echo json_encode([
        'success' => false,
        'message' => 'Tâche introuvable.'
    ]);
    exit;
}

// Enregistrer les modifications
$resultat = file_put_contents(
    $fichier,
    json_encode($taches, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
    LOCK_EX
);

if ($resultat === false) {
    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Erreur lors de la modification.'
    ]);
    exit;
}

echo json_encode([
    'success' => true,
    'message' => 'Tâche modifiée avec succès.'
]);

?>