-- ============================================================================
-- NLCIL CORPORATE COMMUNICATIONS DEPARTMENT (CCD) - UNIFIED CMS
-- MASTER ORACLE QUERY SHEET (INTRANET DEPLOYMENT & MAINTENANCE)
-- ============================================================================
-- Compatible with : Oracle Database 19c / 21c XE (XEPDB1) / 23ai Free
-- Client Tools    : SQL*Plus, SQLcl, Oracle SQL Developer
-- Tables Covered  : users, site_settings, nav_items, portrait_slides,
--                   hero_slides, activities, cms_pages, cms_sections,
--                   cms_items, cms_contacts
-- ============================================================================
SET DEFINE OFF;
SET SQLBLANKLINES ON;

-- ----------------------------------------------------------------------------
-- SECTION 1: SCHEMA & HEALTH-CHECK QUERIES
-- ----------------------------------------------------------------------------

-- 1.1 Verify all 10 CMS tables and row counts
SELECT 'users' AS table_name, COUNT(*) AS row_count FROM users
UNION ALL SELECT 'site_settings', COUNT(*) FROM site_settings
UNION ALL SELECT 'nav_items', COUNT(*) FROM nav_items
UNION ALL SELECT 'portrait_slides', COUNT(*) FROM portrait_slides
UNION ALL SELECT 'hero_slides', COUNT(*) FROM hero_slides
UNION ALL SELECT 'activities', COUNT(*) FROM activities
UNION ALL SELECT 'cms_pages', COUNT(*) FROM cms_pages
UNION ALL SELECT 'cms_sections', COUNT(*) FROM cms_sections
UNION ALL SELECT 'cms_items', COUNT(*) FROM cms_items
UNION ALL SELECT 'cms_contacts', COUNT(*) FROM cms_contacts;

-- 1.2 Check division pages missing contact records
SELECT p.page_slug, p.page_title
FROM cms_pages p
LEFT JOIN cms_contacts c ON c.page_slug = p.page_slug
WHERE c.page_slug IS NULL;

-- 1.3 Check division pages missing sections
SELECT p.page_slug, p.page_title
FROM cms_pages p
LEFT JOIN cms_sections s ON s.page_slug = p.page_slug
WHERE s.section_id IS NULL;

-- 1.4 Spot inactive / hidden items before intranet go-live
SELECT page_slug, section_type, item_id, title, sort_order, is_active
FROM cms_items
WHERE is_active = 0
ORDER BY page_slug, section_type, sort_order;

-- 1.5 Spot hidden sections across all division pages
SELECT page_slug, section_key, label, sort_order, is_visible
FROM cms_sections
WHERE is_visible = 0
ORDER BY page_slug, sort_order;

-- 1.6 Audit external internet URLs (important for air-gapped intranet servers)
SELECT 'nav_items' AS src_table, id AS rec_id, title, url AS external_url
FROM nav_items
WHERE url LIKE 'http://%' OR url LIKE 'https://%'
UNION ALL
SELECT 'cms_items', item_id, title, image_url
FROM cms_items
WHERE image_url LIKE 'http://%' OR image_url LIKE 'https://%'
UNION ALL
SELECT 'cms_items_link', item_id, title, link_url
FROM cms_items
WHERE link_url LIKE 'http://%' OR link_url LIKE 'https://%';


-- ----------------------------------------------------------------------------
-- SECTION 2: READ QUERIES (HOME, GLOBAL NAVIGATION & DIVISIONS)
-- ----------------------------------------------------------------------------

-- 2.1 Global site settings & footer/contact metadata
SELECT setting_key, setting_value
FROM site_settings
ORDER BY setting_key;

-- 2.2 Navigation dropdowns grouped by category
SELECT id, category, title, url, target, display_order
FROM nav_items
ORDER BY category, display_order, id;

-- 2.3 Active home sliders and activities
SELECT id, title, image_path, display_order
FROM portrait_slides
WHERE is_active = 1
ORDER BY display_order, id;

SELECT id, title, caption, image_path, display_order
FROM hero_slides
WHERE is_active = 1
ORDER BY display_order, id;

SELECT id, title, description, display_order
FROM activities
WHERE is_active = 1
ORDER BY display_order, id;

-- 2.4 All division pages overview
SELECT page_slug, page_title, hero_title, updated_at
FROM cms_pages
ORDER BY page_slug;

-- 2.5 Full payload for a single division page (replace 'electronic-media' as needed)
SELECT * FROM cms_pages WHERE page_slug = 'electronic-media';

SELECT section_id, section_key, label, kicker, heading, is_visible, sort_order
FROM cms_sections
WHERE page_slug = 'electronic-media'
ORDER BY sort_order;

SELECT item_id, section_type, category_tag, title, subtitle, link_url, sort_order, is_active
FROM cms_items
WHERE page_slug = 'electronic-media'
  AND is_active = 1
ORDER BY section_type, sort_order, item_id;

SELECT * FROM cms_contacts WHERE page_slug = 'electronic-media';

-- 2.6 List all admin accounts (never exposes plaintext password)
SELECT id, username, full_name, created_at
FROM users
ORDER BY id;


-- ----------------------------------------------------------------------------
-- SECTION 3: INTRANET CONTENT & ADMIN MAINTENANCE QUERIES
-- ----------------------------------------------------------------------------

-- 3.1 Update a global site setting (e.g., logo, telephone directory link, copyright)
UPDATE site_settings
SET setting_value = 'images/uploads/new_logo.png'
WHERE setting_key = 'logo_img';

-- 3.2 Add a new link to global navigation (categories: divisions | media | quick_links | other_links)
INSERT INTO nav_items (category, title, url, target, display_order)
VALUES ('other_links', 'CCD Intranet Portal', 'http://172.16.x.x/ccd/', '_blank', 15);

-- 3.3 Update an existing navigation link URL
UPDATE nav_items
SET url = 'images/logo.png', target = '_blank'
WHERE category = 'quick_links' AND title = 'NLCIL LOGO';

-- 3.4 Toggle a section visibility on a division page (1 = Visible, 0 = Hidden)
UPDATE cms_sections
SET is_visible = 0
WHERE page_slug = 'tender-contracts' AND section_key = 'portfolio';

-- 3.5 Insert a new home hero slide
INSERT INTO hero_slides (title, caption, image_path, display_order, is_active)
VALUES ('NLC Event 7', 'Annual Corporate Event', 'images/event7.jpg', 7, 1);

-- 3.6 Insert a new home portrait slide
INSERT INTO portrait_slides (title, image_path, display_order, is_active)
VALUES ('Executive Director', 'images/ed.png', 4, 1);

-- 3.7 Insert a new division CMS item
INSERT INTO cms_items (
    page_slug, section_type, category_tag, icon_class, title, subtitle,
    description, image_url, image_alt, link_url, link_label, link_icon,
    link_target, sort_order, is_active
) VALUES (
    'electronic-media', 'portfolio', 'Intranet Archive', 'fa-solid fa-tv',
    'Digital Signage Archive', 'FY 2026-27',
    'Centralized archive of published digital signage creatives and event displays.',
    'images/electronicmedia_bg.jpeg', 'Digital Signage Archive',
    'signage-archive.php', 'Open Archive', 'fa-solid fa-images',
    '_self', 5, 1
);

-- 3.8 Update a division item title / link / active status
UPDATE cms_items
SET title = 'Updated Item Title',
    link_url = 'updated-page.php',
    updated_at = CURRENT_TIMESTAMP
WHERE item_id = 1;

-- 3.9 Update division contact details (BSNL / Intercom / Email)
UPDATE cms_contacts
SET primary_email = 'electronicmedia.ccd@nlcindia.in',
    primary_email_href = 'electronicmedia.ccd@nlcindia.in',
    bsnl_phone = '04142 - 252257',
    intercom_phone = '60198',
    show_phone = 1
WHERE page_slug = 'electronic-media';

-- 3.10 Reset admin password hash
-- First generate a new bcrypt hash via PHP CLI:
--   php -r "echo password_hash('YourNewStrongPass', PASSWORD_DEFAULT);"
UPDATE users
SET password_hash = '$2y$12$REPLACE_WITH_GENERATED_BCRYPT_HASH'
WHERE username = 'admin';

-- 3.11 Permanently delete a superseded item (always verify item_id first)
-- SELECT * FROM cms_items WHERE item_id = 999;
DELETE FROM cms_items WHERE item_id = 999;


-- ----------------------------------------------------------------------------
-- SECTION 4: IDENTITY SEQUENCE SYNC (RUN AFTER MANUAL DATA IMPORTS)
-- ----------------------------------------------------------------------------
-- If you inserted rows with explicit IDs into Oracle identity columns,
-- restart the identity sequence so future INSERTs do not raise ORA-00001.

-- ALTER TABLE users           MODIFY id         GENERATED BY DEFAULT AS IDENTITY (START WITH LIMIT VALUE);
-- ALTER TABLE nav_items       MODIFY id         GENERATED BY DEFAULT AS IDENTITY (START WITH LIMIT VALUE);
-- ALTER TABLE portrait_slides MODIFY id         GENERATED BY DEFAULT AS IDENTITY (START WITH LIMIT VALUE);
-- ALTER TABLE hero_slides     MODIFY id         GENERATED BY DEFAULT AS IDENTITY (START WITH LIMIT VALUE);
-- ALTER TABLE activities      MODIFY id         GENERATED BY DEFAULT AS IDENTITY (START WITH LIMIT VALUE);
-- ALTER TABLE cms_sections    MODIFY section_id GENERATED BY DEFAULT AS IDENTITY (START WITH LIMIT VALUE);
-- ALTER TABLE cms_items       MODIFY item_id    GENERATED BY DEFAULT AS IDENTITY (START WITH LIMIT VALUE);

-- Save all DML changes
COMMIT;
