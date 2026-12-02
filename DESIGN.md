---
name: Portal Berita
description: Portal berita Indonesia yang tenang dibaca, cepat ditelusuri, dan rapi dikelola.
colors:
  ledger-paper: "#EEEFE7"
  newsprint-raised: "#F8F9F3"
  ledger-deep: "#E1E3D7"
  deep-ink: "#111A15"
  reading-ink: "#1C2620"
  soft-ink: "#39463F"
  muted-ink: "#5F6A62"
  hairline: "#D2D5C6"
  strong-line: "#B2B8A6"
  vermilion-signal: "#C8401A"
  burnt-signal: "#A43010"
  signal-wash: "#F4DDD2"
  press-moss: "#1E4638"
  moss-wash: "#DCE6DA"
  deep-moss: "#133028"
  confirm-green: "#1B6B4D"
  caution-amber: "#8A5400"
  alert-red: "#A3261B"
typography:
  display:
    fontFamily: "Bricolage Grotesque, ui-sans-serif, system-ui, sans-serif"
    fontSize: "3.4rem"
    fontWeight: 800
    lineHeight: 1.03
    letterSpacing: "-0.035em"
  headline:
    fontFamily: "Bricolage Grotesque, ui-sans-serif, system-ui, sans-serif"
    fontSize: "2rem"
    fontWeight: 800
    lineHeight: 1.1
    letterSpacing: "-0.03em"
  page-title:
    fontFamily: "Bricolage Grotesque, ui-sans-serif, system-ui, sans-serif"
    fontSize: "2.6rem"
    fontWeight: 800
    lineHeight: 0.95
    letterSpacing: "-0.04em"
  article-title:
    fontFamily: "Bricolage Grotesque, ui-sans-serif, system-ui, sans-serif"
    fontSize: "2.25rem"
    fontWeight: 800
    lineHeight: 1.02
    letterSpacing: "-0.04em"
  lead-title:
    fontFamily: "Bricolage Grotesque, ui-sans-serif, system-ui, sans-serif"
    fontSize: "2.1rem"
    fontWeight: 800
    lineHeight: 1.03
    letterSpacing: "-0.035em"
  logo:
    fontFamily: "Bricolage Grotesque, ui-sans-serif, system-ui, sans-serif"
    fontSize: "1.75rem"
    fontWeight: 800
    lineHeight: 1
    letterSpacing: "-0.03em"
  logo-compact:
    fontFamily: "Bricolage Grotesque, ui-sans-serif, system-ui, sans-serif"
    fontSize: "1.375rem"
    fontWeight: 800
    lineHeight: 1
    letterSpacing: "-0.03em"
  title:
    fontFamily: "Bricolage Grotesque, ui-sans-serif, system-ui, sans-serif"
    fontSize: "1.125rem"
    fontWeight: 700
    lineHeight: 1.35
    letterSpacing: "-0.01em"
  body:
    fontFamily: "Source Serif 4, Georgia, serif"
    fontSize: "1.1875rem"
    fontWeight: 400
    lineHeight: 1.72
    letterSpacing: "0em"
  ui:
    fontFamily: "Bricolage Grotesque, ui-sans-serif, system-ui, sans-serif"
    fontSize: "0.8125rem"
    fontWeight: 600
    lineHeight: 1.4
    letterSpacing: "0em"
  ui-reading:
    fontFamily: "Bricolage Grotesque, ui-sans-serif, system-ui, sans-serif"
    fontSize: "0.9375rem"
    fontWeight: 700
    lineHeight: 1.35
    letterSpacing: "-0.01em"
  editor-body:
    fontFamily: "Source Serif 4, Georgia, serif"
    fontSize: "1rem"
    fontWeight: 400
    lineHeight: 1.7
    letterSpacing: "0em"
  label:
    fontFamily: "IBM Plex Mono, ui-monospace, monospace"
    fontSize: "0.6875rem"
    fontWeight: 500
    lineHeight: 1.3
    letterSpacing: "0.16em"
  label-compact:
    fontFamily: "IBM Plex Mono, ui-monospace, monospace"
    fontSize: "0.625rem"
    fontWeight: 500
    lineHeight: 1.3
    letterSpacing: "0.12em"
  micro:
    fontFamily: "IBM Plex Mono, ui-monospace, monospace"
    fontSize: "0.5625rem"
    fontWeight: 500
    lineHeight: 1.3
    letterSpacing: "0.1em"
  nano:
    fontFamily: "IBM Plex Mono, ui-monospace, monospace"
    fontSize: "0.5rem"
    fontWeight: 500
    lineHeight: 1.2
    letterSpacing: "0.08em"
  avatar:
    fontFamily: "IBM Plex Mono, ui-monospace, monospace"
    fontSize: "0.75rem"
    fontWeight: 500
    lineHeight: 1
    letterSpacing: "0em"
rounded:
  xs: "2px"
  sm: "3px"
  md: "6px"
  lg: "10px"
  pill: "999px"
spacing:
  xs: "8px"
  sm: "12px"
  md: "16px"
  lg: "24px"
  xl: "32px"
  section: "48px"
components:
  button-primary:
    backgroundColor: "{colors.vermilion-signal}"
    textColor: "#FFFFFF"
    rounded: "{rounded.xs}"
    padding: "10px 16px"
    typography: "{typography.ui}"
  button-primary-hover:
    backgroundColor: "{colors.burnt-signal}"
    textColor: "#FFFFFF"
  button-ink:
    backgroundColor: "{colors.deep-ink}"
    textColor: "{colors.newsprint-raised}"
    rounded: "{rounded.xs}"
    padding: "10px 16px"
    typography: "{typography.ui}"
  button-outline:
    backgroundColor: "{colors.newsprint-raised}"
    textColor: "{colors.deep-ink}"
    rounded: "{rounded.xs}"
    padding: "10px 16px"
    typography: "{typography.ui}"
  input-field:
    backgroundColor: "#FFFFFF"
    textColor: "{colors.deep-ink}"
    rounded: "{rounded.xs}"
    padding: "10px 14px"
    typography: "{typography.ui}"
  chip:
    backgroundColor: "transparent"
    textColor: "{colors.soft-ink}"
    rounded: "{rounded.xs}"
    padding: "4px 8px"
    typography: "{typography.label}"
---

# Design System: Portal Berita

## Overview

**Creative North Star: "The Departure Board Newsroom"**

Portal Berita behaves like a well-run newsroom's departure board: cool ledger paper, dense but orderly columns, and a single vermilion signal that tells you where the story is leaving from. Nothing glows, nothing shouts. Hierarchy comes from scale, rules, and weight, so a reader on a phone can find the lead story in one glance and settle into a long read without visual fatigue.

The system is deliberately cool-toned rather than warm-cream, and editorial rather than dashboard-generic. Public pages read like a printed broadsheet that learned responsive layout; admin pages read like the same newsroom's working ledger, where status is always legible and the next action is always one click away. Character lives in the type pairing, the hairline grid, and the rare signal orange, not in decoration.

**Key Characteristics:**
- Cool paper neutrals with deep green-black ink and one hot vermilion signal.
- Bricolage Grotesque for structure, Source Serif 4 for the reading column, IBM Plex Mono for metadata.
- Hairline rules and tonal layering instead of rounded cards and drop shadows.
- Two densities: generous public reading rhythm, compact admin scanning rhythm.
- Sharp, nearly square geometry with deliberate 2px corners.

## Colors

A cool, low-glare newsprint palette interrupted by a single editorial signal.

### Primary
- **Vermilion Signal** (#C8401A): the only action and emphasis color. Primary buttons, active tabs, category flags, link hovers, drop caps, the reading progress bar, and rank numbers. It should feel like a stamp on paper, not a wash.
- **Burnt Signal** (#A43010): the pressed/hover state of vermilion and the darker text tone for signal-colored labels.
- **Signal Wash** (#F4DDD2): quiet callout surfaces such as guest discussion prompts and draft badges.

### Secondary
- **Press Moss** (#1E4638): identity and "live" surfaces. Admin sidebar, author avatars, `terbit` status text, and active selection accents that are not actions.
- **Moss Wash** (#DCE6DA) and **Deep Moss** (#133028): published-status backgrounds and their readable text.

### Neutral
- **Ledger Paper** (#EEEFE7): the page ground everywhere, public and admin.
- **Newsprint Raised** (#F8F9F3): headers, cards, panels, table surfaces that need to lift without shadow.
- **Ledger Deep** (#E1E3D7): recessed strips, image placeholders, hover fills.
- **Deep Ink** (#111A15): display type, admin navigation, the trending band, and the footer.
- **Reading Ink** (#1C2620): the article column only, one step softer than Deep Ink so long reads sit easier on the page.
- **Soft Ink** (#39463F): secondary body copy and navigation labels.
- **Muted Ink** (#5F6A62): metadata, mono labels, and helper text.
- **Hairline** (#D2D5C6) and **Strong Line** (#B2B8A6): the entire structural grid. Hairline divides, strong line frames interactive fields and buttons.

### Named Rules

**The One Signal Rule.** Vermilion is reserved for action, active state, or editorial emphasis. It never becomes a background for large reading areas, and never appears twice in the same visual cluster without a clear hierarchy between the two.

**The Cool Paper Rule.** Neutrals stay on the green-grey side of paper. Warm cream, beige, and parchment are off-system; they flatten the contrast with vermilion and make long reads feel dusty.

## Typography

**Display Font:** Bricolage Grotesque (with ui-sans-serif, system-ui)
**Body Font:** Source Serif 4 (with Georgia)
**Label/Mono Font:** IBM Plex Mono (with ui-monospace)

**Character:** A contemporary grotesque with tightly packed, slightly quirky letterforms carries the newsroom's voice, while a sturdy transitional serif gives the article column the calm of print. Mono labels behave like slugs and timestamps on a page proof: small, tracked out, and strictly functional.

### Hierarchy
- **Display** (800, up to 3.4rem, 1.03): lead headlines and the homepage statement; tracking tightens as size grows.
- **Page title** (800, 2.6rem, 0.95), **article title** (800, 2.25rem, 1.02), **lead title** (800, 2.1rem on mobile, 1.03): the three responsive display steps that sit between the homepage scale and section headings.
- **Headline** (800, 2rem, 1.1): section headings such as "Berita terbaru" and admin page titles.
- **Title** (700, 1.125rem, 1.35): card and list headlines; never all-caps.
- **Body** (400, 1.1875rem, 1.72): article copy in Source Serif 4, held to 68ch; UI body copy drops to 0.875rem in Bricolage.
- **UI** (600, 0.8125rem, 1.4): buttons, navigation, form labels, and compact table content. **UI reading** (700, 0.9375rem) covers comment text and dense list headlines.
- **Editor body** (400, 1rem, 1.7): the admin article textarea, kept at 16px so mobile browsers do not zoom on focus.
- **Label** (500, 0.6875rem, 0.16em, uppercase): kickers, categories, timestamps, table headers, and ledger captions. **Label compact** (0.625rem, 0.12em) is the inline chip and tab-count variant.
- **Micro** (500, 0.5625rem, 0.1em) and **nano** (500, 0.5rem, 0.08em): dense admin table headers and superscript ordinals only; never running text.
- **Logo** (800, 1.75rem; 1.375rem below `md`) and **avatar** (500, 0.75rem): the masthead wordmark and comment initials.

### Named Rules

**The Two-Voice Rule.** Bricolage runs the interface; Source Serif runs the story. Never set body copy in the display face, and never set navigation or controls in the serif.

**The Mono Is Metadata Rule.** IBM Plex Mono appears only where the content is a slug, rank, date, count, or status. It is never used for sentences.

## Layout

Public pages use a centered 1280px shell with 16/24/32px side padding and a 12-column grid. The home page pairs an 8-column lead story with a 4-column "Langsung dari meja redaksi" list, then opens into a full-width trending band and a 8/4 latest-and-sidebar split. Category pages use a 7/5 lead split. Article pages use an 8-column reading column and a 4-column sticky rail, with the reading column capped at 68ch.

Admin pages replace the shell with a 256px ink sidebar plus a fluid content area capped at 1400px. Desktop admin is compact: 16px panel padding, 12–14px table rows, and one visible primary action per screen. On mobile the sidebar becomes an off-canvas drawer, stat strips become 2-column grids, tables become stacked cards, and the top bar keeps a direct "Tulis" action.

Spacing rhythm is 8px-based with 24px and 32px as the dominant panel gaps. Section separation is carried by 48–56px vertical padding plus a 2px ink rule, not by cards floating in space.

## Elevation & Depth

The system is flat by default. Depth is tonal: paper, raised paper, and deep paper step the surface, while 1px hairlines do the structural work. Shadows exist only for genuinely floating objects.

### Shadow Vocabulary
- **Card** (`0 1px 0 rgba(17, 26, 21, 0.05), 0 16px 32px -24px rgba(17, 26, 21, 0.45)`): rare hover lift and composed panels.
- **Float** (`0 2px 0 rgba(17, 26, 21, 0.04), 0 24px 48px -28px rgba(17, 26, 21, 0.4)`): drawers, dropdowns, modals, and the mobile category rail.

### Named Rules

**The Hairline Before Shadow Rule.** If a boundary can be expressed with a 1px line or a tonal step, it must not use a shadow. Shadows imply something left the page.

## Shapes

Corners are nearly square: 2px for buttons, inputs, chips, and badges; 3px for small controls; 4px for default surfaces; 6–10px is reserved for large overlays and never for editorial cards. Borders are 1px and always visible; there is no borderless floating card. Icons are drawn on a 24px grid with 1.7–1.8px strokes and square joins where possible, matching the geometry of rules and tables.

The recurring silhouette is the rectangular proof sheet: stacked strips, full-width rules, square image frames, and rank numbers set in a left gutter.

## Components

### Buttons
- **Shape:** rectangular with a 2px radius; 10px 16px padding at default, 6px 10px for compact table actions.
- **Primary:** vermilion background, white text, semibold 13–14px; hover deepens to burnt signal and active translates down 1px.
- **Ink:** deep ink background with paper text for the guest "Masuk" action and dark-surface calls to action.
- **Outline:** raised paper with a strong-line border and ink text; hover shifts to white with an ink border.
- **Ghost:** transparent with soft ink text; hover fills ledger deep.
- **Danger:** white with a red-tinted border and red text; hover inverts to solid alert red with white text.
- **Focus:** 2px vermilion ring with a 2px paper offset.

### Chips
- **Style:** transparent or raised paper, 1px hairline border, 2px radius, mono uppercase label at 10px with 0.12em tracking.
- **State:** category chips turn signal wash with a vermilion-tinted border when active; status chips use moss wash for published and signal wash for draft.

### Cards / Containers
- **Corner Style:** 2–4px; overlays may reach 10px.
- **Background:** raised paper for content panels, ledger paper for page ground, ink for emphasis bands and admin chrome.
- **Shadow Strategy:** flat at rest; card shadow only for hover or composed floating surfaces.
- **Border:** always 1px hairline unless the surface is the ink band.
- **Internal Padding:** 16px compact, 20–24px editorial, 32px on auth and settings panels.

### Inputs / Fields
- **Style:** white ground, 1px strong line, 2px radius, 10px 14px padding, 14px UI text. Labels sit above in 13px semibold soft ink.
- **Focus:** vermilion border plus a 1px vermilion ring; no glow.
- **Error:** 12px medium alert-red message directly below the field; the field itself keeps the strong line until submit.
- **Search:** icon on the left, slash-key hint on desktop, full-width mobile variant under the masthead.

### Navigation
- **Public:** a three-tier masthead. Thin ink utility strip for date and edition, a paper-raised brand row with search and account, then a scrollable category rail with a 2px active underline in vermilion.
- **Mobile:** the category rail scrolls horizontally without a scrollbar; the drawer opens from the left with a 2px border and a 280–384px panel.
- **Admin:** fixed ink sidebar with mono section labels, 10% paper fill for the active item, and a single vermilion "Tulis artikel baru" action. Mobile collapses to an ink top bar and drawer.

### Signature Component: The Ledger Strip
The admin dashboard's stat row is a single bordered strip divided by hairlines, not a set of cards. The first cell is ink-filled and carries the largest number; the remaining cells are raised paper. Numbers are display-sized, labels are mono and uppercase. The same strip logic repeats in article meta rows and comment counts.

## Do's and Don'ts

### Do:
- **Do** keep the page ground on Ledger Paper and lift panels with Newsprint Raised plus a hairline.
- **Do** reserve vermilion for action, active state, and one editorial accent per cluster.
- **Do** set article copy in Source Serif 4 at 1.1875rem/1.72 and cap it at 68ch.
- **Do** use mono uppercase labels for dates, categories, ranks, counts, and statuses.
- **Do** keep controls at a 2px radius and separate structure with 1px rules.
- **Do** make the primary action visible in every admin view, including mobile.

### Don't:
- **Don't** introduce warm cream, beige, or parchment backgrounds.
- **Don't** use large soft shadows, glassmorphism, or floating rounded cards.
- **Don't** set sentences in IBM Plex Mono or body copy in Bricolage Grotesque.
- **Don't** use vermilion as a large fill behind reading content.
- **Don't** add a second accent hue; moss is identity, not a competing action color.
- **Don't** hide status behind color alone; pair every status chip with a text label.
