export interface ManagedComponent {
    initialize(container?: ParentNode): void | Promise<void>;
    destroy?(): void;
}

export class ComponentManager {
    private readonly components = new Map<string, ManagedComponent>();

    public register(name: string, component: ManagedComponent): void {
        if (this.components.has(name)) {
            throw new Error(`Le composant "${name}" est déjà enregistré.`);
        }

        this.components.set(name, component);
    }

    public async initialize(container: ParentNode = document): Promise<void> {
        for (const component of this.components.values()) {
            await component.initialize(container);
        }
    }

    public destroy(name?: string): void {
        if (name) {
            this.components.get(name)?.destroy?.();
            return;
        }

        for (const component of this.components.values()) {
            component.destroy?.();
        }
    }
}
