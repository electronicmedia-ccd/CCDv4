-- ============================================================================
-- NLCIL CORPORATE COMMUNICATIONS DEPARTMENT - ORACLE CMS QUERY SHEET
-- Target Schema: database.sql (Unified Oracle CMS Schema v2)
-- Compatible with: Oracle Database 19c / 21c XE (XEPDB1) / 23ai Free
-- Tools: SQL*Plus, SQLcl, Oracle SQL Developer
-- ============================================================================

-- ============================================================================
-- 1. SCHEMA & HEALTH CHECK QUERIES
-- ============================================================================

-- 1.1 List all CMS tables created in the current schema
SELECT table_name, num_rows, last_analyzed
FROM user_tables
WHERE table_name IN (
    'USERS', 'SITE_SETTINGS', 'NAV_ITEMS', 'PORTRAIT_SLIDES',
    'HERO_SLIDES', 'ACTIVITIES', 'CMS_PAGES', 'CMS_SECTIONS',
    'CMS_ITEMS', 'CMS_CONTACTS'
)
ORDER BY table_name;

-- 1.2 Row-count audit across all 10 tables
SELECT 'users'           AS table_name, COUNT(*) AS row_count FROM users
UNION ALL SELECT 'site_settings',   COUNT(*) FROM site_settings
UNION ALL SELECT 'nav_items',       COUNT(*) FROM nav_items
UNION ALL SELECT 'portrait_slides', COUNT(*) FROM portrait_slides
UNION ALL SELECT 'hero_slides',     COUNT(*) FROM hero_slides
UNION ALL SELECT 'activities',      COUNT(*) FROM activities
UNION ALL SELECT 'cms_pages',       COUNT(*) FROM cms_pages
UNION ALL SELECT 'cms_sections',    COUNT(*) FROM cms_sections
UNION ALL SELECT 'cms_items',       COUNT(*) FROM cms_items
UNION ALL SELECT 'cms_contacts',    COUNT(*) FROM cms_contacts;

-- 1.3 List indexes on CMS tables
SELECT index_name, table_name, uniqueness, status
FROM user_indexes
WHERE table_name LIKE 'CMS_%'
   OR table_name IN ('USERS', 'SITE_SETTINGS', 'NAV_ITEMS', 'PORTRAIT_SLIDES', 'HERO_SLIDES', 'ACTIVITIES')
ORDER BY table_name, index_name;


-- ============================================================================
-- 2. USERS & ADMIN MANAGEMENT
-- ============================================================================

-- 2.1 View all admin users (never expose password_hash in public apps)
SELECT id, username, full_name, created_at
FROM users
ORDER BY id;

-- 2.2 Check if default 'admin' account exists
SELECT id, username, full_name, created_at
FROM users
WHERE username = 'admin';

-- 2.3 Update admin password hash (generate hash first via PHP password_hash)
-- UPDATE users
-- SET password_hash = '<NEW_BCRYPT_HASH>'
-- WHERE username = 'admin';
-- COMMIT;


-- ============================================================================
-- 3. GLOBAL SITE SETTINGS & HOME PAGE QUERIES
-- ============================================================================

-- 3.1 View all site settings
SELECT setting_key, setting_value
FROM site_settings
ORDER BY setting_key;

-- 3.2 Look up a specific setting (e.g., contact email or org name)
SELECT setting_key, setting_value
FROM site_settings
WHERE setting_key IN ('org_name', 'org_dept', 'contact_email', 'contact_bsnl', 'contact_intercom');

-- 3.3 Update a site setting (example: copyright year or contact email)
-- UPDATE site_settings
-- SET setting_value = '© 2027 NLCIL Corporate Communications Department'
-- WHERE setting_key = 'footer_copyright';
-- COMMIT;

-- 3.4 View navigation menu items grouped by category
SELECT id, category, title, url, target, display_order
FROM nav_items
ORDER BY category, display_order, id;

-- 3.5 Count navigation items per category
SELECT category, COUNT(*) AS item_count
FROM nav_items
GROUP BY category
ORDER BY category;

-- 3.6 View active portrait slides (CMD, Director HR, GM)
SELECT id, title, image_path, display_order, is_active
FROM portrait_slides
WHERE is_active = 1
ORDER BY display_order;

-- 3.7 View active hero carousel slides
SELECT id, title, caption, image_path, display_order, is_active
FROM hero_slides
WHERE is_active = 1
ORDER BY display_order;

-- 3.8 View active home-page activities
SELECT id, title, description, display_order, is_active
FROM activities
WHERE is_active = 1
ORDER BY display_order;


-- ============================================================================
-- 4. DIVISION PAGES (CMS_PAGES, CMS_SECTIONS, CMS_ITEMS, CMS_CONTACTS)
-- ============================================================================

-- 4.1 List all 6 division pages
SELECT page_slug, page_title, hero_title, updated_at
FROM cms_pages
ORDER BY page_slug;

-- 4.2 View all sections for every page (with visibility status)
SELECT page_slug, sort_order, section_key, label, heading,
       CASE WHEN is_visible = 1 THEN 'VISIBLE' ELSE 'HIDDEN' END AS status
FROM cms_sections
ORDER BY page_slug, sort_order;

-- 4.3 View only hidden sections
SELECT page_slug, section_key, label, heading
FROM cms_sections
WHERE is_visible = 0
ORDER BY page_slug, sort_order;

-- 4.4 Count active vs inactive items per division and section_type
SELECT page_slug,
       section_type,
       SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) AS active_items,
       SUM(CASE WHEN is_active = 0 THEN 1 ELSE 0 END) AS inactive_items,
       COUNT(*) AS total_items
FROM cms_items
GROUP BY page_slug, section_type
ORDER BY page_slug, section_type;

-- 4.5 Fetch all active items for a specific division (change 'electronic-media' as needed)
SELECT item_id, section_type, sort_order, title, subtitle, link_url, image_url
FROM cms_items
WHERE page_slug = 'electronic-media'
  AND is_active = 1
ORDER BY section_type, sort_order;

-- 4.6 Search across all CMS items by keyword (title or description)
SELECT page_slug, section_type, item_id, title, is_active
FROM cms_items
WHERE LOWER(title) LIKE '%neyon%'
   OR DBMS_LOB.INSTR(LOWER(description), 'neyon') > 0
ORDER BY page_slug, section_type, sort_order;

-- 4.7 View contact details for all 6 divisions
SELECT page_slug,
       primary_email,
       cc_email,
       bsnl_phone,
       intercom_phone,
       show_location,
       show_email,
       show_phone
FROM cms_contacts
ORDER BY page_slug;


-- ============================================================================
-- 5. COMMON MAINTENANCE & SAFE EDIT TEMPLATES (UNCOMMENT TO RUN)
-- ============================================================================

-- 5.1 Toggle section visibility on a division page
-- UPDATE cms_sections
-- SET is_visible = 1   -- 1 = visible, 0 = hidden
-- WHERE page_slug = 'tender-contracts'
--   AND section_key = 'portfolio';
-- COMMIT;

-- 5.2 Add a new item to a division page
-- INSERT INTO cms_items (
--     page_slug, section_type, title, description,
--     image_url, link_url, link_label, link_target, sort_order, is_active
-- ) VALUES (
--     'electronic-media', 'portfolio', 'New Campaign Title', 'Short campaign description.',
--     'images/sample.jpg', 'https://example.com', 'View Details', '_blank', 5, 1
-- );
-- COMMIT;

-- 5.3 Soft-hide an item instead of deleting it
-- UPDATE cms_items
-- SET is_active = 0, updated_at = CURRENT_TIMESTAMP
-- WHERE item_id = 12;
-- COMMIT;

-- 5.4 Permanently delete a specific item
-- DELETE FROM cms_items
-- WHERE item_id = 12;
-- COMMIT;

-- 5.5 Update a division's contact intercom / email
-- UPDATE cms_contacts
-- SET intercom_phone = '60198',
--     primary_email  = 'electronicmedia.ccd@nlcindia.in'
-- WHERE page_slug = 'electronic-media';
-- COMMIT;


-- ============================================================================
-- 6. DATA QUALITY & INTEGRITY CHECKS
-- ============================================================================

-- 6.1 Find items with missing image URLs in visual sections
SELECT item_id, page_slug, section_type, title
FROM cms_items
WHERE section_type IN ('portfolio', 'service', 'publication')
  AND (image_url IS NULL OR TRIM(image_url) = '')
ORDER BY page_slug, section_type;

-- 6.2 Find navigation links pointing to external URLs
SELECT category, title, url, target
FROM nav_items
WHERE url LIKE 'http://%' OR url LIKE 'https://%'
ORDER BY category, display_order;

-- 6.3 Check for duplicate titles inside the same page & section
SELECT page_slug, section_type, title, COUNT(*) AS duplicate_count
FROM cms_items
GROUP BY page_slug, section_type, title
HAVING COUNT(*) > 1;
