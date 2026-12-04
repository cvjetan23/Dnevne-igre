import {defineConfig} from 'vite';
export default defineConfig({base:'./',build:{outDir:'assets/dist',emptyOutDir:true,lib:{entry:'src/main.ts',formats:['es'],fileName:()=> 'game.js'},rollupOptions:{output:{chunkFileNames:'[name]-[hash].js',assetFileNames:'[name][extname]'}}}});
