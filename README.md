# TCI GROUP website

## Requirements

- PHP 7.4 or newer.
- Apache with `mod_rewrite` and permission to use the included `.htaccess`, or PHP's built-in development server.
- Configure the official HTTPS origin in the `TCI_BASE_URL` environment variable before production deployment.

## Run locally

From the project root:

```sh
php -S 127.0.0.1:8000 -t . local-router.php
```

Open `http://127.0.0.1:8000/`. The root redirects to French; language-specific pages use `/fr/`, `/en/` and `/de/`.

For local work, `TCI_BASE_URL` can remain unset; canonical and hreflang metadata are withheld. The root `sitemap.xml` and `robots.txt` are static files containing the public origin `https://www.tcigroup.lu`.

For Apache, configure the project root as the document root, enable `mod_rewrite` and `.htaccess` overrides, and set `TCI_BASE_URL` in the hosting environment (for example, `https://<official-domain>`). The root `.htaccess` blocks direct web access to the application code and project files. The host must provide HTTPS.

## Project structure

- `index.php`, `.htaccess` and `local-router.php`: root web entry point and routing.
- `robots.txt` and `sitemap.xml`: static crawler rules and localized public URLs for `https://www.tcigroup.lu`.
- `assets/`: public CSS, JavaScript, images, icons and other static assets.
- `app/config/routes.php`: localized URL-to-page mappings.
- `app/form-submission.php`, `app/mail.php` and `app/config/mail.php`: validated form handling and SMTP email configuration.
- `composer.json` and `composer.lock`: PHPMailer dependency used for authenticated SMTP delivery.
- `app/i18n/`: matching French, English and German dictionaries.
- `app/views/layouts/` and `app/views/components/`: shared layout, navigation, footer and form components.
- `app/views/pages/`: page views and the reusable service detail view.
- `app/data/job-offers.php`: manually maintained, validated job listings; empty means no vacancies are published.
- `assets/images/`: locally served, optimized WebP photographs and the supplied TCI GROUP wordmark and symbol.
- `assets/icons/`: Bootstrap Icons license notice, generated TCI GROUP favicon files and the web app manifest; the few interface icons are inline SVGs, so no remote icon font is required.
- Localized privacy and legal-notice pages are routed like the other pages; their company and hosting details are explicitly marked for confirmation.

Run `composer install` to install the mail delivery dependency before using the contact or application forms.

The contact forms and job application form send validated submissions to `contact@tci-group.lu` through SMTP. SMTP settings can be set as server environment variables or in the root `.env` file. Never commit `.env` or share its credentials:

- `TCI_SMTP_HOST` (defaults to `mail98.lwspanel.com`)
- `TCI_SMTP_PORT` (`465` for SSL, or `587` for STARTTLS; defaults to `465`)
- `TCI_SMTP_ENCRYPTION` (`ssl` or `tls`; defaults based on the port)
- `TCI_SMTP_USERNAME` and `TCI_SMTP_PASSWORD` (required mailbox credentials)
- `TCI_SMTP_FROM` (optional; defaults to the SMTP username and must be an authorized sender)

The job application form collects a name, email, phone number, nationality, country of residence, desired position and years of experience. Address, highest qualification and spoken languages are optional. A PDF CV (5 MB maximum) and the required privacy acknowledgments are also collected. No other documents are requested at initial application. The CV is emailed and is not permanently saved by the website. Set PHP's `upload_max_filesize` to at least 5 MB and `post_max_size` to at least 8 MB. No job offers are currently published, so applicants select the position they seek; published vacancies can prefill it.

Add a page by adding its localized routes, page view and matching translation keys to all three dictionaries. Keep user-facing text in the dictionaries.

Job listings must be real and approved before being added to `app/data/job-offers.php`. Each displayed field must have a value in all three languages.

## Before official launch

- Confirm the legal entity, registered address, registration/VAT details, publication director, official contact methods and hosting provider; complete the legal notice and privacy information.
- Review server-log retention and the privacy notice with the selected host. No analytics, marketing cookies, external fonts or third-party image requests are included in this version, so no cookie-consent interface is currently enabled.
- Set `TCI_BASE_URL` to the final HTTPS origin. This enables absolute canonical/hreflang metadata and structured data. Update `sitemap.xml` and the `Sitemap` directive in `robots.txt` if the public domain changes.
- Finalize and review the legal notice and privacy information before launch. These draft pages carry `noindex,follow` and are excluded from the sitemap until their official details are confirmed.
- Confirm Apache/PHP hosting serves `.webmanifest` as `application/manifest+json`; the included `.htaccess` declares this MIME type, and the PHP development router serves the manifest directly.
- Configure and verify the SMTP mailbox credentials and authorized sender address in the production environment; do not put credentials in the repository.
- PHP linting and route/browser checks were previously completed with a temporary PHP 8.6 runtime. PHP 7.4 was not available for a separate runtime compatibility test; verify against the exact PHP version selected for hosting.
- Before launch, repeat the checks on the production-like host, configure the official HTTPS origin, and complete the legal and contact details above.

## Suggested next phase

Before collecting real applications, confirm the legal entity, data controller, hosting, retention and deletion periods for email and CVs. Keep the current email-based workflow unless a database or candidate portal is deliberately scoped, with privacy and access-control requirements defined before implementation.
