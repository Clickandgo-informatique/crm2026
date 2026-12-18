import { defineConfig } from "vite";

export default defineConfig({
    root: "assets",
    build: {
        outDir: "../public/build",
        emptyOutDir: true,
        rollupOptions: {
            input: {
                app: "assets/app.js",
            },
        },
    },
    server: {
        host: true,
        port: 5173,
    },
});
