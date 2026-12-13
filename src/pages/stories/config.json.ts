/**
 * /stories/config.json — site details handed to the PHP Seva updates pages
 * (name, place, address for links and the default link-preview image).
 * Generated from src/data at build time, so PHP never duplicates these values.
 */
import type { APIRoute } from 'astro';
import { getImage } from 'astro:assets';
import invitation from '../../assets/posters/kumbabishekam-invitation.jpg';
import { site } from '../../data/site';

export const GET: APIRoute = async () => {
	const og = await getImage({ src: invitation, width: Math.min(1200, invitation.width), format: 'jpg', quality: 80 });
	const body = {
		site: {
			url: site.url,
			name: site.name,
			nameTa: site.nameTa,
			place: site.place,
			placeTa: site.placeTa,
			ogDefault: og.src, // default link-preview image (same as the home page)
		},
	};
	return new Response(JSON.stringify(body, null, '\t'), { headers: { 'Content-Type': 'application/json' } });
};
