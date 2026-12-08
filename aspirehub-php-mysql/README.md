# AspireHub (HTML, CSS, JavaScript, Bootstrap 5, PHP & MySQL Edition)

This standalone folder contains a complete **PHP 8 + MySQL (PDO) + Bootstrap 5 + Vanilla JS** edition of AspireHub with the same design palette, navigation, interactive toolkit, and full seed dataset (18 scholarships, 11 freelancing playbooks, 20 AI tools, 13 free resources, and 6 blog articles).

## Architecture Overview
- **Relational MySQL Database (`database.sql`)**: Normalized `categories`, `scholarships`, `scholarship_categories` (many-to-many), `freelancing_guides`, `ai_tools`, `free_resources`, `blog_posts`, `contact_messages`, and `newsletter_subscribers`.
- **PHP Pages & APIs**: Server-rendered PHP pages (`index.php`, `scholarships.php`, `scholarship-detail.php`, `freelancing.php`, `freelancing-detail.php`, `ai-tools.php`, `ai-tools-compare.php`, `ai-tool-detail.php`, `resources.php`, `resource-detail.php`, `toolkit.php`, `blog.php`, `blog-detail.php`, `about.php`, `contact.php`, `privacy-policy.php`, `disclaimer.php`) plus JSON APIs (`api/search.php`, `api/newsletter.php`, `api/filter.php`).
- **Frontend UI**: Bootstrap 5.3 + custom AspireHub CSS (`assets/css/style.css`) + Vanilla JS (`assets/js/app.js`, `assets/js/toolkit.js`) supporting Dark/Light mode, `Ctrl+K` live MySQL search, `localStorage` bookmarks drawer, and all 4 interactive Toolkit calculators.

---

## 1. Run Locally on XAMPP (Windows / macOS / Linux)
1. Copy the `aspirehub-php-mysql` folder into `xampp/htdocs/aspirehub-php-mysql`.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open **http://localhost/phpmyadmin**, click **New**, create database **`aspirehub_db`** (collation `utf8mb4_unicode_ci`).
4. Select `aspirehub_db` -> **Import** -> choose `aspirehub-php-mysql/database.sql` -> click **Go**.
5. Default `config/db.php` settings (`127.0.0.1`, `aspirehub_db`, user `root`, empty password) already match XAMPP!
6. Visit **http://localhost/aspirehub-php-mysql/** in your browser.

---

## 2. Host Free Online on InfinityFree
1. Sign up at **https://infinityfree.com** and create a hosting account.
2. In your **Control Panel -> MySQL Databases**, create a database (e.g. `if0_123456_aspirehub`) and note your **MySQL Hostname** (`sqlXXX.infinityfree.com`), **Username**, **Password**, and **Database Name**.
3. Open **phpMyAdmin** for that database -> **Import** -> upload `database.sql` -> click **Go**.
4. Open **Online File Manager** (or FTP) -> go inside `htdocs/` -> upload all contents of `aspirehub-php-mysql/` into `htdocs/`.
5. Edit `htdocs/config/db.php` and replace `$dbHost`, `$dbName`, `$dbUser`, `$dbPass` with your InfinityFree MySQL credentials.
6. Visit your InfinityFree domain—your PHP + MySQL AspireHub website is live!
