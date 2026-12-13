/**
 * Builds /kumbabishekam.ics at build time from the schedule in data/site.ts,
 * so "Add to calendar" works on iPhone, Android and Outlook alike.
 */
import type { APIRoute } from 'astro';
import { site, kumbabishekam } from '../data/site';

/** 2027-02-11T09:00:00+05:30 → 20270211T033000Z */
const toIcsUtc = (iso: string) =>
	new Date(iso).toISOString().replace(/[-:]/g, '').replace(/\.\d{3}/, '');

/** RFC 5545: lines longer than 75 bytes are split, each continuation starting with a space. */
const fold = (line: string) => {
	const enc = new TextEncoder();
	const parts: string[] = [];
	let cur = '';
	for (const ch of line) {
		const limit = parts.length ? 74 : 75; // continuation lines lose one byte to the leading space
		if (enc.encode(cur + ch).length > limit) {
			parts.push(cur);
			cur = '';
		}
		cur += ch;
	}
	parts.push(cur);
	return parts.join('\r\n ');
};

export const GET: APIRoute = () => {
	const a = site.address;
	const body = [
		'BEGIN:VCALENDAR',
		'VERSION:2.0',
		'PRODID:-//Sri Sivan SAR Samasthanam//Kumbabishekam//EN',
		'CALSCALE:GREGORIAN',
		'BEGIN:VEVENT',
		`UID:kumbabishekam-2027@${new URL(site.url).host}`,
		`DTSTAMP:${toIcsUtc(new Date().toISOString())}`, // when this file was generated
		`DTSTART:${toIcsUtc(kumbabishekam.start)}`,
		`DTEND:${toIcsUtc(kumbabishekam.end)}`,
		`SUMMARY:${kumbabishekam.title} — ${site.name}`,
		`LOCATION:${site.name}\\, ${a.street}\\, ${a.locality} ${a.postalCode}\\, ${a.region}`,
		`DESCRIPTION:Maha Kumbabishekam muhurtham ${kumbabishekam.timeLabel}. Details: ${site.url}/#kumbabishekam`,
		`URL:${site.url}/#kumbabishekam`,
		'BEGIN:VALARM',
		'TRIGGER:-P1D',
		'ACTION:DISPLAY',
		`DESCRIPTION:Maha Kumbabishekam tomorrow at ${site.place}`,
		'END:VALARM',
		'END:VEVENT',
		'END:VCALENDAR',
	]
		.map(fold)
		.join('\r\n');

	return new Response(body, { headers: { 'Content-Type': 'text/calendar; charset=utf-8' } });
};
