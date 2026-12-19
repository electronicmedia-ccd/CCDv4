<?php
// admin/edit_page.php - Complete v2 Division Content Management Editor
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
require_once '../includes/cms_helper.php';

$divisions = getManagedDivisions();
$slug = $_GET['slug'] ?? 'advertisement';
if (!isset($divisions[$slug])) {
    $slug = 'advertisement';
}
$activeTab = $_GET['tab'] ?? 'hero';
$csrf      = csrfToken();

$page     = oraFetchOne("SELECT * FROM cms_pages WHERE page_slug = :s", [':s' => $slug]) ?: [];
$contact  = oraFetchOne("SELECT * FROM cms_contacts WHERE page_slug = :s", [':s' => $slug]) ?: [];
$secRows  = oraFetchAll("SELECT * FROM cms_sections WHERE page_slug = :s ORDER BY sort_order ASC, section_id ASC", [':s' => $slug]);
$allItems = oraFetchAll("SELECT * FROM cms_items WHERE page_slug = :s ORDER BY section_type ASC, sort_order ASC, item_id ASC", [':s' => $slug]);

$itemsByType = [];
$itemsById   = [];
foreach ($allItems as $it) {
    $itemsByType[$it['section_type']][] = $it;
    $tagsText = '';
    if (!empty($it['tags_json'])) {
        $arr = json_decode($it['tags_json'], true);
        if (is_array($arr)) {
            $lines = [];
            foreach ($arr as $tg) {
                $lines[] = ($tg['text'] ?? '') . ' | ' . ($tg['bg'] ?? '') . ' | ' . ($tg['color'] ?? '');
            }
            $tagsText = implode("\n", $lines);
        }
    }
    $it['tags_text'] = $tagsText;
    $itemsById[(int)$it['item_id']] = $it;
}

$sectionTypesByPage = [
    'advertisement'      => ['feature' => 'About Features', 'portfolio' => 'Portfolio Cards'],
    'electronic-media'   => ['activity' => 'Activity Slides', 'portfolio' => 'Portfolio Cards', 'award' => 'Awards & Achievements'],
    'events-exhibitions' => ['feature' => 'About Features', 'portfolio' => 'Signature Events Cards'],
    'photo-videography'  => ['feature' => 'Division Feature Boxes', 'service' => 'Service Showcase Cards'],
    'print-media'        => ['hero_button' => 'Hero Buttons', 'snapshot' => 'Snapshot Strip', 'mandate' => 'Core Mandate Bullets', 'cell' => 'Functional Cells (with Bullets)', 'publication' => 'Flagship Publications', 'workflow' => 'SOP Workflow Table'],
    'tender-contracts'   => ['hero_button' => 'Hero Buttons', 'feature' => 'Compliance Pillars', 'portfolio' => 'Core Procurement Portfolio', 'portal' => 'Official Tender Portals'],
];
$itemTypes = $sectionTypesByPage[$slug] ?? [];

$savedMsgs = [
    'page_updated'    => 'Hero & About content saved.',
    'section_updated' => 'Section header & visibility saved.',
    'item_added'      => 'New item added.',
    'item_updated'    => 'Item updated successfully.',
    'item_shown'      => 'Item is now visible on the live page.',
    'item_hidden'     => 'Item is now hidden from the live page.',
    'item_reordered'  => 'Item order updated.',
    'item_deleted'    => 'Item deleted.',
    'contact_updated' => 'Contact Desk details saved.',
];
$savedText = !empty($_GET['saved']) ? ($savedMsgs[$_GET['saved']] ?? 'Changes saved successfully.') : '';
$purgedCount = (int)($_GET['purged'] ?? 0);
$purgedNames = trim((string)($_GET['purged_files'] ?? ''));
if ($savedText !== '' && $purgedCount > 0) {
    $savedText .= ' Permanently deleted ' . $purgedCount . ' old uploaded file' . ($purgedCount > 1 ? 's' : '') . ($purgedNames !== '' ? ': ' . $purgedNames : '.');
}
$errMsgs = [
    'title_required'    => 'Item Title is required.',
    'page_required'     => 'Browser Tab Title and Hero Heading are required.',
    'section_required'  => 'Missing section key.',
    'invalid_item'      => 'Invalid item ID.',
    'invalid_file_type' => 'Unsupported image type. Allowed: JPG, PNG, WebP, GIF, SVG.',
    'upload_failed'     => 'Image upload failed. Check file size and write permissions on images/uploads/.',
];
$errText = !empty($_GET['err']) ? ($errMsgs[$_GET['err']] ?? 'Could not save changes.') : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../style.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <title>CMS Editor: <?= e($divisions[$slug]) ?></title>
  <style>
    body { font-family:'Poppins',sans-serif; background:#f1f5f9; margin:0; padding:24px 16px 60px; color:#0f172a; }
    .cms-wrap { max-width:1280px; margin:0 auto; }
    .cms-topbar { background:#002b49; color:#fff; border-radius:14px; padding:18px 24px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:14px; border-bottom:4px solid #f59e0b; margin-bottom:18px; }
    .cms-topbar h2 { margin:0; font-size:20px; color:#fff; }
    .cms-topbar small { color:#cbd5e1; font-size:12.5px; }
    .cms-top-btns { display:flex; gap:10px; flex-wrap:wrap; }
    .cms-btn { display:inline-flex; align-items:center; gap:7px; padding:9px 15px; border-radius:8px; font-size:13px; font-weight:600; text-decoration:none; border:none; cursor:pointer; font-family:inherit; }
    .cms-btn-navy { background:#002b49; color:#fff; }
    .cms-btn-gold { background:#f59e0b; color:#002b49; }
    .cms-btn-light { background:#fff; color:#002b49; border:1px solid #cbd5e1; }
    .cms-btn-blue { background:#0284c7; color:#fff; }
    .cms-btn-green { background:#16a34a; color:#fff; }
    .cms-btn-red { background:#dc2626; color:#fff; }
    .cms-btn-sm { padding:5px 10px; font-size:12px; border-radius:6px; }
    .div-switcher { display:flex; flex-wrap:wrap; gap:8px; margin-bottom:18px; }
    .div-pill { padding:7px 14px; border-radius:999px; background:#fff; color:#334155; text-decoration:none; font-size:12.5px; font-weight:600; border:1px solid #cbd5e1; }
    .div-pill.active { background:#002b49; color:#fff; border-color:#002b49; }
    .cms-tabs { display:flex; flex-wrap:wrap; gap:8px; margin-bottom:20px; border-bottom:2px solid #cbd5e1; padding-bottom:10px; }
    .cms-tab { background:#e2e8f0; color:#334155; border:none; padding:9px 16px; border-radius:8px; font-weight:600; font-size:13px; cursor:pointer; font-family:inherit; }
    .cms-tab.active { background:#0284c7; color:#fff; }
    .tab-pane { display:none; }
    .tab-pane.active { display:block; }
    .cms-card { background:#fff; border:1px solid #e2e8f0; border-radius:12px; padding:24px; margin-bottom:22px; box-shadow:0 4px 10px rgba(0,43,73,0.05); }
    .cms-card h3 { margin:0 0 6px; color:#002b49; font-size:17px; }
    .cms-card .sub { margin:0 0 18px; color:#64748b; font-size:13px; }
    .grid-2 { display:grid; grid-template-columns:1fr 1fr; gap:16px; }
    .grid-3 { display:grid; grid-template-columns:repeat(3,1fr); gap:14px; }
    .full { grid-column:1 / -1; }
    label { display:block; font-size:12.5px; font-weight:600; color:#334155; margin-bottom:5px; }
    input[type=text], input[type=email], input[type=number], select, textarea { width:100%; padding:10px 12px; border:1.5px solid #cbd5e1; border-radius:8px; font-family:inherit; font-size:13.5px; box-sizing:border-box; }
    textarea { resize:vertical; }
    .chk-row { display:flex; align-items:center; gap:8px; font-weight:600; font-size:13px; margin:8px 0; cursor:pointer; }
    .chk-row input { width:auto; transform:scale(1.15); }
    .alert-ok { background:#dcfce7; color:#166534; border:1px solid #bbf7d0; padding:12px 16px; border-radius:8px; margin-bottom:18px; font-size:13.5px; font-weight:600; }
    .alert-err { background:#fee2e2; color:#991b1b; border:1px solid #fecaca; padding:12px 16px; border-radius:8px; margin-bottom:18px; font-size:13.5px; font-weight:600; }
    table.cms-tbl { width:100%; border-collapse:collapse; font-size:13px; }
    table.cms-tbl th, table.cms-tbl td { padding:10px 12px; border-bottom:1px solid #e2e8f0; text-align:left; vertical-align:top; }
    table.cms-tbl th { background:#f8fafc; color:#002b49; font-weight:700; }
    .badge { display:inline-block; padding:3px 9px; border-radius:999px; font-size:11.5px; font-weight:700; }
    .badge-on { background:#dcfce7; color:#166534; }
    .badge-off { background:#fee2e2; color:#991b1b; }
    .thumb { width:84px; height:52px; object-fit:cover; border-radius:6px; border:1px solid #cbd5e1; background:#f8fafc; }
    .row-actions { display:flex; flex-wrap:wrap; gap:6px; }
    .hint { font-size:11.5px; color:#64748b; margin-top:4px; }
    .modal-bg { display:none; position:fixed; inset:0; background:rgba(15,23,42,0.65); z-index:9999; align-items:center; justify-content:center; padding:18px; }
    .modal-bg.open { display:flex; }
    .modal-box { background:#fff; width:100%; max-width:860px; max-height:92vh; overflow-y:auto; border-radius:14px; padding:24px; box-shadow:0 24px 50px rgba(0,0,0,0.3); }
    @media (max-width:768px) { .grid-2, .grid-3 { grid-template-columns:1fr; } }
  </style>
</head>
<body>
<div class="cms-wrap">

  <div class="cms-topbar">
    <div>
      <h2><i class="fa-solid fa-pen-to-square"></i> <?= e($divisions[$slug]) ?></h2>
      <small>Live file: <code><?= e($slug) ?>.php</code> &bull; Active DB: <strong><?= strtoupper(getDbMode()) ?></strong></small>
    </div>
    <div class="cms-top-btns">
      <a href="dashboard.php" class="cms-btn cms-btn-light"><i class="fa-solid fa-arrow-left"></i> Dashboard</a>
      <a href="../<?= e($slug) ?>.php" target="_blank" class="cms-btn cms-btn-gold"><i class="fa-solid fa-up-right-from-square"></i> Preview Page</a>
      <a href="logout.php" class="cms-btn cms-btn-red"><i class="fa-solid fa-sign-out-alt"></i> Logout</a>
    </div>
  </div>

  <div class="div-switcher">
    <?php foreach ($divisions as $dSlug => $dName): ?>
      <a class="div-pill <?= $dSlug === $slug ? 'active' : '' ?>" href="edit_page.php?slug=<?= urlencode($dSlug) ?>"><?= e($dName) ?></a>
    <?php endforeach; ?>
  </div>

  <?php if ($errText): ?>
    <div class="alert-err"><i class="fa-solid fa-triangle-exclamation"></i> <?= e($errText) ?></div>
  <?php endif; ?>
  <?php if ($savedText): ?>
    <div class="alert-ok"><i class="fa-solid fa-circle-check"></i> <?= e($savedText) ?></div>
  <?php endif; ?>

  <div class="cms-tabs">
    <button type="button" class="cms-tab" data-tab="hero">Hero &amp; About</button>
    <button type="button" class="cms-tab" data-tab="sections">Section Headers &amp; Visibility</button>
    <?php foreach ($itemTypes as $typeKey => $typeLabel): ?>
      <button type="button" class="cms-tab" data-tab="type_<?= e($typeKey) ?>">
        <?= e($typeLabel) ?> (<?= count($itemsByType[$typeKey] ?? []) ?>)
      </button>
    <?php endforeach; ?>
    <button type="button" class="cms-tab" data-tab="contact">Contact Desk</button>
  </div>

  <!-- TAB 1: PAGE, HERO & ABOUT -->
  <div class="tab-pane" id="pane-hero">
    <div class="cms-card">
      <h3>Page Meta, Hero Banner &amp; About Content</h3>
      <p class="sub">Saving permanently overwrites old text/links and permanently deletes replaced uploaded images from <code>images/uploads/</code>. Separate paragraphs in <strong>About Content</strong> with a blank line.</p>
      <form action="save_page.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
        <input type="hidden" name="action" value="update_page">
        <input type="hidden" name="page_slug" value="<?= e($slug) ?>">
        <input type="hidden" name="tab" value="hero">

        <div class="grid-2">
          <div>
            <label>Browser Tab Title (&lt;title&gt;)</label>
            <input type="text" name="page_title" value="<?= e($page['page_title'] ?? '') ?>" required>
          </div>
          <div>
            <label>Hero Heading (H1 / Banner Title)</label>
            <input type="text" name="hero_title" value="<?= e($page['hero_title'] ?? '') ?>" required>
          </div>
          <div class="full">
            <label>Hero Subtitle / Intro Text</label>
            <textarea name="hero_subtitle" rows="3"><?= e($page['hero_subtitle'] ?? '') ?></textarea>
          </div>
          <div>
            <label>Hero Background Image URL</label>
            <input type="text" name="hero_bg_image" value="<?= e($page['hero_bg_image'] ?? '') ?>" placeholder="images/banner.jpg or https://...">
          </div>
          <div>
            <label>Or Upload New Hero Background</label>
            <input type="file" name="hero_bg_image_file" accept="image/*">
          </div>
          <div>
            <label>About Section Heading</label>
            <input type="text" name="about_heading" value="<?= e($page['about_heading'] ?? '') ?>">
          </div>
          <div>
            <label>About Section Subtitle (if used)</label>
            <input type="text" name="about_subtitle" value="<?= e($page['about_subtitle'] ?? '') ?>">
          </div>
          <div class="full">
            <label>About Content (Blank line = new paragraph)</label>
            <textarea name="about_content" rows="6"><?= e($page['about_content'] ?? '') ?></textarea>
          </div>
          <div>
            <label>About Image URL</label>
            <input type="text" name="about_image" value="<?= e($page['about_image'] ?? '') ?>">
            <div class="hint">Used on pages with an About side photo (Advertisements, Events &amp; Exhibitions).</div>
          </div>
          <div>
            <label>Upload New About Image &amp; Alt Text</label>
            <input type="file" name="about_image_file" accept="image/*">
            <input type="text" name="about_image_alt" value="<?= e($page['about_image_alt'] ?? '') ?>" placeholder="Image alt text" style="margin-top:8px;">
          </div>
        </div>
        <div style="margin-top:18px;">
          <button type="submit" class="cms-btn cms-btn-navy"><i class="fa-solid fa-save"></i> Save Hero &amp; About</button>
        </div>
      </form>
    </div>
  </div>

  <!-- TAB 2: SECTION HEADERS & VISIBILITY -->
  <div class="tab-pane" id="pane-sections">
    <div class="cms-card">
      <h3>Section Headers, Extra Labels &amp; Show / Hide Visibility</h3>
      <p class="sub">Uncheck <strong>Visible on live page</strong> to hide a whole section (e.g. Tender Contracts' Core Procurement Portfolio starts hidden). For Electronic Media's QR widget, use <code>main_img|popup_img|main_alt|popup_alt</code> in Extra Text. For Print Media's SOP table columns, use <code>Col1|Col2|Col3</code>.</p>
      <?php foreach ($secRows as $sr): ?>
        <form action="save_page.php" method="POST" style="border:1px solid #e2e8f0; border-radius:10px; padding:16px; margin-bottom:14px; background:#f8fafc;">
          <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
          <input type="hidden" name="action" value="update_section">
          <input type="hidden" name="page_slug" value="<?= e($slug) ?>">
          <input type="hidden" name="tab" value="sections">
          <input type="hidden" name="section_key" value="<?= e($sr['section_key']) ?>">
          <input type="hidden" name="label" value="<?= e($sr['label']) ?>">
          <input type="hidden" name="sort_order" value="<?= (int)$sr['sort_order'] ?>">

          <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:10px;">
            <strong style="color:#002b49;"><?= e($sr['label']) ?> <small style="color:#64748b;">(<code><?= e($sr['section_key']) ?></code>)</small></strong>
            <label class="chk-row" style="margin:0;">
              <input type="checkbox" name="is_visible" value="1" <?= ((int)$sr['is_visible'] === 1) ? 'checked' : '' ?>>
              Visible on live page
            </label>
          </div>
          <div class="grid-2">
            <div>
              <label>Kicker (small label above heading)</label>
              <input type="text" name="kicker" value="<?= e($sr['kicker'] ?? '') ?>">
            </div>
            <div>
              <label>Section Heading</label>
              <input type="text" name="heading" value="<?= e($sr['heading'] ?? '') ?>">
            </div>
            <div class="full">
              <label>Section Subheading / Description</label>
              <textarea name="subheading" rows="2"><?= e($sr['subheading'] ?? '') ?></textarea>
            </div>
            <div class="full">
              <label>Extra Text (Box Heading / Hint / Pipes)</label>
              <input type="text" name="extra_text" value="<?= e($sr['extra_text'] ?? '') ?>">
            </div>
          </div>
          <div style="margin-top:10px;">
            <button type="submit" class="cms-btn cms-btn-blue cms-btn-sm"><i class="fa-solid fa-save"></i> Save Section</button>
          </div>
        </form>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- DYNAMIC TABS FOR EACH SECTION ITEM TYPE -->
  <?php foreach ($itemTypes as $typeKey => $typeLabel):
    $rows = $itemsByType[$typeKey] ?? [];
    $tabId = 'type_' . $typeKey;
  ?>
  <div class="tab-pane" id="pane-<?= e($tabId) ?>">

    <div class="cms-card">
      <h3><?= e($typeLabel) ?> — Existing Items (<?= count($rows) ?>)</h3>
      <p class="sub">Click <strong>Edit</strong> to overwrite text, links, or images (old uploaded files are permanently deleted), use arrows to reorder, or toggle Active / Hidden.</p>
      <div style="overflow-x:auto;">
        <table class="cms-tbl">
          <thead>
            <tr>
              <th>#</th>
              <th>Image</th>
              <th>Title / Meta</th>
              <th>Content / Extras</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
          <?php foreach ($rows as $idx => $it): ?>
            <tr>
              <td><?= (int)$it['sort_order'] ?></td>
              <td>
                <?php if (!empty($it['image_url'])): ?>
                  <img class="thumb" src="<?= preg_match('#^https?://#i', $it['image_url']) ? safeUrl($it['image_url']) : safeUrl('../' . $it['image_url']) ?>" alt="">
                <?php elseif (!empty($it['icon_class'])): ?>
                  <i class="<?= safeIcon($it['icon_class']) ?>" style="font-size:20px;color:#002b49;"></i>
                <?php else: ?>
                  <span style="color:#94a3b8;font-size:12px;">—</span>
                <?php endif; ?>
              </td>
              <td>
                <strong><?= e($it['title']) ?></strong>
                <?php if (!empty($it['category_tag'])): ?><div class="hint">Badge: <?= e($it['category_tag']) ?></div><?php endif; ?>
                <?php if (!empty($it['subtitle'])): ?><div class="hint">Sub: <?= e($it['subtitle']) ?></div><?php endif; ?>
              </td>
              <td style="max-width:340px;">
                <?= e(truncateText($it['description'] ?? '', 120)) ?>
                <?php if (!empty($it['bullet_items'])): ?>
                  <div class="hint"><i class="fa-solid fa-list-ul"></i> <?= count(renderBulletList($it['bullet_items'])) ?> bullets</div>
                <?php endif; ?>
                <?php if (!empty($it['tags_json'])): ?>
                  <div class="hint"><i class="fa-solid fa-tags"></i> Colored tags configured</div>
                <?php endif; ?>
                <?php if (!empty($it['link_url'])): ?>
                  <div class="hint"><i class="fa-solid fa-link"></i> <?= e($it['link_label'] ?: $it['link_url']) ?></div>
                <?php endif; ?>
              </td>
              <td>
                <span class="badge <?= (int)$it['is_active'] === 1 ? 'badge-on' : 'badge-off' ?>">
                  <?= (int)$it['is_active'] === 1 ? 'Active' : 'Hidden' ?>
                </span>
              </td>
              <td>
                <div class="row-actions">
                  <button type="button" class="cms-btn cms-btn-blue cms-btn-sm" onclick="openEditModal(<?= (int)$it['item_id'] ?>, '<?= e($tabId) ?>')">
                    <i class="fa-solid fa-pen"></i> Edit
                  </button>

                  <form action="save_page.php" method="POST" style="margin:0;">
                    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                    <input type="hidden" name="action" value="toggle_item">
                    <input type="hidden" name="page_slug" value="<?= e($slug) ?>">
                    <input type="hidden" name="tab" value="<?= e($tabId) ?>">
                    <input type="hidden" name="item_id" value="<?= (int)$it['item_id'] ?>">
                    <input type="hidden" name="new_state" value="<?= (int)$it['is_active'] === 1 ? 0 : 1 ?>">
                    <button type="submit" class="cms-btn cms-btn-light cms-btn-sm" title="Show/Hide">
                      <i class="fa-solid <?= (int)$it['is_active'] === 1 ? 'fa-eye-slash' : 'fa-eye' ?>"></i>
                    </button>
                  </form>

                  <form action="save_page.php" method="POST" style="margin:0;">
                    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                    <input type="hidden" name="action" value="move_item">
                    <input type="hidden" name="page_slug" value="<?= e($slug) ?>">
                    <input type="hidden" name="tab" value="<?= e($tabId) ?>">
                    <input type="hidden" name="section_type" value="<?= e($typeKey) ?>">
                    <input type="hidden" name="item_id" value="<?= (int)$it['item_id'] ?>">
                    <input type="hidden" name="direction" value="up">
                    <button type="submit" class="cms-btn cms-btn-light cms-btn-sm" <?= $idx === 0 ? 'disabled' : '' ?>>↑</button>
                  </form>

                  <form action="save_page.php" method="POST" style="margin:0;">
                    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                    <input type="hidden" name="action" value="move_item">
                    <input type="hidden" name="page_slug" value="<?= e($slug) ?>">
                    <input type="hidden" name="tab" value="<?= e($tabId) ?>">
                    <input type="hidden" name="section_type" value="<?= e($typeKey) ?>">
                    <input type="hidden" name="item_id" value="<?= (int)$it['item_id'] ?>">
                    <input type="hidden" name="direction" value="down">
                    <button type="submit" class="cms-btn cms-btn-light cms-btn-sm" <?= $idx === count($rows) - 1 ? 'disabled' : '' ?>>↓</button>
                  </form>

                  <form action="save_page.php" method="POST" style="margin:0;" onsubmit="return confirm('Permanently delete this item and remove its old uploaded image/file (if unused elsewhere)?');">
                    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                    <input type="hidden" name="action" value="delete_item">
                    <input type="hidden" name="page_slug" value="<?= e($slug) ?>">
                    <input type="hidden" name="tab" value="<?= e($tabId) ?>">
                    <input type="hidden" name="item_id" value="<?= (int)$it['item_id'] ?>">
                    <button type="submit" class="cms-btn cms-btn-red cms-btn-sm"><i class="fa-solid fa-trash"></i></button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (!$rows): ?>
            <tr><td colspan="6" style="text-align:center;color:#64748b;padding:20px;">No items in this section yet.</td></tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <div class="cms-card">
      <h3><i class="fa-solid fa-plus-circle"></i> Add New Item to <?= e($typeLabel) ?></h3>
      <form action="save_page.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
        <input type="hidden" name="action" value="add_item">
        <input type="hidden" name="page_slug" value="<?= e($slug) ?>">
        <input type="hidden" name="section_type" value="<?= e($typeKey) ?>">
        <input type="hidden" name="tab" value="<?= e($tabId) ?>">

        <div class="grid-2">
          <div><label>Title *</label><input type="text" name="title" required></div>
          <div><label>Subtitle / Footer Meta</label><input type="text" name="subtitle"></div>
          <div><label>Category / Stage Badge</label><input type="text" name="category_tag" placeholder="e.g. Brand Milestone or Stage 01"></div>
          <div><label>FontAwesome Icon Class</label><input type="text" name="icon_class" placeholder="e.g. fa-solid fa-trophy"></div>
          <div class="full"><label>Description (safe &lt;strong&gt; allowed)</label><textarea name="description" rows="3"></textarea></div>
          <div class="full"><label>Bullet List Items (one per line — for Print Media cells)</label><textarea name="bullet_items" rows="3"></textarea></div>
          <div class="full"><label>Colored Tags (one per line: <code>Label | rgba(...) | #color</code>)</label><textarea name="tags_text" rows="2" placeholder="Gold | rgba(245, 158, 11, 0.2) | #fcd34d"></textarea></div>
          <div><label>Image URL</label><input type="text" name="image_url" placeholder="images/card.jpg or https://..."></div>
          <div><label>Or Upload Image File</label><input type="file" name="item_image_file" accept="image/*"></div>
          <div><label>Image Alt Text</label><input type="text" name="image_alt"></div>
          <div><label>Sort Order</label><input type="number" name="sort_order" value="<?= count($rows) + 1 ?>"></div>
          <div><label>Button / Link URL</label><input type="text" name="link_url" placeholder="https://... or page.php"></div>
          <div><label>Button Label</label><input type="text" name="link_label"></div>
          <div><label>Button Icon Class</label><input type="text" name="link_icon" placeholder="fa-solid fa-arrow-up-right-from-square"></div>
          <div><label>Link Target</label><select name="link_target"><option value="_self">Same Tab (_self)</option><option value="_blank">New Tab (_blank)</option></select></div>
        </div>
        <label class="chk-row"><input type="checkbox" name="is_active" value="1" checked> Active (visible on live page)</label>
        <button type="submit" class="cms-btn cms-btn-green" style="margin-top:8px;"><i class="fa-solid fa-plus"></i> Add Item</button>
      </form>
    </div>

  </div>
  <?php endforeach; ?>

  <!-- TAB: CONTACT DESK -->
  <div class="tab-pane" id="pane-contact">
    <div class="cms-card">
      <h3>Contact Us Desk</h3>
      <p class="sub">Toggle any card ON/OFF (e.g., Events &amp; Exhibitions Landline card starts hidden). Safe HTML tags like <code>&lt;strong&gt;</code> are preserved in Location text.</p>
      <form action="save_page.php" method="POST">
        <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
        <input type="hidden" name="action" value="update_contact">
        <input type="hidden" name="page_slug" value="<?= e($slug) ?>">
        <input type="hidden" name="tab" value="contact">

        <div class="grid-3">
          <div style="border:1px solid #e2e8f0;padding:16px;border-radius:10px;background:#f8fafc;">
            <label class="chk-row"><input type="checkbox" name="show_location" value="1" <?= ((int)($contact['show_location'] ?? 1) === 1) ? 'checked' : '' ?>> Show Location Card</label>
            <label>Card Heading</label>
            <input type="text" name="location_heading" value="<?= e($contact['location_heading'] ?? 'Location') ?>">
            <label style="margin-top:10px;">Address Text</label>
            <textarea name="location_text" rows="5"><?= e($contact['location_text'] ?? '') ?></textarea>
          </div>

          <div style="border:1px solid #e2e8f0;padding:16px;border-radius:10px;background:#f8fafc;">
            <label class="chk-row"><input type="checkbox" name="show_email" value="1" <?= ((int)($contact['show_email'] ?? 1) === 1) ? 'checked' : '' ?>> Show Email Card</label>
            <label>Card Heading</label>
            <input type="text" name="email_heading" value="<?= e($contact['email_heading'] ?? 'Email') ?>">
            <label style="margin-top:10px;">Display Email</label>
            <input type="text" name="primary_email" value="<?= e($contact['primary_email'] ?? '') ?>">
            <label style="margin-top:10px;">mailto: Target Email</label>
            <input type="text" name="primary_email_href" value="<?= e($contact['primary_email_href'] ?? '') ?>">
            <label style="margin-top:10px;">CC Label</label>
            <input type="text" name="cc_label" value="<?= e($contact['cc_label'] ?? '') ?>" placeholder="Copy to:">
            <label style="margin-top:10px;">CC Email</label>
            <input type="text" name="cc_email" value="<?= e($contact['cc_email'] ?? '') ?>">
          </div>

          <div style="border:1px solid #e2e8f0;padding:16px;border-radius:10px;background:#f8fafc;">
            <label class="chk-row"><input type="checkbox" name="show_phone" value="1" <?= ((int)($contact['show_phone'] ?? 1) === 1) ? 'checked' : '' ?>> Show Phone / Landline Card</label>
            <label>Card Heading</label>
            <input type="text" name="phone_heading" value="<?= e($contact['phone_heading'] ?? 'Phone') ?>">
            <label style="margin-top:10px;">BSNL Label</label>
            <input type="text" name="bsnl_label" value="<?= e($contact['bsnl_label'] ?? '') ?>">
            <label style="margin-top:10px;">BSNL Number</label>
            <input type="text" name="bsnl_phone" value="<?= e($contact['bsnl_phone'] ?? '') ?>">
            <label style="margin-top:10px;">Intercom Label</label>
            <input type="text" name="intercom_label" value="<?= e($contact['intercom_label'] ?? '') ?>">
            <label style="margin-top:10px;">Intercom / Landline Number</label>
            <input type="text" name="intercom_phone" value="<?= e($contact['intercom_phone'] ?? '') ?>">
          </div>
        </div>
        <div style="margin-top:18px;">
          <button type="submit" class="cms-btn cms-btn-navy"><i class="fa-solid fa-save"></i> Save Contact Desk</button>
        </div>
      </form>
    </div>
  </div>

</div>

<!-- EDIT ITEM MODAL -->
<div class="modal-bg" id="editModal">
  <div class="modal-box">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
      <h3 style="margin:0;color:#002b49;">Edit Item</h3>
      <button type="button" class="cms-btn cms-btn-light cms-btn-sm" onclick="closeEditModal()">&times; Close</button>
    </div>
    <form action="save_page.php" method="POST" enctype="multipart/form-data">
      <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
      <input type="hidden" name="action" value="update_item">
      <input type="hidden" name="page_slug" value="<?= e($slug) ?>">
      <input type="hidden" name="tab" id="em_tab" value="">
      <input type="hidden" name="item_id" id="em_item_id" value="">

      <div class="grid-2">
        <div><label>Title *</label><input type="text" name="title" id="em_title" required></div>
        <div><label>Subtitle / Footer Meta</label><input type="text" name="subtitle" id="em_subtitle"></div>
        <div><label>Category / Stage Badge</label><input type="text" name="category_tag" id="em_category_tag"></div>
        <div><label>FontAwesome Icon Class</label><input type="text" name="icon_class" id="em_icon_class"></div>
        <div class="full"><label>Description</label><textarea name="description" id="em_description" rows="4"></textarea></div>
        <div class="full"><label>Bullet List Items (one per line)</label><textarea name="bullet_items" id="em_bullet_items" rows="3"></textarea></div>
        <div class="full"><label>Colored Tags (<code>Label | rgba(...) | #color</code> per line)</label><textarea name="tags_text" id="em_tags_text" rows="3"></textarea></div>
        <div><label>Image URL</label><input type="text" name="image_url" id="em_image_url"></div>
        <div><label>Replace Image (Upload File)</label><input type="file" name="item_image_file" accept="image/*"></div>
        <div><label>Image Alt Text</label><input type="text" name="image_alt" id="em_image_alt"></div>
        <div><label>Sort Order</label><input type="number" name="sort_order" id="em_sort_order" value="1"></div>
        <div><label>Button / Link URL</label><input type="text" name="link_url" id="em_link_url"></div>
        <div><label>Button Label</label><input type="text" name="link_label" id="em_link_label"></div>
        <div><label>Button Icon Class</label><input type="text" name="link_icon" id="em_link_icon"></div>
        <div><label>Link Target</label><select name="link_target" id="em_link_target"><option value="_self">Same Tab (_self)</option><option value="_blank">New Tab (_blank)</option></select></div>
      </div>
      <label class="chk-row"><input type="checkbox" name="is_active" id="em_is_active" value="1"> Active (visible on live page)</label>
      <div style="display:flex; gap:10px; justify-content:flex-end; margin-top:16px;">
        <button type="button" class="cms-btn cms-btn-light" onclick="closeEditModal()">Cancel</button>
        <button type="submit" class="cms-btn cms-btn-navy"><i class="fa-solid fa-save"></i> Save Changes</button>
      </div>
    </form>
  </div>
</div>

<script>
  const CMS_ITEMS = <?= json_encode($itemsById, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?>;

  function switchTab(tabKey) {
    document.querySelectorAll('.cms-tab').forEach(b => b.classList.toggle('active', b.dataset.tab === tabKey));
    document.querySelectorAll('.tab-pane').forEach(p => p.classList.toggle('active', p.id === 'pane-' + tabKey));
  }

  document.querySelectorAll('.cms-tab').forEach(btn => {
    btn.addEventListener('click', () => {
      switchTab(btn.dataset.tab);
      const url = new URL(window.location.href);
      url.searchParams.set('tab', btn.dataset.tab);
      window.history.replaceState({}, '', url);
    });
  });

  function openEditModal(itemId, tabKey) {
    const it = CMS_ITEMS[itemId];
    if (!it) return;
    document.getElementById('em_tab').value = tabKey;
    document.getElementById('em_item_id').value = it.item_id;
    document.getElementById('em_title').value = it.title || '';
    document.getElementById('em_subtitle').value = it.subtitle || '';
    document.getElementById('em_category_tag').value = it.category_tag || '';
    document.getElementById('em_icon_class').value = it.icon_class || '';
    document.getElementById('em_description').value = it.description || '';
    document.getElementById('em_bullet_items').value = it.bullet_items || '';
    document.getElementById('em_tags_text').value = it.tags_text || '';
    document.getElementById('em_image_url').value = it.image_url || '';
    document.getElementById('em_image_alt').value = it.image_alt || '';
    document.getElementById('em_sort_order').value = it.sort_order || 1;
    document.getElementById('em_link_url').value = it.link_url || '';
    document.getElementById('em_link_label').value = it.link_label || '';
    document.getElementById('em_link_icon').value = it.link_icon || '';
    document.getElementById('em_link_target').value = it.link_target === '_blank' ? '_blank' : '_self';
    document.getElementById('em_is_active').checked = parseInt(it.is_active, 10) === 1;
    document.getElementById('editModal').classList.add('open');
  }

  function closeEditModal() {
    document.getElementById('editModal').classList.remove('open');
  }

  document.getElementById('editModal').addEventListener('click', (e) => {
    if (e.target.id === 'editModal') closeEditModal();
  });

  switchTab(<?= json_encode($activeTab) ?>);
  if (!document.querySelector('.tab-pane.active')) {
    switchTab('hero');
  }
</script>
</body>
</html>
