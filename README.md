# MEBS Construction WordPress Theme

Version 1.1.2 — production-ready custom classic theme for WordPress 6.4+ and PHP 8.0+.

## Verified business source

The initial content was prepared from the public MEBS Construction Facebook profile on 25 August 2026. Verified public details used in the theme:

- Business: MEBS Construction; category: Construction Company.
- Public description: 30 years of combined overall engineering and architectural experience.
- Primary address: 11C Avenir, Archbishop Reyes, Lahug, Cebu City, Philippines 6000.
- Other listed locations: 3rd Floor, FTC Tower, Poblacion, Davao City; Bagtican, Maasin City, Southern Leyte; profile bio also references Ormoc City, Tacloban City, and Sogod.
- Service areas: Maasin, Tacloban City, Carigara, Javier, Kananga, Hilongos, and Sogod.
- Phone and WhatsApp: +63 917 878 5184.
- Email: randy.mebs@gmail.com.
- Hours shown by Facebook: Always open.
- Public promotions referenced apartment construction, two-storey homes, planning, design, structure, materials, and construction.
- Public review summary shown during inspection: 100% recommend from 22 reviews.
- Supplied project photos came from the business Facebook gallery and document active work in Tugas, Bohol.

Public metrics and review summaries change. Verify them again before launch or disable the review summary in the Customizer.

## Installation

1. In WordPress, go to Appearance → Themes → Add New → Upload Theme.
2. Upload `mebs-construction.zip`, install it, and activate it.
3. Go to Settings → Permalinks and click Save Changes once.
4. Create pages named Home, About, Services, Projects, Testimonials, FAQs, Contact, Privacy Policy, and optionally Request a Quote.
5. Assign the matching template in each page's Template setting.
6. Go to Settings → Reading and set Home as the static homepage.
7. Go to Settings → Privacy and select the Privacy Policy page.
8. Create Primary and Footer menus under Appearance → Menus and assign their locations.
9. Add the approved logo under Appearance → Customize → Site Identity.

No plugin is required for the theme’s built-in templates. ACF is not used. WordPress core supplies the dashboard, Customizer, media handling, sitemap compatibility, and mail transport API.

## Elementor support

Elementor is optional and is deliberately not bundled inside the theme. Install it separately from Plugins → Add New so WordPress can update it safely.

The complete instructions and pictures are included directly below. A second, expanded copy is available in **[ELEMENTOR-README.md](ELEMENTOR-README.md)** for anyone who wants a standalone Elementor manual.

### Illustrated Elementor walkthrough

#### 1. Install and activate Elementor

Go to **Plugins → Add New Plugin**, search for **Elementor Website Builder**, click **Install Now**, and then **Activate**.

![Install and activate Elementor](docs/elementor/01-install-elementor.svg)

#### 2. Open the page

Go to **Pages**, hover over Home or another page, and select **Edit with Elementor**. To make Home the website homepage, also select it under **Settings → Reading → A static page**.

![Open a WordPress page with Elementor](docs/elementor/02-open-page.svg)

#### 3. Choose the page layout

Open **Page Settings** from the editor's gear icon. Choose **Elementor Full Width** to keep the MEBS header and footer while Elementor controls the content. Choose **Elementor Canvas** only when the page should have no theme header or footer.

![Choose Elementor Full Width](docs/elementor/03-page-layout.svg)

#### 4. Understand the editor

The left panel contains widgets and their settings. The right side is the live page. Click an element to edit it or drag a widget from the panel into the page.

![Elementor editor panel and canvas](docs/elementor/04-editor-anatomy.svg)

#### 5. Create the structure with containers

Add one container for each major section. Configure direction, content width, minimum height, gap, and padding. A two-column container works well for a desktop hero; change it to a vertical column on mobile.

![Build a hero using Elementor containers](docs/elementor/05-add-container.svg)

#### 6. Add widgets

Drag Heading, Text Editor, Image, Button, and Icon widgets into the containers. Use one H1 on each page, H2 for major sections, and H3 for cards.

![Add Elementor widgets to the page](docs/elementor/06-add-widgets.svg)

#### 7. Edit content and styles

Use **Content** for words, images, and links; **Style** for colors and typography; and **Advanced** for spacing, width, positioning, and responsive controls. Prefer container padding and gap over negative margins.

![Edit Elementor Content, Style, and Advanced settings](docs/elementor/07-style-controls.svg)

#### 8. Build the MEBS homepage in this order

Use **Hero → Trust metrics → Services → Featured projects → Process → Testimonials → Service areas → Closing CTA**. This creates a clear path from the main promise to project proof and the quotation action.

![Recommended MEBS homepage structure](docs/elementor/08-homepage-map.svg)

#### 9. Set the MEBS global colors

Open **Elementor menu → Site Settings → Global Colors** and add Ink `#101416`, Concrete `#F2F1EB`, MEBS Lime `#D9FF38`, Blueprint Cyan `#10B9D6`, and White `#FFFFFF`. Assign these global colors to widgets instead of entering individual hex values repeatedly.

![Configure MEBS global colors](docs/elementor/09-global-colors.svg)

#### 10. Set global typography

Open **Site Settings → Global Fonts**. Use the theme's fast system-font hierarchy for Primary, Secondary, Text, and Accent styles. Check real line breaks instead of forcing text into fixed-height boxes.

![Configure Elementor global typography](docs/elementor/10-global-fonts.svg)

#### 11. Adjust tablet and mobile

Use the device selector in the top bar. Set desktop values first, then override only what needs to change for tablet and mobile. Check container direction, item order, heading size, padding, image crop, button wrapping, and horizontal overflow.

![Edit the MEBS mobile layout](docs/elementor/11-responsive.svg)

#### 12. Open Theme Builder with Elementor Pro

Elementor Pro can visually replace the global header, footer, single templates, archives, and 404 page. Open **Templates → Theme Builder** and select the site part to design. Elementor Free users can skip this step.

![Open Elementor Pro Theme Builder](docs/elementor/12-theme-builder.svg)

#### 13. Apply display conditions carefully

After designing a Theme Builder template, click **Publish** and choose where it appears. A site-wide header normally uses **Include → Entire Site**. Overlapping conditions can create duplicate headers or footers.

![Set Elementor Theme Builder display conditions](docs/elementor/13-display-conditions.svg)

#### 14. Publish and preview

Click **Publish** or **Update**, then preview the public page in a private browser window. Test links, menus, images, keyboard focus, the contact path, and all intended screen sizes.

![Publish, preview, and test the Elementor page](docs/elementor/14-publish-preview.svg)

#### 15. Troubleshoot common issues

For a duplicate header, review Theme Builder conditions. For a narrow page, select Elementor Full Width. For stale styling, use Elementor's current **Regenerate CSS & Data** action and clear every cache. For mobile overflow, inspect fixed widths, negative margins, and absolute positioning.

![Troubleshoot common Elementor problems](docs/elementor/15-troubleshooting.svg)

#### 16. Use a safe editing workflow

Back up the files and database, edit on staging, test desktop and mobile, publish the approved change, and perform a final logged-out check on the live site.

![Safe Elementor editing workflow](docs/elementor/16-safe-workflow.svg)

For the full homepage recipe, image recommendations, detailed responsive checklist, dynamic-content notes, contact-form guidance, and expanded troubleshooting, continue with **[the complete illustrated Elementor manual](ELEMENTOR-README.md)**.

### Elementor Free

1. Install and activate the free **Elementor Website Builder** plugin.
2. Open any page and choose **Edit with Elementor**.
3. For a clean edge-to-edge canvas that keeps the MEBS header and footer, choose **Elementor Full Width** under Page Settings → Page Layout or the WordPress Template control.
4. Choose **Elementor Canvas** when you want Elementor to control the entire page without the theme header or footer.
5. A homepage authored with Elementor automatically replaces the theme’s built-in cinematic homepage content while retaining the selected header/footer layout.

### Elementor Pro Theme Builder

The theme registers and renders all Elementor core Theme Builder locations:

- Header
- Footer
- Single pages and posts
- Archives and search results
- 404 through the single location rules supported by Elementor

Go to Templates → Theme Builder, create the desired site part, publish it, and assign its display conditions. When no Elementor template matches a location, the original MEBS cinematic design remains the fallback.

The cinematic loader and custom cursor are omitted inside Elementor editor/preview sessions to prevent the editor canvas from being obscured. The theme also avoids loading its front-end assets on Elementor Canvas pages.

## Dashboard editing guide

- Appearance → Customize → MEBS Business Settings: edit hero content, homepage section headings, closing CTA, phone, email, hours, addresses, service areas, Facebook, Messenger, WhatsApp, and default SEO description.
- Services: publish or reorder service entries. The theme displays polished fallback services until the first service is published.
- Projects: add project title, description, excerpt, featured image, location, project type, and verified status. Use the featured image for responsive `srcset` output.
- Testimonials: add only approved or publicly verifiable feedback; include the public source URL when applicable.
- FAQs: add/edit questions in the title and answers in the main editor. Page order controls display order.
- Pages: edit any supplementary page copy through the block editor.
- Appearance → Widgets: optionally add an extra footer column.

## Contact form

The native form uses:

- WordPress nonce verification.
- Server-side sanitization and validation.
- A honeypot spam field.
- Per-IP hashed, one-minute rate limiting.
- `wp_mail()` with a safe Reply-To header.
- Clear success/error states and direct call, email, Messenger, and WhatsApp alternatives.

For reliable production delivery, configure authenticated transactional email at the hosting level or use a reputable SMTP plugin. Test both successful and failed mail paths before launch.

## Visual and motion system

- Brand direction: construction charcoal, concrete white, recognizable lime, and blueprint cyan.
- CSS 3D building composition and mouse-responsive depth in the hero.
- Native IntersectionObserver reveals, image parallax, subtle card tilt, particles, dynamic navigation, custom cursor, and loader.
- No GSAP, Three.js, remote font, jQuery, or WebGL dependency; this keeps the critical path light.
- All content is available without JavaScript. Mobile effects are reduced. `prefers-reduced-motion` disables nonessential movement.

## Recommended image dimensions

- Logo: SVG preferred; otherwise transparent PNG at 640 × 240 px or larger.
- Hero/open-graph image: 1920 × 1080 px, WebP/AVIF where supported.
- Project featured images: 1600 × 1200 px (4:3).
- Service thumbnails: 1200 × 900 px (4:3), if used in extended layouts.
- Team/about image: at least 1600 × 1200 px.
- WordPress theme screenshot: 1200 × 900 px.

Upload original images to the WordPress Media Library so WordPress can create responsive sizes. Compress photographs before upload and keep most final full-size images below 300 KB where realistic.

## SEO, accessibility, security, and performance

- Semantic headings, landmarks, breadcrumbs, descriptive fallback alt text, keyboard navigation, visible focus states, touch targets, form labels, and reduced-motion support are included.
- WordPress title tags, meta descriptions, Open Graph tags, Twitter card tags, LocalBusiness/GeneralContractor schema, and core XML sitemap compatibility are included.
- If Yoast SEO or Rank Math is active, the theme suppresses its own metadata/schema to prevent duplicates.
- Front-end assets are local and dependency-free. JavaScript is deferred; photos use dimensions, lazy loading, and async decoding outside the first viewport.
- Keep caching/CDN and image-optimization settings at the host or plugin layer. Test logged-out pages because admin sessions bypass many caches.
- Keep WordPress, PHP, plugins, and hosting patched. Use least-privilege accounts, strong passwords, MFA, backups, WAF/rate limiting, HTTPS, and staging deployment.

## Deployment

1. Back up files and database.
2. Deploy to staging and use PHP 8.0 or newer.
3. Install/activate the ZIP and complete content setup.
4. Configure HTTPS, canonical domain, email delivery, caching, backups, and security controls.
5. Regenerate media thumbnails if images were migrated from another WordPress site.
6. Save permalinks, submit the WordPress sitemap to search engines, and verify social previews.
7. Test on real Android and iPhone devices plus current Chrome, Safari, Firefox, and Edge.
8. Run Lighthouse from an incognito, logged-out session. Optimize host response time and production imagery before evaluating the approximate 90+ target.

## Pre-launch test checklist

- [ ] All navigation and CTA links resolve on the final domain.
- [ ] Contact form sends and receives mail; validation, nonce failure, and rate limiting work.
- [ ] Phone, email, Messenger, WhatsApp, office addresses, hours, and map query are owner-approved.
- [ ] All project names, scopes, statuses, images, and alt text are accurate and approved.
- [ ] Testimonials have permission/source verification.
- [ ] Privacy policy reflects actual hosting, analytics, retention, and legal requirements.
- [ ] Keyboard navigation, focus order, menu escape behavior, contrast, and reduced motion are tested.
- [ ] Layout is checked at 360, 390, 768, 1024, 1440, and 1920 px widths and in landscape.
- [ ] No PHP errors, JavaScript console errors, mixed content, broken links, horizontal overflow, or unexpected layout shifts.
- [ ] Sitemap, robots rules, canonical URLs, schema, titles, descriptions, and social preview images are verified.
- [ ] Page cache, image compression, backups, HTTPS, WAF, and uptime monitoring are active.

## Information still required from the business owner

- Approved high-resolution/vector logo and an explicit final brand-color decision.
- Legal/registered business name, registration/tax details, licenses, contractor accreditation, certifications, and insurance claims if they should be shown.
- Confirmed service list, exclusions, delivery process, warranties, pricing approach, and quotation terms.
- Complete project case studies: official names, locations safe to publish, dates, scopes, outcomes, and approved photos.
- Approved full testimonials and reviewer-display permissions.
- Team names, roles, credentials, and approved portraits.
- Exact map pins for every office and confirmation that “Always open” accurately represents response availability.
- Approved privacy controller/contact, data-retention duration, analytics/cookie tools, and legal wording.
- Hosting, domain, analytics, search-console, email-delivery, backup, and security-provider access for deployment.

## Third-party dependencies

None required. Elementor Free is optional for visual page editing; Elementor Pro is optional for visual header, footer, single, archive, and Theme Builder control. Other optional production tools may include a host-level cache/CDN, SMTP mail transport, image optimization, security/WAF, backup, and an SEO plugin if the owner wants a richer editorial interface.
