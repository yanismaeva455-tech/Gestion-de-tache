// ======================================
// SCRIPT.JS
// Programme principal
// ======================================

// Stockage temporaire des tâches récupérées
let toutesLesTaches = [];

// Charger les tâches
async function chargerTaches() {

    try {
        const resultat = await obtenirTaches();

        toutesLesTaches = resultat.data || [];

        afficherTaches(toutesLesTaches);

    } catch (erreur) {
        afficherMessage(
            "Impossible de charger les tâches : " + erreur.message
        );
    }
}

// Ajouter une nouvelle tâche
async function creerTache(event) {

    event.preventDefault();

    const formulaire = document.getElementById("form-tache");

    const tache = {
        titre: document.getElementById("titre").value.trim(),

        description: document.getElementById("description").value.trim(),

        priorite: document.getElementById("priorite").value,

        statut: document.getElementById("statut").value,

        date_echeance: document.getElementById("date-echeance").value
    };

    if (!tache.titre) {
        afficherMessage("Veuillez saisir un titre.");
        return;
    }

    try {

        await ajouterTache(tache);

        afficherMessage("Tâche ajoutée avec succès !");

        formulaire.reset();

        await chargerTaches();

    } catch (erreur) {
        afficherMessage("Erreur : " + erreur.message);
    }
}

// Modifier une tâche
async function demanderModification(tache) {

    const nouveauTitre = prompt(
        "Modifier le titre :",
        tache.titre
    );

    if (nouveauTitre === null) return;

    if (!nouveauTitre.trim()) {
        afficherMessage("Le titre ne peut pas être vide.");
        return;
    }

    try {

        await modifierTache(tache.id, {
            titre: nouveauTitre.trim()
        });

        afficherMessage("Tâche modifiée avec succès !");

        await chargerTaches();

    } catch (erreur) {
        afficherMessage("Erreur : " + erreur.message);
    }
}

// Supprimer une tâche
async function demanderSuppression(id) {

    const confirmation = confirm(
        "Voulez-vous vraiment supprimer cette tâche ?"
    );

    if (!confirmation) return;

    try {

        await supprimerTache(id);

        afficherMessage("Tâche supprimée avec succès !");

        await chargerTaches();

    } catch (erreur) {
        afficherMessage("Erreur : " + erreur.message);
    }
}

// Recherche des tâches
function rechercherTaches() {

    const recherche = document
        .getElementById("recherche")
        .value.toLowerCase();

    const resultats = toutesLesTaches.filter(tache => {

        return (
            tache.titre.toLowerCase().includes(recherche) ||
            (tache.description || "").toLowerCase().includes(recherche)
        );

    });

    afficherTaches(resultats);
}

// Filtrer les tâches par statut
function filtrerTaches() {

    const statutChoisi = document.getElementById("filtre-statut").value;

    let resultats = toutesLesTaches;

    if (statutChoisi !== "tous") {

        resultats = toutesLesTaches.filter(
            tache => tache.statut === statutChoisi
        );

    }

    afficherTaches(resultats);
}

// Initialisation
document.addEventListener("DOMContentLoaded", () => {

    const formulaire = document.getElementById("form-tache");

    if (formulaire) {
        formulaire.addEventListener("submit", creerTache);
    }

    const recherche = document.getElementById("recherche");

    if (recherche) {
        recherche.addEventListener("input", rechercherTaches);
    }

    const filtre = document.getElementById("filtre-statut");

    if (filtre) {
        filtre.addEventListener("change", filtrerTaches);
    }

    chargerTaches();
});