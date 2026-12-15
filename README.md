# University WordPress Practical

## Project overview

This project is a responsive University of Aberdeen Mumbai website and a custom WordPress Programs module created for the WordPress practical assessment.

The website includes a university homepage, programme listing pages, Undergraduate and Postgraduate programme pages, individual programme detail pages, a React-based admin editor, a register-your-interest popup, a thank-you state, SMTP email delivery, Interactivity API filtering, and click-event tracking.

No third-party WordPress plugins are required. The functionality is implemented in the custom theme.

## Main features

### Website pages

- Responsive homepage with hero slider, careers section, programme cards, header, and footer.
- `/programmes/` page showing all programs.
- `/programmes/undergraduate/` page showing Undergraduate programs.
- `/programmes/postgraduate/` page showing Postgraduate programs.
- `/programmes/{program-slug}/` individual program detail pages.
- Shared University of Aberdeen logo in the header and footer.
- Responsive register-your-interest popup.
- Thank-you message after successful form submission.

### Programs content structure

- Custom post type: `program`.
- Public rewrite slug: `programmes`.
- Hierarchical taxonomy: `program-type`.
- Default terms: Undergraduate and Postgraduate.
- Program records include title, excerpt, featured image, academic year, duration, and content sections.
- Program routing is handled with custom rewrite rules.

### React admin editor

The React editor is available when adding or editing a program in WordPress Admin → Programs.

It supports:

- Academic Year.
- Duration.
- Repeatable Content Sections.
- Add section.
- Remove section.
- Move sections up and down.
- Collapse and expand sections.
- Select section images from the WordPress Media Library.
- REST API saving with a WordPress nonce.
- Server-side sanitization, validation, and capability checks.

### Frontend interaction

- Interactivity API filter links for All, Undergraduate, and Postgraduate programs.
- URL updates with browser history support.
- Loading and empty states.
- JavaScript-free fallback links.
- No jQuery is used on the public frontend.

### Click tracking

Important clickable elements use a shared `program_track_attr()` helper. Tracked elements include:

- Program cards.
- Programme filters.
- Breadcrumb links.
- Program type links.
- Back to Programmes.
- Apply Now.
- Enquire Now.

Tracking events are sent to:

```text
POST /wp-json/programs/v1/track
```

The server validates the payload and writes JSON Lines log entries to:

```text
wp-content/uploads/logs/
```

The log directory is protected from direct web access and log writes use file locking.

### Register-your-interest form

The form includes:

- Enquiry type.
- Level of interest.
- Programme of interest.
- First name.
- Last name.
- Country.
- City.
- Phone number.
- Email address.
- Privacy and communication consent.

The form is validated in the browser and on the server. Successful submissions are sent using WordPress PHPMailer and Gmail SMTP, then the thank-you message is displayed.

SMTP credentials are stored locally in `wp-config.php` and must never be committed to Git.

## Theme choice

This project uses a classic WordPress theme. The assessment allows either a classic theme or a block theme. A classic theme was selected because PHP templates provide a direct structure for custom routing, reusable template parts, the existing Programs CPT, and the shared header and footer.

## Folder structure

```text
wordpress-programs-theme/
├── functions.php
├── style.css
├── header.php
├── footer.php
├── front-page.php
├── archive.php
├── taxonomy-program-type.php
├── single.php
├── page.php
├── template-parts/
│   ├── program-card.php
│   └── interest-form.php
├── inc/
│   ├── cpt-taxonomy.php
│   ├── meta-fields.php
│   ├── rest-api.php
│   ├── tracking.php
│   └── interest-form.php
├── src/
│   └── admin-metabox/
│       ├── index.js
│       └── style.css
├── build/
│   ├── index.js
│   ├── index.asset.php
│   └── style-index.css
├── assets/
│   ├── css/
│   ├── images/
│   └── js/
├── package.json
└── package-lock.json
```

## Installation and setup

1. Install WordPress 6.0 or later.
2. Copy the theme into `wp-content/themes/`.
3. Activate the University Programs theme.
4. Confirm the Programs CPT appears in the WordPress admin.
5. Confirm Undergraduate and Postgraduate terms exist.
6. Add or verify at least 10 program records.
7. Add a featured image to every program.
8. Configure SMTP values locally in `wp-config.php`.

## React build commands

Run these commands from the theme directory:

```bash
cd wp-content/themes/wordpress-programs-theme
npm install
npm run build
```

The compiled assets are written to `build/`.

Do not commit `node_modules/`.

## Testing checklist

- [ ] Homepage loads without PHP errors.
- [ ] `/programmes/` loads and displays all programs.
- [ ] Undergraduate filter/page works.
- [ ] Postgraduate filter/page works.
- [ ] Individual program URL works.
- [ ] Header and footer appear on all pages.
- [ ] Program cards display correctly on desktop and mobile.
- [ ] Every program has a featured image.
- [ ] React fields appear in the admin editor.
- [ ] React sections can be added, removed, reordered, and collapsed.
- [ ] Media Library image selection works.
- [ ] React values remain after refresh.
- [ ] Apply Now opens the interest form.
- [ ] Enquire Now opens the interest form.
- [ ] Required form validation works.
- [ ] SMTP email arrives successfully.
- [ ] Thank-you message appears after successful submission.
- [ ] Click tracking writes a log entry.
- [ ] No sensitive files are committed.

## Git workflow

The complete branch and Pull Request instructions are documented in [GIT-WORKFLOW.md](GIT-WORKFLOW.md).

The required branch flow is:

```text
main
  ↑ Pull Request
uat
  ↑ Pull Request
dev
  ↑ Pull Request
feature/programs-module
```

Work is committed to `feature/programs-module` first. The feature branch is merged into `dev`, then `dev` is merged into `uat`, and finally `uat` is merged into `main` through pull requests.

Commit messages should be small and meaningful, for example:

```text
feat: add program CPT and taxonomy
feat: add React program details editor
feat: add programme listing templates
feat: add interest form and SMTP delivery
docs: add assessment documentation
```

## Assessment documents and submission

The repository should also contain:

```text
TASK-UNDERSTANDING.md
AI-PROMPTS.md
README.md
```

The submission should include the public repository URL, the Task Understanding video, source code, React `src/` and `build/` files, a database or WXR export if sample data is included, sample tracking log lines, and the completed pull-request history.

## Files excluded from Git

Never commit:

```text
wp-config.php
node_modules/
wp-content/uploads/logs/
*.log
SMTP passwords
private credentials
```

## Plan vs Actual

The original plan was to create the Programs CPT, React admin editor, responsive frontend templates, Interactivity API filtering, tracking, and the required form states in separate logical steps. The implementation also added a shared branded header and footer, a reusable interest form popup, thank-you state, SMTP delivery, and a shared logo asset to match the supplied designs.

## AI disclosure

AI assistance was used for implementation guidance, code generation, debugging, PDF requirement review, and documentation drafting. The final code should be reviewed and tested by the project author before submission.
