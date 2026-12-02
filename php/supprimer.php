<?php

header('Content-Type: application/json; charset=utf-8');

$fichier = __DIR__ . '/../data/taches.json';

// Récupérer les données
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

// Mémoriser le nombre de tâches
$nombreAvant = count($taches);

// Supprimer la tâche correspondante
$taches = array_values(array_filter(
    $taches,
    function ($tache) use ($donnees) {
        return $tache['id'] !== $donnees['id'];
    }
));

// Vérifier si une tâche a été supprimée
if (count($taches) === $nombreAvant) {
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
        'message' => 'Erreur lors de la suppression.'
    ]);
    exit;
}

echo json_encode([
    'success' => true,
    'message' => 'Tâche supprimée avec succès.'
]);

?>