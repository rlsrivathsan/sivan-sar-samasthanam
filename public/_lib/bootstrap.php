<?php
/**
 * Seva updates — shared code for the public story pages.
 *
 * No admin page and no database. Volunteers add an update with Hostinger File Manager:
 *
 *   seva-updates/                         (next to public_html, so re-uploading the website never touches it)
 *     2026-12-10 Kudil at Keezhaiyur/     one folder per update: date, then a title (Tamil or English)
 *       photo1.jpg, photo2.jpg …          JPG, PNG or WebP; the first one (by name) is the cover
 *       video1.mp4 (+ video1.jpg)          MP4 or WebM, played as uploaded; a same-named image is its preview
 *       caption.txt                        optional: a few lines about the seva
 *     seva-numbers.txt                    the "Our seva so far" figures on /stories/ (see SSS_NUMBERS_DEFAULT)
 *     _ongoing-photos/                    photos for the ongoing kainkaryams named in seva-numbers.txt
 *
 * A folder whose name starts with "_" is hidden (a draft). Delete the folder to remove the update.
 * Photos are resized (and their location data removed) on first view and cached in seva-updates/.cache.
 * Videos cannot be converted on shared hosting, so they are streamed as uploaded (with byte ranges for seeking).
 *
 * Plain PHP 8 with the GD extension, both standard on Hostinger shared hosting.
 */
declare(strict_types=1);

const SSS_PHOTO_EDGE = 1600; // px, long edge of full-size photos
const SSS_THUMB_EDGE = 640;  // px, long edge of card thumbnails
const SSS_PER_PAGE   = 12;
const SSS_IMAGE_EXT  = ['jpg', 'jpeg', 'png', 'webp'];
/** Formats every current browser plays. iPhone .mov files are often HEVC, which Chrome and Android cannot play. */
const SSS_VIDEO_TYPES = ['mp4' => 'video/mp4', 'm4v' => 'video/mp4', 'webm' => 'video/webm'];

date_default_timezone_set('Asia/Kolkata'); // dates are in IST
// Never print PHP notices into pages or photos (they would corrupt the JPEG); they still go to the error log.
ini_set('display_errors', '0');

function sss_docroot(): string
{
	$root = $_SERVER['DOCUMENT_ROOT'] ?? '';
	return rtrim($root !== '' ? $root : dirname(__DIR__), '/');
}

/**
 * The updates folder. 1st choice: "seva-updates" next to public_html.
 * Fallback (if the host does not allow that): public_html/seva-updates, locked against direct browsing.
 * Created on first use, with a how-to file for volunteers.
 */
function sss_updates_dir(): string
{
	static $dir = null;
	if ($dir !== null) return $dir;

	foreach ([dirname(sss_docroot()) . '/seva-updates', sss_docroot() . '/seva-updates'] as $c) {
		if ((is_dir($c) || @mkdir($c, 0755, true)) && is_writable($c)) {
			// Kept in step with this code, so volunteers always read the current instructions.
			if (@file_get_contents("$c/HOW-TO-ADD-UPDATES.txt") !== SSS_HOWTO) @file_put_contents("$c/HOW-TO-ADD-UPDATES.txt", SSS_HOWTO);
			// Volunteers edit this one, so it is only created, never overwritten.
			if (!is_file("$c/seva-numbers.txt")) @file_put_contents("$c/seva-numbers.txt", SSS_NUMBERS_DEFAULT);
			if (!is_dir("$c/_ongoing-photos")) @mkdir("$c/_ongoing-photos", 0755);
			// Inside the web root, originals must only be reachable through stories/index.php.
			if (str_starts_with($c, sss_docroot() . '/') && !is_file("$c/.htaccess")) {
				@file_put_contents("$c/.htaccess", "Require all denied\n");
			}
			return $dir = $c;
		}
	}
	http_response_code(500);
	exit('The seva-updates folder could not be created. Please create it next to public_html in Hostinger File Manager.');
}

const SSS_HOWTO = <<<'TXT'
HOW TO ADD A SEVA UPDATE
========================

1. In this folder, create a new folder for the update. Name it with the date first, then a title:

       2026-12-10 Kudil at Keezhaiyur
       2026-12-10 கீழையூர் குடில்

2. Upload the photos into that folder (JPG, PNG or WebP).
   The first photo by name is the cover, so name it 1.jpg (or 01.jpg) if you want to choose it.
   iPhone photos: set Settings > Camera > Formats > Most Compatible, so they are saved as JPG.

   Videos: upload MP4 files into the same folder. Photos and videos are shown in name order.
   Videos received on WhatsApp are already MP4 and play everywhere. Videos straight from an
   iPhone camera (.MOV) often do not play on Android: send them through WhatsApp first and use that copy.
   Keep each video short (under 3 minutes, under 50 MB).
   Optional preview picture: a photo with the same name as the video (video1.mp4 + video1.jpg).

3. Optional: add a file named caption.txt with a few lines about the seva (Tamil or English).
   Leave a blank line between paragraphs.

The update appears on the website at once, at /stories/ and on the home page.

To hide an update without deleting it, add _ to the start of the folder name (e.g. _2026-12-10 ...).
To remove an update, delete its folder.
Do not touch the .cache folder: it holds resized copies of the photos and rebuilds itself.

The numbers at the top of the Seva updates page are in seva-numbers.txt (in this folder).
Open it with the File Manager editor, change the figures, and save.
Photos for the ongoing kainkaryams go in the _ongoing-photos folder; seva-numbers.txt explains how.
TXT;

/** First version of seva-numbers.txt. Edited by volunteers afterwards, so the live figures are in that file. */
const SSS_NUMBERS_DEFAULT = <<<'TXT'
# Numbers shown at the top of the Seva updates page (/stories/).
# Edit this file in Hostinger File Manager and save: the page changes at once.
#
# A figure, one per line:      number | English label | Tamil label (optional)
#   A range is fine (50-70), and so is a word after the number (50-70 crore, 2 lakh, 500+).
# An ongoing kainkaryam, one per line, with no number at the start:      name | one short line about it | photo (optional)
#   The photo is a file name in the _ongoing-photos folder next to this file, e.g.
#   Radha Kalyanam | 3 conducted so far | radha-kalyanam.jpg
# Lines starting with # are notes and are not shown. Delete a line to remove it from the page.

681 | Temples given sheds
1500 | Temples restored, with shrines for Pillayar, Murugan, Shiva, Nandi and the Balipeedam
700 | Temples whose nandavanam (flower garden) is maintained
620 | Temples supplied with kolam powder (kola maavu)
150 | Temples given oil
50-70 crore | Native seeds planted on Parvathamalai: real seeds, not seed balls

Karthigai Somavara pooja | Performed on the Mondays of Karthigai month
Radha Kalyanam | 3 conducted so far
Vastra dhanam | Vastram (cloth) for the deities of temples with limited means

TXT;

/** Site settings, generated by the Astro build (stories/config.json). */
function sss_config(): array
{
	static $cfg = null;
	if ($cfg === null) {
		$raw = @file_get_contents(sss_docroot() . '/stories/config.json');
		$cfg = $raw ? json_decode($raw, true) : null;
		if (!is_array($cfg)) {
			http_response_code(500);
			exit('stories/config.json is missing — upload the full website build.');
		}
	}
	return $cfg;
}

/* ------------------------------------------------------------------ updates */

/**
 * All visible updates, newest first. Each: slug, folder, title, lang, date (Y-m-d),
 * caption, photos (file names, cover first), updated (unix time).
 */
function sss_updates(): array
{
	static $list = null;
	if ($list !== null) return $list;

	$root = sss_updates_dir();
	$list = [];
	foreach (scandir($root) ?: [] as $folder) {
		if ($folder === '' || $folder[0] === '.' || $folder[0] === '_' || !is_dir("$root/$folder")) continue;

		[$date, $title] = sss_parse_folder($folder, (int) filemtime("$root/$folder"));
		$photos = [];
		$videos = [];
		$caption = '';
		$updated = (int) filemtime("$root/$folder");
		foreach (scandir("$root/$folder") ?: [] as $f) {
			if ($f[0] === '.' || !is_file("$root/$folder/$f")) continue;
			$ext = strtolower(pathinfo($f, PATHINFO_EXTENSION));
			if (in_array($ext, SSS_IMAGE_EXT, true)) $photos[] = $f;
			elseif (isset(SSS_VIDEO_TYPES[$ext])) $videos[] = $f;
			elseif ($ext === 'txt' && $caption === '') $caption = trim((string) file_get_contents("$root/$folder/$f"));
			$updated = max($updated, (int) filemtime("$root/$folder/$f"));
		}
		if (!$photos && !$videos && $caption === '') continue; // an empty folder is not an update yet
		natcasesort($photos);
		natcasesort($videos);

		// A photo named like a video (clip.mp4 + clip.jpg) is that video's preview, not a gallery photo.
		$byName = [];
		foreach ($photos as $k => $p) $byName[strtolower(pathinfo($p, PATHINFO_FILENAME))] ??= $k;
		$clips = [];
		foreach ($videos as $v) {
			$k = $byName[strtolower(pathinfo($v, PATHINFO_FILENAME))] ?? null;
			$clips[] = ['file' => $v, 'poster' => $k !== null ? $photos[$k] : null];
			if ($k !== null) unset($photos[$k]);
		}

		$list[] = [
			'folder' => $folder,
			'title' => $title,
			'lang' => sss_lang($title . ' ' . $caption),
			'date' => $date,
			'caption' => $caption,
			'photos' => array_values($photos),
			'videos' => $clips,
			'updated' => $updated,
		];
	}

	// Newest first; folder name breaks ties so the order (and the slugs below) stay stable.
	usort($list, fn($a, $b) => [$b['date'], $b['folder']] <=> [$a['date'], $a['folder']]);

	// Web addresses from the folder name; Tamil-only titles get a date-based address.
	$taken = [];
	foreach (array_reverse(array_keys($list)) as $i) {
		$base = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($list[$i]['title'])), '-');
		$base = $list[$i]['date'] . ($base !== '' ? '-' . substr($base, 0, 60) : '');
		$slug = rtrim($base, '-');
		for ($n = 2; isset($taken[$slug]); $n++) $slug = "$base-$n";
		$taken[$slug] = true;
		$list[$i]['slug'] = $slug;
	}
	return $list;
}

/** "2026-12-10 Kudil at Keezhaiyur" (or "10-12-2026 …") → ['2026-12-10', 'Kudil at Keezhaiyur'] */
function sss_parse_folder(string $folder, int $mtime): array
{
	$name = trim(preg_replace('/\s+/u', ' ', $folder));
	$date = null;
	if (preg_match('/^(\d{4})[-._](\d{1,2})[-._](\d{1,2})/', $name, $m) && checkdate((int) $m[2], (int) $m[3], (int) $m[1])) {
		$date = sprintf('%04d-%02d-%02d', $m[1], $m[2], $m[3]);
	} elseif (preg_match('/^(\d{1,2})[-._](\d{1,2})[-._](\d{4})/', $name, $m) && checkdate((int) $m[2], (int) $m[1], (int) $m[3])) {
		$date = sprintf('%04d-%02d-%02d', $m[3], $m[2], $m[1]);
	}
	if ($date !== null) $name = substr($name, strlen($m[0]));
	$title = trim($name, " -_.\t");
	return [$date ?? date('Y-m-d', $mtime), $title !== '' ? $title : 'Seva update'];
}

function sss_find_update(string $slug): ?array
{
	foreach (sss_updates() as $u) if ($u['slug'] === $slug) return $u;
	return null;
}

/* ------------------------------------------------------------------ photos */

/**
 * Serve a resized copy of an update photo (cached), with phone rotation applied and
 * all metadata (GPS, camera) removed. $size: 'full' or 'thumb'.
 */
function sss_send_photo(array $u, int $n, string $size): never
{
	sss_send_image(sss_media_path($u, $u['photos'][$n] ?? null), $size);
}

/** Absolute path of a file in an update's folder, or '' when there is none. */
function sss_media_path(array $u, ?string $file): string
{
	return $file !== null ? sss_updates_dir() . '/' . $u['folder'] . '/' . $file : '';
}

/** Send image $src resized to $size ('full' or 'thumb') from the cache, creating it on first use. */
function sss_send_image(string $src, string $size): never
{
	if ($src === '' || !is_file($src)) {
		http_response_code(404);
		exit;
	}
	$edge = $size === 'thumb' ? SSS_THUMB_EDGE : SSS_PHOTO_EDGE;
	$cacheDir = sss_updates_dir() . '/.cache';
	if (!is_dir($cacheDir)) @mkdir($cacheDir, 0755, true);
	$cached = $cacheDir . '/' . md5($src . '|' . filemtime($src) . '|' . filesize($src)) . "-$edge.jpg";

	if (!is_file($cached) && !sss_resize($src, $edge, $cached)) {
		http_response_code(415);
		exit('This photo could not be read. Please upload it as JPG.');
	}
	header('Content-Type: image/jpeg');
	header('Content-Length: ' . filesize($cached));
	header('Cache-Control: public, max-age=86400');
	readfile($cached);
	exit;
}

/** Resize $src to fit $edge (never upscale), fix rotation, save as progressive JPEG. */
function sss_resize(string $src, int $edge, string $dest): bool
{
	@ini_set('memory_limit', '512M'); // 12-megapixel phone photos need room in GD
	$info = @getimagesize($src);
	$type = $info[2] ?? 0;
	$img = match ($type) {
		IMAGETYPE_JPEG => @imagecreatefromjpeg($src),
		IMAGETYPE_PNG  => @imagecreatefrompng($src),
		IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($src) : false,
		default        => false,
	};
	if (!$img) return false;

	// Phones store rotation in EXIF; apply it so photos are not sideways.
	if ($type === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
		$o = (int) (@exif_read_data($src)['Orientation'] ?? 1);
		$deg = [3 => 180, 6 => -90, 8 => 90][$o] ?? 0;
		if ($deg) $img = imagerotate($img, $deg, 0);
	}

	$sw = imagesx($img);
	$sh = imagesy($img);
	$scale = min(1, $edge / max($sw, $sh));
	$w = max(1, (int) round($sw * $scale));
	$h = max(1, (int) round($sh * $scale));
	$dst = imagecreatetruecolor($w, $h);
	imagefill($dst, 0, 0, imagecolorallocate($dst, 255, 255, 255)); // flatten PNG transparency
	imagecopyresampled($dst, $img, 0, 0, 0, 0, $w, $h, $sw, $sh);
	imageinterlace($dst, true);
	$tmp = "$dest.tmp";
	// (No imagedestroy(): GD images are freed automatically, and the call is deprecated in PHP 8.5.)
	return imagejpeg($dst, $tmp, $edge === SSS_THUMB_EDGE ? 78 : 82) && rename($tmp, $dest);
}

/** Public URL of photo $n of an update. */
function sss_photo_url(array $u, int $n, bool $thumb = false): string
{
	return '/stories/photo/' . $u['slug'] . '/' . ($n + 1) . ($thumb ? '-sm' : '') . '.jpg';
}

/* ------------------------------------------------------------------ videos */

/** Public URL of video $n of an update; the extension follows the uploaded file (mp4 or webm). */
function sss_video_url(array $u, int $n): string
{
	$ext = strtolower(pathinfo($u['videos'][$n]['file'], PATHINFO_EXTENSION)) === 'webm' ? 'webm' : 'mp4';
	return '/stories/video/' . $u['slug'] . '/' . ($n + 1) . '.' . $ext;
}

/** Preview picture of video $n, or null when the volunteer did not add one. */
function sss_poster_url(array $u, int $n, bool $thumb = false): ?string
{
	return $u['videos'][$n]['poster'] !== null
		? '/stories/video/' . $u['slug'] . '/' . ($n + 1) . ($thumb ? '-sm' : '') . '.jpg'
		: null;
}

/** Cover picture of an update: the first photo, else the first video preview, else null. */
function sss_cover_url(array $u, bool $thumb = false): ?string
{
	if ($u['photos']) return sss_photo_url($u, 0, $thumb);
	foreach (array_keys($u['videos']) as $n) {
		$url = sss_poster_url($u, $n, $thumb);
		if ($url !== null) return $url;
	}
	return null;
}

/**
 * Stream video $n as uploaded. Honours a single byte range (RFC 9110), which iPhones
 * require before they play a video at all and every browser uses for seeking.
 */
function sss_send_video(array $u, int $n): never
{
	$file = $u['videos'][$n]['file'] ?? null;
	$src = sss_media_path($u, $file);
	if ($src === '' || !is_file($src)) {
		http_response_code(404);
		exit;
	}
	$size = (int) filesize($src);
	$mtime = (int) filemtime($src);
	$etag = '"' . md5($src . '|' . $mtime . '|' . $size) . '"';

	@ini_set('zlib.output_compression', '0'); // byte ranges must address the file itself
	header('Content-Type: ' . SSS_VIDEO_TYPES[strtolower(pathinfo($file, PATHINFO_EXTENSION))]);
	header('Accept-Ranges: bytes');
	header('Cache-Control: public, max-age=86400');
	header('ETag: ' . $etag);
	header('Last-Modified: ' . gmdate('D, d M Y H:i:s', $mtime) . ' GMT');
	if (trim($_SERVER['HTTP_IF_NONE_MATCH'] ?? '') === $etag) {
		http_response_code(304);
		exit;
	}

	$start = 0;
	$end = $size - 1;
	$range = $_SERVER['HTTP_RANGE'] ?? '';
	$ifRange = $_SERVER['HTTP_IF_RANGE'] ?? '';
	// A malformed or multi-part range is ignored (the whole file is sent), as the RFC allows.
	if ($range !== '' && ($ifRange === '' || $ifRange === $etag)
		&& preg_match('/^bytes=(\d*)-(\d*)$/', trim($range), $m) && ($m[1] !== '' || $m[2] !== '')) {
		if ($m[1] === '') {
			$start = max(0, $size - (int) $m[2]); // "bytes=-500": the last 500 bytes
		} else {
			$start = (int) $m[1];
			if ($m[2] !== '') $end = min($end, (int) $m[2]);
		}
		if ($start >= $size || $start > $end) {
			http_response_code(416);
			header("Content-Range: bytes */$size");
			exit;
		}
		http_response_code(206);
		header("Content-Range: bytes $start-$end/$size");
	}
	header('Content-Length: ' . ($end - $start + 1));
	if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'HEAD') exit;

	@set_time_limit(0);
	while (ob_get_level() > 0) ob_end_clean();
	$fh = fopen($src, 'rb');
	if ($fh === false) exit;
	fseek($fh, $start);
	for ($left = $end - $start + 1; $left > 0 && !feof($fh) && !connection_aborted();) {
		$chunk = fread($fh, min(1 << 20, $left));
		if ($chunk === false || $chunk === '') break;
		echo $chunk;
		flush();
		$left -= strlen($chunk);
	}
	fclose($fh);
	exit;
}

/* ----------------------------------------------------------- seva numbers */

/**
 * The "Our seva so far" panel, read from seva-updates/seva-numbers.txt.
 * Returns ['stats' => [[from, to|null, suffix, label, labelTa]…], 'ongoing' => [[name, text, photo path|null]…], 'asOf' => unix time].
 */
function sss_numbers(): array
{
	$file = sss_updates_dir() . '/seva-numbers.txt';
	$raw = is_file($file) ? (string) @file_get_contents($file) : '';
	$stats = $ongoing = [];
	foreach (preg_split('/\R/u', $raw) as $line) {
		$line = trim($line);
		if ($line === '' || $line[0] === '#') continue;
		$f = array_map('trim', explode('|', $line));
		// "681", "1,500", "50-70 crore", "500+"
		if (preg_match('/^(\d[\d,]*)(?:\s*[-–]\s*(\d[\d,]*))?\s*(.*)$/u', $f[0], $m)) {
			$stats[] = [
				(int) str_replace(',', '', $m[1]),
				$m[2] !== '' ? (int) str_replace(',', '', $m[2]) : null,
				$m[3],
				$f[1] ?? '',
				$f[2] ?? '',
			];
		} else {
			$ongoing[] = [$f[0], $f[1] ?? '', sss_ongoing_photo($f[2] ?? '')];
		}
	}
	return ['stats' => $stats, 'ongoing' => $ongoing, 'asOf' => is_file($file) ? (int) filemtime($file) : time()];
}

/** Path of a photo in _ongoing-photos, or null when the name is empty, not an image or not there. */
function sss_ongoing_photo(string $name): ?string
{
	$name = basename(trim($name)); // a file name only, never a path
	if ($name === '' || !in_array(strtolower(pathinfo($name, PATHINFO_EXTENSION)), SSS_IMAGE_EXT, true)) return null;
	$path = sss_updates_dir() . '/_ongoing-photos/' . $name;
	return is_file($path) ? $path : null;
}

/** Indian digit grouping: 1500000 → "15,00,000". */
function sss_num(int $n): string
{
	$s = (string) $n;
	if (strlen($s) <= 3) return $s;
	$head = substr($s, 0, -3);
	return ltrim(strrev(chunk_split(strrev($head), 2, ',')), ',') . ',' . substr($s, -3);
}

/* ------------------------------------------------------------------ helpers */

/** HTML-escape. Use for every value printed into a page. */
function e(?string $s): string
{
	return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** 'ta' when the text contains Tamil letters, else 'en'. */
function sss_lang(string $text): string
{
	return preg_match('/[\x{0B80}-\x{0BFF}]/u', $text) ? 'ta' : 'en';
}

/** Plain text → paragraphs: blank line = new paragraph, single newline = line break. */
function sss_paragraphs(string $text): string
{
	$text = trim(str_replace("\r\n", "\n", $text));
	if ($text === '') return '';
	$out = '';
	foreach (preg_split("/\n{2,}/", $text) as $p) {
		$out .= '<p lang="' . sss_lang($p) . '">' . nl2br(e(trim($p)), false) . "</p>\n";
	}
	return $out;
}

function sss_excerpt(string $text, int $len = 160): string
{
	$t = trim(preg_replace('/\s+/u', ' ', $text));
	if (mb_strlen($t) <= $len) return $t;
	$cut = mb_substr($t, 0, $len);
	$sp = mb_strrpos($cut, ' ');
	return rtrim(mb_substr($cut, 0, $sp ?: $len), ' ,.;:') . '…';
}

/** "2026-11-12" → "12 November 2026" */
function sss_date(string $ymd): string
{
	$t = strtotime($ymd);
	return $t ? date('j F Y', $t) : $ymd;
}

/** WhatsApp link with a pre-filled message (api.whatsapp.com keeps emoji intact, like the rest of the site). */
function sss_wa_link(string $text, string $to = ''): string
{
	return 'https://api.whatsapp.com/send?' . ($to !== '' ? 'phone=' . rawurlencode($to) . '&' : '') . 'text=' . rawurlencode($text);
}
