<?php

header('Content-Type: application/json; charset=utf-8');

// Chemin du fichier JSON
$fichier = __DIR__ . '/../data/taches.json';

// Vérifier si le fichier existe
if (!file_exists($fichier)) {
    echo json_encode([
        'success' => true,
        'data' => []
    ]);
    exit;
}

// Lire le contenu
$contenu = file_get_contents($fichier);

// Transformer JSON en tableau PHP
$taches = json_decode($contenu, true);

// Vérifier les données
if (!is_array($taches)) {
    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Erreur lors de la lecture des tâches.'
    ]);
    exit;
}

// Retourner les tâches
echo json_encode([
    'success' => true,
    'data' => $taches
]);

?>