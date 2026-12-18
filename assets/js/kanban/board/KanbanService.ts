export interface KanbanCardData {
    id: number;
    uuid: string;
    title: string;
    description: string | null;
    position: number;
}

export interface KanbanColumnData {
    id: number;
    uuid: string;
    title: string;
    position: number;
    cards: KanbanCardData[];
}

interface KanbanColumnsResponse {
    columns: KanbanColumnData[];
}

interface KanbanColumnResponse {
    column: Omit<KanbanColumnData, "cards">;
}

interface KanbanCardResponse {
    card: KanbanCardData;
}

interface ApiResponse {
    message?: string;
    error?: string;
    title?: string;
    description?: string | null;
}

export class KanbanService {
    private readonly boardId: string;
    private readonly csrfToken: string;

    constructor(root: HTMLElement) {
        this.boardId = root.dataset.boardId ?? "";
        this.csrfToken = root.dataset.csrfToken ?? "";

        if (!this.boardId || !this.csrfToken) {
            throw new Error("Identifiant du tableau ou jeton CSRF manquant.");
        }
    }

    private async request<T>(
        url: string,
        method: string = "GET",
        data?: Record<string, string>,
    ): Promise<T> {
        const headers: HeadersInit = {
            Accept: "application/json",
        };

        if (method !== "GET") {
            headers["Content-Type"] = "application/json";
            headers["X-CSRF-TOKEN"] = this.csrfToken;
        }

        const response = await fetch(url, {
            method,
            headers,
            body: data ? JSON.stringify(data) : undefined,
        });

        let result: T | ApiResponse;

        try {
            result = await response.json();
        } catch {
            throw new Error("La réponse du serveur est invalide.");
        }

        if (!response.ok) {
            const error = result as ApiResponse;

            throw new Error(
                error.error ??
                    error.message ??
                    "Une erreur est survenue lors de la communication avec le serveur.",
            );
        }

        return result as T;
    }

    // Chargement des colonnes et des cartes
    public async getColumns(): Promise<KanbanColumnData[]> {
        const response = await this.request<KanbanColumnsResponse>(
            `/kanban/boards/${this.boardId}/columns`,
        );

        return response.columns;
    }

    // Création d'une colonne
    public async createColumn(title: string): Promise<KanbanColumnData> {
        const response = await this.request<KanbanColumnResponse>(
            `/kanban/boards/${this.boardId}/columns`,
            "POST",
            { title },
        );

        return {
            ...response.column,
            cards: [],
        };
    }

    // Modification d'une colonne
    public async updateColumn(id: number, title: string): Promise<void> {
        await this.request<ApiResponse>(`/kanban/columns/${id}`, "PATCH", {
            title,
        });
    }

    // Suppression d'une colonne
    public async deleteColumn(id: number): Promise<void> {
        await this.request<ApiResponse>(`/kanban/columns/${id}`, "DELETE");
    }

    // Création d'une carte
    public async createCard(
        columnId: number,
        title: string,
        description: string = "",
    ): Promise<KanbanCardData> {
        const response = await this.request<KanbanCardResponse>(
            `/kanban/columns/${columnId}/cards`,
            "POST",
            { title, description },
        );

        return response.card;
    }

    // Modification d'une carte
    public async updateCard(
        id: number,
        data: {
            title?: string;
            description?: string;
        },
    ): Promise<void> {
        await this.request<ApiResponse>(`/kanban/cards/${id}`, "PATCH", data);
    }

    // Suppression d'une carte
    public async deleteCard(id: number): Promise<void> {
        await this.request<ApiResponse>(`/kanban/cards/${id}`, "DELETE");
    }
}
