
<?php

echo "=== VERIFICATION DE LA SYNTAXE PHP ===\n";

$fichiers = array_merge(
    glob(__DIR__ . '/../php/*.php'),
    glob(__DIR__ . '/*.php')
);

$erreurs = 0;

foreach ($fichiers as $fichier) {
    try {
        $code = file_get_contents($fichier);

        // Analyse le code PHP et détecte les erreurs de syntaxe
        token_get_all($code, TOKEN_PARSE);

        echo "[OK] " . basename($fichier) . "\n";

    } catch (ParseError $e) {
        echo "[ERREUR] " . basename($fichier) . " : " . $e->getMessage() . "\n";
        $erreurs++;
    }
}

if ($erreurs > 0) {
    echo "\nDes erreurs de syntaxe ont été détectées.\n";
    exit(1);
}

echo "\nTous les fichiers PHP sont corrects !\n";
