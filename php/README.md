# MediOrtho Link — PHP version (cPanel)

Plain PHP 8.1+ site with its own admin panel. No Node, no build step, no Nucleus.

## Deploy to cPanel

1. **Create a database** — cPanel → *MySQL® Databases*: create a database and a user, add the user to the database with *ALL PRIVILEGES*.
2. **Upload** everything inside this `php/` folder into `public_html/` (File Manager → Upload a zip → Extract, or FTP).
   Make sure hidden files (`.htaccess`) are uploaded too.
3. **Configure** — copy `includes/config.sample.php` to `includes/config.php` and fill in the database name, user and password.
   Set `setup_key` to a long random string.
4. **PHP version** — cPanel → *MultiPHP Manager*: choose PHP 8.1 or newer (needs `pdo_mysql`, which is on by default).
5. **Create the admin** — open `https://yourdomain.com/admin`. You are sent to the one-time setup page; enter the setup key and pick a username/password.
   Tables and starter content (products, FAQs, blog post, contact details) are created automatically on the first visit.
6. **Permissions** — `uploads/` must be writable by PHP (755 is normal on cPanel).
7. Turn on HTTPS: uncomment the "Force HTTPS" lines in `.htaccess` once SSL is active.

No MySQL? Leave out `includes/config.php` (or set `'driver' => 'sqlite'`) and data is kept in `data/site.sqlite`.

Installed in a subfolder (e.g. `public_html/site`)? Set `RewriteBase /site/` and `ErrorDocument 404 /site/404.php` in `.htaccess`.

## Admin panel — `/admin`

| Section | What it does |
|---|---|
| Dashboard | New inquiry count, latest inquiries, quick links |
| Inquiries | Every form submission (home, contact, appointment). Change status (New/Contacted/Quoted/Closed/Spam), add notes, search, export CSV |
| Products | Catalog + product pages. Category/subcategory drive the Products mega-menu and catalog filters. Image upload |
| Blog Posts | Blog list + post pages (content is HTML) |
| Testimonials / Leadership / FAQs | Home testimonials marquee, About "Meet the Team", home FAQ accordion |
| Site Settings | Address, phones, emails, business hours, WhatsApp number/message |
| Account | Change password, add/remove admins |

Security: bcrypt passwords, CSRF tokens on every form, login throttling, session timeout, uploads restricted to real images and never executed, `includes/` and `data/` blocked from the web.

## URL map (same as the Next.js site)

`/`, `/about`, `/services`, `/services/<slug>`, `/blogs`, `/blogs/<slug>`, `/contact`, `/appointment`, `POST /api/inquiries`.

## Run locally

```bash
cd php
php -S localhost:8000 router.php
```
`router.php` mimics `.htaccess` for the built-in server only.

## Layout

```
index.php about.php services.php product.php blogs.php blog.php contact.php appointment.php 404.php
api/inquiries.php        form endpoint (JSON or plain form post)
admin/                   admin panel
includes/                config, DB + auto-migration, data access, header/footer, shared sections
assets/css/site.css      all styles (converted from the Next.js CSS modules: class = <prefix>-<name>)
assets/js/site.js        menu, carousel, FAQ, reveal animation, AJAX forms
images/ uploads/ data/
```
