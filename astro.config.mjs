// @ts-check
import { defineConfig } from 'astro/config';

// https://astro.build/config
export default defineConfig({
	// Used for canonical URLs, Open Graph image URLs and the sitemap.
	site: 'https://srisivansarsamasthanam.org',
	// Static output: `npm run build` produces plain files in dist/ for Hostinger.
	output: 'static',
	build: {
		// Inline small CSS into the page to save a request on slow mobile networks.
		inlineStylesheets: 'auto',
	},
});
