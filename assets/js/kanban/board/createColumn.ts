import { createCard } from "./createCard";
import {
    getColNumber,
    incrementColNumber,
    resetCardNumber,
} from "../shared/state";
import { focusWithAnimation } from "../shared/dom";
import { KanbanService } from "./KanbanService";
import type { KanbanColumnData } from "./KanbanService";

export async function createColumn(
    columnsContainer: HTMLElement,
    service: KanbanService,
    columnData?: KanbanColumnData,
): Promise<void> {
    let column: KanbanColumnData;

    if (columnData) {
        column = columnData;
    } else {
        const title = `Colonne ${getColNumber()}`;

        try {
            column = await service.createColumn(title);
        } catch (error) {
            console.error(error);
            return;
        }
    }

    const newColumn = document.createElement("div");
    newColumn.className = "grid-column";
    newColumn.draggable = true;
    newColumn.dataset.columnId = String(column.id);
    newColumn.dataset.columnUuid = column.uuid;

    const titleInput = document.createElement("input");
    titleInput.className = "column-title-input";
    titleInput.value = column.title;
    titleInput.placeholder = "Titre de la colonne";

    let previousTitle = column.title;

    titleInput.addEventListener("blur", async () => {
        const title = titleInput.value.trim();

        if (!title || title === previousTitle) {
            titleInput.value = previousTitle;
            return;
        }

        try {
            await service.updateColumn(column.id, title);
            previousTitle = title;
        } catch (error) {
            console.error(error);
            titleInput.value = previousTitle;
        }
    });

    const cardsContainer = document.createElement("div");
    cardsContainer.className = "cards-container";

    const btnAddCard = document.createElement("button");
    btnAddCard.type = "button";
    btnAddCard.className = "btn btn-sm btnAddCard";
    btnAddCard.textContent = "+ Ajouter carte";

    btnAddCard.addEventListener("click", async () => {
        await createCard(cardsContainer, service, column.id);
    });

    newColumn.appendChild(titleInput);
    newColumn.appendChild(cardsContainer);
    newColumn.appendChild(btnAddCard);

    columnsContainer.appendChild(newColumn);

    incrementColNumber();
    resetCardNumber();

    for (const card of column.cards) {
        await createCard(cardsContainer, service, column.id, card);
    }

    if (!columnData) {
        requestAnimationFrame(() => {
            newColumn.scrollIntoView({
                behavior: "smooth",
                block: "center",
            });

            focusWithAnimation(titleInput);
        });
    }
}
