<?php
/**
 * Public "Seva updates" pages, rendered on the server so Google and WhatsApp link
 * previews see the full update. Updates are plain folders of photos — see _lib/bootstrap.php.
 *
 *   /stories/                         list (?page=N)
 *   /stories/<slug>/                  one update
 *   /stories/photo/<slug>/<n>.jpg     photo n (n-sm.jpg = thumbnail)
 *   /stories/video/<slug>/<n>.mp4     video n as uploaded (.webm for WebM; <n>.jpg / <n>-sm.jpg = its preview)
 *   /stories/ongoing/<n>.jpg          photo of ongoing kainkaryam n (from seva-numbers.txt)
 *   /stories/?format=json             latest updates for the home page teaser
 *   /stories/sitemap.xml              update URLs for search engines
 *
 * The page frame (header, footer, fonts, styles) comes from shell/index.html,
 * which the Astro build produces from src/pages/stories/shell.astro.
 */
declare(strict_types=1);
require __DIR__ . '/../_lib/bootstrap.php';

$cfg  = sss_config();
$site = $cfg['site'];
$updates = sss_updates();

/* ---------------------------------------------------------------- photos */
if (isset($_GET['photo'])) {
	$u = sss_find_update((string) $_GET['photo']);
	$n = (int) ($_GET['n'] ?? 0) - 1;
	if (!$u || $n < 0) {
		http_response_code(404);
		exit;
	}
	sss_send_photo($u, $n, ($_GET['sm'] ?? '') !== '' ? 'thumb' : 'full');
}

/* ---------------------------------------------------------------- videos */
if (isset($_GET['video'])) {
	$u = sss_find_update((string) $_GET['video']);
	$n = (int) ($_GET['n'] ?? 0) - 1;
	if (!$u || !isset($u['videos'][$n])) {
		http_response_code(404);
		exit;
	}
	if (($_GET['as'] ?? '') === 'jpg') {
		sss_send_image(sss_media_path($u, $u['videos'][$n]['poster']), ($_GET['sm'] ?? '') !== '' ? 'thumb' : 'full');
	}
	sss_send_video($u, $n);
}

/* ------------------------------------------------- ongoing kainkaryam photos */
if (isset($_GET['ongoing'])) {
	$item = sss_numbers()['ongoing'][(int) $_GET['ongoing'] - 1] ?? null;
	sss_send_image($item[2] ?? '', 'thumb');
}

/* ------------------------------------------------------- home page teaser */
if (($_GET['format'] ?? '') === 'json') {
	$limit = max(1, min(12, (int) ($_GET['limit'] ?? 3)));
	$out = [];
	foreach (array_slice($updates, 0, $limit) as $u) {
		$out[] = [
			'url' => "/stories/{$u['slug']}/",
			'title' => $u['title'],
			'lang' => $u['lang'],
			'date' => sss_date($u['date']),
			'excerpt' => sss_excerpt($u['caption'], 120),
			'thumb' => sss_cover_url($u, true),
			'alt' => $u['title'],
			'tag' => $u['videos'] ? 'Video' : null,
		];
	}
	header('Content-Type: application/json; charset=utf-8');
	header('Cache-Control: public, max-age=300');
	echo json_encode($out, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
	exit;
}

/* --------------------------------------------------------------- sitemap */
if (isset($_GET['sitemap'])) {
	header('Content-Type: application/xml; charset=utf-8');
	echo '<?xml version="1.0" encoding="UTF-8"?>', "\n", '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
	$latest = $updates ? date('Y-m-d', max(array_column($updates, 'updated'))) : date('Y-m-d');
	echo '<url><loc>', e($site['url'] . '/stories/'), '</loc><lastmod>', $latest, '</lastmod></url>';
	foreach ($updates as $u) {
		echo '<url><loc>', e("{$site['url']}/stories/{$u['slug']}/"), '</loc><lastmod>', date('Y-m-d', $u['updated']), '</lastmod></url>';
	}
	echo '</urlset>';
	exit;
}

/* ------------------------------------------------------------- rendering */

/** Fill the Astro-built shell with this page's content and meta tags. */
function render(string $title, string $description, string $path, ?string $image, string $content): never
{
	$site = sss_config()['site'];
	$shell = @file_get_contents(__DIR__ . '/shell/index.html');
	if ($shell === false) {
		http_response_code(500);
		exit('stories/shell is missing — upload the full website build.');
	}
	// Update photo for link previews; otherwise the Kumbabishekam invitation, as on the home page.
	$og = $site['url'] . ($image ?? $site['ogDefault']);
	echo strtr($shell, [
		'%%TITLE%%' => e($title),
		'%%DESCRIPTION%%' => e($description),
		'%%CANONICAL%%' => e($site['url'] . $path),
		'%%OG_IMAGE%%' => e($og),
		'<!--STORIES-->' => $content,
	]);
	exit;
}

function not_found(): never
{
	http_response_code(404);
	render('Update not found', 'This seva update could not be found.', '/stories/', null,
		'<div class="wrap stories-empty"><h1>This update could not be found</h1><p><a class="btn btn-primary" href="/stories/">See all seva updates</a></p></div>');
}

/** One update card (also mirrored in the home page teaser script). */
function card(array $u): string
{
	$cover = sss_cover_url($u, true);
	$img = $cover !== null
		? '<img src="' . e($cover) . '" alt="' . e($u['title']) . '" loading="lazy" width="640" height="480">'
		: '<span class="noimg" aria-hidden="true">ॐ</span>';
	$excerpt = sss_excerpt($u['caption']);
	return '<a class="story-card" href="/stories/' . e($u['slug']) . '/">' . $img
		. '<span class="body"><span class="story-meta">'
		. ($u['videos'] ? '<span class="story-tag">Video</span>' : '')
		. '<time datetime="' . e($u['date']) . '">' . e(sss_date($u['date'])) . '</time></span>'
		. '<h2 lang="' . $u['lang'] . '">' . e($u['title']) . '</h2>'
		. ($excerpt !== '' ? '<p lang="' . sss_lang($excerpt) . '">' . e($excerpt) . '</p>' : '')
		. '</span></a>';
}

/* ------------------------------------------------------------ one update */
if (isset($_GET['s'])) {
	$u = sss_find_update((string) $_GET['s']);
	if (!$u) not_found();

	$url = "{$site['url']}/stories/{$u['slug']}/";
	// Photos and videos together, in file-name order, as the volunteer arranged them.
	$media = [];
	foreach ($u['photos'] as $i => $f) $media[] = [$f, 'photo', $i];
	foreach ($u['videos'] as $i => $v) $media[] = [$v['file'], 'video', $i];
	usort($media, fn($a, $b) => strnatcasecmp($a[0], $b[0]));

	$photos = '';
	foreach ($media as $pos => [, $kind, $i]) {
		if ($kind === 'video') {
			$poster = sss_poster_url($u, $i);
			// Without a preview picture, "#t=0.1" makes iPhones show the first frame instead of a black box.
			$photos .= '<video class="story-video" controls playsinline preload="metadata"'
				. ($poster !== null ? ' poster="' . e($poster) . '"' : '')
				. ' src="' . e(sss_video_url($u, $i) . ($poster === null ? '#t=0.1' : '')) . '"'
				. ' aria-label="' . e($u['title']) . ' — video ' . ($i + 1) . '"></video>';
			continue;
		}
		$full = sss_photo_url($u, $i);
		$photos .= '<a href="' . e($full) . '" data-lightbox data-title="' . e($u['title'])
			. '" data-alt="' . e($u['title']) . '" data-file="' . e($u['slug'] . '-' . ($i + 1) . '.jpg') . '" data-share-url="' . e($url) . '">'
			. '<img src="' . e($pos === 0 ? $full : sss_photo_url($u, $i, true)) . '" alt="' . e($u['title']) . '"'
			. ($pos ? ' loading="lazy"' : '') . '></a>';
	}

	$share = "🙏 {$u['title']}\n{$site['name']}, {$site['place']}\n$url";
	$cta = '<a class="btn btn-gold" href="/#contribute">Contribute</a>'
		. '<a class="btn btn-light" href="' . e(sss_wa_link($share)) . '" target="_blank" rel="noopener">Share on WhatsApp</a>';

	$ld = array_filter([
		'@context' => 'https://schema.org',
		'@type' => 'Article',
		'headline' => mb_substr($u['title'], 0, 110),
		'datePublished' => $u['date'],
		'dateModified' => date('Y-m-d', $u['updated']),
		'inLanguage' => $u['lang'],
		'image' => array_map(fn($i) => $site['url'] . sss_photo_url($u, $i), array_keys($u['photos'])),
		// Google lists a video only when it has a thumbnail.
		'video' => array_values(array_filter(array_map(function ($i) use ($u, $site) {
			$thumb = sss_poster_url($u, $i) ?? sss_cover_url($u);
			return $thumb === null ? null : [
				'@type' => 'VideoObject',
				'name' => $u['title'],
				'description' => sss_excerpt($u['caption'] !== '' ? $u['caption'] : $u['title'], 155),
				'thumbnailUrl' => $site['url'] . $thumb,
				'uploadDate' => $u['date'],
				'contentUrl' => $site['url'] . sss_video_url($u, $i),
			];
		}, array_keys($u['videos'])))),
		'author' => ['@type' => 'Organization', 'name' => $site['name'], 'url' => $site['url']],
		'publisher' => ['@type' => 'Organization', 'name' => $site['name'], 'url' => $site['url']],
		'mainEntityOfPage' => $url,
	], fn($v) => $v !== []);

	$html = '<article class="wrap story">'
		. '<nav class="crumbs" aria-label="Breadcrumb"><a href="/">Home</a> › <a href="/stories/">Seva updates</a></nav>'
		. '<p class="story-meta"><time datetime="' . e($u['date']) . '">' . e(sss_date($u['date'])) . '</time></p>'
		. '<h1 lang="' . $u['lang'] . '">' . e($u['title']) . '</h1>'
		. ($photos !== '' ? '<div class="story-photos">' . $photos . '</div>' : '')
		. ($u['caption'] !== '' ? '<div class="story-text">' . sss_paragraphs($u['caption']) . '</div>' : '')
		. '<aside class="story-cta"><p>Every kainkaryam is carried out with the support of devotees like you.</p><div class="actions">' . $cta . '</div></aside>'
		. '</article>'
		. '<script type="application/ld+json">' . json_encode($ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) . '</script>';

	$desc = sss_excerpt($u['caption'] !== '' ? $u['caption'] : $u['title'], 155);
	render("{$u['title']} — {$site['name']}", $desc, "/stories/{$u['slug']}/", sss_cover_url($u), $html);
}

/* --------------------------------------------------------------- list */
$pages = max(1, (int) ceil(count($updates) / SSS_PER_PAGE));
$page = max(1, min($pages, (int) ($_GET['page'] ?? 1)));
$items = array_slice($updates, ($page - 1) * SSS_PER_PAGE, SSS_PER_PAGE);

$pager = '';
if ($pages > 1) {
	if ($page > 1) $pager .= '<a class="btn btn-outline" href="' . ($page > 2 ? '/stories/?page=' . ($page - 1) : '/stories/') . '">← Newer</a>';
	if ($page < $pages) $pager .= '<a class="btn btn-outline" href="/stories/?page=' . ($page + 1) . '">Older →</a>';
	$pager = '<nav class="pager" aria-label="Pages">' . $pager . '</nav>';
}

/** "Our seva so far" figures and ongoing kainkaryams (first page only), from seva-numbers.txt. */
function numbers_panel(): string
{
	['stats' => $stats, 'ongoing' => $ongoing, 'asOf' => $asOf] = sss_numbers();
	$out = '';
	if ($stats) {
		$tiles = '';
		foreach ($stats as [$from, $to, $suffix, $label, $labelTa]) {
			// The final figure is in the HTML (search engines, no-JS); the count-up only animates it.
			$num = '<span data-count="' . $from . '">' . sss_num($from) . '</span>'
				. ($to !== null ? '–<span data-count="' . $to . '">' . sss_num($to) . '</span>' : '')
				. ($suffix !== '' ? (ctype_punct($suffix) ? '' : ' ') . '<span class="stat-unit">' . e($suffix) . '</span>' : '');
			$tiles .= '<li><p class="stat-num">' . $num . '</p>'
				. '<p class="stat-label" lang="' . sss_lang($label) . '">' . e($label) . '</p>'
				. ($labelTa !== '' ? '<p class="stat-label-ta" lang="ta">' . e($labelTa) . '</p>' : '')
				. '</li>';
		}
		$out .= '<section class="seva-stats" aria-labelledby="seva-stats-h">'
			. '<span class="kicker" lang="ta">இதுவரை செய்த சேவை</span>'
			. '<h2 id="seva-stats-h">Our seva so far</h2>'
			. '<ul class="stat-grid">' . $tiles . '</ul>'
			. '<p class="stat-asof">Figures as of ' . date('F Y', $asOf) . '</p>'
			. '</section>';
	}
	if ($ongoing) {
		$cards = '';
		foreach ($ongoing as $i => [$name, $text, $photo]) {
			// ?v= changes when the photo is replaced, so browsers do not keep showing the old one.
			$img = $photo !== null
				? '<img src="/stories/ongoing/' . ($i + 1) . '.jpg?v=' . filemtime($photo) . '" alt="' . e($name) . '" loading="lazy" width="640" height="480">'
				: '';
			$cards .= '<li>' . $img . '<div class="body"><h3 lang="' . sss_lang($name) . '">' . e($name) . '</h3>'
				. ($text !== '' ? '<p lang="' . sss_lang($text) . '">' . e($text) . '</p>' : '') . '</div></li>';
		}
		$out .= '<section class="seva-ongoing" aria-labelledby="seva-ongoing-h">'
			. '<h2 id="seva-ongoing-h">Ongoing kainkaryams</h2>'
			. '<ul class="ongoing-grid">' . $cards . '</ul>'
			. '</section>';
	}
	return $out;
}

$panel = $page === 1 ? numbers_panel() : '';

$html = '<div class="wrap">'
	. '<header class="stories-head"><span class="kicker" lang="ta">சேவை செய்திகள்</span>'
	. '<h1>Seva updates</h1>'
	. '<p>Photos and news from the kainkaryams of ' . e($site['name']) . ', ' . e($site['place']) . '.</p></header>'
	. $panel
	. ($panel !== '' && $items ? '<h2 class="updates-h">Latest updates</h2>' : '')
	. ($items
		? '<div class="story-grid">' . implode('', array_map('card', $items)) . '</div>'
		: '<p class="stories-empty">New updates will appear here soon.<br><a href="/#kainkaryams">See the kainkaryams you can take part in</a></p>')
	. $pager
	. '</div>';

render(
	"Seva updates — {$site['name']}, {$site['place']}",
	"Photos and news from the kainkaryams of {$site['name']}, {$site['place']}.",
	$page > 1 ? "/stories/?page=$page" : '/stories/',
	null,
	$html,
);
