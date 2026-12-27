---
title: "SMP Negeri 1 Pedan — Frontend UI/UX Redesign PRD"
version: "1.0"
date: "2026-12-27"
language: "English"
status: "Implementation-ready design brief"
scope: "Frontend presentation and interaction layer only"
---

# Product Requirements Document

## SMP Negeri 1 Pedan — Frontend UI/UX Redesign

**Design direction: Contemporary Institutional Editorial**  
**Product principle: Distinctive, calm, credible, useful — never template-like or AI-generated in appearance.**

## 1. Purpose

Redesign the existing SMP Negeri 1 Pedan website frontend to deliver a polished, modern, minimalist, editorial-quality experience. Improve visual hierarchy, layout composition, navigation, responsive behavior, interaction feedback, motion, readability, and perceived quality without changing the application's backend, data model, business rules, or existing capabilities.

This is a **frontend-only redesign** of the existing Laravel Blade application. The current routes, content types, CMS-managed data, publishing workflows, form behavior, permissions, and server-side validation are authoritative and must remain intact.

## 2. Existing Product Baseline and Findings

The supplied repository contains a Laravel application with a server-rendered public website and a separate admin CMS. The relevant frontend is primarily implemented in `resources/views/`, `resources/css/app.css`, and `resources/js/app.js`.

### 2.1 Existing public experience

- The public website already has routes and views for Home, School Profile, History, Vision & Mission, School Identity, Organization Structure, Teachers & Staff, Facilities, Advantages, Programs, Achievements, Activities, News, Announcements, Galleries, SPMB, Contact, Search, and Privacy.
- The homepage is assembled from CMS-managed `PageSection` records, followed by latest activities, current announcements, featured achievements, latest news, and an SPMB call-to-action. Preserve this content source and its existing order.
- Shared Blade components exist for content cards, page headings, and section rendering. Extend and refine these components instead of creating inconsistent one-off patterns.
- The current visual language relies on basic Tailwind utility classes, repeated white bordered cards, similar rounded corners, conventional grids, and simple hover shadows. Many page sections look structurally alike and lack a strong editorial rhythm.
- The existing color tokens are deep navy/blue, warm gold, and warm neutral. Keep this recognizable direction; refine its application rather than replacing it with an unrelated palette.
- The hero section currently receives only a heading and supporting text. It does not expose a hero-image field in the current section editor or renderer.
- The public header has a sticky navigation, desktop dropdowns, an SPMB CTA, and a mobile drawer. Improve its interaction quality and visual hierarchy without changing navigation data or destinations.
- Existing public JavaScript supports a basic mobile drawer, image lightbox, and share fallback. The lightbox currently lacks previous/next navigation and complete focus management.
- Listing pages use basic filters and pagination. Retain their request parameters and server behavior while improving the controls and selected states.

### 2.2 Existing admin experience

- The admin application already has a grouped sidebar, top bar, mobile drawer, content dashboard, management lists, and forms.
- The current sidebar has limited active-route distinction and mostly text-only links. The dashboard repeats simple bordered statistic panels and basic lists.
- Admin forms and content-management workflows are implemented. This PRD improves visual organization and control usability only; it does not introduce new workflow behavior.

### 2.3 Asset and technical constraints

- The supplied repository contains no bundled school photography, logo image, or local font files. The application may load media dynamically from its existing media library at runtime; use those assets only where the current views already expose them.
- `Plus Jakarta Sans` is declared in the CSS font stack, but the supplied source does not bundle a font file or show an explicit font-loading declaration. Verify actual font availability before relying on it.
- The current frontend uses Tailwind CSS 4, Vite, Blade, and lightweight vanilla JavaScript. No animation or component framework is currently declared.
- The production website could not be independently rendered in the review environment. This assessment is based on the supplied repository and its view structure; verify the finished implementation against the actual local/production content before release.

## 3. Goals and Success Criteria

### 3.1 Goals

1. Establish a memorable, school-appropriate visual identity using typography, composition, spacing, photography, and consistent details.
2. Make important information easier to scan and reach, especially School Profile, Programs, Achievements, Activities, Announcements, and SPMB.
3. Make the homepage feel intentionally art-directed rather than like a stack of generic sections.
4. Make public content pages readable, visually engaging, and consistent without forcing every content type into the same card layout.
5. Make the admin interface calmer, clearer, and more efficient for daily content operations.
6. Add polished micro-interactions and restrained motion that improve feedback and perceived responsiveness.
7. Maintain excellent mobile usability, accessibility, and performance.

### 3.2 Success criteria

- Every existing public route renders correctly at mobile, tablet, laptop, and wide desktop sizes.
- Navigation, forms, filters, pagination, sharing, gallery preview, and all current CMS actions continue to work exactly as before.
- No fabricated facts, statistics, testimonials, school photographs, staff identities, achievements, or admission information are introduced.
- The homepage has a clear visual hierarchy, varied section compositions, and one dominant primary action at a time.
- Interactive elements provide clear hover, focus, active, disabled, and loading feedback where applicable.
- No horizontal overflow, clipped content, inaccessible overlays, or unreadable text at supported viewport sizes.
- Motion respects `prefers-reduced-motion` and does not delay access to content.
- No new backend dependency or database change is required to complete the redesign.

## 4. Scope and Non-Goals

### 4.1 In scope

**Public website:** global shell, typography, color and spacing system, homepage, profile pages, listing pages, detail pages, search, contact, gallery/lightbox, SPMB, footer, responsive navigation, and existing public interaction states.

**Admin CMS:** visual refinement of the existing login/authentication layouts, sidebar, top bar, dashboard, content lists, status indicators, forms, filters, validation messages, action bars, media library, and responsive navigation.

**Frontend implementation:** Blade templates and reusable view components, Tailwind/CSS tokens, responsive styles, icons already available or lightweight inline SVG, and small progressive-enhancement JavaScript improvements.

### 4.2 Explicitly out of scope

- Controllers, models, migrations, database schema, seeders, route definitions, middleware, policies, authentication logic, permissions, and server-side validation.
- New CMS capabilities, new content types, new fields, new API endpoints, or changes to how homepage sections are stored or ordered.
- Rewriting school content, inventing institutional claims, or changing Indonesian visitor-facing copy without an approved content brief.
- Replacing the Laravel/Blade/Tailwind architecture or introducing a frontend framework.
- New third-party UI, animation, slider, icon, or component libraries unless separately approved.
- Replacing real school imagery with generic stock imagery or AI-generated school photos.

## 5. Target Users and UX Priorities

| User | Primary needs | UX priority |
|---|---|---|
| Prospective students and parents | Understand the school, find programs, view activities, discover SPMB information | Clear navigation, welcoming first impression, obvious information paths |
| Current students and parents | Find announcements, activities, school information, and updates | Scannability, current information, mobile-first readability |
| Alumni and community | Explore school history, achievements, and events | Editorial storytelling, easy archive discovery |
| School content editors | Publish and maintain content confidently | Clear forms, status visibility, predictable actions |
| Administrators | Manage the website and permissions efficiently | Dense but calm admin UI, clear hierarchy, safe action feedback |

## 6. Design Principles

1. **Editorial, not generic:** use intentional asymmetry, variable image proportions, strong typographic hierarchy, section-specific compositions, and meaningful whitespace.
2. **School identity first:** preserve the current navy/blue and warm-gold direction until official brand assets are approved.
3. **Authenticity over decoration:** real school media and verified content are the main visual assets. Do not invent visual proof.
4. **Minimal but not empty:** use typography, grid, photography, fine borders, subtle surface contrast, and carefully placed accents to create richness.
5. **Motion with purpose:** motion confirms interaction, guides attention, or creates continuity. It must never become the content.
6. **Consistent system, varied layouts:** shared components should feel related, but sections must not all look like identical cards.
7. **Progressive enhancement:** content and core navigation must remain usable when JavaScript or animation is unavailable.
8. **Respect the CMS:** existing content remains editable and controls the rendered page. Missing data must be handled gracefully.

## 7. Visual Design System

### 7.1 Color direction

Use the existing tokens as the initial palette. Do not introduce unrelated neon, purple, pink, or multicolor gradients.

| Role | Existing token / reference | Usage |
|---|---|---|
| Primary ink | `brand-900` / `#0f1f30` | Main headings, dark editorial panels, strong text |
| Deep blue | `brand-800` / `#162d45` | Navigation, deep surfaces, footer |
| Primary blue | `brand-600` / `#274f7a` | Links, primary controls, selected states |
| Soft blue | `brand-50` / `#eef4fb` | Quiet highlight surfaces |
| Warm accent | `accent-400` / `#f0b429` | Small emphasis, active details, primary CTA accent |
| Warm canvas | `sand-50` / `#faf7f2` | Main page background and editorial breathing room |
| Surface | White | Cards, forms, menus, reading surfaces |
| Border | `sand-200` / `#e5dccb` | Dividers and low-emphasis outlines |

Use gold sparingly. Most surfaces should remain neutral. Define semantic success, warning, error, and information colors separately and consistently, especially in the admin area.

### 7.2 Typography

- Use one highly legible sans-serif family consistently. Confirm whether Plus Jakarta Sans is actually available; bundle it locally if a licensed font file is supplied. Otherwise use a high-quality system sans-serif stack without blocking page rendering.
- Create a deliberate scale: display/hero, page title, section title, card title, body, metadata, and utility text.
- Use fluid sizing with `clamp()` for major headings where helpful. Avoid oversized headings that overwhelm the school content.
- Body copy should generally be 16–18px on desktop, with comfortable line height around 1.55–1.7.
- Limit long reading line lengths to approximately 65–75 characters. Use clear paragraph spacing and meaningful subheadings.
- Do not use uppercase tracking for long headings or body copy. Reserve it for compact eyebrow labels only.

### 7.3 Layout, shape, and surfaces

- Use a consistent centered content width around 1,200–1,280px, fluid side gutters, and a 4/8px spacing scale.
- Use a 12-column editorial grid on large screens and a flexible 4/6-column equivalent at intermediate widths.
- Prefer 6–12px corner radii for standard cards and controls. Larger radii may be used selectively for a major image or feature panel.
- Use mostly flat surfaces. Shadows should be soft and rare; prioritize contrast, spacing, and borders over floating-card effects.
- Introduce fine rules, section numbers, image captions, eyebrow labels, and alignment shifts only when they improve hierarchy.
- Do not use decorative glassmorphism, glowing outlines, blurred floating panels, or random abstract blobs.

### 7.4 Image direction

- Prioritize authentic school photographs already available through the current media relationships: activities, news, programs, achievements, and galleries.
- Use consistent image aspect ratios within a component family, but vary ratios between editorial feature modules to avoid a repetitive card grid.
- Apply `object-fit: cover` with intentional focal positioning where the current data supports it. Avoid cropping faces or important school context.
- Provide useful alt text from the existing media metadata/title. Decorative images should not create redundant screen-reader output.
- If no suitable image exists, use a restrained neutral/brand fallback with a clear typographic treatment. Never insert unrelated stock or generated student imagery.
- Do not add a CMS hero-image field or assume a hero image exists. The current hero section only exposes heading and text.

## 8. Information Architecture and Page Requirements

Retain every existing route, URL, content type, navigation destination, and page capability. The following describes presentation requirements only.

### 8.1 Global public shell

**Header and navigation**
- Build a compact, high-quality header with the school identity clearly visible and a balanced navigation hierarchy.
- Retain the current dynamic navigation data and SPMB destination.
- Add a clear current/active navigation state based on the current page, without hardcoding or replacing CMS navigation.
- Desktop dropdowns must work with pointer, keyboard, and click/tap. Show visible focus and expanded states.
- Mobile navigation should open as a polished drawer or full-height panel with a clear close action, backdrop, scroll containment, Escape support, and focus restoration.
- Keep sticky behavior unobtrusive; the header must not consume excessive mobile viewport height.

**Footer**
- Organize school identity, verified contact information, key navigation, and legal links into clear groups.
- Preserve the existing unverified-data notice when applicable, but style it as a calm, readable information notice.
- Use only existing verified values and links. Do not invent social links, office hours, or map destinations.

### 8.2 Homepage

The homepage should be the strongest expression of the redesign. It should feel like a curated school publication, not a generic SaaS landing page.

- Create a distinctive text-led editorial hero using the existing heading, supporting text, and existing CTA destinations. Since the current CMS hero has no image field, do not fabricate or dynamically invent hero media. Use strong typography, a deliberate split/alignment, a restrained brand surface, and subtle graphic structure instead.
- Keep no more than two hero actions. Make the primary action visually dominant and the secondary action quieter.
- Render enabled CMS sections in their existing CMS-controlled order. Preserve their meaning and data bindings.
- Give each existing section type an appropriate layout: introduction as a readable editorial text block; advantages as a numbered/structured list or compact feature layout; timeline as a clear chronological sequence; FAQ as accessible disclosure rows if the current data can support it; gallery as a media-led preview; contact/SPMB as a focused call-to-action.
- Improve the modules already present below the CMS sections: latest activities, current announcements, featured achievements, latest news, and SPMB CTA.
- Avoid placing all homepage modules in the same three- or four-card grid. Use one feature story, supporting items, compact notice rows, editorial image panels, and varied section backgrounds where appropriate.
- Hide optional modules only under their existing data conditions. Do not fill empty sections with fabricated statistics or placeholder cards.
- Use one dominant visual/CTA per section and maintain a clear reading path from school identity to information discovery.

### 8.3 School profile pages

- Use a shared profile-page shell with clear title, concise introduction where available, and a well-designed sub-navigation for the existing profile routes.
- Make History, Vision & Mission, Identity, Organization Structure, Teachers & Staff, and Facilities easy to distinguish.
- Present long-form copy in comfortable reading columns with subheadings, lists, and appropriate content width.
- Use real media only when the current view/model provides it. Do not create staff portraits, principal profiles, organization charts, or facility imagery from assumptions.

### 8.4 Listing pages: Programs, Achievements, Activities, News, Announcements, Galleries

- Give each listing a clear page intro, concise explanatory text, and visible content count or metadata only when already supplied by the view.
- Create consistent but content-aware item treatments. Activities and news may be image-led; achievements should emphasize rank/level/year; announcements should emphasize priority and validity period; galleries should emphasize album photography.
- Improve existing filter bars with readable labels, consistent control styling, selected states, clear reset links, and comfortable mobile stacking or horizontal overflow handling.
- Preserve current query-string names, form methods, pagination, and server-side filtering.
- Design useful empty states with a calm explanation and a relevant route back to browsing. Never show fake sample content.

### 8.5 Detail pages

- Use a strong article header with category/level/priority, title, publication/event date as distinct metadata where available, and a readable content width.
- Use a clear feature image only when an existing media relation is present.
- Style rich text with a consistent reading rhythm: headings, paragraphs, lists, blockquotes, links, attachments, and inline media.
- Provide a visible back/breadcrumb path, share control where it already exists, and related/next content only when supplied by existing data.
- For announcements, make priority and expiry/current status unmistakable without relying on color alone.
- For achievements, give level, year, rank, and organizer strong hierarchy without turning every value into a decorative badge.

### 8.6 Gallery and media preview

- Design album cards with strong image composition and concise title/date metadata.
- Retain the existing lightbox trigger and image source. Add previous/next controls when multiple gallery items are present, plus a clear close action and caption.
- Support Escape, arrow keys, backdrop click, focus trapping, focus restoration, and body scroll locking.
- Keep the lightbox responsive and avoid stretching images beyond their natural aspect ratio.

### 8.7 SPMB

- Make the current admission information easy to scan through clear headings, timeline/grouping, requirements, and contact/CTA hierarchy based only on existing content.
- Visually distinguish current/expired information where the existing state provides it.
- Never invent schedules, quotas, requirements, fees, or registration URLs.
- Make the primary next step obvious without introducing a new registration flow.

### 8.8 Contact and search

- Contact page: provide a clean information/form layout, readable field labels, generous input spacing, clear required/optional indicators, inline validation display, success/error feedback, and a clear submit state. Preserve all existing input names, endpoint, CSRF, anti-spam fields, and server validation.
- Search page: use a prominent search input, clear result count when available, readable result snippets, and a useful no-result state. Preserve the existing GET query parameter and results logic.

### 8.9 Admin CMS

The admin is a productivity interface, not a marketing website. It should be more compact and information-dense than the public site while using the same underlying brand tokens.

- Improve sidebar grouping, current-route highlight, icon alignment, section spacing, account area, and mobile drawer behavior.
- Keep the top bar predictable and expose the existing “View Public Site” action.
- Improve dashboard hierarchy: content counts, short operational summaries, recent changes, and upcoming scheduled content. Do not invent charts or analytics values not provided by the current controller.
- Standardize list-page title/action areas, search/filter rows, tables/cards, pagination, status badges, and empty states using the data and controls already present.
- Group long forms visually into logical blocks without changing field names, validation, submission methods, permissions, or workflow actions.
- Make primary and destructive actions visually distinct. Destructive actions must retain their existing confirmation behavior, if any.
- Improve focus states, inline errors, help text, selected values, disabled states, and file/media selection feedback.
- Keep login, MFA, and password-reset screens focused, accessible, and visually consistent with the school identity.

## 9. Interaction and Motion Specification

The desired experience has polished motion, not constant animation. Use CSS transitions first and small vanilla JavaScript enhancements only where necessary.

### 9.1 Approved motion patterns

- Navigation dropdown/drawer: smooth opacity/transform transition, approximately 160–240ms.
- Buttons and links: clear hover/focus/pressed feedback; subtle color or underline movement.
- Content cards: restrained image zoom (maximum around 1.03) and/or 2–4px lift on hover; no dramatic scaling.
- Scroll reveal: optional one-time fade/short upward movement for selected non-critical sections. Content must remain visible when JavaScript is disabled and must not be hidden by default.
- Lightbox: smooth fade/scale entry and exit, with all keyboard and focus behavior intact.
- Form controls: clear focus ring and state transitions; no animation that delays typing or submission.
- Sticky header: optional subtle surface/border change after scroll, only if it remains performant and does not cause layout shift.

### 9.2 Motion limits

- Prefer 150–300ms for micro-interactions. Avoid long cinematic entrance sequences.
- Do not animate every element, every paragraph, every counter, or all cards in a long list.
- No cursor trails, custom cursors, magnetic buttons, fake loading screens, scroll hijacking, automatic carousels, or constant parallax.
- Avoid animation libraries unless approved. Do not add large dependencies for simple transitions.
- Implement `prefers-reduced-motion: reduce`; remove non-essential movement and smooth scrolling for those users.

## 10. Responsive Requirements

Design and verify at minimum:

- Small mobile: 320–375px
- Standard mobile: 390–430px
- Tablet: 768px
- Laptop: 1024–1366px
- Wide desktop: 1440px and above

Requirements:
- Mobile is a first-class layout, not a compressed desktop view.
- No horizontal page overflow.
- Navigation, filters, tables, media, long titles, and forms must remain usable at narrow widths.
- Use logical content reordering only when it preserves meaning and reading order.
- Ensure buttons and touch targets are comfortably tappable (target approximately 44×44px).
- Image crops and focal points must remain appropriate at each breakpoint.
- On mobile, reduce decorative spacing before reducing body text to unreadable sizes.

## 11. Accessibility and Usability

Target WCAG 2.2 AA for public and admin experiences.

- Preserve semantic HTML and logical heading hierarchy.
- All interactive controls must be operable using a keyboard and have visible focus indicators.
- Menus, drawers, dropdowns, and lightboxes need correct roles/states, Escape handling, focus management, and accessible labels.
- Forms need persistent labels, useful error text, correct autocomplete/input types, and status announcements where applicable.
- Maintain adequate text and control contrast. Never use color as the only signal for status or priority.
- Provide meaningful alt text for informative images; decorative imagery must be ignored by assistive technology.
- Avoid hover-only information and ensure touch equivalents.
- Respect reduced motion and zoom/reflow behavior.

## 12. Frontend Technical Constraints

- Keep Laravel Blade as the rendering approach and Tailwind CSS 4/Vite as the existing styling pipeline.
- Reuse and improve current shared components, especially the public content card, page header, and section renderer.
- Keep public visitor-facing copy in Indonesian. This PRD remains in English for implementation.
- Preserve named routes, href destinations, form actions, HTTP methods, CSRF fields, input names, query parameters, validation output, and all existing JavaScript hooks required by current pages.
- Do not move business rules into JavaScript or treat frontend visibility as an authorization control.
- Keep JavaScript progressive-enhancement only. The page must remain readable and navigable if JavaScript fails.
- Prefer CSS and existing platform capabilities over new dependencies. Do not add a framework, animation package, icon package, or component library without approval.
- Do not make external font/CDN requests a hard dependency. Prefer locally bundled assets when available and a robust system fallback otherwise.
- Optimize images with explicit dimensions/aspect ratios where possible, lazy-load below-the-fold media, and avoid layout shift.
- Do not alter controllers to pass new data. If a desired visual module cannot be built from data already available to the view, simplify the composition rather than expanding backend scope.

## 13. Anti-AI-Slop Quality Gate

The finished site must not resemble a generic AI-generated landing page or an off-the-shelf Tailwind template.

**Strictly avoid:**
- Purple/pink/blue gradient backgrounds used as decoration without brand rationale.
- Glassmorphism, neon glow, glowing borders, blurred floating cards, or excessive drop shadows.
- Repeating the same rounded-card grid in every section.
- Random abstract blobs, decorative 3D objects, meaningless floating chips, and excessive pill badges.
- Overuse of emojis, generic icon grids, or icons that replace clear labels.
- Fake metrics, fake testimonials, invented school claims, placeholder awards presented as real, or fabricated staff/student imagery.
- Huge centered hero text followed by repeated identical feature cards.
- Scroll-triggered animation on every element, animated counters without real data, cursor effects, or constant parallax.
- Excessive gradients, arbitrary accent colors, or a different visual style on each page.

**Required instead:**
- A deliberate editorial grid and clear typographic rhythm.
- Authentic school media only where available.
- Restrained brand colors and consistent controls.
- Varied layouts chosen to fit the content type.
- Precise alignment, intentional whitespace, meaningful image crops, and refined interaction states.
- A complete, coherent experience across all routes, not only a polished homepage.

## 14. Implementation Phases

1. **Audit and foundation:** inspect every existing public/admin view, map current components and states, confirm font/media availability, and establish design tokens and reusable control styles.
2. **Public shell:** refine typography, header, navigation/dropdowns/drawer, page container, footer, and shared components.
3. **Homepage:** implement the editorial hero and differentiated section layouts using only current view data.
4. **Content pages:** refine profile, listing, detail, gallery, SPMB, contact, and search templates.
5. **Admin polish:** refine auth, sidebar, dashboard, lists, forms, statuses, and mobile behavior without changing workflows.
6. **Motion and accessibility:** add purposeful micro-interactions, keyboard/focus handling, reduced-motion support, and responsive refinements.
7. **Verification:** build assets, inspect all existing routes, test all current controls, and resolve visual regressions.

## 15. Acceptance Criteria and Definition of Done

### Visual quality
- [ ] The website has a distinctive editorial identity and no longer looks like minimally styled default Tailwind markup.
- [ ] The homepage has clear hierarchy and varied compositions; sections do not all repeat the same card pattern.
- [ ] Public and admin interfaces feel related but are optimized for their different tasks.
- [ ] Typography, spacing, color, borders, imagery, and states are consistent across routes.
- [ ] The design avoids every prohibited anti-pattern in Section 13.

### Functional preservation
- [ ] All existing public URLs and navigation destinations remain unchanged.
- [ ] All CMS-managed sections still render in their configured order and respect their enabled state.
- [ ] Filters, search, pagination, content links, contact submission, share actions, and gallery preview keep working.
- [ ] Admin authentication, permissions, CRUD actions, publishing workflow, and forms behave exactly as before.
- [ ] No controller, model, migration, database, route, middleware, or business-logic change is included.

### Responsive and accessible behavior
- [ ] All routes pass the viewport checks in Section 10 without horizontal overflow.
- [ ] Dropdowns, drawers, dialogs, forms, and lightbox work by keyboard and touch.
- [ ] Focus states are visible; accessible names and image alt behavior are correct.
- [ ] Reduced-motion preference is respected.
- [ ] Text and controls meet WCAG 2.2 AA contrast expectations.

### Performance and delivery
- [ ] No unnecessary heavy frontend dependency is introduced.
- [ ] Images do not cause major layout shift and below-fold imagery is lazy-loaded where appropriate.
- [ ] `npm run build` completes successfully.
- [ ] Browser console has no new errors or warnings caused by the redesign.
- [ ] A final route-by-route visual QA pass is completed using real CMS content and empty states.

## 16. Required AI Coding Agent Behavior

Before implementation:

1. Read this PRD in full and inspect the existing Laravel conventions, `AGENTS.md`, project skills, all public/admin Blade layouts, shared components, and relevant JavaScript.
2. Inspect and install `unslop-main.zip` only if the archive is present in the workspace. Read its `SKILL.md` and referenced files before applying its guidance. Install it in the correct skill-discovery directory for the active coding agent; preserve its complete internal structure and do not overwrite an existing skill.
3. Create a route/view/component checklist before editing. Identify every existing page and interaction that must be preserved.
4. Implement the redesign in small, coherent frontend-only increments. Reuse the existing app architecture and avoid unnecessary dependencies.
5. After implementation, run the frontend build and perform route-by-route responsive, interaction, accessibility, and visual checks.

If `unslop-main.zip` is missing, do not pretend it was installed. Continue following Section 13 and report that the archive was unavailable.

**Final deliverables:** a complete responsive visual refresh of all existing public and admin views; refined reusable frontend components and styles; accessible, purposeful motion; a successful production asset build; and a concise report of changed frontend files, tests, and any items blocked by unavailable assets/data.
