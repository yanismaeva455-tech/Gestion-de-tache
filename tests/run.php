
<?php

echo "=== TESTS DU PROJET TASKFLOW ===\n";

$racine = dirname(__DIR__);

$testsReussis = 0;
$testsEchoues = 0;

function verifier($condition, $message) {
    global $testsReussis, $testsEchoues;

    if ($condition) {
        echo "[OK] $message\n";
        $testsReussis++;
    } else {
        echo "[ECHEC] $message\n";
        $testsEchoues++;
    }
}

// 1. Vérifier les fichiers PHP
$fichiers = [
    'php/ajouter.php',
    'php/modifier.php',
    'php/supprimer.php',
    'php/lire.php'
];

foreach ($fichiers as $fichier) {
    verifier(
        file_exists($racine . '/' . $fichier),
        "Présence de $fichier"
    );
}

// 2. Vérifier le fichier JSON
$cheminJSON = $racine . '/data/taches.json';

verifier(
    file_exists($cheminJSON),
    "Présence du fichier taches.json"
);

if (file_exists($cheminJSON)) {
    $contenu = file_get_contents($cheminJSON);
    $taches = json_decode($contenu, true);

    verifier(
        json_last_error() === JSON_ERROR_NONE,
        "Le fichier JSON est valide"
    );

    verifier(
        is_array($taches),
        "Les données JSON sont un tableau"
    );

    // 3. Vérifier les tâches enregistrées
    if (is_array($taches)) {
        $champsObligatoires = [
            'id',
            'titre',
            'description',
            'priorite',
            'statut',
            'date_echeance'
        ];

        foreach ($taches as $index => $tache) {
            $structureCorrecte = is_array($tache);

            foreach ($champsObligatoires as $champ) {
                if (!array_key_exists($champ, $tache ?? [])) {
                    $structureCorrecte = false;
                    break;
                }
            }

            verifier(
                $structureCorrecte,
                "Structure de la tâche numéro " . ($index + 1)
            );
        }
    }
}

// Résultat final
echo "\n=== RESULTAT ===\n";
echo "Tests réussis : $testsReussis\n";
echo "Tests échoués : $testsEchoues\n";

if ($testsEchoues > 0) {
    exit(1);
}

echo "Tous les tests sont réussis !\n";
