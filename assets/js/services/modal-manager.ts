export class ModalManager {
    // Conteneur permanent dans lequel le HTML de la modale est injecté.
    private container: HTMLElement;

    constructor() {
        this.container = document.createElement("div");
        this.container.className = "modal-container";

        document.body.appendChild(this.container);
    }

    /**
     * Ouvre une modale à partir du HTML fourni par le serveur.
     */
    public open(content: string): HTMLElement | null {
        this.setContent(content);

        return this.container.querySelector<HTMLElement>(".modal-content");
    }

    /**
     * Remplace le contenu HTML de la modale.
     */
    public setContent(content: string): HTMLElement | null {
        this.container.innerHTML = content;

        this.bindEvents();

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
     */
    private bindEvents(): void {
        const closeButton =
            this.container.querySelector<HTMLElement>("[data-modal-close]");

        const overlay = this.container.querySelector<HTMLElement>(
            "[data-modal-overlay]",
        );

        closeButton?.addEventListener("click", () => {
            this.close();
        });

        overlay?.addEventListener("click", (event) => {
            if (event.target === overlay) {
                this.close();
            }
        });

        document.removeEventListener("keydown", this.onKeyDown);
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
