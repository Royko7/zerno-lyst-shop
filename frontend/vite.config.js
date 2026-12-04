import { fileURLToPath } from 'node:url';
import { defineConfig } from 'vite';
import react from '@vitejs/plugin-react';

const outDir = fileURLToPath(new URL('../public/assets/js', import.meta.url));

// Vite тут лише збирає бандл для PHP-сторінок, dev-сервер не потрібен:
// сторінки віддає PHP, а скрипт підключається з public/assets/js/app.js.
export default defineConfig({
  plugins: [react()],
  publicDir: false,
  build: {
    outDir,
    // Тека поза коренем Vite, тож очищення вмикаємо явно. Там лише наш бандл.
    emptyOutDir: true,
    target: 'es2020',
    sourcemap: false,
    rolldownOptions: {
      input: fileURLToPath(new URL('./src/main.jsx', import.meta.url)),
      output: {
        // Фіксоване імʼя: кеш скидає asset() у PHP через ?v=filemtime
        entryFileNames: 'app.js',
        format: 'es',
      },
    },
  },
});
