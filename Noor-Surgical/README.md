# Noor Surgical Clinic: WordPress theme

| Path | What it is |
|---|---|
| `noor-surgical-clinic/` | Theme source (copied from `D:\Noor-Surgical-Clinic`, 2 Dec 2026) |
| `noor-surgical-clinic.zip` | Installable theme: Appearance > Themes > Add New > Upload Theme |
| `preview/` | Static snapshot of the theme running on WordPress 6.8.3, for viewing on GitHub Pages |

Install steps and notes are in `noor-surgical-clinic/README.md`.

## Test results (2 Dec 2026)

Tested on WordPress 6.8.3, PHP 8.3, `WP_DEBUG` on, SQLite database.

- All PHP files pass `php -l`.
- Theme activates and creates Home, About, Services, Blog and Contact Us pages; Home becomes the front page and Blog the posts page.
- Home, About, Services, Blog, Contact Us, single post, category, search and 404 load with status 200/404 as expected and no PHP warnings or notices.
- All homepage images, CSS and JS load (no 404s).
- No horizontal scrolling at 1440 px or 390 px wide. Mobile menu opens and sets `aria-expanded`.
- Admin: Themes, Customizer, Posts and Reading settings load without errors.
- Contact form: an invalid email is rejected (`?form=invalid`). A valid enquiry could not be sent in the test environment because it has no mail server (`?form=error`). Test it again on the real host after setting up SMTP.

## Preview limits

The preview is static HTML. The contact form, search and blog posting work only on the real WordPress site.
