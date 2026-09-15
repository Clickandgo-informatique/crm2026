import { ModalManager } from "../../services/modal-manager";

export class CalendarInteractionManager {
    // Gestionnaire responsable de l'ouverture et de la fermeture des modales.
    private modalManager: ModalManager;

    // Références aux champs du formulaire de l'événement actuellement ouvert.
    private startAtInput: HTMLInputElement | null = null;
    private endAtInput: HTMLInputElement | null = null;
    private checkAllDay: HTMLInputElement | null = null;

    // Heures conservées lorsque le mode "Toute la journée" est activé.
    private savedStartTime: string | null = null;
    private savedEndTime: string | null = null;

    constructor() {
        this.modalManager = new ModalManager();
    }

    /**
     * Initialise les interactions du calendrier.
     */
    public initialize(container: HTMLElement): void {
        container.addEventListener("click", this.onClick.bind(this));
    }

    /**
     * Détermine l'élément du calendrier sur lequel l'utilisateur a cliqué.
     */
    private onClick(event: MouseEvent): void {
        const target = event.target as HTMLElement;

        // Clic sur un créneau vide du calendrier.
        const slot = target.closest<HTMLElement>(".calendar-slot");

        if (slot) {
            this.onSlotClick(slot);
            return;
        }

        // Clic sur un événement existant.
        const calendarEvent = target.closest<HTMLElement>(".calendar-event");

        if (calendarEvent) {
            this.onEventClick(calendarEvent);
        }
    }

    /**
     * Ouvre le formulaire de création d'un événement.
     */
    private async onSlotClick(slot: HTMLElement): Promise<void> {
        const date = slot.dataset.date;
        const time = slot.dataset.time;

        if (!date || !time) {
            console.error("Date ou heure du slot introuvable.", {
                date,
                time,
            });
            return;
        }

        try {
            // Récupère la modale rendue par Symfony/Twig.
            const response = await fetch("/calendar/event/new");

            if (!response.ok) {
                throw new Error(
                    "Impossible de charger le formulaire événement",
                );
            }

            const html = await response.text();

            // Le HTML reçu contient maintenant directement la structure
            // complète de la modale générée par Twig.
            const modal = this.modalManager.open(html);

            if (!modal) {
                console.error("Contenu de la modale introuvable.");
                return;
            }

            // Configure la soumission du formulaire.
            this.bindFormSubmit(modal);

            // Récupère les champs directement dans la modale.
            this.startAtInput = this.getInput(
                modal,
                "#calendar_event_startAt",
                "Date de début",
            );

            this.endAtInput = this.getInput(
                modal,
                "#calendar_event_endAt",
                "Date de fin",
            );

            this.checkAllDay = this.getInput(
                modal,
                "#calendar_event_allDay",
                "Toute la journée",
            );

            // Réinitialise les heures sauvegardées pour cette nouvelle modale.
            this.savedStartTime = null;
            this.savedEndTime = null;

            // Écoute le changement de la case "Toute la journée".
            if (this.checkAllDay) {
                this.checkAllDay.addEventListener(
                    "change",
                    this.onAllDayClick.bind(this),
                );
            }

            // Définit la date et l'heure de début à partir du créneau
            // sélectionné dans le calendrier.
            const startAt = `${date}T${time}`;

            if (this.startAtInput) {
                this.startAtInput.value = startAt;
            }

            // Par défaut, la durée de l'événement est d'une heure.
            if (this.endAtInput) {
                const startDate = new Date(`${date}T${time}`);

                startDate.setHours(startDate.getHours() + 1);

                this.endAtInput.value = this.formatDateTimeLocal(startDate);
            }

            // Conserve l'heure de début pour pouvoir la restaurer
            // lorsque le mode "Toute la journée" sera désactivé.
            this.savedStartTime = time;

            if (this.endAtInput) {
                this.savedEndTime = this.endAtInput.value.substring(11, 16);
            }
        } catch (error) {
            console.error(
                "Erreur lors du chargement du formulaire événement :",
                error,
            );
        }
    }

    /**
     * Gère le clic sur un événement déjà présent dans le calendrier.
     */
    private onEventClick(event: HTMLElement): void {
        console.log("Event", event.dataset.id);
    }

    /**
     * Gère le changement d'état de la case "Toute la journée".
     */
    private onAllDayClick(): void {
        if (!this.checkAllDay) {
            console.error(
                'Champ "Toute la journée" introuvable : #calendar_event_allDay',
            );
            return;
        }

        if (!this.startAtInput) {
            console.error(
                'Champ "Date de début" introuvable : #calendar_event_startAt',
            );
            return;
        }

        if (!this.endAtInput) {
            console.error(
                'Champ "Date de fin" introuvable : #calendar_event_endAt',
            );
            return;
        }

        if (this.checkAllDay.checked) {
            this.enableAllDayMode();
        } else {
            this.disableAllDayMode();
        }
    }

    /**
     * Active le mode "Toute la journée".
     *
     * L'événement commence à 00:00 et se termine le lendemain à 00:00.
     * Les heures précédentes sont sauvegardées afin de pouvoir les restaurer.
     */
    private enableAllDayMode(): void {
        if (!this.startAtInput || !this.endAtInput) {
            return;
        }

        // Sauvegarde les heures actuelles.
        this.savedStartTime = this.startAtInput.value.substring(11, 16);
        this.savedEndTime = this.endAtInput.value.substring(11, 16);

        const startDate = this.startAtInput.value.substring(0, 10);

        if (!startDate) {
            console.error("Date de début introuvable.");
            return;
        }

        // Début de la journée à 00:00.
        this.startAtInput.value = `${startDate}T00:00`;

        // Fin de la journée : minuit du jour suivant.
        const endDate = new Date(`${startDate}T00:00`);

        endDate.setDate(endDate.getDate() + 1);

        this.endAtInput.value = this.formatDateTimeLocal(endDate);
    }

    /**
     * Désactive le mode "Toute la journée".
     *
     * Les heures précédemment sauvegardées sont restaurées.
     */
    private disableAllDayMode(): void {
        if (!this.startAtInput || !this.endAtInput) {
            return;
        }

        const startDate = this.startAtInput.value.substring(0, 10);

        if (!startDate) {
            console.error("Date de début introuvable.");
            return;
        }

        // Utilise les heures sauvegardées.
        // Les valeurs par défaut servent uniquement de sécurité.
        const startTime = this.savedStartTime ?? "09:00";
        const endTime = this.savedEndTime ?? "10:00";

        this.startAtInput.value = `${startDate}T${startTime}`;
        this.endAtInput.value = `${startDate}T${endTime}`;
    }

    /**
     * Recherche un champ dans la modale actuellement ouverte.
     *
     * On limite volontairement la recherche à la modale plutôt qu'au
     * document entier afin d'éviter les sélections globales.
     */
    private getInput(
        modal: HTMLElement,
        selector: string,
        label: string,
    ): HTMLInputElement | null {
        const input = modal.querySelector<HTMLInputElement>(selector);

        if (!input) {
            console.error(`Champ "${label}" introuvable : ${selector}`);
        }

        return input;
    }

    /**
     * Convertit un objet Date au format attendu par un input datetime-local.
     */
    private formatDateTimeLocal(date: Date): string {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, "0");
        const day = String(date.getDate()).padStart(2, "0");
        const hours = String(date.getHours()).padStart(2, "0");
        const minutes = String(date.getMinutes()).padStart(2, "0");

        return `${year}-${month}-${day}T${hours}:${minutes}`;
    }

    /**
     * Configure la soumission AJAX du formulaire contenu dans la modale.
     */
    private bindFormSubmit(modal: HTMLElement): void {
        const form = modal.querySelector<HTMLFormElement>("form");

        if (!form) {
            console.error("Formulaire introuvable dans la modale.");
            return;
        }

        form.addEventListener("submit", async (event) => {
            event.preventDefault();

            const formData = new FormData(form);

            try {
                const response = await fetch(form.action, {
                    method: form.method || "POST",
                    body: formData,
                });

                const responseText = await response.text();

                if (!response.ok) {
                    console.error(
                        "Erreur lors de l'enregistrement de l'événement.",
                        response.status,
                        responseText,
                    );
                    return;
                }
                console.log("Form action :", form.action);
                console.log("Form method :", form.method);
                // Ferme la modale après l'enregistrement.
                this.modalManager.close();

                // Affichage du nouvel événement dans le planning
                document.dispatchEvent(new CustomEvent("calendarEventCreated"));

                // Le calendrier devra être rafraîchi ici lorsque
                // la logique de rechargement des événements sera mise en place.
            } catch (error) {
                console.error("Erreur lors de l'envoi du formulaire :", error);
            }
        });
    }
}
