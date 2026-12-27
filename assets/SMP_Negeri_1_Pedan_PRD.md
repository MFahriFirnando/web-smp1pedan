---
title: "SMP Negeri 1 Pedan Website PRD"
version: "1.0"
date: "2026-12-26"
language: "English"
format: "Markdown"
---

# Product Requirements Document

## School Digital Presence & Content Management Platform
### SMP Negeri 1 Pedan

**One public school website. One secure admin CMS. One source of truth.**

## AI Coding Agent Instructions
- Treat this PRD as the implementation source of truth. Preserve its scope, routes, roles, content fields, workflows, security requirements, and acceptance criteria.
- Build one Laravel application with host-separated public and admin experiences and one shared content database; do not create two disconnected applications.
- Follow the MVP scope and delivery sequence in this document. Do not add unrelated features, arbitrary page-building capabilities, or unapproved integrations.
- The public website and visitor-facing content must use Indonesian. This PRD is written in English for implementation.
- Do not invent school facts, statistics, achievements, leadership details, programs, contacts, partner relationships, or brand assets. Use clearly marked placeholders until an authorized school representative verifies them.
- Enforce authentication, authorization, privacy, and validation server-side. Front-end visibility is never a security boundary.
- Where a decision is explicitly open, retain the recommended default and mark the decision for stakeholder confirmation; do not silently convert assumptions into verified facts.

*Prepared as an implementation-ready product specification based on the supplied school website references and the proposed Laravel platform concept.*

|**DOCUMENT CONTROL**|**VALUE**|
|----------------------|----------------------------------------------------------------------------------|
|Version|1.0 — Proposed baseline|
|Date|26 December 2026|
|Product owner|SMP Negeri 1 Pedan (to be appointed)|
|Delivery model|Single Laravel application with public and admin domain contexts|
|Public domain|Proposed: smpnegerisatupedan.sch.id (availability and ownership to be confirmed)|
|Admin domain|Proposed: admin.smpnegerisatupedan.sch.id|
|Status|For stakeholder review and scope approval|

> **Important validation note:** This PRD distinguishes reference observations from proposed requirements. Historical program claims, school statistics, contact details, visual identity assets, current leadership, facilities, achievements, and admission information must be confirmed by the school before publication.

# Document Map
- 1\. Executive Summary
- 2\. Reference Analysis and Product Decisions
- 3\. Product Goals, Success Metrics, and Non-Goals
- 4\. Users, Personas, and Permissions
- 5\. Information Architecture and Sitemap
- 6\. Public Website Requirements
- 7\. Activity Publishing Center
- 8\. Admin CMS Requirements
- 9\. Editorial Workflow and Content Lifecycle
- 10\. Content Model and Data Requirements
- 11\. UX and Visual Design Specification
- 12\. Security and Privacy Requirements
- 13\. Technical Architecture
- 14\. Non-Functional Requirements
- 15\. Analytics, SEO, and Discoverability
- 16\. Acceptance Criteria and Definition of Done
- 17\. MVP Scope and Release Roadmap
- 18\. Risks, Dependencies, and Open Decisions
- Appendix A. Requirement Priority Legend
- Appendix B. Reference Sources

*How to use this document: Product owners should approve scope, content owners should validate all school facts, designers should use Sections 5 and 11, and engineers should use Sections 6–16 as the implementation baseline.*

# 1. Executive Summary

## 1.1 Product Overview

The product is a centralized digital platform for SMP Negeri 1 Pedan. It combines a public-facing school website with a private administrative CMS. The public website communicates the school’s identity and value; the CMS gives authorized school personnel control over the content shown to the public.

The two websites must be separate in presentation and access, but connected through one application and shared content database. The public domain must never expose administrative functions. The admin subdomain must require authentication and authorization for every protected operation.

|**Surface**|**Primary purpose**|**Audience**|**Core capabilities**|
|-----------------|-----------------------------------------|-------------------------------------------------------------------|------------------------------------------------------------------------------------------------------------------|
|Main domain|Inform, represent, and build trust|Students, parents, alumni, prospective families, partners, public|School profile, programs, achievements, activities, news, announcements, gallery, admission information, contact|
|Admin subdomain|Create and manage the public experience|Super admins, school admins, editors, contributors|Dashboard, page sections, activities, posts, achievements, media, menus, SEO, users, approvals, audit logs|

## 1.2 Product Vision

> **Product vision:** Make the school’s digital presence the trusted, current, and well-organized source of information about who the school is, what it offers, what its students achieve, and what happens in its learning community.

## 1.3 The Core Product Promise
- Visitors can understand the school and find current information without navigating unrelated blogs or outdated announcements.
- School staff can publish a complete activity article with photos and a shareable URL without developer assistance.
- Homepage sections, navigation, profile data, and featured content can be updated through controlled CMS interfaces.
- Every public content item has an owner, a status, publication metadata, and a manageable lifecycle.
- Administrative access is restricted, auditable, and protected with strong authentication and authorization.

## 1.4 Product Scope at a Glance

|**In scope for the product**|**Explicitly out of scope for the initial release**|
|---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|
|Public school website; secure admin CMS; content authoring and publishing; activity detail pages; announcements; achievements; programs; profile; gallery; media management; role-based access; SEO; audit logs; backups.|Student information system; grades and report cards; attendance; financial/payment processing; full PPDB application and selection engine; public social network; public comments; native mobile application; unrestricted drag-and-drop site builder.|

# 2. Reference Analysis and Product Decisions

## 2.1 WordPress Reference: Existing School Website

The supplied WordPress website presents a school name and tagline, a basic homepage, a profile/about page, a gallery, announcements, and contact information. Its visible homepage includes older admission information and archive references. The profile text discusses historical school development, educational standards, bilingual/featured classes, technology-based learning, laboratories, staff development, and academic and non-academic achievements \[R1–R4\].

|**Observed pattern**|**What it tells us**|**Required product response**|
|-----------------------------------|-----------------------------------------------------------------------------------------|-----------------------------------------------------------------------------------|
|School identity and tagline|The school has an existing brand expression that should be preserved if still approved.|Provide editable school name, logo, tagline, hero message, and footer identity.|
|Profile / about narrative|There is historical institutional content worth retaining.|Provide structured profile pages with review dates and content ownership.|
|Gallery|Visual documentation is already part of the school’s online presence.|Create reusable media assets, albums, captions, and activity-linked galleries.|
|Announcements and admission posts|Time-sensitive information can remain visible long after it expires.|Add expiry dates, archive states, and clear “current” versus “archive” labels.|
|Contact details and form|Visitors need a direct way to contact the school.|Provide verified contact details, accessible form, map link, and spam protection.|

## 2.2 Blogger Reference: Activity-Specific Publishing

The supplied Blogger profile lists multiple school-related publication destinations and titles, including KAT 2026, cultural literacy, school anniversary, Teacher’s Day, OSIS inauguration, Pramuka, class meeting, MPLS, and SPMB. This demonstrates that the school publishes information about many distinct activities and projects \[R5\]. Individual blogs could not be inspected in the available browsing session; therefore, the PRD does not assume their article layouts or publishing controls.

> **Key insight:** The school needs the flexibility of a blog editor but not the fragmentation of multiple blogs. Each activity should become an article inside one centralized platform, with its own permanent URL, images, category, date, author, and share actions.

## 2.3 Product Decisions Derived from the References

|**Decision**|**Rationale**|
|--------------------------------------------------------|--------------------------------------------------------------------------------------------------------------------|
|Consolidate all content under one main domain.|Avoid fragmented publication destinations and make the official website the source of truth.|
|Create dedicated content types.|Activities, achievements, announcements, programs, and profile pages have different fields and presentation needs.|
|Provide an editorial experience similar to Blogger.|Users should compose content, insert images, preview, save drafts, schedule, and publish without writing code.|
|Build a reusable media library.|An image uploaded once can be reused in an article, gallery, or homepage feature where permitted.|
|Keep historical content but label it clearly.|Old admission notices and historical claims must not be mistaken for current information.|
|Make homepage composition configurable, not arbitrary.|Editors can reorder and enable approved sections without breaking the design system.|

## 2.4 Content Verification Rules
- The tagline “Kami Berusaha Menjadi Yang Terdepan!” is a reference observation, not an automatically approved final brand statement.
- Historical claims about school standards, bilingual classes, accreditation, or facilities must be checked with the school before being displayed as current facts.
- All contact details, leadership information, statistics, partner logos, and current programs must be confirmed by an authorized school representative.
- Old PPDB/SPMB notices must be migrated as archives and must never be presented as active admissions information.
- Names, photographs, certificates, and personal information of students must be published only after the school has confirmed the lawful basis, consent/authorization, and publication policy.

# 3. Product Goals, Success Metrics, and Non-Goals

## 3.1 Product Goals
- G1 — Establish a credible digital identity: visitors can understand the school’s history, educational direction, strengths, and official contact information.
- G2 — Demonstrate school value with evidence: achievements, programs, facilities, student work, and partnerships are presented as verifiable content.
- G3 — Centralize publishing: all activity reports, announcements, news, and galleries are managed from one admin system.
- G4 — Reduce publishing friction: a trained contributor can create and submit an activity article without developer support.
- G5 — Improve information freshness: outdated notices can be expired or archived, while current information is clearly identified.
- G6 — Protect administrative access and student-related information: permissions, audit trails, secure media handling, and privacy controls are built in.

## 3.2 Success Metrics (Initial Targets)

Targets below are proposed product targets. Baselines should be established during the first 30 days after launch and targets may be adjusted with school stakeholders.

|**Metric**|**Initial target**|**Measurement**|
|-----------------------|-------------------------------------------------------------------------------------------------------|-------------------------------------------------|
|Publishing turnaround|A standard activity post can be drafted and published in ≤10 minutes after assets and copy are ready.|Usability test with 3–5 school contributors.|
|Admin independence|At least 90% of routine content updates completed without developer involvement.|CMS support log / monthly admin survey.|
|Content freshness|100% of time-bound notices have a review or expiry date.|CMS content audit.|
|Activity coverage|At least 80% of school-wide events selected by the school are documented on the website.|Editorial calendar versus published activities.|
|Broken-link rate|Less than 1% of monitored internal links are broken.|Automated link checks.|
|Core page performance|Target LCP ≤2.5s, INP ≤200ms, CLS ≤0.1 at the 75th percentile where field data is available.|Real-user monitoring / Lighthouse during QA.|
|Admin security|100% of privileged accounts use MFA; all admin changes are logged.|Security configuration and audit-log review.|
|Availability|Target 99.5% monthly service availability, excluding approved maintenance.|Uptime monitoring.|

## 3.3 Non-Goals for MVP
- The platform is not a full student academic information system (SIS).
- The platform will not manage grades, attendance, class schedules, payroll, or school finance.
- The platform will not build or replace a full SPMB/PPDB registration and selection engine.
- The platform will not automatically post to Instagram, Facebook, or other social platforms in MVP; it will provide shareable URLs and native share links.
- The platform will not allow arbitrary code injection or unrestricted page construction by content editors.
- The platform will not publicly expose sensitive student lists, identity numbers, addresses, grades, or private admission results.

# 4. Users, Personas, and Permissions

## 4.1 Public Audience Personas

|**Persona**|**Primary need**|**Expected experience**|
|-------------------------------|------------------------------------------------------------------------------------------------------------------|----------------------------------------------------------------------------------------------------|
|Prospective parent / guardian|Understand school quality, learning environment, programs, admission information, and how to contact the school.|Clear homepage, school profile, program and facility pages, current SPMB information, contact CTA.|
|Student / prospective student|Discover activities, competitions, student work, achievements, and school life.|Visual activity feed, gallery, achievement highlights, mobile-friendly pages.|
|Alumni|Reconnect with the school and see current activities and achievements.|News and activity archive, alumni stories, shareable article links.|
|Community / partner|Verify the school’s identity and find collaboration or contact information.|Official profile, partnership information, achievements, verified contact details.|

## 4.2 Admin Personas

|**Role**|**Typical user**|**Primary responsibilities**|
|-----------------------|------------------------------------------------|----------------------------------------------------------------------------------------------------------------|
|Super Administrator|Designated school IT lead / system owner|Manage administrators, roles, security policies, all content, settings, domains, integrations, and audit logs.|
|Website Administrator|School website operator|Manage most public content, menus, homepage composition, media, and publication settings.|
|Editor / Approver|Humas, vice principal, or designated reviewer|Review submissions, edit content, approve, publish, unpublish, and archive within assigned scope.|
|Contributor|Teacher, activity coordinator, or staff member|Create and edit own drafts, upload allowed media, submit for review, and see own submission status.|
|Admissions Manager|SPMB / PPDB team member|Manage admission information, timelines, downloadable documents, and external registration links.|
|Read-only Auditor|Authorized leadership reviewer|View content records, statuses, and activity logs without changing data.|

## 4.3 Permission Matrix

Permissions must be checked server-side on every request. Hiding a button in the interface is not sufficient authorization.

|**Capability**|**Super Admin**|**Admin**|**Editor**|**Contributor**|**Admissions**|**Auditor**|
|-----------------------------|-----------------|------------|----------------|-----------------|----------------|-------------|
|View admin dashboard|Yes|Yes|Yes|Limited|Yes|Read-only|
|Manage users and roles|Yes|No|No|No|No|No|
|Manage global site settings|Yes|Limited|No|No|No|No|
|Create content|Yes|Yes|Yes|Own scope|SPMB only|No|
|Edit any content|Yes|Yes|Assigned scope|Own drafts|SPMB only|No|
|Approve / publish|Yes|Yes|Yes|No|SPMB scope\*|No|
|Manage media library|Yes|Yes|Yes|Upload / own|Assigned scope|View only|
|View audit logs|Yes|Limited|No|No|No|Yes|
|Delete permanently|Yes|Restricted|No|No|No|No|

*\*Admissions publication authority should be explicitly assigned by the Super Administrator. Default policy: an Admissions Manager can prepare and submit content; publication requires an Editor or Administrator approval.*

## 4.4 Account Governance
- No public self-registration for admin accounts.
- Admin accounts are created by a Super Administrator or an approved account provisioning process.
- Each person uses an individual account; shared administrator credentials are prohibited.
- Access is assigned by role and, where needed, by content scope or category.
- Accounts must be disabled promptly when staff responsibilities end or access is revoked.
- Privileged accounts must use multi-factor authentication (MFA). MFA for all CMS accounts is strongly recommended.

# 5. Information Architecture and Sitemap

## 5.1 Public Website Sitemap

```text
MAIN DOMAIN
├── / Home
├── /profil School Profile
│ ├── /sejarah History
│ ├── /visi-misi Vision, Mission & Values
│ ├── /identitas School Identity & Facts
│ ├── /struktur Organization Structure
│ ├── /guru-staf Teachers & Staff (optional)
│ └── /fasilitas Facilities
├── /keunggulan School Advantages
├── /program Programs
│ └── /program/{slug} Program Detail
├── /prestasi Achievements
│ └── /prestasi/{slug} Achievement Detail
├── /kegiatan Activities & Events
│ ├── /kegiatan/{slug} Activity Detail (shareable URL)
│ └── /agenda Upcoming Events (optional MVP+)
├── /berita News & Articles
│ └── /berita/{slug} Article Detail
├── /pengumuman Official Announcements
│ └── /pengumuman/{slug} Announcement Detail
├── /galeri Photo & Video Gallery
│ └── /galeri/{slug} Album Detail
├── /spmb Admission Information
├── /alumni Alumni Stories (phase 2)
├── /kontak Contact & Location
├── /kebijakan-privasi Privacy Notice
└── /pencarian Search Results
```

## 5.2 Admin CMS Sitemap

```text
ADMIN SUBDOMAIN (AUTHENTICATED)
├── /login Secure Login
├── /mfa MFA Challenge / Enrollment
├── /dashboard Overview & Editorial Activity
├── /content
│ ├── /activities Activity Manager
│ ├── /news News Manager
│ ├── /announcements Announcement Manager
│ ├── /achievements Achievement Manager
│ ├── /programs Program Manager
│ ├── /pages Page & Section Manager
│ ├── /galleries Gallery Manager
│ └── /admissions SPMB Content Manager
├── /media Media Library
├── /navigation Menus & Footer
├── /homepage Homepage Composer
├── /users User & Role Management (restricted)
├── /audit-logs Audit Trail (restricted)
├── /settings Site, SEO, Security & Integrations
└── /profile Personal Account & MFA
```

## 5.3 Navigation Rules
- Public navigation should contain no more than 7 top-level items on desktop. Group related links under dropdowns where needed.
- Primary navigation recommendation: Beranda, Profil, Keunggulan, Program, Prestasi, Kegiatan, Informasi, and a visually distinct SPMB link. Final labels should use Indonesian on the live site.
- The mobile navigation must be a clear full-height or compact drawer with visible close control and keyboard focus management.
- Every detail page must provide a breadcrumb trail and a clear return path to its parent archive.
- Admin navigation should be task-oriented and grouped by content, media, website configuration, and access management.

# 6. Public Website Requirements

## 6.1 Global Public Website Requirements

|**ID**|**Requirement**|**Priority**|
|---------|-----------------------------------------------------------------------------------------------------------------|--------------|
|PUB-001|The public website shall be accessible without login and shall not expose CMS routes or administrative data.|Must|
|PUB-002|The interface shall be responsive across mobile, tablet, laptop, and desktop viewports.|Must|
|PUB-003|The public website shall use Indonesian for visitor-facing copy in the initial release.|Must|
|PUB-004|All content pages shall have a unique canonical URL, page title, meta description, and social sharing metadata.|Must|
|PUB-005|The header, navigation, footer, typography, cards, and buttons shall use a consistent design system.|Must|
|PUB-006|Every archive page shall support pagination and relevant filters or search.|Must|
|PUB-007|The site shall show clear empty states when no content exists in a category.|Must|
|PUB-008|Only published and non-expired content shall be visible in public listings.|Must|
|PUB-009|Public images shall use responsive sizes and optimized formats.|Must|
|PUB-010|The public website shall include a privacy notice and contact information.|Must|

## 6.2 Homepage — Editorial Landing Page

The homepage is the school’s primary brand and discovery page. It must feel like a carefully edited school publication rather than a generic SaaS landing page. The design should combine institutional credibility with authentic photography and a clear content hierarchy.

### Recommended section order

|**Order**|**Section**|**Content and behavior**|
|-----------|-----------------------------------|-------------------------------------------------------------------------------------------------------------------------------------------------------------------|
|1|Header / navigation|School logo, name, primary navigation, SPMB CTA. Sticky on scroll only if it does not consume excessive mobile space.|
|2|Hero|Real school photograph or approved event photograph; concise headline, supporting statement, primary and secondary CTA. Hero image and text editable through CMS.|
|3|School facts strip|Verified indicators only: years established, student count, teacher count, programs, or achievements. Hide any metric without validated data.|
|4|School introduction|Short overview, leadership message or profile excerpt, and link to full profile.|
|5|Why this school / advantages|Three to six evidence-based advantages, each linked to detail or supporting content.|
|6|Featured programs|Program cards with category, short description, image, and detail link.|
|7|Achievement spotlight|One featured achievement plus a small list of recent achievements; link to full archive.|
|8|Latest activities|Three to six latest published activity cards; latest activity data is pulled dynamically.|
|9|Upcoming agenda|Optional module for confirmed future events; hide if no upcoming events are published.|
|10|Facilities / learning environment|A curated image strip or editorial split layout, linked to facilities page.|
|11|Community / alumni story|One or two approved testimonials or alumni stories; optional if validated content is unavailable.|
|12|SPMB CTA|Current admission cycle, important dates, requirements summary, and official registration link. Never show expired cycle as active.|
|13|Partners|Approved partner logos and names with meaningful alt text.|
|14|Footer|Address, contact, map link, social profiles, key links, legal links, copyright.|

### Homepage behavior requirements
- Homepage sections can be enabled, disabled, reordered within approved layout slots, and edited through the CMS.
- Editors can choose which achievement, program, activity, image, or announcement is featured.
- Latest activities and announcements are data-driven; staff must not manually duplicate the same item in the homepage editor.
- If a section has no eligible content, it should be hidden or show an intentional empty state, not an empty card grid.
- All CTAs must point to a valid page or configured external URL. The CMS must warn on an empty or invalid destination.
- Hero content should have one clear primary CTA. Avoid multiple competing buttons or text-heavy overlays.

## 6.3 School Profile

The profile section explains the school’s identity and background. It should be structured into manageable modules rather than one very long unformatted page.

|**Subsection**|**Required content**|
|-------------------------|-------------------------------------------------------------------------------------------------------------------------------------|
|Overview|Official name, school identity, address, short introduction, official tagline if approved.|
|History|Milestones and historical narrative, with year and source/verification notes where appropriate.|
|Vision, mission, values|Approved official wording, displayed with accessible headings.|
|Leadership|Principal’s approved name, photo, position, and message; historical leaders should be clearly identified as historical.|
|Organization|Organization chart or structured list; accessible text alternative must be provided.|
|Facilities|Facility name, approved photographs, function, and relevant details.|
|Teachers and staff|Optional directory; publish only approved professional information.|
|Identity and facts|NPSN or other official identifiers only when verified and approved for public display; accreditation and status with evidence/date.|

## 6.4 School Advantages

The advantages page must answer “What makes this school distinctive?” Each advantage needs evidence rather than generic marketing claims.
- Academic and learning support
- Student character, leadership, and discipline
- Digital literacy, technology, or innovation
- Arts, sports, and extracurricular development
- Teacher capability and learning environment
- Community, industry, or institutional partnerships (where applicable)

Each advantage record should include a title, concise explanation, image/icon, supporting achievement or program references, display order, and publication status.

## 6.5 Programs

Programs provide detail on ongoing or recurring educational and extracurricular initiatives. Program records must distinguish an active program from a historical program.

|**Field**|**Description**|
|-----------------------------------|---------------------------------------------------------------------------------------------------------------------|
|Program title and slug|Unique title and URL-friendly identifier.|
|Program category|Academic, character, literacy, technology, extracurricular, environmental, partnership, or school-defined category.|
|Summary and full description|Short card summary and long-form detail.|
|Objective and target participants|What the program aims to achieve and whom it serves.|
|Schedule / implementation period|Date or recurring schedule when confirmed.|
|Images and supporting documents|Approved photos, downloadable documents, or embedded media.|
|Outcomes / evidence|Results, participation evidence, or related achievements where verified.|
|Status|Planned, active, completed, paused, or archived.|

## 6.6 Achievements

Achievements must be treated as structured records, not just free-text news. This enables filters and credible proof of school performance.
- Fields: achievement title, recipient/student/team, category, competition/event, organizer, level, award/rank, date achieved, year, description, evidence media, related program/activity, verification status, and publication status.
- Filters: academic/non-academic, level (school, district, province, national, international), year, and category.
- Featured achievements can appear on the homepage; all approved achievements appear in the archive.
- Certificates may be uploaded as evidence, but personal identifiers and unnecessary student data should be redacted before public release.
- Rank labels must be accurate; avoid converting participation into an award or claiming a result that has not been verified.

## 6.7 Activities and Events

The activities section is the primary public documentation channel and the most important differentiator from the current fragmented publishing pattern. See Section 7 for its detailed requirements.

## 6.8 News and Announcements

News articles are editorial updates; announcements communicate actionable official information. They must be separate content types so the UI can display status, urgency, and expiry correctly.

|**Content type**|**Required behavior**|
|------------------|----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|
|News|Editorial article with title, summary, body, cover image, author, category, tags, publication date, and related links.|
|Announcement|Official notice with title, body, audience, effective date, expiry date, attachment, priority label, and issuing department. Expired notices automatically leave current announcement areas and move to the archive.|

## 6.9 Gallery
- Gallery landing page supports photo and video albums with title, category, date, cover, and short description.
- Album detail provides a responsive grid, accessible captions, and a lightbox with keyboard controls.
- Gallery items can be linked to an activity, program, achievement, or news article.
- Images must have editable alt text or be marked decorative where appropriate.
- Videos should be embedded from approved hosting where possible; do not upload large video files directly to the application server without an approved media-storage plan.

## 6.10 SPMB / Admission Information

The initial product provides an information hub, not a full admissions transaction system. The page must show only the currently approved admission cycle and clearly label historical archives.
- Cycle/year, official registration link, schedule, eligibility, required documents, selection stages, contact information, FAQ, and downloadable official guide.
- Each admission item must have a validity period and an explicit current/archived state.
- External registration links must be editable and opened safely with an indication that the visitor is leaving the school website.
- Never publish full lists containing student names plus sensitive identifiers, contact details, addresses, grades, or other private admission data on a public page.
- Where individual results must be communicated, use an approved protected external system rather than an unrestricted public list.

## 6.11 Contact

The contact page must display verified address, email, telephone, office hours where approved, map link/embed, social media, and an accessible contact form. Form submissions must be rate-limited, protected from spam, and routed to an approved school mailbox. The form must show a clear success or error state and must not expose submissions publicly.

# 7. Activity Publishing Center

> **Critical product requirement:** A school staff member must be able to create one activity article, publish it once, and automatically make it available in the activity archive, relevant category page, homepage latest-activity module, and shareable detail URL. No separate blog or manual homepage duplication should be necessary.

## 7.1 Activity Archive — Public Page

Route: /kegiatan
- Provide an editorial page header with title, short explanation, and optional featured activity.
- Show a searchable card grid with cover image, category, activity title, date, one- to two-line summary, and “Read more” action.
- Provide category filters such as Academic, Student Organizations, Extracurricular, Competitions, Workshops, Literacy, Culture, Social and Environment, School Ceremonies, and Other. Categories must be managed by admins.
- Provide year filtering and keyword search. Filters must be reflected in query parameters so results can be linked or revisited.
- Provide pagination or “Load more” with crawlable page links. Do not load the entire archive at once.
- Separate upcoming events from completed activity reports when future dates are used.
- Allow editors to mark an activity as featured without changing its chronological publication date.

## 7.2 Activity Detail Page

Route pattern: /kegiatan/{slug}

|**Element**|**Requirement**|
|-----------------------|--------------------------------------------------------------------------------------------------------|
|Breadcrumb|Home \> Kegiatan \> Category \> Activity title.|
|Header|Category, title, date of event, publication date, location, author/department where approved.|
|Cover image|High-quality, responsive, with meaningful alt text and focal point.|
|Article body|Rich text with headings, paragraphs, lists, links, image blocks, and optional embedded video.|
|Documentation gallery|Multiple images with captions; each image can open in an accessible lightbox.|
|Event facts|Optional structured block for date, time, venue, organizer, participants, and target audience.|
|Related content|Related activity, achievement, program, or news based on explicit editor selection or shared category.|
|Sharing|Copy link, WhatsApp share, and native device share where supported.|
|SEO / social preview|Open Graph title, description, image, canonical URL, and social preview metadata.|
|Footer navigation|Previous/next activity or return to archive.|

## 7.3 Admin Activity Creation Form

The activity editor should resemble a modern blog editor, but with a guided form and clear content structure.

|**Field**|**Type / rules**|**Required**|
|-----------------------------|-------------------------------------------------------------------------------------|--------------|
|Activity title|Single-line text; 10–120 characters; unique slug generated from title but editable.|Yes|
|Short summary|Plain text; recommended 120–180 characters.|Yes|
|Category|Admin-managed taxonomy; one primary category, optional tags.|Yes|
|Event date/time|Date/time or date range; distinct from publication date.|Yes|
|Location|Plain text or approved venue selection.|Recommended|
|Organizer / department|Select or text field; only approved names shown publicly.|Recommended|
|Cover image|Upload from media library or select existing media; focal point and alt text.|Yes|
|Article body|Rich-text editor with safe formatting and media blocks.|Yes|
|Photo gallery|Multiple media selection with drag-to-reorder and captions.|Optional|
|Video URL|Allowlisted provider URL; do not accept arbitrary embed HTML.|Optional|
|Related achievement/program|Searchable relation to existing content.|Optional|
|SEO title/description|Defaults from title/summary; override available.|Optional|
|Publication settings|Draft, submit for review, schedule, publish, unpublish, archive.|Yes|

## 7.4 Sharing Behavior
- Each published activity must have a permanent public URL and canonical metadata.
- Copy Link must copy the canonical public URL and show non-blocking confirmation.
- WhatsApp share must use a prefilled title and URL; message text must be editable before sending by the user.
- Native Web Share API may be used on supported devices; a fallback share/copy interface must remain available.
- Social media auto-publishing is not required in MVP and must not be implied by a generic share button.
- Unpublished or preview URLs must never be shareable as public content. Preview links must be signed, time-limited, and available only to authorized reviewers.

## 7.5 Activity Acceptance Criteria
- Given an authorized contributor, when they complete required fields and save, the activity is stored as a draft and is not publicly visible.
- Given a contributor, when they submit a draft, its status becomes “In Review” and assigned editors can see it in their review queue.
- Given an editor, when they approve and publish, the activity appears in /kegiatan and the homepage latest-activity module without manual duplication.
- Given a published activity, when a visitor opens its detail URL, all approved content and media render correctly on mobile and desktop.
- Given a visitor, when they use Copy Link or WhatsApp Share, the canonical public URL is used.
- Given an editor, when they unpublish an activity, the public URL returns a safe not-found or unpublished response to public visitors and the record remains in the CMS.
- Given an expired or archived activity, it remains searchable in the archive if archive visibility is enabled, but it is no longer featured as current content.

# 8. Admin CMS Requirements

## 8.1 Admin Design Principles
- Task-first navigation: create, review, publish, and maintain content with minimal clicks.
- One consistent editing model across activities, news, announcements, achievements, and programs.
- Clear statuses and next actions: users must understand what is draft, in review, scheduled, published, rejected, or archived.
- Progressive disclosure: show essential fields first and advanced SEO/settings in collapsible sections.
- Safe defaults: draft by default, no automatic public publishing by contributors, and no destructive action without confirmation.
- Fast feedback: autosave indicator, validation near the field, upload progress, and explicit publish confirmation.

## 8.2 Dashboard

The dashboard must answer four questions immediately: What is published? What needs my attention? What content is performing? What can I create next?

|**Dashboard module**|**Required display**|
|-------------------------|--------------------------------------------------------------------------------------------------------------------------------------|
|Welcome / quick actions|Role-aware greeting and buttons for New Activity, New News, New Announcement, Add Achievement.|
|Content overview|Counts for drafts, in-review, scheduled, published, and archived content.|
|Review queue|Items awaiting the current user’s action, ordered by submission time and priority.|
|Recent activity|Recent edits and publishing actions with actor, item, and timestamp.|
|Publishing calendar|Optional calendar view of scheduled activities and announcements.|
|Site health|Backup status, storage warning, broken links, pending updates, and security alerts; restrict technical details to authorized admins.|
|Analytics snapshot|Page views and top public content where analytics integration is configured.|

## 8.3 Content Managers

### Activities

Create/edit activity articles, manage categories, set event date and location, add photos/videos, preview, submit, schedule, publish, archive.

### News

Create editorial posts with categories, tags, author, cover image, body, related content, and SEO.

### Announcements

Create time-bound notices with urgency, effective date, expiry date, audience, attachments, and current/archive behavior.

### Achievements

Create structured achievement entries and connect recipients to events/programs where approved.

### Programs

Manage programs with objective, audience, schedule, outcomes, and activity/achievement relations.

### Pages and sections

Edit approved profile pages and homepage section content using structured fields and controlled section templates.

### Galleries

Create albums, assign category and date, add/reorder media, captions, and related activity.

### SPMB

Manage the active admission cycle, official links, schedule, eligibility, requirements, FAQ, and archived cycles.

## 8.4 Homepage Composer

The homepage editor should be a controlled section-based composer, not an unrestricted drag-and-drop builder. The design system defines available section types and responsive behavior.
- Enable/disable approved sections.
- Reorder sections with drag handles and an accessible keyboard alternative.
- Edit section heading, intro copy, CTA label, CTA destination, and section-specific options.
- Select featured records from existing content instead of copying text and images.
- Preview desktop, tablet, and mobile variants before saving/publishing.
- Support draft changes and a “Publish homepage changes” action with confirmation.
- Prevent deletion of system-required sections such as navigation, core footer, and privacy links.

## 8.5 Page Builder Boundaries

> **Design guardrail:** Do not build a general-purpose page builder that allows arbitrary HTML, CSS, JavaScript, or free-positioned widgets. Use a curated set of school-branded blocks (hero, text/image split, feature cards, statistics, achievement highlight, activity grid, gallery, CTA, logos, FAQ) with fixed responsive rules. This prevents inconsistent “slop” and protects layout quality.

## 8.6 Media Library
- Central library with folders or collections, search, filters, upload date, media type, dimensions, file size, uploader, and usage references.
- Generate thumbnails and responsive image variants on upload; preserve the original according to storage policy.
- Support JPEG, PNG, WebP, and approved formats; SVG upload must be restricted to trusted administrators and sanitized or disallowed.
- Validate actual file content (MIME/magic bytes), not just extension; enforce file-size and image-dimension limits.
- Allow alt text, caption, credit/source, and optional copyright/consent note.
- Warn before deleting an asset referenced by published content; block deletion or require replacement when in use.
- Never expose private documents or draft-only media through public storage URLs.

## 8.7 Navigation, Footer, and Global Settings
- Allow admins to edit labels, order, visibility, and internal/external destinations for approved menu items.
- Provide a preview of desktop and mobile navigation before applying changes.
- Footer settings include address, official contact, social URLs, map destination, quick links, and legal links.
- Global settings include school name, logo, favicon, approved tagline, default SEO values, timezone (Asia/Jakarta), contact mailbox, and social profiles.
- Changes to critical settings should be logged and may require Super Administrator permission.

## 8.8 Search, Filters, and Bulk Actions
- All content managers must support search by title and filter by status, category, date, author, and publication period where relevant.
- Bulk actions may include archive, assign category, or change featured status where permissions allow.
- Bulk delete must not be available to contributors and should require confirmation plus audit logging.
- Filters and search state should remain stable when a user opens an item and returns to the list.

# 9. Editorial Workflow and Content Lifecycle

## 9.1 Standard Lifecycle

> Draft → In Review → Approved → Scheduled → Published → Archived
> ↘ Rejected / Needs Changes
> Published → Unpublished (retained in CMS) → Draft or Archived

|**Status**|**Meaning**|**Public visibility**|**Allowed next action**|
|---------------|----------------------------------------|---------------------------------------|--------------------------------------------------------|
|Draft|Work in progress; not submitted.|No|Edit, preview, submit for review, delete if permitted.|
|In Review|Submitted for editorial check.|No|Approve, request changes, reject, assign reviewer.|
|Needs Changes|Reviewer returned content to author.|No|Edit and resubmit.|
|Approved|Reviewed and ready to publish.|No|Publish now or schedule.|
|Scheduled|Approved with future publication time.|No, until publish time|Reschedule, cancel schedule.|
|Published|Live on the public website.|Yes|Edit, unpublish, archive.|
|Unpublished|Removed from public view but retained.|No|Edit, resubmit, republish if approved.|
|Archived|Retained as historical content.|Only if archive visibility is enabled|Restore or permanently delete by authorized admin.|

## 9.2 Review and Publication Rules
- Contributors may create and edit their own drafts but cannot publish unless explicitly granted additional permission.
- Editors can review and approve content within their assigned scope.
- Published content edits must create a revision record and record the editor and timestamp.
- High-impact content types (official announcements, admission information, leadership/profile claims) should require an approver.
- Scheduled publication must use the configured Asia/Jakarta timezone and display the timezone next to the scheduled time.
- If a scheduled item fails to publish, the system must log the error and alert an administrator.
- Content must not be deleted permanently as the default action. Archive or unpublish is preferred.

## 9.3 Revision History

The CMS should preserve a revision history for published content. Admins should be able to inspect who changed what and when, compare relevant revisions, and restore a previous version if needed. Revision history must not expose private drafts or unauthorized data to public visitors.

## 9.4 Editorial Quality Checklist
- Correct title, date, category, spelling, and names.
- Images are authorized for publication and have appropriate alt text/captions.
- No private student information or sensitive document is exposed.
- All links and attachments work.
- Content is factual and has been checked by the responsible school unit.
- SEO title, summary, and cover image are present.
- Publication status and expiry date are appropriate.

# 10. Content Model and Data Requirements

## 10.1 Core Entities

|**Entity / table**|**Purpose**|**Key fields (indicative)**|
|---------------------------|--------------------------------|-----------------------------------------------------------------------------------------------------------------------|
|users|Admin accounts|name, email, password_hash, status, last_login_at, mfa_enabled, created_at|
|roles / permissions|Role-based access control|name, permission_key, scope, guard|
|school_profile|Core school identity|official_name, tagline, logo_media_id, address, phone, email, principal_name, verified_at|
|pages|Static / structured pages|title, slug, page_type, status, seo_title, seo_description, published_at|
|page_sections|Reusable page modules|page_id, section_type, content_json, display_order, enabled|
|activities|Activity reports / events|title, slug, summary, body, category_id, event_start_at, event_end_at, location, cover_media_id, status, published_at|
|posts|News articles|title, slug, summary, body, category_id, author_id, cover_media_id, status, published_at|
|announcements|Official notices|title, body, priority, audience, effective_at, expires_at, attachment_media_id, status|
|achievements|Structured achievement records|title, recipient, category, level, rank, organizer, achieved_at, evidence_media_id, verified_by|
|programs|School programs|title, slug, category, objective, audience, schedule, status, outcomes|
|categories / tags|Content taxonomy|name, slug, content_type, parent_id, color/label (optional)|
|media|File metadata|disk, path, mime_type, size, width, height, alt_text, caption, uploader_id, visibility|
|galleries / gallery_items|Albums and media ordering|title, slug, category_id, event_date, cover_media_id; media_id, caption, sort_order|
|menu_items|Public navigation|label, url, parent_id, position, visibility, target|
|site_settings|Global configuration|key, value, group, updated_by|
|revisions|Content change history|content_type, content_id, version, payload, changed_by, changed_at|
|audit_logs|Security and admin events|actor_id, action, subject_type, subject_id, IP, user_agent, timestamp, metadata|

## 10.2 Data Modeling Rules
- Use stable primary keys and unique slugs. Slugs must be normalized and collision-safe.
- Keep event date separate from publication date. An activity may happen before it is written up.
- Keep content status separate from visibility/featured flags.
- Use foreign-key relations for media, category, author, and related content rather than copying duplicated values.
- Use soft deletes or archival states for editorial content; permanent deletion should be restricted.
- Store timestamps in UTC where appropriate and render dates in Asia/Jakarta.
- Use a single consistent audit trail for security-relevant administrative changes.
- For pages, prefer typed JSON section payloads validated against known schemas rather than arbitrary HTML blobs.

## 10.3 Search and Indexing

The initial release can use database full-text or indexed search appropriate to the chosen database. Search should index public title, summary, body, tags, and category. Private drafts and admin-only metadata must never be included in public search. Search results must respect publication and expiry rules.

# 11. UX and Visual Design Specification

> **Visual quality standard:** The interface should look like a carefully art-directed school publication, not a generic template, AI-generated landing page, or off-the-shelf admin theme. Use real school photography, a restrained design system, strong typography, varied editorial layouts, and consistent spacing. Avoid decorative effects that do not improve comprehension.

## 11.1 Brand and Art Direction

Design direction: “Modern Institutional Editorial”. The public site should feel welcoming, credible, contemporary, and recognizably connected to SMP Negeri 1 Pedan. The admin CMS should feel calm, precise, and operationally clear.

|**Design dimension**|**Specification**|
|----------------------|---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|
|Brand colors|Extract primary and secondary colors from the school’s approved logo and identity guide. Do not finalize a palette from guesswork. Initial fallback tokens may use deep navy, clear blue, warm neutral, and one restrained accent until brand assets are confirmed.|
|Typography|Use one highly legible sans-serif family for UI/body and optionally a restrained display treatment for editorial headlines. Recommended starting point: Plus Jakarta Sans or an equivalent locally hosted family.|
|Layout grid|12-column desktop grid, consistent max content width around 1,200–1,280px, generous gutters, and a 4/8px spacing scale.|
|Image direction|Prioritize authentic school photographs: classrooms, student projects, ceremonies, events, facilities, teachers, and achievements. No generic stock student imagery as primary brand content.|
|Shape language|Mostly square or subtly rounded cards (6–12px). Avoid excessive pill shapes and floating glass panels.|
|Motion|Restrained transitions only: hover/focus feedback, drawer transitions, and subtle reveal where it does not impede reading.|
|Iconography|Use one consistent icon family; icons supplement labels and must not replace essential text.|
|Visual hierarchy|Strong headings, concise summaries, intentional whitespace, clear metadata, and distinct content modules.|

## 11.2 Anti-Patterns to Avoid
- Generic gradient hero backgrounds with unrelated stock images.
- Glassmorphism, glowing borders, neon shadows, or excessive blur effects.
- Every section using identical three-card layouts; vary layouts only where content warrants it.
- Overuse of animated number counters or scroll-triggered effects.
- Text over busy photography without a readable overlay or contrast treatment.
- Long paragraphs in cards, overly small gray text, or low-contrast buttons.
- Fake statistics, placeholder awards, invented testimonials, or unverified claims.
- Uncontrolled color variations between sections or one-off button styles.
- Admin forms with dozens of fields displayed at once; use sensible grouping and progressive disclosure.

## 11.3 Public Homepage Wireframe — Desktop

```text
┌─────────────────────────────────────────────────────────────────────┐
│ LOGO SMP NEGERI 1 PEDAN Profil Program Prestasi Kegiatan SPMB│
├─────────────────────────────────────────────────────────────────────┤
│ \[REAL SCHOOL PHOTO / EDITORIAL HERO\] Headline about the school │
│ Short proof-led statement │
│ \[Explore School\] \[SPMB\] │
├─────────────────────────────────────────────────────────────────────┤
│ VERIFIED SCHOOL FACT \| VERIFIED FACT \| VERIFIED FACT \| FACT │
├─────────────────────────────────────────────────────────────────────┤
│ School introduction + principal/profile visual │
├─────────────────────────────────────────────────────────────────────┤
│ WHY SMP N 1 PEDAN? \[Advantage 1\] \[Advantage 2\] \[Advantage 3\] │
├─────────────────────────────────────────────────────────────────────┤
│ FEATURED PROGRAMS \[Large program feature\] \[Supporting cards\] │
├─────────────────────────────────────────────────────────────────────┤
│ ACHIEVEMENT SPOTLIGHT \[Featured award\] \[Recent achievements\] │
├─────────────────────────────────────────────────────────────────────┤
│ LATEST ACTIVITIES \[Card\] \[Card\] \[Card\] \[View all\] │
├─────────────────────────────────────────────────────────────────────┤
│ LEARNING ENVIRONMENT / FACILITIES — editorial photo strip │
├─────────────────────────────────────────────────────────────────────┤
│ COMMUNITY STORY / ALUMNI (only when verified) │
├─────────────────────────────────────────────────────────────────────┤
│ SPMB INFORMATION + SINGLE CLEAR CTA │
├─────────────────────────────────────────────────────────────────────┤
│ PARTNERS (if approved) │
├─────────────────────────────────────────────────────────────────────┤
│ FOOTER: address, contact, navigation, social links, legal │
└─────────────────────────────────────────────────────────────────────┘
```

## 11.4 Public Homepage Wireframe — Mobile

```text
┌──────────────────────────┐
│ LOGO ☰ │
├──────────────────────────┤
│ FULL-WIDTH SCHOOL PHOTO │
│ Headline (2–4 lines) │
│ Concise supporting copy │
│ \[Primary CTA\] │
├──────────────────────────┤
│ 2 × 2 FACT GRID │
├──────────────────────────┤
│ INTRODUCTION │
│ Image then text │
├──────────────────────────┤
│ ADVANTAGE CARDS │
│ One-column / swipe row │
├──────────────────────────┤
│ FEATURED PROGRAM │
├──────────────────────────┤
│ ACHIEVEMENT HIGHLIGHT │
├──────────────────────────┤
│ LATEST ACTIVITY CARDS │
├──────────────────────────┤
│ FACILITIES / GALLERY │
├──────────────────────────┤
│ SPMB CTA │
├──────────────────────────┤
│ CONTACT + FOOTER │
└──────────────────────────┘
```

## 11.5 Public UI Components

|**Component**|**Behavior / visual rules**|
|-------------------|-------------------------------------------------------------------------------------------------------------------|
|Header|Logo and school name; high-contrast navigation; dropdowns on hover and click; mobile drawer; visible focus state.|
|Hero|One focal image, one primary message, maximum two CTAs; responsive focal point and mobile crop control.|
|Content card|Consistent image ratio, category/metadata, title, short summary, clear link affordance; avoid excessive shadow.|
|Achievement badge|Use restrained level/rank labels; do not use decorative badges for every metadata item.|
|Activity metadata|Event date and publication date are distinct labels when both are displayed.|
|Filter bar|Visible selected state, clear reset action, mobile-friendly horizontal scroll or drawer.|
|Gallery lightbox|Keyboard accessible, close button, previous/next, caption, focus trap, Escape to close.|
|CTA|One visually dominant action per section; button labels describe the destination/action.|
|Footer|Readable contact hierarchy, real links, no cluttered repeated navigation.|

## 11.6 Admin UX — Visual and Interaction Requirements

```text
┌─────────────────────────────────────────────────────────────────────┐
│ ADMIN BRAND / SMP N 1 PEDAN Profile Sign out │
├────────────────┬────────────────────────────────────────────────────┤
│ Dashboard │ Dashboard │
│ Content │ Good morning, \[Name\] │
│ Activities │ \[New Activity\] \[New News\] \[New Announcement\] │
│ News │ │
│ Announcements │ \[Drafts\] \[In Review\] \[Scheduled\] \[Published\] │
│ Achievements │ │
│ Programs │ Review queue Recent activity │
│ Pages │ \[Item / owner / status\] \[Who changed what\] │
│ Media Library │ │
│ Homepage │ Publishing calendar / content performance │
│ Navigation │ │
│ Users & Roles │ │
│ Settings │ │
└────────────────┴────────────────────────────────────────────────────┘
```

### Admin interaction details
- Use a stable left sidebar on desktop and a drawer on small screens; current section must be visually highlighted.
- Every content list needs a clear page title, primary create action, search, filters, and predictable table columns.
- Content status must be represented by both a text label and a restrained color; never rely on color alone.
- Forms should be divided into sections: Basic Information, Content, Media, Relations, SEO, and Publishing.
- Use sticky bottom actions on long forms: Save Draft, Preview, Submit for Review or Publish depending on permission.
- Show field-level validation; preserve entered content after validation errors.
- Use autosave for long-form body where feasible, with explicit “Saved” / “Saving…” / “Offline” states. Autosave must not publish.
- Warn about unsaved changes when leaving a form.
- Destructive actions require a confirmation dialog that names the affected content and explains reversibility.
- Provide a readable preview matching the public website, not an approximate admin-only representation.

## 11.7 Accessibility and Localization
- Target WCAG 2.2 AA for public and admin experiences.
- All interactive controls must be keyboard accessible with visible focus indicators.
- Use semantic headings in logical order; do not use headings only to style text.
- Provide alt text for informative images and empty alt for decorative images.
- Maintain sufficient contrast and do not encode status using color alone.
- Forms must have persistent labels, helpful error text, and screen-reader announcements for status changes.
- Initial visitor-facing language is Indonesian; the admin interface may also use Indonesian labels even though this PRD is written in English.
- Date/time display should use Indonesian conventions and Asia/Jakarta timezone.

# 12. Security and Privacy Requirements

> **Security posture:** The admin subdomain is a privileged control plane. Treat it as a private administrative application, not merely a hidden URL. Security must be enforced in Laravel middleware, policies, authentication guards, storage rules, and infrastructure—not only through front-end restrictions.

## 12.1 Authentication
- Admin login is available only on the admin subdomain; no admin login or registration link is required on public pages.
- Use a separate admin authentication guard/provider or equivalent isolation from any public visitor session.
- Enforce MFA for Super Administrators and all roles with user-management, security, or global settings access. Prefer MFA for every CMS account.
- Use secure password hashing with Argon2id or a suitably configured supported password hasher.
- Rate-limit login attempts and apply progressive delays or temporary lockout with safe recovery procedures.
- Require verified email or an administrator-managed credential provisioning process.
- Regenerate session identifiers after login and privilege changes; invalidate sessions on logout and account disablement.
- Provide password reset with single-use, time-limited tokens and generic responses that do not reveal whether an account exists.

## 12.2 Domain and Session Isolation
- Admin session cookies must be host-only for the admin hostname; do not share the admin session cookie with the parent domain or public hostname.
- Cookies must use Secure and HttpOnly; SameSite should be Strict or Lax according to the implemented login and integration flow.
- Use HTTPS for both domains and redirect all HTTP requests to HTTPS.
- Admin routes must be protected with authentication, role/permission checks, and CSRF protection.
- Configure trusted hosts and allowed origins. Do not permit arbitrary subdomains or wildcard CORS for administrative endpoints.
- Use separate rate limits for login, password reset, contact forms, and sensitive administrative actions.

## 12.3 Authorization and Audit
- Enforce least privilege with role-based permissions and policy checks on the server.
- Check authorization at both route/controller and resource level; contributors may only edit content they own or are assigned.
- Log login success/failure, MFA changes, user/role changes, content create/edit/publish/unpublish/delete, media upload/delete, settings changes, and export actions.
- Audit logs must be append-only from the application user’s perspective and visible only to authorized roles.
- Logs must avoid storing passwords, reset tokens, MFA secrets, full sensitive form payloads, or unnecessary student personal data.
- Alert administrators on repeated failed logins, new privileged accounts, MFA disablement, and unusual administrative activity where monitoring is configured.

## 12.4 Application Security
- Use CSRF protection for state-changing browser requests.
- Encode output and sanitize rich-text HTML using an allowlist of permitted tags and attributes to mitigate stored XSS.
- Use parameterized queries / ORM binding; never concatenate untrusted input into SQL.
- Apply a restrictive Content Security Policy where compatible with required assets and embeds.
- Validate and normalize all user input on the server, even when client-side validation exists.
- Keep Laravel, PHP, OS packages, and dependencies supported and patched; review dependencies before deployment.
- Secrets and production credentials must live outside source control, using environment secrets or a secret manager.
- Run dependency vulnerability checks and security review before production releases.

## 12.5 File Upload Security
- Validate extension, MIME type, file signature, size, image dimensions, and allowed media category.
- Generate random server-side filenames; never trust user-supplied paths or filenames for storage.
- Sanitize image metadata when appropriate and remove sensitive EXIF location data from public images unless explicitly approved.
- Scan uploads with malware scanning where infrastructure supports it; quarantine suspicious files.
- Serve public media from controlled storage/CDN; keep internal documents and draft-only media private.
- Prevent script execution in upload directories and disallow executable formats.
- Use signed, expiring URLs for private documents and previews.

## 12.6 Student Privacy and Media Governance
- Treat student images, names, class details, admission results, and personal documents as potentially sensitive information.
- Adopt a school-approved media consent and publication policy before launch.
- Collect only the minimum personal data needed for the website’s purpose.
- Provide a process to request correction or removal of media/content when legally or operationally appropriate.
- Do not publish student phone numbers, home addresses, identity numbers, health information, grades, or private records.
- Review PDF and image attachments for hidden personal data before publication.
- Ensure data handling aligns with applicable Indonesian personal data protection and education-sector requirements; obtain school/legal review.

## 12.7 Backup and Recovery

|**Control**|**Proposed minimum**|
|--------------------------------|-------------------------------------------------------------------------------------|
|Database backup|Automated daily backup; encrypted at rest and in transit.|
|Media backup|Daily incremental or provider-supported versioned backup for uploaded media.|
|Retention|At least 30 daily recovery points as a starting policy, adjusted to storage/budget.|
|Offsite copy|At least one backup copy stored separately from the production server.|
|Recovery point objective (RPO)|Target ≤24 hours for MVP.|
|Recovery time objective (RTO)|Target ≤8 hours for MVP.|
|Restore test|At least quarterly and before major infrastructure changes.|
|Access|Backup restore access restricted to designated technical administrators.|

# 13. Technical Architecture

## 13.1 Recommended Architecture

```text
DNS / TLS
│
┌───────────────┴────────────────┐
│ │
smpnegerisatupedan.sch.id admin.smpnegerisatupedan.sch.id
PUBLIC ROUTE GROUP ADMIN ROUTE GROUP
│ │
└───────────────┬────────────────┘
│
ONE LARAVEL APPLICATION
┌───────────────────┼────────────────────┐
│ │ │
Public Controllers Admin Controllers Shared Domain Services
Blade / Tailwind Filament or custom Policies, validation,
SEO / caching Livewire / UI publishing, media
│ │ │
└───────────────────┼────────────────────┘
│
Shared Database
(MySQL or PostgreSQL)
│
┌────────────────────┼────────────────────┐
│ │ │
Media Storage Queue / Scheduler Cache / Search
```

Recommended implementation: one Laravel codebase with host-based route separation. Use independent route groups and authentication context for public and admin domains. The admin interface may use Laravel Filament as a productivity foundation, but it must be branded and UX-customized to meet the requirements in this PRD. The public site should use custom Blade templates and a controlled component system.

## 13.2 Proposed Technology Choices

|**Layer**|**Recommendation**|**Notes**|
|----------------------|-----------------------------------------------------------------------------|-------------------------------------------------------------------------------------------|
|Backend|Laravel — latest supported stable release at project kickoff|Do not pin an outdated framework version. Lock dependencies and define upgrade policy.|
|Runtime|Supported PHP version for selected Laravel release|Use production-safe PHP configuration and OPcache.|
|Database|MySQL or PostgreSQL|Choose based on hosting capability, team experience, backups, and full-text search needs.|
|Public frontend|Blade + Tailwind CSS + lightweight Alpine.js where needed|Server-rendered pages support SEO and avoid unnecessary client complexity.|
|Admin frontend|Laravel Filament with custom theme/resources, or a custom Livewire admin UI|Select after a short design spike; do not ship an unmodified generic admin theme.|
|Rich text editor|Tiptap, CKEditor, or equivalent allowlisted editor|Must support safe headings, lists, links, images, and embeds.|
|Media|Local private/public disks initially or S3-compatible object storage|Use responsive image processing and a defined backup plan.|
|Queue and scheduling|Laravel Queue + Scheduler|For image processing, scheduled publishing, notifications, and background tasks.|
|Cache|Redis if available; otherwise database/file cache for small deployment|Cache public pages and navigation; invalidate on publication/update.|
|Web server|Nginx or Apache with PHP-FPM|Configure trusted hosts, HTTPS, request limits, and secure headers.|
|Monitoring|Uptime checks, application error tracking, server resource monitoring|Alert on failed queues, failed scheduled posts, backup failures, and storage limits.|

## 13.3 Domain Routing and Session Design
- Configure explicit allowed hosts for the public and admin domain.
- Use domain-specific route groups and middleware. Public controllers must not expose admin resources.
- Use a dedicated admin guard and host-only session cookie for the admin subdomain.
- Use separate login throttling and MFA policies for admin accounts.
- Never rely on an obscure admin URL as a security control.
- Use separate robots policy: public pages indexable; admin pages disallowed from indexing and protected by authentication regardless of robots rules.

## 13.4 Content Publishing Data Flow

> Contributor creates draft
> ↓
> Server validates fields, ownership, media permissions
> ↓
> Draft saved + revision record
> ↓
> Contributor submits for review
> ↓
> Editor reviews and approves / requests changes
> ↓
> Publish now OR schedule via Laravel Scheduler
> ↓
> Publication service sets published_at and status
> ↓
> Cache invalidation + sitemap refresh + optional notification
> ↓
> Public page, archive, homepage module, search index, and share URL update

## 13.5 Integrations

|**Integration**|**MVP requirement**|
|----------------------|-------------------------------------------------------------------------------------------------------------------------|
|Email / SMTP|Send contact form submissions, password reset, and optional editorial notifications through an approved school mailbox.|
|Analytics|Optional privacy-conscious analytics; configure consent and retention according to school policy.|
|Maps|Provide external map link or approved embed; never make the page unusable if the map provider is blocked.|
|Social share|WhatsApp share, copy link, and Web Share API fallback. No automatic social account publishing in MVP.|
|External SPMB system|Editable official URL and cycle metadata. Full integration is a separate scope unless an API is provided.|
|Object storage / CDN|Optional for scale; must support private media and access controls where required.|

# 14. Non-Functional Requirements

|**Area**|**Requirement / target**|
|-----------------|---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|
|Performance|Public pages should meet Core Web Vitals targets at the 75th percentile where measurable: LCP ≤2.5s, INP ≤200ms, CLS ≤0.1. Optimize images, cache anonymous pages, and minimize blocking scripts.|
|Responsiveness|No horizontal overflow at common viewport sizes from 360px mobile width upward; content and forms remain usable on touch devices.|
|Availability|Target 99.5% monthly availability, excluding planned maintenance.|
|Scalability|Support an initial small-to-medium school content volume and allow media storage/database growth without redesigning the domain model.|
|Security|HTTPS, MFA for privileged accounts, least privilege, secure cookies, CSRF, XSS prevention, upload validation, logging, backup, and dependency updates.|
|Accessibility|Target WCAG 2.2 AA; keyboard navigation, semantic structure, contrast, labels, alt text, and accessible overlays.|
|SEO|Server-rendered public pages, unique metadata, canonical links, XML sitemap, robots.txt, structured data where appropriate, and redirect support.|
|Localization|Public content in Indonesian; timezone Asia/Jakarta; dates formatted for Indonesian readers.|
|Maintainability|Documented environment setup, route/domain configuration, database migrations, backup/restore procedure, and deployment steps.|
|Compatibility|Support current and previous major versions of modern evergreen browsers where practical; test Chrome, Edge, Firefox, and Safari responsive layouts.|
|Recoverability|Daily backups, offsite copy, documented restore procedure, tested RPO/RTO targets.|
|Observability|Structured logs, error tracking, uptime monitoring, queue monitoring, backup alerts, and audit trails.|

# 15. Analytics, SEO, and Discoverability

## 15.1 SEO Requirements
- Generate unique title and meta description for every public page and article.
- Generate canonical URLs and XML sitemap for published, indexable content only.
- Generate Open Graph and Twitter/X card metadata for activities, news, achievements, and announcements.
- Use clean slugs and support 301 redirects when a published slug changes.
- Add structured data where semantically appropriate (Organization, Article, Event, BreadcrumbList). Do not add unsupported or misleading structured claims.
- Provide descriptive image filenames where feasible and meaningful alt text.
- Ensure archive pagination and category pages are crawlable.
- Admin pages, login, preview URLs, and internal search result pages should not be indexed.

## 15.2 Analytics Events

|**Event**|**Purpose**|
|------------------|---------------------------------------------------------------------------------|
|page_view|Understand top public pages and traffic patterns.|
|activity_view|Measure activity article readership.|
|achievement_view|Measure interest in school achievements.|
|spmb_cta_click|Measure interaction with admission information and official registration links.|
|contact_click|Measure phone, email, and map interactions.|
|share_click|Understand use of WhatsApp, copy link, and native share.|
|search_submit|Understand common visitor searches and content gaps.|

Analytics must avoid collecting unnecessary personally identifiable information. Access to analytics should be limited to authorized roles and follow the school’s privacy policy.

# 16. Acceptance Criteria and Definition of Done

## 16.1 Release-Level Acceptance Criteria

|**ID**|**Acceptance criterion**|**Verification**|
|--------|-------------------------------------------------------------------------------------------------------------------|--------------------------------------------|
|AC-001|Public and admin domains route to the correct interfaces; admin content is not accessible without authentication.|Route and access-control tests.|
|AC-002|Admin authentication, MFA for privileged roles, password reset, and login rate limits work as specified.|Security test and role-based walkthrough.|
|AC-003|Admin permissions are enforced server-side for every module and action.|Authorization tests for each role.|
|AC-004|A contributor can create and submit an activity draft with cover image and gallery.|End-to-end editorial test.|
|AC-005|An editor can review, request changes, approve, schedule, publish, unpublish, and archive content.|Workflow test matrix.|
|AC-006|A published activity automatically appears in the activity archive and configured homepage module.|Integration test.|
|AC-007|Every published activity has a stable, shareable detail URL and correct social preview metadata.|URL and metadata inspection.|
|AC-008|Homepage content and visible sections can be updated from CMS without code changes.|Admin usability test.|
|AC-009|Expired announcements and admission information are clearly archived or removed from current modules.|Date/time boundary test.|
|AC-010|Media uploads validate file type, size, permissions, and usage references.|Upload security test.|
|AC-011|Public pages are responsive, accessible, and meet agreed visual QA at mobile and desktop widths.|Device/browser QA and accessibility audit.|
|AC-012|Sitemap, metadata, canonical URLs, and redirects are correct.|SEO crawl test.|
|AC-013|Daily backups and a successful restoration test are documented.|Restore drill.|
|AC-014|Audit logs capture all defined privileged actions without logging secrets.|Audit-log test.|
|AC-015|All public content has been verified and approved by the school before launch.|Content sign-off checklist.|

## 16.2 Definition of Done
- Functional requirements and acceptance criteria for the release pass.
- No unresolved critical or high-severity security findings.
- All key screens have responsive design QA at agreed breakpoints.
- Forms, filters, menus, pagination, share controls, and error states are tested.
- Accessibility checks cover keyboard navigation, contrast, labels, and image alternatives.
- Production backups, monitoring, error reporting, and restore instructions are configured.
- Content owners have received training and a simple publishing guide.
- School leadership has approved the public content, school identity assets, and privacy/media policy.

# 17. MVP Scope and Release Roadmap

## 17.1 MVP — Launch-Critical Scope

|**Workstream**|**MVP deliverables**|
|----------------|------------------------------------------------------------------------------------------------------------------------------------|
|Foundation|Laravel app, public/admin domain routing, database, authentication, RBAC, MFA for privileged accounts, secure sessions.|
|Public website|Homepage, profile, advantages, programs, achievements, activities, news/announcements, gallery, SPMB information, contact, footer.|
|CMS|Dashboard, activity/news/announcement/achievement/program managers, structured profile pages, homepage composer, media library.|
|Publishing|Draft, in review, needs changes, approved, scheduled, published, unpublished, archived; preview; revision history.|
|Security|Policies, audit logs, upload validation, rate limits, CSRF, XSS sanitation, secure cookies, backups.|
|Quality|Responsive design, SEO basics, sitemap, accessibility baseline, monitoring, backup/restore test.|

## 17.2 Later Phases

|**Phase**|**Potential enhancements**|**Dependency / trigger**|
|------------------------------|------------------------------------------------------------------------------------------------------------------------------------------------------------------------|------------------------------------------------------------------|
|Phase 2 — Editorial maturity|Advanced calendar, richer revision diff, reusable content templates, approval routing by category, alumni stories, advanced search, engagement analytics.|MVP adoption and content volume.|
|Phase 3 — Ecosystem|SPMB integration, newsletter subscription, partner portal, multilingual content, social publishing API integration if official accounts and permissions are available.|Approved integrations, privacy/legal review, and available APIs.|
|Phase 4 — Optimization|Personalized content modules, advanced analytics, content recommendations, performance/CDN enhancements.|Reliable data, traffic growth, and clear governance.|

## 17.3 Suggested Delivery Sequence
1. Discovery and content audit: confirm identity, assets, content owners, current achievements, facilities, admission data, and domain ownership.
2. Information architecture and design system: approve sitemap, homepage composition, activity archive/detail, admin navigation, and mobile behavior.
3. Foundation and security: implement domain routing, database, auth, roles, MFA, sessions, policies, and audit logging.
4. CMS and publishing: implement media library, editor, review workflow, and activity publishing end-to-end.
5. Public website: implement homepage and detail/archive templates with real school content.
6. Content migration and verification: migrate selected history, current contact, approved activity publications, and relevant archive materials.
7. QA, training, and launch: security tests, responsive/accessibility QA, backup restore drill, admin training, and school sign-off.

# 18. Risks, Dependencies, and Open Decisions

## 18.1 Key Risks and Mitigations

|**Risk**|**Impact**|**Mitigation**|
|----------------------------------------------------------|------------------------------------------------------|--------------------------------------------------------------------------------------------|
|Unverified legacy content is republished as current.|Misleading public information and reputational risk.|Require content owner approval, review dates, and historical labels.|
|No assigned content owners.|CMS becomes stale after launch.|Appoint owner and backup for profile, activities, achievements, announcements, and SPMB.|
|Admin credentials are shared.|Weak accountability and elevated breach risk.|Individual accounts, MFA, role matrix, onboarding/offboarding process.|
|Large unoptimized photos slow the site.|Poor mobile experience and SEO.|Image resizing, responsive formats, upload guidance, and storage monitoring.|
|Student media is published without proper authorization.|Privacy and safeguarding risk.|School media policy, consent workflow, approval checks, and takedown process.|
|Content is published without review.|Incorrect dates, claims, or announcements.|Review workflow and required approver for sensitive content types.|
|Domain or hosting constraints.|Delay or insecure deployment.|Confirm domain ownership, DNS, TLS, hosting capacity, backup, and deployment access early.|
|Admin UI remains generic or difficult.|Low adoption and poor publishing quality.|Prototype core workflows with actual school staff before implementation is finalized.|

## 18.2 Dependencies
- Approved school logo, colors, tagline, typography preference, and photography assets.
- Confirmed domain name, DNS access, hosting environment, TLS certificate, email/SMTP service, and backup destination.
- Named product owner, Super Administrator, Editor(s), and content contributors.
- Validated school facts, leadership details, contact information, facilities, current programs, achievements, and admission information.
- Approved student photo/document consent and content publication policy.
- Final agreement on whether the admin UI will use customized Filament or a custom Livewire implementation.

## 18.3 Open Product Decisions

|**Decision**|**Recommended default**|**Owner / status**|
|------------------------|---------------------------------------------------------------------------------------------------------------------|---------------------------------|
|Official public domain|Use the school-owned official domain; proposed subdomain shown in this PRD is subject to availability and approval.|School leadership / IT — Open|
|Admin access policy|Individual named accounts, MFA for privileged roles, no public registration.|School IT — Recommended|
|Content approval|Contributor → Editor → Publish for activities and sensitive announcements.|School leadership — Open|
|Public language|Indonesian for initial launch; English PRD is not a requirement for bilingual site content.|School leadership — Recommended|
|Student media policy|Require school-approved authorization before public release.|School leadership — Must decide|
|Hosting and storage|Choose after traffic, budget, backup, and media requirements are assessed.|IT / procurement — Open|
|SPMB depth|Information hub linking to official external registration system in MVP.|Admissions team — Recommended|

# Appendix A. Requirement Priority Legend

|**Priority**|**Definition**|
|--------------|----------------------------------------------------------------------------------------|
|Must|Required for the first production release. The product is not launch-ready without it.|
|Should|Strongly recommended; may be deferred only with explicit product-owner approval.|
|Could|Useful enhancement that can follow after core workflows are stable.|
|Won’t (MVP)|Explicitly excluded from the initial release; may be reconsidered later.|

# Appendix B. Reference Sources

The following references were supplied by the requester and reviewed for this PRD. Retrieval date: 26 December 2026. Some pages may display historical information and should be treated as archival evidence, not proof of current status.

**\[R1\] SMP Negeri 1 Pedan — WordPress homepage:** [https://smpnegerisatupedan.wordpress.com/](https://smpnegerisatupedan.wordpress.com/)

**\[R2\] SMP Negeri 1 Pedan — About / profile page:** [https://smpnegerisatupedan.wordpress.com/about/](https://smpnegerisatupedan.wordpress.com/about/)

**\[R3\] SMP Negeri 1 Pedan — Gallery page:** [https://smpnegerisatupedan.wordpress.com/blog-2/](https://smpnegerisatupedan.wordpress.com/blog-2/)

**\[R4\] SMP Negeri 1 Pedan — Contact page and historical PPDB post:** [Contact](https://smpnegerisatupedan.wordpress.com/contact/) \| [PPDB 2021/2022](https://smpnegerisatupedan.wordpress.com/2021/06/02/informasi-ppdb-smp-n-1-pedan-terbaru-tahun-ajaran-2021-2022/)

**\[R5\] Blogger — espansa profile and listed school-related blogs:** [https://www.blogger.com/profile/15227270791039317873](https://www.blogger.com/profile/15227270791039317873)

> **Final product recommendation:** Build one Laravel application with two host-separated experiences: a polished public website and a secure, role-based admin CMS. Make the Activity Publishing Center the first complete end-to-end workflow after authentication and media management. This delivers the clearest practical improvement over the current multi-platform publishing pattern.
