import { defineConfig } from 'vite';
import react from '@vitejs/plugin-react';
import { resolve } from 'path';

// Admin app only. The storefront viewer (assets/frontend) is plain JS and needs no build.
export default defineConfig({
  plugins: [react()],
  base: './',
  build: {
    outDir: 'resources',
    emptyOutDir: true,
    sourcemap: false,
    rollupOptions: {
      input: { admin: resolve(__dirname, 'assets/src/index.jsx') },
      output: {
        entryFileNames: '[name].js',
        chunkFileNames: 'chunks/[name]-[hash].js',
        assetFileNames: 'assets/[name][extname]',
      },
    },
  },
});
