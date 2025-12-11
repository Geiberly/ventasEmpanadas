import { defineConfig } from 'vite'
import laravel from 'laravel-vite-plugin'

export default defineConfig({
  base: process.env.ASSET_URL ? `${process.env.ASSET_URL}/` : '/',
  plugins: [
    laravel({
      input: ['resources/css/app.css', 'resources/js/app.js'],
      refresh: true,
    }),
  ],
  build: {
    outDir: 'public/build',
    assetsDir: 'assets',
    // 👇 fuerza a Vite a crear el manifest justo en /public/build/manifest.json
    manifest: 'manifest.json',
    emptyOutDir: true,
  },
})
