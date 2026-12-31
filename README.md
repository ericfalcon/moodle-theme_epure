# Épure (theme_epure)

A modern, clean and accessible theme for **Moodle 4.5 LTS to 5.3**, ready for **Moodle 6.0** (tested every week on its development version), and **IOMAD 4.5 to 5.2**. It is a child of Boost: it keeps Moodle's pages and adds what learners, teachers and administrators miss, with three small tables of its own (the strings written by the vocabulary, the « My summary » documents issued, the points of accessibility confirmed by the teachers). Documentation in French: [README.fr.md](README.fr.md).

## In three promises

- **One colour is enough.** Give the colour of your brand, or click one in your logo: the theme draws the whole palette from it, readable at 4.5:1 in light and dark mode, whatever the colour.
- **Accessibility built in.** Display preferences for everyone (« Aa »: text size, fonts for dyslexia, contrast, reading aloud), an accessibility statement filled in step by step, and a guide that helps teachers make their courses accessible, correcting for them what can be.
- **The learner guided.** Where to resume, what is due this week, what is late, what is left in each course: on the dashboard, in My courses and on each course, without looking for it.

The detail follows.

## Overview

![The learner's dashboard: where to resume, the progress, what is overdue, the courses in progress](screenshots/learner-dashboard.webp)

### One colour, an accessible palette

Choose a brand colour (or click a colour of your logo), and optionally an accent colour: the theme derives the whole palette from them and adjusts it so that text reads at 4.5:1 at least, in light and dark mode, whatever the colours. The computed palette is shown under the settings, with each colour and its code. The header can be white, in the brand colour or in a gradient from the brand to the accent colour; a header painted by custom SCSS is detected and its text adapted to stay readable. With IOMAD, each company keeps its own colours, logo, font and vocabulary.

![The brand colour setting: the colours of the logo proposed, the contrast shown](screenshots/brand-colour.webp)

### Accessibility built in

- Display preferences for every user, visitors included (button « Aa », Alt + A): text up to 200 %, Atkinson Hyperlegible, OpenDyslexic or Lexend, text spacing, shorter lines, high contrast, underlined links, a stronger keyboard focus, reduced motion, still images, a reading ruler or mask, reading aloud with the voices of the device, light, dark, yellow on black or cream. Profiles in one click (Dyslexia, Low vision, Concentration, No flashing), with a guide « Which profile to choose? » to print. Kept in the user's profile; the button shows when the display is the user's own.

  ![The panel « Aa » of display preferences, in light mode](screenshots/display-preferences-light.webp)
  ![The same page in dark mode](screenshots/display-preferences-dark.webp)
  ![The learner's dashboard in dark mode](screenshots/dashboard-dark.webp)

- Pages that reflow on phones down to 320 px, focus always visible and never hidden under fixed bars, 24 px targets, one duration for every micro-interaction and none when motion is reduced.
- Keyboard shortcuts listed in a help opened with « ? », which each user can turn off.
- An accessibility statement filled in step by step, on the model of the country of the site (France: RGAA; European Union: EN 301 549; elsewhere: WCAG 2.1 AA), with a mention on every page; with IOMAD, each company can publish its own.
- A content checker for teachers: as they write, a line under each editor points out images without a text alternative, images used as links, links that say nothing, tables without headers, skipped heading levels and long texts without titles, with a button to show each one; before saving, it lists them again. Nothing is ever blocked. It comes with the guide « Accessibility of the course », off by default.
- A guide « Accessibility of the course » for teachers (off by default, for the organisations that must meet the WCAG 2.1 AA: RGAA in France, EN 301 549 in Europe):
  - every activity and resource of Moodle is read, in HTML or Markdown: pages, assignments, quizzes, books, lessons, workshops, glossaries, feedbacks, databases, H5P contents…;
  - the 47 activity modules of other plugins most installed are known (Questionnaire, Unilabel, Content Pages, Interactive Video, Booking, Lightbox Gallery, Learning map…), and any plugin can give its content to the guide through one function;
  - the documents given in the course are checked (Word, PowerPoint, Excel, LibreOffice, PDF: images without a text alternative, documents without titles or language, scanned PDF…);
  - texts whose colour does not stand out enough from their background, and passages in another language without their language marked, in the texts and in the documents of Word, PowerPoint and LibreOffice Writer;
  - what to fix, each mistake with the link to its place and its severity (blocking, serious, minor), what to confirm (videos, packages, external tools); a score of the course out of 100 % and what to fix first; the images described and many mistakes corrected in place, from the guide; the report printed or downloaded (CSV, Excel, PDF…); updated as soon as an activity changes;
  - the scores of all the courses on the management dashboard (by category, week by week, in a file), in the table of « My courses » of the teachers and in the bar of the edit mode.
  - without Épure, the same guide exists as a local plugin for any theme (Boost, Classic, Boost Union, Moove…): [local_epurea11y](https://github.com/ericfalcon/moodle-local_epurea11y), on the [Moodle Marketplace](https://marketplace.moodle.com/plugins/local_epurea11y), with the same version number as Épure. The theme and the plugin copy the points confirmed and the scores to each other: going from one to the other loses nothing.
- Defects of Moodle itself repaired in the page, where a theme can: the month of the calendar with its caption and its column headers, the key Space on the links made buttons, « (required) » in the label of a required field, a name for each navigation, the hidden choice of the quiz kept out of the keyboard… (found by an RGAA audit of a Moodle platform, among others).
- Tested on every change: an automated pre-audit (axe-core, WCAG 2.2 A and AA) of 40 Moodle pages and 24 IOMAD pages, each in light, dark and on two phone widths, plus a matrix crossing brand colours, display preferences, keyboard use and IOMAD company colours.

### For learners

- A dashboard that shows where to resume, what is due this week and what is completed.
- « My courses » by role, a course catalogue with course presentation pages, progress per section, previous and next activity on every activity page, previous and next section on the page of a section, a reading mode.
- « My summary »: a printable page of their courses, progress, completed activities, grades and certificates, or a PDF tagged for the screen readers (PDF/UA, with PHP 8.2 and later) with a code of verification that the recipient checks on the platform. The learner sees what the recipient will see, chooses how long the document can be verified, and can revoke or delete it.
- The preview of the files of the course (PDF, images, videos, Word or PowerPoint documents) without leaving the course page.
- A navigation bar at the bottom of the screen on phones, and an installable web app.

![« My courses »: the courses in progress with their progress and the next activity to do](screenshots/my-courses.webp)

![The course catalogue: filters by category, search, course cards](screenshots/catalogue.webp)

![A course for a learner: progress, overdue activities, the next one to do and the button Continue](screenshots/course-learner.webp)

![An activity page: its place in the course, progress, reading mode, previous and next activities](screenshots/activity-navigation.webp)

<img src="screenshots/phone-dashboard.webp" width="320" alt="The dashboard on a phone, with the navigation bar at the bottom of the screen"> <img src="screenshots/phone-course.webp" width="320" alt="A course on a phone: progress, the next activity and the button Continue">

![The preferences of the user, grouped in cards](screenshots/preferences.webp)

![The login page in the colours of the brand](screenshots/login.webp)

### For teachers and administrators

- Quick search (Ctrl+K / ⌘K) across menus, courses, activities and administration pages, the best matches first, with a page of all the results; for visitors, across the catalogue, the categories and the public pages.
- A getting started offered to the administrator: name and logo, colours, login page from a model by sector, footer, then the accessibility statement.
- Settings grouped in tabs, a clearer administration home, long forms with their sections listed, the save buttons always in view and whether the changes are saved.
- A management dashboard (Site administration › Reports, and for each IOMAD company): the activity of the last 30 days, the courses most followed, their completion, the accessibility of the courses.
- A course header for teachers: participants, active this week, to grade, with shortcuts, and the edit mode at hand on phones.
- Branded e-mails, a certificate template in the brand colours for the plugin Certificate (tool_certificate), usable with the activity Course certificate.

![A course for a teacher: participants, active this week, to grade](screenshots/course-teacher.webp)

![The settings of a course: its sections listed on the side, the save buttons always in view](screenshots/course-settings.webp)

![The administration home: the common tasks in cards, then the tabs of the administration](screenshots/administration.webp)

### With IOMAD

Each company has its own colours, logo, font and vocabulary (here « parcours » for courses), on its login page, its dashboard, its courses and the IOMAD dashboard.

![The login page of a company, in its colour and font](screenshots/iomad-login.webp)

![The dashboard of a learner of the company](screenshots/iomad-dashboard.webp)

<img src="screenshots/iomad-phone-dashboard.webp" width="320" alt="The dashboard of the company on a phone">

![A course of the company for a teacher](screenshots/iomad-course-teacher.webp)

![The IOMAD dashboard: the company, its figures and its tasks in cards](screenshots/iomad-company-dashboard.webp)

![The appearance of a company, in steps like the settings of the theme: theme, identity, colours](screenshots/iomad-company-appearance.webp)

![The form of a company: its sections listed on the side, the save buttons always in view](screenshots/iomad-company-edit.webp)

![Creating a user of the company, with the same long form layout](screenshots/iomad-create-user.webp)

### Several entities, without IOMAD

A university or a group on Moodle without IOMAD gives each faculty, school or subsidiary its own appearance: colours, logo, header, pages and footer. The entity is a course category: its courses and its subcategories take it, as with a category theme; out of the courses (dashboard, My courses, profile), the members of its cohorts take it, as with a cohort theme. A user in the cohorts of several entities chooses theirs (« My entity », in their preferences), else the one with the highest priority; of none, they see the site. There is one Épure for the whole site: no copy of the theme to maintain.

- **Its vocabulary**: its words for courses, students and teachers, for the members of its cohorts, everywhere in Moodle; they follow the user, not the page, so that the words of a page never mix.
- **Create an entity**: in the settings of the category, « Appearance of the entity » (it takes managing the category). Each field left « As the site » keeps the site setting; a live preview shows the colours as they are typed. The custom SCSS stays the one of the site, completed by a CSS per entity that only the administrators of the site change.
- **E-mails and login page**: the e-mails to the members of its cohorts take its colour, logo and footer; its login page (`/login/index.php?entity=…`) shows its appearance and texts before the login.
- **The usual gesture works too**: a category whose theme is Épure becomes an entity to complete, and its courses show Épure even on a site under another theme; a cohort whose theme is Épure, in the category of an entity, leads to it. Épure warns when « Allow category themes » or « cohort themes » is missing.
- **Page « Entities »** (Appearance › Themes): the entities, the categories under Épure without an appearance, and the categories under another theme (often a copy of Boost), with the creation of their entity from the colour of their theme, to do without it.

With IOMAD, the companies are the entities: the entities of categories are not offered there. Details (in French): [Entités par catégorie et cohorte](docs/Entités-par-catégorie-et-cohorte.md).

### Compatibility

- Moodle 4.5 to 5.3, IOMAD 4.5 to 5.2, PHP 8.1 to 8.4, PostgreSQL and MariaDB: all tested in continuous integration (PHPUnit, Behat, code checks). Moodle 6.0: its development version is tested too, every week, and on a site. From Moodle 5.3, Moodle's bar of the previous and next activities is used on the pages of the activities. Course formats, activities and other plugins checked with Épure, and what it repairs for each: [docs/Plugins-compatibles.md](docs/Plugins-compatibles.md) (in French).
- Optional: tool_certificate and mod_coursecertificate for certificates.
- Privacy: user preferences, the « My summary » documents issued and the points of accessibility confirmed by the teachers, exported and deleted with the privacy API (and when a user is deleted); the points of accessibility confirmed in a course are backed up and restored with it. No external service is called; the fonts are bundled (SIL Open Font License). One cookie: `theme_epure_a11y`, the display preferences « Aa » of a visitor not logged in (a year, in their browser only, nothing on the server); set only when the visitor chooses a preference, it is a cookie of a service the user asked for, exempt from consent (as the CNIL counts it), to name in the cookie notice of the site.

### Notes

An automated pre-audit does not replace a manual accessibility audit: the results of your own audit go in the accessibility statement of your site. Épure is an independent project, not affiliated with Moodle HQ or IOMAD.

- Documentation (in French): [docs](docs/README.md); roadmap (in French): [ROADMAP.md](ROADMAP.md)
- Changes of each version: [CHANGES.md](CHANGES.md); what to do when upgrading: [Upgrading](#upgrading)
- Support and security (in French): what is supported, how releases are made, what the theme brings besides the look and what it opens without logging in, [docs/Support-et-sécurité.md](docs/Support-et-s%C3%A9curit%C3%A9.md); security policy: [SECURITY.md](SECURITY.md)
- Bug reports: <https://github.com/ericfalcon/moodle-theme_epure/issues>

## Installation

1. Copy the `epure` folder into the `theme` folder of your Moodle site (`public/theme` from Moodle 5.1 onwards).
2. Log in as an administrator and run the database upgrade.
3. Select Épure in Site administration › Appearance › Themes.

## Upgrading

Replace the `epure` folder with the one of the new version, then run the database upgrade (Site administration › Notifications). The settings are kept. For a site in service (backups, maintenance mode, order of the settings, rollback, third-party plugins, caches and performance), see [docs/Mise-en-production.md](docs/Mise-en-production.md) (in French).

After each update of Moodle, of a language pack or of Épure:

1. run the database upgrade, if Moodle asks for it;
2. apply the vocabulary again (Site administration › Appearance › Themes › Épure: vocabulary), so that the new strings of Moodle take your words;
3. with IOMAD, check that `config.php` sets no other string manager (`$CFG->customstringmanager`): it would turn off the words of the companies. The theme settings and the vocabulary page warn when it does.

The same list is shown on the vocabulary page and in the Identity tab of the theme settings.

### Upgrade notes

What changes for an existing site, version by version (every change is in [CHANGES.md](CHANGES.md)):

- **1.59.13**: no new setting. The choice of the colours of « Aa » is called « Colours » (it was « Display »); in edit mode, a button « Accessibility of the course » above the content of the course; in the Moodle app, the reading guide of « Aa », the names no longer cut at 200 %, and yellow on black everywhere (on the site, the icon of the menu and of the drawers on a phone; the category of a course readable, the texts, icons and choices of the lists that stayed white or grey in yellow).
- **1.59.12**: no new setting. In the Moodle app, the choices of « Display preferences » apply at once, without the message « could not be saved ».
- **1.59.11**: no new setting. The style sheet of the accessibility of the Moodle app (1.59.10) works on Moodle 5.0 and later.
- **1.59.10**: no new setting. In the Moodle app, the display preferences of « Aa » and, on iPhone and iPad, the size of the text of the phone apply in every Moodle app plan, with or without the setting « Moodle app in the colours of the brand » (the free plan ignores the style sheet of the app).
- **1.59.9**: no new setting. The list of the catalogue starts with « The whole catalogue »; « Display » beside « Aa » down to 576 pixels, and in the menu of the phones; « Ctrl K » shown on the button of the search only under the pointer or the keyboard; the activities late in red in the detail of the progress; « Not started yet » or « No activity completed » rather than a bar at 0 %; the role on the cards of My courses only with several roles; the image of the dashboard as a band on phones; the quick search of the visitors answers the same query from the cache for five minutes.
- **1.59.8**: no new setting. The corrections written by the guide « Accessibility of the course » (text alternatives, frames, tables, links, titles, colours, lists) are written as a change made by hand: the time of the change, the logs and the mobile app see them.
- **1.59.7**: no new setting. Section tabs: the previous and next sections are no longer shown twice on the page of a section. Edit mode: « Add section », the area under the summary of a section (Moodle 5.3) and the group mode of an activity on phones (Moodle 4.5) readable in dark mode; the pencil to rename an activity 24 pixels at least. On small phones, the logo of the header leaves it rather than shrinking to a target too small to reach; the hidden bar of the bulk edit is no longer reached by the keyboard.
- **1.59.6**: no new setting. Phones of 320 pixels: the header with a logo, and the pages with a large text in « Aa », no longer scroll across; the password typed or filled in while the login page loads is kept; a heading on the grading screen, a label for each licence list of the file pickers, larger choices in the guide « Accessibility of the course ». The continuous pre-audit now measures phones at their real width.
- **1.59.5**: no new setting. The tables of the management dashboard show the short name and the category of the courses, the path of the categories, and with IOMAD the company (campus) of each; the « & » of the names no longer show as « &amp; ».
- **1.59.4**: no new setting. The window to choose the type of a new question stays whole on the screen, its buttons in reach, on computers and on phones.
- **1.59.3**: no new setting. With IOMAD, when the site does not use Épure, the form of a company says that the settings of Épure of the site apply to a company in Épure too, with a link to these settings. White logos stay visible in the menu of the companies of the header and on the login page, and the main menu of the header no longer runs below the header.
- **1.59.2**: no new setting. In the Moodle app (setting « Moodle app in the colours of the brand »): on iPhone and iPad, the text follows the size chosen in the settings of the phone, and the size of « Aa » adds up to that of the settings of the app instead of replacing it; the audio players take the width of the page. White logos stay visible on light backgrounds (navigation drawer of phones, IOMAD dashboard), and the logo of the drawer keeps the height of the header. On phones, the whole window of the file picker scrolls, its button included. The text of the header reads on the background that the custom CSS of an IOMAD company gives it, and the form of the company shows the contrast under this CSS. The page Vocabulary no longer fails on MySQL and MariaDB when the tables of the site have different collations.
- **1.59.1**: no new setting. The messaging page shows its title « Messages »; the picture and the button « Message » of the header, invisible but reached by the keyboard, are gone.
- **1.59.0**: no new setting. A new capability, theme/epure:configure, given to no role: the settings of Épure for a role of your own, without the rest of the administration (with moodle/my:configsyspages or moodle/tag:manage, which Moodle asks to read the settings of the themes).
- **1.58.4**: no new setting. On phones, the drawers (blocks, course index) end above the navigation bar, which hid their last lines; the logo of the login page stands at the left of the heading, smaller; the titles of the blocks made of one long word break instead of running past the drawer (text at 200 %); the name of the user (« Logged in user ») and the month of the calendar block no longer larger than the title of their block; the live check of accessibility also under the editor of the text block (forms in a window).
- **1.58.3**: no new setting. The calendar block in the drawer of the blocks of a phone: the names of the months no longer run over the title. The login page in two columns: the logo no longer shows twice on Moodle 5.2 and later, and is larger.
- **1.58.2**: no new setting. The colours that Moodle, Bootstrap and the plugins fix for a white page (summaries of the sections in Moodle 5.x, quotations, badges, alerts, tables, Edwiser, Designer) readable in every display.
- **1.58.1**: no new setting. Quotations readable in dark mode.
- **1.58.0**: no new setting; upgrade the site. « Mark as done » in the cards of the previous and next activities. Moodle 5.3 and 6.0: their bar of the previous and next activities takes the place of the cards; ready for Moodle 6.0, the navigation bar of the phones stays under it.
- **1.57.0**: a new setting with IOMAD, « The custom CSS of the companies » (Courses tab), ticked by default. The custom CSS of the entities and of the IOMAD companies can no longer send the content of the page to another site (@import and the addresses of other sites taken out).
- **1.56.0**: no new setting; upgrade the site. Section tabs: « Continue » leads where the learner left off (Section tabs 1.4), and on phones the navigation bar offers the previous and next section. The title of a link no longer repeats the hidden texts of the link.
- **1.55.0**: no new setting; upgrade the site. Yellow on black first everywhere, over the colours of the brand, the entities, the companies, the courses and the plugins; the display preferences of « Aa » in the frames of the page too (the editor, H5P, SCORM) and in the Moodle app, with their page in its menu. Section tabs: the colour of a course readable in every display. Forced colours of Windows. Tests in Firefox, WebKit (Safari, iPhone) and of the 47 activities of other plugins most installed.
- **1.54.0**: no new setting; upgrade the site. Entities: the choice of the user (« My entity ») and a priority for multiple memberships, the e-mails, a login page and a CSS per entity. Live preview of the colours in the settings, the entities and the IOMAD companies. Course formats of other plugins tested (Grid, Collapsed Topics, Flexible Sections, Tiles, Section tabs) and their defects repaired. Contributing guide and page « Réparations de Moodle ».
- **1.53.0**: no new setting; upgrade the site. Several entities without IOMAD: an appearance per category (colours, logo, header, pages, footer) and its vocabulary, for its courses and the members of its cohorts, without a copy of the theme; Épure recognises the categories and cohorts whose theme is Épure, and helps leave the copies of category themes (page « Entities »). The preview of the files opens with the display « Automatic » too (it already did; the documentation said otherwise).
- **1.52.1**: no new setting; upgrade the site. The guide « Accessibility of the course » reads the H5P contents as the SCORM packages (videos without subtitles, sounds, texts, types some learners cannot use), and finds the names of sections that say nothing, renamed in the guide. « Aa »: the reading ruler and mask work on touch screens.
- **1.52.0**: no new setting; upgrade the site. « What Épure covers » gives the whole grid of the referential of the country (106 criteria of the RGAA, EN 301 549, WCAG 2.2), with who answers each and its state in the reference pre-audit, to download; more defects of Moodle repaired in the page; enhanced contrast at 7:1.
- **1.51.1**: no new setting; upgrade the site. Dark mode: boxes, rows and links left light on some pages of Moodle (plugin updates, reports, user tours, events, footer links) are dark.
- **1.51.0**: no new setting; upgrade the site. The text of the footer, of the site and of the IOMAD companies, is written in the editor of Moodle (columns, links, images); the texts written in Markdown become HTML at the upgrade.
- **1.50.2**: a new display preference of the panel « Aa », off by default (and its setting of the display by default of the site): a stronger keyboard focus. Charts named, focus back after a window, lists written by hand, long addresses as links and texts in capitals found by the checker and the guide; lists made and tables marked as layout in one click.
- **1.50.1**: no new setting; upgrade the site. Smaller defects of Moodle repaired in the page: session kept open while writing, quiz timer told, missing page titles, new windows, personal data fields, link titles, sorted columns, quiz navigation, H5P frames, repeated actions in tables.
- **1.50.0**: no new setting; upgrade the site. More defects of Moodle repaired in the page: hidden labels given as titles, the lists that update the page say it, links made buttons, status messages told.
- **1.49.1**: no new setting; upgrade the site. The guide reads the IMS content packages as the SCORM packages.
- **1.49.0**: no new setting; upgrade the site. The guide « Accessibility of the course » reads the SCORM packages (Storyline, Rise, HTML pages): images and buttons without a useful text alternative, sounds without captions, documents; the tool is named, with its advice.
- **1.48.2**: no new setting; upgrade the site. The accessibility score of a course rounded down: 100 % only when no mistake is left.
- **1.48.1**: no new setting; upgrade the site. The link to « Épure and personal data » in Appearance › Themes and in the card « Appearance » of the home of the administration.
- **1.48.0**: no new setting; upgrade the site. The public page « Épure and personal data » (`/theme/epure/dataprotection.php`), for the data protection officer.
- **1.47.0**: no new setting; upgrade the site. Two capabilities for the guide « Accessibility of the course » (cloned from « Update course settings »: nothing changes until a role is changed), the state of the computation of the scores in the management dashboard, the public page « What Épure covers » (`/theme/epure/coverage.php`), and the pages of accessibility of the theme in a category « Accessibility (Épure) » of the reports and in the common tasks of the administration.
- **1.46.0**: no new setting; upgrade the site. The text of a PDF in the preview of the files (« Show the text ») and under a PDF shown in the page of a resource, read aloud by « Aa »; read by a bundled library (smalot/pdfparser).
- **1.45.0**: no new setting; upgrade the site. The reading aloud of « Aa » reads the boxes of C4L (« Key concept », « Tip »…) and the other texts written without a paragraph, each box with its name, and the text alternatives of the images.
- **1.44.0**: no new setting; upgrade the site. The points of accessibility confirmed in the guide of a course are backed up and restored with the course (who confirmed them, with the users).
- **1.43.0**: no new setting; upgrade the site. Defects of Moodle found by an RGAA audit repaired in the page: the calendar month table has a caption and column headers; Space presses the links made buttons; a required field says « (required) » in its label; the unnamed navigations get a name; the search of « My courses » has a visible label.
- **1.42.0**: no new setting; upgrade the site. « Aa » says when the display is the one the user chose (a dot, « customised » in its name); a guide « Which profile to choose? » to print or to give (`/theme/epure/profiles.php`).
- **1.41.0**: no new setting; upgrade the site. The PDF of « My summary » is tagged for the screen readers (PDF/UA-1), with PHP 8.2 and later (a bundled library, tc-lib-pdf); with PHP 8.1, as before.
- **1.40.0**: no new setting; upgrade the site. With IOMAD, each company can publish its own accessibility statement (company profile › Appearance › Footer); its users, its login page and its address show it.
- **1.39.0**: no new setting; upgrade the site. The score of accessibility of each course in the table of « My courses » of the teachers and in the bar of the edit mode; the accessibility of all the courses in a file, from the management dashboard.
- **1.38.0**: no new setting; upgrade the site. The management dashboard: the accessibility of all the courses, by category, week by week, read each night by a new scheduled task (and kept in a new table).
- **1.37.0**: no new setting; upgrade the site. Accessibility of the course: the severity of each mistake (blocking, serious, minor), a score of the course, « To fix first » and a filter.
- **1.36.0**: no new setting; upgrade the site. « Aa »: reading aloud with the voices of the device, and for the visitors too (kept in their browser, on the login page too). Accessibility of the course: empty titles, moving texts, own order of the key Tab, ids used twice.
- **1.35.0**: no new setting; upgrade the site. « Aa »: profiles (dyslexia, low vision, concentration, no flashing), text up to 200 %, a reading ruler or mask, colours yellow on black and cream, the font Lexend; the setting « Button Aa » warns when local_accessibility, local_a11y or local_accessibilitywidget is installed.
- **1.34.2**: no new setting; upgrade the site. The circle of « Moodle is working » turns in Chrome while the next page is awaited; with less motion asked, it moves a quarter of a turn each second.
- **1.34.1**: no new setting; upgrade the site. The number of the version in the form of a date, as the Moodle plugins directory asks.
- **1.34.0**: no new setting; upgrade the site. Accessibility of the course: give the vague links a text, put the levels of the titles in order and take the colours too little contrasted away there.
- **1.33.0**: no new setting; upgrade the site. Accessibility of the course: give a title to the frames, say where the links of images lead and mark the header of the tables there.
- **1.32.0**: no new setting; upgrade the site. Accessibility of the course: rename there an activity whose name another shares, or says nothing.
- **1.31.1**: no new setting; upgrade the site. On Moodle 5.3, the links of the header and the switch « Edit mode » readable on a header coloured by the custom SCSS of the theme.
- **1.31.0**: no new setting; upgrade the site. With IOMAD, the management dashboard of each company, from the IOMAD dashboard; those who see all the companies choose one from a list.
- **1.30.0**: no new setting; upgrade the site. A management dashboard (Site administration › Reports): the activity of the last 30 days compared with the 30 days before, the courses most followed, the completion of the courses.
- **1.29.0**: no new setting; upgrade the site. The pages of settings of the administration are in cards, one per title.
- **1.28.0**: no new setting; upgrade the site. During a quiz attempt, the panel of the questions tells how many questions are answered, out of how many.
- **1.27.0**: no new setting; upgrade the site. The bar of the buttons to save of the long forms tells whether the changes are saved, or which fields to correct, announced to screen readers.
- **1.26.0**: no new setting; upgrade the site. The progress of the sections and of the banner of a course follows an activity marked as done on the page, without reloading.
- **1.25.0**: no new setting; upgrade the site. After each update, the home of the administration tells what is new since the version installed before.
- **1.24.0**: two new display preferences of the panel « Aa », off by default (and two settings of the display by default of the site): stop the animated images, always show the scroll bars.
- **1.23.0**: no new setting; upgrade the site. Keys of navigation (next and previous activity or section, dashboard, « My courses », calendar, « To do »), off by default, turned on by each user in the help of the shortcuts.
- **1.22.0**: no new setting; upgrade the site. A page « To do » for the learners: their activities still to do in all their courses, grouped by deadline and filtered by course and by period.
- **1.21.0**: no new setting; upgrade the site. The preview of the files shows the text of the office documents (Word, PowerPoint, Excel, LibreOffice): titles, lists, tables, slides and sheets. The getting started with Épure shows the tabs of the settings of the theme themselves; with IOMAD, each company has its own, offered to its managers on IOMAD's dashboard.
- **1.20.0**: no new setting; upgrade the site. The activities added since the previous visit of a learner are marked « New » on the page of the course, and counted on its card.
- **1.19.0**: no new setting; upgrade the site. The files of a course (PDF, image, video, sound, text) open in a preview on the page of the course, with the previous and next files.
- **1.18.0**: no new setting; upgrade the site. The table of the courses you teach on « My courses »; the getting started with Épure, offered once on the home of the administration (on a site already set up too: « Do not show again » closes it).
- **1.17.2**: no new setting. The badges of the design system of Moodle (dates of the activities in Moodle 6.0) readable in dark mode.
- **1.17.1**: no new setting. On Moodle 5.3, the experimental colour modes of Boost are ignored on the pages of Épure, whose own dark mode decides.
- **1.17.0**: no new setting; upgrade the site. The widgets of Moodle (quiz, forms, grading, gradebook) in the pre-audit, fixed where the theme can; a visual regression in the tests.
- **1.16.0**: no new setting; upgrade the site. The guide checks the colours and the languages of the texts, exports its report and describes the images in place.
- **1.15.2**: no new setting.
- **1.15.1**: no new setting; upgrade the site (a new cache).
- **1.15.0**: no new setting; upgrade the site so that Moodle reads the new observer of Épure (or purge the caches).
- **1.14.0**: no new setting. The guide also judges Learning map, Lightbox Gallery and Mindmap.
- **1.13.0**: no new setting; upgrade the site so that Moodle reads the new hooks of Épure (or purge the caches).
- **1.12.0**: no new setting. Custom SCSS can use the tokens `--epure-motion`, `--epure-ease` and `--epure-lift`, which reduced motion sets to nothing.
- **1.11.0**: no new setting; a new scheduled task (erasing the content of the « My summary » documents expired). The documents issued before keep a validity without limit, and can now be revoked or deleted by their learner.
- **1.10.0**: no new setting. The guide « Accessibility of the course » reads the 44 modules of other plugins most installed (the directory of Moodle, by installs), from their tables as published.
- **1.9.0**: no new setting. The guide « Accessibility of the course » covers every module of Moodle (also workshops, glossaries, feedbacks, databases), asks to confirm the content of the packages and external tools, and lists the modules of other plugins; a plugin can have its content read (docs/Accessibilité.md).
- **1.8.0**: no setting changes. IOMAD 5.0 is tested; the field of the custom SCSS gives a partial check for a transparent or variable background of the header; the guide reads the texts in Markdown.
- **1.7.0**: no new setting. The header colour has a third choice, a gradient from the brand colour to the accent colour; a header painted by the custom SCSS gets its text and icons in the colour that reads on it, and the field of the SCSS says the contrast reached; the computed palette is shown under the colours.
- **1.6.2**: no setting changes. The SCORM player no longer overflows onto the previous and next activities; the white drawer of the phones shows the logo for a light background.
- **1.6.1**: no setting changes. The page of a section leads to the previous and next sections, and to the next activity after it.
- **1.6.0**: no new setting. **The accessibility statement follows the default country of the site** (Location settings): French model in France or without a country, European model (EN 301 549) in the rest of the EU and the EEA, WCAG 2.1 AA elsewhere. Check that country before publishing.
- **1.5.3**: no setting changes. In dark mode, the buttons of the drawers take the colour of the brand, and the edges of the fields and of the secondary buttons reach 3:1.
- **1.5.2**: no new setting. **The content checker now follows the setting « Accessibility of the course »** (Accessibility tab, off by default): a site that wants it without having turned the guide on turns that setting on.
- **1.5.1**: no setting changes. On phones, the banner of the course gives the edit mode to its teachers, and the header keeps its switch on the screen whatever plugins add to it (Boost dark, Moodle Adminer).
- **1.5.0**: no setting changes. The guide « Accessibility of the course » reads the documents of Word, PowerPoint, Excel and LibreOffice and the PDF files given in the courses; a new cache `documentcheck` keeps what it finds by content of file.
- **1.4.1**: no setting changes. The documents with macros and the RTF files are documents to confirm.
- **1.4.0**: no setting changes. A line under each editor tells the mistakes of accessibility as the content is written; the guide « Accessibility of the course » gives each mistake with its chapter, page or question. The reading mode of the activities is put aside in edit mode.
- **1.3.0**: no setting changes. The key « ? » opens the help of the keyboard shortcuts; each user can turn the key off in that window (new user preference `theme_epure_shortcuts`).
- **1.2.0**: no setting changes. The quick search is also offered to the visitors who are not logged in and the guests (on a site open without logging in), with a public web service `theme_epure_quick_search_public` that answers what a visitor sees: the courses of the catalogue, the categories and the public pages.
- **1.1.0**: a new setting, **Accessibility of the course** (Accessibility tab), off by default. The upgrade creates the table `theme_epure_a11ycheck` (the points confirmed by the teachers) and two caches. The reminder `theme/epure/checklist.php` is open without logging in.
- **1.0.2**: no setting changes. The upgrade creates the table `theme_epure_summary` (the « My summary » documents issued as PDF), and the page of verification `theme/epure/verify.php` is open without logging in. The string `quicksearch_searching` is removed, as it is no longer shown.
- **1.0.0**: the plugin moved to its own repository, [moodle-theme_epure](https://github.com/ericfalcon/moodle-theme_epure), with the plugin at its root. The folder stays `theme/epure` and the settings are kept; download the new versions from its releases.
- **0.28.5**: the choices of the corner style are named « Slightly rounded (almost square corners) », « Moderately rounded » and « Very rounded » instead of « Sharp », « Soft » and « Round ». The saved values do not change.
- **0.26.0**: the settings are grouped in tabs (Identity, Navigation, Courses, Accessibility, Appearance, Mobile, Login page, Footer, Advanced). Their names and saved values do not change.
- **0.22.0**: the settings are ordered differently (brand identity, typography and display, pages and navigation…), without being renamed.
- The former companion plugin « Épure tools » (`local_epure`): the theme took over its settings. Uninstall it in Site administration › Plugins › Plugins overview; the vocabulary page warns while it is installed.

## Settings

Site administration › Appearance › Themes › Épure.

The settings are grouped by subject in tabs: Identity, Navigation, Courses, Accessibility, Appearance, Mobile, Login page, Footer and Advanced. The settings keep their names from one version to the next; when one is moved or renamed, the [upgrade notes](#upgrade-notes) say so.

### Identity

The logos come first: their colours are then proposed for the brand colour, just below.

| Setting | Effect |
|---|---|
| Logo | Shown in the header and on the login page. Transparent backgrounds are supported (SVG, PNG, WebP). Without a logo, the ones from Appearance › Logos are used. |
| Logo for the brand-coloured header | Optional: a version that is legible on the brand colour, often white on a transparent background. |
| Logo for phones | Optional: a small or square version of the logo, shown in the phone header next to the menu button, where Moodle shows no logo. |
| Favicon | Optional: the icon of the site in the browser tabs and bookmarks (ICO, PNG or SVG). Without it, the one from Appearance › Logos. |
| Brand colour | The whole palette is derived from it: hover states, tinted backgrounds, link colour. Colours are adjusted automatically to meet the WCAG 2.2 AA contrast requirements, and the resulting contrast is shown below the setting. |
| Accent colour | Optional: the colour of the progress bars and of the completed sections, to set them apart from the brand colour. Empty: the brand colour. With IOMAD, a company with its own colour keeps it everywhere. |
| Header colour | White with an underline in the brand colour, filled with the brand colour, or a gradient from the brand colour to the accent colour. Text and icons take whichever colour is most legible; on a gradient, the one that reads on both ends, which are adjusted as little as needed to reach 4.5:1. |

Below the brand colour, the theme suggests the **colours of the logo**, including accent colours that take up little space (thin lettering, a small emblem), and a logo just uploaded above even before it is saved: click a swatch, or click directly on a point of the logo (eyedropper), then save. Only hex codes are accepted, since the accessible palette is calculated from them.

The tab ends with the **e-mails** in the colours of the brand (see Branded e-mails) and a link to the "Épure: vocabulary" page.

### Navigation

| Setting | Effect |
|---|---|
| Main bar | Moodle's main menu and the custom menu items, set in Appearance › Advanced theme settings (the tab links to it). |
| Quick search | The search window of the header, Ctrl+K (see Quick search). |
| Breadcrumb | The path of the page above its title: shown, shown on large screens only, or hidden. |
| User menu | Links are added in Appearance › Advanced theme settings (User menu items); the tab links to it. |
| Simplified view of the learner | Off by default; can be set per IOMAD company. For whoever manages no activities: the navigation of a course reduced to Course, Grades and Badges (the other pages under « More »), the other pages of an activity under « More », the user menu without calendar, private files and reports, the drawer of the blocks closed when a page opens, a discreet help button. Nothing is removed. Whatever the setting, « Badges » shows in a course only when it has an active badge, or for whoever can create badges there. |

### Courses

| Setting | Effect |
|---|---|
| My courses by role | See My courses page. |
| All the companies in My courses (IOMAD) | Off: as IOMAD, only the courses of the company the user is logged in. On: a learner of several companies sees all their courses, those of their other companies with the name of the company, and each course opens in its company (its colours, its activity counted for it). Not for the managers and the administrators. |
| Course catalogue | See Course catalogue. |
| Course banner | See Course page. |
| Progress of the sections | On the course page, how many of its activities the learner has completed in each section and subsection. |
| Learner overview on the dashboard | See Learner dashboard. |
| My summary | Off by default. See Learner dashboard › My summary. |
| Activity icons | In the brand colour (the default), in Moodle's colours, one per kind of activity (assessment, content, communication…), or hidden for more sober course pages (the activity chooser keeps them). With IOMAD, each company can make another choice. |
| Activity pages | The strip at the top and the previous and next activities (see Activity pages). |

### Accessibility

The **display preferences**: the button « Aa » of the header can be turned off, and the display by default of the site is set for visitors and for users who have not chosen theirs (see Accessibility). The guide **Accessibility of the course** for the teachers, off by default. Then the **accessibility statement**.

### Appearance

| Setting | Effect |
|---|---|
| Font | Bundled fonts: IBM Plex Sans, Inter, Source Sans 3, Figtree, Lato, and, for readability, Atkinson Hyperlegible, Lexend and OpenDyslexic. Or upload your own font. |
| Uploaded font | Font name and `.woff2` or `.woff` files (regular required, bold optional). Check that the font's licence allows its use on a website. |
| Corner style | Slightly rounded (almost square corners), moderately rounded (the default) or very rounded: cards, buttons, form fields, chips, and the sections and activities of the course pages, each level a little less rounded than the one holding it (section, then activities and subsections, then the activities of a subsection). With « Slightly rounded », chips become rectangles with softened corners. |
| Density | Comfortable, or compact: less space around and between the elements, for more content on the screen. |
| Dark mode | Never, automatic as the device, or always (see Dark mode below). |

All fonts are served by your own site. The theme makes **no calls to Google Fonts** or to any other external service.

### Mobile

| Setting | Effect |
|---|---|
| Mobile navigation bar | See Mobile navigation bar. |
| Blocks on phones | In their drawer, opened by a button at the side of the screen, or hidden, for pages limited to their content. |
| Dashboard on phones | The overview of the learner and the blocks, or the overview only. |
| Moodle app in the colours of the brand | See Moodle app. |
| Installable web app | Off by default; with its name and icon (see Installable web app). |

### My courses page

The courses you **teach** and the courses you **take** are shown in two sections ("Programmes I teach", "Programmes I take", using your vocabulary). Users with only one role see a single list.

| Card for a course you take | Card for a course you teach |
|---|---|
| Progress, next activity to do, next deadline, Start / Continue / Review button, Completed label | Banner and role badge, participants, learners active this week, assignments to grade, shortcuts to Participants, Grades, Settings |

The courses you teach show as **cards** or as a **table** (Cards / Table button, the choice kept in your preferences): learners, active this week, to follow up (no access to the course for 14 days), the completion of the learners, to grade, next deadline. Each column sorts with the keyboard; on phones, each row becomes a card; the table downloads (CSV, Excel, ODS, PDF…).

A search box (accent-insensitive) and In progress, Future and Past filters complete the page. Starred courses come first, followed by the most recently accessed; courses you have hidden stay hidden. A teacher is identified by the capability to view all grades in the course (`moodle/grade:viewall`). With IOMAD, which replaces Moodle's block with its own ("My courses" with available, in progress and completed tabs), the same layout applies, with an extra "Programmes available" section and IOMAD's certificate download button. The "My courses by role" setting (Courses tab): untick it to restore the Moodle or IOMAD block.

### Login page

| Setting | Effect |
|---|---|
| Layout | Split screen: a brand-coloured visual next to Moodle's login form (on phones, only the form is shown). Or a centred form. |
| Headline and supporting text | Shown on the visual. Without a headline, a default sentence is used. |
| Background image | Optional. A brand-coloured overlay is placed over it, with the opacity needed to keep the text legible (AA contrast) whatever the image. |

The form itself is still Moodle's own: it follows each version (4.5 to 5.3) and the configured authentication methods.

### With IOMAD

Épure applies the appearance you define for each company in IOMAD (IOMAD dashboard › Edit company › Appearance):

| Company IOMAD setting | Effect in Épure |
|---|---|
| Heading colour (or, if not set, link colour) | Becomes the company's brand colour: the accessible palette is recalculated for it (header, buttons, links, AA contrast). |
| Company logo | Replaces the Épure logo for the company's users, in the phone header too. |
| Custom CSS | Added to the pages of the company's users. |

These settings apply to users assigned to the company, and to an administrator who has selected the company in the IOMAD dashboard. Only hex colour codes are taken into account. IOMAD's main colour (page background) is not applied, to preserve legibility.

**IOMAD dashboard**: the IOMAD dashboard keeps its actions, tabs and permissions, but Épure changes its presentation:

- the selected company in the header, with its logo, a direct link to its course category and its subcategories (the management page for those who manage courses, the course list otherwise), a link repeated at the top of the Courses tab, and the company selector alongside;
- the company's key figures: users (and those active this week), courses, licences used out of those allocated, completions over the last 30 days; each one leads to the corresponding IOMAD page;
- understated tabs, underlined in the brand colour, that scroll on mobile;
- actions as cards, **grouped by intent** within each tab: Create, Configure, Manage, Import and export, Follow up;
- the company's palette instead of IOMAD's fixed colours, and tabs that are accessible to screen readers.

**Manage courses** (IOMAD course settings): the IOMAD table gains a **Category** column, after the course column, with the full path of its category (for example "Clinique des Tilleuls / Soins infirmiers").

**Everything is set in the company's profile** (IOMAD dashboard › Create company or Edit company › Appearance). Épure arranges that part in numbered steps, organised as the tabs of the theme settings, and moves IOMAD's own fields into them:

1. **Theme**: the theme of the company.
2. **Identity**: *Logos* (IOMAD's logo, compact logo and favicon, then the logo for the brand-coloured header), then *Colours* (brand colour, header colour, colours of the activity icons), then *Certificates*. The logos come before the colours, because their colours are proposed for the brand colour.
3. **Appearance**: font, dark mode.
4. **Pages and navigation**: *Navigation* (mobile navigation bar), *Pages* (course banner, learner overview).
5. **Footer**.
6. **Vocabulary**.
7. **Advanced settings**: IOMAD's custom CSS and custom menu.

In the theme settings, the settings of step 4 are in the Courses tab (course banner, learner overview) and the Mobile tab (mobile navigation bar).

If the company chooses a theme other than Épure, nothing of Épure remains: IOMAD's form is shown as IOMAD shows it (order, fields, note), and the users of the company see that theme as it is without Épure (original words of the language pack, Moodle's e-mails). The Épure settings of the company are kept and apply again if it goes back to Épure.

A company can choose Épure whatever the theme of the site: even when the site uses Iomad, the Épure settings appear in the form as soon as Épure is chosen for the company.

The change of theme applies from the next page to the users of the company already logged in (Moodle otherwise kept the former theme until they logged in again). The pages take the theme of the selected company, for administrators too: an administrator who chooses a company in IOMAD sees the pages as its users do, in its theme; without a selected company, the theme of the site.

The Épure settings:

| Company setting | Effect |
|---|---|
| Brand colour | Any colour code, a colour picker, or the colours of the company's logo (swatches and eyedropper, including for a logo that has just been uploaded). Empty: IOMAD's heading colour, otherwise the site's colour. The accessible palette is recalculated. It also replaces the accent colour of the site. |
| Accent colour | Progress bars and completed sections. Empty: the company's brand colour, otherwise the site's accent colour. |
| Header colour | As the site, white, brand colour, or gradient from the brand colour to the accent colour. |
| Corner style | As the site, slightly, moderately or very rounded. On Moodle 4.5, the corners compiled into Bootstrap 4 (Moodle's fields and buttons) keep the site's; those of Épure and, from Moodle 5.0, those of Bootstrap follow the company. |
| E-mails in the colours of the brand | As the site, on or off, by the company of the recipient. |
| Course banner | As the site, shown or hidden, for the company's users. |
| Learner overview on the dashboard | As the site, shown or hidden. |
| Mobile navigation bar | As the site, shown or hidden. |
| Dark mode | As the site, never, automatic based on the device, or always. |
| Navigation | As the site, or another choice for the breadcrumb, the quick search, the activity pages, the blocks and the dashboard on phones. |
| Pages | As the site, or another choice for the course catalogue, the progress of the sections and My courses by role. |
| Login page | Layout, headline and supporting text of its login page (its own address or its link `login/index.php?id=…&code=…`), which also takes its colours, its logo and its name. Empty fields: the site's. |
| Footer | Text (in the editor of Moodle), legal notice, privacy, contact, other links; an empty field uses the site's value, shown greyed out. |
| Logo for the brand-coloured header | Optional: a version of the logo that is legible on the company's brand colour, often white on a transparent background. |
| Font | As the site, one of the 8 bundled fonts, the font uploaded for the site, or a font uploaded for the company (name, normal and bold files in woff2 or woff; check that its licence allows its use on a website). Without a normal file, the font of the site is kept. |

IOMAD's native fields (logos, custom CSS and menu) are placed in these steps; Épure declares itself an IOMAD theme so that IOMAD displays them. IOMAD's colours (heading, main, link), which are only used by IOMAD themes, are hidden as long as the company uses Épure; a heading colour that has already been saved is carried over as the brand colour. Finally, the **Vocabulary** section sets the company's words, in French and in English: its words for "course", "student" and "teacher" ("programme" and "trainee" for one company, "module" and "employee" for another), and for "company" and "department" ("client" and "team", "agency" and "service"). Épure declares itself an IOMAD theme so that IOMAD displays these fields. The words of the platform are chosen on the "Épure: vocabulary" page; a company without its own words uses those.

Since language packs are shared by the whole site, these words are applied when strings are loaded, by a string manager that the theme enables on each page (Moodle's `$CFG->customstringmanager` mechanism), with a cache per company. **No change to `config.php` is needed.** It is only enabled if words have been chosen; if `config.php` already defines another string manager, that one is kept and the "Épure: vocabulary" page says so.

### Vocabulary

Site administration › Appearance › Themes › Épure: vocabulary (also linked from the theme's Identity tab).

Choose, for French and English, the words used for:

| Item | Words offered in French | Words offered in English |
|---|---|---|
| Courses | cours, formation, parcours, module, other | course, program, programme, module, class, learning path, other |
| Students | étudiant, apprenant, stagiaire, participant, collaborateur, other | student, learner, trainee, participant, employee, other |
| Teachers | enseignant, formateur, tuteur, intervenant, professeur, coach, other | teacher, trainer, tutor, instructor, facilitator, coach, other |

The vocabulary applies to **the whole of Moodle**: menus, Dashboard, course lists, participants, roles, reports, notifications, as well as plugin and IOMAD pages.

In French, the plugin does more than swap one word for another: articles, elision and agreement follow the chosen word. "Tous les cours" becomes "Toutes les formations", "Ce cours est masqué" becomes "Cette formation est masquée", and "l'étudiant" becomes "le stagiaire". For a word of your own, enter its singular, its plural and its gender.

How it works:

- the strings are written with Moodle's native **Language customisation** tool (`fr_local` and `en_local` packs): no Moodle file and no `config.php` is modified;
- strings you have customised yourself in that tool are kept, never overwritten;
- every rewritten string can still be edited in the customisation tool;
- "Restore Moodle's wording" removes only the strings written by the theme, as does uninstalling the theme;
- the words stay in place whatever theme a course or user uses;
- the first run takes about twenty seconds per language (Moodle loads the language pack into the tool), later runs a few seconds.

After each update of Moodle or of a language pack, apply the vocabulary again to cover the new strings (see [Upgrading](#upgrading)).

**Languages.** The vocabulary is applied in French and English, whose grammar the theme knows: in French, the articles, the elision and the agreements follow the word chosen; in English, the singular and the plural. The other installed languages keep Moodle's wording. The same mechanism would suit Spanish, Italian or Portuguese (gender and elision); German would need more (cases, compound words). Each new language needs a native reviewer and test sentences (see the roadmap).

With IOMAD, the same page offers the words "company" and "department" for all companies; each company can choose its own in its profile, as well as its words for "course", "student" and "teacher" (see the IOMAD section).

### Advanced settings

Initial SCSS (to override variables) and SCSS added at the end of the stylesheet.

## Footer

At the bottom of every page, including the login page: the site name, free text written in the editor of Moodle (the organisation's address, in columns if you wish: a table, or a row of Bootstrap in the source code), then the **Legal notice**, **Privacy**, **Accessibility: …** (once the statement is published) and **Contact** links, and custom links. It is set in the **Footer** tab of the theme settings; with IOMAD, each company can have its own text and links (company profile › Appearance). When left empty, the "Privacy" and "Contact" links use Moodle's own when it has them (site policies, contact site support form).

## Key figures

On a Moodle site without IOMAD, the Dashboard of platform managers starts with its key figures: users (and those active this week), courses (and visible courses), active enrolments, completions over the last 30 days. With IOMAD, these are the figures of the selected company, at the top of the IOMAD dashboard.

## Installation and upgrades: "Moodle is working…"

On installation and upgrade pages (Moodle upgrade, new settings, plugins, installation from a ZIP file, environment check), clicking "Continue", "Install plugin" or "Upgrade Moodle database now" displays, after half a second, a "Moodle is working… Do not close or reload this page" window. It prevents a second click and is announced to screen readers. The script is written into the page, without Moodle's JavaScript loader, so that it also works during an upgrade.

## Activities in the colours of the brand

- **H5P**: H5P shows its contents in a frame of their own, which the styles of the theme do not reach. Épure adds to them a style sheet in the brand colour (of the company with IOMAD): buttons, chosen answers, score and progress bars, for the recent content types (H5P theme variables) and the older ones (Course Presentation, Interactive Video…). The green and red of right and wrong answers are kept. Contents that come from elsewhere (SCORM packages, external tools, PDF, embedded videos) keep their own colours.
- **Quizzes**: the question on a light tint of the brand, the feedback in a neutral box, and a clearer quiz navigation (number in the middle, current page in the brand colour, answered questions tinted, right and wrong answers marked at the bottom of their button).
- **Lessons**: the answers one under the other, as cards, the chosen one highlighted, and the progress bar in the brand colour.
- **Radio buttons and check boxes**, everywhere, in the brand colour.
- **Forums**: the posts as cards, the first one marked in the brand colour, the replies on a line that shows the thread. **Glossaries**: the index as buttons, the entries as cards. **Assignments**: the status as a card. **SCORM**: the information as boxes, and in the player a table of contents with the current item in the brand colour. **Books and pages**: the current chapter, the chapter arrows and the quotations in the brand colour, the text at a readable length.
- **Administration in cards**: the home of the site administration opens with « Common tasks » in cards (Users, Courses, Appearance, Plugins, Reports, Server and, with IOMAD, IOMAD); every tab of the administration shows its parts as cards. Nothing is removed: all the tabs and their links stay.
- **Getting started by role**: three short guided tours, each opening with a welcome message: the learner on the dashboard, the teacher on the course page, the manager on the dashboard. They are user tours of Moodle, created once with the theme: the administrator can edit, disable or delete them (Site administration › Appearance › User tours). They show only with Épure, and to their audience through the filter « Épure audience » (learner, teacher, manager).
- **Course edit mode**: a bar « Edit mode on » with a button « Finish editing »; the buttons to add content and sections easy to see (the « + » between the activities always shown on touch screens); the menus of the sections and activities easier to read, « Delete » apart and in red; « Bulk edit » as a button. Moodle's course editor works as before.
- **Adding a block**: in edit mode, a dashed card « Add a block » with a sentence of what can be added (timeline, calendar, badges…); the window lists the blocks with their icon and « Add », and a search keeps those whose name holds the words typed. The links that add the blocks stay Moodle's.
- **File picker**: the window with rounded corners, the repositories as a side menu (chips on phones), quiet toolbar buttons, the files as tiles, the details and the tree readable in dark mode, the drop area and the « Choose file » button in the style of the theme. Moodle's behaviour is unchanged.
- **Badges**: the badges of the user as cards; the page of a badge with its image on a tint of the brand.
- **Reports**: the row under the pointer highlighted in the grader report, the completion report and the IOMAD reports.
- **IOMAD certificates**: in the company form (Identity › Certificates), a frame in the brand colour of the company can be used for its certificates, in place of its current frame. When the company, or the site for a company without a theme of its own, no longer uses Épure, its former frame and « Use border » setting come back before any certificate is made.

### Moodle app

With the setting « Moodle app in the colours of the brand » (Mobile tab), the Moodle app takes the brand colour, the header and the font of the theme, in light and dark mode, and with IOMAD those of the company of the user (the site's on the login screen). The theme sets the style sheet of the app (Site administration › Mobile app › Mobile appearance › CSS) and gives it a new address at each change of the appearance; turned off, it takes it out. Users who see the site with another theme get an empty style sheet.

The app applies that style sheet only when the Moodle app plan of the site includes the **remote themes**: the free plan does not, and there the app keeps its own colours (Site administration › Mobile app › Moodle app subscription says whether the plan includes them). The display preferences of « Aa » (their page is in the menu of the app) and, on iPhone and iPad, the size of the text of the phone do not depend on it: the site plugin of the theme gives them to the app in every plan, with or without the setting.

## Installable web app

With the setting « Installable web app » (Mobile tab, off by default), the platform can be added to the home screen of phones and computers from the browser, as an application: its icon, its name, its colour, without the address bar. It does not go through the app stores, nor through the Moodle app.

- The theme adds a web app manifest (name of the site, short name from the setting « Name of the web app » or the short name of the site, brand colour, icons of 192 and 512 pixels), an icon for iOS and the colour of the browser bar. With IOMAD, the colour is the one of the user's company.
- The icon is the one uploaded (« Icon of the web app », a square PNG of at least 512 × 512 pixels); without it, the theme draws the initial of the site on the brand colour.
- A service worker, served from `theme/epure/webapp/sw.php` for the whole site, only keeps a page « You are offline », shown when a page cannot load. Nothing else is cached: Moodle's pages always come from the network.
- When the web app is turned off, or for a user who no longer sees Épure, the service worker removes itself and its cache. The pages of Épure remove it at once when the setting is turned off; with another theme, the browser gets a service worker that removes itself at its next check (after at most an hour of use, or at the browser's own daily check).

Once the theme is uninstalled, its files are gone and browsers keep the last service worker, which only shows the offline page when the network is down: turn the web app off and let users visit the site before uninstalling Épure.

## Dark mode

The **Dark mode** setting (the theme's Appearance tab) can be *Never*, *Automatic, as the device* or *Always*. With IOMAD, each company can make a different choice in its profile. Each user can also choose their display in their preferences ("Aa" button): as the site, light, dark, or as their device.

Dark colours are calculated from the brand colour, with the same AA contrast; a brand-coloured header keeps its colour. Moodle and IOMAD pages (dashboards, courses, forms, menus, tables) switch to dark; the text editor keeps the appearance of its own theme. The buttons that open the drawers (course index, blocks) take the colour of the brand; the edges of the fields and of the secondary buttons reach 3:1 on the dark surfaces (WCAG 1.4.11).

## Error pages, user tours and printing

- **Error pages**: instead of Moodle's red box, a card in the colours of the brand says in plain words what happened (*Page not found*, *Access denied*, *Content not available*, *Session expired*, or *Something went wrong*), keeps Moodle's message under it and leads to the dashboard, or to the login page. Moodle's « page not found » page (`error/index.php`) gets the same card.
- **User tours**: their steps take the colours of the theme, in light and dark mode, and the element shown is outlined in the brand colour. Moodle keeps the tours it ships for the Boost theme (the *Theme* filter of each tour): to show them with Épure, add it to that filter in Site administration › Appearance › User tours.
- **Printed pages and PDF** (printing from the browser): at the top, the logo and name of the site, or of the IOMAD company, over a line of the brand colour; then the title of the page and its content, without the menus, panels and buttons of the screen. Always light, even when the screen is in dark mode.

## Learner dashboard

For a user who takes courses, the Dashboard starts with an overview, above Moodle's blocks:

- **Pick up where you left off**: the last course visited and not yet completed, with its image, progress, next activity and a button to continue;
- **In progress**: the other courses in progress, with their progress, and a link to "My courses";
- **This week**: their week, day by day, across all their courses (deadlines of the activities with their state, sessions and events of the calendar), the activities overdue first;
- **Completed**: completed courses, with their date, and a link to the user's certificates when the platform issues them (IOMAD, Certificate, Custom certificate).

The overview can be turned off in the theme's Courses tab ("Learner overview on the dashboard"); with IOMAD, each company can make a different choice in its profile. On phones, the dashboard can show the overview only, without the blocks (Mobile tab, "Dashboard on phones").

### My summary

With the setting "My summary" (Courses tab, off by default), the learner finds a link "My summary" in the "Completed" part of their overview, in the user menu (after "Grades") and in the reports of their profile. The page lists the courses they take with their progress, the date of completion, their grade (when the course shows the grades to the learners) and the activities they completed with their date, then their certificates. Their own data only. A button prints the page, in the colours of the brand.

**PDF with a code of verification.** « Download the PDF » issues a document: the summary of that moment, in the colours of the brand (of the learner's IOMAD company with IOMAD), with a code of verification (twelve letters and digits, such as ABCD-EFGH-JKMN) and a QR code. Each document is kept with what it showed, its date and its code. Whoever receives it (an employer, a funder, an auditor) scans the QR code or enters the code on the page of verification (`/theme/epure/verify.php`, open without logging in, as the codes of Moodle's certificates): the platform shows what it issued under this code, on which date, to compare with the document. An unknown code says that no document has it. Before downloading, the page lists what the recipient will see, and the learner chooses how long the document can be verified: 3 months, 1 year (by default) or without limit. Below, the documents issued, each with its code, date, validity and state, can be revoked (the page of verification then says only that it was issued and revoked) or deleted (the code no longer exists). A scheduled task erases the content of the documents expired. The PDF is tagged for the screen readers (PDF/UA-1, ISO 14289-1): its titles, paragraphs, tables, links and the QR code with its text are in its structure, in the language of the page, with embedded fonts (DejaVu Sans, for the letters of almost every language); the band of the brand and the footer are decorations, which the screen readers skip. It is made with tc-lib-pdf, the successor of TCPDF by the same author (LGPL, bundled in `thirdparty/tclib`), which needs PHP 8.2; each version of Épure checks it with veraPDF, the validator of the PDF/UA. With PHP 8.1 (Moodle 4.5), the PDF is made with Moodle's PDF library (TCPDF), not tagged: the page then stays the accessible version, and says so. The documents are exported and deleted with the privacy API, and deleted with the user. A note says what it proves: what the platform recorded, not on its own attendance nor the achievement of the objectives.

## Certificate template

With the plugin Certificate (tool_certificate), the page Site administration › Appearance › Themes › « Certificate template in the colours of the brand » creates, on a click, a template ready to use: a landscape A4 page with a frame in the colour of the brand, the logo of the site, the title, the name of the learner, the name of the course, the date of issue and a QR code to check the certificate. It is then a template like the others, edited and used in the courses with the Course certificate activity (mod_coursecertificate), and it stays if the site leaves the theme. With IOMAD, the frame of the certificates of each company stays an option of the company.

## Course page

At the top of each course, a **banner** shows the course image (or a generated pattern), its category and its title, with the breadcrumb and Moodle's usual actions. Then, depending on the role:

- **learner**: their progress, the next activity to do, the next deadline, and a **Continue** button that leads there;
- **teacher**: what the course holds under its title ("5 sections · 26 activities"), participants, learners active this week, assignments to grade, and shortcuts (participants, grades, settings), with, on phones, « Turn editing on » (the switch of the header can be pushed out of the screen by the buttons of plugins);
- **visitor** (guest, non-enrolled user): the image, category and title only.

For learners, the title of each section shows how many of its activities they have completed ("2/5", with a tick once the section is complete). The banner can be turned off in the theme's Courses tab ("Course banner"); with IOMAD, each company can make a different choice in its profile. The progress of the sections stays without the banner, and can be turned off on its own ("Progress of the sections"). The progress bars and the completed sections take the accent colour, when one is set (Identity tab).

**Subsections** (Moodle 4.5 and later): a section counts the activities of its subsections in its progress, and each subsection gets its own. The activities of a subsection come at the place of the subsection in the course order, for the next activity (banner, My courses, dashboard), the position in the course and the previous and next activities. On the course page, subsections are set apart by a tinted background and a band of the brand colour, in light and dark mode.

**Preview of the files.** On the course page, a click on a « File » resource opens its file in a window above the course, without leaving it: PDF, image, video, sound, text file, and the text of Word, PowerPoint, Excel and LibreOffice documents; with the previous and next files, « Open in a new tab » and « Download ». No setting: the preview opens when

- the user is logged in (not as a guest) and the **edit mode is off**;
- the click starts from the **course page** or the page of a section (not from the course index or another page), without Ctrl, Shift or the middle button;
- the resource has, in its settings (Appearance → Display), **Automatic** (Moodle's default), **Embed**, **In frame** or **Open**. With **Force download**, **New window** or **In pop-up**, Moodle keeps its usual behaviour.

If nothing opens, first check the display of the resource (« Force download », « New window » or « In pop-up ») and the type of the file (a ZIP archive is downloaded).

## Branded e-mails

The site's HTML e-mails (notifications, messages, forums, assignments, IOMAD e-mails…) get:

- the **logo** at the top (otherwise the site name) and a **rule in the brand colour**;
- the message in a card, with its links in the brand colour;
- a **footer** with the site name, the footer text and a "Manage my notifications" link.

With IOMAD, the logo, colour, name and footer text are those of **the recipient's company**. The template uses tables and inline styles, which e-mail clients can read, and adapts to narrow screens. To do this, Épure overrides Moodle's `core/email_html` template, including for e-mails sent by scheduled tasks. Branded e-mails can be turned off in the theme's Identity tab ("E-mails in the colours of the brand"): e-mails then go back to Moodle's layout.

## Quick search (Ctrl+K)

A **Search** button in the header, or **Ctrl+K** (**⌘K** on Mac) from any page, opens a search window. Ignoring case and accents, it finds:

- **menu pages**: primary navigation, user menu, course or page tabs (and therefore the IOMAD dashboard, Site administration, the calendar, grades… depending on each user's permissions);
- **my courses** and the **activities** in my courses, the best first (the name itself, then a name that starts with the query, then a name whose words start with it), in the 30 courses opened last; when more results are left, a link opens the page of all the results in my courses (`/theme/epure/search.php`), which reads all of them;
- other courses in the **catalogue**, with a link to the full search;
- for administrators, **administration pages** whose name or a setting matches, with a link to the administration search.

Visitors who are not logged in, and guests, get it too on a site open without logging in: it finds the courses of the **catalogue** (never a hidden course), the **categories** they can see and the **public pages** (log in, create an account when new accounts are open, the courses, the accessibility statement once published). A public web service answers only what a visitor sees; nothing is offered when the site requires logging in (`forcelogin`, on by default from Moodle 5.2 and with IOMAD). With IOMAD, where the courses and the categories belong to companies, a visitor searches the public pages only.

The ↑ ↓ arrows select a result, Enter opens it (Ctrl+Enter in a new tab), Esc closes the window. The window is an accessible dialog (list of options announced to screen readers, number of results). Search can be turned off in the theme's Navigation tab ("Quick search"). The quick search replaces Moodle's search button in the header; when Moodle's global search is enabled, the results end with "Search … in the whole site", which opens it.

## Mobile navigation bar

On phones, a bar fixed to the bottom of the screen, within thumb's reach, leads to the **Dashboard** (or to the site home if the Dashboard is disabled), **My courses**, the **catalogue**, **messages** (with the number of unread conversations) and the **profile**; the entry for the current page is highlighted. Moodle's floating buttons (help, course index) move up above it; on pages that have their own action bar at the bottom (grading, for example), it steps aside. It can be turned off in the theme's Mobile tab ("Mobile navigation bar") and, with IOMAD, for each company in its profile.

**The header on phones** keeps the user menu and the switch of the edit mode on the screen, whatever plugins add to it: the button of Boost dark (`local_boost_dark`) keeps its icon only, the link of Moodle Adminer (`local_adminer`) stays in the administration, the messages (in the bar at the bottom) and the arrow of the user menu leave it, and the logo for phones narrows first.

## Course catalogue

The courses page (`/course/index.php`) becomes a **catalogue**: subcategories as chips with their number of courses, then the courses of the category and its subcategories as **cards** (image, category, name, summary, teachers). Each card shows whether the user is **enrolled**, or how to get into the course (**open enrolment**, **guest access**). Moodle's bar stays at the top (category menu, search, management actions). Course search results are shown with the same cards.

Before enrolment, a course's enrolment page **introduces** it: a banner with the image and a button to the enrolment options, the summary, the **outline** (sections and number of activities), teachers, dates, contents by activity type and the course's custom fields. Hidden sections and activities are not listed.

With IOMAD, the catalogue only shows the categories and courses that IOMAD allows the user to see. The catalogue and the course introduction can be turned off in the theme's Courses tab ("Course catalogue").

## Activity pages

In Moodle 4 and 5, with the side course index, the links to the previous and next activity disappeared. Épure brings them back on every activity page:

- **at the top**, a strip with the course (back link), the activity's position ("Activity 3 of 12"), the learner's progress and a **Reading mode** button;
- **at the bottom**, the previous and next activities as cards (icon, name, section, or « Section › Subsection » for an activity of a subsection); after the last one, a card leads back to the course. Text and media areas and activities that the user cannot see are skipped.

**Reading mode** hides the side panels and centres the content; it is saved in the user's profile, and the Esc key exits it. The **Mark as done** button is enlarged and takes the brand colour. These additions can be turned off in the theme's Courses tab ("Activity pages").

## Accessibility

The theme targets WCAG 2.2 level AA, RGAA 4.1.2 and EN 301 549: calculated contrast (the text on the brand colour at 4.5:1 at least, whatever the colour, on hover too), keyboard focus always visible, a skip link, targets of at least 24 × 24 px, underlined links within text, and respect for the "reduce motion" setting.

**Accessibility of the contents.** As a teacher writes, a line under each editor tells what makes the content harder to use: images without a text alternative, images used as links without one, links without text or such as "click here", tables without headers, levels of titles skipped, a long text without any title, lists written by hand (lines that begin with a dash or a number), long addresses as the text of a link, texts written in capitals. Its button « Show » selects each element concerned in the editor. When the form is saved, Épure lists them again with "Fix", "Open the accessibility checker" (the one of TinyMCE) and "Save anyway". Nothing is blocked; no account is needed. The checker comes with the guide « Accessibility of the course » below: where the guide is off (by default), it is off too.

**Accessibility of a whole course.** Where the criteria of the WCAG 2.1 AA apply (the RGAA in France, the EN 301 549 in Europe, the laws of most countries; public bodies, some companies), the administrator turns on the guide « Accessibility of the course » (Accessibility tab; an IOMAD company can choose otherwise). The teachers who can change a course then find it in the menu of the course (« More »), in a line under the bar of the edit mode (« Accessibility: 3 points to fix, 2 to confirm — Open the guide »), beside each activity concerned in edit mode (« 2 points of accessibility »), and from the window of the content checker. The guide reads each part of the course:

- found by Épure: in the presentation of the course, the summaries of the sections and the texts of the activities (descriptions of every activity, pages, assignments, chapters of books, pages of lessons, questions of quizzes, instructions and conclusion of workshops, entries of the teachers in glossaries, texts of feedbacks, templates of databases, and the texts of the modules of other plugins most installed — Questionnaire, Unilabel, Content Pages, Interactive Video, Booking, Scheduler… —; in HTML or in Markdown), the mistakes of the content checker, frames without a title and videos without subtitles; the PDF files without structure (not tagged), without a language or made of scanned images; in the documents of Word, PowerPoint, Excel and LibreOffice, the images without a text alternative, the long texts without any style of title, the tables without a header row, the slides without a title, the sheets named by default and the missing title of the document; the names of activities that say nothing (« Document 2 ») or that two activities share, and the names of sections that say nothing (« Section 2 », « New section ») or that two sections share (minor; a field renames them in place);
- the H5P contents (H5P activity and the H5P plugin mod_hvp): the guide reads their content, deployed or in the .h5p package, as it reads the SCORM packages. The images without a text alternative; the uploaded videos without subtitles (blocking); in their texts, the vague links, tables, moving or low-contrast texts (serious). The online videos (YouTube…) are to confirm for their subtitles, the sounds for their transcript; the types some learners cannot use (spots on an image, answer spoken aloud, timeline) are to confirm, with another way to answer;
- the SCORM packages and IMS content packages: the guide reads their content as Moodle unzipped them, without running their scripts, and names their authoring tool. Articulate Storyline: each slide is read; the images and buttons seen by the screen readers whose text alternative says nothing (none, or the name of a file or of a shape) are counted once each (blocking), as the sounds without captions. Articulate Rise: its images without a text alternative (but those of decoration: cover, backgrounds, avatars of quotes), its vague links and tables, its Storyline blocks; its sounds and embedded contents (Genially…) to confirm. A package of HTML pages is read as a text of the course; Captivate and iSpring are named, with their advice. In all of them, the PDF files and documents are checked as those of the course. A package is corrected in its authoring tool, then published again: the guide says what to fix;
- to confirm by a teacher: the content of the external tools, the keyboard and the interactions of the SCORM and IMS packages, the content of the modules of other plugins that Épure does not know and that do not give it, and of the videos and meetings of other plugins (Zoom, Jitsi, Video Time…) (the setting of the guide lists them), the subtitles of the videos it cannot read (YouTube, Vimeo, video files), the transcript of the audios, the documents of an office suite, the extra time of the timed quizzes and of the assignments with a deadline (with a link to their overrides), the instructions of the activities where the learners act (assignments, quizzes, workshops, forums…), where they give some, and the use of colours in the texts that use colours (a colour of text, a highlight): a course without them has nothing of the kind to confirm. An assignment or a workshop without any instructions is a mistake (serious): the guide offers to write them in place, into the instructions of the activity. A box checked is confirmed for all the teachers of the course, with who confirmed and when; a file replaced is to confirm again.

Each point says what to do, with a link to change the activity. The guide prints as the report of the course (« Print the report »). The reminder « Making my courses accessible » (`theme/epure/checklist.php`, open without logging in, to give in a training) lists the points to check on one page to print, a star marking those the guide finds itself. What the guide reads is kept in a cache until the course changes; the confirmations are declared to the Privacy API. The learners see none of it.

**The accessibility of all the courses.** On the management dashboard (Site administration › Reports, and the dashboard of each IOMAD company), the section « Accessibility of the courses » gives the average score of the courses, how many have a blocking mistake, their mistakes by severity, the courses with the lowest scores (each linked to its guide), the categories with the lowest averages, and the score week by week over the last 12 weeks, with how many points it gained or lost. A list narrows it to a category, with its subcategories; the whole list downloads as a file (CSV, Excel, ODS, PDF…), each course with its category, its score, its mistakes by severity and when it was read. The teachers find the score of each of their courses in the table of « My courses » (column « Accessibility ») and in the bar of the edit mode of the course. Reading every course at each display would be too slow on a large platform: the scores are computed in the background by the cron. A course changed is read again a few minutes after its last change (the ad hoc task « Accessibility score of a course changed », once for several changes); each night, the scheduled task « Accessibility scores of the courses » reads the courses not read this week, as their guide does (from its cache when the course did not change), for at most 10 minutes per night, the others the next night. It keeps one score per course and per week, for a year. No setting: where the guide is on (Accessibility tab, or an IOMAD company that turned it on for itself); off everywhere, nothing is read and the section is not shown. Nothing about the users is kept.

**Display preferences.** The **Aa** button in the header (shortcut Alt + A; it is ignored while typing in a field or the text editor, where this combination can write a character depending on the system and the keyboard layout: « å » with Option + A on a Mac, « æ » or « á » with AltGr + A on some layouts) opens a panel in which each logged-in user chooses:

- the text size, from 90 to 200 % (90, 100, 115, 130, 150, 175 or 200 %), the page reflowing without scrolling across down to 320 pixels;
- a reading font: the site's font, Atkinson Hyperlegible, OpenDyslexic or Lexend;
- the colours: light, dark, as the device, yellow on black or cream; still images, scroll bars always shown, a stronger keyboard focus (a white ring inside a black one), a reading ruler or mask; reading aloud of the selection or of the page, with only the voices the browser reports as local; without a local voice for the language, nothing is read;
- a profile in one click (Dyslexia, Low vision, Concentration, No flashing), each choice then changed at will;
- more text spacing (the values from WCAG success criterion 1.4.12), shorter lines, enhanced contrast, underlined links, reduced motion;
- **shorter lines**: the long texts of the courses (pages, books, lessons, descriptions and instructions of the activities, summaries of the sections, posts of the forums) at 70 characters per line at most (WCAG 1.4.8). The width follows the size of the text: with a zoom of 200 % or a larger text, a line keeps at most 70 characters and fits the screen, without scrolling across.

The change takes effect immediately and is then saved in the preferences of the user's Moodle profile, one request at a time so that the last choice is the one kept, even when several are changed quickly: it applies on every page and on all their devices, from the very first page load. Visitors who are not logged in and guests can use « Aa » too, on the login page as well: their choices are kept in a cookie of their browser (`theme_epure_a11y`, a year), and nothing on the server. Until they choose, they get the display by default of the site, as do the users who have not chosen theirs: in the theme's Accessibility tab, the administrator sets the text size, the reading font, more text spacing, shorter lines, enhanced contrast, underlined links and reduced motion by default. The button « Aa » can be turned off in the same tab; preferences already chosen still apply. These preferences are declared to the Privacy API and exported with the user's data. When the display is the one the user chose, not the one of the site, the button says so: a dot in its corner and « (customised) » in its name. The guide « Which profile to choose? » (`/theme/epure/profiles.php`, open without logging in, linked from the panel and from the accessibility statement) tells the learners and those who help them whom each profile is for and what it changes, on one page to print.

**Accessibility statement.** The **Accessibility** tab of the theme settings fills it in on the model of the default country of the site (France: RGAA, law of 2005, Défenseur des droits; rest of the European Union and EEA: standard EN 301 549 and directive (EU) 2016/2102; elsewhere: WCAG 2.1 level AA): compliance status, entity, compliance rate, auditor and audit date, non-compliant content, exemptions, content not subject to the requirements, contact (by default, the support e-mail address). Until a status is chosen, nothing is published. Once the status is chosen:

- the statement is published at `/theme/epure/accessibility.php` and can be read without an account. It also lists the accessibility measures taken by the theme (contrast, keyboard, structure, zoom, display preferences, automated tests) and the remedies of its model (in France, the Défenseur des droits, the French rights ombudsman; in the rest of the European Union, the body in charge of monitoring in the country; elsewhere, none set by the theme); an e-mail address entered as the contact becomes a link;
- the notice "Accessibility: partially compliant" (depending on the status) appears at the bottom of every page, along with a link in the footer.

The country of the site does not tell on its own which law applies to the organisation: check that the model suits it. **With IOMAD**, the statement of the site covers the whole platform, all companies together. A company responsible for its own service publishes its own: from the company profile (Appearance › Footer, « Fill it step by step »), with the same guided form, by those who change the appearance of the company. Once published, its users, its login page and its address show it, with the name of the company by default, and the mention of the footer links to it; until then, the statement of the platform.

**Step by step.** The same settings can be filled in a guided form (Site administration › Appearance › Themes › « Accessibility statement, step by step », also linked from the Accessibility tab and, for the administrators, from the statement itself): who publishes the statement, the audit, the compliance status, the contents not accessible, the contact. Each step says what the model of the country asks for, and the model itself with a link to the location settings; the status step recalls the rate entered and the rule of the model (RGAA: fully compliant at 100 %, partially from 50 %, non compliant below or without an audit; elsewhere: fully when all the criteria are met, partially when most are, non compliant otherwise or without an audit), but the theme never computes the status: the audit gives it. The statement has a button to print it, or to save it as PDF.

**Keyboard shortcuts.** The key **?** opens a window that lists the shortcuts of the page: « ? » itself, Ctrl + K (quick search), Alt + A (display preferences), Tab (skip link), Esc, the keys of the quick search and of the text editor (Alt + F10, Alt + 0); on a Mac, ⌘ and ⌥. The key is ignored while typing, and each user can turn it off in the window (WCAG 2.1.4); the help also opens from « Keyboard shortcuts (?) » in the window « ? » of the footer and from the panel « Aa ».

**Nothing fixed over the content.** On phones, tablets and with a zoom of 200 %, the floating buttons of Moodle take a place of their own: below 1200 pixels, the contents of the help button « ? » show at the end of the page; below 992 pixels, the buttons of the drawers (index of the course, blocks) go at the top of the content. An element reached with the keyboard is never hidden, even in part, under the bars fixed at the top and the bottom of the screen: the page scrolls it into the clear.

**Defects of Moodle repaired in the page.** Some defects are in Moodle itself, whatever the theme; an RGAA audit of a Moodle platform found several. Where a theme can, Épure repairs them in the page, on every version of Moodle and IOMAD, again when Moodle draws something new: the month of the calendar gets the month as the caption of its table and its day headers head their columns (RGAA 5.4, 5.7); the links that Moodle makes buttons (sections to fold, notifications, menus) obey the key Space as well as Enter (7.3); a required field says « (required) » in the text of its label, and the note that explains the mark is read (11.10); the navigations without a name get one (the letters of the participants, « First name » and « Last name », the choice of the page, the course index; 12.6); the two menus of Moodle, the site and the page, are told apart; the hidden choice « Clear my choice » of the quiz is kept out of the keyboard ; a field whose label is hidden, or which has a name only for the screen readers (searches, the courses of the calendar, the message to write), gets that name as its title, shown on hover (11.1); the lists that update the page as soon as a choice is made (the courses of the calendar, the filters of « My courses » and of the timeline, the choice of a page) say it to the screen readers (7.4); the links that act as buttons without leading anywhere (the arrows of the month and the events of the calendar, the actions on a course, the contact of the data protection officer) become buttons (7.1); the status messages are told: the error of the login form, the number of messages selected, the first notification, « No courses » (7.5). Smaller, repaired the same way: the session stays open while a text is written (submission of an assignment, post of a forum, database, glossary, wiki, workshop; 13.1); the timer of a quiz tells « 5 minutes left » then « 1 minute » to the screen readers (13.1); a page left without a title by a plugin gets one (8.5); a link that opens a new window says it; the fields of personal data of the profile give their purpose (11.13); a picture of a user that repeats a name beside it stays silent (1.2); the title of a link starts with its visible text, and a link of a symbol only (« ◄ ») takes its title as its name (6.1); the sorted column of a table says its order; the menus say from the start whether they are open (7.1); the buttons of the navigation of a quiz say the state of their question, not only by colour (3.1); the button « Flag question » carries the name of its visible text; the frame of an H5P content has a title (2.1); the actions repeated in a table (« Edit », « Move ») say the line they act on (6.1, 11.9); the links and buttons of an icon only take the title of the icon as their name (6.2); the charts of the reports are images named by their title, their data in the table below (1.1); the keyboard focus comes back to the control that opened a window, even when the page drew it again meanwhile (12.8); the actions of the messages of a forum say the message they act on; the abbreviations of the interface (H5P, SCORM, LTI…) are explained; the forms say how long the session lasts without activity; the icons of the editor are ignored and its path named (1.2, 12.6); the attributes of presentation of the editor and of the tables go (10.1); the identifiers repeated by the drawer of the messages are unique (8.2); the tables of the summary of the data and the user report of the gradebook get their caption, their headers and a summary (5.1, 5.4, 5.6); a page without a title of level 1 gets one (9.1). What a theme cannot repair is listed in the accessibility statement and reported to Moodle.

A theme alone cannot make a platform compliant: course content matters too, and a manual audit is still required before declaring compliance.

## Development

- **Styles**: `scss/epure.scss` imports, in the order they are compiled, the files of `scss/epure/`, one per subject (header, course page, activities, dark mode…). The palette, the shapes and the states are exposed as CSS custom properties `--epure-*`, to use in a custom SCSS or a plugin: their reference is in [docs/Variables-CSS.md](docs/Variables-CSS.md) (in French).
- **IOMAD**: everything Épure uses of IOMAD goes through `theme_epure\iomad` (detection, API, company context, table names, addresses of the pages). IOMAD 5.1 renamed its tables and classes; this class knows both.
- **Course order**: `theme_epure\course_structure` gives the activities of a course in the order of the course page, those of a subsection at the place of the subsection (Moodle lists them at the end of the course); the next activity, the position and the previous and next activities follow it.
- **Cache**: the progress, next activity and next deadline of each course of a learner, and the events of their week, are kept 5 minutes in the cache `learnerprogress`, and forgotten at once when an activity or a course is completed, an assignment or a quiz attempt is submitted, or the activities or the completion of the course change.
- **Compatibility**: the continuous integration tests Moodle 4.5 to 5.3 and IOMAD 4.5, 5.0, 5.1 and 5.2; the Behat tests cover the course formats Topics, Weeks (with a subsection), Single activity and Social, with axe-core, and run on IOMAD too (a learner of a company sees its colour and logo, a user without company the site's colour, IOMAD's My courses is Épure's page by role). The IOMAD scenarios are tagged `@theme_epure_iomad`.
- **Performance** (Moodle 4.5, learner, against Boost): style sheet +9 %, JavaScript unchanged, HTML about +10 to 15 %, no layout shift; same server time except on the dashboard, where the learner overview computes the progress of each course (+130 ms before the cache of 0.26.0; once cached, the overview takes about 5 ms instead of 60 to 80 ms). Details in the documentation ([Développement](docs/D%C3%A9veloppement.md)).

The palette variables are exposed as CSS custom properties (`--epure-brand`, `--epure-brand-text`, `--epure-on-brand`, etc.) for custom SCSS.

Tests:

```
vendor/bin/phpunit --testsuite theme_epure_testsuite
vendor/bin/behat --config <behat_dataroot>/behatrun/behat/behat.yml --tags @theme_epure
```

The Behat tests pass Moodle's axe-core audit ("the page should meet accessibility standards") on the dashboard, the display preferences, the accessibility statement and its step-by-step form, the course page, the pages of the activities, the catalogue, the quick search, the long forms, the window « Add a block », My summary and the setting of the emoticons. The pre-audit of the current version (Moodle 4.5, Moodle 5.3 and IOMAD, by role, light, dark and phone, keyboard checks) is in the documentation ([Pré-audit d'accessibilité](docs/Pr%C3%A9-audit-d%E2%80%99accessibilit%C3%A9.md)).

## Licence

GNU GPL v3 or later. The bundled fonts are under the SIL Open Font License 1.1 (see `fonts/` and `thirdpartylibs.xml`).
