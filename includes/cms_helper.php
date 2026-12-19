<?php
// includes/cms_helper.php - Shared data loader & safe rendering helpers
require_once __DIR__ . '/../db.php';

function loadGlobalSiteData(): array {
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }
    $settings  = oraFetchPairs("SELECT setting_key, setting_value FROM site_settings");
    $navRows   = oraFetchAll("SELECT * FROM nav_items ORDER BY display_order ASC, id ASC");
    $nav_items = [];
    foreach ($navRows as $row) {
        $nav_items[$row['category']][] = $row;
    }
    $cache = ['settings' => $settings, 'nav_items' => $nav_items];
    return $cache;
}

function loadCmsPage(string $slug): array {
    $global   = loadGlobalSiteData();
    $page     = oraFetchOne("SELECT * FROM cms_pages WHERE page_slug = :s", [':s' => $slug]) ?: [];
    $contact  = oraFetchOne("SELECT * FROM cms_contacts WHERE page_slug = :s", [':s' => $slug]) ?: [];
    $secRows  = oraFetchAll("SELECT * FROM cms_sections WHERE page_slug = :s ORDER BY sort_order ASC, section_id ASC", [':s' => $slug]);
    $itemRows = oraFetchAll(
        "SELECT * FROM cms_items WHERE page_slug = :s AND is_active = 1 ORDER BY sort_order ASC, item_id ASC",
        [':s' => $slug]
    );

    $sectionsMeta = [];
    foreach ($secRows as $sr) {
        $sectionsMeta[$sr['section_key']] = $sr;
    }

    $itemsByType = [];
    foreach ($itemRows as $r) {
        $itemsByType[$r['section_type']][] = $r;
    }

    return [
        'settings'      => $global['settings'],
        'nav_items'     => $global['nav_items'],
        'page'          => $page,
        'sections_meta' => $sectionsMeta,
        'sections'      => $itemsByType,
        'contact'       => $contact,
    ];
}

function isSectionVisible(array $sectionsMeta, string $key, bool $default = true): bool {
    if (!isset($sectionsMeta[$key])) {
        return $default;
    }
    return ((int)($sectionsMeta[$key]['is_visible'] ?? 1)) === 1;
}

function e(?string $val): string {
    return htmlspecialchars((string)($val ?? ''), ENT_QUOTES, 'UTF-8');
}

/**
 * Allows safe inline formatting tags (<strong>, <b>, <em>, <i>, <br>, <sup>, <sub>)
 * while stripping scripts, event handlers, and all other HTML tags.
 */
function renderRichText(?string $text): string {
    $raw = (string)($text ?? '');
    if ($raw === '') {
        return '';
    }
    // Strip all tags except safe formatting ones
    $clean = strip_tags($raw, '<strong><b><em><i><br><sup><sub>');
    // Remove any attributes from the kept safe tags (prevents onclick/onerror XSS)
    $clean = preg_replace('/<(\/?)(strong|b|em|i|br|sup|sub)(?:\s[^>]*)?\x3E/i', '<$1$2>', $clean);
    // Normalize newlines to <br> if text contains raw line breaks
    $clean = nl2br($clean, false);
    return $clean;
}

/**
 * Splits multi-paragraph text on blank lines (\n\n) and renders separate <p> elements.
 */
function renderParagraphs(?string $text): string {
    $raw = trim((string)($text ?? ''));
    if ($raw === '') {
        return '';
    }
    $parts = preg_split('/\r?\n\s*\r?\n/', $raw);
    $out = '';
    foreach ($parts as $part) {
        $part = trim($part);
        if ($part !== '') {
            $out .= '<p>' . renderRichText($part) . "</p>\n";
        }
    }
    return $out;
}

function renderBulletList(?string $bulletText): array {
    $raw = trim((string)($bulletText ?? ''));
    if ($raw === '') {
        return [];
    }
    $lines = preg_split('/\r?\n/', $raw);
    $out = [];
    foreach ($lines as $ln) {
        $ln = trim($ln);
        if ($ln !== '') {
            $out[] = $ln;
        }
    }
    return $out;
}

function parseTagBadges(?string $tagsJson, string $fallbackCsv = ''): array {
    $raw = trim((string)($tagsJson ?? ''));
    if ($raw !== '') {
        $decoded = json_decode($raw, true);
        if (is_array($decoded) && count($decoded) > 0) {
            return $decoded;
        }
    }
    $out = [];
    foreach (explode(',', $fallbackCsv) as $t) {
        $t = trim($t);
        if ($t !== '') {
            $out[] = ['text' => $t, 'bg' => 'rgba(255, 255, 255, 0.1)', 'color' => '#ffffff'];
        }
    }
    return $out;
}

function safeIcon(?string $iconClass, string $fallback = 'fa-solid fa-star'): string {
    $c = trim((string)($iconClass ?? ''));
    if ($c === '') {
        return $fallback;
    }
    // Keep only valid FontAwesome class characters
    $c = preg_replace('/[^a-zA-Z0-9_\-\s]/', '', $c);
    return $c ?: $fallback;
}

function safeUrl(?string $url): string {
    $u = trim((string)($url ?? ''));
    if ($u === '') {
        return '#';
    }
    $check = preg_replace('/[\x00-\x20]+/', '', $u);
    if (preg_match('/^(javascript|data|vbscript):/i', $check)) {
        return '#';
    }
    return htmlspecialchars($u, ENT_QUOTES, 'UTF-8');
}

function safeCssUrl(?string $url): string {
    $u = trim((string)($url ?? ''));
    $u = str_replace(["'", '"', ')', '(', '\\', '<', '>', "\r", "\n"], '', $u);
    $check = preg_replace('/[\x00-\x20]+/', '', $u);
    if (preg_match('/^(javascript|data|vbscript):/i', $check)) {
        return '';
    }
    return $u;
}

function csrfToken(): string {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(24));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrfToken(?string $token): bool {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    return !empty($_SESSION['csrf_token']) && !empty($token) && hash_equals($_SESSION['csrf_token'], $token);
}

function getManagedDivisions(): array {
    return [
        'advertisement'      => 'Advertisements & Sponsorships',
        'electronic-media'   => 'Electronic Media',
        'events-exhibitions' => 'Events & Exhibitions',
        'photo-videography'  => 'Photography & Videography',
        'print-media'        => 'Print Media',
        'tender-contracts'   => 'Tenders & Contracts',
    ];
}

function truncateText(?string $text, int $limit = 120): string {
    $clean = trim(strip_tags((string)($text ?? '')));
    if ($clean === '') {
        return '';
    }
    if (function_exists('mb_strimwidth')) {
        return mb_strimwidth($clean, 0, $limit, '...');
    }
    return strlen($clean) > $limit ? substr($clean, 0, max(0, $limit - 3)) . '...' : $clean;
}

// ==============================================================================
// PERMANENT REPLACE & DELETE HELPERS (Uploaded Files in images/uploads/)
// ==============================================================================

/**
 * Normalizes a candidate path/URL to canonical "images/uploads/<filename>"
 * or returns null if external, static outside images/uploads/, invalid, or protected.
 */
function normalizeUploadRelPath(?string $raw): ?string {
    $s = trim((string)($raw ?? ''));
    if ($s === '') {
        return null;
    }
    // Strip query string / fragment and decode %20 etc.
    $s = preg_replace('/[?#].*$/', '', $s);
    $s = str_replace('\\', '/', rawurldecode($s));
    // Reject absolute URLs (http://, https://, etc.)
    if (preg_match('#^[a-zA-Z][a-zA-Z0-9+.\-]*://#', $s)) {
        return null;
    }
    // Strip leading ./, ../, or /
    while (preg_match('#^(?:\.\./|\./|/)#', $s)) {
        $s = preg_replace('#^(?:\.\./|\./|/)#', '', $s, 1);
    }
    if (!preg_match('#^images/uploads/([^/]+)$#i', $s, $m)) {
        return null;
    }
    $filename = $m[1];
    if ($filename === '' || $filename === '.' || $filename === '..' || strpos($filename, '..') !== false) {
        return null;
    }
    // Never delete upload directory guard files
    if (in_array(strtolower($filename), ['index.html', 'index.htm', '.htaccess', '.gitkeep'], true)) {
        return null;
    }
    return 'images/uploads/' . $filename;
}

/**
 * Extracts unique canonical "images/uploads/<filename>" references from any string
 * (handles single paths, pipe-delimited widget fields like qr_widget, etc.).
 */
function extractUploadPaths(?string $text): array {
    $s = trim((string)($text ?? ''));
    if ($s === '' || stripos($s, 'uploads') === false) {
        return [];
    }
    $direct = normalizeUploadRelPath($s);
    if ($direct !== null) {
        return [$direct];
    }
    $normalized = str_replace('\\', '/', rawurldecode($s));
    $found = [];
    if (preg_match_all('#images/uploads/([^|"\'\<\>\?\r\n\#\);]+)#i', $normalized, $matches)) {
        foreach ($matches[0] as $hit) {
            $canon = normalizeUploadRelPath(trim($hit));
            if ($canon !== null) {
                $found[strtolower($canon)] = $canon;
            }
        }
    }
    return array_values($found);
}

/**
 * Returns true if any database table/column currently references the uploaded file.
 * Works identically on both Oracle (VARCHAR2 / CLOB) and SQLite (TEXT).
 */
function isUploadFileReferenced(string $canonicalPath): bool {
    $canon = normalizeUploadRelPath($canonicalPath);
    if ($canon === null) {
        return true; // Fail safe: never delete unverified paths
    }
    $filename = basename($canon);
    $escaped  = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], strtolower($filename));
    $pat      = '%' . $escaped . '%';

    $checks = [
        ["SELECT setting_value AS val FROM site_settings WHERE LOWER(setting_value) LIKE :pat ESCAPE '!'", ['val']],
        ["SELECT image_path AS val FROM portrait_slides WHERE LOWER(image_path) LIKE :pat ESCAPE '!'", ['val']],
        ["SELECT image_path AS val FROM hero_slides WHERE LOWER(image_path) LIKE :pat ESCAPE '!'", ['val']],
        ["SELECT url AS val FROM nav_items WHERE LOWER(url) LIKE :pat ESCAPE '!'", ['val']],
        ["SELECT hero_bg_image AS v1, about_image AS v2 FROM cms_pages WHERE LOWER(hero_bg_image) LIKE :pat ESCAPE '!' OR LOWER(about_image) LIKE :pat ESCAPE '!'", ['v1', 'v2']],
        ["SELECT extra_text AS val FROM cms_sections WHERE LOWER(extra_text) LIKE :pat ESCAPE '!'", ['val']],
        ["SELECT image_url AS v1, link_url AS v2 FROM cms_items WHERE LOWER(image_url) LIKE :pat ESCAPE '!' OR LOWER(link_url) LIKE :pat ESCAPE '!'", ['v1', 'v2']],
    ];

    foreach ($checks as [$sql, $cols]) {
        $rows = oraFetchAll($sql, [':pat' => $pat]);
        foreach ($rows as $row) {
            foreach ($cols as $col) {
                $val = (string)($row[$col] ?? '');
                if ($val === '') {
                    continue;
                }
                foreach (extractUploadPaths($val) as $refPath) {
                    if (strcasecmp($refPath, $canon) === 0) {
                        return true;
                    }
                }
            }
        }
    }
    return false;
}

/**
 * Permanently deletes an uploaded file inside images/uploads/ ONLY when
 * no database row still references it. Returns true if a file was deleted.
 */
function deleteUnusedUpload(?string $rawPath): bool {
    $canon = normalizeUploadRelPath($rawPath);
    if ($canon === null) {
        return false;
    }
    if (isUploadFileReferenced($canon)) {
        return false;
    }
    $uploadsDir = realpath(__DIR__ . '/../images/uploads');
    $target     = realpath(__DIR__ . '/../' . $canon);
    if ($uploadsDir === false || $target === false || !is_file($target)) {
        return false;
    }
    if (strpos($target, $uploadsDir . DIRECTORY_SEPARATOR) !== 0) {
        return false;
    }
    return @unlink($target);
}

/**
 * Compares old vs. new field values after a DB UPDATE/MERGE/DELETE, and permanently
 * deletes any uploaded files from images/uploads/ that were replaced or removed and
 * are no longer referenced anywhere in the database.
 * Returns the array of deleted filenames (basenames).
 */
function cleanupOrphanUploads(array $oldTexts, array $newTexts = []): array {
    $oldSet = [];
    foreach ($oldTexts as $t) {
        foreach (extractUploadPaths($t) as $p) {
            $oldSet[strtolower($p)] = $p;
        }
    }
    if (!$oldSet) {
        return [];
    }
    $newKeys = [];
    foreach ($newTexts as $t) {
        foreach (extractUploadPaths($t) as $p) {
            $newKeys[strtolower($p)] = true;
        }
    }
    $deleted = [];
    foreach ($oldSet as $key => $canonPath) {
        if (isset($newKeys[$key])) {
            continue;
        }
        if (deleteUnusedUpload($canonPath)) {
            $deleted[] = basename($canonPath);
        }
    }
    return $deleted;
}

/**
 * Scans images/uploads/ for files that are not referenced by any database row.
 * Returns ['filenames' => [...]].
 */
function listOrphanUploadFiles(): array {
    $uploadsDir = realpath(__DIR__ . '/../images/uploads');
    if ($uploadsDir === false || !is_dir($uploadsDir)) {
        return [];
    }
    $items = @scandir($uploadsDir);
    if (!is_array($items)) {
        return [];
    }
    $orphans = [];
    foreach ($items as $name) {
        if ($name === '.' || $name === '..') {
            continue;
        }
        if (in_array(strtolower($name), ['index.html', 'index.htm', '.htaccess', '.gitkeep'], true)) {
            continue;
        }
        $full = $uploadsDir . DIRECTORY_SEPARATOR . $name;
        if (!is_file($full)) {
            continue;
        }
        $canon = 'images/uploads/' . $name;
        if (!isUploadFileReferenced($canon)) {
            $orphans[] = $name;
        }
    }
    sort($orphans);
    return $orphans;
}

/**
 * Permanently deletes all unreferenced files inside images/uploads/.
 */
function purgeAllOrphanUploads(): array {
    $deleted = [];
    foreach (listOrphanUploadFiles() as $name) {
        if (deleteUnusedUpload('images/uploads/' . $name)) {
            $deleted[] = $name;
        }
    }
    return $deleted;
}
