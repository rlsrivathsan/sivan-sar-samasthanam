/**
 * The Pancha Maha Yajnas — five daily duties of every householder — and the
 * kainkaryams the Samasthanam runs under each.
 *
 * Within each yajna, the trust's own list comes first (in the trust's order),
 * followed by sevas that also appear on the posters shared on WhatsApp.
 *
 * Add or reword a kainkaryam here — the page layout needs no change.
 */
import type { ImageMetadata } from 'astro';
import type { PosterId } from './posters';

import devaArt from '../assets/art/deva-yajna.jpg';
import bhootaArt from '../assets/art/bhoota-yajna.jpg';
import pithruArt from '../assets/art/pithru-yajna.jpg';

export interface Kainkaryam {
	/**
	 * Optional stable id for the kainkaryam (kept from the earlier story-tagging feature;
	 * not used by the pages at the moment).
	 */
	id?: string;
	name: string;
	nameTa: string;
	desc: string;
	/** Short highlight shown as a badge, e.g. a cost or a milestone. */
	badge?: string;
}

/** Scripture shown in place of artwork for yajnas that have no illustration. */
export interface Verse {
	ta: string;
	meaning: string;
	source: string;
}

export interface Yajna {
	id: string;
	title: string;
	titleTa: string;
	duty: string;
	summary: string;
	art?: { image: ImageMetadata; alt: string };
	verse?: Verse;
	kainkaryams: Kainkaryam[];
	posters: PosterId[];
}

export const yajnas: Yajna[] = [
	{
		id: 'brahma-yajna',
		title: 'Brahma Yajna',
		titleTa: 'பிரம்ம யஜ்ஞம்',
		duty: 'Duty to sacred knowledge',
		summary: 'Keeping the Vedas alive by supporting the patasalais and the students who preserve them.',
		verse: {
			ta: 'ஸ்வாத்யாய ப்ரவசநாப்யாம் ந ப்ரமதிதவ்யம்',
			meaning: 'Never neglect study and teaching.',
			source: 'Taittiriya Upanishad 1.11',
		},
		kainkaryams: [
			{
				name: 'Veda Patasalai',
				nameTa: 'வேத பாடசாலை',
				desc: 'Supporting Veda Patasalais and the students who preserve our Vedic tradition.',
			},
		],
		posters: ['kainkaryams'],
	},
	{
		id: 'deva-yajna',
		title: 'Deva Yajna',
		titleTa: 'தேவ யஜ்ஞம்',
		duty: 'Temple duty',
		summary:
			'Keeping the lamps lit, the deities adorned and worship flowing in ancient temples, especially those with limited means.',
		art: {
			image: devaArt,
			alt: 'Devotees performing a homam before Shiva, Parvati and the gods in a temple mandapam',
		},
		kainkaryams: [
			// The trust's list
			{
				id: 'temple-deepam-oil',
				name: 'Oil kainkaryam',
				nameTa: 'எண்ணெய் கைங்கர்யம்',
				desc: 'Supplying oil for the lamps of ancient temples.',
			},
			{
				id: 'temple-vigraham',
				name: 'Vigraham sponsorship',
				nameTa: 'விக்ரஹ கைங்கர்யம்',
				desc: 'Sponsoring new vigrahams for temples with disfigured or damaged moorthis.',
			},
			{
				name: 'Vaanam Paartha Lingam',
				nameTa: 'வானம் பார்த்த லிங்கம்',
				desc: 'Providing sheds and roofs (kudil) for Shivalingams in remote areas. When a sacred Lingam is found in the fields or while digging a well, we build a kudil over it, as Sri Sivan SAR directed, and arrange regular pooja by the local people.',
				badge: '~700 kudil shrines completed',
			},
			{
				id: 'annabhishekam-maha-sivarathri',
				name: 'Annabhishekam',
				nameTa: 'அன்னாபிஷேகம்',
				desc: 'Providing rice for Swami naivedhyam to temples with limited means.',
			},
			{
				name: 'Vastram & Kolamaavu',
				nameTa: 'வஸ்திரம் · கோலமாவு',
				desc: 'Vastram (cloth for the deities) and kolamaavu (rice flour for kolam) for temples with limited means.',
			},
			{
				name: 'Water line for abhishekam',
				nameTa: 'அபிஷேகத்திற்கு நீர் வசதி',
				desc: 'Installing water lines in temples to aid Swami abhishekam.',
			},
			{
				name: 'Kumbabishekam for needy temples',
				nameTa: 'கோயில் கும்பாபிஷேக உதவி',
				desc: 'Sponsoring Kumbabishekam for temples with limited means.',
			},
			// Also on the Aalayam Erppom poster
			{
				name: 'Maadhaandhira Sambhavanai',
				nameTa: 'மாதாந்திர சம்பாவனை',
				desc: 'A monthly honorarium to temple gurukkal to support their livelihood.',
			},
			{
				name: 'Maha Sivarathri pooja',
				nameTa: 'மஹா சிவராத்திரி பூஜை',
				desc: 'Conducting special Maha Sivarathri poojas.',
			},
			{
				name: 'Abhishekam',
				nameTa: 'அபிஷேகம்',
				desc: 'Sponsoring abhishekam for the deities in temples.',
			},
			{
				name: 'Uzhavarapani',
				nameTa: 'உழவாரப் பணி',
				desc: 'Regular cleaning and upkeep seva to keep temples clean and well maintained.',
			},
		],
		posters: ['aalayam-erppom', 'vaanam-paartha-lingam'],
	},
	{
		id: 'pithru-yajna',
		title: 'Pithru Yajna',
		titleTa: 'பித்ரு யஜ்ஞம்',
		duty: 'Ancestral duty',
		summary:
			'Honouring those who came before us — by helping families perform final rites with dignity and caring for elderly sanyasis.',
		art: {
			image: pithruArt,
			alt: 'A devotee offering tarpanam before his ancestors, who bless him',
		},
		kainkaryams: [
			{
				name: 'Support for last rites',
				nameTa: 'இறுதி சடங்குகளுக்கு உதவி',
				desc: 'Financial and material support so that last rites can be performed with dignity.',
			},
			{
				name: 'Care for elderly sanyasis',
				nameTa: 'முதிய சந்நியாசிகளுக்கு ஆதரவு',
				desc: 'Supporting sanyasis in their old age, with care and essential needs.',
			},
		],
		posters: ['pithru-yajna'],
	},
	{
		id: 'manushya-yajna',
		title: 'Manushya Yajna',
		titleTa: 'மனுஷ்ய யஜ்ஞம்',
		duty: 'Human duty',
		summary: 'Serving fellow human beings as we would serve God — educating children and feeding every guest.',
		verse: {
			ta: 'அதிதி தேவோ பவ',
			meaning: 'May the guest be God to you.',
			source: 'Taittiriya Upanishad 1.11',
		},
		kainkaryams: [
			{
				id: 'education-support',
				name: "Children's education sponsorship",
				nameTa: 'குழந்தைகள் கல்வி உதவி',
				desc: 'Sponsoring the education of children from families with limited financial resources.',
			},
			// Also on the overview poster
			{
				name: 'Annadhanam',
				nameTa: 'அன்னதானம்',
				desc: 'Offering annadhanam — free meals — to devotees and those in need.',
			},
		],
		posters: [],
	},
	{
		id: 'bhoota-yajna',
		title: 'Bhoota Yajna',
		titleTa: 'பூத யஜ்ஞம்',
		duty: 'Nature duty',
		summary:
			'Caring for cows, trees and every living being — grow the green, let Siva pooja blossom, protect the earth.',
		art: {
			image: bhootaArt,
			alt: 'A devotee feeding a cow, a dog, birds and squirrels in a temple grove',
		},
		kainkaryams: [
			// The trust's list
			{
				name: 'Nandhavanam',
				nameTa: 'நந்தவனம்',
				desc: 'Creating and maintaining flower gardens at temples and in rural locations, so that flowers for the daily pooja grow where they are offered.',
			},
			{
				id: 'parvathamalai-seeding',
				name: 'Seeding the hills',
				nameTa: 'மலைப்பகுதிகளில் விதைப்பு',
				desc: 'Promoting the growth of medicinal and beneficial plants in hilly areas, such as Parvathamalai.',
			},
			{
				id: 'mettur-swamigal-goshala',
				name: 'Gho Samrakshanam',
				nameTa: 'கோ சம்ரக்ஷணம்',
				desc: 'Protecting and preserving Desi (native) cows. The Mettur Swamigal Goshala is coming soon at the Samasthanam in Thiruvenkadu.',
				badge: 'Goshala coming soon',
			},
			// Also on the Nandhavana poster
			{
				name: 'Maha Vilvam for your native Sivalayam',
				nameTa: 'உங்கள் ஊர் சிவாலயத்திற்கு மஹா வில்வம்',
				desc: 'Plant four Maha Vilvam saplings in the nandhavanam of the Siva temple in your native place, offered to Sivaperuman every day.',
				badge: '4 saplings · ₹1,000',
			},
			{
				name: 'Tree planting',
				nameTa: 'மரம் நடும் சேவை',
				desc: 'Planting trees in public spaces, schools and community areas.',
			},
		],
		posters: ['nandhavana', 'goshala'],
	},
];
