import colorsData from "../../data/colors.json";
const colorRepository: ColorRepository = colorsData;
export interface Color {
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
interface TextContrast {
    textColor: string;
    contrastRatio: number;
}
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
    private normalizeRgb(rgb: number[]): number[] {
        const red = rgb[0] / 255;
        const green = rgb[1] / 255;
        const blue = rgb[2] / 255;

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
    private linearizeRgb(rgb: number[]): number[] {
        const channels = this.normalizeRgb(rgb);

        const linearChannels = channels.map((channel) =>
            this.linearizeChannel(channel),
        );
        return linearChannels;
    }
    private calculateLuminance(rgb: number[]): number {
        const luminance = this.linearizeRgb(rgb);
        const weightedSum =
            luminance[0] * 0.2126 +
            luminance[1] * 0.7152 +
            luminance[2] * 0.0722;

        return weightedSum;
    }
    private calculateContrastRatio(rgb1: number[], rgb2: number[]): number {
        const luminanceColor1 = this.calculateLuminance(rgb1) + 0.05;
        const luminanceColor2 = this.calculateLuminance(rgb2) + 0.05;

        const maxLuminance = Math.max(luminanceColor1, luminanceColor2);
        const minLuminance = Math.min(luminanceColor1, luminanceColor2);

        return maxLuminance / minLuminance;
    }
    private getBestTextColor(backgroundColor: number[]): TextContrast {
        const black = [0, 0, 0];
        const white = [255, 255, 255];

        const blackContrast = this.calculateContrastRatio(
            backgroundColor,
            black,
        );
        const whiteContrast = this.calculateContrastRatio(
            backgroundColor,
            white,
        );

        const maxRatio = Math.max(blackContrast, whiteContrast);

        let textColor: string;

        if (blackContrast > whiteContrast) {
            textColor = "#000000";
        } else {
            textColor = "#FFFFFF";
        }
        return {
            textColor: textColor,
            contrastRatio: maxRatio,
        };
    }
    
}
