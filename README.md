# Nottinghamshire Hurricanes

### Essentials

- [ ] Club info
- [ ] Photo database
- [ ] Current committee contact details
- [ ] Policies, forms, etc.
- [ ] Sponsor page
- [ ] Welcome pack
- [ ] The Big Book Of Touch Rugby
- [x] Match Schedules

### Nice to have

- [ ] Donation/fundraising page?
- [ ] Kit orders & Akuma store link
- [ ] News feed / newsletter type thing
- [ ] Signposting for mental health resources (Looseheadz, etc.)

### Can we?

- [ ] Have member accounts/members-only area etc.
- [ ] Direct debit set up? Need back acct stuff first

---

## Frontend Design Conventions

The public site is modelled on professional rugby club portals across the Super League, Premiership Rugby (PREM), and the United Rugby Championship (URC), adapted to the Nottinghamshire Hurricanes' purple-and-black identity. Follow these rules when adding or updating any public page so the site stays cohesive.

### Colour Palette & Tokens

Tokens are defined in `resources/css/app.css` via Tailwind v4 `@theme`:

| Token                     | Hex       | RGB                | Usage                                                                                                         |
| :------------------------ | :-------- | :----------------- | :------------------------------------------------------------------------------------------------------------ |
| `hurricanes-purple`       | `#b05870` | `rgb(176 88 112)`  | Primary brand accent: active nav items, primary CTAs, accent rules (`border-l-4`, `border-b-4`), score badges |
| `hurricanes-purple-dark`  | `#8c3e54` | `rgb(140 62 84)`   | Hover state for solid purple buttons and light-mode accent links                                              |
| `hurricanes-purple-light` | `#cc7e93` | `rgb(204 126 147)` | Accent text and link hover states on dark (`hurricanes-black` / `hurricanes-surface`) backgrounds             |
| `hurricanes-black`        | `#0c0c0e` | `rgb(12 12 14)`    | Sticky header, footer, page banners, dark editorial bands, and dark-mode page canvas                          |
| `hurricanes-surface`      | `#16161a` | `rgb(22 22 26)`    | Secondary dark surfaces: dropdown menus, mobile nav drawer, matchday strip, and dark-mode panels              |

- Use flat, solid colours and high-contrast neutrals (`white`, `neutral-50`, `neutral-950`, `hurricanes-black`).
- Do **not** introduce generic indigo/violet (`#6366f1` / `rgb(99 102 241)`, `#8b5cf6` / `rgb(139 92 246)`), diagonal purple gradients, backdrop-blur glassmorphism, or decorative background blobs.
- Every new page or component must support both light and dark modes (`dark:` variants).

### Typography

- **Display / Headings (`font-hurricanes-header`)**: `ZingRustDemoBase` — applied automatically to `h1`–`h6` with `tracking-wide`, plus primary navigation links, buttons, and scoreboard figures.
- **Body (`font-hurricanes-body`)**: `Instrument Sans` — used for prose, metadata, dates, and form/navigation sub-items.
- **Markdown content (`.markdown-renderer`)**: Styled in `resources/css/app.css` for blog posts and match reports (consistent heading spacing, list indentation, purple-accented links, and left-bordered blockquotes).

### Layout & Component Patterns

- **Full-bleed bands**: Pages are composed of full-width alternating bands (`bg-white`, `bg-neutral-50`, `bg-hurricanes-black`, `bg-hurricanes-surface`) with inner content constrained to `max-w-7xl mx-auto px-4 sm:px-6 lg:px-8` (or `max-w-4xl` / `max-w-5xl` for long-form reading and match centres).
- **Sharp sports geometry**: Prefer square/crisp edges (no pill tabs or heavily rounded card grids). Separate lists and metadata with horizontal divider rules (`divide-y`, `border-y`) and whitespace rather than wrapping every item in bordered rounded boxes.
- **Header & Footer**: Sticky black header with an optional top utility bar (powered by `config('external_links.links')`), club crest (`resources/images/club_logo.jpg`), dropdown navigation, and mobile drawer. Footer uses a 4px purple top border and links grouped by Rugby, Club, and Follow & Shop.
- **Subpage banners (`<x-page-banner>`)**: Use `<x-page-banner title="..." subtitle="...">` at the top of subpages. Pass code switchers (e.g. Touch Rugby / Rugby Union tabs) in the default slot when a section spans both codes.
- **Dates & times**: Always render `<time datetime="{{ $date->toISOString() }}" data-local-date>` or `data-local-datetime` so `resources/js/app.js` localises timestamps on `livewire:navigated`.
- **Pagination**: Use `<x-pagination :pagination="$items" />` for paginated collections (renders nothing when there is only one page).

### UI Craft & Anti-Slop Rules

Every visual element must orient the user, communicate state, or guide attention to a real action:

- **No monospace eyebrows or tactical furniture**: Do not add decorative uppercase monospace tags, numbering, or double slashes (`01 // OVERVIEW`, `// MATCH CENTRE`) above headings.
- **No fake telemetry or pulsing badges**: Never use `animate-pulse`/`animate-ping` dots or static status pills (`ACTIVE`, `LIVE`, `VERIFIED`). Only display state labels when they reflect real data (e.g. final score when a fixture has been played).
- **No card inception**: Avoid nesting bordered rounded cards inside cards or defaulting to identical 3-column rounded card grids. Use typographic scale, asymmetric layouts, and divider rules.
- **No emojis in UI chrome**: Do not put emojis in headings, navigation links, or buttons. Use Material Icons sparingly only where they clarify an interaction (e.g. menu toggle, dropdown chevron).
- **Plain-spoken club copy**: Write direct, welcoming, human copy in the Hurricanes' voice. Avoid startup/marketing clichés (_elevate, unleash, supercharge, empower, seamless, cutting-edge_) and never leak implementation details (framework, build tools, or backend state) into user-facing text.
- **Preserve routes**: Keep URLs and named routes stable and use `route(...)` with `wire:navigate` for internal navigation.
