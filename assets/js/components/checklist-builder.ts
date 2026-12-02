export class ChecklistBuilder {
    constructor() {
        this.initialize();
    }

    private initialize(): void {
        document.addEventListener("click", this.handleClick);
    }

    private handleClick = (event: MouseEvent): void => {
        const target = event.target as HTMLElement;
        const button = target.closest<HTMLElement>(".addChecklistBtn");

        if (!button) {
            return;
        }

        console.log("Bouton addChecklist cliqué");
    };
}
