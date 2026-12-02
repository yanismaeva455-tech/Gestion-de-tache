// ======================================
// API.JS
// Communication entre JavaScript et PHP
// ======================================

// Adresse du dossier PHP
const API_BASE = document.body.dataset.apiBase || "../php";

// Fonction générale pour envoyer des requêtes
async function envoyerRequete(fichier, options = {}) {
    try {
        const reponse = await fetch(`${API_BASE}/${fichier}`, {
            headers: {
                "Content-Type": "application/json"
            },
            ...options
        });

        const resultat = await reponse.json();

        if (!reponse.ok || resultat.success === false) {
            throw new Error(resultat.message || "Une erreur est survenue.");
        }

        return resultat;

    } catch (erreur) {
        console.error("Erreur API :", erreur);
        throw erreur;
    }
}

// Récupérer toutes les tâches
async function obtenirTaches() {
    return await envoyerRequete("lire.php");
}

// Ajouter une tâche
async function ajouterTache(tache) {
    return await envoyerRequete("ajouter.php", {
        method: "POST",
        body: JSON.stringify(tache)
    });
}

// Modifier une tâche
async function modifierTache(id, modifications) {
    return await envoyerRequete("modifier.php", {
        method: "POST",
        body: JSON.stringify({
            id: id,
            ...modifications
        })
    });
}

// Supprimer une tâche
async function supprimerTache(id) {
    return await envoyerRequete("supprimer.php", {
        method: "POST",
        body: JSON.stringify({ id: id })
    });
}