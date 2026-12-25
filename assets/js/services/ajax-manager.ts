import type { ComponentManager, ManagedComponent } from "./component-manager";
import { ModalManager } from "./modal-manager";
import { FlashManager } from "./flash-manager";

export class AjaxManager implements ManagedComponent {
    private readonly modalManager: ModalManager;
    private readonly flashManager: FlashManager;
    private readonly componentManager: ComponentManager;
    private container: ParentNode = document;

    constructor(
        modalManager: ModalManager,
        flashManager: FlashManager,
        componentManager: ComponentManager,
    ) {
        this.modalManager = modalManager;
        this.flashManager = flashManager;
        this.componentManager = componentManager;
    }

    public initialize(container: ParentNode = document): void {
        this.container = container;

        this.container.addEventListener("click", this.handleClick);
        this.container.addEventListener("submit", this.handleSubmit);
    }

    public destroy(): void {
        this.container.removeEventListener("click", this.handleClick);
        this.container.removeEventListener("submit", this.handleSubmit);
    }

    private handleClick = async (event: Event): Promise<void> => {
        const target = event.target;

        if (!(target instanceof Element)) {
            return;
        }

        const link = target.closest<HTMLAnchorElement>(
            '[data-ajax-modal="true"]',
        );

        if (!link) {
            return;
        }

        event.preventDefault();

        try {
            const response = await fetch(link.href, {
                headers: {
                    "X-Requested-With": "XMLHttpRequest",
                },
            });

            if (!response.ok) {
                throw new Error("Impossible de charger la modale.");
            }

            const html = await response.text();
            const modalContent = this.modalManager.open(html);

            if (modalContent) {
                await this.componentManager.initializeComponent(
                    "colorGrid",
                    modalContent,
                );
            }
        } catch (error) {
            console.error(error);
            this.flashManager.error("Impossible de charger le formulaire.");
        }
    };

    private handleSubmit = async (event: Event): Promise<void> => {
        const target = event.target;

        if (!(target instanceof HTMLFormElement)) {
            return;
        }

        if (target.dataset.ajaxForm !== "true") {
            return;
        }

        event.preventDefault();

        const form = target;
        const submitButton =
            form.querySelector<HTMLButtonElement>('[type="submit"]');

        if (submitButton?.disabled) {
            return;
        }

        if (submitButton) {
            submitButton.disabled = true;
        }

        form.setAttribute("aria-busy", "true");

        try {
            const response = await fetch(form.action, {
                method: form.method || "POST",
                body: new FormData(form),
                headers: {
                    "X-Requested-With": "XMLHttpRequest",
                },
            });

            const html = await response.text();

            if (response.status === 422) {
                this.modalManager.setContent(html);
                return;
            }

            if (!response.ok) {
                throw new Error("Erreur lors de l'enregistrement.");
            }

            const targetSelector = form.dataset.ajaxTarget;

            if (targetSelector) {
                const parser = new DOMParser();
                const documentResponse = parser.parseFromString(
                    html,
                    "text/html",
                );

                const newElement =
                    documentResponse.querySelector(targetSelector);

                const currentElement = document.querySelector(targetSelector);

                if (!newElement || !currentElement) {
                    throw new Error(`Élément introuvable : ${targetSelector}`);
                }

                currentElement.replaceWith(newElement);
            }

            this.modalManager.close();

            this.flashManager.success(
                form.dataset.ajaxSuccess || "Enregistrement effectué.",
            );
        } catch (error) {
            console.error(error);

            this.flashManager.error(
                "Une erreur est survenue lors de l'enregistrement.",
            );
        } finally {
            if (submitButton?.isConnected) {
                submitButton.disabled = false;
            }

            if (form.isConnected) {
                form.removeAttribute("aria-busy");
            }
        }
    };
}
