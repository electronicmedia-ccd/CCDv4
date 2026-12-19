<?php
// db.php - Unified Hybrid Database Layer (Oracle OCI8 + Automatic Local SQLite)
// -----------------------------------------------------------------------------
// DB_MODE options:
//   'auto'   -> Uses Oracle ONLY if real credentials are set AND Oracle port
//               responds within 0.25s. Otherwise instantly uses nlc_portal.db
//               (SQLite) so the portal works right away in VS Code with zero
//               ORA-12541 errors!
//   'sqlite' -> Always uses local nlc_portal.db (SQLite).
//   'oracle' -> Always requires a running Oracle Database Server.
// -----------------------------------------------------------------------------
define('DB_MODE', 'auto');

// Update these ONLY when connecting to a running Oracle Database server (e.g., localhost:1521/XEPDB1)
// Note: admin login table USERS uses column PASSWORD_HASH (not PASSWORD).
define('ORA_USER', getenv('ORA_USER') ?: 'your_oracle_username');
define('ORA_PASS', getenv('ORA_PASS') ?: 'your_oracle_password');
define('ORA_CONN', getenv('ORA_CONN') ?: 'localhost:1521/XEPDB1');

// Local SQLite database file (same folder as db.php)
define('SQLITE_FILE', __DIR__ . '/nlc_portal.db');

function _parseOracleHostPort(string $connStr): array {
    $host = '127.0.0.1';
    $port = 1521;
    if (preg_match('/^\[?([^\/\]:]+)\]?(?::(\d+))?(?:\/.*)?$/', trim($connStr), $m)) {
        $host = $m[1];
        if (!empty($m[2])) {
            $port = (int)$m[2];
        }
    }
    return [$host, $port];
}

function _isOraclePortOpen(string $connStr, float $timeout = 0.25): bool {
    [$host, $port] = _parseOracleHostPort($connStr);
    $errno = 0;
    $errstr = '';
    $fp = @fsockopen($host, $port, $errno, $errstr, $timeout);
    if ($fp) {
        fclose($fp);
        return true;
    }
    return false;
}

function getDbMode(): string {
    static $mode = null;
    if ($mode !== null) {
        return $mode;
    }
    if (DB_MODE === 'sqlite') {
        $mode = 'sqlite';
        return $mode;
    }
    if (DB_MODE === 'oracle') {
        $mode = 'oracle';
        return $mode;
    }
    $hasCreds = (ORA_USER !== '' && ORA_USER !== 'your_oracle_username');
    if ($hasCreds && function_exists('oci_connect') && _isOraclePortOpen(ORA_CONN)) {
        $conn = @oci_connect(ORA_USER, ORA_PASS, ORA_CONN, 'AL32UTF8');
        if ($conn) {
            $GLOBALS['__nlc_ora_conn'] = $conn;
            $mode = 'oracle';
            return $mode;
        }
        $e = oci_error();
        $GLOBALS['__nlc_ora_fallback_error'] = $e['message'] ?? 'Unable to authenticate with Oracle.';
    }
    $mode = 'sqlite';
    return $mode;
}

function getOracleFallbackError(): string {
    return (string)($GLOBALS['__nlc_ora_fallback_error'] ?? '');
}

function getOracleConnection() {
    if (isset($GLOBALS['__nlc_ora_conn'])) {
        return $GLOBALS['__nlc_ora_conn'];
    }
    if (!function_exists('oci_connect')) {
        die("PHP OCI8 extension is not enabled. Set DB_MODE to 'sqlite' in db.php for local testing, or enable extension=oci8_19 in php.ini.");
    }
    $conn = @oci_connect(ORA_USER, ORA_PASS, ORA_CONN, 'AL32UTF8');
    if (!$conn) {
        $e = oci_error();
        $msg = $e['message'] ?? 'Unknown error';
        $hint = '';
        if (strpos($msg, 'ORA-01017') !== false) {
            $hint = '<br><small>Hint: Check ORA_USER and ORA_PASS in db.php (for example, your schema user such as nlcil_user on localhost:1521/XEPDB1).</small>';
        } elseif (strpos($msg, 'ORA-12541') !== false) {
            $hint = '<br><small>Hint: Oracle listener is not reachable at ORA_CONN (' . htmlspecialchars(ORA_CONN, ENT_QUOTES, 'UTF-8') . '). Start Oracle listener (lsnrctl start) or set DB_MODE to <code>sqlite</code> in db.php.</small>';
        } elseif (strpos($msg, 'ORA-12514') !== false) {
            $hint = '<br><small>Hint: Service name in ORA_CONN (' . htmlspecialchars(ORA_CONN, ENT_QUOTES, 'UTF-8') . ') was not found. Check lsnrctl status for the exact service name (e.g., XEPDB1 or FREEPDB1).</small>';
        }
        die("Oracle Database Connection Error: " . htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') . $hint);
    }
    $GLOBALS['__nlc_ora_conn'] = $conn;
    return $conn;
}

function getSqliteConnection(): PDO {
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }
    if (!extension_loaded('pdo_sqlite')) {
        die("PHP pdo_sqlite extension is not enabled. Uncomment extension=pdo_sqlite in php.ini.");
    }
    try {
        $pdo = new PDO('sqlite:' . SQLITE_FILE);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $pdo->exec('PRAGMA busy_timeout = 5000;');
        $pdo->exec('PRAGMA secure_delete = ON;'); // Zeroes overwritten/deleted text, links & paths immediately
        _ensureSqliteSchemaAndSeed($pdo);
        return $pdo;
    } catch (PDOException $e) {
        die("Local SQLite Connection Error: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
    }
}

function _sqliteHasColumn(PDO $pdo, string $table, string $column): bool {
    $stmt = $pdo->query("PRAGMA table_info($table)");
    foreach ($stmt->fetchAll() as $col) {
        if (strcasecmp($col['name'], $column) === 0) {
            return true;
        }
    }
    return false;
}

function _sqliteAddColumnIfMissing(PDO $pdo, string $table, string $column, string $definition): void {
    if (!_sqliteHasColumn($pdo, $table, $column)) {
        $pdo->exec("ALTER TABLE $table ADD COLUMN $column $definition");
    }
}

function _ensureSqliteSchemaAndSeed(PDO $pdo): void {
    // 1. Ensure all tables exist (Home + Divisions v2)
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            username TEXT NOT NULL UNIQUE,
            password_hash TEXT NOT NULL,
            full_name TEXT NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS site_settings (
            setting_key TEXT PRIMARY KEY,
            setting_value TEXT NOT NULL
        );

        CREATE TABLE IF NOT EXISTS nav_items (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            category TEXT NOT NULL,
            title TEXT NOT NULL,
            url TEXT NOT NULL,
            target TEXT DEFAULT '_self',
            display_order INTEGER DEFAULT 0
        );

        CREATE TABLE IF NOT EXISTS portrait_slides (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT NOT NULL,
            image_path TEXT NOT NULL,
            display_order INTEGER DEFAULT 0,
            is_active INTEGER DEFAULT 1
        );

        CREATE TABLE IF NOT EXISTS hero_slides (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT DEFAULT '',
            caption TEXT DEFAULT '',
            image_path TEXT NOT NULL,
            display_order INTEGER DEFAULT 0,
            is_active INTEGER DEFAULT 1
        );

        CREATE TABLE IF NOT EXISTS activities (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT NOT NULL,
            description TEXT NOT NULL,
            display_order INTEGER DEFAULT 0,
            is_active INTEGER DEFAULT 1
        );

        CREATE TABLE IF NOT EXISTS cms_pages (
            page_slug TEXT PRIMARY KEY,
            page_title TEXT NOT NULL,
            hero_title TEXT NOT NULL,
            hero_subtitle TEXT DEFAULT '',
            hero_bg_image TEXT DEFAULT '',
            about_heading TEXT DEFAULT '',
            about_subtitle TEXT DEFAULT '',
            about_content TEXT DEFAULT '',
            about_image TEXT DEFAULT '',
            about_image_alt TEXT DEFAULT '',
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS cms_sections (
            section_id INTEGER PRIMARY KEY AUTOINCREMENT,
            page_slug TEXT NOT NULL,
            section_key TEXT NOT NULL,
            label TEXT NOT NULL,
            kicker TEXT DEFAULT '',
            heading TEXT DEFAULT '',
            subheading TEXT DEFAULT '',
            extra_text TEXT DEFAULT '',
            is_visible INTEGER DEFAULT 1,
            sort_order INTEGER DEFAULT 1,
            UNIQUE(page_slug, section_key)
        );

        CREATE TABLE IF NOT EXISTS cms_items (
            item_id INTEGER PRIMARY KEY AUTOINCREMENT,
            page_slug TEXT NOT NULL,
            section_type TEXT NOT NULL,
            category_tag TEXT DEFAULT '',
            icon_class TEXT DEFAULT '',
            title TEXT NOT NULL,
            subtitle TEXT DEFAULT '',
            description TEXT DEFAULT '',
            bullet_items TEXT DEFAULT '',
            tags_json TEXT DEFAULT '',
            image_url TEXT DEFAULT '',
            image_alt TEXT DEFAULT '',
            link_url TEXT DEFAULT '',
            link_label TEXT DEFAULT '',
            link_icon TEXT DEFAULT '',
            link_target TEXT DEFAULT '_self',
            sort_order INTEGER DEFAULT 1,
            is_active INTEGER DEFAULT 1,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );

        CREATE INDEX IF NOT EXISTS idx_cms_items_page_sec ON cms_items(page_slug, section_type);

        CREATE TABLE IF NOT EXISTS cms_contacts (
            page_slug TEXT PRIMARY KEY,
            location_heading TEXT DEFAULT 'Location',
            location_text TEXT DEFAULT '',
            show_location INTEGER DEFAULT 1,
            email_heading TEXT DEFAULT 'Email',
            primary_email TEXT DEFAULT '',
            primary_email_href TEXT DEFAULT '',
            cc_label TEXT DEFAULT 'Copy to:',
            cc_email TEXT DEFAULT '',
            show_email INTEGER DEFAULT 1,
            phone_heading TEXT DEFAULT 'Phone',
            bsnl_label TEXT DEFAULT 'BSNL Number:',
            bsnl_phone TEXT DEFAULT '',
            intercom_label TEXT DEFAULT 'NLCIL Intercom:',
            intercom_phone TEXT DEFAULT '',
            show_phone INTEGER DEFAULT 1
        );
    ");

    // 2. Safely migrate older nlc_portal.db schemas (adds missing columns, never touches Home data)
    _sqliteAddColumnIfMissing($pdo, 'hero_slides', 'caption', "TEXT DEFAULT ''");
    foreach (['portrait_slides', 'hero_slides', 'activities'] as $tbl) {
        _sqliteAddColumnIfMissing($pdo, $tbl, 'is_active', "INTEGER DEFAULT 1");
    }

    _sqliteAddColumnIfMissing($pdo, 'cms_pages', 'hero_bg_image', "TEXT DEFAULT ''");
    _sqliteAddColumnIfMissing($pdo, 'cms_pages', 'about_subtitle', "TEXT DEFAULT ''");
    _sqliteAddColumnIfMissing($pdo, 'cms_pages', 'about_image_alt', "TEXT DEFAULT ''");

    foreach ([
        'icon_class'   => "TEXT DEFAULT ''",
        'bullet_items' => "TEXT DEFAULT ''",
        'tags_json'    => "TEXT DEFAULT ''",
        'image_alt'    => "TEXT DEFAULT ''",
        'link_icon'    => "TEXT DEFAULT ''",
        'link_target'  => "TEXT DEFAULT '_self'",
    ] as $col => $def) {
        _sqliteAddColumnIfMissing($pdo, 'cms_items', $col, $def);
    }

    foreach ([
        'location_heading'   => "TEXT DEFAULT 'Location'",
        'show_location'      => "INTEGER DEFAULT 1",
        'email_heading'      => "TEXT DEFAULT 'Email'",
        'primary_email_href' => "TEXT DEFAULT ''",
        'cc_label'           => "TEXT DEFAULT 'Copy to:'",
        'show_email'         => "INTEGER DEFAULT 1",
        'phone_heading'      => "TEXT DEFAULT 'Phone'",
        'bsnl_label'         => "TEXT DEFAULT 'BSNL Number:'",
        'intercom_label'     => "TEXT DEFAULT 'NLCIL Intercom:'",
        'show_phone'         => "INTEGER DEFAULT 1",
    ] as $col => $def) {
        _sqliteAddColumnIfMissing($pdo, 'cms_contacts', $col, $def);
    }

    // 3. Seed default admin ONLY if users table is empty (keeps existing password!)
    if ((int)$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn() === 0) {
        $stmt = $pdo->prepare("INSERT INTO users (username, password_hash, full_name) VALUES (?, ?, ?)");
        $stmt->execute(['admin', password_hash('Password@123', PASSWORD_DEFAULT), 'System Administrator']);
    }

    // 4. Seed Home page defaults ONLY if empty
    if ((int)$pdo->query("SELECT COUNT(*) FROM site_settings")->fetchColumn() === 0) {
        $defaults = [
            'org_name' => 'NLC India Limited',
            'org_subtitle' => "('Navratna' - Government of India Enterprise)",
            'org_dept' => 'CORPORATE COMMUNICATIONS DEPARTMENT',
            'logo_img' => 'images/logo.png',
            'teledir_link' => 'https://docs.google.com/document/d/1b1aPCvhGs6FUdbkSNvD3pyn2vra5cnSY/preview',
            'about_heading' => 'About Corporate Communications',
            'about_mascot' => 'images/Lion_Mascot.png',
            'about_text' => 'The Corporate Communications Department manages internal and external communication activities of NLC India Limited. It handles media relations, public relations, corporate branding, and communication with stakeholders and the public.',
            'contact_bsnl' => '04142 - 252257',
            'contact_intercom' => '60278',
            'contact_email' => 'ccd@nlcindia.in',
            'contact_address' => 'Corporate Communications Department, NLC India Limited, Museum Road, Block-2, Neyveli Township, Neyveli, Cuddalore Dt., Tamil Nadu - 607801',
            'contact_map_url' => 'https://maps.app.goo.gl/rkcXg87iD3Fo8mxA7',
            'footer_social_fb' => 'https://www.facebook.com/nlcindialtd/',
            'footer_social_li' => 'https://in.linkedin.com/in/nlc-india-limited-nlcil-148a53210?trk=public_post_feed-actor-name',
            'footer_social_ig' => 'https://www.instagram.com/nlcindialtd',
            'footer_social_yt' => 'https://www.youtube.com/@NLCIndiaLimited',
            'footer_social_x' => 'https://x.com/nlcindialimited',
            'footer_social_th' => 'https://www.threads.com/@nlcindialtd',
            'footer_social_wa' => 'https://whatsapp.com/channel/0029Vb6TTz0FCCobtT1YD617',
            'footer_copyright' => '© 2026 NLCIL Corporate Communications Department'
        ];
        $st = $pdo->prepare("INSERT OR IGNORE INTO site_settings (setting_key, setting_value) VALUES (?, ?)");
        foreach ($defaults as $k => $v) {
            $st->execute([$k, $v]);
        }
    }

    if ((int)$pdo->query("SELECT COUNT(*) FROM portrait_slides")->fetchColumn() === 0) {
        $st = $pdo->prepare("INSERT INTO portrait_slides (title, image_path, display_order) VALUES (?, ?, ?)");
        foreach ([['CMD', 'images/cmd.png', 1], ['Director HR', 'images/dhr.png', 2], ['General Manager', 'images/gm.png', 3]] as $r) {
            $st->execute($r);
        }
    }

    if ((int)$pdo->query("SELECT COUNT(*) FROM hero_slides")->fetchColumn() === 0) {
        $st = $pdo->prepare("INSERT INTO hero_slides (title, caption, image_path, display_order) VALUES (?, ?, ?, ?)");
        foreach ([
            ['NLC Event 1', '', 'images/ccd.jpg', 1],
            ['NLC Event 2', '', 'images/nh.jpg', 2],
            ['NLC Event 3', '', 'images/ghb25.jpg', 3],
            ['NLC Event 4', '', 'images/ghb13.jpg', 4],
            ['NLC Event 5', '', 'images/pcp.jpg', 5],
            ['NLC Event 6', '', 'images/pnm.jpg', 6]
        ] as $r) {
            $st->execute($r);
        }
    }

    if ((int)$pdo->query("SELECT COUNT(*) FROM activities")->fetchColumn() === 0) {
        $st = $pdo->prepare("INSERT INTO activities (title, description, display_order) VALUES (?, ?, ?)");
        foreach ([
            ['Brand Enhancement', "The Corporate Communications Department plays a vital role in strengthening brand visibility by strategically communicating the organization's values, achievements, and initiatives to internal and external stakeholders.", 1],
            ['Public Relations', 'Maintaining relationships with stakeholders and society.', 2],
            ['Media Excellence & Reputation Management', 'Shaping a strong public image through strategic press communication, media engagement, and building credibility.', 3],
            ['Corporate Events & Exhibitions', 'Organizing conferences and official programs.', 4]
        ] as $r) {
            $st->execute($r);
        }
    }

    if ((int)$pdo->query("SELECT COUNT(*) FROM nav_items")->fetchColumn() === 0) {
        $st = $pdo->prepare("INSERT INTO nav_items (category, title, url, target, display_order) VALUES (?, ?, ?, ?, ?)");
        foreach ([
            ['divisions', 'Advertisements & Sponsorships', 'advertisement.php', '_self', 1],
            ['divisions', 'Electronic Media', 'electronic-media.php', '_self', 2],
            ['divisions', 'Events & Exhibitions', 'events-exhibitions.php', '_self', 3],
            ['divisions', 'Guest Houses', 'guest-house.html', '_self', 4],
            ['divisions', 'Holiday Homes', 'http://hrapps.nlcindia.com/holidayhomes/index.cfm', '_blank', 5],
            ['divisions', 'Industrial Visits', 'industrial-visit.html', '_self', 6],
            ['divisions', 'Photography and Videography', 'photo-videography.php', '_self', 7],
            ['divisions', 'Print Media', 'print-media.php', '_self', 8],
            ['divisions', 'Tenders', 'tender-contracts.php', '_self', 9],
            ['quick_links', 'NLCIL SUBSIDIARIES LOGOS', 'logos.html', '_blank', 1],
            ['quick_links', 'NLCIL LOGO', 'images/logo.png', '_blank', 2],
            ['quick_links', 'NLCIL 70th YEAR LOGO', 'images/NLCIL_Special_logo 70 Years.png', '_blank', 3],
            ['quick_links', 'NLCIL NEYON MASCOT', 'images/Lion_Mascot.png', '_blank', 4],
            ['quick_links', 'NLCIL CORPORATE IDENTITY MANUAL', 'images/NLCIL-CorporateIdentity Manual.pdf', '_blank', 5],
            ['quick_links', 'NLCIL SOCIAL MEDIA QR', 'images/Social media QR.png', '_blank', 6],
            ['quick_links', 'NLCIL VISION MISSION', 'images/Vision Mission.jpeg', '_blank', 7],
            ['quick_links', 'NLCIL CORE VALUES', 'images/Core Values English.jpeg', '_blank', 8],
            ['quick_links', 'NLCIL THEME SONG', 'https://drive.google.com/file/d/1DWem-NMva3W9RwPB_Ec2r1c06kmfD0zs/view?pli=1', '_blank', 9],
            ['other_links', 'NLCIL Website', 'https://www.nlcindia.in/', '_blank', 1],
            ['other_links', 'TPS 1', 'http://172.16.128.53/', '_blank', 2],
            ['other_links', 'TPS I EXP', 'http://172.16.140.54/TPS1EXP/', '_blank', 3],
            ['other_links', 'TPS II', 'http://172.16.164.68/', '_blank', 4],
            ['other_links', 'TPS II EXP', 'http://172.16.170.234/', '_blank', 5],
            ['other_links', 'MINE 1 & 1A', 'http://172.16.92.52:8080/web/', '_blank', 6],
            ['other_links', 'MINE 2', 'http://172.18.6.154/', '_blank', 7],
            ['other_links', 'TA OFFICE', 'http://172.16.78.105:9090/ta/mainpage.asp', '_blank', 8],
            ['other_links', 'MM COMPLEX', 'http://172.16.104.51/', '_blank', 9],
            ['other_links', 'GENERAL HOSPITAL', 'http://172.16.120.39/hospital/', '_blank', 10],
            ['other_links', 'CSR', 'http://nlcintra.nlcindia.com/csr/csr.php', '_blank', 11],
            ['other_links', 'CORPORATE OFFICE', 'http://nlcintra.nlcindia.com/index.php?skip=cmdmsgrep', '_blank', 12],
            ['other_links', 'TOWNSHIP ADMINISTRATION', 'http://172.16.78.105:9090/ta/mainpage.asp', '_blank', 13],
            ['other_links', 'L&DC Library', 'http://ldc.nlcindia.com/tccoordination/libtd/DEFAULT.asp', '_blank', 14]
        ] as $r) {
            $st->execute($r);
        }
    } else {
        // Point the 6 converted division pages from .html -> .php automatically
        $up = $pdo->prepare("UPDATE nav_items SET url = ? WHERE category = 'divisions' AND url = ?");
        foreach (['advertisement', 'electronic-media', 'events-exhibitions', 'photo-videography', 'print-media', 'tender-contracts'] as $slug) {
            $up->execute([$slug . '.php', $slug . '.html']);
        }
    }

    // 5. Seed / upgrade the 6 Division Pages to full v2 fidelity whenever cms_sections is empty
    //    (Triggers on a fresh DB OR when upgrading from the older v1 zip!)
    if ((int)$pdo->query("SELECT COUNT(*) FROM cms_sections")->fetchColumn() === 0) {
        $seedFile = __DIR__ . '/includes/seed_data.php';
        if (file_exists($seedFile)) {
            $seed = require $seedFile;
            $pdo->beginTransaction();
            try {
                // Upsert pages with exact verbatim HTML content
                $pStmt = $pdo->prepare("
                    INSERT OR REPLACE INTO cms_pages
                    (page_slug, page_title, hero_title, hero_subtitle, hero_bg_image, about_heading, about_subtitle, about_content, about_image, about_image_alt)
                    VALUES (:page_slug, :page_title, :hero_title, :hero_subtitle, :hero_bg_image, :about_heading, :about_subtitle, :about_content, :about_image, :about_image_alt)
                ");
                foreach ($seed['pages'] as $p) {
                    $pStmt->execute([
                        ':page_slug'       => $p['page_slug'],
                        ':page_title'      => $p['page_title'],
                        ':hero_title'      => $p['hero_title'],
                        ':hero_subtitle'   => $p['hero_subtitle'],
                        ':hero_bg_image'   => $p['hero_bg_image'],
                        ':about_heading'   => $p['about_heading'],
                        ':about_subtitle'  => $p['about_subtitle'],
                        ':about_content'   => $p['about_content'],
                        ':about_image'     => $p['about_image'],
                        ':about_image_alt' => $p['about_image_alt'],
                    ]);
                }

                // Seed section headers & visibility flags
                $sStmt = $pdo->prepare("
                    INSERT OR IGNORE INTO cms_sections
                    (page_slug, section_key, label, kicker, heading, subheading, extra_text, is_visible, sort_order)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");
                foreach ($seed['sections'] as $s) {
                    $sStmt->execute($s);
                }

                // Replace old incomplete v1 cms_items with complete v2 seed items
                $pdo->exec("DELETE FROM cms_items");
                $iStmt = $pdo->prepare("
                    INSERT INTO cms_items
                    (page_slug, section_type, category_tag, icon_class, title, subtitle, description, bullet_items, tags_json, image_url, image_alt, link_url, link_label, link_icon, link_target, sort_order, is_active)
                    VALUES (:page_slug, :section_type, :category_tag, :icon_class, :title, :subtitle, :description, :bullet_items, :tags_json, :image_url, :image_alt, :link_url, :link_label, :link_icon, :link_target, :sort_order, :is_active)
                ");
                foreach ($seed['items'] as $it) {
                    $iStmt->execute([
                        ':page_slug'    => $it['page_slug'],
                        ':section_type' => $it['section_type'],
                        ':category_tag' => $it['category_tag'],
                        ':icon_class'   => $it['icon_class'],
                        ':title'        => $it['title'],
                        ':subtitle'     => $it['subtitle'],
                        ':description'  => $it['description'],
                        ':bullet_items' => $it['bullet_items'],
                        ':tags_json'    => $it['tags_json'],
                        ':image_url'    => $it['image_url'],
                        ':image_alt'    => $it['image_alt'],
                        ':link_url'     => $it['link_url'],
                        ':link_label'   => $it['link_label'],
                        ':link_icon'    => $it['link_icon'],
                        ':link_target'  => $it['link_target'],
                        ':sort_order'   => $it['sort_order'],
                        ':is_active'    => $it['is_active'],
                    ]);
                }

                // Upsert exact contacts for all 6 divisions
                $cStmt = $pdo->prepare("
                    INSERT OR REPLACE INTO cms_contacts
                    (page_slug, location_heading, location_text, show_location, email_heading, primary_email, primary_email_href, cc_label, cc_email, show_email, phone_heading, bsnl_label, bsnl_phone, intercom_label, intercom_phone, show_phone)
                    VALUES (:page_slug, :location_heading, :location_text, :show_location, :email_heading, :primary_email, :primary_email_href, :cc_label, :cc_email, :show_email, :phone_heading, :bsnl_label, :bsnl_phone, :intercom_label, :intercom_phone, :show_phone)
                ");
                foreach ($seed['contacts'] as $c) {
                    $cStmt->execute([
                        ':page_slug'          => $c['page_slug'],
                        ':location_heading'   => $c['location_heading'],
                        ':location_text'      => $c['location_text'],
                        ':show_location'      => $c['show_location'],
                        ':email_heading'      => $c['email_heading'],
                        ':primary_email'      => $c['primary_email'],
                        ':primary_email_href' => $c['primary_email_href'],
                        ':cc_label'           => $c['cc_label'],
                        ':cc_email'           => $c['cc_email'],
                        ':show_email'         => $c['show_email'],
                        ':phone_heading'      => $c['phone_heading'],
                        ':bsnl_label'         => $c['bsnl_label'],
                        ':bsnl_phone'         => $c['bsnl_phone'],
                        ':intercom_label'     => $c['intercom_label'],
                        ':intercom_phone'     => $c['intercom_phone'],
                        ':show_phone'         => $c['show_phone'],
                    ]);
                }

                $pdo->commit();
            } catch (Throwable $e) {
                $pdo->rollBack();
                throw $e;
            }
        }
    }
}

function _translateSqlForSqlite(string $sql): string {
    $sql = preg_replace('/\bFETCH\s+FIRST\s+(\d+)\s+ROWS?\s+ONLY\b/i', 'LIMIT $1', $sql);

    if (preg_match('/\bMERGE\s+INTO\s+site_settings\b/i', $sql)) {
        return 'INSERT OR REPLACE INTO site_settings (setting_key, setting_value) VALUES (:k, :v)';
    }

    if (preg_match('/\bMERGE\s+INTO\s+cms_contacts\b/i', $sql)) {
        return 'INSERT OR REPLACE INTO cms_contacts (page_slug, location_heading, location_text, show_location, email_heading, primary_email, primary_email_href, cc_label, cc_email, show_email, phone_heading, bsnl_label, bsnl_phone, intercom_label, intercom_phone, show_phone) VALUES (:s, :lh, :loc, :sl, :eh, :pe, :peh, :cl, :ce, :se, :ph, :bl, :bp, :il, :ip, :sp)';
    }

    if (preg_match('/\bMERGE\s+INTO\s+cms_sections\b/i', $sql)) {
        return 'INSERT INTO cms_sections (page_slug, section_key, label, kicker, heading, subheading, extra_text, is_visible, sort_order) VALUES (:s, :sk, :lbl, :k, :h, :sub, :ex, :vis, :so) ON CONFLICT(page_slug, section_key) DO UPDATE SET kicker=excluded.kicker, heading=excluded.heading, subheading=excluded.subheading, extra_text=excluded.extra_text, is_visible=excluded.is_visible';
    }

    return $sql;
}

function oraFetchAll(string $sql, array $params = []): array {
    if (getDbMode() === 'sqlite') {
        $pdo = getSqliteConnection();
        $stmt = $pdo->prepare(_translateSqlForSqlite($sql));
        $stmt->execute($params);
        $rows = [];
        foreach ($stmt->fetchAll() as $row) {
            $rows[] = array_change_key_case($row, CASE_LOWER);
        }
        return $rows;
    }

    $conn = getOracleConnection();
    $stid = oci_parse($conn, $sql);
    if (!$stid) {
        $e = oci_error($conn);
        die("Oracle Parse Error: " . htmlspecialchars($e['message'] ?? 'Unknown error', ENT_QUOTES, 'UTF-8'));
    }
    foreach ($params as $key => $val) {
        oci_bind_by_name($stid, $key, $params[$key]);
    }
    if (!oci_execute($stid)) {
        $e = oci_error($stid);
        $msg = $e['message'] ?? 'Unknown error';
        oci_free_statement($stid);
        $hint = (strpos($msg, 'ORA-00942') !== false)
            ? '<br><small>Hint: Run database.sql in the Oracle schema user configured in db.php (' . htmlspecialchars(ORA_USER, ENT_QUOTES, 'UTF-8') . ') before loading the portal.</small>'
            : '';
        die("Oracle Execute Error: " . htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') . $hint);
    }
    $rows = [];
    while ($row = oci_fetch_array($stid, OCI_ASSOC + OCI_RETURN_NULLS + OCI_RETURN_LOBS)) {
        $rows[] = array_change_key_case($row, CASE_LOWER);
    }
    oci_free_statement($stid);
    return $rows;
}

function oraFetchOne(string $sql, array $params = []): ?array {
    $rows = oraFetchAll($sql, $params);
    return $rows[0] ?? null;
}

function oraFetchPairs(string $sql, array $params = []): array {
    $rows = oraFetchAll($sql, $params);
    $pairs = [];
    foreach ($rows as $row) {
        $vals = array_values($row);
        if (count($vals) >= 2) {
            $pairs[$vals[0]] = $vals[1];
        }
    }
    return $pairs;
}

function oraExecute(string $sql, array $params = []): bool {
    if (getDbMode() === 'sqlite') {
        $pdo = getSqliteConnection();
        $stmt = $pdo->prepare(_translateSqlForSqlite($sql));
        return $stmt->execute($params);
    }

    $conn = getOracleConnection();
    $stid = oci_parse($conn, $sql);
    if (!$stid) {
        $e = oci_error($conn);
        die("Oracle Parse Error: " . htmlspecialchars($e['message'] ?? 'Unknown error', ENT_QUOTES, 'UTF-8'));
    }
    $tempLobs = [];
    foreach ($params as $key => $val) {
        if (is_string($val) && strlen($val) > 3500) {
            $lob = oci_new_descriptor($conn, OCI_D_LOB);
            if ($lob && $lob->writeTemporary($val, OCI_TEMP_CLOB)) {
                $tempLobs[] = $lob;
                oci_bind_by_name($stid, $key, $tempLobs[count($tempLobs) - 1], -1, OCI_B_CLOB);
                continue;
            }
        }
        oci_bind_by_name($stid, $key, $params[$key]);
    }
    $ok = oci_execute($stid, OCI_COMMIT_ON_SUCCESS);
    foreach ($tempLobs as $lob) {
        $lob->close();
        $lob->free();
    }
    if (!$ok) {
        $e = oci_error($stid);
        $msg = $e['message'] ?? 'Unknown error';
        oci_free_statement($stid);
        $hint = (strpos($msg, 'ORA-00942') !== false)
            ? '<br><small>Hint: Run database.sql in the Oracle schema user configured in db.php (' . htmlspecialchars(ORA_USER, ENT_QUOTES, 'UTF-8') . ').</small>'
            : '';
        die("Oracle Execute Error: " . htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') . $hint);
    }
    oci_free_statement($stid);
    return true;
}
