export class ModalManager {
    // Conteneur permanent dans lequel le HTML de la modale est injecté.
    private container: HTMLElement;

    constructor() {
        // Création du conteneur une seule fois lors de l'instanciation
        // du gestionnaire.
        this.container = document.createElement("div");
        this.container.className = "modal-container";

        document.body.appendChild(this.container);
    }

    /**
     * Ouvre une modale à partir du HTML fourni par le serveur.
     *
     * Le ModalManager ne construit pas le HTML de la modale.
     * Celui-ci est généré côté Symfony/Twig.
     *
     * @param content HTML complet de la modale
     * @returns Le contenu de la modale ou null si celui-ci est introuvable
     */
    public open(content: string): HTMLElement | null {
        // Injecte le HTML généré par Twig dans le conteneur.
        this.container.innerHTML = content;

        // Configure les interactions de fermeture.
        this.bindEvents();

        // Retourne le contenu de la modale afin que le code appelant
        // puisse accéder au formulaire et à ses champs.
        return this.container.querySelector<HTMLElement>(".modal-content");
    }

    /**
     * Ferme la modale actuellement affichée.
     */
    public close(): void {
        document.removeEventListener("keydown", this.onKeyDown);
        this.container.innerHTML = "";
    }

    /**
     * Configure les événements liés à la fermeture de la modale.
     *
     * La fermeture peut être déclenchée :
     * - par le bouton de fermeture ;
     * - en cliquant sur l'overlay, en dehors du contenu.
     */
    private bindEvents(): void {
        const closeButton =
            this.container.querySelector<HTMLElement>("[data-modal-close]");

        const overlay = this.container.querySelector<HTMLElement>(
            "[data-modal-overlay]",
        );

        // Fermeture via le bouton "Fermer".
        closeButton?.addEventListener("click", () => {
            this.close();
        });

        // Fermeture en cliquant sur l'overlay.
        //
        // On vérifie que la cible du clic est bien l'overlay lui-même
        // afin d'éviter de fermer la modale lorsqu'on clique à l'intérieur
        // de .modal-content.
        overlay?.addEventListener("click", (event) => {
            if (event.target === overlay) {
                this.close();
            }
        });
        // Fermeture avec la touche Escape.
        document.addEventListener("keydown", this.onKeyDown);
    }
    /**
     * Gère les touches du clavier lorsque la modale est ouverte.
     */
    private onKeyDown = (event: KeyboardEvent): void => {
        if (event.key === "Escape") {
            this.close();
        }
    };
}
