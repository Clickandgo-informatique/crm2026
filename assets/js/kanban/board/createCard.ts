import { getCardNumber, incrementCardNumber } from "../shared/state";

export function createCard(container: HTMLElement): void {

    //Bouton de création de checklist
    const addChecklistBuilderBtn=document.createElement("button")
    addChecklistBuilderBtn.classList.add('btn','btn-xs','add-checklist-btn')

    const icon = document.createElement("i");
    icon.classList.add("fa-solid", "fa-circle-plus");

    addChecklistBuilderBtn.append(
        icon,
        document.createTextNode(" Ajouter checklist"),
    );

    const card = document.createElement("div");
    card.className = "column-card";
    card.draggable = true;

    const titleInput = document.createElement("input");
    titleInput.className = "card-title-input";
    titleInput.value = `Carte ${getCardNumber()}`;
    titleInput.placeholder = "Titre de la carte";

    card.appendChild(titleInput);
    card.appendChild(addChecklistBuilderBtn);
    container.appendChild(card);

    incrementCardNumber();
}