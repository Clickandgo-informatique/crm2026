import colorsData from "../../data/colors.json";
interface Color {
    id: string;
    name: string;
    category: string;
    level: number;
    rgb: number[];
    textColor: string;
    contrastRatio: number;
}
interface ColorRepository {
    colors: Color[];
    version: string;
}
const colorRepository: ColorRepository = colorsData;
export default class ColorManager {
    private colors: Color[] = colorRepository.colors;

    public getColors(): Color[] {
        return this.colors;
    }
    public getColorById(id: string): Color | undefined {
        return this.colors.find((color) => color.id === id);
    }
    public getColorsByCategory(colorCategory: string): Color[] {
        return this.colors.filter((color) => color.category === colorCategory);
    }
    private normalizeRgb(color: Color): number[] {
        const red = color.rgb[0] / 255;
        const green = color.rgb[1] / 255;
        const blue = color.rgb[2] / 255;

        const normalizedRgb = [red, green, blue];

        return normalizedRgb;
    }
    private linearizeChannel(value: number): number {
        let channel: number = 0;

        if (value <= 0.04045) {
            channel = value / 12.92;
        } else {
            channel = ((value + 0.055) / 1.055) ** 2.4;
        }

        return channel;
    }
    private linearizeRgb(color: Color): number[] {
        const channels = this.normalizeRgb(color);

        const linearChannels = channels.map((channel) =>
            this.linearizeChannel(channel),
        );
        return linearChannels;
    }
}
