export class TaskListBuilder {
    public initialize(): void {
        document.addEventListener("click", this.handleClick);
    }

    public destroy(): void {
        document.removeEventListener("click", this.handleClick);
    }

    private handleClick = (event: MouseEvent): void => {
        const target = event.target;

        if (!(target instanceof Element)) {
            return;
        }

        const button = target.closest(".add-task-list-btn");

        if (!button) {
            return;
        }

        this.createTaskList();
    };

    private createTaskList(): void {
        const cardForm = document.querySelector<HTMLFormElement>(".card-form");

        if (!cardForm) {
            return;
        }

        const modalBody = cardForm.querySelector<HTMLElement>(".modal-body");

        if (!modalBody) {
            return;
        }

        const listNumber = this.getNextTaskListIndex(cardForm);
        const taskListId = `taskList-${listNumber}`;

        const taskListWrapper = document.createElement("section");
        taskListWrapper.className = "task-list-wrapper";
        taskListWrapper.dataset.id = taskListId;
        taskListWrapper.dataset.index = String(listNumber);
        taskListWrapper.dataset.nextTaskIndex = "0";

        const taskListDetails = document.createElement("details");
        taskListDetails.className = "task-list-details";
        taskListDetails.open = true;

        const taskListSummary = document.createElement("summary");
        taskListSummary.className = "task-list-summary";

        const summaryTitle = document.createElement("span");
        summaryTitle.textContent = `Liste de tâches ${listNumber + 1}`;

        taskListSummary.appendChild(summaryTitle);

        // Progression
        const progressWrapper = document.createElement("div");
        progressWrapper.className = "progress-wrapper";

        const progressBar = document.createElement("progress");
        progressBar.className = "progress-bar";
        progressBar.id = `progress-${listNumber}`;
        progressBar.value = 0;
        progressBar.max = 100;

        const progressLabel = document.createElement("label");
        progressLabel.className = "progress-label";
        progressLabel.htmlFor = progressBar.id;
        progressLabel.textContent = "0 %";

        progressWrapper.appendChild(progressBar);
        progressWrapper.appendChild(progressLabel);

        // Titre de la liste
        const titleWrapper = document.createElement("div");
        titleWrapper.className = "task-list-title-wrapper";

        const titleInput = document.createElement("input");
        titleInput.className = "taskList-title-input";
        titleInput.type = "text";
        titleInput.id = `${taskListId}-title`;
        titleInput.name = `taskLists[${listNumber}][title]`;
        titleInput.placeholder = "Saisir le titre de la liste";
        titleInput.required = true;

        const titleLabel = document.createElement("label");
        titleLabel.htmlFor = titleInput.id;
        titleLabel.textContent = "Titre de la liste des tâches";

        titleWrapper.appendChild(titleLabel);
        titleWrapper.appendChild(titleInput);

        // Conteneur des tâches
        const taskItemsListWrapper = document.createElement("div");
        taskItemsListWrapper.className = "task-items-list-wrapper";

        // Bouton d'ajout
        const addItemBtn = this.createItemBtn();

        // Assemblage
        taskListDetails.appendChild(taskListSummary);
        taskListDetails.appendChild(progressWrapper);
        taskListDetails.appendChild(titleWrapper);
        taskListDetails.appendChild(taskItemsListWrapper);
        taskListDetails.appendChild(addItemBtn);

        taskListWrapper.appendChild(taskListDetails);

        // Insertion dans la zone défilante du formulaire
        modalBody.appendChild(taskListWrapper);

        titleInput.addEventListener("input", () => {
            summaryTitle.textContent =
                titleInput.value.trim() || `Liste de tâches ${listNumber + 1}`;
        });

        titleInput.focus();
    }

    private getNextTaskListIndex(cardForm: HTMLFormElement): number {
        if (cardForm.dataset.nextTaskListIndex === undefined) {
            const taskLists = cardForm.querySelectorAll<HTMLElement>(
                ".taskList-wrapper[data-index]",
            );

            let nextIndex = 0;

            taskLists.forEach((taskList) => {
                const index = Number(taskList.dataset.index);

                if (Number.isInteger(index) && index >= nextIndex) {
                    nextIndex = index + 1;
                }
            });

            cardForm.dataset.nextTaskListIndex = String(nextIndex);
        }

        const nextIndex = Number(cardForm.dataset.nextTaskListIndex);

        cardForm.dataset.nextTaskListIndex = String(nextIndex + 1);

        return nextIndex;
    }

    private createItemBtn(): HTMLButtonElement {
        const addItemBtn = document.createElement("button");
        addItemBtn.type = "button";
        addItemBtn.className = "add-task-list-item-btn btn btn-sm";
        addItemBtn.textContent = "Ajouter une tâche";

        addItemBtn.addEventListener("click", this.createTaskInput);

        return addItemBtn;
    }

    private createTaskInput = (event: MouseEvent): void => {
        const button = event.currentTarget as HTMLButtonElement;
        const taskList = button.closest<HTMLElement>(".taskList-wrapper");

        if (!taskList) {
            return;
        }

        const titleInput = taskList.querySelector<HTMLInputElement>(
            ".taskList-title-input",
        );

        if (!titleInput?.value.trim()) {
            alert("Une liste de tâches doit obligatoirement avoir un titre.");
            titleInput?.focus();
            return;
        }

        // Vérification de la dernière tâche
        const taskInputs =
            taskList.querySelectorAll<HTMLInputElement>(".task-item");

        const lastTaskInput = taskInputs[taskInputs.length - 1];

        if (lastTaskInput && !lastTaskInput.value.trim()) {
            alert(
                "Veuillez renseigner le titre de la tâche précédente avant d'en ajouter une nouvelle.",
            );
            lastTaskInput.focus();
            return;
        }

        const listNumber = taskList.dataset.index;
        const taskNumber = Number(taskList.dataset.nextTaskIndex);

        taskList.dataset.nextTaskIndex = String(taskNumber + 1);

        const taskItemWrapper = document.createElement("div");
        taskItemWrapper.className = "task-item-wrapper";

        // Checkbox pour les tâches complétées
        const isCompleted = document.createElement("input");
        isCompleted.type = "checkbox";
        isCompleted.className = "task-is-completed-checkbox";
        isCompleted.id = `task-${listNumber}-${taskNumber}-completed`;
        isCompleted.name = `taskLists[${listNumber}][tasks][${taskNumber}][isCompleted]`;
        isCompleted.value = "1";

        // Champ de la tâche
        const taskItemInput = document.createElement("input");
        taskItemInput.type = "text";
        taskItemInput.className = "task-item";
        taskItemInput.name = `taskLists[${listNumber}][tasks][${taskNumber}][title]`;
        taskItemInput.placeholder = "Ajouter une tâche";
        taskItemInput.required = true;

        const taskItemLabel = document.createElement("label");
        taskItemLabel.htmlFor = isCompleted.id;
        taskItemLabel.className = "task-item-checkbox-label";
        taskItemLabel.textContent = "Terminée";

        taskItemWrapper.appendChild(isCompleted);
        taskItemWrapper.appendChild(taskItemInput);
        taskItemWrapper.appendChild(taskItemLabel);

        const taskItemsListWrapper = taskList.querySelector<HTMLElement>(
            ".task-items-list-wrapper",
        );

        if (!taskItemsListWrapper) {
            return;
        }

        taskItemsListWrapper.appendChild(taskItemWrapper);

        taskItemInput.focus();

        isCompleted.addEventListener("change", () => {
            taskItemWrapper.classList.toggle(
                "is-completed",
                isCompleted.checked,
            );

            this.updatePcentCompleted(taskList);
        });
    };

    // Actualisation de la progression d'une TaskList
    private updatePcentCompleted(taskList: HTMLElement): void {
        const checkboxes = taskList.querySelectorAll<HTMLInputElement>(
            ".task-is-completed-checkbox",
        );

        const taskItemsNumber = checkboxes.length;

        const checkedTasks = taskList.querySelectorAll<HTMLInputElement>(
            ".task-is-completed-checkbox:checked",
        ).length;

        const pcent =
            taskItemsNumber > 0
                ? Math.round((checkedTasks * 100) / taskItemsNumber)
                : 0;

        const progressLabel =
            taskList.querySelector<HTMLElement>(".progress-label");

        const progressBar =
            taskList.querySelector<HTMLProgressElement>(".progress-bar");

        if (progressLabel) {
            progressLabel.textContent = `${pcent} %`;
        }

        if (progressBar) {
            progressBar.value = pcent;
        }
    }
}
