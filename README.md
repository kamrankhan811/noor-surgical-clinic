# Noor Surgical Clinic website

WordPress theme and companion plugin for Noor Surgical Clinic.

| Folder / file | What it is |
|---|---|
| `noor-clinic/` | Theme source (design, templates, styles) |
| `noor-clinic-core/` | Plugin source (doctors, services, FAQs, clinic settings, appointment requests) |
| `dist/noor-clinic.zip` | Installable theme |
| `dist/noor-clinic-core.zip` | Installable plugin |

**Status:** code complete for the full sitemap. PHP syntax checked on PHP 8.3. **Not yet run on a live WordPress site**: work through the acceptance checklist below on staging before launch.

## 1. Requirements

- WordPress 6.4 or newer, PHP 7.4 or newer (8.1+ recommended), HTTPS.
- No page builder and no other plugin is required.

## 2. Install (staging first)

1. Install WordPress on the staging address. In **Settings > Reading** tick "Discourage search engines" so staging stays out of search results.
2. **Plugins > Add New > Upload Plugin**: upload `dist/noor-clinic-core.zip`, then activate.
3. **Appearance > Themes > Add New > Upload Theme**: upload `dist/noor-clinic.zip`, then activate.
4. **Clinic > Clinic Settings**: scroll down and press **Run first-time setup**. This creates the pages (Home, About, Appointments, Patient Information, Health Articles, Contact, Privacy Policy), sets the homepage, sets article addresses to `/health-articles/{slug}/` and builds the three menus. It is safe to run again.
5. Fill in **Clinic > Clinic Settings** (phone, address, hours, directions link). Empty fields are hidden from the public.
6. **Appearance > Customize > Noor Clinic**: hero photo, about text and photo, section switches, button colour. Upload the logo in **Site Identity** if you want the full logo image instead of the built-in mark and wordmark.
7. Add content: **Services**, **Doctors**, **FAQs**, **Posts** (health articles).
8. Write and publish the **Privacy Policy** page (created as a draft) with the clinic's approved wording.

## 3. Where each thing is edited

| To change | Go to |
|---|---|
| Phone, WhatsApp, address, landmark, hours, directions, map, social links | Clinic > Clinic Settings (one update reaches every page) |
| Hero heading, intro and photo; about text; which homepage sections show; appointment button colour | Appearance > Customize > Noor Clinic |
| Logo, site title, tagline (used as homepage meta description) | Appearance > Customize > Site Identity |
| Menus | Appearance > Menus |
| A doctor: name (title), biography (editor), photo (featured image), qualifications, location, schedule, services, specialty | Doctors |
| A service: name, description, short card text (excerpt), who can book, what to expect, doctors, specialty | Services |
| Questions and answers; tick "Show on the homepage" or pick a related service | FAQs |
| Health article, with "Reviewed by", review date and references | Posts |
| About, Patient Information, Contact intro, Privacy Policy text | Pages |

Doctors and services are linked both ways: tick services on a doctor, or doctors on a service. Either screen updates the same link.

Draft, preview and publish work as usual in WordPress. Unpublished doctors, services, FAQs and articles never appear on the public site.

### What visitors see when details are missing

- The public site hides empty items and empty sections (for example the health articles section until an article is published).
- Signed-in editors see amber "to be confirmed" markers and notes in those places, so staging doubles as the private preview.

## 4. Appointment requests

- The form is on the homepage card and on the Appointments page. Doctor and service pages link to it with that doctor or service preselected; the patient can change it.
- Fields: patient name (required), mobile (required, local or international format), doctor or service (optional, "Help me choose"), preferred day or time (optional), privacy tick box. No medical details, ID numbers or uploads.
- The server validates every submission. The success message appears only after the request is saved.
- Spam protection: hidden honeypot field, minimum time on page, and a limit of 8 requests per hour per connection. The same request sent twice within 10 minutes is saved once.
- Requests are stored in their own database table (`wp_noor_appointments`). They are not in the REST API, not in any URL, not in page caches and not emailed.
- A generic "new request" email goes to the address in Clinic Settings (or the site admin email). If email fails, the request is still in the queue.

### Reception queue

**Appointments** in the admin menu. Tabs: New, Contacted, Confirmed, Closed, All. For each request reception sets the status, adds a scheduling note and presses Save. Only administrators can delete a request. "Delete closed requests after (days)" in Clinic Settings removes old closed requests automatically; 0 keeps them.

### Roles

| Role | Can do |
|---|---|
| Clinic Editor | All site content plus Clinic Settings. Cannot see appointment requests. |
| Reception | Appointment queue only. Lands on the queue after login. |
| Administrator | Everything. |

Create users under **Users > Add New** and pick the role. Use strong passwords and turn on two-factor login for administrators if your hosting offers it.

## 5. SEO

- Each page has its own title and main heading. Readable addresses: `/services/{slug}/`, `/doctors/{slug}/`, `/health-articles/{slug}/`.
- WordPress core provides canonical tags and the XML sitemap at `/wp-sitemap.xml`.
- The plugin outputs a meta description, basic social-sharing tags and structured data (MedicalClinic, Physician, Article, BreadcrumbList) built only from details you have entered.
- **If you install Rank Math or Yoast SEO**, the plugin's own meta description and structured data switch off automatically, so nothing is duplicated. Configure them in the SEO plugin instead.
- At launch: untick "Discourage search engines", then submit the sitemap in Google Search Console.
- Buttons carry `data-noor-action` (`call`, `directions`, `whatsapp`, `request`) so analytics can count actions later without reading names, phone numbers or form contents.

## 6. Dependencies

| Dependency | Purpose | Update |
|---|---|---|
| Noor Clinic Core (this plugin) | Clinic content, settings, appointment requests | Upload a new ZIP over the old one |
| Google Fonts (Inter, Montserrat) | Typography, loaded from Google with `display=swap` | None needed |
| Optional: one SEO plugin | Titles, descriptions, schema control | From the WordPress dashboard |
| Optional: one caching plugin | Speed | See the caching note below |
| Optional: one backup plugin | Backups if hosting has none | From the WordPress dashboard |

**Caching note:** the appointment form works on cached pages (it does not use an expiring security token). Exclude addresses containing `?appt=`, `?doctor=` or `?service=` from the page cache if your caching plugin caches query strings.

## 7. Backups, updates and restore

- **Who:** name one person responsible for updates and backups. [To be confirmed by the clinic]
- **Back up daily:** the database (it holds appointment requests and all content) and `wp-content/uploads`. Keep at least 14 days, stored away from the web server. Treat backups as confidential because they contain patient names and phone numbers.
- **Update monthly:** WordPress core, then plugins. Take a backup first and check the homepage, a doctor page and a test appointment request afterwards.
- **Restore:** restore the database and `wp-content` from the same backup date through the hosting panel or the backup plugin, then visit **Settings > Permalinks** and press Save once.
- **Changing theme:** doctors, services, FAQs, clinic settings and appointment requests stay, because they live in the plugin.
- **Removing the plugin** does not delete data. The appointments table stays in the database until removed manually.

## 8. Staging acceptance checklist

Use invented names and numbers only.

Patient journey (on a phone):
- [ ] Homepage shows services, doctors, hours, phone and directions once those are entered.
- [ ] Open a doctor, press Request an Appointment: the form opens with that doctor selected.
- [ ] Send with an empty name and a 3-digit mobile: clear error messages appear and the other fields keep their values.
- [ ] Send a valid request: the success message appears.
- [ ] Press Send twice quickly, or resend the same details: only one request is saved.
- [ ] Call, WhatsApp (if staffed) and Get Directions open the right app.
- [ ] The sticky bar does not cover the form's Send button or the footer links.
- [ ] Menu button, form and FAQ answers work with the keyboard alone, with a visible focus outline.

Reception:
- [ ] Reception user logs in and lands on the queue; the request is under New.
- [ ] Change status to Contacted, add a note, Save; it moves tabs.
- [ ] Reception user cannot open Pages, Doctors or Clinic Settings.
- [ ] With email disabled on the server, a new request still appears in the queue.

Editor:
- [ ] Change clinic hours in Clinic Settings: header, homepage card and footer all update.
- [ ] Edit a doctor's schedule and services; the service page lists that doctor.
- [ ] Publish an article with reviewer and review date; it appears on the homepage and under Health Articles.
- [ ] Clinic Editor cannot open the Appointments queue.

Before launch:
- [ ] All amber markers resolved, or the related field deliberately left empty.
- [ ] Real clinic photos in place; image files under roughly 300 KB each.
- [ ] Privacy Policy published with approved wording.
- [ ] "Discourage search engines" unticked on production only.

## 9. Not included (separate features if requested)

Live slot booking, online payment, teleconsultation, patient accounts, HMIS integration, Urdu version with right-to-left layout.

## 10. Still needed from the clinic

Logo source files; city, full address, landmark and map pin; reception phone, WhatsApp (and whether it is staffed), email, social links; opening hours and holiday policy; doctors (names, photos, qualifications, specialties, schedules); approved services with descriptions; clinic photos with permission; fees and visit instructions if published; staff logins, retention period and privacy wording; domain and hosting access.
