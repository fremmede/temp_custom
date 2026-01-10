import { defineConfig, loadEnv } from "vite";
import laravel from "laravel-vite-plugin";
import vue from "@vitejs/plugin-vue";
import path from "path";
import { VitePWA } from "vite-plugin-pwa";
import fs from "fs";

// Custom plugin to handle the copy process after build completion
function syncBuildPlugin() {
    return {
        name: "sync-build",
        closeBundle() {
            // Using closeBundle instead of writeBundle to ensure everything is finished
            const sourceDir = "public/build";
            const targetDir = "build";
            
            // Clean the target directory first
            if (fs.existsSync(targetDir)) {
                fs.rmSync(targetDir, { recursive: true, force: true });
                console.log("✓ Build directory cleaned");
            }
            
            // Copy all files from public/build to root build directory
            if (fs.existsSync(sourceDir)) {
                fs.cpSync(sourceDir, targetDir, { recursive: true });
                console.log("✓ Build copied to root directory");
            }
        },
    };
}

export default defineConfig(({ mode }) => {
    const env = loadEnv(mode, process.cwd(), "");

    return {
        plugins: [
            laravel({
                input: "resources/js/app.js",
                buildDirectory: "public/build",
                refresh: true,
            }),
            vue(),
            VitePWA({
                registerType: "autoUpdate",
                includeAssets: [
                    "favicon.svg",
                    "favicon.ico",
                    "robots.txt",
                    "apple-touch-icon.png",
                ],
                manifest: {
                    name: "Yoori",
                    short_name: "App",
                    description: "Yoori Multi-vendor eCommerce Website",
                    theme_color: "#ffffff",
                    icons: [
                        {
                            src: "icons/favicon-192x192.png",
                            sizes: "192x192",
                            type: "image/png",
                        },
                        {
                            src: "icons/favicon-512x512.png",
                            sizes: "512x512",
                            type: "image/png",
                        },
                    ],
                },
            }),
            syncBuildPlugin(), // Make sure to include the plugin
        ],
        build: {
            chunkSizeWarningLimit: 4000,
            outDir: "public/build",
            emptyOutDir: true,
            manifest: "manifest.json",
            assetsDir: "assets",
            rollupOptions: {
                output: {
                    manualChunks: undefined,
                }
            }
        },
        base: env.VITE_APP_BASE_URL || "/public/build/",
        resolve: {
            alias: {
                vue: "vue/dist/vue.esm-bundler.js",
                "@": path.resolve(__dirname, "resources/js"),
            },
        },
    };
});

// Only public/build with PWA

//import { defineConfig, loadEnv } from "vite";
//import laravel from "laravel-vite-plugin";
//import vue from "@vitejs/plugin-vue";
//import path from "path";
//import { VitePWA } from "vite-plugin-pwa";
//
//export default defineConfig(({ mode }) => {
//    const env = loadEnv(mode, process.cwd(), "");
//
//    return {
//        plugins: [
//            laravel({
//                input: "resources/js/app.js",
//                buildDirectory: "public/build",
//                refresh: true,
//            }),
//            vue(),
//
//            VitePWA({
//                registerType: "autoUpdate",
//                includeAssets: [
//                    "favicon.svg",
//                    "favicon.ico",
//                    "robots.txt",
//                    "apple-touch-icon.png",
//                ],
//                manifest: {
//                    name: "Yoori",
//                    short_name: "App",
//                    description: "Yoori Multi vendor eCommerce Website",
//                    theme_color: "#ffffff",
//                    icons: [
//                        {
//                            src: "icons/favicon-192x192.png",
//                            sizes: "192x192",
//                            type: "image/png",
//                        },
//                        {
//                            src: "icons/favicon-512x512.png",
//                            sizes: "512x512",
//                            type: "image/png",
//                        },
//                    ],
//                },
//            }),
//        ],
//        build: {
//            chunkSizeWarningLimit: 4000,
//            outDir: "public/build",
//            emptyOutDir: true,
//            manifest: "manifest.json",
//            assetsDir: "assets",
//            rollupOptions: {
//                output: {
//                    manualChunks: undefined,
//                }
//            }
//        },
//        base: env.VITE_APP_BASE_URL || "/public/build/",
//        resolve: {
//            alias: {
//                vue: "vue/dist/vue.esm-bundler.js",
//                "@": path.resolve(__dirname, "resources/js"),
//            },
//        },
//    };
//});
