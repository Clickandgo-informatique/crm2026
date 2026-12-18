import { getCardNumber, incrementCardNumber } from "../shared/state";
import { KanbanService } from "./KanbanService";
import type { KanbanCardData } from "./KanbanService";

export async function createCard(
    container: HTMLElement,
    service: KanbanService,
    columnId: number,
    cardData?: KanbanCardData,
): Promise<void> {
    const root = container.closest<HTMLElement>("[data-component='boardpage']");

    let card: KanbanCardData;

    if (cardData) {
        card = cardData;
    } else {
        const title = `Carte ${getCardNumber()}`;

        try {
            card = await service.createCard(columnId, title);
        } catch (error) {
            console.error(error);
            return;
        }
    }

    const cardElement = document.createElement("div");
    cardElement.className = "column-card";
    cardElement.draggable = true;
    cardElement.dataset.cardId = String(card.id);
    cardElement.dataset.cardUuid = card.uuid;

    const cardBody=document.createElement("div");
    cardBody.className="card-body"

    const cardHeader = document.createElement("div");
    cardHeader.className = "kanban-card-header";

    const cardIsCompleted = document.createElement("input");
    cardIsCompleted.type = "checkbox";
    cardIsCompleted.className="card-is-completed"
    cardIsCompleted.title="Marquer comme achevée"

    const cardToArchiveBtn = document.createElement("a");
    cardToArchiveBtn.className = "card-to-archive-btn";
    cardToArchiveBtn.innerHTML = `<i class="fa-solid fa-archive"></i>`;
    cardToArchiveBtn.title = "Archiver cette carte";
    cardToArchiveBtn.setAttribute("aria-label", "Archiver la carte");
    cardToArchiveBtn.dataset.ajaxModal = "true";

    const openCardBtn = document.createElement("a");
    openCardBtn.className = "open-card-btn";
    openCardBtn.innerHTML = `<i class="fa-solid fa-pen-to-square"></i>`;
    openCardBtn.title = "Modifier la carte";
    openCardBtn.setAttribute("aria-label", "Modifier la carte");
    openCardBtn.dataset.ajaxModal = "true";
    openCardBtn.href =
        root?.dataset.cardEditUrl?.replace("CARD_ID", String(card.id)) ?? "#";

    const titleInput = document.createElement("input");
    titleInput.className = "card-title-input";
    titleInput.value = card.title;
    titleInput.placeholder = "Titre de la carte";

    let previousTitle = card.title;

    titleInput.addEventListener("blur", async () => {
        const title = titleInput.value.trim();

        if (!title || title === previousTitle) {
            titleInput.value = previousTitle;
            return;
        }

        try {
            await service.updateCard(card.id, { title });
            previousTitle = title;
        } catch (error) {
            console.error(error);
            titleInput.value = previousTitle;
        }
    });

    cardElement.appendChild(cardHeader);
    cardElement.appendChild(cardBody);
    cardBody.appendChild(cardIsCompleted);
    cardHeader.appendChild(cardToArchiveBtn);
    cardHeader.appendChild(openCardBtn);
    cardBody.appendChild(titleInput);
    container.appendChild(cardElement);

    incrementCardNumber();
}
