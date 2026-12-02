// ======================================
// UI.JS
// Gestion de l'affichage
// ======================================

// Sélectionner le conteneur des tâches
const listeTaches = document.getElementById("liste-taches");

// Afficher les tâches
function afficherTaches(taches) {

    if (!listeTaches) return;

    listeTaches.innerHTML = "";

    if (taches.length === 0) {
        listeTaches.innerHTML = `
            <p class="message-vide">
                Aucune tâche disponible.
            </p>
        `;
        return;
    }

    taches.forEach(tache => {

        const element = document.createElement("div");

        element.className = "tache-card";

        element.innerHTML = `
            <div class="tache-infos">
                <h3></h3>
                <p class="description"></p>

                <span class="priorite"></span>
                <span class="statut"></span>

                <p class="date"></p>
            </div>

            <div class="tache-actions">
                <button class="btn-modifier">
                    Modifier
                </button>

                <button class="btn-supprimer">
                    Supprimer
                </button>
            </div>
        `;

        // Insérer les textes sans interpréter du HTML fourni
        element.querySelector("h3").textContent = tache.titre;
        element.querySelector(".description").textContent =
            tache.description || "";

        element.querySelector(".priorite").textContent =
            "Priorité : " + tache.priorite;

        element.querySelector(".statut").textContent =
            "Statut : " + tache.statut;

        element.querySelector(".date").textContent =
            "Échéance : " + (tache.date_echeance || "Non définie");

        // Ajouter les événements
        element.querySelector(".btn-modifier").addEventListener(
            "click",
            () => demanderModification(tache)
        );

        element.querySelector(".btn-supprimer").addEventListener(
            "click",
            () => demanderSuppression(tache.id)
        );

        listeTaches.appendChild(element);
    });
}

// Afficher un message
function afficherMessage(message) {
    alert(message);
}