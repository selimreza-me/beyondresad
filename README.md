# Beyondresad v3.5.0 — Premium WordPress Theme & Smart Dashboard

A minimal, hardened, ultra-fast WordPress theme with a smart, responsive built-in dashboard (**Beyondresad** menu) featuring a **left-side sticky numbered menu (`1`–`13`)**, live search filter, left mobile drawer, Overview summary, smooth toggle switches, Previous/Next section navigation, and automatic update counter (`v3.5.0 · Update #N`):

- `1` **Overview**: Theme summary, revision count, and quick jump table
- `2` **Header & Topbar**: Logo URL & height (overrides Customizer), site title, Book a Call button text/link/new-tab/mobile controls, **separate Desktop & Mobile visibility toggles** for Phone, Email, Address, and Social Icons (auto-hides empty breakpoints), dynamic solid social media icons manager (up to 12 platforms), scroll-aware sticky header, **multi-level responsive sub-menus with automatic chevron icons** (Desktop dropdown/flyout with auto edge-flip & Mobile drawer accordion), and smooth left mobile drawer controls
- `3` **Footer**: **Full section-by-section editor** — Footer Logo URL, height (`24–80px`), invert-to-white switch, brand title fallback, description below logo, social icons toggle (synced from `2. Header & Topbar`), show/hide toggles for both link columns, editable Direct Contact heading & email/phone/address overrides (falls back to Topbar), bottom bar toggle, copyright text, and legal links
- `4` **WhatsApp Button**: Master toggle plus **separate Desktop & Mobile enable/disable switches**, custom international number (`8801712345678` — country code + number, no leading `0`, no spaces/dashes), pre-filled greeting message, live `wa.me` link preview, position, mobile text toggle, and gradient/solid color switch
- `5` **Mobile Dock**: Add/remove/edit quick action buttons with auto or custom links
- `6` **All Theme Colors**: Edit all 22 color tokens + 1-click premium palettes + container/radius controls
- `7` **Typography & Fonts**: Heading, Body, Button, Bengali, and Monospace font selectors, 1-click pairings, base size, line height, weight, tracking, and live specimen preview
- `8` **Home Page**: Full control for all 7 Front Page sections (**Hero** with portrait & animated SEO/AEO/GEO badges, **Count/Stats** repeater, **About Risad** with animated photo & custom social links, **Skills** repeater, **Work Process** steps repeater, **Client Reviews** with configurable display count `1–12`, and **FAQ** accordion repeater) plus the **18 Page Templates** catalog
- `9` **About Page**: Full control for all 7 About Page sections (**Hero & Quick Facts**, **Detailed Story & Philosophy Pull-Quote**, **Track Record Stats**, **Core Principles & Values**, **Career Timeline & Experience**, **Tools & Platforms Stack**, and **Final CTA Banner with independent Social Links**)
- `10` **Contact Page**: Full control for all 6 **zero-form** Contact Page sections (**Hero & Quick Availability**, **Direct Contact Channels Directory** with WhatsApp, Email, Phone, Telegram, Booking Link, LinkedIn, Messenger, X, Instagram & copy buttons, **Video Call Spotlight & Checklist**, **Social Profiles Grid**, **Location, Hours & Channel Routing**, and **Contact FAQ**)
- `11` **Blog Page**: Full control for the **Blog Archive** (`templates/template-blog.php` & `index.php`: Hero, live Search, Category Filter tabs, Featured Lead story, 2/3-column grid, CTA banner) and the **Single Article Reader** (`single.php`: Reading Progress Bar, Sticky auto-generated Table of Contents, Copy Link & Share buttons, Drop Cap prose, Author Bio card, Prev/Next nav, and Related Articles)
- `12` **Case Studies**: Full control for the **Case Studies Listing & Deep-Dive Reader** (`templates/template-case-studies.php`: Proof Strip KPIs, Industry Filter bar, Featured Lead Case Study, 2-column outcome grid, Challenge/Strategy/Execution Plan, Before vs. After metrics table, inline SVG growth trajectory curve, Client quote, Prev/Next nav, and consultation CTA banner)
- `13` **Client Reviews**: Full control for the **Client Reviews Page** (`templates/template-client-reviews.php`: Hero + dynamic Rating Breakdown card, 4-column Proof Strip, Featured Client Story with serif quote & Case Study link, live Service Filter / Search / Sort, 2-column verified review cards, Verified Review Platforms strip, and consultation CTA banner)

## Included Page Templates (18 Total)

Create any page in **Pages → Add New** and select its template under **Page Attributes → Template**:
`Home Page` (Built — Front Page with 7 animated sections), `About Page` (Built — 7 detailed editable sections), `Contact Page` (Built — Zero-form direct channels directory), `Blog Page` (Built — Archive + Single Article Reader via `single.php`), `Case Studies Page` (Built — Listing + `?case=` Deep-Dive Reader with SVG growth curve), `Client Reviews Page` (Built — Rating breakdown, featured story, filter/search/sort & verified platforms), `Free SEO Audit Page`, `Services Page`, `Service - SEO`, `Service - On Page SEO`, `Service - Off Page SEO`, `Service - Technical SEO`, `Service - AEO`, `Service - GEO`, `Service - Local SEO`, `Service - Ecommerce SEO`, `Service - WordPress SEO`, `Service - Shopify SEO`.

## Security & Speed

- Zero jQuery, zero external plugins, bundled lightweight portrait/workspace imagery
- Admin CSS/JS loaded exclusively on the Beyondresad settings screen
- Capability check (`manage_options`), WordPress nonces, strict URL allowlist, hex color validation, and DOM-safe repeater rows
- Deferred vanilla JS (`beyondresad.js`), stripped head/emoji/oEmbed/Dashicons bloat for guests, security headers, disabled XML-RPC, and REST user enumeration restriction for guests
