/**
 * Single source of truth for the trust's contact details, location and the
 * Maha Kumbabishekam schedule. Change a phone number or date here and every
 * section, link, calendar file and SEO tag picks it up on the next build.
 */

export const site = {
	url: 'https://srisivansarsamasthanam.org',
	name: 'Sri Sivan SAR Samasthanam',
	nameTa: 'ஸ்ரீ சிவன் ஸார் சமஸ்தானம்',
	place: 'Thiruvenkadu',
	placeTa: 'திருவெண்காடு',
	tagline: 'Sivam Always Remains',
	taglineTa: 'சிவம் எப்போதும் நிலைத்திருக்கும்',
	description:
		'Sri Sivan SAR Samasthanam, Thiruvenkadu (Thiruvengadu), Sirkazhi taluk, Mayiladuthurai district — a volunteer-run trust upholding the Dharma taught by Sadguru Sri Sivan SAR. Maha Kumbabishekam on 11 February 2027. Take part in kainkaryams for the Pancha Maha Yajnas.',

	address: {
		street: '1A, Sarabhoji Agraharam',
		streetTa: '1A, சரபோஜி அக்ரஹாரம்',
		locality: 'Thiruvenkadu',
		region: 'Tamil Nadu',
		postalCode: '609114',
		country: 'IN',
	},
	mapsUrl: 'https://maps.app.goo.gl/bv4LyWEk1ZGqbSTR6',

	/** Numbers for calls. E.164 digits only, no "+". */
	phones: ['917598281555'],
	/** Number for WhatsApp messages (same as calls). */
	whatsapp: '917598281555',
	/** GPay / PhonePe only — not for calls or WhatsApp. */
	upiPhone: '919176615230',

	/** Official channels. Tracking parameters removed from the shared links. */
	social: {
		whatsappGroup: 'https://chat.whatsapp.com/EizLsE7rMt4H3BDfaz4NuG',
		instagram: 'https://www.instagram.com/sri_sivan_sar_samasthanam/',
		instagramHandle: '@sri_sivan_sar_samasthanam',
		// Where facebook.com/share/1CvTcXT5Yi/ redirects.
		facebook: 'https://www.facebook.com/profile.php?id=61578902632081',
		youtube: 'https://www.youtube.com/@sivansarsamasthanam',
		youtubeHandle: '@sivansarsamasthanam',
	},
} as const;

/** Maha Kumbabishekam muhurtham, as printed on the invitation. */
export const kumbabishekam = {
	titleTa: 'மஹா கும்பாபிஷேகம்',
	title: 'Maha Kumbabishekam',
	// ISO times with IST offset; used for the countdown, calendar and JSON-LD.
	start: '2027-02-11T09:00:00+05:30',
	end: '2027-02-11T10:30:00+05:30',
	dateLabel: 'Thursday, 11 February 2027',
	timeLabel: '9:00 AM – 10:30 AM IST',
	/** Visitor guide on muse.ai. Linked, not embedded: muse.ai blocks iframes on other sites (CSP frame-ancestors). */
	guideUrl:
		'https://muse.ai/s/sri-sivan-sar-maha-kumbhabhishekam-sxh6xxwxbzxk906/Z9V7_HhvAwP8a67jYuHDw0nqOL0_8z5eQ01Ot8M9gHc',
	panchangam: [
		{ label: 'Year', value: 'Parabhava', ta: 'பராபவ வருடம்' },
		{ label: 'Tamil date', value: 'Thai 28', ta: 'தை 28' },
		{ label: 'Nakshatram', value: 'Revathi', ta: 'ரேவதி நட்சத்திரம்' },
		{ label: 'Yogam', value: 'Siddha', ta: 'சித்த யோகம்' },
		{ label: 'Lagnam', value: 'Meena', ta: 'மீன லக்னம்' },
	],
} as const;

/* ---------- Link helpers (kept here so every CTA is built the same way) ---------- */

/** Pretty-print an Indian number: 917598281555 → +91 75982 81555 */
export const formatPhone = (digits: string) =>
	`+${digits.slice(0, 2)} ${digits.slice(2, 7)} ${digits.slice(7)}`;

export const telLink = (digits: string) => `tel:+${digits}`;

/**
 * WhatsApp chat with a pre-filled message so the trust knows which kainkaryam it is about.
 * Uses api.whatsapp.com/send rather than the wa.me short link: wa.me redirects there,
 * and that extra hop can garble emoji such as 🙏 on some devices.
 */
export const waLink = (message: string) =>
	`https://api.whatsapp.com/send?phone=${site.whatsapp}&text=${encodeURIComponent(message)}`;

/** WhatsApp share (no recipient) — lets visitors forward the site to family groups. */
export const waShare = (message: string) =>
	`https://api.whatsapp.com/send?text=${encodeURIComponent(message)}`;

/**
 * Pre-filled WhatsApp messages. Each CTA sends its own text so the volunteers
 * answering can tell at a glance what the devotee wants.
 */
const from = `${site.name}, ${site.place}`;
export const messages = {
	/** "Take part" on a specific kainkaryam. */
	kainkaryam: (name: string) =>
		`Namaskaram 🙏 I would like to take part in the *${name}* of ${from}. Please share the details.`,
	/** Kumbabishekam contribution — names the event and date. */
	kumbabishekam: `Namaskaram 🙏 I would like to contribute towards the *Maha Kumbabishekam* of ${from} on ${kumbabishekam.dateLabel}. Please let me know how I can offer my contribution.`,
	/** "How to contribute" section — not yet decided on a seva. */
	contribute: `Namaskaram 🙏 I would like to contribute to ${from}. Please guide me on the kainkaryams and how to offer.`,
	/** General enquiries (footer, mobile bar). */
	enquiry: `Namaskaram 🙏 I would like to know more about ${from} and its kainkaryams.`,
};
