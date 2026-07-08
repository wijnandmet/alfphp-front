import { defineConfig, loadEnv } from 'vite'
import path from 'path'

export default defineConfig(({ mode }) => {

	const env = loadEnv(mode, process.cwd(), '')
	const production = env.PRODUCTION === 'true'

	return {

		root: 'App/assets',

		build: {

			outDir: production
				? path.resolve(__dirname, 'public/build')
				: path.resolve(__dirname, 'public/vite'),

			emptyOutDir: true,

			manifest: true,

			minify: production,

			sourcemap: !production,

			rollupOptions: {
				input: {
					app: path.resolve(__dirname, 'App/assets/js/app.js'),
					app_css: path.resolve(__dirname, 'App/assets/css/app.css'),
				},

				output: {
					entryFileNames: 'js/[name].js',
					chunkFileNames: 'js/[name]-[hash].js',

					assetFileNames: (assetInfo) => {
						if (assetInfo.name?.endsWith('.css')) {
							return 'css/app.css'
						}

						return 'assets/[name]-[hash][extname]'
					}
				}
			}
		}
	}
})