<?php
// admin/save_page.php - Full v4 CRUD, Upload, Visibility, Reorder & Permanent Replace/Delete Handler
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
require_once '../includes/cms_helper.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: dashboard.php');
    exit;
}

if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
    die('Invalid security token (CSRF). Go back, refresh the page, and try again.');
}

$allowedSlugs = array_keys(getManagedDivisions());
$slug   = trim($_POST['page_slug'] ?? '');
$tab    = trim($_POST['tab'] ?? 'hero');
$action = trim($_POST['action'] ?? '');

if (!in_array($slug, $allowedSlugs, true)) {
    die('Invalid division page.');
}

function cleanupTempUploads(array $paths): void {
    foreach ($paths as $p) {
        if ($p !== '' && file_exists($p)) {
            @unlink($p);
        }
    }
}

function redirectEdit(string $slug, string $tab, string $key, string $val, array $purgedFiles = []): void {
    $url = "edit_page.php?slug=" . urlencode($slug) . "&tab=" . urlencode($tab) . "&" . $key . "=" . urlencode($val);
    if (!empty($purgedFiles)) {
        $url .= "&purged=" . count($purgedFiles) . "&purged_files=" . urlencode(implode(', ', $purgedFiles));
    }
    header("Location: " . $url);
    exit;
}

function handleDivUpload(string $field, string $fallback, ?string &$uploadErr = null, array &$newlyUploaded = []): string {
    if (!isset($_FILES[$field])) {
        return $fallback;
    }
    $errCode = $_FILES[$field]['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($errCode === UPLOAD_ERR_NO_FILE) {
        return $fallback;
    }
    if ($errCode !== UPLOAD_ERR_OK) {
        $uploadErr = 'upload_failed';
        return $fallback;
    }
    $dir = '../images/uploads/';
    if (!is_dir($dir) && !@mkdir($dir, 0755, true)) {
        $uploadErr = 'upload_failed';
        return $fallback;
    }
    $ext = strtolower(pathinfo($_FILES[$field]['name'] ?? '', PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'], true)) {
        $uploadErr = 'invalid_file_type';
        return $fallback;
    }
    $name = 'div_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    $dest = $dir . $name;
    if (!move_uploaded_file($_FILES[$field]['tmp_name'], $dest)) {
        $uploadErr = 'upload_failed';
        return $fallback;
    }
    $newlyUploaded[] = $dest;
    return 'images/uploads/' . $name;
}

function normalizeTagsInput(string $raw): string {
    $raw = trim($raw);
    if ($raw === '') {
        return '';
    }
    $decoded = json_decode($raw, true);
    if (is_array($decoded)) {
        return json_encode($decoded, JSON_UNESCAPED_UNICODE);
    }
    $tags = [];
    foreach (preg_split('/\r?\n/', $raw) as $line) {
        $line = trim($line);
        if ($line === '') continue;
        $parts = array_map('trim', explode('|', $line));
        if ($parts[0] !== '') {
            $tags[] = [
                'text'  => $parts[0],
                'bg'    => (!empty($parts[1]) ? $parts[1] : 'rgba(245, 158, 11, 0.2)'),
                'color' => (!empty($parts[2]) ? $parts[2] : '#fcd34d'),
            ];
        }
    }
    return $tags ? json_encode($tags, JSON_UNESCAPED_UNICODE) : '';
}

$msg           = 'saved';
$uploadErr     = null;
$newlyUploaded = [];
$purgedFiles   = [];

if ($action === 'update_page') {
    $pageTitle = trim($_POST['page_title'] ?? '');
    $heroTitle = trim($_POST['hero_title'] ?? '');
    if ($pageTitle === '' || $heroTitle === '') {
        redirectEdit($slug, $tab, 'err', 'page_required');
    }

    // Fetch existing image paths BEFORE overwriting
    $oldPage = oraFetchOne("SELECT hero_bg_image, about_image FROM cms_pages WHERE page_slug = :s", [':s' => $slug]) ?: [];

    $heroBg   = handleDivUpload('hero_bg_image_file', trim($_POST['hero_bg_image'] ?? ''), $uploadErr, $newlyUploaded);
    $aboutImg = handleDivUpload('about_image_file', trim($_POST['about_image'] ?? ''), $uploadErr, $newlyUploaded);
    if ($uploadErr !== null) {
        cleanupTempUploads($newlyUploaded);
        redirectEdit($slug, $tab, 'err', $uploadErr);
    }

    oraExecute("
        UPDATE cms_pages
        SET page_title      = :pt,
            hero_title      = :ht,
            hero_subtitle   = :hs,
            hero_bg_image   = :hb,
            about_heading   = :ah,
            about_subtitle  = :asub,
            about_content   = :ac,
            about_image     = :ai,
            about_image_alt = :aia,
            updated_at      = CURRENT_TIMESTAMP
        WHERE page_slug     = :s
    ", [
        ':pt'   => $pageTitle,
        ':ht'   => $heroTitle,
        ':hs'   => trim($_POST['hero_subtitle'] ?? ''),
        ':hb'   => $heroBg,
        ':ah'   => trim($_POST['about_heading'] ?? ''),
        ':asub' => trim($_POST['about_subtitle'] ?? ''),
        ':ac'   => trim($_POST['about_content'] ?? ''),
        ':ai'   => $aboutImg,
        ':aia'  => trim($_POST['about_image_alt'] ?? ''),
        ':s'    => $slug,
    ]);

    // Permanently delete old uploaded hero/about images if replaced or cleared
    $purgedFiles = cleanupOrphanUploads(
        [$oldPage['hero_bg_image'] ?? '', $oldPage['about_image'] ?? ''],
        [$heroBg, $aboutImg]
    );
    $msg = 'page_updated';
}
elseif ($action === 'update_section') {
    $secKey = trim($_POST['section_key'] ?? '');
    if ($secKey === '') {
        redirectEdit($slug, $tab, 'err', 'section_required');
    }
    $vis       = isset($_POST['is_visible']) ? 1 : 0;
    $extraText = trim($_POST['extra_text'] ?? '');

    // Capture old extra_text (e.g., Electronic Media qr_widget image paths)
    $oldSec = oraFetchOne(
        "SELECT extra_text FROM cms_sections WHERE page_slug = :s AND section_key = :sk",
        [':s' => $slug, ':sk' => $secKey]
    ) ?: [];

    oraExecute("
        MERGE INTO cms_sections t
        USING (SELECT :s AS page_slug, :sk AS section_key FROM DUAL) src
        ON (t.page_slug = src.page_slug AND t.section_key = src.section_key)
        WHEN MATCHED THEN
          UPDATE SET kicker = :k, heading = :h, subheading = :sub, extra_text = :ex, is_visible = :vis
        WHEN NOT MATCHED THEN
          INSERT (page_slug, section_key, label, kicker, heading, subheading, extra_text, is_visible, sort_order)
          VALUES (:s, :sk, :lbl, :k, :h, :sub, :ex, :vis, :so)
    ", [
        ':s'   => $slug,
        ':sk'  => $secKey,
        ':lbl' => trim($_POST['label'] ?? $secKey),
        ':k'   => trim($_POST['kicker'] ?? ''),
        ':h'   => trim($_POST['heading'] ?? ''),
        ':sub' => trim($_POST['subheading'] ?? ''),
        ':ex'  => $extraText,
        ':vis' => $vis,
        ':so'  => (int)($_POST['sort_order'] ?? 1),
    ]);

    // Permanently delete any replaced uploaded paths inside extra_text
    $purgedFiles = cleanupOrphanUploads([$oldSec['extra_text'] ?? ''], [$extraText]);
    $msg = 'section_updated';
}
elseif ($action === 'add_item') {
    $title = trim($_POST['title'] ?? '');
    if ($title === '') {
        redirectEdit($slug, $tab, 'err', 'title_required');
    }
    $img = handleDivUpload('item_image_file', trim($_POST['image_url'] ?? ''), $uploadErr, $newlyUploaded);
    if ($uploadErr !== null) {
        cleanupTempUploads($newlyUploaded);
        redirectEdit($slug, $tab, 'err', $uploadErr);
    }
    $tags = normalizeTagsInput($_POST['tags_text'] ?? '');
    $act  = isset($_POST['is_active']) ? 1 : 0;
    oraExecute("
        INSERT INTO cms_items
        (page_slug, section_type, category_tag, icon_class, title, subtitle, description, bullet_items, tags_json, image_url, image_alt, link_url, link_label, link_icon, link_target, sort_order, is_active)
        VALUES (:s, :st, :cat, :ic, :t, :sub, :d, :bul, :tj, :img, :ia, :lu, :ll, :li, :lt, :so, :act)
    ", [
        ':s'   => $slug,
        ':st'  => trim($_POST['section_type'] ?? 'portfolio'),
        ':cat' => trim($_POST['category_tag'] ?? ''),
        ':ic'  => trim($_POST['icon_class'] ?? ''),
        ':t'   => $title,
        ':sub' => trim($_POST['subtitle'] ?? ''),
        ':d'   => trim($_POST['description'] ?? ''),
        ':bul' => trim($_POST['bullet_items'] ?? ''),
        ':tj'  => $tags,
        ':img' => $img,
        ':ia'  => trim($_POST['image_alt'] ?? ''),
        ':lu'  => trim($_POST['link_url'] ?? ''),
        ':ll'  => trim($_POST['link_label'] ?? ''),
        ':li'  => trim($_POST['link_icon'] ?? ''),
        ':lt'  => ($_POST['link_target'] ?? '_self') === '_blank' ? '_blank' : '_self',
        ':so'  => (int)($_POST['sort_order'] ?? 1),
        ':act' => $act,
    ]);
    $msg = 'item_added';
}
elseif ($action === 'update_item') {
    $id    = (int)($_POST['item_id'] ?? 0);
    $title = trim($_POST['title'] ?? '');
    if ($id <= 0) {
        redirectEdit($slug, $tab, 'err', 'invalid_item');
    }
    if ($title === '') {
        redirectEdit($slug, $tab, 'err', 'title_required');
    }

    // Fetch existing image_url & link_url BEFORE overwriting
    $oldItem = oraFetchOne(
        "SELECT image_url, link_url FROM cms_items WHERE item_id = :id AND page_slug = :s",
        [':id' => $id, ':s' => $slug]
    ) ?: [];

    $img = handleDivUpload('item_image_file', trim($_POST['image_url'] ?? ''), $uploadErr, $newlyUploaded);
    if ($uploadErr !== null) {
        cleanupTempUploads($newlyUploaded);
        redirectEdit($slug, $tab, 'err', $uploadErr);
    }
    $linkUrl = trim($_POST['link_url'] ?? '');
    $tags    = normalizeTagsInput($_POST['tags_text'] ?? '');
    $act     = isset($_POST['is_active']) ? 1 : 0;

    oraExecute("
        UPDATE cms_items
        SET category_tag = :cat,
            icon_class   = :ic,
            title        = :t,
            subtitle     = :sub,
            description  = :d,
            bullet_items = :bul,
            tags_json    = :tj,
            image_url    = :img,
            image_alt    = :ia,
            link_url     = :lu,
            link_label   = :ll,
            link_icon    = :li,
            link_target  = :lt,
            sort_order   = :so,
            is_active    = :act,
            updated_at   = CURRENT_TIMESTAMP
        WHERE item_id    = :id AND page_slug = :s
    ", [
        ':cat' => trim($_POST['category_tag'] ?? ''),
        ':ic'  => trim($_POST['icon_class'] ?? ''),
        ':t'   => $title,
        ':sub' => trim($_POST['subtitle'] ?? ''),
        ':d'   => trim($_POST['description'] ?? ''),
        ':bul' => trim($_POST['bullet_items'] ?? ''),
        ':tj'  => $tags,
        ':img' => $img,
        ':ia'  => trim($_POST['image_alt'] ?? ''),
        ':lu'  => $linkUrl,
        ':ll'  => trim($_POST['link_label'] ?? ''),
        ':li'  => trim($_POST['link_icon'] ?? ''),
        ':lt'  => ($_POST['link_target'] ?? '_self') === '_blank' ? '_blank' : '_self',
        ':so'  => (int)($_POST['sort_order'] ?? 1),
        ':act' => $act,
        ':id'  => $id,
        ':s'   => $slug,
    ]);

    // Permanently delete old uploaded image/link files replaced or cleared
    $purgedFiles = cleanupOrphanUploads(
        [$oldItem['image_url'] ?? '', $oldItem['link_url'] ?? ''],
        [$img, $linkUrl]
    );
    $msg = 'item_updated';
}
elseif ($action === 'toggle_item') {
    $id = (int)($_POST['item_id'] ?? 0);
    if ($id <= 0) {
        redirectEdit($slug, $tab, 'err', 'invalid_item');
    }
    $new = (int)($_POST['new_state'] ?? 1) === 1 ? 1 : 0;
    oraExecute(
        "UPDATE cms_items SET is_active = :act, updated_at = CURRENT_TIMESTAMP WHERE item_id = :id AND page_slug = :s",
        [':act' => $new, ':id' => $id, ':s' => $slug]
    );
    $msg = $new ? 'item_shown' : 'item_hidden';
}
elseif ($action === 'move_item') {
    $id = (int)($_POST['item_id'] ?? 0);
    if ($id <= 0) {
        redirectEdit($slug, $tab, 'err', 'invalid_item');
    }
    $type = trim($_POST['section_type'] ?? '');
    $dir  = ($_POST['direction'] ?? 'up') === 'down' ? 1 : -1;

    $siblings = oraFetchAll(
        "SELECT item_id, sort_order FROM cms_items WHERE page_slug = :s AND section_type = :st ORDER BY sort_order ASC, item_id ASC",
        [':s' => $slug, ':st' => $type]
    );
    $pos = -1;
    foreach ($siblings as $i => $row) {
        if ((int)$row['item_id'] === $id) {
            $pos = $i;
            break;
        }
    }
    $target = $pos + $dir;
    if ($pos >= 0 && $target >= 0 && $target < count($siblings)) {
        $tmp = $siblings[$pos];
        $siblings[$pos] = $siblings[$target];
        $siblings[$target] = $tmp;
        foreach ($siblings as $newIdx => $row) {
            oraExecute(
                "UPDATE cms_items SET sort_order = :so WHERE item_id = :id AND page_slug = :s",
                [':so' => $newIdx + 1, ':id' => (int)$row['item_id'], ':s' => $slug]
            );
        }
    }
    $msg = 'item_reordered';
}
elseif ($action === 'delete_item') {
    $id = (int)($_POST['item_id'] ?? 0);
    if ($id <= 0) {
        redirectEdit($slug, $tab, 'err', 'invalid_item');
    }
    // Capture image & link paths BEFORE deleting DB row
    $oldItem = oraFetchOne(
        "SELECT image_url, link_url FROM cms_items WHERE item_id = :id AND page_slug = :s",
        [':id' => $id, ':s' => $slug]
    ) ?: [];

    oraExecute("DELETE FROM cms_items WHERE item_id = :id AND page_slug = :s", [
        ':id' => $id,
        ':s'  => $slug,
    ]);

    // Permanently delete old uploaded image/link files if unreferenced elsewhere
    $purgedFiles = cleanupOrphanUploads(
        [$oldItem['image_url'] ?? '', $oldItem['link_url'] ?? ''],
        []
    );
    $msg = 'item_deleted';
}
elseif ($action === 'update_contact') {
    oraExecute("
        MERGE INTO cms_contacts t
        USING (SELECT :s AS page_slug FROM DUAL) src
        ON (t.page_slug = src.page_slug)
        WHEN MATCHED THEN
          UPDATE SET location_heading = :lh, location_text = :loc, show_location = :sl,
                     email_heading = :eh, primary_email = :pe, primary_email_href = :peh,
                     cc_label = :cl, cc_email = :ce, show_email = :se,
                     phone_heading = :ph, bsnl_label = :bl, bsnl_phone = :bp,
                     intercom_label = :il, intercom_phone = :ip, show_phone = :sp
        WHEN NOT MATCHED THEN
          INSERT (page_slug, location_heading, location_text, show_location, email_heading, primary_email, primary_email_href, cc_label, cc_email, show_email, phone_heading, bsnl_label, bsnl_phone, intercom_label, intercom_phone, show_phone)
          VALUES (:s, :lh, :loc, :sl, :eh, :pe, :peh, :cl, :ce, :se, :ph, :bl, :bp, :il, :ip, :sp)
    ", [
        ':s'   => $slug,
        ':lh'  => trim($_POST['location_heading'] ?? 'Location'),
        ':loc' => trim($_POST['location_text'] ?? ''),
        ':sl'  => isset($_POST['show_location']) ? 1 : 0,
        ':eh'  => trim($_POST['email_heading'] ?? 'Email'),
        ':pe'  => trim($_POST['primary_email'] ?? ''),
        ':peh' => trim($_POST['primary_email_href'] ?? ''),
        ':cl'  => trim($_POST['cc_label'] ?? 'Copy to:'),
        ':ce'  => trim($_POST['cc_email'] ?? ''),
        ':se'  => isset($_POST['show_email']) ? 1 : 0,
        ':ph'  => trim($_POST['phone_heading'] ?? 'Phone'),
        ':bl'  => trim($_POST['bsnl_label'] ?? ''),
        ':bp'  => trim($_POST['bsnl_phone'] ?? ''),
        ':il'  => trim($_POST['intercom_label'] ?? ''),
        ':ip'  => trim($_POST['intercom_phone'] ?? ''),
        ':sp'  => isset($_POST['show_phone']) ? 1 : 0,
    ]);
    $msg = 'contact_updated';
}

redirectEdit($slug, $tab, 'saved', $msg, $purgedFiles);
