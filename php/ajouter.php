<?php

header('Content-Type: application/json; charset=utf-8');

// Chemin du fichier JSON
$fichier = __DIR__ . '/../data/taches.json';

// Récupérer les données envoyées par JavaScript
$donnees = json_decode(file_get_contents('php://input'), true);

// Vérifier les données
if (!is_array($donnees) || empty(trim($donnees['titre'] ?? ''))) {
    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'Le titre de la tâche est obligatoire.'
    ]);
    exit;
}

// Vérifier l'existence du fichier
if (!file_exists($fichier)) {
    file_put_contents($fichier, '[]');
}

// Lire les tâches existantes
$taches = json_decode(file_get_contents($fichier), true);

if (!is_array($taches)) {
    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Impossible de lire les tâches.'
    ]);
    exit;
}

// Créer une nouvelle tâche
$nouvelleTache = [
    'id' => uniqid(),
    'titre' => trim($donnees['titre']),
    'description' => $donnees['description'] ?? '',
    'priorite' => $donnees['priorite'] ?? 'basse',
    'statut' => $donnees['statut'] ?? 'en cours',
    'date_echeance' => $donnees['date_echeance'] ?? ''
];

// Ajouter la tâche au tableau
$taches[] = $nouvelleTache;

// Enregistrer dans JSON
$resultat = file_put_contents(
    $fichier,
    json_encode($taches, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
    LOCK_EX
);

// Vérifier l'enregistrement
if ($resultat === false) {
    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Erreur lors de l\'enregistrement.'
    ]);
    exit;
}

// Réponse à JavaScript
echo json_encode([
    'success' => true,
    'message' => 'Tâche ajoutée avec succès.',
    'data' => $nouvelleTache
]);

?>