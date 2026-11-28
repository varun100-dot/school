import { defineConfig } from 'vite';
import react from '@vitejs/plugin-react';
import path from 'path';

export default defineConfig({
  plugins: [react()],
  base: '/assets/react/',
  build: {
    outDir: 'assets/react',
    emptyOutDir: true,
    manifest: true,
    rollupOptions: {
      input: path.resolve(__dirname, 'resources/react/app.jsx'),
    },
  },
  server: {
    origin: 'http://127.0.0.1:5173',
    cors: true,
  },
});
