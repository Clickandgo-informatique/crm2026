export type FlashType = "success" | "error" | "warning" | "info";

interface FlashOptions {
    duration?: number;
}

export class FlashManager {
    private container: HTMLElement | null = null;

    private readonly defaultDuration = 5000;

    public initialize(): void {
        this.container =
            document.querySelector<HTMLElement>("#flash-container");

        if (!this.container) {
            return;
        }

        this.container.addEventListener("click", this.handleClick);

        this.container
            .querySelectorAll<HTMLElement>("[data-flash]")
            .forEach((flash) => {
                this.scheduleRemoval(flash);
            });
    }

    public show(
        type: FlashType,
        message: string,
        options: FlashOptions = {},
    ): void {
        if (!this.container) {
            return;
        }

        const flash = document.createElement("div");
        flash.className = `flash flash--${type}`;
        flash.dataset.flash = "";
        flash.dataset.flashType = type;
        flash.setAttribute("role", type === "error" ? "alert" : "status");

        const messageElement = document.createElement("div");
        messageElement.className = "flash__message";
        messageElement.textContent = message;

        const closeButton = document.createElement("button");
        closeButton.type = "button";
        closeButton.className = "flash__close";
        closeButton.dataset.flashClose = "";
        closeButton.setAttribute("aria-label", "Fermer la notification");
        closeButton.textContent = "×";

        flash.append(messageElement, closeButton);
        this.container.appendChild(flash);

        this.scheduleRemoval(flash, options.duration);
    }

    public success(message: string, options?: FlashOptions): void {
        this.show("success", message, options);
    }

    public error(message: string, options?: FlashOptions): void {
        this.show("error", message, options);
    }

    public warning(message: string, options?: FlashOptions): void {
        this.show("warning", message, options);
    }

    public info(message: string, options?: FlashOptions): void {
        this.show("info", message, options);
    }

    public destroy(): void {
        this.container?.removeEventListener("click", this.handleClick);
        this.container = null;
    }

    private handleClick = (event: MouseEvent): void => {
        const target = event.target;

        if (!(target instanceof Element)) {
            return;
        }

        const closeButton = target.closest<HTMLElement>("[data-flash-close]");

        if (!closeButton) {
            return;
        }

        const flash = closeButton.closest<HTMLElement>("[data-flash]");

        if (flash) {
            this.remove(flash);
        }
    };

    private scheduleRemoval(
        flash: HTMLElement,
        duration: number = this.defaultDuration,
    ): void {
        if (duration <= 0) {
            return;
        }

        window.setTimeout(() => {
            this.remove(flash);
        }, duration);
    }

    private remove(flash: HTMLElement): void {
        if (!flash.isConnected || flash.classList.contains("flash--leaving")) {
            return;
        }

        flash.classList.add("flash--leaving");

        flash.addEventListener("animationend", () => flash.remove(), {
            once: true,
        });

        window.setTimeout(() => flash.remove(), 300);
    }
}
