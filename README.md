# Digital Marketing Website (PHP) — Setup

**Stack:** HTML5, CSS3 (custom, no framework), vanilla JavaScript, Google Fonts, PHP 7.4+/8.x, PHPMailer (bundled), SMTP. No database.

## Deploy on cPanel
1. Upload everything to `public_html/` (or a subfolder — then set `BASE_PATH` in config.php, e.g. `/mysite`, and update the RewriteRule base if needed).
2. Edit **config.php**: site name, domain, phone, email, WhatsApp number, GA4 ID, Search Console code, and SMTP settings.
   - Gmail: enable 2-step verification, create an *App Password*, use smtp.gmail.com / 587 / tls.
   - Company SMTP: cPanel → Email Accounts → Connect Devices for host/port/user.
3. Update the domain in **robots.txt**. Sitemap is auto-generated at `/sitemap.xml`.
4. Uncomment the HTTPS redirect in **.htaccess** once SSL is active.
5. Test the contact form: you should get a lead email, and the visitor gets an acknowledgement.

## Structure
- `index.php` – front controller / router (clean URLs via .htaccess)
- `config.php` – all settings; `includes/data.php` – services, case studies, blog, FAQ content
- `includes/` – header, footer, shared components; `pages/` – one file per page (+ `service.php` template for all 8 services)
- `handlers/send-mail.php` – validation, CSRF, honeypot, rate limit, PHPMailer emails
- `assets/` – CSS and JS; `PHPMailer/` – bundled library (v6.9.3, LGPL)

## Adding content
- New service: add one entry to `$services` in `includes/data.php` (page, menu, footer and sitemap update automatically).
- New static page: add to `$static`, create `pages/<slug>.php`.

## Design
- All styling is in `assets/css/style.css` (colour tokens at the top: `--ink` navy, `--ac2` amber, `--ac` blue; dark mode follows the visitor's device).
- After changing CSS or JS, bump the `?v=2` in `includes/header.php` and `includes/footer.php` so browsers fetch the new file.
