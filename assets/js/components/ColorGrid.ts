import type { ManagedComponent } from "../services/component-manager";
import ColorManager from "../managers/ColorManager";
import type { Color } from "../managers/ColorManager";

export default class ColorGrid implements ManagedComponent {
    private colorManager: ColorManager;

    constructor(colorManager: ColorManager) {
        this.colorManager = colorManager;
    }

    public initialize(container: ParentNode = document): void {
        console.log("ColorGrid.initialize() appelé");
        console.log("Conteneur reçu :", container);
        const colorGrid = container.querySelector<HTMLElement>(".colors-grid");

        if (!colorGrid) return;

        //récupération de la liste des couleurs (json)
        const colors = this.colorManager.getColors();
        const colorsByCategory = colors.reduce<Record<string, Color[]>>(
            (accumulator, color) => {
                if (!accumulator[color.category]) {
                    accumulator[color.category] = [];
                }

                accumulator[color.category].push(color);
                return accumulator;
            },
            {},
        );

        console.log(colorsByCategory);
        console.log("ColorGrid initialisé", colors);
    }
}
