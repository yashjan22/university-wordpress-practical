# University WordPress Practical

Custom WordPress university website and Programs module for the practical assessment.

## Project

- WordPress classic theme: `wp-content/themes/wordpress-programs-theme/`
- Programs custom post type with Undergraduate and Postgraduate taxonomy terms.
- Responsive homepage, programme listing, programme type pages, and programme detail pages.
- React admin editor for Academic Year, Duration, and repeatable Content Sections.
- Register-your-interest popup with validation, thank-you state, and SMTP delivery.
- Interactivity API filtering and click-event tracking.

## React admin build

```text
cd wp-content/themes/wordpress-programs-theme
npm install
npm run build
```

The compiled files are stored in the theme `build/` directory. Do not commit `node_modules/`.

## Main URLs

```text
/                         Homepage
/programmes/              All programmes
/programmes/undergraduate/ Undergraduate programmes
/programmes/postgraduate/  Postgraduate programmes
/programmes/{slug}/        Programme detail page
```

## Git workflow

Work is pushed to a feature branch first, then reviewed through pull requests:

```text
feature/programs-module -> dev -> uat -> main
```

## Security

Do not commit `wp-config.php`, SMTP credentials, `node_modules/`, or tracking log files. Tracking logs are stored under `wp-content/uploads/logs/`.

## Theme choice

This project uses a classic WordPress theme because the assessment allows classic or block themes and the PHP template structure is suitable for the custom routing and reusable programme templates.
