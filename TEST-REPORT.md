# Test report — 12 Nov 2026

Build: Astro 7.2.9, static output. Tested in Chrome at desktop (1366 px) and phone (390 px, 2× density).
Result: **33 / 33 automated checks pass**, plus a manual English, Tamil and meaning review.

## 1. Poster spelling (text inside the images)

Each fix reuses letters taken from the same poster, so the poster's own font is kept.

| Poster | Was | Now |
| --- | --- | --- |
| Aalayam Erppom | AALYAM ERPPOM | AALAYAM ERPPOM |
| Aalayam Erppom, card 1 | மஊதாந்திர (broken glyph) | மாதாந்திர |
| Aalayam Erppom, card 3 | வழுக்கமான ("slippery") | வழக்கமான ("regular") |
| Aalayam Erppom, card 4 heading | சிவஊராத்திரி (broken glyph) | சிவராத்திரி |
| Aalayam Erppom, card 4 text | அன்னாபிஷேகரும், | அன்னாபிஷேகம், |
| Aalayam Erppom, contact box | விவரங்ஙள: | விவரங்கள்: |
| Aalayam Erppom, contact box | திருவெங்காடு | திருவெண்காடு |
| Kainkaryams overview | THIRUVENGADU | THIRUVENKADU |
| Kainkaryams overview | Nandhavan Kainkaryam | Nandhavana Kainkaryam |
| Goshala, logo | ஸ்ார் (stray pulli) | ஸார் |

Checked and **correct**, no change needed: the Pithru title பித்ரு யஜ்ஞ, Nandhavana's பங்களிக்கவும், the Kumbabishekam invitation and Vaanam Paartha Lingam.

These were left as they are, because they are spelling variants or design choices rather than errors:
- "SAR" written in English inside the Tamil line on the Aalayam poster.
- Variant spellings on the overview poster: Abhishegham, Siva Rathri, Parvadhamalai, Vaanampaatha.
- மகா and மஹா mixed across the posters.
- Unreadable AI-generated lettering on the book pages inside the logo.
- The tight "SAR SAMASTHANAM" kerning in the logo.

## 2. Content

- **Five yajnas** in classical order. Names are spelled Yajna in English and யஜ்ஞம் in Tamil.
  - **Brahma:** Veda Patasalai, Education support.
  - **Deva:** temple sevas.
  - **Pithru:** last rites, elderly sanyasis.
  - **Manushya:** Annadhanam.
  - **Bhoota:** Goshala, Nandhavanam, Maha Vilvam, trees, Parvathamalai.
- **Scripture panels:** Brahma and Manushya have no artwork, so they show the defining verse instead. Both verses are from Taittiriya Upanishad 1.11: "svādhyāya-pravacanābhyāṃ na pramaditavyam" and "atithi devo bhava".
- **Place name** is now Thiruvenkadu everywhere on the site. The search description also includes "Thiruvengadu".
- **WhatsApp:** every button sends its own message. That is 22 different messages; the Kumbabishekam one names the event and the date.
- **Corrections:**
  - Sivan SAR attained siddhi in 1996, so the About text now says "was the younger brother… in his Poorvashrama".
  - The book title is now spelled "Yenipadigalil Maanthargal", the most common spelling.
  - The Kumbabishekam heading now reads மஹா கும்பாபிஷேக அழைப்பிதழ், matching the invitation.
  - I removed a promise the site made but I couldn't confirm (that the trust shares the sankalpam).

## 3. Automated checks (all pass)

| Area | What was checked |
| --- | --- |
| Images | All 20 load on desktop and phone, and every content image has alt text. |
| Errors | No JavaScript errors and no failed requests. Fonts are now hosted with the site, so there is no Google Fonts request. |
| Layout | No sideways scrolling on phone. The menu opens, and closes after a tap. The bottom Call / WhatsApp / Contribute bar shows. |
| Links | No duplicate IDs. All 25 in-page links resolve. Phone links are valid, and WhatsApp chats go to +91 91766 15230. |
| Kumbabishekam | The countdown matches 11 Feb 2027 09:00 IST, and the calendar file has the right time. |
| Posters | The viewer opens with English and Tamil titles. Save gives a readable file name. Share falls back to WhatsApp. Esc and a click outside both close it. |
| Accessibility | axe WCAG 2 A/AA finds 0 problems. Text contrast was fixed (darker saffron), and there is exactly one H1. |
| SEO | Title, description, canonical link, Open Graph image, event details for Google, sitemap and robots.txt are all correct. |

## 4. Bugs found and fixed during testing

- **Missing spaces:** "tapTake part", "inYenipadigalil" and "GoshalaComing soon". The whole built page was checked afterwards and none are left.
- **Hard-to-read digits:** the Marcellus font draws 1 like I and 0 like O. Dates, the countdown, statistics and phone numbers now use the body font.
- **Contrast:** saffron text was below 4.5:1 in 10 places.
- **Wrapping:** Tamil panchangam terms broke in the middle of a word.
- **Footer:** the bottom row wasn't centred.

## 5. For the trust to confirm

- The Pithru poster lists education and sanyasi care under Pithru Yajna. On the site, education is now under Brahma Yajna, as you chose.
- The site assumes WhatsApp messages go to +91 91766 15230. Please confirm that number is on WhatsApp.
- The panchangam details (Revathi, Siddha yogam, Meena lagnam, Thai 28) are taken exactly as printed on the invitation.

## 6. Seva updates (admin + story pages) — 50 / 50 pass

Tested on Apache + PHP 8.3 with the real `.htaccess` files (as Hostinger runs them), using a phone-size browser.

- **Setup & sign-in:** one-time setup code from File Manager; password stored only as a hash; 5 wrong passwords → 15-minute lockout; sign-out after 2 h idle.
- **Adding stories:** Tamil-only, English-only and bilingual stories; drafts stay hidden; a story with no title is refused; editing keeps the same web address.
- **Photos:**
  - A 9 MB phone photo is shrunk in the browser before upload, then stored at 1600 px (under 1.5 MB).
  - Sideways phone photos are turned upright; transparent PNGs become JPEG.
  - Location and camera data (EXIF/GPS) are removed; a non-image file is refused with a clear message.
- **Public pages:**
  - List page with kainkaryam filters; story pages show Tamil title, English subtitle and both texts.
  - "Take part" sends the same WhatsApp message as the home page; Share sends the story link.
  - Unknown or hidden story → 404; the home page shows the latest 3 updates.
- **SEO:** each story has its own title and canonical link, its photo as the WhatsApp/Facebook preview, Article details for Google, and a story sitemap; the admin is excluded from search engines.
- **Security:**
  - Changes without a valid session or form token are refused, and scripts typed into a story are shown as plain text.
  - The private PHP, the page template and any attempt to reach files outside the photo folder are blocked (403/404).
- **Safety:** deleting a story or a photo is recoverable for 30 days (previous version, daily snapshots, photo trash), and **re-uploading the website keeps every story**.

Regression: the main site suite (now 35 checks, including the per-second countdown) passes on the same server.

## 7. Kumbabishekam hero + shorter home page — 48 / 48 pass (site suite)

- **Hero:**
  - The first screen is the invitation: the H1 "Maha Kumbabishekam", the date, a live countdown and one main button, "Contribute to Kumbabishekam", which sends its own WhatsApp message.
  - On a phone the button sits at 620 px, above the fold.
- **Home page:** five compact yajna cards replace the long list. The home page is about 7,400 px on desktop (was ~10,400) and about 13,400 px on a phone (was ~38,500).
- **Yajna pages:** each of the 5 pages under `/kainkaryams/<yajna>/` returns 200, has its own H1, title, description and canonical link, a Take part button on every kainkaryam (17 in total) and links to the other four. axe finds 0 problems, and all 5 pages are in the sitemap.
- **Phones:** a yajna page opens with its title and first kainkaryam; the artwork and posters follow.
- **Regression:** the Seva updates suite still passes 50 / 50.

## 8. Trust's content update (13 Nov 2026) — 48 / 48 site, 50 / 50 stories

- **Introduction:** now in the trust's own words — Thiruvenkadu, a village in Sirkazhi taluk of Mayiladuthurai district — with light grammar fixes. The Bhoomi Pooja date is left out until confirmed.
- **Kainkaryams (21 in total):** the trust's list comes first in each yajna; the poster sevas follow.
  - New: Vastram & Kolamaavu, Water line for abhishekam, and Kumbabishekam for needy temples.
  - Annabhishekam now means rice for naivedhyam; Maha Sivarathri is its own entry.
  - Education moved to Manushya Yajna.
  - Renamed kainkaryams keep their old ids, so story links and filters still work.
- **Labels:** Temple duty, Nature duty, Ancestral duty and Human duty, as the trust names them.
- **About section:** the volunteer-driven paragraph comes first, then "As we always say…".
- **Checks:** the built pages were scanned again for missing spaces and none were found.
