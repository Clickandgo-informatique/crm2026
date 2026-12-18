import { initBoardPage } from "./initBoardPage";

export class BoardPageComponent {
    public initialize(container: ParentNode = document): void {
        console.log("BoardPageComponent initialisé");

        const root = container.querySelector<HTMLElement>(
            "[data-component='boardpage']",
        );

        if (!root) {
            console.log("Board Kanban introuvable");
            return;
        }

        console.log("Root Kanban trouvé");

        initBoardPage(root);
    }
}
