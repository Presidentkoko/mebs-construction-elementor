# Illustrated Elementor Guide for MEBS Construction

This guide explains how to edit the MEBS Construction WordPress theme with Elementor. It covers Elementor Free, Elementor Pro Theme Builder, responsive editing, publishing, and the most common problems.

> The pictures below are original illustrated guides, not pixel-for-pixel screenshots. Elementor labels can move slightly between releases, but the workflow remains the same.

![MEBS Construction theme preview](screenshot.png)

## Quick decision: Elementor Free or Pro?

| Goal | Elementor Free | Elementor Pro |
|---|:---:|:---:|
| Visually edit page content | Yes | Yes |
| Build a custom landing page | Yes | Yes |
| Keep the MEBS header and footer | Yes | Yes |
| Replace the global header or footer visually | No | Yes |
| Design single-post and archive templates | No | Yes |
| Use Elementor's Form widget | No | Yes |

The theme works without Elementor. Activating Elementor does not erase the built-in MEBS templates. A page switches to Elementor output only after you build and save that page with Elementor, or when an Elementor Pro Theme Builder template matches it.

## Before editing

1. Back up the WordPress database and `wp-content` directory.
2. Make significant layout changes on a staging site first.
3. Update WordPress, the theme, and Elementor before starting.
4. Keep only one visual page builder active.
5. Prepare optimized WebP or AVIF images and meaningful alternative text.

![Safe Elementor editing workflow](docs/elementor/16-safe-workflow.svg)

## 1. Install Elementor

In WordPress Administration, go to **Plugins → Add New Plugin**, search for **Elementor Website Builder**, select **Install Now**, and then **Activate**. Elementor is intentionally not bundled with the theme, so WordPress can update it normally.

![Installing Elementor from the WordPress plugin screen](docs/elementor/01-install-elementor.svg)

After activation, leave Elementor's default post-type setting enabled for **Pages**. You can review that under **Elementor → Settings** if the **Edit with Elementor** button is missing.

## 2. Create or open a page

Go to **Pages → Add New Page**, or open an existing page and choose **Edit with Elementor**. For the supplied website structure, the most useful pages are Home, About, Services, Projects, Testimonials, FAQs, Contact, and Request a Quote.

![Opening the Home page with Elementor](docs/elementor/02-open-page.svg)

For the homepage, also confirm **Settings → Reading → Your homepage displays → A static page**, and select the Home page.

## 3. Select the correct page layout

Open **Page Settings** from the gear icon in the editor's top bar, then choose a layout:

- **Elementor Full Width — recommended:** Elementor controls the page body while the MEBS header and footer remain.
- **Elementor Canvas:** Elementor controls a blank page without the theme header or footer. Use it for a standalone campaign landing page.
- **Default:** Uses the theme's normal content width and template behavior. It is appropriate when a Theme Builder template supplies the complete design.
- **MEBS Elementor Full Width:** The theme's included WordPress page template is another full-width option if the Elementor layout dropdown is unavailable.

![Choosing Elementor Full Width while keeping the MEBS header and footer](docs/elementor/03-page-layout.svg)

Avoid combining an Elementor Pro header with the built-in header on the same page. If two headers appear, correct the Theme Builder display condition or use Canvas for that page.

## 4. Learn the editor

The left panel contains widgets and settings. The right side is the live page canvas. Click an existing element to edit it, or drag a widget from the panel into a container.

![Elementor editor panel and live canvas](docs/elementor/04-editor-anatomy.svg)

Useful controls:

- **Navigator:** shows containers and widgets as a tree; rename items such as `Hero`, `Services Grid`, and `Closing CTA`.
- **History:** restores an earlier action or revision.
- **Responsive Mode:** previews and adjusts desktop, tablet, and mobile values.
- **Preview Changes:** opens the public-facing page in a new tab.
- **Publish/Update:** saves the current design.

## 5. Start with containers

Build the page structure with containers before adding detailed styling. For each major section, set:

1. **Direction:** row for desktop columns, usually column on mobile.
2. **Content width:** boxed at approximately 1200 px for readable content, or full width for backgrounds.
3. **Minimum height:** use viewport height only when it improves the hero; avoid forcing it on content sections.
4. **Gap:** use the container gap control instead of margins between every child.
5. **Padding:** apply section padding to the parent container.

![Creating a two-column hero container](docs/elementor/05-add-container.svg)

Keep nesting shallow. A section container with one or two inner containers is normally enough.

## 6. Add widgets

Drag widgets into the relevant container. A practical MEBS hero uses:

- **Heading:** one clear H1 describing the core offer.
- **Text Editor:** a short supporting promise.
- **Button:** link to Request a Quote or Contact.
- **Image:** an approved construction project image with useful alt text.
- **Icon List:** use sparingly for short benefits or service areas.

![Dragging widgets into the MEBS hero section](docs/elementor/06-add-widgets.svg)

Use one H1 per page. Follow it with H2 headings for main sections and H3 headings for cards. Do not use heading levels only to change visual size.

## 7. Edit content and styling

Elementor usually divides controls into three tabs:

- **Content:** words, images, links, icons, and alignment.
- **Style:** color, typography, backgrounds, borders, and effects.
- **Advanced:** margin, padding, width, positioning, motion, attributes, and responsive visibility.

![Content, Style, and Advanced editing controls](docs/elementor/07-style-controls.svg)

Prefer container padding and gap over many negative margins. Avoid fixed pixel heights for paragraphs or cards because text changes and smaller screens can overflow.

## 8. Build the MEBS homepage

This structure gives visitors a simple path from the business promise to evidence and contact:

![Recommended MEBS homepage section order](docs/elementor/08-homepage-map.svg)

### Section A — Hero

- Eyebrow: `ENGINEERING • ARCHITECTURE • CONSTRUCTION`
- H1: a concise promise such as `Built with precision. Made to last.`
- Supporting copy: one or two sentences about the project types and service region.
- Primary button: **Request a Quote**.
- Secondary link: **View Projects**.
- Image: one approved, high-quality project photograph.

Recommended desktop structure: one parent container, two inner containers, approximately 55/45 text-to-image width. Stack the text above the image on mobile.

### Section B — Trust metrics

Use only facts the business owner has approved. Examples include years of combined experience, locations served, completed projects, or verified review totals. Do not publish placeholder statistics.

### Section C — Services

Use a three-card grid on desktop, two columns on tablet, and one column on mobile. Give every card a short service name, a one-sentence explanation, and a consistent link.

### Section D — Featured projects

Use approved images at a consistent 4:3 ratio. Include project name, safe-to-publish location, project type, and status. Avoid revealing private client or location information.

### Section E — Process

A concise process might be **Consult → Plan → Build → Turnover**. Explain expectations without promising timelines or guarantees that the business has not approved.

### Section F — Testimonials

Use only approved testimonials. Preserve the reviewer's meaning, identify the source accurately, and obtain permission where required.

### Section G — Service areas

List only current service areas and office locations. Confirm the phone, WhatsApp, email, hours, and map pins before launch.

### Section H — Closing call to action

Repeat one clear next step. Link the button to the theme's Contact page or Request a Quote page.

## 9. Set global colors

Open the Elementor menu/logo in the editor, choose **Site Settings → Global Colors**, and create this palette:

| Name | Hex | Use |
|---|---|---|
| Ink | `#101416` | Main dark backgrounds and text |
| Concrete | `#F2F1EB` | Warm page backgrounds |
| MEBS Lime | `#D9FF38` | Primary calls to action and highlights |
| Blueprint Cyan | `#10B9D6` | Secondary accent and information |
| White | `#FFFFFF` | Text on dark backgrounds |

![MEBS global color palette in Site Settings](docs/elementor/09-global-colors.svg)

Assign global colors to widgets instead of pasting hex codes repeatedly. A later brand update can then change the whole site from one place.

## 10. Set global typography

Under **Site Settings → Global Fonts**, define Primary, Secondary, Text, and Accent styles. The theme uses fast system fonts, so no external font download is required.

![Suggested global typography hierarchy](docs/elementor/10-global-fonts.svg)

Suggested starting sizes:

| Role | Desktop | Tablet | Mobile |
|---|---:|---:|---:|
| H1 | 64–80 px | 52–64 px | 38–48 px |
| H2 | 42–56 px | 36–46 px | 30–38 px |
| H3 | 24–30 px | 22–28 px | 21–26 px |
| Body | 16–18 px | 16–18 px | 16–18 px |

These are starting points, not strict rules. Check line breaks at real viewport sizes. Body text should remain comfortably readable rather than shrinking to fit.

## 11. Use images well

- Hero image: 1920 × 1080 px source, cropped thoughtfully.
- Project card: 1600 × 1200 px source at a consistent 4:3 ratio.
- Logo: SVG when available, otherwise a large transparent PNG.
- Choose **Image Size: Large** rather than loading the original image into small cards.
- Write alt text that describes the useful visual information; decorative images can use empty alt text.
- Compress photographs before upload. WebP or AVIF is preferred when the hosting stack supports it.
- Do not add text inside project photos because it becomes unreadable on small screens.

## 12. Make the page responsive

Use the device icon in the top bar to switch between desktop, tablet, and mobile. Elementor values generally inherit from larger to smaller breakpoints, so set desktop first and override only what needs to change.

![Editing the mobile layout in Elementor](docs/elementor/11-responsive.svg)

For every section, check:

- Container direction and item order.
- Heading line breaks and button wrapping.
- Horizontal padding—20 to 24 px is a useful mobile starting point.
- Image crop and focal point.
- Tabs, carousels, and menus with touch input.
- No negative margin or fixed width causing horizontal scrolling.
- At least 44 × 44 px practical touch targets.

Test at 360, 390, 768, 1024, 1440, and 1920 px, then test at least one real phone.

## 13. Use Elementor Pro Theme Builder

Elementor Pro is required if you want to replace the theme's global header, footer, single-content templates, archives, or 404 design visually. Go to **Templates → Theme Builder**, choose a site part, and create a template.

![Opening Elementor Pro Theme Builder](docs/elementor/12-theme-builder.svg)

The MEBS theme registers Elementor's core theme locations. When a published Elementor template matches a location, it is shown; otherwise, the original MEBS design remains the fallback.

### Header and footer

1. Create the Header or Footer template.
2. Design it and select **Publish**.
3. Add an **Include → Entire Site** condition, or choose a narrower target.
4. Preview the site logged out.
5. If the old and new header both appear, revisit the display condition and page layout.

![Applying an Entire Site display condition](docs/elementor/13-display-conditions.svg)

### Single and archive templates

- A **Single** template can target all pages, all posts, or only specific content.
- An **Archive** template can target project/service archives and search or taxonomy views where supported.
- Use the Post Title, Post Content, Featured Image, and Archive widgets so the template remains dynamic.
- Preview with real content before publishing conditions.

## 14. Understand theme-managed content

The WordPress dashboard remains the source of truth for the theme's custom content:

- **Services:** service title and description.
- **Projects:** title, copy, featured image, location, project type, and verified status.
- **Testimonials:** approved review text and source.
- **FAQs:** question title and answer content.

Elementor Free can build a separate page that presents manually entered cards, but it does not automatically turn these custom post types into dynamic Elementor listings. Elementor Pro can create dynamic single/archive templates; advanced filters or custom loops may require carefully selected add-ons or custom development.

The secure theme contact form is part of the built-in Contact template, not an Elementor widget. From an Elementor page, link visitors to that Contact page. Elementor Pro users may deliberately replace it with the Form widget after configuring and testing mail delivery, spam protection, privacy language, and success/error behavior.

## 15. Publish and test

Select **Publish** for a new page or **Update** for an existing page. Then preview the public page in a private/incognito browser where the WordPress admin bar and logged-in cache do not affect the result.

![Publishing and checking desktop, tablet, and mobile](docs/elementor/14-publish-preview.svg)

Before launch, verify:

- All buttons, menus, phone links, email links, and form actions.
- Heading order, image alt text, keyboard focus, and visible focus styles.
- Desktop, tablet, mobile, portrait, and landscape layouts.
- Contact submissions reach the correct mailbox.
- No console errors, mixed content, broken images, or horizontal overflow.
- Page appearance after clearing all WordPress, host, and CDN caches.
- Performance in a logged-out Lighthouse test using production images.

## 16. Troubleshooting

![Elementor troubleshooting map](docs/elementor/15-troubleshooting.svg)

### “Edit with Elementor” is missing

Confirm Elementor is active and Pages are enabled under **Elementor → Settings**. Also confirm that your account has permission to edit the page.

### “The content area was not found”

Choose **Elementor Full Width**, **Elementor Canvas**, or the theme's **MEBS Elementor Full Width** template. If a third-party template removes WordPress's normal content output, switch templates before editing.

### The page is narrow

Set **Page Layout → Elementor Full Width**. Also inspect the outermost container's content width and maximum width.

### Two headers or footers appear

An Elementor Pro template and the theme fallback are both being invoked by the chosen setup. Review **Theme Builder → Display Conditions**. For a fully standalone Elementor landing page, use Canvas.

### Changes are saved but old styling appears

Go to **Elementor → Tools**, run the current **Regenerate CSS & Data** action, and clear page cache, host cache, browser cache, and CDN cache. Do not repeatedly regenerate while an optimization plugin is still serving stale files.

### The mobile page scrolls sideways

Inspect fixed widths, negative margins, absolute positioning, wide images, and nested containers. Use responsive width controls and container padding instead of offsetting elements outside the viewport.

### The editor is blank or never finishes loading

Check the browser console and WordPress Site Health. On staging, temporarily disable nonessential plugins one at a time to identify a conflict. Review server PHP error logs and hosting resource limits. Do not debug by disabling security or changing the live site without a backup.

### The contact form does not send

The page design and mail delivery are separate systems. Test `wp_mail()` delivery through the hosting environment or a reputable authenticated SMTP/transactional mail setup. Verify the recipient, sender domain, spam folder, DNS authentication, and success/error path.

## Official Elementor references

- [Install a WordPress plugin and Elementor](https://elementor.com/help/find-install-wordpress-plugins/)
- [Create or open a page](https://elementor.com/help/create-or-open-a-page-hosting/)
- [Explore the Elementor editor](https://elementor.com/help/explore-the-elementor-editor/)
- [Build your first page](https://elementor.com/help/build-your-first-page/)
- [Elementor Full Width layout](https://elementor.com/help/using-elementors-full-width-page-template/)
- [Canvas versus Full Width](https://elementor.com/help/canvas-vs-full-width/)
- [Site Settings](https://elementor.com/help/site-settings/)
- [Global colors](https://elementor.com/help/view-and-edit-global-colors/)
- [Responsive editing](https://elementor.com/help/responsive-editing/)
- [Responsive containers](https://elementor.com/help/responsive-design-using-containers/)
- [Elementor Theme Builder](https://elementor.com/help/the-elementor-theme-builder/)
- [Display conditions](https://elementor.com/help/conditions/)

## Final handoff checklist

- [ ] Elementor is updated and only required add-ons are active.
- [ ] The page layout is intentionally Full Width, Canvas, or Default.
- [ ] Global colors and fonts are assigned.
- [ ] Every page has one H1 and a logical heading structure.
- [ ] Project information and testimonials are owner-approved.
- [ ] Images are optimized, consistently cropped, and have correct alt text.
- [ ] All breakpoints and real-device layouts are tested.
- [ ] Theme Builder conditions do not overlap unexpectedly.
- [ ] Forms, analytics, SEO metadata, cache, backups, and privacy behavior are tested.
- [ ] A logged-out final review matches the approved design.
