<?php
/**
 * Public "Seva updates" pages, rendered on the server so Google and WhatsApp link
 * previews see the full update. Updates are plain folders of photos — see _lib/bootstrap.php.
 *
 *   /stories/                         list (?page=N)
 *   /stories/<slug>/                  one update
 *   /stories/photo/<slug>/<n>.jpg     photo n (n-sm.jpg = thumbnail)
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
			'thumb' => $u['photos'] ? sss_photo_url($u, 0, true) : null,
			'alt' => $u['title'],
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
	$img = $u['photos']
		? '<img src="' . e(sss_photo_url($u, 0, true)) . '" alt="' . e($u['title']) . '" loading="lazy" width="640" height="480">'
		: '<span class="noimg" aria-hidden="true">ॐ</span>';
	$excerpt = sss_excerpt($u['caption']);
	return '<a class="story-card" href="/stories/' . e($u['slug']) . '/">' . $img
		. '<span class="body"><span class="story-meta">'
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
	$photos = '';
	foreach ($u['photos'] as $i => $_) {
		$full = sss_photo_url($u, $i);
		$photos .= '<a href="' . e($full) . '" data-lightbox data-title="' . e($u['title'])
			. '" data-alt="' . e($u['title']) . '" data-file="' . e($u['slug'] . '-' . ($i + 1) . '.jpg') . '" data-share-url="' . e($url) . '">'
			. '<img src="' . e($i === 0 ? $full : sss_photo_url($u, $i, true)) . '" alt="' . e($u['title']) . '"'
			. ($i ? ' loading="lazy"' : '') . '></a>';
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
	render("{$u['title']} — {$site['name']}", $desc, "/stories/{$u['slug']}/", $u['photos'] ? sss_photo_url($u, 0) : null, $html);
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

$html = '<div class="wrap">'
	. '<header class="stories-head"><span class="kicker" lang="ta">சேவை செய்திகள்</span>'
	. '<h1>Seva updates</h1>'
	. '<p>Photos and news from the kainkaryams of ' . e($site['name']) . ', ' . e($site['place']) . '.</p></header>'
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
