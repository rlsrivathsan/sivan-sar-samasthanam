/**
 * Hand-rolled sitemap (avoids an extra integration): home + one page per yajna.
 * Story pages have their own sitemap at /stories/sitemap.xml (served by PHP).
 */
import type { APIRoute } from 'astro';
import { site } from '../data/site';
import { yajnas } from '../data/yajnas';

const paths = ['/', ...yajnas.map((y) => `/kainkaryams/${y.id}/`)];

export const GET: APIRoute = () => {
	const lastmod = new Date().toISOString().slice(0, 10);
	const urls = paths
		.map((p) => `<url><loc>${new URL(p, site.url).href}</loc><lastmod>${lastmod}</lastmod></url>`)
		.join('');
	return new Response(
		`<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">${urls}</urlset>`,
		{ headers: { 'Content-Type': 'application/xml' } },
	);
};
