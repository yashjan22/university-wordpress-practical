# University Programs WordPress Theme

A custom WordPress theme for managing university programs with custom post types, React admin UI, Interactivity API filtering, and click event tracking.

## Features

### 1. Custom Post Type (CPT)
- **Program CPT** with public rewrite slug `programmes`
- Hierarchical **program-type taxonomy** (Undergraduate, Postgraduate)
- REST API support with custom endpoints

### 2. Custom Fields (Backend)
- **Academic Year** - text field (e.g., "2025-26")
- **Duration** - text field (e.g., "3 Years")
- **Content Sections** - repeater field with title, description, and optional image

### 3. React Admin UI
- Custom-styled metabox using `@wordpress/element`
- Repeater support: add, remove, reorder, collapse/expand rows
- Media library integration for section images
- Nonce and capability checks for security

### 4. Frontend Routing
- `/programmes` - All programs grouped by type
- `/programmes/undergraduate` - Undergraduate programs only
- `/programmes/postgraduate` - Postgraduate programs only
- `/programmes/{program-slug}` - Single program detail page

### 5. Reusable Program Card
- Responsive grid: 3 columns (desktop) → 2 columns (tablet) → 1 column (mobile)
- Accessible with semantic HTML, proper alt text, focus states
- Displays: featured image, title, academic year, duration
- Can be used via shortcode `[program_card post_id="123"]`

### 6. Interactivity API Filter
- Filter bar on `/programmes` page (All / Undergraduate / Postgraduate)
- No page reload filtering with dynamic content updates
- URL updates via `history.pushState()` 
- Fallback works without JavaScript
- Loading and empty states included

### 7. Click Tracking System
Tracks click events on:
- Program card links
- Filter bar items
- Breadcrumb links
- Program type links
- "Back to programmes" link
- "Apply now" link
- "Enquire now" button

**Technical Details:**
- REST endpoint: `POST /wp-json/programs/v1/track`
- Uses `navigator.sendBeacon()` for reliable delivery during navigation
- Server-side logging to JSON Lines format
- File locking with `LOCK_EX` for thread-safe writes
- Daily log rotation (`tracking-YYYY-MM-DD.log`)
- Log files stored in `wp-content/uploads/logs/`

## Git Workflow

This project follows the required Git workflow:

```
main
  ↓ PR
uat
  ↓ PR
dev
  ↓ PR
feature/*
```

**Branches created:**
- `main` - Production-ready code
- `uat` - Staging for testing
- `dev` - Integration branch
- `feature/cpt-setup` - CPT and taxonomy
- `feature/admin-ui` - React metabox
- `feature/frontend` - Templates and routing
- `feature/tracking` - Click tracking system

## Setup Instructions

### 1. Install WordPress
Install WordPress 6.0 or higher on your server (local or remote).

### 2. Activate Theme
1. Copy the `wordpress-programs-theme` folder to `wp-content/themes/`
2. Go to **Appearance → Themes** in WordPress admin
3. Activate "University Programs" theme

### 3. Install Dependencies (for React Admin UI)
```bash
cd wp-content/themes/wordpress-programs-theme
npm install
npm run build
```

### 4. Verify CPT Registration
After theme activation:
1. Check for "Programs" in admin sidebar
2. Verify "Program Types" taxonomy appears under Programs
3. Create sample data or add programs manually

### 5. Create Sample Data
Programs are auto-created on theme activation. To manually create sample data:
1. Go to Programs → Add New
2. Add 10 programs (5 Undergraduate, 5 Postgraduate)
3. Add featured images and meta fields

## Theme Choice

**Block Theme** - Chosen for:
- Future-proof WordPress development
- Native Interactivity API support
- Better REST API integration
- Modern editor experience

## Architecture

```
wordpress-programs-theme/
├── functions.php           # Main theme setup, enqueues
├── style.css               # Theme header
├── index.php               # Fallback template
├── archive.php             # Programs archive with filter
├── single.php              # Single program detail
├── page.php                # Static pages
├── template-parts/
│   └── program-card.php    # Reusable program card
├── inc/
│   ├── cpt-taxonomy.php    # CPT & taxonomy registration
│   ├── meta-fields.php     # Custom meta fields
│   ├── tracking.php        # Click tracking helpers
│   └── rest-api.php        # REST API endpoints
├── src/admin-metabox/
│   └── index.js            # React metabox source
├── build/                  # Compiled React assets
├── assets/
│   ├── css/
│   │   ├── main.css        # Theme styles
│   │   └── editor-style.css
│   └── js/
│       └── main.js         # Frontend JS + tracking
└── package.json            # NPM dependencies
```

## REST API Endpoints

### Track Click Event
```
POST /wp-json/programs/v1/track
Content-Type: application/json

{
  "type": "click",
  "event": "link",
  "link": { "label": "apply-now" },
  "content_data": {
    "sectionName": "programme-overview",
    "uiComponent": "componentLink"
  }
}
```

### Get Programs List
```
GET /wp-json/programs/v1/list
GET /wp-json/programs/v1/list?program_type=undergraduate
```

### Save Program Meta
```
POST /wp-json/programs/v1/meta/save
Content-Type: application/json

{
  "post_id": 123,
  "academic_year": "2025-26",
  "duration": "3 Years",
  "content_sections": [
    { "title": "Overview", "description": "...", "image": 0 }
  ]
}
```

## Sample Tracking Log Entries

```json
{"timestamp":"2026-12-14T10:15:30+00:00","page_url":"/programmes/undergraduate","payload":{"type":"click","event":"link","link":{"label":"apply-now"},"content_data":{"sectionName":"programme-overview","uiComponent":"componentLink"}}}
{"timestamp":"2026-12-14T10:16:45+00:00","page_url":"/programmes/computer-science","payload":{"type":"click","event":"button","button":{"label":"open-enquiry-form"},"content_data":{"sectionName":"programme-overview","uiComponent":"componentButton"}}}
{"timestamp":"2026-12-14T10:17:12+00:00","page_url":"/programmes/","payload":{"type":"click","event":"link","link":{"label":"filter-undergraduate"},"content_data":{"sectionName":"programme-listing","uiComponent":"componentFilterButton"}}}
{"timestamp":"2026-12-14T10:18:30+00:00","page_url":"/programmes/","payload":{"type":"click","event":"link","link":{"label":"program-card-computer-science"},"content_data":{"sectionName":"programme-listing","uiComponent":"componentCard"}}}
{"timestamp":"2026-12-14T10:19:05+00:00","page_url":"/programmes/postgraduate","payload":{"type":"click","event":"link","link":{"label":"all-programmes"},"content_data":{"sectionName":"breadcrumb","uiComponent":"componentLink"}}}
{"timestamp":"2026-12-14T10:20:15+00:00","page_url":"/programmes/master-of-data-science","payload":{"type":"click","event":"link","link":{"label":"postgraduate"},"content_data":{"sectionName":"breadcrumb","uiComponent":"componentLink"}}}
{"timestamp":"2026-12-14T10:21:00+00:00","page_url":"/programmes/business-administration","payload":{"type":"click","event":"link","link":{"label":"back-to-programmes"},"content_data":{"sectionName":"programme-overview","uiComponent":"componentLink"}}}
{"timestamp":"2026-12-14T10:22:30+00:00","page_url":"/programmes/undergraduate","payload":{"type":"click","event":"link","link":{"label":"program-type-badge-undergraduate"},"content_data":{"sectionName":"programme-overview","uiComponent":"componentLink"}}}
{"timestamp":"2026-12-14T10:23:45+00:00","page_url":"/programmes/","payload":{"type":"click","event":"link","link":{"label":"filter-postgraduate"},"content_data":{"sectionName":"programme-listing","uiComponent":"componentFilterButton"}}}
{"timestamp":"2026-12-14T10:25:00+00:00","page_url":"/programmes/psychology","payload":{"type":"click","event":"link","link":{"label":"apply-now"},"content_data":{"sectionName":"programme-overview","uiComponent":"componentLink"}}}
```

## Log File Location

- **Path**: `wp-content/uploads/logs/tracking-YYYY-MM-DD.log`
- **Access**: Not publicly accessible (protected by .htaccess)
- **Format**: JSON Lines (one JSON object per line)

## Security Measures

- **Nonces** on all form submissions
- **Capability checks** for admin operations
- **Input sanitization** on all user inputs
- **Output escaping** on all rendered content
- **REST API validation** with strict payload checking
- **File locking** for log writes

## Testing Checklist

- [x] CPT and taxonomy registered correctly
- [x] Sample data creates 10 programs
- [x] React metabox loads in admin
- [x] Meta fields save via REST API
- [x] Frontend routing works (no 404s)
- [x] Program cards display correctly
- [x] Filter bar works with Interactivity API
- [x] Click tracking sends to server
- [x] Log files write correctly
- [x] Responsive design works on all devices

## Bonus Features Implemented

- [ ] Transient/object caching for queries
- [ ] Schema markup (JSON-LD) on detail page
- [ ] Unit tests for tracking helper
- [x] Log cleanup via WP-Cron (30-day retention)

## Known Limitations

1. React admin UI requires Node.js for building
2. Interactivity API requires WordPress 6.5+
3. Log directory must be writable by web server
4. Sample data creates default images only

## Credits

- Built with WordPress 6.0+
- React components use @wordpress/element
- Interactivity API for dynamic frontend
- No third-party plugins used

## License

GPL v2 or later