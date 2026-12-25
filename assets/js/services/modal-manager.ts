export class ModalManager {
    private containers: HTMLElement[] = [];

    /**
     * Ouvre une nouvelle modale à partir du HTML fourni par le serveur.
     */
    public open(content: string): HTMLElement | null {
        const container = document.createElement("div");
        container.className = "modal-container";

        document.body.appendChild(container);
        this.containers.push(container);

        return this.setContent(content, container);
    }

    /**
     * Remplace le contenu de la dernière modale ouverte.
     */
    public setContent(
        content: string,
        container: HTMLElement | null = this.getCurrentContainer(),
    ): HTMLElement | null {
        if (!container) {
            return null;
        }

        container.innerHTML = content;

        const overlay = container.querySelector<HTMLElement>(
            "[data-modal-overlay]",
        );

        if (overlay) {
            overlay.style.zIndex = String(
                1000 + this.containers.length,
            );
        }

        this.bindEvents(container);

        return container.querySelector<HTMLElement>(".modal-content");
    }

    /**
     * Ferme la dernière modale ouverte.
     */
    public close(): void {
        const container = this.containers.pop();

        if (!container) {
            return;
        }

        container.remove();

        document.removeEventListener("keydown", this.onKeyDown);

        if (this.containers.length > 0) {
            document.addEventListener("keydown", this.onKeyDown);
        }
    }

    /**
     * Récupère le conteneur de la dernière modale ouverte.
     */
    private getCurrentContainer(): HTMLElement | null {
        return this.containers[this.containers.length - 1] ?? null;
    }

    /**
     * Configure les événements liés à la fermeture de la modale.
     */
    private bindEvents(container: HTMLElement): void {
        const closeButton =
            container.querySelector<HTMLElement>("[data-modal-close]");

        const overlay = container.querySelector<HTMLElement>(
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
     * Gère les touches du clavier lorsque les modales sont ouvertes.
     */
    private onKeyDown = (event: KeyboardEvent): void => {
        if (event.key === "Escape") {
            this.close();
        }
    };
}
