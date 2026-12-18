import { createColumn } from "./createColumn";
import { KanbanService } from "./KanbanService";

export function initBoardPage(root: HTMLElement): void {
    const element = root.querySelector<HTMLElement>(".kanban-columns");

    if (!element) {
        return;
    }

    const columnsContainer: HTMLElement = element;
    const service = new KanbanService(root);

    const btnAddColumn = document.createElement("button");
    btnAddColumn.type = "button";
    btnAddColumn.className = "btn btnAddColumn";
    btnAddColumn.textContent = "+ Ajouter une colonne";

    btnAddColumn.addEventListener("click", async () => {
        btnAddColumn.disabled = true;

        try {
            await createColumn(columnsContainer, service);
            columnsContainer.appendChild(btnAddColumn);
        } catch (error) {
            console.error(error);
        } finally {
            btnAddColumn.disabled = false;
        }
    });

    columnsContainer.appendChild(btnAddColumn);

    async function loadColumns(): Promise<void> {
        try {
            const columns = await service.getColumns();

            for (const column of columns) {
                await createColumn(columnsContainer, service, column);
            }

            columnsContainer.appendChild(btnAddColumn);
        } catch (error) {
            console.error(error);
        }
    }

    void loadColumns();
}
