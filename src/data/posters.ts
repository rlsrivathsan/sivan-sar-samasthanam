/**
 * Kainkaryam posters shared by the trust. Images live in src/assets so Astro
 * resizes them and serves modern formats (AVIF/WebP) at build time.
 *
 * To add a poster: drop the JPG into src/assets/posters/, import it below and
 * add an entry. Reference it from a yajna in yajnas.ts by its `id`.
 */
import type { ImageMetadata } from 'astro';

import kumbabishekam from '../assets/posters/kumbabishekam-invitation.jpg';
import overview from '../assets/posters/kainkaryams-overview.jpg';
import aalayam from '../assets/posters/aalayam-erppom.jpg';
import lingam from '../assets/posters/vaanam-paartha-lingam.jpg';
import nandhavana from '../assets/posters/nandhavana.jpg';
import goshala from '../assets/posters/goshala.jpg';
import pithru from '../assets/posters/pithru-yajna.jpg';

export interface Poster {
	id: string;
	title: string;
	titleTa: string;
	image: ImageMetadata;
	alt: string;
}

export const posters = [
	{
		id: 'kumbabishekam',
		title: 'Maha Kumbabishekam Invitation',
		titleTa: 'மஹா கும்பாபிஷேக அழைப்பிதழ்',
		image: kumbabishekam,
		alt: 'Maha Kumbabishekam invitation — Thursday 11 February 2027, 9:00 to 10:15 AM, Sri Sivan SAR Samasthanam, Thiruvenkadu',
	},
	{
		id: 'kainkaryams',
		title: 'Kainkaryams You Can Support',
		titleTa: 'கைங்கர்யங்கள்',
		image: overview,
		alt: 'Sadguru Sri Sivan SAR surrounded by the ten kainkaryams of the Samasthanam',
	},
	{
		id: 'aalayam-erppom',
		title: 'Aalayam Erppom — Adopt a Temple',
		titleTa: 'ஆலயம் ஏற்போம்',
		image: aalayam,
		alt: 'Aalayam Erppom poster listing six temple kainkaryams: priest sambhavanai, nandhavanam and water, uzhavarapani, annabhishekam, oil and annadhanam',
	},
	{
		id: 'vaanam-paartha-lingam',
		title: 'Vaanam Paartha Lingam',
		titleTa: 'வானம் பார்த்த லிங்கம்',
		image: lingam,
		alt: 'Family worshipping a Shivalingam under a newly built kudil shelter — about 700 kudil shrines completed',
	},
	{
		id: 'nandhavana',
		title: 'Nandhavana Kainkaryam',
		titleTa: 'நந்தவன கைங்கர்யம்',
		image: nandhavana,
		alt: 'Nandhavana kainkaryam poster — flowers for temple pooja, Maha Vilvam planting and tree planting; 4 Maha Vilvam saplings for ₹1,000',
	},
	{
		id: 'goshala',
		title: 'Mettur Swamigal Goshala — Coming Soon',
		titleTa: 'மேட்டூர் சுவாமிகள் கோசாலை',
		image: goshala,
		alt: 'Mettur Swamigal with cows — Goshala coming soon at Sri Sivan SAR Samasthanam, Thiruvenkadu',
	},
	{
		id: 'pithru-yajna',
		title: 'Pithru Yajna Kainkaryam',
		titleTa: 'பித்ரு யஜ்ஞ கைங்கர்யம்',
		image: pithru,
		alt: 'Pithru Yajna poster — support for last rites, care for elderly sanyasis and education for children',
	},
] as const satisfies readonly Poster[];

export type PosterId = (typeof posters)[number]['id'];

export const posterById = (id: PosterId): Poster => posters.find((p) => p.id === id)!;
