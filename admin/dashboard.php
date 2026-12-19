<?php
// admin/dashboard.php - Combined Home Page + 6 Division Pages CMS (v4: Permanent Replace & Delete)
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
require_once '../includes/cms_helper.php';
$csrf = csrfToken();

$message     = '';
$error       = '';
$oraFallback = getOracleFallbackError();

function upsertSetting(string $key, string $val): void {
    oraExecute("
        MERGE INTO site_settings t
        USING (SELECT :k AS setting_key, :v AS setting_value FROM DUAL) s
        ON (t.setting_key = s.setting_key)
        WHEN MATCHED THEN UPDATE SET t.setting_value = s.setting_value
        WHEN NOT MATCHED THEN INSERT (setting_key, setting_value) VALUES (s.setting_key, s.setting_value)
    ", [':k' => $key, ':v' => $val]);
}

function handleHomeImageUpload(string $field, string $prefix, array $allowedExts, string &$errorOut): ?string {
    if (!isset($_FILES[$field])) {
        return null;
    }
    $file    = $_FILES[$field];
    $errCode = $file['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($errCode === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($errCode !== UPLOAD_ERR_OK) {
        $errorOut = "Image upload failed (PHP error code " . (int)$errCode . ").";
        return null;
    }
    $uploadDir = '../images/uploads/';
    if (!is_dir($uploadDir) && !@mkdir($uploadDir, 0755, true)) {
        $errorOut = "Could not create images/uploads/ directory. Check folder permissions.";
        return null;
    }
    $ext = strtolower(pathinfo($file['name'] ?? '', PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExts, true)) {
        $errorOut = "Allowed image formats: " . strtoupper(implode(', ', $allowedExts)) . ".";
        return null;
    }
    $newName = $prefix . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    if (!move_uploaded_file($file['tmp_name'], $uploadDir . $newName)) {
        $errorOut = "Failed to save uploaded image to images/uploads/. Check write permissions.";
        return null;
    }
    return 'images/uploads/' . $newName;
}

function purgedSuffix(array $purged): string {
    if (empty($purged)) {
        return '';
    }
    return " Permanently deleted " . count($purged) . " old uploaded file" . (count($purged) > 1 ? 's' : '') . ": " . implode(', ', $purged) . ".";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $error  = 'Security token expired. Please refresh and try again.';
        $action = '';
    } else {
        $action = $_POST['action'] ?? '';
    }

    // 1. Save Site Settings, Links & Contact Details (permanently deletes replaced upload links)
    if ($action === 'save_all_settings') {
        $keys = [
            'org_name', 'org_subtitle', 'org_dept', 'teledir_link',
            'about_heading', 'about_text',
            'contact_bsnl', 'contact_intercom', 'contact_email', 'contact_address', 'contact_map_url',
            'footer_social_fb', 'footer_social_li', 'footer_social_ig', 'footer_social_yt', 'footer_social_x', 'footer_social_th', 'footer_social_wa',
            'footer_copyright'
        ];
        $existingSettings = oraFetchPairs("SELECT setting_key, setting_value FROM site_settings");
        $oldVals = [];
        $newVals = [];
        foreach ($keys as $k) {
            if (isset($_POST[$k])) {
                $val = trim($_POST[$k]);
                $oldVals[] = (string)($existingSettings[$k] ?? '');
                $newVals[] = $val;
                upsertSetting($k, $val);
            }
        }
        $purged  = cleanupOrphanUploads($oldVals, $newVals);
        $message = "All site settings updated successfully (" . strtoupper(getDbMode()) . ")." . purgedSuffix($purged);
    }

    // 1b. Replace Header Site Logo (permanently deletes previous uploaded logo)
    if ($action === 'upload_logo') {
        $old     = oraFetchOne("SELECT setting_value FROM site_settings WHERE setting_key = 'logo_img'");
        $oldLogo = (string)($old['setting_value'] ?? '');
        $newPath = handleHomeImageUpload('logo_file', 'logo', ['jpg', 'jpeg', 'png', 'webp', 'svg'], $error);
        if ($newPath !== null) {
            upsertSetting('logo_img', $newPath);
            $purged  = cleanupOrphanUploads([$oldLogo], [$newPath]);
            $message = "Site logo replaced across Home & all Division pages." . purgedSuffix($purged);
        } elseif ($error === '') {
            $error = "Please select a logo file to upload.";
        }
    }

    // 1c. Replace Home About Mascot Image (permanently deletes previous uploaded mascot)
    if ($action === 'upload_mascot') {
        $old       = oraFetchOne("SELECT setting_value FROM site_settings WHERE setting_key = 'about_mascot'");
        $oldMascot = (string)($old['setting_value'] ?? '');
        $newPath   = handleHomeImageUpload('mascot_file', 'mascot', ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'], $error);
        if ($newPath !== null) {
            upsertSetting('about_mascot', $newPath);
            $purged  = cleanupOrphanUploads([$oldMascot], [$newPath]);
            $message = "Home About mascot image replaced." . purgedSuffix($purged);
        } elseif ($error === '') {
            $error = "Please select a mascot image file to upload.";
        }
    }

    // 1d. Purge All Orphaned Uploaded Files (one-click cleanup for old leftover uploads)
    if ($action === 'purge_orphans') {
        $purged = purgeAllOrphanUploads();
        if (!empty($purged)) {
            $message = "Cleanup complete." . purgedSuffix($purged);
        } else {
            $message = "No orphaned uploaded files found in images/uploads/.";
        }
    }

    // 2. Upload New Portrait Slide
    if ($action === 'upload_portrait_slide') {
        $newPath = handleHomeImageUpload('portrait_file', 'portrait', ['jpg', 'jpeg', 'png', 'webp'], $error);
        if ($newPath !== null) {
            $pTitle = trim($_POST['title'] ?? '');
            if ($pTitle === '') {
                $pTitle = 'Dignitary Portrait';
            }
            oraExecute(
                "INSERT INTO portrait_slides (title, image_path, display_order) VALUES (:t, :p, :o)",
                [':t' => $pTitle, ':p' => $newPath, ':o' => (int)($_POST['display_order'] ?? 0)]
            );
            $message = "Portrait photo uploaded successfully.";
        } elseif ($error === '') {
            $error = "Please select a portrait image file.";
        }
    }

    // 2b. Edit / Replace Portrait Slide (in-place update + permanent delete of old uploaded image)
    if ($action === 'update_portrait_slide') {
        $id  = (int)($_POST['id'] ?? 0);
        $old = oraFetchOne("SELECT * FROM portrait_slides WHERE id = :id", [':id' => $id]);
        if (!$old) {
            $error = "Portrait slide not found.";
        } else {
            $oldPath = (string)($old['image_path'] ?? '');
            $newPath = handleHomeImageUpload('portrait_file', 'portrait', ['jpg', 'jpeg', 'png', 'webp'], $error);
            if ($error === '') {
                $finalPath = $newPath !== null ? $newPath : trim($_POST['image_path'] ?? $oldPath);
                if ($finalPath === '') {
                    $finalPath = $oldPath;
                }
                $pTitle = trim($_POST['title'] ?? '');
                if ($pTitle === '') {
                    $pTitle = $old['title'];
                }
                oraExecute(
                    "UPDATE portrait_slides SET title = :t, image_path = :p, display_order = :o WHERE id = :id",
                    [':t' => $pTitle, ':p' => $finalPath, ':o' => (int)($_POST['display_order'] ?? 0), ':id' => $id]
                );
                $purged  = cleanupOrphanUploads([$oldPath], [$finalPath]);
                $message = "Portrait slide updated." . purgedSuffix($purged);
            }
        }
    }

    // 3. Delete Portrait Slide (delete DB row FIRST, then delete old file if unused)
    if ($action === 'delete_portrait_slide') {
        $id    = (int)($_POST['id'] ?? 0);
        $slide = oraFetchOne("SELECT image_path FROM portrait_slides WHERE id = :id", [':id' => $id]);
        if ($slide) {
            oraExecute("DELETE FROM portrait_slides WHERE id = :id", [':id' => $id]);
            $purged  = cleanupOrphanUploads([(string)($slide['image_path'] ?? '')], []);
            $message = "Portrait photo permanently deleted." . purgedSuffix($purged);
        }
    }

    // 4. Upload New Center 16:9 Banner Slide
    if ($action === 'upload_hero_slide') {
        $newPath = handleHomeImageUpload('slide_file', 'hero', ['jpg', 'jpeg', 'png', 'webp'], $error);
        if ($newPath !== null) {
            oraExecute(
                "INSERT INTO hero_slides (image_path, title, caption, display_order) VALUES (:p, :t, :c, :o)",
                [
                    ':p' => $newPath,
                    ':t' => trim($_POST['title'] ?? ''),
                    ':c' => trim($_POST['caption'] ?? ''),
                    ':o' => (int)($_POST['display_order'] ?? 0)
                ]
            );
            $message = "Banner slide uploaded successfully.";
        } elseif ($error === '') {
            $error = "Please select a banner image file.";
        }
    }

    // 4b. Edit / Replace Center 16:9 Banner Slide
    if ($action === 'update_hero_slide') {
        $id  = (int)($_POST['id'] ?? 0);
        $old = oraFetchOne("SELECT * FROM hero_slides WHERE id = :id", [':id' => $id]);
        if (!$old) {
            $error = "Banner slide not found.";
        } else {
            $oldPath = (string)($old['image_path'] ?? '');
            $newPath = handleHomeImageUpload('slide_file', 'hero', ['jpg', 'jpeg', 'png', 'webp'], $error);
            if ($error === '') {
                $finalPath = $newPath !== null ? $newPath : trim($_POST['image_path'] ?? $oldPath);
                if ($finalPath === '') {
                    $finalPath = $oldPath;
                }
                oraExecute(
                    "UPDATE hero_slides SET title = :t, caption = :c, image_path = :p, display_order = :o WHERE id = :id",
                    [
                        ':t'  => trim($_POST['title'] ?? ''),
                        ':c'  => trim($_POST['caption'] ?? ''),
                        ':p'  => $finalPath,
                        ':o'  => (int)($_POST['display_order'] ?? 0),
                        ':id' => $id
                    ]
                );
                $purged  = cleanupOrphanUploads([$oldPath], [$finalPath]);
                $message = "Banner slide updated." . purgedSuffix($purged);
            }
        }
    }

    // 5. Delete Banner Slide (delete DB row FIRST, then delete old file if unused)
    if ($action === 'delete_hero_slide') {
        $id    = (int)($_POST['id'] ?? 0);
        $slide = oraFetchOne("SELECT image_path FROM hero_slides WHERE id = :id", [':id' => $id]);
        if ($slide) {
            oraExecute("DELETE FROM hero_slides WHERE id = :id", [':id' => $id]);
            $purged  = cleanupOrphanUploads([(string)($slide['image_path'] ?? '')], []);
            $message = "Banner slide permanently removed." . purgedSuffix($purged);
        }
    }

    // 6. Add Activity Card
    if ($action === 'add_activity') {
        $title = trim($_POST['title'] ?? '');
        $desc  = trim($_POST['description'] ?? '');
        $order = (int)($_POST['display_order'] ?? 0);
        if ($title !== '' && $desc !== '') {
            oraExecute(
                "INSERT INTO activities (title, description, display_order) VALUES (:t, :d, :o)",
                [':t' => $title, ':d' => $desc, ':o' => $order]
            );
            $message = "Activity card added successfully.";
        } else {
            $error = "Activity title and description are required.";
        }
    }

    // 6b. Edit / Replace Activity Card (permanently overwrites old text)
    if ($action === 'update_activity') {
        $id    = (int)($_POST['id'] ?? 0);
        $title = trim($_POST['title'] ?? '');
        $desc  = trim($_POST['description'] ?? '');
        $order = (int)($_POST['display_order'] ?? 0);
        if ($id <= 0 || $title === '' || $desc === '') {
            $error = "Activity title and description are required.";
        } else {
            oraExecute(
                "UPDATE activities SET title = :t, description = :d, display_order = :o WHERE id = :id",
                [':t' => $title, ':d' => $desc, ':o' => $order, ':id' => $id]
            );
            $message = "Activity card updated (old text permanently replaced).";
        }
    }

    // 7. Delete Activity Card
    if ($action === 'delete_activity') {
        oraExecute("DELETE FROM activities WHERE id = :id", [':id' => (int)($_POST['id'] ?? 0)]);
        $message = "Activity card permanently removed.";
    }

    // 8. Add Navigation Link
    if ($action === 'add_nav_item') {
        $cat    = trim($_POST['category'] ?? '');
        $title  = trim($_POST['title'] ?? '');
        $url    = trim($_POST['url'] ?? '');
        $target = ($_POST['target'] ?? '_self') === '_blank' ? '_blank' : '_self';
        $order  = (int)($_POST['display_order'] ?? 0);
        if ($cat !== '' && $title !== '' && $url !== '') {
            oraExecute(
                "INSERT INTO nav_items (category, title, url, target, display_order) VALUES (:c, :t, :u, :tg, :o)",
                [':c' => $cat, ':t' => $title, ':u' => $url, ':tg' => $target, ':o' => $order]
            );
            $message = "Navigation link added successfully.";
        } else {
            $error = "Category, title, and URL are required.";
        }
    }

    // 8b. Edit / Replace Navigation Link (permanently overwrites old link & deletes replaced upload file)
    if ($action === 'update_nav_item') {
        $id     = (int)($_POST['id'] ?? 0);
        $cat    = trim($_POST['category'] ?? '');
        $title  = trim($_POST['title'] ?? '');
        $url    = trim($_POST['url'] ?? '');
        $target = ($_POST['target'] ?? '_self') === '_blank' ? '_blank' : '_self';
        $order  = (int)($_POST['display_order'] ?? 0);
        if ($id <= 0 || $cat === '' || $title === '' || $url === '') {
            $error = "Category, title, and URL are required.";
        } else {
            $oldNav = oraFetchOne("SELECT url FROM nav_items WHERE id = :id", [':id' => $id]);
            $oldUrl = (string)($oldNav['url'] ?? '');
            oraExecute(
                "UPDATE nav_items SET category = :c, title = :t, url = :u, target = :tg, display_order = :o WHERE id = :id",
                [':c' => $cat, ':t' => $title, ':u' => $url, ':tg' => $target, ':o' => $order, ':id' => $id]
            );
            $purged  = cleanupOrphanUploads([$oldUrl], [$url]);
            $message = "Navigation link updated (old link permanently replaced)." . purgedSuffix($purged);
        }
    }

    // 9. Delete Navigation Link (delete DB row FIRST, then delete old uploaded file if unused)
    if ($action === 'delete_nav_item') {
        $id     = (int)($_POST['id'] ?? 0);
        $oldNav = oraFetchOne("SELECT url FROM nav_items WHERE id = :id", [':id' => $id]);
        if ($oldNav) {
            oraExecute("DELETE FROM nav_items WHERE id = :id", [':id' => $id]);
            $purged  = cleanupOrphanUploads([(string)($oldNav['url'] ?? '')], []);
            $message = "Navigation link permanently removed." . purgedSuffix($purged);
        }
    }
}

// Fetch current records from active database (Oracle or SQLite)
$settings        = oraFetchPairs("SELECT setting_key, setting_value FROM site_settings");
$portrait_slides = oraFetchAll("SELECT * FROM portrait_slides ORDER BY display_order ASC, id ASC");
$hero_slides     = oraFetchAll("SELECT * FROM hero_slides ORDER BY display_order ASC, id ASC");
$activities      = oraFetchAll("SELECT * FROM activities ORDER BY display_order ASC, id DESC");
$nav_items       = oraFetchAll("SELECT * FROM nav_items ORDER BY category, display_order ASC, id ASC");
$division_pages  = oraFetchAll("
    SELECT p.page_slug, p.hero_title,
           (SELECT COUNT(*) FROM cms_items i WHERE i.page_slug = p.page_slug AND i.is_active = 1) AS active_count,
           (SELECT COUNT(*) FROM cms_items i WHERE i.page_slug = p.page_slug AND i.is_active = 0) AS hidden_count,
           (SELECT COUNT(*) FROM cms_sections s WHERE s.page_slug = p.page_slug AND s.is_visible = 1) AS vis_sections
    FROM cms_pages p
    ORDER BY p.page_slug ASC
");
$orphanFiles = listOrphanUploadFiles();

$portraitById = [];
foreach ($portrait_slides as $r) $portraitById[(int)$r['id']] = $r;
$heroById = [];
foreach ($hero_slides as $r) $heroById[(int)$r['id']] = $r;
$activityById = [];
foreach ($activities as $r) $activityById[(int)$r['id']] = $r;
$navById = [];
foreach ($nav_items as $r) $navById[(int)$r['id']] = $r;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <title>Unified CMS Dashboard - NLCIL CCD</title>
  <style>
    .div-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(300px,1fr)); gap:18px; margin-top:16px; }
    .div-card { background:#f8fafc; border:1px solid #cbd5e1; border-left:4px solid #002b49; border-radius:10px; padding:18px; }
    .div-card h4 { margin:0 0 6px; color:#002b49; font-size:16px; }
    .div-card p { margin:0 0 14px; font-size:13px; color:#64748b; }
    .div-actions { display:flex; gap:8px; flex-wrap:wrap; }
    .btn-sm-primary { background:#002b49; color:#fff; padding:7px 14px; border-radius:6px; text-decoration:none; font-size:12.5px; font-weight:600; border:none; cursor:pointer; }
    .btn-sm-blue { background:#0284c7; color:#fff; padding:6px 11px; border-radius:6px; text-decoration:none; font-size:12px; font-weight:600; border:none; cursor:pointer; }
    .btn-sm-outline { background:#fff; color:#002b49; border:1px solid #cbd5e1; padding:7px 14px; border-radius:6px; text-decoration:none; font-size:12.5px; font-weight:600; }
    .row-btns { display:flex; gap:6px; align-items:center; flex-wrap:wrap; }
    .brand-assets-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(320px,1fr)); gap:20px; }
    .orphan-bar { background:#f8fafc; border:1px solid #cbd5e1; border-radius:10px; padding:14px 18px; margin-bottom:25px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; font-size:13px; }
    .dash-modal-bg { display:none; position:fixed; inset:0; background:rgba(15,23,42,0.65); z-index:9999; align-items:center; justify-content:center; padding:16px; }
    .dash-modal-bg.open { display:flex; }
    .dash-modal-box { background:#fff; width:100%; max-width:560px; max-height:92vh; overflow-y:auto; border-radius:12px; padding:24px; box-shadow:0 24px 50px rgba(0,0,0,0.3); }
    .dash-modal-box h3 { margin:0 0 14px; color:#002b49; font-size:18px; }
    .dash-modal-box label { display:block; font-size:12.5px; font-weight:600; color:#334155; margin:10px 0 4px; }
    .dash-modal-box input[type=text], .dash-modal-box input[type=number], .dash-modal-box input[type=file], .dash-modal-box select, .dash-modal-box textarea { width:100%; padding:9px 11px; border:1.5px solid #cbd5e1; border-radius:8px; font-family:inherit; font-size:13.5px; box-sizing:border-box; }
    .dash-modal-foot { display:flex; justify-content:flex-end; gap:10px; margin-top:18px; }
    @media (max-width:640px) { .brand-assets-grid { grid-template-columns:1fr; } }
  </style>
</head>
<body style="background: var(--bg-light); padding: 30px 15px;">
  <div class="gh-container">

    <!-- Top Admin Bar -->
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 20px; flex-wrap:wrap; gap:15px;">
      <div>
        <h2 style="color:var(--primary-color); margin:0;">NLCIL CCD Content Management</h2>
        <!-- <p style="color:var(--text-muted); font-size:14px; margin-top:4px;">Active DB: <strong><?= strtoupper(getDbMode()) ?></strong> | Auto-Delete Old Uploads: <strong style="color:#15803d;">ON</strong> | Logged in as: <strong><?= e($_SESSION['user_name'] ?? 'Admin') ?></strong></p> -->
      </div>
      <div style="display:flex; gap:10px;">
        <a href="../index.php" target="_blank" class="gh-btn-secondary"><i class="fas fa-external-link-alt"></i> Preview Home</a>
        <a href="logout.php" class="gh-btn-secondary" style="color:#dc2626;"><i class="fas fa-sign-out-alt"></i> Logout</a>
      </div>
    </div>

    <?php if ($oraFallback !== ''): ?>
      <div style="background:#fef3c7; color:#92400e; border:1px solid #fde68a; padding:12px; border-radius:8px; margin-bottom:20px;">
        <i class="fas fa-database"></i> Oracle port is reachable, but connection failed so SQLite fallback is active: <strong><?= e($oraFallback) ?></strong>
      </div>
    <?php endif; ?>
    <?php if ($message): ?>
      <div style="background:#dcfce7; color:#15803d; border:1px solid #bbf7d0; padding:12px; border-radius:8px; margin-bottom:20px;">
        <i class="fas fa-check-circle"></i> <?= e($message) ?>
      </div>
    <?php endif; ?>
    <?php if ($error): ?>
      <div style="background:#fee2e2; color:#b91c1c; border:1px solid #fecaca; padding:12px; border-radius:8px; margin-bottom:20px;">
        <i class="fas fa-exclamation-triangle"></i> <?= e($error) ?>
      </div>
    <?php endif; ?>

    <!-- Orphaned Uploads Cleanup Bar -->
    <!-- <div class="orphan-bar">
      <div>
        <i class="fas fa-broom" style="color:#002b49;"></i>
        <strong>Uploaded Files Hygiene (<code>images/uploads/</code>):</strong>
        <?php if (empty($orphanFiles)): ?>
          <span style="color:#15803d; font-weight:600;">0 unused files — folder is clean.</span>
        <?php else: ?>
          <span style="color:#b45309; font-weight:600;"><?= count($orphanFiles) ?> unused old file<?= count($orphanFiles) > 1 ? 's' : '' ?> detected</span>
          <small style="color:#64748b;">(<?= e(implode(', ', array_slice($orphanFiles, 0, 5))) ?><?= count($orphanFiles) > 5 ? ', …' : '' ?>)</small>
        <?php endif; ?>
      </div> -->
      <?php if (!empty($orphanFiles)): ?>
      <form method="POST" style="margin:0;" onsubmit="return confirm('Permanently delete all <?= count($orphanFiles) ?> unused uploaded file(s) from images/uploads/?');">
        <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
        <input type="hidden" name="action" value="purge_orphans">
        <button type="submit" class="btn-reject" style="padding:7px 14px;"><i class="fas fa-trash-alt"></i> Purge Unused Files</button>
      </form>
      <?php endif; ?>
    </div>

    <!-- DIVISION PAGES MANAGER -->
    <div class="gh-form-card" style="margin-bottom:30px;">
      <div class="gh-form-header">
        <h3><i class="fas fa-layer-group"></i> Division Pages Content Manager (6 Pages)</h3>
        <p>Click any division below to update or replace its text, links, and images. Replaced uploaded files are permanently deleted from <code>images/uploads/</code>.</p>
      </div>
      <div class="div-grid">
        <?php foreach ($division_pages as $dp): ?>
          <div class="div-card">
            <h4><?= e($dp['hero_title']) ?></h4>
            <p>File: <code><?= e($dp['page_slug']) ?>.php</code> &bull; Sections: <strong><?= (int)$dp['vis_sections'] ?></strong> &bull; Items: <strong><?= (int)$dp['active_count'] ?></strong> active<?php if ((int)$dp['hidden_count'] > 0): ?> (<?= (int)$dp['hidden_count'] ?> hidden)<?php endif; ?></p>
            <div class="div-actions">
              <a class="btn-sm-primary" href="edit_page.php?slug=<?= urlencode($dp['page_slug']) ?>"><i class="fas fa-edit"></i> Edit Page</a>
              <a class="btn-sm-outline" href="../<?= e($dp['page_slug']) ?>.php" target="_blank"><i class="fas fa-eye"></i> Preview</a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- 0. SITE LOGO & HOME MASCOT -->
    <div class="brand-assets-grid" style="margin-bottom:30px;">
      <div class="gh-form-card" style="margin-bottom:0;">
        <div class="gh-form-header">
          <h3><i class="fas fa-image"></i> Header Site Logo (Global)</h3>
          <p>Uploading a new logo permanently deletes the old uploaded logo file (if unused).</p>
        </div>
        <div style="display:flex; align-items:center; gap:16px; margin-bottom:16px; flex-wrap:wrap;">
          <div style="background:#f8fafc; padding:10px; border:1px solid #cbd5e1; border-radius:8px;">
            <img src="../<?= safeUrl($settings['logo_img'] ?? 'images/logo.png') ?>" alt="Current Logo" style="max-height:60px; width:auto; display:block;">
          </div>
          <div style="font-size:12.5px; color:#64748b; word-break:break-all;">
            <strong>Current Path:</strong><br><?= e($settings['logo_img'] ?? 'images/logo.png') ?>
          </div>
        </div>
        <form method="POST" enctype="multipart/form-data">
          <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
          <input type="hidden" name="action" value="upload_logo">
          <div class="gh-field full-width" style="margin-bottom:14px;">
            <label>Select New Logo (PNG, JPG, WebP, or SVG)</label>
            <input type="file" name="logo_file" accept="image/*" required>
          </div>
          <button type="submit" class="gh-submit-btn"><i class="fas fa-upload"></i> Replace Logo</button>
        </form>
      </div>

      <div class="gh-form-card" style="margin-bottom:0;">
        <div class="gh-form-header">
          <h3><i class="fas fa-paw"></i> Home About Mascot Image</h3>
          <p>Uploading a new mascot image permanently deletes the old uploaded file (if unused).</p>
        </div>
        <div style="display:flex; align-items:center; gap:16px; margin-bottom:16px; flex-wrap:wrap;">
          <div style="background:#f8fafc; padding:10px; border:1px solid #cbd5e1; border-radius:8px;">
            <img src="../<?= safeUrl($settings['about_mascot'] ?? 'images/Lion_Mascot.png') ?>" alt="Current Mascot" style="max-height:60px; width:auto; display:block;">
          </div>
          <div style="font-size:12.5px; color:#64748b; word-break:break-all;">
            <strong>Current Path:</strong><br><?= e($settings['about_mascot'] ?? 'images/Lion_Mascot.png') ?>
          </div>
        </div>
        <form method="POST" enctype="multipart/form-data">
          <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
          <input type="hidden" name="action" value="upload_mascot">
          <div class="gh-field full-width" style="margin-bottom:14px;">
            <label>Select New Mascot (PNG, JPG, WebP, GIF, or SVG)</label>
            <input type="file" name="mascot_file" accept="image/*" required>
          </div>
          <button type="submit" class="gh-submit-btn"><i class="fas fa-upload"></i> Replace Mascot</button>
        </form>
      </div>
    </div>

    <!-- 1. PORTRAIT SLIDER MANAGER -->
    <div class="gh-form-card" style="margin-bottom:30px;">
      <div class="gh-form-header">
        <h3><i class="fas fa-user-tie"></i> Home Portrait Slider (Left Hero Profiles)</h3>
        <p>Click <strong>Edit</strong> to replace text or image in-place (the old uploaded photo is permanently deleted).</p>
      </div>
      <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
        <input type="hidden" name="action" value="upload_portrait_slide">
        <div class="gh-form-grid">
          <div class="gh-field"><label>Name &amp; Designation</label><input type="text" name="title" required placeholder="e.g. CMD / Director (HR)"></div>
          <div class="gh-field"><label>Display Order</label><input type="number" name="display_order" value="1" required></div>
          <div class="gh-field full-width"><label>Portrait Image</label><input type="file" name="portrait_file" accept="image/*" required></div>
        </div>
        <button type="submit" class="gh-submit-btn"><i class="fas fa-upload"></i> Upload Portrait</button>
      </form>
      <div class="gh-table-wrapper" style="margin-top:24px;">
        <table class="gh-table">
          <thead><tr><th>Preview</th><th>Designation / Title</th><th>File Path</th><th>Order</th><th>Action</th></tr></thead>
          <tbody>
            <?php foreach ($portrait_slides as $psl): ?>
              <tr>
                <td><img src="../<?= safeUrl($psl['image_path']) ?>" style="width:60px;height:80px;object-fit:cover;border-radius:6px;"></td>
                <td><strong><?= e($psl['title']) ?></strong></td>
                <td style="font-size:12px;color:#64748b;"><?= e($psl['image_path']) ?></td>
                <td><?= (int)$psl['display_order'] ?></td>
                <td>
                  <div class="row-btns">
                    <button type="button" class="btn-sm-blue" onclick="openPortraitModal(<?= (int)$psl['id'] ?>)"><i class="fas fa-pen"></i> Edit</button>
                    <form method="POST" onsubmit="return confirm('Permanently delete this portrait and its uploaded file (if unused)?');" style="margin:0;">
                      <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                      <input type="hidden" name="action" value="delete_portrait_slide">
                      <input type="hidden" name="id" value="<?= (int)$psl['id'] ?>">
                      <button type="submit" class="btn-reject"><i class="fas fa-trash"></i></button>
                    </form>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- 2. CENTER 16:9 BANNER SLIDER -->
    <div class="gh-form-card" style="margin-bottom:30px;">
      <div class="gh-form-header">
        <h3><i class="fas fa-images"></i> Home Center 16:9 Banner Slider</h3>
        <p>Click <strong>Edit</strong> to replace title, caption, order, or banner image in-place (old uploaded file is permanently deleted).</p>
      </div>
      <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
        <input type="hidden" name="action" value="upload_hero_slide">
        <div class="gh-form-grid">
          <div class="gh-field"><label>Image File (16:9)</label><input type="file" name="slide_file" accept="image/*" required></div>
          <div class="gh-field"><label>Display Order</label><input type="number" name="display_order" value="1"></div>
          <div class="gh-field"><label>Image Alt Title (Optional)</label><input type="text" name="title" placeholder="e.g. NLC Corporate Event"></div>
          <div class="gh-field"><label>Caption / Overlay Title (Optional)</label><input type="text" name="caption" placeholder="Optional banner overlay text"></div>
        </div>
        <button type="submit" class="gh-submit-btn"><i class="fas fa-upload"></i> Upload Banner</button>
      </form>
      <div class="gh-table-wrapper" style="margin-top:24px;">
        <table class="gh-table">
          <thead><tr><th>Preview</th><th>Title</th><th>Path</th><th>Caption</th><th>Order</th><th>Action</th></tr></thead>
          <tbody>
            <?php foreach ($hero_slides as $hsl): ?>
              <tr>
                <td><img src="../<?= safeUrl($hsl['image_path']) ?>" style="width:100px;height:56px;object-fit:cover;border-radius:4px;"></td>
                <td><?= e($hsl['title'] ?? '') ?></td>
                <td style="font-size:12px;color:#64748b;"><?= e($hsl['image_path']) ?></td>
                <td><?= e($hsl['caption'] ?? '') ?></td>
                <td><?= (int)$hsl['display_order'] ?></td>
                <td>
                  <div class="row-btns">
                    <button type="button" class="btn-sm-blue" onclick="openHeroModal(<?= (int)$hsl['id'] ?>)"><i class="fas fa-pen"></i> Edit</button>
                    <form method="POST" onsubmit="return confirm('Permanently delete this banner and its uploaded file (if unused)?');" style="margin:0;">
                      <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                      <input type="hidden" name="action" value="delete_hero_slide">
                      <input type="hidden" name="id" value="<?= (int)$hsl['id'] ?>">
                      <button type="submit" class="btn-reject"><i class="fas fa-trash"></i></button>
                    </form>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- 3. GENERAL & CONTACT SETTINGS -->
    <div class="gh-form-card" style="margin-bottom:30px;">
      <div class="gh-form-header">
        <h3><i class="fas fa-cogs"></i> Global Identity, Home About &amp; Contact Details</h3>
        <p>Saving permanently replaces the old text and links (and deletes any replaced local file inside <code>images/uploads/</code>).</p>
      </div>
      <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
        <input type="hidden" name="action" value="save_all_settings">
        <div class="gh-form-grid">
          <div class="gh-field"><label>Organization Name</label><input type="text" name="org_name" value="<?= e($settings['org_name'] ?? '') ?>" required></div>
          <div class="gh-field"><label>Sub-title</label><input type="text" name="org_subtitle" value="<?= e($settings['org_subtitle'] ?? '') ?>"></div>
          <div class="gh-field full-width"><label>Department Heading</label><input type="text" name="org_dept" value="<?= e($settings['org_dept'] ?? '') ?>"></div>
          <div class="gh-field"><label>Telephone Directory Link</label><input type="text" name="teledir_link" value="<?= e($settings['teledir_link'] ?? '') ?>"></div>
          <div class="gh-field"><label>Home About Heading</label><input type="text" name="about_heading" value="<?= e($settings['about_heading'] ?? '') ?>" required></div>
          <div class="gh-field full-width"><label>Home About Paragraph</label><textarea name="about_text" rows="3" required><?= e($settings['about_text'] ?? '') ?></textarea></div>
          <div class="gh-field"><label>BSNL Phone</label><input type="text" name="contact_bsnl" value="<?= e($settings['contact_bsnl'] ?? '') ?>"></div>
          <div class="gh-field"><label>Intercom</label><input type="text" name="contact_intercom" value="<?= e($settings['contact_intercom'] ?? '') ?>"></div>
          <div class="gh-field"><label>Official Email</label><input type="email" name="contact_email" value="<?= e($settings['contact_email'] ?? '') ?>" required></div>
          <div class="gh-field"><label>Google Maps URL</label><input type="text" name="contact_map_url" value="<?= e($settings['contact_map_url'] ?? '') ?>"></div>
          <div class="gh-field full-width"><label>Office Address</label><input type="text" name="contact_address" value="<?= e($settings['contact_address'] ?? '') ?>"></div>
          <div class="gh-field"><label>Facebook URL</label><input type="text" name="footer_social_fb" value="<?= e($settings['footer_social_fb'] ?? '') ?>"></div>
          <div class="gh-field"><label>LinkedIn URL</label><input type="text" name="footer_social_li" value="<?= e($settings['footer_social_li'] ?? '') ?>"></div>
          <div class="gh-field"><label>Instagram URL</label><input type="text" name="footer_social_ig" value="<?= e($settings['footer_social_ig'] ?? '') ?>"></div>
          <div class="gh-field"><label>YouTube URL</label><input type="text" name="footer_social_yt" value="<?= e($settings['footer_social_yt'] ?? '') ?>"></div>
          <div class="gh-field"><label>X / Twitter URL</label><input type="text" name="footer_social_x" value="<?= e($settings['footer_social_x'] ?? '') ?>"></div>
          <div class="gh-field"><label>Threads URL</label><input type="text" name="footer_social_th" value="<?= e($settings['footer_social_th'] ?? '') ?>"></div>
          <div class="gh-field"><label>WhatsApp URL</label><input type="text" name="footer_social_wa" value="<?= e($settings['footer_social_wa'] ?? '') ?>"></div>
          <div class="gh-field"><label>Copyright Line</label><input type="text" name="footer_copyright" value="<?= e($settings['footer_copyright'] ?? '') ?>"></div>
        </div>
        <button type="submit" class="gh-submit-btn"><i class="fas fa-save"></i> Save All Settings</button>
      </form>
    </div>

    <!-- 4. HOME ACTIVITIES CAROUSEL -->
    <div class="gh-form-card" style="margin-bottom:30px;">
      <div class="gh-form-header">
        <h3><i class="fas fa-tasks"></i> Home Activities Carousel</h3>
        <p>Click <strong>Edit</strong> to permanently overwrite an activity card's title, description, or order.</p>
      </div>
      <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
        <input type="hidden" name="action" value="add_activity">
        <div class="gh-form-grid">
          <div class="gh-field"><label>Activity Title</label><input type="text" name="title" required></div>
          <div class="gh-field"><label>Display Order</label><input type="number" name="display_order" value="0"></div>
          <div class="gh-field full-width"><label>Description</label><textarea name="description" rows="2" required></textarea></div>
        </div>
        <button type="submit" class="gh-submit-btn"><i class="fas fa-plus"></i> Add Activity Card</button>
      </form>
      <div class="gh-table-wrapper" style="margin-top:20px;">
        <table class="gh-table">
          <thead><tr><th>Order</th><th>Title</th><th>Description</th><th>Action</th></tr></thead>
          <tbody>
            <?php foreach ($activities as $act): ?>
              <tr>
                <td><?= (int)$act['display_order'] ?></td>
                <td><strong><?= e($act['title']) ?></strong></td>
                <td><?= e($act['description']) ?></td>
                <td>
                  <div class="row-btns">
                    <button type="button" class="btn-sm-blue" onclick="openActivityModal(<?= (int)$act['id'] ?>)"><i class="fas fa-pen"></i> Edit</button>
                    <form method="POST" onsubmit="return confirm('Permanently delete this activity card?');" style="margin:0;">
                      <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                      <input type="hidden" name="action" value="delete_activity">
                      <input type="hidden" name="id" value="<?= (int)$act['id'] ?>">
                      <button type="submit" class="btn-reject"><i class="fas fa-trash"></i></button>
                    </form>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- 5. GLOBAL NAVIGATION MENUS -->
    <div class="gh-form-card">
      <div class="gh-form-header">
        <h3><i class="fas fa-compass"></i> Global Navigation Dropdown Menus</h3>
        <p>Click <strong>Edit</strong> to permanently overwrite any menu title or link URL (and delete any replaced uploaded file inside <code>images/uploads/</code>).</p>
      </div>
      <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
        <input type="hidden" name="action" value="add_nav_item">
        <div class="gh-form-grid">
          <div class="gh-field">
            <label>Menu Section</label>
            <select name="category" required>
              <option value="divisions">Divisions</option>
              <option value="media">Media</option>
              <option value="quick_links">Quick Links &amp; Downloads</option>
              <option value="other_links">Other Links</option>
            </select>
          </div>
          <div class="gh-field"><label>Link Title</label><input type="text" name="title" required></div>
          <div class="gh-field"><label>Destination URL</label><input type="text" name="url" required></div>
          <div class="gh-field">
            <label>Target</label>
            <select name="target"><option value="_self">Same Tab (_self)</option><option value="_blank">New Tab (_blank)</option></select>
          </div>
          <div class="gh-field"><label>Order</label><input type="number" name="display_order" value="0"></div>
        </div>
        <button type="submit" class="gh-submit-btn"><i class="fas fa-plus"></i> Add Navigation Link</button>
      </form>
      <div class="gh-table-wrapper" style="margin-top:20px;">
        <table class="gh-table">
          <thead><tr><th>Category</th><th>Order</th><th>Title</th><th>Destination URL</th><th>Target</th><th>Action</th></tr></thead>
          <tbody>
            <?php foreach ($nav_items as $nav): ?>
              <tr>
                <td><strong><?= e(strtoupper(str_replace('_', ' ', $nav['category']))) ?></strong></td>
                <td><?= (int)($nav['display_order'] ?? 0) ?></td>
                <td><?= e($nav['title']) ?></td>
                <td><?= e($nav['url']) ?></td>
                <td><code><?= e($nav['target'] ?? '_self') ?></code></td>
                <td>
                  <div class="row-btns">
                    <button type="button" class="btn-sm-blue" onclick="openNavModal(<?= (int)$nav['id'] ?>)"><i class="fas fa-pen"></i> Edit</button>
                    <form method="POST" onsubmit="return confirm('Permanently delete this link (and its uploaded file if inside images/uploads/)?');" style="margin:0;">
                      <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                      <input type="hidden" name="action" value="delete_nav_item">
                      <input type="hidden" name="id" value="<?= (int)$nav['id'] ?>">
                      <button type="submit" class="btn-reject"><i class="fas fa-trash"></i></button>
                    </form>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

  </div>

  <!-- MODAL: EDIT PORTRAIT SLIDE -->
  <div class="dash-modal-bg" id="portraitModal">
    <div class="dash-modal-box">
      <h3><i class="fas fa-user-tie"></i> Edit / Replace Portrait Slide</h3>
      <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
        <input type="hidden" name="action" value="update_portrait_slide">
        <input type="hidden" name="id" id="pm_id">
        <label>Name &amp; Designation</label>
        <input type="text" name="title" id="pm_title" required>
        <label>Display Order</label>
        <input type="number" name="display_order" id="pm_order" value="1">
        <label>Current Image Path (leave as-is or change URL)</label>
        <input type="text" name="image_path" id="pm_path">
        <label>Upload Replacement Image (permanently deletes old uploaded file)</label>
        <input type="file" name="portrait_file" accept="image/*">
        <div class="dash-modal-foot">
          <button type="button" class="btn-sm-outline" onclick="closeModal('portraitModal')">Cancel</button>
          <button type="submit" class="btn-sm-primary"><i class="fas fa-save"></i> Save &amp; Replace</button>
        </div>
      </form>
    </div>
  </div>

  <!-- MODAL: EDIT HERO BANNER SLIDE -->
  <div class="dash-modal-bg" id="heroModal">
    <div class="dash-modal-box">
      <h3><i class="fas fa-images"></i> Edit / Replace Hero Banner Slide</h3>
      <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
        <input type="hidden" name="action" value="update_hero_slide">
        <input type="hidden" name="id" id="hm_id">
        <label>Image Alt Title</label>
        <input type="text" name="title" id="hm_title">
        <label>Caption / Overlay Title (Optional)</label>
        <input type="text" name="caption" id="hm_caption">
        <label>Display Order</label>
        <input type="number" name="display_order" id="hm_order" value="1">
        <label>Current Image Path</label>
        <input type="text" name="image_path" id="hm_path">
        <label>Upload Replacement Banner (permanently deletes old uploaded file)</label>
        <input type="file" name="slide_file" accept="image/*">
        <div class="dash-modal-foot">
          <button type="button" class="btn-sm-outline" onclick="closeModal('heroModal')">Cancel</button>
          <button type="submit" class="btn-sm-primary"><i class="fas fa-save"></i> Save &amp; Replace</button>
        </div>
      </form>
    </div>
  </div>

  <!-- MODAL: EDIT ACTIVITY -->
  <div class="dash-modal-bg" id="activityModal">
    <div class="dash-modal-box">
      <h3><i class="fas fa-tasks"></i> Edit Activity Card</h3>
      <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
        <input type="hidden" name="action" value="update_activity">
        <input type="hidden" name="id" id="am_id">
        <label>Activity Title</label>
        <input type="text" name="title" id="am_title" required>
        <label>Display Order</label>
        <input type="number" name="display_order" id="am_order" value="0">
        <label>Description</label>
        <textarea name="description" id="am_desc" rows="4" required></textarea>
        <div class="dash-modal-foot">
          <button type="button" class="btn-sm-outline" onclick="closeModal('activityModal')">Cancel</button>
          <button type="submit" class="btn-sm-primary"><i class="fas fa-save"></i> Save &amp; Replace</button>
        </div>
      </form>
    </div>
  </div>

  <!-- MODAL: EDIT NAV LINK -->
  <div class="dash-modal-bg" id="navModal">
    <div class="dash-modal-box">
      <h3><i class="fas fa-compass"></i> Edit Navigation Link</h3>
      <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
        <input type="hidden" name="action" value="update_nav_item">
        <input type="hidden" name="id" id="nm_id">
        <label>Menu Section</label>
        <select name="category" id="nm_cat" required>
          <option value="divisions">Divisions</option>
          <option value="media">Media</option>
          <option value="quick_links">Quick Links &amp; Downloads</option>
          <option value="other_links">Other Links</option>
        </select>
        <label>Link Title</label>
        <input type="text" name="title" id="nm_title" required>
        <label>Destination URL</label>
        <input type="text" name="url" id="nm_url" required>
        <label>Target</label>
        <select name="target" id="nm_target">
          <option value="_self">Same Tab (_self)</option>
          <option value="_blank">New Tab (_blank)</option>
        </select>
        <label>Display Order</label>
        <input type="number" name="display_order" id="nm_order" value="0">
        <div class="dash-modal-foot">
          <button type="button" class="btn-sm-outline" onclick="closeModal('navModal')">Cancel</button>
          <button type="submit" class="btn-sm-primary"><i class="fas fa-save"></i> Save &amp; Replace</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    const PORTRAIT_MAP = <?= json_encode($portraitById, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?>;
    const HERO_MAP     = <?= json_encode($heroById, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?>;
    const ACTIVITY_MAP = <?= json_encode($activityById, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?>;
    const NAV_MAP      = <?= json_encode($navById, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?>;

    function closeModal(id) {
      document.getElementById(id).classList.remove('open');
    }

    function openPortraitModal(id) {
      const r = PORTRAIT_MAP[id];
      if (!r) return;
      document.getElementById('pm_id').value    = r.id;
      document.getElementById('pm_title').value = r.title || '';
      document.getElementById('pm_order').value = r.display_order || 0;
      document.getElementById('pm_path').value  = r.image_path || '';
      document.getElementById('portraitModal').classList.add('open');
    }

    function openHeroModal(id) {
      const r = HERO_MAP[id];
      if (!r) return;
      document.getElementById('hm_id').value      = r.id;
      document.getElementById('hm_title').value   = r.title || '';
      document.getElementById('hm_caption').value = r.caption || '';
      document.getElementById('hm_order').value   = r.display_order || 0;
      document.getElementById('hm_path').value    = r.image_path || '';
      document.getElementById('heroModal').classList.add('open');
    }

    function openActivityModal(id) {
      const r = ACTIVITY_MAP[id];
      if (!r) return;
      document.getElementById('am_id').value    = r.id;
      document.getElementById('am_title').value = r.title || '';
      document.getElementById('am_order').value = r.display_order || 0;
      document.getElementById('am_desc').value  = r.description || '';
      document.getElementById('activityModal').classList.add('open');
    }

    function openNavModal(id) {
      const r = NAV_MAP[id];
      if (!r) return;
      document.getElementById('nm_id').value     = r.id;
      document.getElementById('nm_cat').value    = r.category || 'divisions';
      document.getElementById('nm_title').value  = r.title || '';
      document.getElementById('nm_url').value    = r.url || '';
      document.getElementById('nm_target').value = r.target === '_blank' ? '_blank' : '_self';
      document.getElementById('nm_order').value  = r.display_order || 0;
      document.getElementById('navModal').classList.add('open');
    }

    ['portraitModal', 'heroModal', 'activityModal', 'navModal'].forEach(mid => {
      document.getElementById(mid).addEventListener('click', (e) => {
        if (e.target.id === mid) closeModal(mid);
      });
    });
  </script>
</body>
</html>
