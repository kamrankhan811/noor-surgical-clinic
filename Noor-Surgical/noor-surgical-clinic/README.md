# Noor Surgical Clinic — WordPress Theme 1.0.0

Custom responsive WordPress theme using the officially provided Noor Surgical Clinic logo and an approved homepage mockup as its design reference. Navy / royal blue / orange accents.

## Install

1. In WordPress admin, open **Appearance → Themes → Add New → Upload Theme**.
2. Choose **noor-surgical-clinic.zip**, click **Install Now**, then **Activate**.
3. The theme creates **Home, About, Services, Blog, Contact Us** pages if they do not already exist. It does *not* overwrite existing pages. On a fresh default site it also sets Home as the front page and Blog as the posts page. If your site already has front-page configuration, use **Settings → Reading** to select Home and Blog manually.
4. Under **Appearance → Customize → Clinic details & homepage**, verify phone, email, address, Facebook, hours, hero headline and appointment link. You can replace the hero and About photos using the media controls.
5. If you want a custom navigation, set it in **Appearance → Menus** (or the Site Customizer's Menus settings) and assign it to **Primary navigation**. Otherwise the requested five-link menu is shown automatically.
6. Publish news and articles using **Posts → Add New**; the latest 3 posts automatically appear on the homepage.
7. Configure a reliable WordPress email delivery method (e.g., SMTP through your own host) and send a test enquiry through Contact Us. Delivery depends on the host mail configuration.
8. Check **Settings → Permalinks → Post name** and save permalinks. Enable caching and HTTPS on your host, and optimize any photos uploaded later.

## Important: illustrative visuals and claims

The theme bundles *illustrative crops from the AI-generated homepage concept*, including a conceptual exterior and generic clinical scenes. They are **not verified photos of Noor Surgical Clinic, its actual building, doctors, or equipment**. Replace the hero image and About / clinic photo using the Customizer and replace service illustrations in `assets/images/` with approved, licensed photos before launching publicly. The supplied official logo is included as `assets/images/noor-official-logo.png`; an optimally cropped version of the exact logo appears in the navigation by default.

The site does not claim any unverified accreditations, success rates, 24/7 availability, testimonials, service turnaround times or doctors. Confirm the listed services, local contact details, hours and medical copy with clinic administration before launch.

## Features

- Lightweight PHP + vanilla CSS + minimal vanilla JavaScript; no external JS/CSS libraries, no page builder required
- Responsive navigation and templates for desktop, tablet and phone
- WordPress posts, featured images, menus, custom logo and accessible skip-navigation
- Customizer options for business contact information and two homepage images
- Dedicated Services, About and Contact pages; fully dynamic blog page and single posts
- Simple CSRF-protected enquiry form sent by `wp_mail` to configured clinic email; honeypot field included (additional server-side anti-spam recommended for high-volume deployments)
- Semantic HTML, lazy-loaded below-the-fold images, local image assets and `prefers-reduced-motion`
- Static services are editable within `functions.php` → `nsc_services()` in this initial version. Blog and clinic contact details are editable in the WordPress admin.

## Notes

This ZIP is a ready-to-install theme, **not a deployed/hosted website**. Final launch needs WordPress hosting, administrator access, verified clinic text and real photo assets. Images of humans/facilities from the mockup are placeholders.

Contact details currently in theme: `03009685966`, `noorsurgicalclinic@gmail.com`, Near Boys Degree College, Multan Road, Lodhran; Facebook `https://www.facebook.com/nsclodhran`. Verify before publication.
