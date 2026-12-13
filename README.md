# Sri Sivan SAR Samasthanam — website

Static site for **srisivansarsamasthanam.org**, built with [Astro](https://astro.build).
One page: Maha Kumbabishekam invitation, the three yajnas and their kainkaryams,
how to contribute, shareable posters, About Sivan SAR, and contact.

## Everyday edits — no layout code needed

| To change…                                         | Edit                                  |
| -------------------------------------------------- | ------------------------------------- |
| Phone / WhatsApp / UPI number, address, map link   | `src/data/site.ts` → `site`           |
| Kumbabishekam date, time, panchangam               | `src/data/site.ts` → `kumbabishekam`  |
| After the Kumbabishekam (11 Feb 2027)              | just rebuild + upload: the home page hero switches back to the regular Samasthanam hero automatically |
| Add / reword a kainkaryam                          | `src/data/yajnas.ts`                  |
| Add a poster                                       | drop JPG in `src/assets/posters/`, register in `src/data/posters.ts`, reference its `id` from a yajna |

The calendar invite (`/kumbabishekam.ics`), Google Calendar link, countdown,
WhatsApp messages and SEO/structured data all read from these files.

## Seva updates (photos) — no rebuild, no admin page

Volunteers add updates with **hPanel → File Manager**. Each update is just a folder of photos.
It appears at once on `/stories/`, on its own page (shareable on WhatsApp with the photo as
preview) and in "Latest seva updates" on the home page.

**Where**: the folder `seva-updates`, one level **above** `public_html` (created automatically the
first time `/stories/` is opened, with a `HOW-TO-ADD-UPDATES.txt` inside). Re-uploading the website
never touches it. Include it in your own backups.
(If Hostinger ever refuses that location, the code uses `public_html/seva-updates/` instead,
locked by `.htaccess` — then don't delete that folder when re-uploading.)

**For volunteers**
1. Inside `seva-updates`, create a folder named date first, then the title (Tamil or English):
   `2026-12-10 Kudil at Keezhaiyur` (`10-12-2026 …` also works).
2. Upload the photos into it (JPG, PNG or WebP). The first by name is the cover — name it `1.jpg` to choose.
   iPhone: Settings → Camera → Formats → **Most Compatible**, so photos are JPG rather than HEIC.
3. Optional: a `caption.txt` with a few lines about the seva (a blank line starts a new paragraph).
- Hide an update: put `_` at the start of the folder name. Remove it: delete the folder.
- Photos are resized and their location data removed automatically (copies kept in `seva-updates/.cache`).

**How it works**: `public/stories/index.php` reads the folders and renders the pages inside the
page frame built by Astro (`src/pages/stories/shell.astro`); shared PHP is in `public/_lib/`
(blocked from the web). The site name and address reach PHP through the generated
`/stories/config.json`. Needs PHP 8 with GD (Hostinger default). `npm run dev` doesn't run PHP:
updates only appear on the live site.

## Project layout

```text
public/                 copied as-is (favicon, robots.txt, Hostinger .htaccess)
src/assets/art/         hero photo, yajna artwork, blueprint (optimised at build)
src/assets/posters/     kainkaryam posters (optimised at build)
src/assets/brand/       logo
src/components/         Header, Hero, Countdown, SiteFooter, Kumbabishekam, YajnaCard, YajnaSection, ContributeSteps, PosterCard, Lightbox, Icon
src/data/               all content + contact details
src/layouts/BaseLayout  SEO, Open Graph, JSON-LD, fonts
src/pages/              index, kainkaryams/[yajna] (one page per yajna), 404, kumbabishekam.ics, sitemap.xml, stories/ (shell + config.json)
public/stories, public/_lib   PHP for Seva updates
```

Fonts (Marcellus, Noto Serif Tamil) are self-hosted via `@fontsource` — run `npm install` after pulling.

Images in `src/assets` are resized and converted to AVIF/WebP by Astro — keep
originals there (not in `public/`) so they stay optimised.

## Commands

```sh
npm install        # once
npm run dev        # http://localhost:4321
npm run build      # production files → dist/
npm run preview    # check the production build locally
```

## Deploying to Hostinger

Any Hostinger plan with a `public_html` folder works (no Node.js needed — the site is plain files).

1. `npm run build`
2. hPanel → **Websites → Manage → File Manager** → open `public_html/`.
   Remove the old WordPress files (take a backup first via hPanel → Backups).
3. Upload **the contents of `dist/`** (not the folder itself) into `public_html/`.
   Make sure hidden files `.htaccess` and `_astro/.htaccess` are included.
4. hPanel → **Security → SSL**: ensure the free SSL certificate is active.
5. Open https://srisivansarsamasthanam.org, then share it once on WhatsApp to confirm the invitation preview appears.
6. Google Search Console: add the domain and submit `https://srisivansarsamasthanam.org/sitemap.xml`.

For later updates, repeat steps 1 and 3 (overwrite files). FTP (hPanel → Files → FTP Accounts)
with FileZilla is faster than the File Manager for repeat uploads.
