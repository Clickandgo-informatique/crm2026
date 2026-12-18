import { PlanningEngine } from "./core/planning-engine";
import type { ManagedComponent } from "../services/component-manager";

export class PlanningComponent implements ManagedComponent {
    private engine: PlanningEngine | null = null;

    public async initialize(container: ParentNode = document): Promise<void> {
        const planning = container.querySelector("#planning-viewport");

        if (!planning) {
            return;
        }

        this.engine = new PlanningEngine();
        await this.engine.initialize();
    }
}
