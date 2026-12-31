# Changes

## 1.59.13 — « Colours », the reading guide and yellow on black everywhere in the Moodle app

- The choice of the colours of « Aa » (as the site, light, dark, as my device, yellow on black, cream) was called « Display », which did not tell that yellow on black was there: it is called « Colours », in the panel of the site and in the page « Display preferences » of the Moodle app.
- The reading guide of « Aa » (the ruler or the mask) was missing from the page « Display preferences » of the Moodle app: it is there, and works as on a touch screen of the site, at a third of the screen, going to the line touched or to the field reached with a keyboard.
- Yellow on black in the Moodle app: the category of a course on the dashboard was written in yellow on a pale yellow; it is yellow on black, with a yellow border, like every chip of the app. The texts, titles, tabs, placeholders and icons that stayed white or grey (the titles of the blocks, « Site home », the buttons of the dashboard, the handle of the index of a course, the icons and arrows of the menus), the choices of a list opened in a sheet (white, « Cancel » pink), the arrows of the lists (grey) and the label of the field chosen (green) are yellow; the grey buttons (the side blocks, the index of a course) are black with a yellow icon and border. The icons on a yellow ground (full buttons, badges) stay black.
- At the largest sizes of the text (150 % and 200 %), the names of the switches, the lists and the boxes of the app were cut at the end of the line (« Reduce the anima… »): they wrap.
- The page « Display preferences » of the Moodle app showed every switch on, whatever the choices of the user, and the app kept it in its cache a quarter of an hour, with the choices made since on the site or on the page missing: the switches show the choices, and the page is taken again from the site when it is opened.
- Yellow on black on the site, on a phone: the icon of the menu, dark grey on the black header, could not be seen; it is yellow. The yellow buttons of the drawers (course index, blocks) had a grey icon; it is black.
- In edit mode, a button « Accessibility of the course » above the content of the course leads to the guide, beside the button of ABC Learning Design when that plugin is installed (the two on one line); the link « Open the guide » of the edit bar stays.
- A test of the Moodle app in the continuous integration: the app itself (moodlehq/moodleapp 5.2.1), connected to the site of the tests on a phone, with each display preference: the style sheet and the classes of the theme, nothing cut at 200 %, the contrasts of yellow on black (with the texts on the ground of a component, which axe leaves aside), every text and icon yellow, the reading guide, the page « Display preferences » up to date; an image of each page.
- No new setting.

## 1.59.12 — the choices of « Display preferences » saved in the Moodle app

- In the Moodle app, each choice of the page « Display preferences » was saved in the profile of the user, but the app showed « The display has changed, but it could not be saved in your profile » and did not apply it: the web service that saves the preferences answers nothing (null), which the app takes for an error unless it is told that no answer is expected. It is told so; the choice is applied at once.
- No new setting.

## 1.59.11 — the style sheet of the accessibility of the Moodle app on Moodle 5.x

- The style sheet that the site plugin of the theme gives to the Moodle app since 1.59.10 (the display preferences of « Aa », the size of the text of the phone on iOS) answered with an error on Moodle 5.0 and later (« Call to undefined function send_file() »), where the library of the files is no longer loaded by every page: the app got no rules. It loads that library.
- No new setting.

## 1.59.10 — the display preferences in the Moodle app, whatever its plan

- The display preferences of « Aa » in the Moodle app (the size of the text, the reading font, the spacing, the shorter lines, the underlined links, no motion, the stronger focus, yellow on black, cream), and on iPhone and iPad the size of the text of the phone, were in the style sheet of the app that the theme sets (setting « Moodle app in the colours of the brand », Site administration › Mobile app › Mobile appearance › CSS). The Moodle app applies that sheet only when the Moodle app plan of the site includes the remote themes, which the free plan does not: on such a site the app kept its own colours, and its page « Display preferences » saved the choices without showing them. The site plugin of the theme, which every plan loads, gives the app these rules in its own style sheet: they apply in every plan, with or without the setting. The colours, the header and the font of the brand still need the setting and a plan with the remote themes; Moodle says so in Site administration › Mobile app › Moodle app subscription.
- No new setting.

## 1.59.9 — a review of the design: the list of the catalogue, « Display », what is late, the courses not started

A review of the design of the demonstration, as a novice would see it, found what follows.

- The catalogue: at its top, which shows the courses of all the categories, the list of the categories showed the first one as chosen (Moodle's list has no choice for all of them). It starts with « The whole catalogue », chosen there.
- The button « Aa », one of the best functions of the theme, did not say what it opens. « Display » is written beside it wherever the header has room, down to 576 pixels, so that a browser zoomed in keeps it (200 % on a screen of 1280 pixels leaves 640); narrower, the menu of the phones offers « Display preferences » in words, which opens the panel. Its name, read by screen readers, stays « Display preferences ».
- The shortcut « Ctrl K » in the button of the quick search speaks to the regulars more than to the learners: it shows when the pointer or the keyboard is on the button, in its place kept, so that the header does not move.
- The detail of the progress (« 3 completed · 1 overdue »): the activities late and not passed were in the grey of the rest, beside the red label « Overdue ». They are in the colour of their state, with its icon.
- A course where nothing is completed nor in progress: a text in place of an empty bar at 0 %, which read as late, on the dashboard, in My courses and in the banner of the course. « Not started yet » while the learner never opened the course; « No activity completed » once they did, which stays true when they viewed activities without completing any.
- My courses: the role (« Student ») was repeated on each card without telling anything apart. It shows only for a user who has several roles in their courses (teaches a course and takes another).
- The dashboard on phones: the image of the course to resume is a band (4 rem rather than 7), and « Continue » comes higher.
- The quick search of the visitors, open without logging in on a site that does not require it, answers the same query from Moodle's cache for five minutes (a new cache, « Results of the quick search of the visitors »): a robot going through the catalogue costs a read of the cache rather than a search.
- No new setting.

## 1.59.8 — the corrections of the guide written as by hand: the time of the change, the logs, the mobile app

- The corrections that the guide « Accessibility of the course » writes into the texts of the course (the text alternatives of the images, the titles of the frames, the headers of the tables, the texts of the links, the order of the titles, the colours, the lists) were written straight into the database: no time of change, no event. The logs kept no trace of them, and the mobile app, which reads the time of change of an activity, could keep the old text. They are now written as Moodle writes a change made by hand, as the guide already did for the instructions: the time of the change of the text, a new revision for a page and a book (the addresses of their files), and the event of the place (course updated, section updated, chapter updated, course module updated).
- No new setting.

## 1.59.7 — the combined pre-audit of Épure and Section tabs: edit mode in dark mode, the logo of the header on small phones, the bar of the bulk edit

A pre-audit of a course in Section tabs (1.4.6) with Épure, on Moodle 4.5 and 5.3, as a learner and as a teacher in edit mode, in the six displays, at 1300, 390 and 320 pixels and with the text at 200 % (680 checks), and with Boost in light and dark mode (Moodle 5.3), found what follows. Section tabs itself had no error, with Épure or with Boost.

- The page of a section in Section tabs showed the previous and next sections twice: the bar of the format at the end of the section, then the cards of Épure. With the bar of Section tabs turned on, Épure now shows only the card of the next activity, and nothing after the last one.
- Edit mode in dark mode, Moodle 5.3: the button « Add section » at the end of the course, in a fixed grey, could not be read (2.1:1, WCAG 1.4.3), and the area under the summary of each section stayed light grey, a white band in the page. The button takes the colours of « Add section » of Moodle 4.5, the area the surface of the theme.
- Edit mode in dark mode on phones, Moodle 4.5: the label of the group mode of an activity (« Separate groups »), in the fixed colour of the text of Boost, could not be read (1.1:1). It takes the colour of the text of the theme.
- Edit mode on phones: the pencil that renames an activity, alone in its link, was 20 pixels high, next to other buttons (WCAG 2.5.8). It is 24 pixels at least. Boost has it too.
- On phones of 320 pixels, a teacher with a logo in the header: the logo, giving way to the switch of the edit mode and to the other buttons, narrowed to an 11 pixel link (WCAG 2.5.8). Narrower than 24 pixels, it now leaves the header, until there is room again.
- The bar of the bulk edit on phones: Moodle hides it while the page scrolls down, under the bottom of the screen, under the navigation bar of Épure; its buttons were still reached by the keyboard, unseen (WCAG 2.4.11). They are out of reach while the bar is hidden. Boost has it too, below the screen.
- No new setting.

## 1.59.6 — phones of 320 pixels with a large text; the login with a password filled in early; the reference pre-audit of December

A new pre-audit of reference (RGAA 4.1.2, WCAG 2.2 AA), on Moodle 4.5 and 5.3, found what follows.

- The checks on phones of the continuous pre-audit ran wider than they said: Chrome, in the window of Selenium, does not narrow below about 500 pixels, so the pages « at 390 and 320 pixels » were measured at 500 (the reference images of the visual regression on phones were 500 pixels wide). Below the width of the window, the tests now set the width of the page with the tools of Chrome for developers, as a phone, and check it; where a browser cannot (Firefox), the phone is not measured rather than measured wider. The pages are now measured at 390 and 320 pixels, and with the text at 200 % at 320 pixels.
- Measured so, at 320 pixels: with a logo, the header put the user menu past the edge of the screen. Its buttons are now closer together (28 pixels wide at least) and the logo gives way to them.
- From 150 % of « Aa » on a phone, many pages scrolled across (WCAG 1.4.10): the headings of the sections of the forms (« Appearance », « Competencies »), the names of the sections of a course, the categories of the catalogue, the timeline of the dashboard, the navigation between the discussions of a forum, the dates of My summary, the buttons « Move » of the management of courses, the actions of the questions of a test and the filters of the question bank (Moodle 4.5). A long word now breaks where it must, the texts that Moodle keeps on one line or cuts with « … » go on several lines, whole, and these rows go on two lines.
- Measured so too: the buttons of the notifications and of the messages in the header, an icon with little padding, were 24 pixels wide or a little less on phones, and 19 pixels with a large text in « Aa », where the header is made smaller to fit (WCAG 2.5.8). They are 28 pixels wide at least, as the other buttons of the header. With the text at 200 %, « You are here » on the course page, the position of the activity at the top of its page and the months of the navigation of the calendar, kept on one line, went past the screen: they go on several lines. The tabs of the secondary navigation (Moodle 5.0 to 5.2), « More » on a second line, kept the height of one line: the second line went over the first buttons of the page (« Add a new user » of the users of the administration); the bar now takes the height of its lines.
- The menu bar of the editor (TinyMCE, Moodle 5.3) on phones: TinyMCE keeps it on one line below 480 pixels, and scrolls it across, but its menus take the focus with the arrows only: the keyboard could not scroll it, and the menus past the edge were out of reach (WCAG 2.1.1). Boost has it too. It now goes on two lines, as on a larger screen.
- The bar of the guide « Accessibility of the course » with its buttons « Save » and « Cancel » went 8 pixels past the screen of a phone: it stays within the margins of the page.
- The login: Moodle draws the password field again, with its button that shows the password, from its HTML, without its value. What was typed while the page was loading, or what a password manager had filled in, was lost, and the login failed with an empty password. Boost has it too, in Moodle 4.5 to 6.0. The value is now kept.
- The file pickers: the list « Choose licence » had the same identifier in every file manager of a page (RGAA 8.2): from the second file manager, it had no label for screen readers, and its label led to the list of the first one. Boost has it too. Each list now has its own identifier, and its label points to it.
- The screen of grading of an assignment had no heading of level 1 (RGAA 9.1). Boost has it too. It now has one for screen readers: « Grading: » and the name of the assignment.
- The guide « Accessibility of the course »: the three choices to mark a table (header, layout, as it is) were 13 pixels wide in Moodle 4.5, too close to each other (WCAG 2.5.8). They are 24 pixels wide, as the other boxes of the guide.
- The row of the previous and next sections on phones (Section tabs): a long name was cut with « … ». It now goes on several lines, whole, and the room kept for the bar follows its height.
- Section tabs 1.4.6 gives its active tab the colours of the selection of the system in the Windows contrast themes; in dark mode, a rule of Épure gave it its own text colour back, over them. It no longer applies in these themes.
- The demo (demo/setup.php, not in the plugin): on a phone with a large text in « Aa », its banner, fixed at the top, covered half of the screen. It now scrolls with the page there.
- No new setting.

## 1.59.5 — the management dashboard: the short name, the category and the campus of the courses

- The management dashboard (Site administration › Reports, or the dashboard of an IOMAD company): two courses of the same name, two categories of the same name (« Bloc 2 » in each campus, for example) could not be told apart in its tables. The courses most followed and the courses with the lowest scores of accessibility now show the short name before the name of the course, and the path of its category (« Campus Albi / Bloc 2 »); the categories with the lowest scores, their path. With IOMAD, on the dashboard of the whole platform, a column gives the company of each course and of each category (the campus): the word of the vocabulary of the site is used for it. The download of the accessibility of the courses has the short name too, and the company on the whole platform of IOMAD.
- The names with « & » in these tables, in the list of the companies and in the list of the categories showed « &amp; »: they were escaped twice. In the download, the categories showed « &amp; » too.
- No new setting.

## 1.59.4 — the window to choose the type of a new question, whole on the screen

- The window to choose the type of a new question (from the question bank, from a quiz) ran below the screen, its buttons « Add » and « Cancel » out of reach, and the page cannot be scrolled while it is open: Moodle centres the window before its list of types is shown, then leaves it where it is, taller by then. Boost has it too. The window now stays centred in the screen, whatever its height. On phones, where Moodle shows it full screen, the list of types kept its full height and pushed the buttons below the screen: the list now scrolls between the title and the buttons.
- No new setting.

## 1.59.3 — a company in Épure on a site in another theme; the white logos in the menu of the companies; the menu of the header on one line

- IOMAD: a company can use Épure while the site and the other companies keep another theme, IOMAD Boost for example. The settings of Épure of the site still apply to it: they give the values of the fields left to « As the site » in the form of the company, and the settings this form does not offer (the density, the « Aa » button, the default font, the custom SCSS, the Moodle app, the installable web app, the accessibility statement of the site…). Nothing said so, and a site that had never opened the settings of Épure gave its company values it had not chosen. The form of the company now says so when the site does not use Épure, with a link to the settings of Épure of the site for its administrators, and asks the others to see the administrator of the site.
- IOMAD: the menu of the companies in the header showed the logo of the company on a white backing, made for a logo in colour: a white logo, made for a coloured header, became a white rectangle; the logos of the other companies in the menu disappeared on its white background. A light logo is now recognised there too and put on the brand colour, darkened to read, and the logos of the menu keep the height of a line. The same on the login page, where a logo not made for coloured backgrounds is shown on a white backing: a white logo there became a white rectangle.
- The main menu of the header could run on two lines when the header filled after the page had loaded (a logo of a company loaded later, in the menu of the companies of IOMAD): its last link, « IOMAD dashboard » for example, went below the header, fixed over the page while it scrolled. Moodle moves the links that do not fit into « More » when the page loads and when the window is resized only; it is now asked again as soon as the menu runs on two lines.
- No new setting.

## 1.59.2 — the Moodle app: the size of the text of the iPhone, the audio players; the page Vocabulary on MySQL and MariaDB; the white logos; the file picker on phones; the header of the custom CSS of a company

With the setting « Moodle app in the colours of the brand »:

- The size of the text chosen in the settings of an iPhone or an iPad (Dynamic Type) was ignored by the Moodle app, which applied its own setting only (MOBILE-4586). The text of the app now takes both, between 80 % and 200 % of the size by default.
- On iOS, the size of the text chosen in « Aa » replaced the size of the text of the settings of the app; they now add up.
- The players of audio files that the app draws itself (an activity URL that points to an audio file, the recorder of an audio answer) keep the width of the system, small on iOS (MOBILE-4399): they take the width of the page, as the audio files of the texts. iOS keeps the size of its buttons.
- The white logos, made for a coloured header (often white on a transparent background), disappeared on light backgrounds: in the navigation drawer of phones, in the card of the company of the IOMAD dashboard. Such a logo is now recognised by its pixels and put on the brand colour, darkened to read. In « Colours of the logo », under the brand colour, it shows on a dark background, with a message: it belongs rather in the field of the logo for the brand-coloured header, and the logo in colour in its place.
- The logo of the navigation drawer of phones kept the size of its file: a large company logo overflowed the drawer and covered its first links. It no longer exceeds the height of the header.
- The file picker on phones: the repositories, shown above the files, took the height that Moodle keeps for the files with the repositories on the side; with many repositories or a larger text, the bottom of the window, with the button « Upload this file », went below the screen, and only the area of the files scrolled, with nothing to show it. The whole window scrolls now, the files at their height, and the field of the file no longer widens the form beyond the screen.
- The custom CSS of an IOMAD company (Company › Appearance) that paints the header, a gradient for example: Épure did not know it, and kept the text and the icons of the header in the colours of the header it had set, which could not read on it. They now take the colour that reads on its least favourable colour, white or the dark ink, as for the custom SCSS of the site. A background the theme cannot read (a variable, a transparent colour) is left as it is. Under the field of this CSS, in the form of the company, Épure now shows what it read, as under the custom SCSS of the site: the colours of the header, the colour of its text and the contrast reached, a warning below 4.5:1, or a partial check.
- The page Vocabulary of Épure (Site administration › Appearance › Épure › Vocabulary) failed with an error of the database (« Illegal mix of collations ») on MySQL and MariaDB when the tables of the site do not all have the same collation, as after a migration of the database: the table of the theme takes the collation of the site, those of Moodle kept their own. Removing the vocabulary failed the same way. The texts of the two tables are now compared whatever their collations. The vocabulary of a company, set in its form, was not affected.
- No new setting.

## 1.59.1 — the title « Messages » of the messaging page, shown

- The messaging page: Moodle hides the whole header of the page, its title « Messages » with it, so the page had no heading of level 1 (RGAA 9.1). Épure kept the header for the screen readers only, hidden on the screen; but the header holds the picture of the user, a link to the profile, and a button « Message »: the keyboard reached them with nothing to show on the screen (WCAG 2.4.7, RGAA 10.7). Found by Moodle while it takes over the ticket MDL-90602. The title « Messages » now shows above the messages, as Moodle will show it; the picture, the button and the actions of the header are out of the page, for everyone. A new Behat step checks that no link, button or field of the header of the page takes the focus while hidden.
- No new setting.

## 1.59.0 — the settings of Épure without being an administrator

- A new capability, theme/epure:configure (Change the settings of Épure): the settings of the theme, its vocabulary, its entities, « Getting started » and the statement of accessibility step by step, for a person in charge of the appearance of the site, without the rest of the administration (the server, the plugins, the accounts, the roles). Given to no role: give it, at the level of the site, to a role of your own (Site administration › Users › Define roles), with moodle/my:configsyspages (Configure the default Dashboard) or moodle/tag:manage: Moodle reads the settings of the themes only for the users who have one of them. A role made from the manager has both. The administrators of the site keep every setting. Its risks are those of the settings of the theme: they change the whole site, and the raw SCSS can hide or change anything in the pages.
- The demonstration site: a fourth account, admin, to try the settings of Épure (demo/setup.php --admin). It is not an administrator of the site: its role, « Demo administrator », can what the manager can, with the same locks, and the settings of Épure. On the demo, nobody but the administrators of the site writes a script in a text any more (moodle/site:trustcontent).
- No new setting.

## 1.58.4 — the drawers above the bar of phones; the logo of the login page on phones

- The drawers on phones (the blocks, the course index): the navigation bar at the bottom of the screen hid their last lines, which could not be read. The drawers end above the bar.
- The login page on phones (one column): the logo of the form, centred at its full size (100 px on the demonstration site) above a heading and a form aligned to the left, stands at the left of the heading, 64 px high at most.
- The titles of the blocks made of one long word (« Announcements », « Administration ») ran past the edge of the drawer of a phone with the text at 200 %: they break, with a hyphen where the language allows it. Found by checking every block of the core of Moodle (4.5 and 5.2) in the drawer, in every display, at 1280 and 390 px: no other block ran past its edge or failed the checks of axe (WCAG 2.2 AA, 7:1 in yellow on black).
- Two texts of blocks larger than the title of their block: the name of the user in the block « Logged in user » (1.5 times the text, in Moodle) and the month of the calendar block on phones. They take the size of the text, below the title.
- The live check of accessibility under the editors (images without a text alternative, links that say nothing…) now also follows the forms that Moodle opens in a window after the page, such as the configuration of the text block. (The window of the mistakes when a form is saved stays for the forms of pages: Moodle saves the forms of its windows itself.)
- The demonstration site: on the login page, the banner is as high as the button « Aa » fixed in its corner, which stood half over its edge.
- No new setting.

## 1.58.3 — the calendar block on phones; the demonstration site

- The calendar block in the drawer of the blocks of a phone: the names of the previous and next months, which Moodle hides from 768 px only, ran over the title of the month. Hidden at every width, still read by screen readers as the names of the links.
- The login page in two columns, on Moodle 5.2 and later: the logo showed twice, in the visual and above the form (Moodle 5.2 changed the markup of the form). It shows in the visual only, as on Moodle 4.5 to 5.1, and larger there (80 px high at most, instead of 48).
- The demonstration site (demo/, in the repository only): built on a new Moodle by demo/setup.php (the accounts learner, teacher and manager, two entities, three courses, one in Section tabs, a learner on the way, the locks of the demo, Home and My courses in the navigation), reset every hour by demo/reset.sh to a state saved by demo/snapshot.sh, its dates set again from the day by demo/refresh.php, the logo of Épure installed by demo/setup.php --logo. On https://demo.ericfalcon.fr.
- No new setting.

## 1.58.2 — the colours fixed by Moodle, Bootstrap and the plugins, readable in every display

- Checked with a text holding every element of the editor and the classes of Bootstrap that teachers paste, in the sections and activities of the course formats and plugins (Moodle 4.5 and 5.3), in light, dark, yellow on black and cream. Repaired:
  - Moodle 5.x writes the summaries of the sections in a fixed grey: unreadable in dark mode (2.9:1) and grey in yellow on black, in every course format. They take the muted ink of the display.
  - The fixed greys of Bootstrap: the source of a quotation (blockquote-footer), the current page of a breadcrumb, the caption of a table.
  - The classes of Bootstrap in the texts: text-secondary (Moodle's light grey, 1.5:1 on white), text-warning (light orange, 2:1), text-success (4.3:1 under the cream overlay), text-primary (the colour of the site as built, without the adjustment of the theme), the code of Moodle 4.5 (pink, 4.4:1), the light alerts of Bootstrap 4 (3.6:1), the light and grey badges in dark mode (dark text on a dark surface), the grey boxes (bg-secondary, jumbotron) in dark mode and yellow on black, the dark tables (white text on the light page in Moodle 5.x) and the light headers of tables in yellow on black.
  - The light islands of the dark mode (Edwiser, the passages of a text on a background of their own): the colours of meaning, the code and the dark tables of the light mode inside; Edwiser in yellow on black, no longer white, every text in yellow.
  - Edwiser, list layout (found with a learner, the continuous integration testing the cards): the empty button beside the title of a section named by the title; a reference to a panel that is not in the page, and a name written as a selector on a box without a role, taken out.
  - Designer: the header of the pages of its activities, white in dark mode under a light title; its links in the summaries and « Read more », told from the text by their colour only, underlined.
  - Two colours of the theme: the star of the favourite courses (2.7:1 on the cards of the dark mode) and the flag of the legend of the quiz (3:1), in the colours of the states.
  - Game shows its description in a box of its own: its grey boxes in dark mode and yellow on black, and a wide table scrolling in the box instead of the page.
  - Booking lets the contents of its page overflow: a table or a row of badges of its description made the page scroll across at 320 px with the text at 200 %; the description scrolls in its own frame.
  - Dialogue writes every badge in white: its light badges (secondary, warning, light) take a dark text.
  - HotPot gives every element of its page the text colour of its exercise: the badges, alerts, buttons and progress bars written in its description keep their own.
  - Attendance: the headers of its tables, fixed while the page scrolls, white in dark mode.
  - Organizer: the list of the actions on the selected slots named by the text before it; the link « here » of its message without any slot underlined.
  - Pages of the teachers: the box that selects every row of Attendance named « Select all »; the list of the learners of Diary named by its first choice; the icons of the headers of the columns of Board at 24 px.
  - The preformatted texts of the teachers wrap instead of scrolling across, out of the reach of the keyboard (Trail).
- No new setting.
- Tests: Behat (the text with every element of the editor in the course of the pre-audit, in the course of each format of another plugin and in each of the 47 activities of other plugins, in every display). The audit gives the elements that Moodle marks as deprecated on the sites of Behat their colours on a site (Moodle 5.3 and 6.0 mark the badges of Bootstrap 4, over their own colours). The check in WebKit waits for the page the login leads to: going on while its requests ran stopped them, which Moodle reported as errors of the page.

## 1.58.1 — quotations readable in dark mode

- The quotations of the texts (blockquote: course page, sections, labels, descriptions, forums…) were written in the fixed grey of Moodle, made for a white page (#495057), at 2.2:1 on the dark surfaces: they take the muted ink of the theme, 8.5:1 in dark mode, unchanged in light mode, yellow in yellow on black. The pages and the books kept their own quotations, already readable.
- Supported: Moodle 4.5 to 5.3 ($plugin->supported = [405, 503]), as the Moodle Plugins directory accepts only the versions released; 6.0 again once it is out. Épure stays tested every week on its development version.
- No new setting.
- Tests: Behat (a quotation in the description of a forum, in the pre-audit of every display).

## 1.58.0 — « Mark as done » in the cards of the activities; ready for Moodle 6.0

- « Mark as done » in the cards of the previous and next activities, at the bottom of the page of an activity with manual completion: where the learner is once the activity is done. It is Moodle's own button (core_course/completion_manual), and the one under the title of the activity is then not shown. The box under the title is then hidden when it held nothing else (no dates, no description). An automatic completion keeps its conditions under the title.
- Moodle 5.3 and later (and so 6.0): their bar of the previous and next activities at the bottom of the pages of the activities (« linear navigation » of the course formats, on by default), with « Mark as done », takes the place of the cards of Épure, which would repeat it; with linear navigation turned off for the format, the cards are shown, with « Mark as done ». On a phone, the navigation bar of Épure stays, under Moodle's bar, which it used to give way to.
- Moodle 6.0: the switch « Subscribe to forum » of the tertiary navigation, with the large gap of 6.0, wraps with a large text on a phone instead of going past the edge of the page.
- Supported: Moodle 4.5 to 6.0 ($plugin->supported). Moodle 6.0 is not released yet: its development version is tested every week by the continuous integration, and on a site with the fork of Moodle (dashboard, My courses, the course, 11 activities, preferences, grades, calendar, catalogue, the guide « Accessibility of the course », in every display).
- No new setting.
- Tests: Behat (« Mark as done » in the cards, once, saved, in every display; on Moodle 5.3 and later, Moodle's bar instead of the cards and the navigation bar of Épure under it on a phone, skipped before 5.3). The keys N and P follow Moodle's bar where it takes the place of the cards.

## 1.57.0 — the custom CSS made safe

- The custom CSS of an entity and of an IOMAD company can no longer send the content of the page to another site. A CSS can read the page (an attribute selector on the hidden key of the session, `input[value^="a"]`) and load a picture from another site for each guess: the value leaves the site one letter at a time. Épure now takes out the `@import` rules and every address of another site in `url()`, `src()`, `image-set()`, `image()` and `cross-fade()`, written plainly or hidden by the escapes of CSS, the comments, the backslashes or the tabs; the pictures of the site, the relative addresses and the `data:` addresses stay, and the rest of the CSS is kept as written (theme_epure\css_filter). In IOMAD, the managers of a company (and the client administrators) write its CSS: the capability « Edit company appearance » is theirs by default.
- New setting, IOMAD only: « The custom CSS of the companies (IOMAD) » (Courses tab), ticked by default; unticked, no custom CSS of a company is applied.
- The version numbers keep the date of 8 December 2026 and grow by their last two digits until the calendar reaches it (docs, Développement).
- Tests: PHPUnit (the filter, 36 cases: what stays, what goes — import, escapes, comments, backslashes, tabs, other schemes, the site as a prefix or in a path, image-set, cross-fade, src, a closing style tag, a text not in UTF-8; the CSS of a company filtered, and none with the setting unticked). The check in WebKit (Safari, iPhone) runs with the user tours off: a tour shown for the first time reloaded the dashboard, which stopped its requests under way, reported as errors of the page.

## 1.56.0 — Section tabs: where the learner left off, previous and next on phones

- « Continue » in a course of Section tabs (1.4 and later): when no activity is to continue (the completion is not tracked, or everything is done), the button of the dashboard and of « My courses » leads to the last section and subsection the learner consulted, as the format remembers them for its own button « Resume where I left off » (format_sectiontabs::get_resume()); the card reads « Where you left off: Block 1 › Exercises ». Another format, or Section tabs before 1.4, keeps the course page.
- Phones, in a course of Section tabs: a row above the navigation bar of Épure offers the previous and next section or subsection, within reach of the thumb. It follows the bar of the format, also when a subsection tab is chosen, and a click opens what the link of the format opens. The bar grows by the height of the row, and what is fixed above it moves up with it. The bar of the format at the end of the section, which goes to the same pages, is then not shown on the phone: one pair of buttons, for the eyes and for the screen readers (on a computer, the bar of the format stays, without the row).
- The title of a link begins with the text the link shows (RGAA 6.1): Épure took the text read by the screen readers, with the texts hidden for them and the decorative symbols, and the tooltip repeated them. In the tabs of Section tabs 1.3, a shortened name of a completed section read « ✓Bloc 1 (terminé) – Bloc 1 : Actes essentiels »; it now keeps its title, which holds the text shown, and elsewhere reads « Text shown – title ». The texts hidden are found by their classes and attributes, so that a link not shown yet (in a closed menu or a collapsed part of the page) gets its title as well.
- No new setting. Section tabs 1.4 is needed for « Continue »; the row on phones works with Section tabs 1.3 too.
- Tests: PHPUnit (« Continue » where the learner left off, with Section tabs 1.4); Behat (the row on a phone, followed to the next section, the bar of the format not shown there and shown on a computer, with axe; a link with a title and a text for the screen readers, shown or not yet). Checked in the browser on Moodle 5.3 with Section tabs 1.4: the row on an iPhone (course page, section, subsection), « Continue » after a visit of a subsection, axe in every display on the course, a section, the dashboard and « My courses ».

## 1.55.0 — in preparation: other browsers, forced colours, the activities of other plugins

- The display preferences of « Aa » in the Moodle app: applied as soon as the app opens the site, and again when it comes back to the front (db/mobile.php, web service theme_epure_display_classes); a page « Display preferences » in the menu of the app, with the same choices as « Aa », saved in the same profile. The style sheet of the theme for the app applies them: size of the text, reading font, spacing, shorter lines, underlined links, no motion, stronger focus, yellow on black over every colour, cream; dark with the dark mode of the app. It is given a new revision at each update of the theme, for the apps to download it again.
- The display preferences of « Aa » everywhere in the page: in its frames of the site, which the styles of the theme do not reach (the text being written in the editor, the contents of H5P, the packages of SCORM and IMS, the files shown), the size of the text, the reading font, the spacing, the underlined links, no motion, the stronger focus and the colours (yellow on black over every colour of the content, the dark scheme by inversion, the images kept; the cream overlay of the page covers them already); the reading guide follows the pointer over them; a change in « Aa » applies there at once (amd/src/frame_preferences.js).
- Yellow on black comes first, everywhere: the brand and accent colours (of the site, an entity, an IOMAD company, a course) become yellow with black text, the header black with yellow text; the states (late, soon, done), the events of the calendar, the activity icons, the initials of the users, the buttons and badges of Bootstrap in their own colours (« Done » of the completion), the colours of meaning (errors, warnings), the bars of the editor and the text being written in it, in yellow on black. Behat checks every text of the pages of the pre-audit at 7:1 in this display (WCAG 1.4.6), which only its own colours reach; light, dark and cream stay checked at 4.5:1.
- Section tabs: the colour chosen for its active tab, in the course or for the site, is kept in light and dark mode and under the cream overlay, moved as little as needed for its text to reach 4.5:1 there (a mid orange such as #d35400 reads at 4.2:1 only, with white or with the dark ink); in yellow on black, the tab takes the colours of yellow on black.
- Forced colours (the contrast themes of Windows): the progress bars, the chosen options of « Aa » and the focus stay visible, in the system colours.
- Guide « Accessibility of the course »: the end of a Questionnaire is read again (its column thankbody, renamed by Questionnaire).
- Course formats of other plugins: Onetopic, Buttons, Multitopic, Designer and Edwiser (from its archive of the Marketplace, in .github/plugins) tested too, with Grid, Collapsed Topics, Flexible Sections, Tiles and Section tabs: ten formats of other plugins and the four of Moodle, the course page of a learner in every display, with axe.
- Activities and formats of other plugins, repaired from what the continuous integration found: Dialogue in the dark colours and yellow on black (its boxes, menus, tabs and buttons, drawn with the light colours of Bootstrap 2); in the page, the lists with other children than their items (Dialogue, Buttons), the selects without a name (Buttons), « Collapse all » left empty (Buttons), the tables that scroll across without any control in them (Attendance register), reached with the keyboard; the progress bars without a name (Edwiser); the badge of the category of Edwiser, light green on white (2.4:1), in the colours of the brand; the frames without a title (PDF Protect), named by the title of the page; the version of VPL at the end of its pages, in a box painted white, on the surfaces of the dark colours; the icons named without a role (Organizer); the types and visits of the activities of Designer, in light grey; the links to the previous and next sections, which wrap at 320 px; in yellow on black, the light backgrounds, grey texts and alerts of Bootstrap (Course certificate). Checked page by page on a site with the plugins: the pictures of people as the only content of a link (Designer), the empty links (Designer), the fields named by the text before them (Organizer, Diary), the items of the lists of tabs (Jitsi), the tables wider than the page put in a frame that scrolls (Organizer), the frames within the page (Certificate Beautiful), the check boxes and the arrows of dates at 24 px (Organizer, Attendance), the colours of meaning of Bootstrap in the dark colours (Organizer), the headers of the columns of Board, the colours of the exercises of HotPot, in the dark colours and yellow on black. H5P (mod_hvp), MS Teams (its page calls a function that Moodle removed, url_print_heading) and Turnitin cannot show an activity without its package or its account, Learning Map raises a warning of PHP in its own code that Behat turns into an error: the guide is tested on them, not their page. In yellow on black, the buttons of forms without the classes of Bootstrap (Realtime Quiz). On Moodle 5.x: the texts of information of Bootstrap (#008196) darker in the light colours, 4.35:1 only on the grey of the page (Organizer); the descriptions of the activities in the course, left in the grey of Moodle on the dark surfaces; the sections of the course index of Designer, without their role of item of the tree; « Mark as done » of Designer in the dark colours. The counts of wrong answers and of disapprovals of StudentQuiz in a darker red, under 4.5:1 under the cream overlay. The header of a section (« Collapse all » and its menu, Buttons) on two lines with a large text on a phone. Tests: the step « I wait 1 seconds », which Diary defines too (ambiguous on a site with it), replaced by the wait for the page to be ready.
- Tests: the continuous integration runs Behat in Firefox on one job, and the pages of a learner in WebKit (Safari, iPhone) and in forced colours; the 47 activities of other plugins most installed that the guide reads, each on a version of Moodle it supports; Section tabs with a colour of its own in every display; the preferences in the frame of the editor.

## 1.54.0 — entities: the choice of the user, e-mails and login page; live preview of the colours; formats of other plugins

- Entities, a user in the cohorts of several entities (a double degree, two subsidiaries): « My entity », in their preferences, lets them choose the one they see out of the courses; else the entity with the highest priority (a new field of its appearance, 0 to 9), when no other has the same; else the site. The choice is a user preference, exported with the personal data.
- Entities, e-mails: the e-mails to the members of the cohorts of an entity take its colour, logo, name and footer, as those of an IOMAD company.
- Entities, login page: each has its address, /login/index.php?entity=<category>, given in its appearance; before the login it shows its appearance, logo, name, layout, tagline and text. Kept for the session, as the address of an IOMAD company; after the login, a user out of every entity keeps it.
- Entities, CSS: a CSS added to the pages of the entity, after the styles of the theme, as the custom CSS of an IOMAD company; only the administrators of the site can change it.
- Live preview of the colours: under the colours of the settings (Identity), of an entity and of an IOMAD company, a header, a card, a button, a link and a progress bar, in light and dark modes, follow the colours and the header as they are typed, before they are saved, with the palette and its codes (web service theme_epure_palette_preview, computed by the theme itself).
- Course formats of other plugins: Grid, Collapsed Topics, Flexible Sections, Tiles and Section tabs are tested by the continuous integration on the versions of Moodle their branches support: the course page of a learner, in every display, with axe. Found and repaired: the sections of Collapsed Topics, items of a list given the role region, are items of the list again (RGAA 9.3); in dark mode and in yellow on black, the active tab of Section tabs keeps its own text colour (WCAG 1.4.3); the toggles of Collapsed Topics, light grey on light blue by default (3.9:1), take the brand colour and the text that reads on it, which replaces their colours set in the format; the titles and the labels of progress of Tiles, in light greys (2.6:1 to 3.9:1), take the text and the muted text of the theme.
- CONTRIBUTING.md: how to report a problem, propose a change and run the checks. The wiki page « Réparations de Moodle »: each repair of Épure in the page, its criterion and its ticket in the tracker of Moodle, or « to report ».
- The live preview stays in the width of the page at 320 px with the text at 200 % (WCAG 1.4.10).
- Entities: the text of the footer in the editor of Moodle (TinyMCE), as the footer of the site and of an IOMAD company; it was a plain text field.
- No new setting.
- Tests: PHPUnit (the choice and the priorities, the e-mails and the login page of an entity, its CSS that cannot close the style element; the colours of the live preview and its web service). Checked in the browser on Moodle 4.5: « My entity » (two entities, no choice, a choice), the login page of an entity and its session, the live preview in the settings and the form of an entity (IOMAD 5.2: in the form of a company), the course formats in light and dark mode; axe without error.

## 1.53.0 — several entities without IOMAD: an appearance per category, for its courses and its cohorts

On a Moodle without IOMAD, a university or a group gives each faculty, school or subsidiary its own appearance, as with category and cohort themes, but without a copy of the theme: one Épure for the whole site, as for the IOMAD companies.

- An entity is a course category with an appearance: brand and accent colours (the palette computed with the contrasts of the site), logos, header, font, dark mode, icons, corners, the pages and navigation that a company can set, the footer. Each field left « As the site » keeps the site setting; the custom SCSS, the e-mails and the login page stay those of the site.
- In the order of Moodle (course, category, …, cohort, site): in a course or a category, the nearest category with an appearance; elsewhere, and in a course of no entity, the entity of the cohorts of the user, those chosen in its appearance and those whose theme is Épure in its category. The cohorts of two entities, or of none: the site.
- The vocabulary of an entity: its words for course, student and teacher, in French and English, for the members of its cohorts, everywhere in Moodle, as for an IOMAD company. The words follow the user, not the page: Moodle loads some strings before it knows the page, and the browser keeps the strings of the scripts for every page, so words that changed with the page would mix on a page. The words of the languages not installed are kept.
- « Appearance of the entity » in the settings of each category, for those who manage it (moodle/category:manage). Its logos are kept apart; a category deleted takes its appearance with it.
- The page « Entities » (Appearance › Themes): the entities and their cohorts; the categories whose theme is Épure without an appearance; the categories under another theme, with the creation of their entity from the brand colour of their theme, to leave the copies of themes. A warning when categories or cohorts have Épure as their theme while Moodle does not allow category or cohort themes.
- With IOMAD, the companies are the entities: the entities of categories are not offered there.
- Preview of the files: a resource left in « Automatic » opens in the preview (Moodle keeps the display it chose for the file; an archive is downloaded). It already did: the wiki and the README said otherwise, and a test now covers it.
- No new setting.
- Tests: PHPUnit (the settings of an entity; the nearest category; the cohorts, chosen or with the theme Épure, one entity or two; the page, its colours and settings; the categories to move; a category deleted; the words of an entity, cleaned, rewritten, for its members only). Checked in the browser on Moodle 4.5 and 5.3: a learner of the cohort of an entity sees it on the dashboard, in its courses and in a course of no entity, with its words (« My programmes »); a teacher out of its cohorts sees it only in its courses, with the words of the site; the form (a colour refused, the colour of a Boost category taken, saved) and the page « Entities »: axe without error, in light and dark mode. IOMAD 5.2: not offered, nothing changes.

## 1.52.1 — the guide reads the H5P contents and the names of the sections; the reading guide on touch screens

The guide « Accessibility of the course » reads the H5P contents as it reads the SCORM packages (H5P activity, and the plugin mod_hvp): their content as Moodle deployed it, or else in the .h5p package, without running it.

- The images without a text alternative (already counted), the videos uploaded without subtitles (blocking: WCAG 1.2.2), and in their texts the vague links, tables without headers, moving texts and low contrasts (serious), counted once per content.
- To confirm: the subtitles of the online videos (YouTube…), the transcript of the sounds, and the types some learners cannot use (spots to find on an image, answers spoken aloud, timeline), with another way to answer.
- The names of the sections that say nothing (« Section 2 », « New section », « Topic 3 ») or that two sections share are found (minor: WCAG 2.4.6, RGAA 9.1): the name of a section is a title of the course page, of its index and of the progress. A field renames the section in place. Section 0, the empty sections and the weeks without a name of their own are left alone.
- « Aa », on a phone or a tablet: the reading ruler and mask showed nothing, as they followed only a mouse or a pen (a finger would cover the line read). On a touch screen they now stay at a third of the screen, the text scrolling under them, and a tap on a line brings them there.
- No new setting.
- Tests: PHPUnit (H5P contents: images, videos, texts, sounds, types; names of sections and their renaming). Checked in the browser on Moodle 4.5: the field, the renaming, axe without error; the ruler and the mask on an emulated iPhone, Pixel and Galaxy (the phones that say they hover: at the first touch) (shown, moved by a tap, kept while scrolling) and with a mouse.

## 1.52.0 — the whole grid of the referential, and a reference pre-audit of the RGAA

The page « What Épure covers » gives, under its points, the whole grid of the referential of the country of the site, criterion by criterion: the 106 criteria of the RGAA 4.1.2 by theme (official wording, from the DINUM), the clauses 9 of the EN 301 549 and what the European accessibility statement must give (directive 2016/2102), or the success criteria of the WCAG 2.2 A and AA and those of the level AAA that Épure meets too. For each: who answers it (Épure, the guide then the authors, the authors, Moodle), its state in the reference pre-audit and why. To download (CSV, Excel, ODS, PDF…).

The reference pre-audit (Moodle 4.5.15 and 5.3.1, Épure 1.52.0, 44 and 49 pages of the sample of the RGAA, a course written with care, in every display): 80 criteria conform, 0 not conform, 9 to verify, 17 not applicable; an estimate, never the audit of a site. Its method and its results are in the wiki (« Pré-audit d'accessibilité »).

Repaired in the page, found by the VPAT of Moodle LMS (October 2026) and by this pre-audit:

- The actions of each message of a forum (« Edit », « Delete », « Reply ») say the message they act on, its subject and its author (WCAG 2.4.9).
- The abbreviations of the interface (H5P, SCORM, AICC, LTI, AI) are explained (WCAG 3.1.4).
- A form says how long the session lasts without activity, where nothing keeps it open (WCAG 2.2.6).
- Enhanced contrast of « Aa »: the brand colour of the texts and links darkened to 7:1, the placeholders in the muted text (WCAG 1.4.6).
- The icons of the editor TinyMCE are ignored by the screen readers (RGAA 1.2), the path of the element, a navigation, is named (12.6); the attributes of presentation of its frame and of the tables of the interface go (10.1).
- On the page of the messages, the identifiers repeated by the hidden drawer of the messages are unique (8.2).
- The tables of the summary of the retention of the data get a caption and the headers of their rows (5.4, 5.6); the user report of the gradebook, a complex table, a caption and a summary of its structure (5.1).
- A page without a title of level 1 (the forgotten password) gets one, for the screen readers (9.1).
- Login page: the text beside the form, on the brand colour, lost its transparency, which took it under 4.5:1 with some brand colours (4.1:1).
- Moodle 5.3: the frame of the editor TinyMCE 7, without a title, gets the label of its field (2.1); the name of each bank of questions, a link only coloured, is underlined (10.6).
- The texts of the repairs no longer pass the size past which Moodle, in developer mode, writes a message before the page (which then lost its doctype and its editor).
- The reports for the tracker of Moodle quote the VPAT where these defects contradict it.
- No new setting.
- Tests: PHPUnit (the grids: every criterion, every string in both languages, the counts). Checked in the browser on Moodle 4.5: each repair, the grid in the three referentials on a computer and a phone, its download; axe without error on the 16 pages touched, in light, dark, yellow on black, cream and enhanced contrast (light and dark).

## 1.51.1 — dark mode: what was left light, found page by page

Found by a check of the contrast of 98 pages of Moodle in dark mode (administration, activities, reports, gradebook), the boxes and rows that Moodle paints in light colours written at build time, and that stayed light under the light text of the dark mode, are dark (WCAG 1.4.3):

- the box « A new version is available » of the plugins overview and of the check of the plugins (information, or warning and danger for a version not stable);
- the rows of a plugin missing or downgraded, of the upload of users (warning, error, done), the state of a badge, the files of a restore that failed, an error of a setting: the soft colours of the states of Épure;
- the rows of the activity report of a course, the actions of the user tours, the tables of YUI (list of the events);
- the links of the text of the footer (now in the editor, 1.51.0), underlined as the links of a text; the links of the pills (tree of the data registry); the buttons « outline dark » (reset of the columns of the question bank).
- In both modes, the technical name under each event of the list of the events (#888, 3.5:1 on white) takes the muted text of the theme.
- No new setting.
- Checked in the browser on Moodle 4.5: axe, no contrast left in dark mode on the 98 pages; the boxes that only appear with a state (an update, a plugin missing) checked one by one.

## 1.51.0 — the text of the footer in the editor

- The text of the footer is written in the editor of Moodle (TinyMCE), in the tab Footer and in the getting started, as any text of the site: bold, links, images, columns (a table, or a row of Bootstrap in the source code). It was a field in Markdown.
- With IOMAD, the text of the footer of a company too (company profile › Appearance); empty, the text of the site.
- At the upgrade, the texts already written in Markdown, of the site and of the companies, become HTML: nothing to write again.
- The text of the footer takes the width the links leave, room for its columns; its images keep to it.
- The HTML is cleaned by Moodle when shown (no script); the e-mails take it as text, as before.
- The editor of the footer saves nothing by itself (no autosave): the text is saved with its page.
- No new setting.
- Tests: PHPUnit (the columns kept and the HTML cleaned, the Markdown turned into HTML at the upgrade). Checked in the browser on Moodle 4.5: the editor in the settings and in the getting started, the footer in three columns on a computer and one under the other on a phone.

## 1.50.2 — charts, focus, lists, long addresses and capitals

Repaired in the page, on every version of Moodle and IOMAD:

- The charts of Moodle (reports of the quizzes, statistics) were a canvas hidden from the screen readers (role presentation): they are images named by their title (« Chart: Overall number of students achieving grade ranges »), their data still in the table below (RGAA 1.1, 1.3).
- When a window of Moodle closes after an action that drew the page again, the keyboard focus fell to the top of the page: it comes back to the same control drawn again, else to the title of the page (RGAA 12.8).

The content checker of the editors and the guide « Accessibility of the course » find three more mistakes:

- Lists written by hand, two lines or more that begin with a dash, a bullet or a number, as paragraphs or as lines of one paragraph (serious, RGAA 9.3): the guide makes them real lists in one click, numbered for numbers, the other lines kept.
- Long addresses (more than 35 characters) as the text of a link (minor): the guide gives them a text, as the vague links.
- Texts written in capitals, four words or more one after the other (minor, a good practice): harder to read, and spelt by some screen readers. Acronyms are not counted.
- The tables without headers are marked in the guide in one click as their header (the first row) or as a table of layout (role presentation), or left as they are.

The panel « Aa »:

- A new switch « Stronger keyboard focus »: a white ring inside a black one, 3 px each, seen on any background, the header included. Part of the profile « Low vision »; with its setting of the display by default of the site (off), as the other switches.

- The page « What Épure covers » says it (headings and lists, tables, links, focus, charts, texts in capitals).
- Tests: PHPUnit (the lists, addresses and capitals found; the lists made, the table marked as layout, the link given a text; the preference). Checked in the browser on Moodle 4.5: the guide and its fixes, the line under the editor and the window on saving, the focus in two colours, the chart of the report of a quiz, the focus back after a window.

## 1.50.1 — smaller defects repaired, found on the pages of Moodle

Found by going through 49 pages of Moodle (every activity, the pages of the teachers, of the learners and of the administration), repaired in the page, on every version of Moodle and IOMAD:

- The session stays open while a text is written (submission of an assignment, post of a forum, entry of a database or of a glossary, page of a wiki, submission of a workshop, lesson, feedback): Moodle kept it only during a quiz, and a learner who writes slowly lost the text (RGAA 13.1).
- The timer of a quiz with a time limit (role timer, not read) tells « 5 minutes left » then « 1 minute left » to the screen readers (RGAA 13.1).
- A page left without a title by a plugin gets its heading and the name of the site (RGAA 8.5).
- A link that opens a new window says it to the screen readers (« opens in a new window »).
- The fields of personal data of the forms of the profile give their purpose (autocomplete: given-name, family-name, email…; RGAA 11.13).
- A picture of a user that repeats the name beside it stays silent (RGAA 1.2).
- The title of a link starts with its visible text (breadcrumb, roles of the participants, names of the sections in edit mode); a link of a symbol only (« ◄ », « ► ») takes its title as its name (RGAA 6.1, WCAG 2.5.3).
- The sorted column of a table says its order (aria-sort).
- The menus and parts to open say from the start whether they are open (user menu, « Add discussion topic », « More actions »; RGAA 7.1).
- The buttons of the navigation of a quiz say the state of their question (« Question 1 - Not answered, This page, Flagged »), not only by colour (RGAA 3.1); the button « Flag question » carries the name of its visible text (WCAG 2.5.3).
- The frame of an H5P content has a title, the name of the activity (RGAA 2.1).
- The actions repeated in a table say the line they act on (« Edit : Manual enrolments », « Move : … »; RGAA 6.1, 11.9).
- The links and buttons of an icon only take the title of their icon as their name (« Collapse » of the gradebook; RGAA 6.2).
- Épure itself: the links of the page « To do » say their course, the badges of accessibility of the edit mode their activity (the same text repeated, RGAA 6.1).
- The page « What Épure covers » says it (forms, titles of the pages, time limits).
- No new setting.
- Tests: PHPUnit (the title of a page without one). Checked in the browser on Moodle 4.5: each repair on its page, the timer at 5 and at 1 minute, no error of JavaScript.

## 1.50.0 — more defects of Moodle repaired in the page

Four defects of Moodle itself, found by an RGAA audit of a Moodle platform, repaired in the page where a theme can, on every version of Moodle and IOMAD:

- A field whose label is hidden, or which has a name only for the screen readers (the searches of the timeline and of the messages, the courses of the calendar, the message to write), said nothing to whoever sees it (RGAA 11.1): it gets that name as its title, shown on hover; the page does not change.
- The lists that update the page as soon as a choice is made (the courses of the calendar, the filters of « My courses » and of the timeline, the choices of a page) did not say it (RGAA 7.4): they say it to the screen readers (« The list is updated as soon as a choice is made »).
- Links that act as buttons without leading anywhere (the arrows of the month, the days and the events of the calendar, the actions on a course, « Mark all as read », the contact of the data protection officer) were said to be links (RGAA 7.1): they are buttons, and obey Space.
- Status messages missed by the screen readers (RGAA 7.5) are told by a region of Épure there from the start of the page: the error of the login form, shown with the page; the number of messages selected; the first notification, whose region of Moodle appeared with it; « No courses » once the courses are filtered.
- The repairs now also run on the login page, which has no header of the site.
- No new setting.
- Checked in the browser on Moodle 4.5: the titles, the notes, the buttons, the error of the login form told.

## 1.49.1 — the IMS content packages too

- Accessibility of the course: the guide reads the IMS content packages as the SCORM packages (1.49.0): their authoring tool, Storyline and Rise from their data, HTML pages as the course, their PDF files and documents. They were a point to confirm only. A point already confirmed stays so.
- The page « What Épure covers », the README, the wiki and the descriptions of the plugins directory say « SCORM and IMS packages ».
- The report of the guide downloaded as PDF or as an HTML table: each point to fix or to confirm on a line of its own (they ran together in one paragraph).
- The embedded contents of a Rise course named by their site and their address, shortened: two Genially of the same course told apart.
- No new setting.
- Tests: PHPUnit (an IMS content package read from the item of its revision). Checked with a real Storyline package added as an IMS content package.

## 1.49.0 — the guide reads the SCORM packages

- Accessibility of the course: the guide reads the content of the SCORM packages, from their files as Moodle unzipped them, without running any of their scripts. It recognises their authoring tool first:
  - Articulate Storyline: each slide is read from its data; the images and buttons seen by the screen readers whose text alternative says nothing (none, or the name of a file or of a shape: « bandeau.png », « bt_suivant.png », « Rectangle 3 ») are counted once each, the states of a button (normal, hover) as one; the sounds without captions, once by file.
  - Articulate Rise: its blocks are read; its images without a text alternative, but those of decoration (cover, backgrounds, avatars of quotes); its vague links and tables; its sounds (transcript to confirm) and its embedded contents (Genially, YouTube…, to confirm); the Storyline blocks it holds, as above.
  - A package of HTML pages: its pages are read as the texts of the course.
  - Captivate, iSpring: named, with the advice for their accessible publishing.
  - In all of them, their PDF files and documents are checked as those of the course.
- Two new mistakes, blocking: « Images and buttons of the package without a useful text alternative » and « Sounds of the package without captions », each with what to do in the authoring tool. The point to confirm of the package is named after its tool, with its advice (the keyboard, the order of reading and the interactions stay for a person to judge); a point already confirmed stays so.
- A package is corrected in its authoring tool, then published again: the guide says what to fix, not where on the page.
- The page « What Épure covers » has a point « SCORM packages » among what the guide checks; the README, the wiki (Accessibility, Management dashboard) and the descriptions of the plugins directory say it.
- No new setting.
- Tests: PHPUnit (packages of Storyline, Rise and HTML built for the tests: the names that say nothing, the states of a button, the objects hidden from the screen readers, the sounds by file, the images of decoration of Rise, the embedded contents). Checked with two real packages, Storyline 360 and Rise 360.

## 1.48.2 — a score of 100 % only without any mistake

- Accessibility of the course: the score of a course is the average of the scores of its parts, and it was rounded to the nearest: a course of 45 parts with one serious mistake (44 parts at 100, one at 85, 99.67) showed 100 %, beside « Serious: 1 ». It is now rounded down: 99 %. 100 % only when no part has a mistake left. The same on the management dashboard, for the average of the courses, of the categories and of each week.
- No new setting. The guide shows the corrected score at once; the scores of the management dashboard already kept are corrected at the next reading of each course (when it changes, or by the nightly task of the next week).
- Tests: PHPUnit (one serious mistake among 45 parts makes 99 %).

## 1.48.1 — the link to « Épure and personal data »

- The page « Épure and personal data » had no link in the administration: Moodle reads the settings of the theme with the appearance, before it makes the category « Privacy and policies » where the theme put it, so the link was never added, nor its task in the card « Appearance » of the home of the administration. It is now with the other pages of Épure (Site administration › Appearance › Themes), and in the card « Appearance »; its address does not change (`/theme/epure/dataprotection.php`).
- No new setting.
- Tests: PHPUnit (the page is in the administration and in the card « Appearance »).

## 1.48.0 — Épure and personal data

- A new public page, « Épure and personal data » (`/theme/epure/dataprotection.php`, open without logging in, to give to the data protection officer): what the theme keeps on the users (the display preferences, the cookie of a visitor, the shortcuts in the browser, the points confirmed in the guide, the documents « My summary », the caches, the scores), where, how long and what each one can do about it; then, point by point, who answers the obligations of the GDPR: the theme (minimisation, no outside service called, local voices only for the reading aloud, a cookie of comfort only, export and deletion through the privacy API of Moodle, the technical rules of keeping, the learner in control of their documents, security of the verification, backups without the users), Moodle (requests, policies, logs, data registry), the organisation (record, legal basis, processors, data protection officer, impact assessment) or the plugins added. Each point with its articles of the GDPR (and the guidelines of the CNIL on cookies in France; the general principles outside the European Union). Each step of a document « My summary » told as it is: revoked, its content erased at once; expired, erased by the nightly task; then remain its code, its dates and a fingerprint of its content until the learner or the account deletes it; its PDF never stored. A visible note: the country of the site sets the references shown, not the law that applies (the GDPR can apply outside the Union, article 3). At the end, a technical extract to include in the record of processing activities and to complete: what the theme can tell, and what remains to the organisation (controller, legal basis, recipients, host, justification of the durations). An aid to compliance, never a legal advice: the page describes what the code does, not a conformity.
- Linked from the card « Appearance » of the home of the administration (from 1.48.1; the link of 1.48.0 in « Privacy and policies » was never added).
- No new setting.
- Tests: PHPUnit (every data, point and field with its words and its references in each framework; every data declared to the privacy API is on the page). Behat: the new page in the pre-audit of the pages of a visitor.

## 1.47.0 — what the theme covers, the capabilities of the guide, the follow-up of the scores

- A new public page, « What Épure covers in accessibility » (`/theme/epure/coverage.php`, open without logging in, to give to those who choose or audit the platform): for each point of the referential of the country of the site — the RGAA 4.1.2 in France, the EN 301 549 in the European Union, the WCAG 2.2 elsewhere, the others a link away — who answers it: the theme on every page (skip links, regions, visible focus, contrast of the colours of the theme, zoom and reflow, spacing of the text, animations, repairs of the names and roles of Moodle, status messages, shortcuts, size of the targets, accessibility statement), the guide « Accessibility of the course » in the courses (images, links, headings, tables, contrast, frames, videos, languages, documents, instructions…), the authors of the contents (colour alone, audio description, clarity, time limits), Moodle and its plugins (title and language of the pages, forms, dragging). Each point with its criteria; those new in the WCAG 2.2 marked beyond the RGAA or the EN 301 549. The correspondences are indicative: only an audit tells the rate of conformity. Linked from the accessibility statement and from the settings « Accessibility ».
- The accessibility of the theme apart from the rest of the administration: in « Reports », a category of its own, « Accessibility (Épure) » (the accessibility of the courses in the management dashboard, once the guide is on; what Épure covers; the accessibility statement; the checklist « Making my courses accessible »; the guide « Which profile to choose? »), shown in a card of its own. On the home of the administration, in the cards already there: with the settings of Épure (card « Appearance »), the accessibility settings of the theme (the tab opened), the statement step by step and what Épure covers; with the reports, the accessibility of the courses, once the guide is on.
- Two capabilities, the first of the theme: `theme/epure:useaccessibilityguide` (open the guide « Accessibility of the course ») and `theme/epure:confirmaccessibility` (confirm its points: subtitles, documents, instructions…). Both given to the teachers and the managers, and cloned from `moodle/course:update` at the upgrade: nothing changes until an administrator changes a role. Without the second, the boxes of confirmation are shown disabled, and nothing is confirmed; the corrections (text alternatives, names, instructions…) stay to whoever may change the activity, as before.
- The management dashboard, « Accessibility of the courses »: a part « State of the computation », for the administrators of the site only: the courses whose score is up to date this week, the computations waiting, the last nightly run; with an alert when the cron has not run for a day, when the nightly task is disabled or failing, or when computations fail, and a link to the scheduled tasks.
- No new setting.
- Tests: PHPUnit (the capabilities: a teacher without the right to confirm reads the guide; the state of the computation and its alerts; every point of the page with its words and its criteria, in each referential). Behat: the new page in the pre-audit of the pages of a visitor.

## 1.46.0 — the text of the PDF, to read and to hear

- The preview of the files: a PDF can be shown as text, with « Show the text » (and back with « Show the PDF »): page by page, its lines joined into paragraphs, its items of lists apart, in the font, the size and the colours of « Aa », for whoever reads with difficulty or with a screen reader; its layout stays in the PDF. A PDF without text (scanned images) says so; a protected or damaged one cannot be read here, and stays to download.
- The page of a resource that shows its PDF in the page (« Embed »), or a document of an office suite: « Show the text of the document » under it, the same text.
- The reading aloud of « Aa » reads them: the PDF shown by the browser cannot be read by the page, so the reading shows its text first, then reads it. In the preview, the bar of the reading goes into the window (which keeps the rest of the page out of reach) and reads the window, not the page behind; the window leaves room for it at the bottom of the screen. Back in the page once the window is closed.
- The reading aloud starts at the place clicked or reached with the keyboard last (a card of the administration, a paragraph), when it is still on the screen; else, as before, at the block shown at the top of the screen. It reads the whole page, from its header (its title, the cards of the home of the administration, which it skipped) to the end of its content, without its footer.
- Accessibility of the course: its button says « Save changes » when the page corrects something (text alternatives, names, titles of frames…), and « Save the confirmations » as before when it only confirms; its message after saving, « The changes are saved. » when something was corrected, « The confirmations are saved. » else.
- Accessibility of the course, what is to confirm: the use of colours only in the texts that use colours (a colour of text other than black, a background, a highlight, the classes of colour), in the part that holds them; the instructions only in the activities where the learners act (assignments, quizzes, workshops, lessons, forums, databases…) and that give some. They were asked once for the whole course, on its presentation, whatever it held: a course without colours nor instructions has now nothing of the kind to confirm. The points already confirmed for the whole course stay saved, no longer asked.
- Accessibility of the course, a new mistake, serious: an assignment or a workshop that does not say what to do (no description, no instructions of the activity or for the submissions, no file given with them). A learner does not know what to hand in, how, nor by when. The guide gives a field to write them, saved with the button at the bottom of the page into the instructions of the activity (of the assignment) or for the submissions (of the workshop), a paragraph for each block of lines; never over instructions written meanwhile, only by whoever may change the activity. The instructions written elsewhere are changed in the settings of the activity: their layout (lists, links, files) would not survive a field of plain text.
- The text of a PDF is read on the server by smalot/pdfparser 2.13 (LGPL 3.0, bundled in `thirdparty/pdfparser`, 840 KB), a PDF of 10 MB at most, and kept by content of file, as the text of the documents of an office suite (1.21.0).
- No new setting.
- Tests: PHPUnit (the text of a PDF: its pages, a paragraph on several lines joined; a PDF without text; the lines into paragraphs and items). Checked in the browser: the preview of a PDF as text, the reading aloud in the preview and under a PDF embedded in the page of a resource.

## 1.45.0 — the reading aloud reads the boxes of C4L and the text alternatives of the images

- « Aa », reading aloud: a text written straight in an element, without a paragraph, is read too. The boxes of Components for Learning (C4L: « Key concept », « Tip », « Reminder », « Attention »…) put their text in a div, and the reading skipped them; so did it with the names of the activities on the page of a course, and with the texts of other plugins of the editor or of activities written the same way. Only the own text of such an element is read, with its words in links or in bold: the paragraphs and lists it holds are read on their own, once. The buttons, the lists to choose from, the menus and the navigations are not read: they are controls, not texts.
- A note named for the screen readers (role="note" with aria-label, as each box of C4L) is said by its name before its first text: « Tip. … », « Attention. … », as a screen reader does; its icon alone tells nothing to the ear.
- The images with a text alternative are read by it, in the order of the page: « Image: plan of the exits » (an image in a paragraph, just after the text of the paragraph; an image that is a link, by its alternative). The decorative images (an empty alternative, role presentation or none) and the icons of Moodle are not read.
- No new setting.
- Checked in the browser with the markup of C4L and with images (with an alternative, decorative, an icon, a link) (the voice replaced by a recorder): each box read once, with its name, in the order of the page.

## 1.44.0 — the review of the plugins directory

The review of Épure for the Moodle plugins directory recommended it for approval, with four points to fix in a later version. They are fixed:

- Backup and restore (#73): the points of accessibility a teacher confirmed in the guide « Accessibility of the course » (subtitles of a video, accessible document…) are backed up with the course, and come back when it is restored, duplicated or imported, each with its activity in the new course; who confirmed each point, only when the users are backed up (else the guide says « Unknown user »). A point the course already has, in a restore into an existing course, is kept once. The scores of the course are not backed up: they are read again from the course restored.
- Privacy (#76): the field of the activity of a point confirmed (cmid) is declared in the metadata of the privacy API, with the others.
- Boilerplate (#74): the script of « Moodle is working » (javascript/busy.js) has its `@copyright` and `@license`, as every other file of PHP and JavaScript of the theme.
- Templates (#75): the window of the preview of the files and the bar of the reading aloud are made from Mustache templates (theme_epure/file_preview, theme_epure/read_aloud_bar), no longer from HTML written in the scripts. Nothing changes for the users.
- No new setting.
- Tests: PHPUnit (a course backed up and restored, with and without the users: the points, their activity, their teacher).

## 1.43.0 — defects of Moodle found by an RGAA audit, repaired by the theme

An RGAA audit of a Moodle platform (not one with Épure) found defects of Moodle itself, which a theme can repair in the page. Épure now does:

- The month of the calendar (the page and its blocks): its table gets the month as its caption, hidden from the eye, and its day headers say they head columns (RGAA 5.4, 5.7). Again on each change of month.
- The links that Moodle makes buttons (role="button": the sections to fold, the notifications, the menus…) obey the key Space, as the buttons do, not only Enter (RGAA 7.3). The handlers of Moodle that already answer Space keep doing so, once.
- A required field says so in the text of its label, « (required) », after its name, in the colour of the label (legible in every display), for the eye and the screen readers; Moodle only marked it with an icon hidden from the screen readers. The note « Required » at the bottom of the form, which explains the icon, is no longer hidden from them (RGAA 11.10). In the forms opened in a window too.
- The navigations of Moodle without a name get one, which tells them apart (RGAA 12.6): the letters that filter the people by their name (« First name », « Last name »), the pages of a list when Moodle gives them no name (« Pages »), the choice of the page (« Choice of the page »), the course index.
- « My courses »: the label of the search is visible above its field, not only given to the screen readers (RGAA 11.2); the field no longer repeats it as a placeholder.
- Already done: the links of the footer are in lists (RGAA 9.3).
- No new setting.
- Tests: Behat (the caption and the headers of the calendar, the mark of a required field and its note, the name of the course index, the key Space on a section to fold, the letters and the choice of the page of the participants, the pages checked by axe). The pages of a list were already named « Page » by Moodle.

## 1.42.0 — « Aa » says when the display is yours, and a guide to choose a profile

- The button « Aa » of the header says when the display is the one the user (or the visitor) chose, not the one of the site: a dot in its corner, in the colour of its letters, and « (customised) » in its name, for the screen readers and on hovering. For whoever no longer finds the usual colours of the site, and for whoever helps them. A choice equal to the display by default of the site is not counted; the dot follows the changes made in the panel at once.
- A guide « Which profile to choose? » (`/theme/epure/profiles.php`, open without logging in, to print or to give): how to open the preferences, then each profile (Dyslexia, Low vision, Concentration, No flashing) with whom it is for, what it changes one by one and how to adjust it; the preferences to choose on their own (size of the text, colours yellow on black and cream, reading aloud, no motion); what is kept from one visit to the next. Linked from the panel « Aa » and from the accessibility statement. For the learners and the disability advisers.
- No new setting.
- Tests: PHPUnit (customised or not, the display by default of the site, the button off; the guide). Behat: the guide in the pre-audit of the visitors, in every display.

## 1.41.0 — « My summary », a PDF tagged for the screen readers (PDF/UA)

- The PDF of « My summary » is tagged for the screen readers (PDF/UA-1, ISO 14289-1): its titles, paragraphs, tables and links are in its structure, in the language of the page; the QR code is an image with its text (the address of the page of verification); the logo, the band of the brand and the footer of each page (the code of verification, the number of the page) are decorations, which the screen readers skip; the fonts are embedded (DejaVu Sans, for the letters of almost every language). The page « My summary » says so.
- Made with tc-lib-pdf 8.84, the successor of TCPDF by the same author (LGPL 3.0, bundled in `thirdparty/tclib` with its packages and the font DejaVu Sans; 3.3 MB compressed), which needs PHP 8.2. With PHP 8.1 (Moodle 4.5), the PDF is made as before with the TCPDF of Moodle, not tagged, and the page stays the accessible version.
- Checked with veraPDF 1.28, the validator of the PDF/UA, on every version of Moodle and IOMAD with PHP 8.2 and later, in the continuous integration.
- No new setting.
- Tests: PHPUnit (the structure, the language, the title shown and the profile PDF/UA of the PDF; checked by veraPDF where it is given).

## 1.40.0 — an accessibility statement for each IOMAD company

- With IOMAD, a company responsible for its own service can publish its own accessibility statement, instead of the one of the platform: who publishes it, the audit, the status, the contents not accessible, the contact. Filled step by step with the guided form of the platform, from the company profile (Appearance › Footer, « Fill it step by step »), by those who change the appearance of the company. Kept apart from the statement of the platform, which does not change.
- Once published, the users of the company, its login page and its address show it, with the name of the company by default; the mention of the footer (« Accessibility: partially compliant ») gives its status and links to it. Until then, and for the companies without one, the statement of the platform.
- No new setting.
- Tests: PHPUnit (the statement of the platform, the own statement of a company kept apart, saved step by step, forgotten once emptied; with IOMAD, its name and its form).

## 1.39.0 — the score of accessibility in « My courses », in the edit mode and in a file

- « My courses », the table of the courses taught: a column « Accessibility », the score of each course and its blocking mistakes, linked to its guide, sortable with the keyboard like the other columns; « not read yet » before its first reading. Only where the teacher can open the guide of the course; in the download of the table (CSV, Excel, PDF…) too. The scores are those the management dashboard keeps, read in the background: the page computes nothing.
- The bar of the edit mode of a course: what is left to fix and to confirm, with the score of the course, as on its guide.
- Management dashboard, « Accessibility of the courses »: a download of every course of the platform, of the category chosen or of the IOMAD company (CSV, Excel, ODS, PDF…), each with its category, its score, its mistakes by severity and when it was read: for the files of a quality process or an annual audit.
- No new setting.
- Tests: PHPUnit (the column, before and after the reading, the guide off; the bar of the edit mode; the download of the section).

## 1.38.0 — the accessibility of all the courses on the management dashboard

- Management dashboard, a section « Accessibility of the courses »: the average score of the courses (as their guides compute it), how many courses have a blocking mistake, their mistakes by severity, the courses with the lowest scores (each linked to its guide), the categories with the lowest averages, and the score week by week over the last 12 weeks, written and repeated by a bar, with the points gained or lost. A list narrows it to a category and its subcategories; with IOMAD, the dashboard of a company to its courses.
- The scores are computed in the background, by the cron, never while a page is shown. A course changed (an activity, a section, a file, a correction from its guide) is read again by an ad hoc task (« Accessibility score of a course changed ») at the end of the next slot of five minutes: the changes made one after the other are read once, and the activity of the learners within a slot writes nothing more. Each night, a scheduled task (« Accessibility scores of the courses ») reads the courses not read this week, as their guide does and from its cache, 10 minutes at most, the others the next night. One score per course and per week, kept a year; the scores of a course deleted with it.
- Where the guide is on: for the site, or for the IOMAD companies that turned it on for themselves (the site leaving it off, as by default); the dashboard of a company shows the section when its guide is on. Off everywhere, no task reads anything and the section is not shown.
- No new setting. A new table (theme_epure_a11yscore), without data about the users.
- The focus kept clear of the fixed bars (theme_epure/focus_clear) tells Moodle that the page may still scroll, the moment it checks: the acceptance tests waited for it no longer, and clicked a button that scrolled away (the scenario of the getting started failed now and then at its first run, at one step or another).
- Getting started, step 2: the line that says what the model of the login page did is kept before it is said; choosing a model moved « Save and continue » down by a line, under a quick click (the scenario of the getting started failed now and then, at its first run).
- Tests: PHPUnit (the week, the task once a week and again on a change, its time limit, the year kept, a course deleted, the ad hoc task after a change, once for several, the dashboard, a category, the trend, the guide off, on for a company only).

## 1.37.0 — the severity of the mistakes and a score in the accessibility of the course

- Accessibility of the course, the severity of each mistake, said in words and repeated by its colour: blocking (some learners cannot use the content: images, links of images, frames without a title, videos without subtitles, scanned PDF, moving texts…), serious (they use it with difficulty: tables, titles, contrast, untagged PDF, order of the key Tab, vague links…) or minor (shared or vague names, documents without a title, ids used twice…). Each mistake shows its severity; the report in a file too.
- A score of the course, out of 100 %: the average of the scores of its parts, each kind of mistake taking off 40 points if it is blocking, 15 if serious, 5 if minor; the points to confirm do not count. With the number of mistakes of each severity under it, and how it is computed.
- « To fix first »: the parts with a blocking mistake, linked, those corrected on the page itself first.
- A filter of the parts: all, blocking, serious, minor or to confirm; the number of parts shown is told.
- In edit mode, the pill of an activity with mistakes in the colour of the worst one.
- Getting started, step 2 (login page), from Moodle 5.0: the file manager of the login image grew by a line once its files were listed (its path, « Files »), and « Save and continue » moved away from a quick click, which then did nothing. The line is kept while the files are asked for: nothing moves.
- Reading aloud: the page leaves room under the bar, its height (several lines with a large text): the end of the page (the button to the next activity, the footer) scrolls out from under it, and a field reached with the keyboard is kept clear of it. The utterance being said is kept: Chrome could let it go and never tell its end, which stopped the reading in the middle of the page.
- README: the cookie of the visitors (`theme_epure_a11y`), to name in the cookie notice of the site; exempt from consent, as a cookie of a service the user asked for.
- Tests: PHPUnit (every mistake has a severity; the score of a part and of the course; to fix first; the filter). Behat: the getting started clicks « Save and continue » without waiting for the file manager, as an administrator.

## 1.36.0 — reading aloud, « Aa » for the visitors, more checks of the accessibility of the course

- « Aa », reading aloud: a switch shows a bar at the bottom of the screen (Read, Pause, Resume, Stop, speed from 0.75 to 1.5) that reads the text selected, else the page from the block shown at the top of the screen, each block marked while it is read and kept on the screen. With the voices of the device only, in the language marked in the text (an English passage read in English): nothing leaves the browser. The switch is not offered in a browser without voices; a profile keeps it, as the colours.
- Reading aloud, the voices: only those installed on the device; a voice of a service on the network (localService false), which would receive the text, is never used, nor a voice of another language. A passage in a language without a voice on the device is not read, and the bar says so; a device with no voice of its own is not offered the reading. A reading that fails stops and the bar says so, rather than going on to the next passages; stopped by the bar itself, it is not a failure. On a phone, the text selected just before the button is touched is read (touching the button clears the selection).
- « Aa » for the visitors (not logged in, or guests): their choices are kept in a cookie of their browser (theme_epure_a11y, a year), applied by the server from the first paint, and, once logged in, for what they never chose in their profile. The login page, which has no header, gets the button in its top right corner. Nothing is stored on the server for them. Each value of the cookie is checked as Moodle checks those of a profile: a switch is 0 or 1, nothing else, a size, a font, a colour or a guide one of theirs; anything else is left out.
- Accessibility of the course, four more mistakes found in the texts of the course: titles without text, texts that scroll or blink by themselves (marquee, blink; WCAG 2.2.2), an order of the key Tab of their own (tabindex above 0; WCAG 2.4.3), identifiers used twice (WCAG 4.1.1). The first three are corrected from the guide, each by a box per text: the empty titles taken away, the moving texts made still, the order of the page put back (tabindex 0).
- « Aa », a profile whose saving failed (the server did not answer, the cookie refused) said « Profile applied » all the same: it now says that it is applied to this page but not saved, to be tried again. The save tells whether it worked, and the cookie of a visitor is read back.
- Pre-audit: the colours yellow on black and cream of « Aa » are checked on every page of the pre-audit, on every version of Moodle and IOMAD (forms, notifications, tables, the components of Moodle 5.3, the pages of IOMAD): yellow on black with axe, as light and dark; cream, an overlay that axe does not see, by measuring the contrast of each text and its background as the overlay draws them (a text already failing in light is left to axe, a text over an image is not measured).
- Reading guide: under the windows that open over the page (dialogs and their backdrop, popovers, tooltips, the panel « Aa », the messages), over the page and its fixed bars; it was over everything. It moves once per frame of the screen, however often the pointer moves.
- Text at 200 % on a phone of 320 pixels: the grids of cards (key figures, activities, courses, catalogue, indicators, settings…) kept a width in rem that doubled with the text and went past the screen; they now fit in it. The colours of the palette in the settings go under their name. The pre-audit checks every page with the text at 200 % on 320 pixels too; the header and the navigation bar at the bottom keep the size of their text and of their targets of the text at 100 % (at least 15 px, targets of 60 px at the bottom).
- Cream colours, what the pre-audit found: the overlay takes up to a tenth off the contrasts, and the colours that reached 4.5:1 just above it on white fell under it (white on a red brand colour 4.1:1, the greys of Moodle 4.4:1). Under the overlay, the colours of the brand, of the accent and of the header are now computed for it, as in light mode with each contrast measured as the overlay draws it: the text on the buttons stays the one of the light mode (white stays white), their fill darkens as little as needed; also for the colours of each IOMAD company.
- The grey of the secondary texts and buttons and the red of the errors and of what is late are a little darker than Moodle's (5.7 and 6.6:1 on white, from 4.8 and 5.3:1): they keep 4.5:1 on the grey surfaces of the page and under the cream overlay. The red that the assignment writes in its own styles (late, not graded) too.
- Text at 200 % on a phone of 320 pixels, what the pre-audit found: the choice of the format of the download of « My courses » and the choice between the cards and the table, the figures of the cards of the courses and of the banner of the course, the dates of an activity in its header (Moodle 5.x), the buttons of the filters of the participants, the maximum grade of a quiz and the marks of its questions now go on several lines rather than past the screen.
- No new setting. The reading aloud is a new preference of the users, exported and deleted with the privacy API.
- Tests: PHPUnit (the cookie of the visitors, checked; the reading aloud; the four checks and the three corrections; the colours under the cream overlay, for any brand colour).

## 1.35.0 — profiles, a reading guide and text up to 200 % in « Aa »

- Display preferences « Aa »:
  - Profiles, set in one click, which replace the preferences of the user (the colours kept), each then changed as the user wishes: « Dyslexia » (Lexend, text at 115 %, more spacing, shorter lines, a reading ruler), « Low vision » (text at 150 %, Atkinson Hyperlegible, more contrast, underlined links, scroll bars shown), « Concentration » (shorter lines, no motion, still images, a reading mask), « No flashing » (no motion, still images). The panel says which profile was applied.
  - Text up to 200 % (WCAG 1.4.4): 150, 175 and 200 % besides 90, 100, 115 and 130 %, each size with its percentage. The page reflows without scrolling across down to 320 pixels; on phones, the header and the navigation bar at the bottom keep their size.
  - A reading guide: a ruler under the line read, or a mask that darkens all but a few lines around it. It follows the pointer, or the element reached with the keyboard; hidden from the screen readers, it lets every click through.
  - Colours yellow on black (black surfaces, yellow text, light blue links, for low vision) and cream (a coloured overlay that takes the glare off the white, against visual stress), besides light, dark and as the device.
  - The font Lexend, besides Atkinson Hyperlegible and OpenDyslexic (already bundled with the theme).
- With a plugin on the site that has its own panel of display preferences on every page (local_accessibility, local_a11y or local_accessibilitywidget): the setting « Button Aa » says so and how to choose one of the two panels (two keys Alt + A, a text enlarged twice). The button « Aa » stays until the administrator unticks it. Without the button, the preferences the users chose in it no longer apply: the display of the site by default.
- No new setting. The reading guide is a new preference of the users, exported and deleted with the privacy API.
- Tests: PHPUnit (the new sizes, Lexend, the colours, the guide; the profiles set known choices).

## 1.34.2 — the circle of « Moodle is working »

- « Moodle is working », on the pages of installation and upgrade: the circle could still stay still in Chrome while the next page was awaited, though the time under it went on. Its arc is now painted by the script at its new place on the ring, as the time is written, rather than the ring turned. When the system asks for less motion, the arc moves a quarter of the ring each second, without sliding (it stayed still): a sign that the page is alive. The steps of an upgrade from a version before 1.34.2 still show the circle of the version installed until then.

## 1.34.1 — the number of the version

- The number of the version in the form of a date, YYYYMMDDxx, as the Moodle plugins directory asks: 1.33.0 and 1.34.0 had 2026113100 and 2026113200, days that do not exist. 2026120100, above them, so that the sites that have them are updated. Nothing else changes.

## 1.34.0 — correct the links, the levels of the titles and the colours from the accessibility of the course

- Accessibility of the course: three more mistakes of the texts of the course corrected on the page itself, saved with the button at the bottom: a link whose text does not say where it leads (« click here » alone in its paragraph) gets the new text written in its field, which tells its address and its text now (a link without any text, an icon, gets it as its name); the titles of a text whose levels skip one (a title 2 followed by a title 4), ticked, are put back in order, each keeping its text (the box says the levels before and after: « levels 2, 4 become 2, 3 »); a text too little contrasted, ticked, loses its colours (of the text and of its background) and takes those of the theme, its other formatting kept (the box says the text and its colours). Found exactly as the guide finds them: once corrected, they are no longer counted. A link « here » in a sentence that says where it leads is left alone.
- Tests: PHPUnit (the links, the titles and the colours found, corrected, nothing left; the levels put in order).

## 1.33.0 — correct the frames, the links of images and the tables from the accessibility of the course

- Accessibility of the course: three more mistakes of the texts of the course (pages, labels, descriptions, chapters of books, sections, summary of the course) corrected on the page itself, saved with the button at the bottom, as the descriptions of the images: a frame without a title (a video, a map, another site) gets the title written in its field, which tells its address; a link made only of an image without a text alternative gets where it leads, written in its field with a preview of the image, as the text alternative of its image (its image is no longer offered among the images to describe); a table without a header, ticked, gets its first row as the header of its columns (the box shows that row; left unticked for a table of layout). The message says what was corrected (« Frames titled: 1. »). For those who may change the part; each change checked against the text as it is now; nothing else of the text changes.
- Tests: PHPUnit (found as the guide finds them, corrected, nothing left; nothing written for an empty title, a text changed meanwhile or a learner).

## 1.32.0 — rename an activity from the accessibility of the course

- Accessibility of the course: an activity whose name another activity shares, or whose name says nothing (« Document 2 »), has its name in a field under what is wrong with it, to change there and save with the button at the bottom of the page, with the confirmations and the descriptions of the images (« Activities renamed: 1 »). Renamed as the course page renames them: a subsection with its section, the events and the gradebook. Each field says the activity and its section (« New name of « Course materials » (Block 1) »): two activities of the same name are told apart. For those who may change the activities of the course; not printed.
- Tests: PHPUnit (the fields of the activities to rename, renamed from the guide, an empty or unchanged name left, a learner refused).

## 1.31.1 — a header coloured by the custom SCSS, on Moodle 5.3

- A header coloured by the custom SCSS of the theme (Advanced tab), on Moodle 5.3: « Dashboard », « My courses » and the switch « Edit mode » now take the colour of the text that Épure chooses for the bar, as with a header in the brand colour (1.31.0). Moodle 5.3 draws them with the components of its design system, made for a white header; they stayed grey on the colour of the bar.
- The file managers (the image of the login page, the logos…), while they load: they take at once the room they take once loaded. They grew by some 80 pixels once loaded, after the page, and what followed moved: the buttons of the getting started came down just as one clicked on them, and the area to drop files got the click.

## 1.31.0 — the management dashboard of an IOMAD company

- With IOMAD, the management dashboard of a company: the users who logged in, the new users, the new enrolments and the courses completed among the users of the company, the courses of the company most followed by them, and their completion in these courses. Its managers reach it from a link under the key figures of the IOMAD dashboard (« Management dashboard of the company ») and from the tab « Reports » of the IOMAD dashboard, first of the reports (without a company selected, the dashboard of the whole platform, for those who see the reports of the site); those who see all the companies choose the company, or the whole platform, from a list at the top of the dashboard. A manager of one company sees that one only, not the others nor the whole platform.
- « Moodle is working », on the pages of installation and upgrade: the circle turns while the next page is awaited. Chrome stops the animations of the page as soon as the next one is asked for, the scripts not: the circle is now turned by the script (still when the system asks for less motion, the text and the time since the step started then say it all).
- Long forms, on Moodle 5.2 and later: the buttons to save the settings of a course were at the far left of the screen, away from the form (Moodle puts them there in a footer of its own, across the whole window). They are back at the bottom of the form, at its width, with the state of the form above them, as on the other forms.
- Header in the brand colour, on Moodle 5.3: « Dashboard », « My courses » and the switch « Edit mode » were grey on the colour of the bar, hard to read. Moodle 5.3 draws them with the components of its design system, made for a white header; they now take the colour of the text of the bar, the page shown on a backing a little darker with its dot, the switch outlined.
- A black brand colour: the hover of the buttons and of the bar did not show (black cannot darken); it lightens instead. The same for white in dark mode.
- Tests: PHPUnit (the figures of a company: its users in its courses only; who sees it) and Behat (a manager from the IOMAD dashboard, an administrator choosing the company; accessibility).

## 1.30.0 — a management dashboard

- A management dashboard of the platform (Site administration › Reports › Management dashboard), for those who see the reports of the site: the users who logged in, the new users, the new enrolments and the courses completed over the last 30 days, each compared with the 30 days before, in words (« 40 % more than the period before (30) ») with an arrow; the courses most followed (enrolled, came in the last 30 days, completed); how far the learners are in the courses that track their completion (completed, in progress, not started), in words with a bar that repeats them.
- A manager of the site who does not configure it reaches it from the figure « Courses completed » of the key figures of the dashboard: Moodle builds the settings of the themes only for those who configure the site, so the page sets itself up as a report for them.
- The colours of the logo under the brand colour: read from the first logo uploaded (the main one, else the one for a header in the brand colour, else the one for phones), as soon as it is uploaded, on the settings of the theme as on the page of the new settings of an installation. They were read from the main logo only: a site whose only logo was the one for a header in the brand colour got none. The message under the colour no longer sends to a tab « Header » that does not exist.
- « Moodle is working », on the pages of installation and upgrade: the time since the step started under the message (« Working for 1 min 05 s »), each second, so that it shows the page is alive even when the circle seems still. For the eyes only: read out each second, it would drown the page.
- The models of the login page by sector (university, company, school, training organisation, public administration), until now in the getting started only, are in the tab « Login page » of the settings too: a model fills the tagline and the text when they are empty or still those of a model (what the administrator wrote stays), ticks or unticks the catalogue, says so, and is saved with the page. Not a new setting: nothing of its own is stored. The getting started shows the same list, from the tab.
- Read from the tables of Moodle at each display; the logins from the standard log, or from the last access of the users when it is off (without the period before). No new setting, no new table.
- Tests: PHPUnit (the change in words, the indicators of the two periods, the courses, the completion, an empty site) and Behat (an administrator from the reports, a manager, a learner refused; accessibility).

## 1.29.0 — the pages of settings in cards

- The pages of settings of the administration are in cards: one card per title of the page (« Logos », « Colours »…), with its description and its settings, separated by a fine line; a page without a title in one card; the results of the search of the administration, one card per page found. Drawn on the HTML of Moodle as it is, in CSS only: no change of the pages, no script, the same on every version of Moodle; dark mode and phones included.
- Tests: Behat (three pages of settings meet accessibility standards: a page without a title, the tabs of the theme, the search) and the visual regression (a page of settings in light and dark).

## 1.28.0 — how many questions are answered

- Quiz attempt: the panel of the questions tells, above their buttons, how many questions are answered (« 3 of 10 questions answered »), with a bar that repeats it, green and with a mark once all are answered. The real questions only, not the descriptions; as Moodle saves them (when the learner goes to another page, or submits), the same count as the summary of the attempt.
- Tests: Behat (an attempt on two pages: 0, 1 then 2 questions answered; accessibility).

## 1.27.0 — long forms tell whether they are saved

- The bar of the buttons to save of the long forms (settings of a course, of an activity, of a user…) tells the state of the form: « No changes to save », « Changes not saved » as soon as a field or the text of an editor changes (and « No changes to save » again when it is put back), « Not saved: 2 fields to correct » when Moodle sends the form back with errors. Announced to screen readers (status), a mark of colour beside the words, which say it all (WCAG 1.4.1).
- Only what the user changes counts: each field from its value when the user first goes to it, the text of an editor from what TinyMCE makes of it once ready. What the scripts of Moodle set or turn off by themselves (a date turned off, a section expanded, a list with suggestions) is not a change, however late they do it.
- Tests: Behat (a field changed, then put back, then a short name already taken saved: the three states; accessibility; the state told with the fields changed when it is not the one expected); the reference image of the course settings, with the line of the state.

## 1.26.0 — the progress follows the page

- On the page of a course, an activity marked or unmarked as done (« Mark as done », or the course index) updates at once the progress of its section (« 1/3 » and its bar, in the course index too) and of the banner of the course (percentage and bar), announced to screen readers (« Progress of the course: 33 % »), as well as its state and the activity to continue. Whatever the format of the course, with or without the course index; it used to wait for the page to be reloaded.
- Tests: PHPUnit (the activities of each section and whether each is done) and Behat (a learner marks an activity as done: the progress of the section and of the banner follow).

## 1.25.0 — what is new in Épure, after an update

- After an update of the theme, the home of the administration tells what is new for the site since the version installed before: the notes of update of each version (in English or in French), the most recent first, with a link to all the changes. « Read, close » closes them for this administrator until the next update.
- The version installed before is kept at each update; for a site updated from an earlier version, it is found from the version numbers of the releases since 1.0.0. A new site shows nothing.
- Questions « Drag and drop into text » and « onto image »: the words to drag and their boxes get the rounded corners of Épure, instead of square ones; Moodle tells their groups apart by the corners rounded (on top of their colours), which stay clearly rounder for each group. Their border reads on the page, and the focus is the ring of Épure instead of a yellow halo.
- Tests: PHPUnit (the release of a version number, the notes since the version before, the order, a new site, a user who is not an administrator, closed) and Behat (an administrator reads what is new, then closes it; accessibility).

## 1.24.0 — two more display preferences: animated images stopped, scroll bars always shown

- « Stop the animated images » in the panel « Aa » (WCAG 2.2.2): the animated GIF images of the pages show their first frame, each with a button « Play the animation » (named after its text alternative) that plays it and stops it again (aria-pressed). Applied at once when the box is ticked, without reloading; an image of another site, which the browser does not let the page read, stays as it is.
- « Always show the scroll bars »: wide scroll bars, always visible, their thumb contrasted with its track (WCAG 1.4.11), instead of the bars that hide on macOS and phones; Firefox takes their width and colours.
- As the other preferences: kept in the profile (exported and deleted with the privacy API), and each a setting of the display by default of the site.
- IOMAD: « My courses » showed the page by role twice, both visible, when the page held two blocks « My courses » (IOMAD can add its own twice); the second one did not react (« Table »). The page by role is drawn once per page, whatever the number of blocks, and each copy would react.
- Tests: PHPUnit (the classes of the page) and Behat (a page with an animated image: stopped from the panel, played with its button, kept after a reload; accessibility).

## 1.23.0 — keys of navigation

- Keys of navigation, turned on by each user in the help of the keyboard shortcuts (« ? », or the button of the panel « Aa »): N and P for the next and the previous activity, J and K for the next and the previous section of the course page (the focus goes to its title), G then D, C, A or F for the dashboard, « My courses », the calendar and the page « To do ».
- Off by default: keys of one letter can be pressed by mistake with the voice dictation (WCAG 2.1.4). Never while typing in a field, nor while a window or a menu is open, nor with Ctrl, Alt or ⌘. Kept in the preferences of the user (exported and deleted with the privacy API), in the browser for a visitor; listed in the help, « G then D » read as such.
- Tests: PHPUnit (the keys listed, off by default, the preference) and Behat (J does nothing while off; turned on in the help, J reaches the first section and N the next activity).

## 1.22.0 — the page « To do » of a learner

- A page « To do » for each learner: all their activities still to do with a deadline, in all the courses they take, grouped by deadline (overdue, this week, later), each with its course, its date and its state (« Due soon », « In progress »…), as « This week » of the dashboard, which links to it (« Everything to do »).
- Filtered by course and by deadline with a form that works without script; a link brings everything back. How many activities are shown, and a clear message when nothing is left to do, or nothing with these filters.
- The same activities as the dashboard: those with completion tracking, a deadline, and not completed. No setting.
- Tests: PHPUnit (the groups by deadline, the activities done and without deadline left out, the filters, no activity) and Behat (a learner goes from the dashboard to the page, filters it, and the page meets accessibility standards in the four displays).

## 1.21.0 — the text of the office documents in the preview of the files

- In the preview of the files of a course (1.19.0), a document of Word, PowerPoint or Excel, or of LibreOffice (Writer, Impress, Calc), shows its text, without downloading the file: its titles (under the title of the window), paragraphs, lists and tables; each slide with its title, texts and tables; each sheet as a table with its name. The text alternatives of the images are given (« Image: plan of the exits »), or that an image has none.
- A version that reads with a screen reader and with the keyboard, in the font, the size and the colours chosen by the user; « Download » stays for the layout of the file. A long document stops at 2,000 blocks, a table at 200 rows and 30 columns, with a note that the rest is in the file. The old binary formats (.doc, .xls, .ppt) and the damaged files keep « Download ».
- Read in the XML of the document with the limits of the accessibility check of the documents (size of the file and of its parts, budget of reading, no network, no entities), kept by content of file; the text is escaped by a template, never shown as HTML of the document. A web service of the theme, for whoever can view the resource.
- Getting started with Épure (1.18.0) shows the tabs of the settings of the theme themselves, one after the other, instead of fields of its own: Identity (with the names of the site at its top: every logo, the brand colour with the colours of the logo and its contrast, the accent colour, the header, the computed palette), Login page (with the models by sector) and Footer, then the accessibility statement: four steps instead of five. The same fields and checks as the tabs, saved as the page of the settings saves them; what improves a tab improves the getting started.
- Getting started with Épure for an IOMAD company: offered on IOMAD's dashboard to whoever can change the appearance of a company that uses Épure, until saved this way or dismissed. It opens the form of the company with its sections of Épure one after the other, as they are in the form: Identity (logos, colours), Login page, Footer, Vocabulary; the steps above, « Previous step » and « Next step » beside IOMAD's buttons in the bar to save at the bottom of the screen, the focus on the title of each step; IOMAD's button saves the company, all the steps together. The rest of the form stays posted, out of sight. The getting started of the platform stays for the administrator of the site; what a company does not set follows the platform.
- Long forms (settings, company form, getting started): a field or a button reached below the sticky bar of the buttons to save is scrolled clear of it, with the keyboard as with a click (WCAG 2.4.11); it could stay hidden under the bar.
- The error of a setting not saved (« Enter a hex colour code… ») read at 3.9:1, Moodle's red on its pink; it takes the red and the pink of the states of Épure (5.7:1 in light, 7.2:1 in dark), on the page of the settings and in the getting started.
- Administration: the page of the settings of Épure is listed first in Appearance › Custom theme settings, with the other pages of Épure (getting started, accessibility statement, certificate template, vocabulary). Moodle left it out of that list, as for every theme.
- Tests: PHPUnit (Word, PowerPoint in the order of the presentation, Excel with its shared and inline texts, a text, a presentation and a spreadsheet of LibreOffice with their repeated rows and columns, a text that looks like HTML, a damaged file, the web service) and Behat (a learner reads the text of a document of Word in the preview, axe-core).

## 1.20.0 — the activities added since the previous visit are marked « New »

- On the page of a course, a badge « New » beside the name of each activity added since the previous visit of the learner, with « since your last visit » for screen readers (a text, not a colour alone). On the card of the course (« My courses »), their number: « 2 new activities since your last visit ».
- The previous visit is the last access to the course before the current session, which Moodle reads at the login (`user_lastaccess`): the same on each device, nothing kept in the browser, no table and no setting; the badges stay for the whole session. A course never visited before shows none. Only the activities the learner can open, visible on the page (not the text and media areas).
- Tests: PHPUnit (the activities kept and left out, a course never visited, the text of the card) and Behat (a learner sees the new activities on the course page and their number on « My courses », axe-core; a course never visited shows no badge).

## 1.19.0 — the files of a course open in a preview

- On the page of a course, the file of a resource opens in a window over the course, without leaving it: a PDF in the reader of the browser, an image, a video or a sound with the players of the browser, a text file in the page itself (with the font, the size and the colours chosen by the user). Its name and « File 2 of 5 » at the top; at the bottom, the previous and next files of the page with their names (buttons, and the arrow keys on the buttons of the window), « Open in a new tab » and « Download ».
- A true modal window (`dialog`): the focus goes to « Close the preview », Escape or a click beside it closes it, a video or a sound stops, and the focus goes back to the link. Going to another file is announced to screen readers. On phones, the whole screen.
- Opening a file counts as a view of the resource, as on its page: the event of Moodle and the completion « view » (a web service of the theme, as `mod_resource_view_resource` is not open to the pages).
- Only the resources that Moodle shows in its own page (« Embed », « Open », « In frame », and « Automatic » when it comes to one of them): « Force download », « New window » and « In pop-up » keep their behaviour, as do the other kinds of files (office documents, archives…) and Ctrl, Shift or middle click on a link. Nothing in edit mode. No setting.
- Tests: PHPUnit (the kinds of files, the resources kept and left out, hidden ones included for whoever can see them, the view and the completion) and Behat (a learner opens a file, goes to the next one and closes the preview with Escape; axe-core with the window open).
- IOMAD: the page « My courses » by role was drawn twice on IOMAD, once out of sight in Moodle's block that IOMAD hides; it is drawn once, in IOMAD's block (shipped in 1.18.0).

## 1.18.0 — the courses a teacher teaches as a table, and getting started with Épure

The courses a teacher teaches, as a table on « My courses »:

- A button Cards / Table above the courses the user teaches; the choice is kept in a user preference (exported and deleted with the privacy API).
- The columns: the course (its category, hidden or not), the learners (those followed by the completion reports, in the groups of the teacher in separate groups), active this week, to follow up (learners who did not open the course for 14 days, or never, with a link to the participants), the completion of the learners (when the course tracks it; the teachers who completed it are not counted), to grade (with a link to the grading) and the next deadline (the closest due or closing date of its activities to come, from the calendar).
- A real table: a caption, row headers, the buttons of the columns sort it (ascending, then descending) with `aria-sort` and an announcement; the rows without a value (no completion, no deadline) stay last. The search and the filters of the page apply to it. On phones, each row reads as a card.
- A download of the table in the formats of Moodle (CSV, Excel, ODS, PDF…), with the figures the user sees, nothing more.

Getting started with Épure, for the administrator:

- Five steps, on the model of the step-by-step accessibility statement: the name of the site and its logo; the brand colour, the accent colour and the header; the login page from a model by sector (university, company, school, training organisation, public administration: a tagline and a text in the language of the site, which only fill what is left empty, and whether the catalogue shows); the footer (text, legal notice, personal data, contact); then the accessibility statement, with its state and a link to its own steps.
- No setting of its own: each step writes the settings of Moodle (name, logo) and of the theme, which stay in their tabs. Offered above the cards of the home of the administration until it is finished or dismissed (« Do not show again »); always in Appearance › Themes › Getting started with Épure, and among the tasks of the card Appearance.

Tests: PHPUnit (the figures of the table, the completion of the learners only, the next deadline, the rows of the download, the view kept; each step of the getting started, a model and what the administrator wrote, offered and dismissed) and Behat (a teacher shows the table, sorts it, finds it again after a reload, in the four displays of the pre-audit; an administrator goes through the getting started, an invalid colour, a model, the login page and the footer afterwards; the getting started dismissed).

## 1.17.2 — the badges of the design system of Moodle in dark mode

- Dark mode: the colours of state of the design system of Moodle (`--mds-text-feedback-*`, their soft backgrounds and borders), drawn for light surfaces, now follow the dark palette of Épure. The badges of the dates of the activities of Moodle 6.0 (« Opened », « Due »), in dark grey on a transparent background, were unreadable in dark mode (1.5:1): found by the job of the continuous integration on the development version of Moodle, on the course page and the pages of the assignments. Checked on Moodle 6.0dev: light grey on the dark surface, no failure of axe-core in light and in dark.

## 1.17.1 — the colour modes of Boost (Moodle 5.3) do not mix with the colours of Épure

- Moodle 5.3 gives Boost colour modes (light, dark, automatic), an experimental setting turned off by default, which also applies to the child themes of Boost. Turned on, its dark mode (chosen by a user, or « automatic » on a device in dark mode) mixed with the light palette of Épure: light text on light surfaces (the title of a course, the name of an activity, « Mark as done »), 14 failures of contrast on a dashboard, a course page and an activity page, measured on Moodle 5.3.1. On a page of Épure, Bootstrap now stays light, and only the colour scheme of Épure decides (its setting « Dark mode », the panel « Aa »); its dark mode is unchanged. The menu of the colour modes of Boost is not shown in the bar of Épure, where it competed with the panel « Aa ».
- Tests: PHPUnit (the attributes of the page and the menu, on Épure and on Boost, before and from Moodle 5.3) and Behat (a learner on a course page, the colour modes of Boost turned on in dark: no dark mode of Boost, no menu, axe-core).
- Continuous integration: a job on the development version of Moodle (6.0), which does not block a merge, to see early what it changes. A first look at Moodle 6.0dev: Épure installs, and 22 pages show no PHP or JavaScript error and no failure of axe-core; the page « My courses » of Moodle goes away (sent to the dashboard) and its new navigation is not dressed by Épure yet (ROADMAP).

## 1.17.0 — the widgets of Moodle in the pre-audit, and a visual regression

Pre-audit of the widgets (axe-core with the rules of Moodle's Behat, and the keyboard): a quiz attempt with the common types of questions (drag and drop into text included), its summary, the editor of a submission, a discussion and a new post of a forum, the profile form, the grader of the assignments, the gradebook setup, the editing and the report of a quiz, the calendar. Each in the four displays of the pre-audit (light and dark at 1300 px, light at 390 and 320 px): 12 pages more, 52 in all. Fixed in the theme:

- Quiz, multiple choice with one answer: before an answer was chosen, the key Tab stayed on the first answer, never reaching the rest of the page (WCAG 2.1.1, 2.4.3). Moodle checks a hidden choice « Clear my choice », which the browser makes the stop of the group: Épure makes it inert while it is hidden. Boost does the same: it comes from Moodle.
- Autocomplete fields (tags, groups…): their empty list of the chosen items was a listbox without option (WCAG 4.1.2, axe critical), on every form with such a field, a new post of a forum for a learner among them. The text « No selection » stays on the screen, hidden from the screen readers, for which the empty list says it.
- Editor TinyMCE of Moodle 5.0 (TinyMCE 7.7): the handle that resizes it, moved with the arrow keys, had a name but no role (WCAG 4.1.2, axe serious, on every page with an editor). It gets the role separator and its value, the height of the editor, as the later versions of TinyMCE give it.
- Messages page: Moodle hides its whole header, its title with it; the page had no heading of level 1 (RGAA 9.1). The header stays hidden on the screen only.
- The menu of the site and the menu of the page (two navigations of Moodle without a name) are named « Site menu » and « Page menu » (RGAA 12.6).
- The strip at the top of the activities, the banner of the course and the bar of the edit mode of Épure are now in landmarks of their own, named (a navigation, regions).
- Grader of the assignments: the link of the assignment, the box « Notify student » and its help were targets of less than 24 px (WCAG 2.5.8).
- Dark mode: the words to drag of the questions « Drag and drop into text » and « onto image » (light text on their light colours), the gradebook setup, the state, the sections, the questions and the marks of the editing of a quiz, the graded and dubious attempts and the first column of its reports, the summary of a review: in the colours of the mode (WCAG 1.4.3).

What the theme cannot fix is listed in the documentation (« Pré-audit d'accessibilité », limits of Moodle), to mention in the accessibility statement; the defects of Moodle are reported to it. The limits: the activity chooser (menu items holding a link and buttons), the drag and drop onto an image or with markers (unusable without sight), the grader report (a large table), the editor TinyMCE and the H5P contents (their own components), the timed quizzes (WCAG 2.2.1: the extra time of a user is given by an override).

Visual regression: `tests/behat/visual.feature` compares 16 pages (light, dark, phone; a visitor, a learner, a teacher) with their reference images, pixel by pixel, on one job of the continuous integration (Moodle 4.5, PHP 8.3, PostgreSQL), where the fonts and the browser are the same from a run to another. The animations, the caret, the dates and the year of the footer are left out. A page without its reference, or that differs, is saved in the artifact « visual » of the job, with its differences in red. A change of the styles that changes a page by mistake now fails the tests: the ground to remove the `!important` of the theme one by one.

- Behat: the paths of the pre-audit can name the instance of an activity, a user, a discussion and the last attempt at a quiz.

## 1.16.0 — the guide « Accessibility of the course » checks the colours and the languages, in the texts and the documents, exports its report and describes the images

- Colours: a text whose colour does not stand out enough from its background (WCAG 1.4.3, RGAA 3.2) is a point to fix, in the guide and in the checker of the editor, with the same rules: the colours of the text and of the background written in the editor (style, `<font color>`, `bgcolor`), in #hex, rgb() or by name, around them the dark text of the theme on white; 4.5:1, 3:1 for a large text (titles 1 to 3, 24 px, 18.66 px in bold). A transparent colour or a variable is not judged. Counted once by element that colours the text.
- Languages: a passage in another language than the course, without its language marked (WCAG 3.1.2, RGAA 8.7), is a point to confirm, with its first words and how to mark its language. Guessed from the commonest words of French, English, Spanish, German, Italian and Portuguese, for passages of 12 words and more told for sure; the language of the course (forced in its settings) else of the site.
- In the documents given in the course too (Word, PowerPoint, LibreOffice Writer): a passage whose text colour does not stand out enough from its background is a mistake (Word: the colour, the highlight and the shading written on the text, the colour « Automatic » adapting to its background as Word shows it; PowerPoint: a text and its shape or slide, both coloured on the slide, those of a template left to the person; Writer: the colours of the automatic styles); the passages in another language than the one marked on them (Word and PowerPoint: the language of the text, else of the document; Writer: of the paragraph, else of the document) are a point to confirm, by the content of the file. Not in the PDF files, whose colours and languages cannot be read for sure.
- Export: the report of the course in the formats of Moodle (CSV, Excel, ODS, PDF, HTML, JSON), a row by part of the course: section, part, type, state, what to fix, where, what to confirm, what is confirmed (by whom and when). For the file of an audit or of a quality approach.
- Images described from the guide: under each part with images without a text alternative, a field for each image (with a preview) and a box « decorative ». Saved with the confirmations, the text alternative is written into the image itself and nothing else of its text changes; for the descriptions of the activities, the contents of the pages, the chapters of the books and the summaries of the course and of its sections, written in HTML, for a teacher who can change them. An image whose text changed meanwhile is left alone. The other texts keep their link to change them.
- PHPUnit tests: the contrast (colours, nested elements, large titles, transparent colours), the languages (marked, short, unknown), the colours and languages of a document of Word, a presentation and a text of LibreOffice, a document given in a course, the images described (in place, the rest of the text unchanged; a text changed meanwhile, an empty description, a learner: nothing written).

## 1.15.2 — a course page that scrolls with its styles turned off

- With the styles turned off, as an auditor does with an extension such as « Assistant RGAA » (RGAA, criteria of theme 10), the page of a course could no longer be scrolled past a screen or two, with the wheel or the keyboard. Moodle's course index brings the current activity into view in its drawer as the page scrolls (`scrollIntoView`); without styles the drawer does not scroll on its own, so the browser scrolled the whole page back to the index at each step. Boost does the same: it comes from Moodle. Épure now lets the index bring an activity into view only when a container of its own scrolls (`theme_epure/courseindex_scroll`); with the styles, the index follows the page in its drawer as before.

## 1.15.1 — security review

An external security review found no critical nor major flaw; its minor points:

- Page of verification of « My summary » (open without logging in): an address that tries 20 codes not found within ten minutes is stopped (HTTP 429) until they are forgotten. The codes (about 59 bits of chance) were already out of reach of a guess; this keeps a robot from trying them in a loop.
- The HTML of the courses read by the accessibility guide is parsed without network access (`LIBXML_NONET`), as the documents already were.
- The footer text written by an administrator or an IOMAD company manager (Markdown) was already cleaned by Moodle (`format_text()` passes it through HTML Purifier): a PHPUnit test now proves it (script, `onerror`, `javascript:` removed).
- Documented in the code: the service worker covers the whole site on purpose and only answers the navigations whose network fails; the stylesheet of the H5P contents, cached for a year, depends only on a colour #RRGGBB.
- The caches of Épure have their names in the administration of the caches.
- `SECURITY.md`: how to report a vulnerability privately.

## 1.15.0 — the guide « Accessibility of the course » sees at once what changes in every activity

- The guide kept what it read of a course for an hour, unless an activity was changed in its settings or a few modules of Moodle changed their content (books, lessons, glossaries, databases): a change in the content of another module, or of a module of another plugin, was seen up to an hour later. It now forgets the course as soon as any activity creates, changes or deletes something: one observer of all the events (`*`) of Moodle, which keeps those of a module (`mod_*`) that write (create, update, delete) in a course, for every module of Moodle or of another plugin, without knowing its events. The observers of the events of the books, lessons, glossaries and databases are replaced by it.
- The cost: two comparisons for each event of the site, and a deletion in the cache when an activity writes; the next view of the guide reads the course again.
- PHPUnit test: a view of a page keeps what the guide read, a change of a template of a database forgets it.

## 1.14.0 — Learning map, Lightbox Gallery and Mindmap in the guide « Accessibility of the course »

The three modules of other plugins most installed that the guide did not judge yet, read from their code (Learning map 0.9, Lightbox Gallery 5.1, Mindmap 2024): 47 modules of other plugins known now.

- Learning map: the background image of the map without a description (« Title and description » of the map, read by the screen readers) is an image without a text alternative, with the link to the settings of the map. The places are named by their activities, by the plugin itself.
- Lightbox Gallery: each image without a caption is an image without a text alternative: the plugin names its link by the caption, else by the name of the file. The captions of the older versions (keyed by the hash of the path of the file) count too.
- Mindmap: the map is drawn in a canvas, which the screen readers cannot read: a point to confirm, that its content is also given as text (in the description, for example). The setting of the guide lists it with the modules whose content Épure cannot judge.
- PHPUnit test: the background of a learning map with and without its description, the images of a gallery with a caption (by name and by the hash of their path), with a tag only, without anything.

## 1.13.0 — fewer overrides of the renderer (first step)

- The links of the footer (help of the keyboard shortcuts, accessibility statement without the footer of Épure) come from the hook `before_standard_footer_html_generation`: the override of `standard_footer_html()` is gone.
- The top of the page (filters of the icons of the activities, header of the printed pages) comes from the hook `before_standard_top_of_body_html_generation`, and the fix of the page of the messages for the screen readers from `before_footer_html_generation`. `standard_top_of_body_html()` and `standard_end_of_body_html()` keep only the message « Moodle is working… » of the pages that install or upgrade Moodle, where the hooks of the plugins are not all read.
- Each hook acts on the pages of Épure only; a PHPUnit test checks it on a page of Épure and on a page of Boost.
- Kept, as they must be: `standard_head_html()` (the styles of the IOMAD company and the logos must come after the stylesheet of the theme, and the hook of the head comes before it), `navbar_plugin_output()` (the quick search and the button « Aa » first in the header), and the overrides that change the HTML of Moodle (header of the course, blocks, navigation between the activities, logos, errors, boxes, notifications).

## 1.12.0 — micro-interactions harmonised

- The micro-interactions of Épure (hover, focus, opening of the cards, the fields, the chips, the quiz, the footer, the « busy » signal) take one duration and one curve everywhere, those of the buttons of Bootstrap: two tokens, `--epure-motion` (.15s) and `--epure-ease` (ease-in-out), where twelve durations and curves were written apart (.15s to .2s, ease, ease-in-out, ease-out). The cards that rise under the pointer rise by the same height everywhere (`--epure-lift`).
- Reduced motion: the same rules whether it is asked in the panel « Aa » or by the system (WCAG 2.3.3). The animations of Moodle and Bootstrap stop too when the system asks it (only their transitions did), and the cards no longer rise.

## 1.11.0 — « My summary » under the control of the learner, and the quick search for large platforms

- « My summary »: before downloading the PDF, the page lists what its recipient will see on the page of verification (name, courses, progress, activities with their dates, grades, certificates), and the learner chooses how long the document can be verified: 3 months, 1 year (by default) or without limit. The validity is printed on the PDF and shown on the page of verification.
- « My summary »: the documents issued are listed with their code, date, validity and state. The learner revokes a document (its content is erased, the page of verification says only that it was issued and revoked) or deletes it (its code no longer exists), after a confirmation. A scheduled task erases each night the content of the documents expired, which the page of verification no longer shows. The privacy API exports their validity and revocation.
- « My summary »: the download of the PDF failed with an error (the library of files of Moodle was not loaded); fixed.
- Quick search: the courses and activities that match best come first (the name itself, then a name starting with the query, then a name whose words start with it), and the activities are searched in the 30 courses the user opened last, not the first 30. When more results are left, a link opens a new page of all the results in the courses of the user (`/theme/epure/search.php`), which reads all their courses, up to the 100 best of each kind.
- PHPUnit tests: the validity, the expiry and the task, the revocation and deletion (never of another learner's document), the ranking of the quick search, a learner in 35 courses.

## 1.10.0 — the guide « Accessibility of the course » reads the modules of other plugins most installed

- Épure knows the 44 activity modules of other plugins most installed (the directory of Moodle, by installs: the first 48, without BigBlueButton, in Moodle since 4.0, Learning map, Lightbox Gallery and Mindmap, whose maps and images Épure cannot judge from their tables). It reads them from their tables as they are published (db/install.xml), without their code; a table or a field missing in the version installed gives no text.
- Their content read: the questions, introduction and thank you page of Questionnaire; the segments of an accordion, the tiles of a grid, the captions of a carousel and the images without a text alternative of an image board of Unilabel; the pages of Content Pages; the interactions written in the editor and the end screen of Interactive Video; the options of Booking; the booking instructions of Scheduler; the prompts of Diary; the sessions of Face-to-face; the texts above and below the game of Game; the entry and exit pages of HotPot; the questions of Realtime Quiz; the description of the video of Video Time.
- Their description and their files hold all the teacher writes, the rest being the contributions of the learners, a certificate, a register or a notification: Attendance, Custom certificate, Course certificate, Simple Certificate, Beautiful Certificate, Checklist, Group choice, Subcourse, Journal, Board, Reengagement, PDF Annotation, PDF Protect, Student folder, Virtual Programming Lab, Offline Quiz, Attendance Register, Pulse, Organizer, Media collection, Open Forum, StudentQuiz, Dialogue, Sticky Notes, 360° feedback, and H5P (mod_hvp), which checks its contents itself. No point to confirm for them any more.
- Their content comes from elsewhere, a point to confirm as for SCORM: Zoom, Jitsi, MS Teams, GeoGebra, Super Video, Video Time, Interactive Video, HotPot, Turnitin.
- A plugin that gives its content through `mod_{name}_epure_accessibility_texts()` is read that way, even if Épure knows it. The setting of the guide lists the modules read, those whose content comes from elsewhere and those not read.
- PHPUnit test: the tables of Unilabel and Questionnaire made for the test, an image without a text alternative found, a deleted question not read, a table missing without an error.

## 1.9.0 — the guide « Accessibility of the course » covers every module of Moodle and finds the modules of other plugins

- Every module of activity and resource of Moodle is covered, in each version (the list of Moodle itself, `core_plugin_manager::standard_plugins_list('mod')`). Each activity has its description and its files read, as before. Beyond them, the content the teachers write is now read in the workshops (instructions for the submission and for the assessment, conclusion), the glossaries (the entries of the teachers, not those of the learners), the feedbacks (their texts and media) and the databases (their templates), each mistake with its place and the link to change it. The contributions of the learners (posts, entries, records, submissions) are never read: they are not the course.
- The SCORM and IMS packages and the external tools (LTI) get a point to confirm: their content comes from elsewhere, Épure reads only their description and their files.
- The modules of other plugins: a module can give its content to the guide with a function of its lib.php, `mod_{name}_epure_accessibility_texts(cm_info $cm): array` (documentation for developers in docs/Accessibilité.md). A module that does not gets a point to confirm on each of its activities, and the setting « Accessibility of the course » lists the modules of other plugins installed, those whose content is read and those whose only description and files are.
- The contents read move to a class of their own, `theme_epure\content_sources`: where each module keeps the texts of its teachers, how the guide reads it.
- The guide forgets what it read of a course when an entry of a glossary or a template of a database changes.
- PHPUnit tests: the coverage of every module of Moodle, the modules of other plugins found, the texts of a workshop, a glossary (an entry of a teacher, not that of a learner), a feedback and a database, the point to confirm of a SCORM package.

## 1.8.0 — consolidation: IOMAD 5.0 tested, the header of the custom SCSS checked partly when it must, the Markdown read

- IOMAD 5.0 joins the continuous integration (PHPUnit, Behat with axe-core), between 4.5 and 5.1; the documentation of the versions says 4.5, 5.0, 5.1 and 5.2.
- Custom SCSS of the header: a background the theme cannot know for sure is no longer given a contrast. A transparent colour (`rgba()` or `#rrggbbaa` below 1, `transparent`), a variable or a function of colour (`var()`, `$variable`, `hsl()`, `color-mix()`…) or a rule nested in that of the header give a « partial check »: the field of the SCSS says why and asks to check the header by eye, in light and dark mode. The opaque colours read still adapt its text.
- Guide « Accessibility of the course »: the texts in Markdown are read once made HTML, as Moodle shows them (titles, links, images, tables); an image written `![](image.png)`, whose empty description Markdown cannot mean as decorative, is an image without a text alternative. The plain texts are not read. Before, a comparison of the format with the constants of Moodle, which are strings, never matched: the plain texts and the Markdown were read as they are, as if HTML.
- A long text or document without any title (from 400 words) is said to be advice, not a requirement of the WCAG.
- PHPUnit tests: a transparent colour, a variable, a nested rule, an opaque `rgb()` with a slash; a page in Markdown and a page in plain text.

## 1.7.0 — the header in a gradient, and the header painted by the custom SCSS read by the theme

- Header colour (Identity tab, and the appearance of each IOMAD company): a third choice, « Gradient from the brand colour to the accent colour ». The text and the icons take white or the dark ink, the one that reads on both ends of the gradient, and the ends are moved as little as needed for it to reach 4.5:1 (darker under white, lighter under the dark ink). The gradient stays in dark mode, like the brand-coloured header; the Moodle app shows the brand colour. No new setting.
- Custom SCSS (Advanced settings): a rule that gives the header a background of its own (`.navbar`, `.navbar.fixed-top`, a colour or a gradient written in `#hex` or `rgb()`) is read when the theme compiles its stylesheet. The text, the icons, the underline of the active item, the menu button and the focus of the header take white or the dark ink, the one that reads on the least favourable colour, under the same selector as the rule, so in the same modes. Before, a light gradient over a header in dark mode left its light text at 1.5:1.
- The field « Raw SCSS » says what it found: the selector, the colours, the text chosen and the contrast it reaches, with a warning below 4.5:1 (« choose lighter or darker colours »).
- Under the colours of the Identity tab, the computed palette, to read only: for the light and the dark modes, the brand colour, its hover, the text on it, the links, the two tints, the accent and the text on it; for a coloured header, its background (or the two ends of its gradient) and its text. Each with a swatch, its role and its code, updated on saving.
- New custom property `--epure-header-end`, the other end of the header in a gradient (documentation of the CSS variables).
- Behat: the steps that change the colours or the logos of the site build the stylesheet at once, in their process. Built by the first page after them, it held the web server of the tests long enough for the JavaScript of the dashboard to time out, then for the server to stop answering: the first brand colour of the matrix of non-regression failed so, now and then, on every version of Moodle.
- PHPUnit tests: the rules found in a custom SCSS (a comment, an element inside the header, a background without a colour left out), the text chosen, the report and its warning, the gradient between two colours and its ends moved.

## 1.6.2 — the SCORM player no longer overflows onto the previous and next activities, the logo of the white drawer

- The drawer of the navigation on phones is white, but took the logo of the header: with a brand-coloured header, the version for the colour of the brand (often light), hardly visible. It shows the logo for a light background (that of the IOMAD company, else that of the theme).
- SCORM packages: Moodle gives the player the height of the screen (680 pixels at least) and the package 95 % of it. The buttons of the package under it, made larger by the theme, and on a phone the button of the table of contents above it, overflowed onto the cards « Previous » and « Next ». The player now grows with its content, and the package keeps a height of its own, that of the screen less the header (26rem at least). Checked on a phone and on a computer, with a package of two pages and its buttons under the content.
- PHPUnit test: the logo of the drawer with a brand-coloured header and with a light one.

## 1.6.1 — the previous and next sections on the page of a section

- The page of one section (the arrow beside the name of a section on the course page) ends with the previous and next sections, as cards like those of the activities, and after the last one « Back to the course ». Moodle shows none when the course index is there; on a phone, where the index is in a drawer, the section was a dead end. The hidden sections and the subsections are left out, as in the course index. A third card, « Next activity », leads straight to the first activity after the section, in whichever section it is (on the page of an activity, « Next » already crosses the sections).
- PHPUnit test: the sections before and after, a hidden section left out for a learner, the next activity two sections further, the last one back to the course.

## 1.6.0 — the accessibility statement on the model of the country of the site

- The accessibility statement follows the default country of the site (Site administration › Location › Location settings), without a new setting:
  - France, its overseas territories, or no country set: the French model as before (RGAA, law no. 2005-102, Défenseur des droits);
  - another country of the European Union or of the EEA (Belgium, Luxembourg, Norway…): the European model, compliance with the standard EN 301 549 (WCAG 2.1 level AA), directive (EU) 2016/2102, the remedy to the body in charge of monitoring in the country;
  - elsewhere (Switzerland, United Kingdom, Canada…): the WCAG 2.1 level AA, without a law nor remedies set by the theme (the contact can give them).
  The settings and the guided form say which model applies and where to change the country; the guided form explains the audit, the rate and the statuses of that model.
- The French statement says « compliant with the RGAA and the WCAG 2.1 level AA »; the guide « Accessibility of the course » and its setting refer to the WCAG 2.1 AA, taken up by the RGAA in France and the EN 301 549 in Europe. README, FAQ and documentation likewise.
- The statement no longer says that no audit was carried out when the platform is non compliant after an audit: the status gives the level of compliance, and « No audit has been carried out yet. » is said apart, only without an audit. The measure of the targets of 24 × 24 pixels names its criterion, 2.5.8 of the WCAG 2.2, beyond the WCAG 2.1 AA of the statement.
- The settings and the guided form recall that the country of the site does not tell on its own which law applies to the organisation, and, with IOMAD, that the statement covers the whole platform, all companies together.
- Documents read by the guide « Accessibility of the course », limits of resources: an archive of more than 10,000 entries is not read; the XML read in one document is 64 MB at most, all its parts together, each part read at most to its limit whatever size the archive declares; the compressed streams of a PDF are uncompressed to 20 MB at most, all together (a « zip bomb » of a few kilobytes no longer unfolds); the XML is parsed without the option of huge documents (LIBXML_PARSEHUGE).
- PHPUnit tests: the model of seven countries, the strings of each model, a string without a variant; a non compliant statement with and without an audit; an archive of too many entries, the budget of XML, a compressed stream of a PDF beyond the limit (for the language and for the structure); a file replaced by another of the same name, read again.

## 1.5.3 — dark mode: the buttons of the drawers in the colour of the brand, the edges of the fields at 3:1

- Dark mode: the buttons that open the drawers (course index, blocks), at the edges of the screen, take the colour of the brand, which the dark palette keeps at 3:1 at least on the surface, with their icon at 4.5:1 at least. In 1.5.2 they were dark grey, hard to find on the dark page.
- Dark mode: the edges of the fields (text, lists, search) and of the secondary buttons go from 2.26:1 to 3.98:1 on the surface, the 3:1 of the components (WCAG 1.4.11). Checked with a survey of the contrasts of 21 pages in dark mode (dashboard, course, activities, guide, forms, grades, participants, messages, calendar, administration): the texts and the icons reach their minimum everywhere.

## 1.5.2 — the content checker with the guide « Accessibility of the course »

- The content checker of the teachers (the line under the editors, the window before saving) comes with the guide « Accessibility of the course »: on where the guide is on (setting of the Accessibility tab, or the choice of the IOMAD company), off elsewhere. Not all organisations must meet the criteria of the RGAA. The description of the setting says so.
- Guide « Accessibility of the course », dark mode: the icons of the activities are lightened, as on the course page (they stayed dark grey on the dark surface).
- Dark mode: the buttons of the drawers (course index, blocks), at the edges of the screen, were light grey under a light icon (1.06:1). They take a raised dark surface with a border: 12:1.
- Behat: without the guide, the checker says nothing and the form saves at once.

## 1.5.1 — the edit mode on phones, from the banner of the course

- On a phone, the switch of the edit mode of the header can be pushed out of the screen by the buttons that plugins add there (Boost dark, Moodle Adminer). The banner of the course gives it too, to a teacher who can change the course, next to « Participants », « Grades » and « Settings »: « Turn editing on », then « Turn editing off ». Only on phones: on a wider screen, the switch of the header stays.
- On phones, the header keeps room for the user menu and the switch of the edit mode, whatever plugins add to it: the button of Boost dark (local_boost_dark) shows its icon only (its name stays for screen readers); the link of Moodle Adminer (local_adminer), a tool for a computer, stays in the administration of the site; the button of the messages leaves the header when the navigation at the bottom of the screen holds them, and the arrow of the user menu goes, from 768 pixels down (before, under 400 pixels only); the logo for phones narrows first when the header is full.
- PHPUnit test: the link of the edit mode, on then off.

## 1.5.0 — the documents read in the guide « Accessibility of the course », and a way back from the reminder

- The documents given in a course are read (RGAA 13.3), each with what it holds in the guide « Accessibility of the course » (« File « Instructions.docx »: images without a text alternative: 3 · no style of title · no title in the properties »), with a link to change where it is. Documents of Word (.docx, .docm), PowerPoint (.pptx, .pptm), Excel (.xlsx, .xlsm) and LibreOffice (.odt, .odp, .ods): the images and the charts without a text alternative (neither a description nor marked decorative), a long text without any style of title and the levels of titles skipped, the tables of data without a repeated header row, the slides without a title, the sheets left with their name by default (« Sheet1 », « Feuil1 »), the title in the properties. PDF files: without a language, made only of scanned images (without any font). Each message says how to fix it in Word, PowerPoint or LibreOffice. A document stays to confirm by a person for what a machine cannot see (the descriptions say what the images show, the order of reading, the contrasts); the old binary formats (.doc, .xls, .ppt) cannot be read and say so. The XML of a document is read without the network nor its entities; a file of more than 30 MB is not opened; what is found is kept by content of file (new cache documentcheck).
- Guide « Accessibility of the course »: an activity with nothing left no longer offers to change it, nor one whose mistakes each have the link of their place (a chapter, a page, a question, a file): its settings have nothing to change.
- Guide « Accessibility of the course »: the state of each part is coloured, red for the points to fix, orange for what is left to confirm, green for « Nothing left » (with its icon, contrasted in light and dark); the cause of each point to fix is in bold red, before how to fix it, and so are the mistakes of each place under « Where ». A button « Cancel » next to « Save the confirmations » goes back to the course without saving. In French, the places listed under « Where » no longer show « &nbsp; ».
- Reminder « Making my courses accessible »: a link back, to the guide of the course it was opened from, else to the dashboard (to the home page for a visitor). The point of the documents of an office suite is now found by Épure (★).
- PHPUnit tests: documents of Word, PowerPoint, Excel and LibreOffice made for the tests, with and without mistakes, PDF files, damaged and old files.

## 1.4.1 — the documents with macros in the guide « Accessibility of the course »

- The documents of Word, Excel and PowerPoint with macros (.docm, .xlsm, .pptm) and their templates, and the RTF files (text/rtf), were not taken for documents of an office suite: the guide said « Nothing left » instead of asking to confirm that they are accessible. Found on a course with an Excel file with macros. PHPUnit test of the types of documents.
- Course page in edit mode: the link « 62 points of accessibility » of an activity took the whole width of its line (in the column of the name of the activity); it is as wide as its text.

## 1.4.0 — accessibility as the content is written, the place of each mistake, images used as links and long texts without titles

- Under each editor of the forms (a chapter of a book, a page, the description of an activity…), a line tells as the content is written what makes it harder to use (« Accessibility: images used as links without a text alternative: 2 · long text without titles »), or that there is nothing to report, with a button « Show » that selects each element concerned in the editor TinyMCE, one after the other. The line is read again only when it changes, not at each key. With the plain text editor, the line without the button.
- Two new mistakes, in the check of the forms, the line under the editor and the guide « Accessibility of the course »: an image used as a link without a text alternative (often an image marked « decorative only » left in a link, as copied from Moodle Docs: a screen reader says « link » without where it leads; its image is no longer counted as an image too), and a long text (400 words) without any title. The links without text are named in the message of the links that say nothing.
- Guide « Accessibility of the course »: the mistakes of an activity of several texts are given where they are, chapter of a book, page of a lesson, question of a quiz, description or content, each with a link to change it. The question banks of Moodle 5 (never shown on the course page; their questions are read with the quizzes) are no longer listed. The bar « Save the confirmations » takes the whole width, and the page keeps its height free so that an element reached with the keyboard is never under it (WCAG 2.4.11).
- Reading mode of the activities: put aside in edit mode, as the side panels hold the tools to change the activity (the table of contents of a book, with its buttons to add a chapter); its button is hidden in edit mode.
- PHPUnit tests (images used as links, long texts, places of a book), Behat (the line under the editor).

## 1.3.0 — the help of the keyboard shortcuts, and the reference of the CSS custom properties `--epure-*`

- Help of the keyboard shortcuts: the key « ? » opens a window that lists the shortcuts of the page, by group: on every page (« ? », Ctrl + K for the quick search, Alt + A for the display preferences, Tab for the link « Skip to main content », Esc), in the quick search (the arrows, Enter, Ctrl + Enter) and in the text editor (Alt + F10 for its toolbar, Alt + 0 for its help). Only the shortcuts of what is on: without the quick search or the panel « Aa », theirs are not listed; a visitor has no editor. On a Mac, the keys show as ⌘ and ⌥. A native modal window (dialog), with its title focused at the opening and the focus given back at the closing; the shortcuts in tables (keys, action), one per group. axe-core.
- The key « ? » is a shortcut of one character (WCAG 2.1.4): it is ignored while typing in a field, a list or the editor, and when another window or menu is open; the window has a box to turn it off, kept in the preferences of the user (new preference theme_epure_shortcuts, declared to the privacy API) or in the browser for a visitor. The help still opens from the link « Keyboard shortcuts (?) » of the window « ? » of the footer, and from the button of the panel « Aa ».
- PHPUnit and Behat tests: the key, the window, turned off and kept from page to page.
- Documentation: the reference of the CSS custom properties `--epure-*` (palette of the brand and its pairs of contrast, surfaces, shapes, states, header), what makes them change (dark mode, IOMAD companies, display preferences) and how to use them in a custom SCSS, in docs/Variables-CSS.md (in French).

## 1.2.0 — the quick search for the visitors

- Quick search (Ctrl+K) for the visitors who are not logged in, and the guests, on a site open without logging in: the courses of the catalogue (with Moodle's course search, as the page of the search of the courses: never a hidden course), the categories they can see (with their parents), and the public pages: log in, create an account when new accounts are open, the courses, the accessibility statement once published. A public service of its own (theme_epure_quick_search_public, without session key, as the other public services of Moodle) answers only what a visitor sees; the service of the users with an account stays closed to them. Nothing for the visitors on a site where logging in is required ($CFG->forcelogin, on by default from Moodle 5.2 and with IOMAD). With IOMAD, the courses and the categories belong to companies and a visitor belongs to none: they search the public pages only. The field says « A course, a category, a page… ». A link of the menus of the page already found by the server is no longer listed twice. PHPUnit and Behat tests, axe-core.

## 1.1.0 — the guide « Accessibility of the course » for teachers, and the reminder « Making my courses accessible »

- Guide « Accessibility of the course » (theme/epure/courseaccessibility.php), for the teachers who can change a course: each part of the course is read. Found without a person, in the presentation of the course, the summaries of the sections and the texts of the activities (descriptions, pages, chapters of books, pages of lessons, questions of quizzes): the mistakes of the content checker (same rules, written again on the server), frames without a title, videos without a track of subtitles; the PDF files without structure (not tagged: the root of the tags looked for, also in the compressed streams of objects); the images of the H5P contents without a text alternative; the names of activities that say nothing (« Document 2 ») or that two activities share. To confirm by a teacher: the subtitles of the videos hosted elsewhere and of the video files (unless a file of subtitles is beside them), the transcript of the audios, the documents of an office suite, the PDF files that cannot be read, the extra time of the timed quizzes and of the assignments with a deadline (with a link to their user overrides), the instructions and the use of colours of the course. Only the files of the teachers are read, never those of the learners.
- The confirmations are shared by the teachers of the course, with who confirmed and when (new table theme_epure_a11ycheck); a file replaced is to confirm again; a teacher unchecks only what was shown confirmed, never what another confirmed meanwhile. Deleted with the activity, the course or the user; declared, exported and deleted with the privacy API.
- Where to find it: in the menu of the course (« More »); in edit mode, a line under the bar of the edit mode with the figures of the course and, beside each activity concerned, a link « 2 points of accessibility » to it in the guide (the course editor renders the activities again: the link comes back); in the window of the content checker, « See the accessibility of the whole course ». The learners see none of it.
- Printed, the guide is the report of the course, with its name and the date, without its buttons. The reminder « Making my courses accessible » (theme/epure/checklist.php, open without logging in) lists 16 points in six themes on one page to print, a star marking those the guide finds itself.
- A setting of the Accessibility tab turns the guide on, off by default: not all organisations must meet the criteria of the RGAA. An IOMAD company can choose otherwise.
- What is read of a course is kept in a cache (new cache courseaccessibility), forgotten when the course, an activity, a section, a chapter of a book, a page of a lesson or a question changes, within the hour otherwise; whether a PDF is tagged, by its content (new cache pdftagged).
- PHPUnit tests (the rules of the texts, the PDF plain and compressed, H5P, a whole course, the confirmations, the cache, the privacy API) and a Behat scenario with axe-core on the guide and the reminder.

## 1.0.2 — My summary as a PDF with a code of verification, quick search with the keyboard, tests of the e-mails and error pages, documentation in the repository

- « My summary » as a PDF with a code of verification: « Download the PDF » issues a document, the summary of that moment in the colours of the brand (of the IOMAD company of the learner), with a code of twelve letters and digits and a QR code. Each document is kept with what it showed (new table theme_epure_summary). The page of verification (theme/epure/verify.php, open without logging in, as the codes of Moodle's certificates) shows what the platform issued under a code, on which date; the case, spaces and hyphens of the code do not matter. The PDF is made with Moodle's PDF library (TCPDF), without any library added; it is not tagged for screen readers, so the page stays the accessible version and says so. The documents are declared, exported and deleted with the privacy API, and deleted with the user. PHPUnit and Behat tests, axe-core on the page of verification.
- Quick search (Ctrl+K) with the keyboard: the arrows moved two results at a time, and Enter could open the result twice. The script of Boost also moves through the options of every combobox of the page; the keys of the list are now handled by the quick search only. Tab stays in the window, from the field to the button Close and back, instead of leaving for the bar of the browser; the list of results is no longer a stop of Tab.
- Quick search with a screen reader: the first result is chosen for Enter without the screen readers moving to it at each letter typed (the pattern of the list with automatic selection of the ARIA practices); the arrows move them to the result chosen, marked as selected. « Searching… » is no longer read after each letter: the list is marked busy, then the number of results is read once. The message « no result » is out of the list of results, which holds only options. Behat scenario with the keyboard alone.
- With IOMAD, when config.php sets another string manager ($CFG->customstringmanager), the vocabulary of the companies is turned off: the theme settings now say so too (Identity tab), not only the page of the vocabulary.
- After each update of Moodle or of a language pack, what to do (apply the vocabulary again; with IOMAD, check config.php) is shown on the page of the vocabulary and in the Identity tab, and in the README (Upgrading).
- Tests: the e-mails in the colours of the brand (Moodle's template core/email_html, replaced) for a recipient in an IOMAD company (its colour, its escaped name, its footer), a company that turns the branding off or uses another theme, and from the command line (scheduled tasks); the error pages (card, title, Moodle's message, link back to the dashboard or the login page, page error/index.php, axe-core) in Behat.
- Documentation: the documentation in French (the former wiki) and the roadmap are now in this repository (docs/, ROADMAP.md), left out of the plugin archive; the README links to them instead of the former repository. Upgrade notes, version by version, in the README. The shortcut Alt + A is described for every system and keyboard layout; the languages of the vocabulary and their limits are documented.

## 1.0.1 — dark mode for the colours of the contents, the quiz navigation, C4L, the Tiles, Edwiser and Trail formats; focused links in the colours of the page; the company logo readable

- Colours written in the content itself (books, pages, labels, descriptions, forum posts…), often pasted from a word processor or a web page, in dark mode: chosen for a white page, black or dark text could not be read, and dark or vivid colours fell under 4.5:1. A colour of text takes the ink of the mode, a link the colour of the links; a passage on a background of its own keeps it, with the text of the light mode. Checked on a chapter of a book: no text under 4.5:1, in light and dark mode.
- Edwiser course formats (format_remuiformat) in dark mode: its cards, the activities of its general section, the sections of its list and its badges are painted white whatever the mode, with text colours of their own for a light background; the titles of the activities, light in dark mode, could not be read. They stay white, light islands where the palette of the theme goes back to its light values. Its labels without a card, its summary of the course and its link « Show more » take the colours of the mode. Checked on Moodle 4.5 with the card and list layouts, 4.1.22: no text under 4.5:1, in light and dark mode.
- Trail format (format_trail) in dark mode: the box of a section opened from the trail and the edit actions of its images were white whatever the mode, under the light text of the dark mode. They take the surface of the mode. Checked on Moodle 4.5 with Trail 5.0.0.0.
- Tiles format (format_tiles) in dark mode: the tiles, the sections in edit mode and the buttons of the format were painted white or light grey whatever the mode, under the light text of the dark mode. They take the surfaces of the dark mode. The headers of the sections in edit mode (Moodle's light tint of the primary colour, fixed at build time) take the tint of the brand of the mode. Checked on Moodle 5.0 with Tiles 5.0.0.23.
- Components for Learning (tiny_c4l) in dark mode: the boxes (key concept, tip, reminder, attention, example, reading context, expected feedback, card, learning outcomes, concept review, further reading, do and don't) keep their light colours whatever the mode, and their text, light in dark mode, could not be read. In dark mode they keep their colours, with the text and the links of the light mode.
- Review of a quiz in dark mode: Moodle paints the buttons of the navigation light green, yellow and red whatever the mode, and the numbers, light in dark mode, could not be read. The buttons right, partly right and wrong (or not answered) are now in the colours of the states, in light and dark mode. The icon of the state, cut by Moodle in a band at the top of the button, is shown whole in its corner.
- IOMAD: in the brand-coloured header, the logo of the company in the company switcher, made by IOMAD from its main logo for a white background, was dull or unreadable on the colour of the header. It is shown on a white backing, as on the login page (IOMAD 4.5 to 5.2).
- A focused link (also after a click) was tinted by Moodle with the colour of the site, lightened at build time: with an IOMAD company in another colour, a line of the colour of the site showed above the link, for example a turquoise line above the section chosen in the list of a long form. Focused links are now tinted in the colours of the page, those of the company when it has its own, in light and dark mode. The rows of the list of a long form keep their look once clicked; the outline of the theme still shows the focus reached with the keyboard.

## 1.0.0 — stable

- First stable version, from its own repository (moodle-theme_epure), the plugin at its root, for the directory of the plugins of Moodle. The same theme as 0.56.5: Moodle 4.5 to 5.3 and IOMAD 4.5 to 5.2, PHP 8.1 to 8.4, PostgreSQL and MariaDB.
- The history of the theme comes with it; the roadmap, the wiki and the mock-ups stay in the repository moodle-theme-iomad.

## 0.56.5 (RC) — the user menu under the pointer

- User menu: under the pointer or focused, an item was in the colour of the brand on the fill of the brand, unreadable (since 0.56.3). It is now in the colour of the text on the brand, with its arrow, in light and dark mode. The links of the blocks of the dashboard keep the colour of the brand under the pointer, underlined.

## 0.56.4 (RC) — matrix of non-regression of the accessibility

- Behat matrix of non-regression of the accessibility functions together: brand colours light, dark and of mid tones; all the display preferences on; the elements focused with the keyboard never under a fixed bar, on a computer and a phone; the panel « Aa » with Alt + A and Escape, the focus given back; the display preferences from page to page; a timed quiz; the colours of the IOMAD companies, light, dark and of mid tones; the menus and the windows (user menu, quick search) with a name, closed with Escape, the focus given back. Each page in the four displays.
- Found by the matrix: with OpenDyslexic and the text spacing of WCAG 1.4.12, the frame of the content of a page could scroll down by a little, a scroll the keyboard could not reach (WCAG 2.1.1). The frames of the contents now scroll across only, and their long words wrap.
- Found by the matrix: with a light brand colour (yellow), the section to continue in the course index read at 4.18:1 on the grey of Moodle 5.x under the pointer or on the active section. It keeps the tint of the brand in every state (4.5:1 at least).
- Template of certificate: a very long name of course (155 characters) went past the frame on both sides. The texts now wrap inside the frame, the name of the course on two lines at most (18 pt), the date of issue a little lower. Checked on the PDF of a certificate issued by the activity Course certificate, with a long and a short name of course.
- The activity Course certificate (mod_coursecertificate) is installed on the jobs of the continuous integration whose version it supports (Moodle and IOMAD 4.5 to 5.2), from the fork of the maintainer; its page, for a learner and a teacher, with the template of Épure, in the four displays.
- Found by the matrix: on phones, with the text at 115 or 130 % in « Aa », the buttons of the header and the switch of the edit mode went past 390 and 320 pixels, the user menu or the switch off the screen (the page scrolled across on Moodle 5.2, the buttons were out of reach on the others). On phones, the header keeps the size of its buttons whatever the size of text chosen; the zoom of the browser still enlarges it.
- Content checker of the teachers, without false alerts: a decorative image (alt="", with or without role="presentation"), a table of layout (role="presentation" or "none"), headers on several rows, a short link clear in its sentence (« The programme is here. », WCAG 2.4.4, RGAA 6.1). Only a link alone in its block is reported. After « Save anyway », the next saving is checked again (a form refused for another field, then changed). Behat scenario.
- Roadmap: the pre-audit, Alt + A and the quick preferences done; the steps of the publication.

## 0.56.3 (RC) — My summary from the menu and the profile, one style for the links that stand on their own

- My summary, once enabled, is reached from the dashboard, the user menu (after the grades) and the reports of the profile of the user. Before, only from the overview of the learner on the dashboard: a user taking no course as a learner (managers of IOMAD, administrators) or with the overview turned off had no link to it.
- The links that stand on their own follow one rule, that of Épure: the colour of the brand and an arrow on the right, in a card when needed. The lists of links (administration, profile, preferences, IOMAD), the links of the blocks of the dashboard (« My courses », « Calendar », « My summary », what a list leaves out), the user menu (the link to the languages has the same arrow), the activities of the course page, the previous and next activities and the courses of My summary. Links inside text stay underlined.
- The icons of the previous and next activities take the colour of the activities, the brand or Moodle's (the H5P logo kept its own blue).
- Behat pre-audit: axe is loaded and waited for before each check (on the first page after the caches are purged, the web server of the tests served it late).

## 0.56.2 (RC) — pre-audit of accessibility of the current version, on every version

- Pre-audit (replaces that of the 0.21): the same 40 pages of a visitor, a learner, a teacher and an administrator, each in four displays (light and dark at 1300 px, light at 390 and 320 px), with axe (WCAG 2.2 A and AA) and no scroll across on phones: 160 checks on every job of the CI, Moodle 4.5 to 5.3 with PHP 8.1 to 8.4, PostgreSQL and MariaDB; on IOMAD 4.5, 5.1 and 5.2, those and 24 pages of IOMAD in addition (416 checks). Behat and the plugin Certificate now run on every job. Report in the wiki (Pré-audit d'accessibilité).
- Dark mode: overdue assignments, passed and failed grades, dates of the activities and days of the calendar, « Collapse all », « Log in » of the visitors, the fields of the login page (Moodle 5.2 and 5.3), the design system of Moodle 5.3 (navigation pills, edit switch), the overview of completion of IOMAD.
- Course index: the page being read in the fill of the brand with its readable text; hidden and locked activities readable on hover; the tree of the subsections corrected on Moodle 5.0 (script theme_epure/courseindex_tree, as Moodle 5.1).
- Phones (390 and 320 px): nothing past the edge of the screen: rows, lists of choices, text fields, buttons, fieldsets, the bar of actions of Moodle 5.3, long words, the header at 320 px (the messages stay in the bottom bar), the figures of My summary; the tables of the submissions, of the emoticons and of IOMAD scroll in their own frame; the days of the weekend as boxes with their day.
- Setting of the emoticons: each of its 155 fields named. Autocomplete fields: the invalid attribute list removed, so their role combobox is allowed. Examples of the help of the settings wrap.
- Targets of 24 px: boxes of the settings of the administration, category names of the course management, action buttons in the rows of tables (companies of IOMAD), « Download submissions in folders », reset of the tables. Links of the notice boxes underlined.
- Script theme_epure/aria_repair: aria-hidden="1" becomes "true", aria-controls keeps the elements that exist, the department list of IOMAD gets its name.
- Aa panel: Alt + A no longer taken while typing in a field (Option + A writes « å » on a Mac); the preferences saved one request at a time, the last choice kept.
- Roadmap: « Consolidation before the 1.0 ».

## 0.56.1 (RC) — text on the brand colour at 4.5:1, logo of the certificate template

- Contrast: the text on the brand colour (buttons, header, badges, application) reads at 4.5:1 at least, as normal text (WCAG 1.4.3), on the colour and on its hover, in light and dark mode, whatever the brand colour. Before, white or the dark ink only had to reach 3:1: on some mid tones (as #2D78E1 or #E13C2D) the text was at 4.3:1, and on the hover of many colours below 4.5:1. When neither reaches 4.5:1, the brand colour of the fills is moved as little as needed (on 258 of 5832 colours measured in light mode, by 31 of 255 at most on a channel); the hover goes the other way when it would lose contrast. The tests sweep the colours and fail below 4.5:1 (reported by an external audit of the 0.56).
- Certificate template: the logo of the site fits a box of 60 × 24 mm above the title, whatever its shape; a square logo no longer covers the title. Checked on the PDF of a certificate issued to a learner.
- The page of the certificate template no longer shows a notice of debugging with Moodle 4.5 and later (button), and its button no longer sits beside the preview.
- From 1200 pixels, at the end of the page, the links of the footer stop above the help button « ? », which covered one of them (WCAG 2.4.11).
- Checked with the plugin Certificate installed: the template made from the administration page and the PDF of a certificate issued to a learner. The name of the course comes from the activity Course certificate (mod_coursecertificate), as in the demo template of the plugin.

## 0.56.0 (RC) — certificate template in the colours of the brand

- Certificate template (roadmap 0.55): for the plugin Certificate (tool_certificate), a page of the administration (Appearance › Themes › « Certificate template in the colours of the brand ») creates, on a click, a template: a landscape A4 page with the frame in the colour of the brand (the one drawn for the IOMAD companies), the logo of the site, the title in the colour of the brand, the name of the learner, the name of the course, the date of issue, the QR code to check it and the name of the site. The template is then the administrator's, like any other: edited, duplicated, used in the courses with the Course certificate activity, kept if the site leaves the theme. Each click makes a new one. Without the plugin, the page says how to install it.
- The option « frame of the certificates in the colour of the brand » of the IOMAD companies is kept.
- CI: the plugin Certificate is installed on Moodle 4.5 and 5.3, to test the template.
- No new setting.

## 0.55.0 (RC) — accessibility statement step by step, shorter lines, nothing over the content

- Accessibility statement, step by step (roadmap 0.54): a guided form in five steps (who publishes it, the audit, the compliance status, the contents not accessible, the contact), with what the RGAA asks for at each step. It fills the same settings as the Accessibility tab. The status step recalls the rate of the audit and the rule of the RGAA; the theme does not compute the status. Previous step and « Save and continue » keep what was typed; the steps are links to come back to any of them.
- The statement: a button « Print the statement » (also to save it as PDF), and for the administrators a button « Fill in the statement ».
- Display preferences (button « Aa »): a new switch « Shorter lines », saved in the profile like the others: the long texts of the courses (pages, books, lessons, descriptions and instructions of the activities, summaries of the sections, posts of the forums) at 70 characters per line at most. Measured on a page of text: at most 65 characters per line at a zoom of 100 %, 200 % and 400 %, with the text at 100 % or 130 %, and never a scroll across. The administrator can set it by default for all, as the other preferences (Accessibility tab). The accessibility statement lists it among the measures of the theme.
- Nothing fixed over the content (WCAG 1.4.10, 2.4.11 and 2.4.12), on phones, tablets and with a zoom of 200 %:
  - below 1200 pixels, the help button « ? » no longer floats over the text: its contents (help of the page, support, login, data retention) show at the end of the page, as Moodle does on the smallest screens;
  - below 992 pixels, the buttons of the drawers (index of the course, blocks) go at the top of the content, in its flow, instead of at the edges of the screen over the text;
  - an element reached with the keyboard is never hidden, even in part, under the bars fixed at the top and at the bottom of the screen (header, navigation of the phones, « Continue » of the course page, buttons to save of the long forms), the text editor included: the page scrolls it into the clear (script theme_epure/focus_clear);
  - from 1200 pixels, on a long form, the help button goes above the bar of the buttons to save.
  Checked with the keyboard on an activity, a course, the dashboard and the settings of a course, at 390, 720, 1000 and 1440 pixels.
- No new setting of the site besides the default of this preference.

## 0.54.0 (RC) — My summary

- My summary (roadmap 0.53): a page each learner prints or saves as PDF, from the « Completed » part of their dashboard: the courses they take with their progress, the date of completion, their grade (when the course shows the grades to the learners, and the grade is not hidden from them) and the activities completed with their date, then their certificates (Certificate, Custom certificate, IOMAD). Their own data only. On paper, the header in the colours of the brand and no button; a note says that the summary shows what the platform recorded, and does not prove on its own attendance nor the achievement of the objectives.
- A setting « My summary » (Courses tab), off by default.

## 0.53.0 (RC) — adding a block, summary of the course

- Edit mode: the place to add a block (dashboard, block drawer of the course and of the other pages) becomes a dashed card in the colour of the brand, with « Add a block » and a sentence of what can be added (« Timeline, calendar, badges and more »); the whole card can be clicked.
- The window « Add a block »: a search at the top, which stays in view while the list scrolls and keeps the blocks whose name holds the words typed (without minding the accents nor the capitals); each block as the row of a menu, as on the preferences, with its icon and « Add ». The links that add the blocks, and the form of those that ask for settings first, stay Moodle's. In light and dark mode, on Moodle 4.5 to 5.3, IOMAD blocks included.
- Course page, for a teacher: what the course holds under its title, « 5 sections · 26 activities » (the sections of the page, the activities and resources that open a page of their own, hidden ones included; not the text and media areas). The count of the activities reads as the one of the presentation of the course in the catalogue.
- Roadmap: 0.56 (adding a block) and 0.57 (summary of the course) published in 0.53.0.

## 0.52.2 (RC) — several deadlines at once

- Dashboard of a learner, activity to continue: with no activity due in the next two days, an activity overdue now comes before the one started (the most recently overdue, the likeliest still to be accepted). The same on the banner and the page of the course.
- Dashboard, « In progress »: the courses with an activity overdue come first, then those due soon, so that a course with a deadline is never left out of the list by the others.
- Dashboard: the lists that leave items out say how many (« 2 more overdue », « 3 more this week » with a link to the calendar, « 2 more courses in progress » with a link to My courses), rather than looking complete.

## 0.52.1 (RC)

- Edit mode: the banner no longer says that every change is saved as you go. Moves, hiding and renaming are saved at once by Moodle; adding an activity and its settings are saved with their form.
- Vocabulary in French: a participle after « peut être », « doivent être »… agrees with the new word too (« Des formations peuvent être ouvertes », not « ouverts »). The vocabulary is applied again on upgrade.

## 0.52.0 (RC) — long forms, lists of links

The theme moves from beta to release candidate (MATURITY_RC).

- Long settings forms (settings of a course, of an activity, of a section, the forms of IOMAD's dashboard: company, user, course, licence, department…): the sections as cards, the fields before the first section in a card of their own, as on the preferences; the buttons to save stay at the bottom of the screen while the form goes on, above the navigation bar of the phones.
- On wide screens, a list of the sections beside the form, as the rows of a menu in a card: a click opens the section and shows it, the section being read is marked, and a section with an error gets a red dot (and the word « Error » for the screen readers). The fields, their order and the saving stay Moodle's.
- Lists of links presented everywhere as on the preferences and the profile (rows of a menu, a line between them, an arrow on the right, the colour of the text): common tasks and tabs of the site administration, pages of a category of the administration (as a card), administration of a course (its parts as cards, as the site administration), reports of a course, and the IOMAD dashboard (its groups Create, Configure, Manage… as cards of rows, with their icons). A part of a tab without pages of its own no longer shows as an empty card; the cards of the tabs go on two columns, then one, on narrower screens.
- Text editor in dark mode: the link of its status bar takes the colour of the links of the light palette, readable on its white.

## 0.51.1 (beta) — security

An audit of the security of the theme (entry points, output, access to the data, IOMAD companies). Updating is recommended, in particular with IOMAD.

- Vocabulary of an IOMAD company (high): the words typed by a company manager went unchanged into the strings of Moodle, which are trusted HTML, also in attributes; a word with quotes could inject script into the pages of the users of the company, and of a site administrator working on it. The words now keep letters, digits, spaces, apostrophes, hyphens and dots only, 40 characters at most, when saved and when read (a word saved before is cleaned too).
- Files of an IOMAD company (medium): the logo and the fonts are kept and served only with the extensions of their area (svg, png, webp, jpg; woff2, woff). An HTML page uploaded there by a company manager (the types of the file picker are not checked by the server) would have opened from the site itself.
- Key figures of the IOMAD dashboard (medium): shown only to the managers of the company and to whoever sees all the companies, no longer to its learners, its department managers or the users of other companies (IOMAD's dashboard opens to every user).
- Hidden courses (medium): no longer shown to the learners enrolled in them in My courses and on the dashboard, as in Moodle's own « My courses »; those who can see hidden courses still do.
- IOMAD dashboard (low): its company selector changes the theme of the page only for a company the user may choose.
- Quick search (low): an administration page is offered only to whoever may open it.
- The cache of the learner's week is forgotten when their progress changes.
- Separate groups: a teacher who cannot see all the groups gets the figures of their own groups only (participants, active this week, submissions and quiz answers to grade), on the course page and in My courses.
- Catalogue with IOMAD: the courses are counted and paged once IOMAD kept those of the company of the user (it filtered them after taking the page): the number of courses, of each category, and the pages hold the courses of the company only.

## 0.51.0 (beta)

- Site administration in cards. On its home, « Common tasks »: a card for Users, Courses, Appearance, Plugins, Reports and Server and, with IOMAD, for IOMAD, each with its common tasks (browse the users, add a course, the settings of Épure, the logs, the scheduled tasks…); the title of a card leads to the whole part. Under them, every tab of Moodle's administration (General, Users, Courses, Grades, Plugins, Appearance, Server, Reports, Development) shows its parts as cards in columns rather than rows separated by lines. Nothing is removed: the tabs and all their links stay. A task whose page does not exist in the version of Moodle, or that the user cannot open, is left out. On phones, the search of the administration goes under the title instead of cutting it. No setting.
- Roadmap: 0.52 (recent searches) dropped; the administration in cards becomes 0.51, « My summary » 0.53.

## 0.50.0 (beta)

- Getting started by role: three short guided tours, each opening with a welcome message and ending with how to take it again. The learner's on the dashboard (pick up where you left off, this week, quick search, display, profile); the teacher's on the course page (the course in figures, edit mode, managing the course); the manager's on the dashboard (site administration, IOMAD dashboard, quick search, account). They are user tours of Moodle, created once with the theme: the administrators can edit, disable or delete them (Site administration › Appearance › User tours); they go with the theme when it is uninstalled. They show only with Épure (filter « Theme ») and to their audience, through a new filter « Épure audience » of the tours (learner, teacher, manager). Their texts are strings of the theme, in the language and with the vocabulary of the user. A step whose element is not on the page is skipped (on phones, the menus folded away). No setting.
- User tours: the steps without a target (welcome and end messages) in the middle of the screen; on phones, after scrolling, Moodle placed them out of sight.

## 0.49.0 (beta)

- Course page in edit mode (roadmap item 0.47): a bar under the header of the course says that the edit mode is on, with a button « Finish editing » that leaves it like the switch of the header. The buttons to add content and sections outlined in the colour of the brand, filled when pointed at; on touch screens, the « + » between the activities and between the sections always shown (Moodle shows them only when pointed at). The menus of the sections and the activities with a larger button and their actions easier to read, « Delete » apart and in red. « Bulk edit » a button rather than a link, larger boxes to tick and the bar of the bulk actions in the style of the theme. « Add section » and the restrictions of access readable (contrasts AA, also in dark mode). Moodle's course editor works as before. No setting.

## 0.48.0 (beta)

- File picker and file manager: the window with rounded corners; the repositories as a side menu, the open one marked like the current page of the menus (as chips above the files on phones, instead of filling the screen); the buttons of the toolbars square and quiet, the switch of the views as a segmented control; the files as tiles with rounded corners, their names in the colour of the text; the table of the details and the tree readable in dark mode (light rows and black icons of the types of files before); the area to drop files and the button « Choose file » in the style of the theme. The windows of the details of a file and of a new folder follow. Only the look changes: the file picker of Moodle works as before. No setting.
- Roadmap: 0.49 (course sheet, Qualiopi indicators 1 and 9) moves to a separate Qualiopi plugin.

## 0.46.0 (beta)

- Accessibility of the contents, for the teachers (whoever can manage the activities): when a form is saved, the contents of its editors are read for the common mistakes, images without a text alternative, tables without headers, links whose text does not say where they go (« click here »), levels of titles skipped. When some are found, a window lists them field by field, with « Fix », « Open the accessibility checker » (the one of the editor TinyMCE, in Moodle) and « Save anyway »: nothing is ever blocked. Without mistakes, the form is saved as before. No account nor registration needed (Brickfield is not used). No setting.

## 0.45.0 (beta)

- To grade (0.44): the figure « To grade » of the teachers, on the course page and in My courses, counts the quiz attempts with answers to grade by hand (essays…) besides the submissions of the assignments. With one activity to grade, it leads to its grading page (the grader of the assignment, the manual grading report of the quiz); with several, the course page lists them under its figures (« Activities to grade »), each with its count and leading to its grading page.
- Grading of the assignments (0.45): a button « Back to the course » at the top of the header, in place of the link of the course; a sober header (the learner in ink with their picture round, the assignment and its due date in grey), the arrows to the previous and next learners as round buttons, the states of the submission as chips in the colours of the states (submitted, not graded, late), the submission and the grade in a card on the colour of the page, a larger grade field, the actions in a bar at the bottom. Only the look changes: the grader of Moodle works as before. No setting.

## 0.43.0 (beta)

- Tables read as cards on phones: the participants of a course, the grades overview, the logs, the activity report (outline), the reports of the report builder (badges, custom reports…) and the users and completion reports of IOMAD. Each row a card, its first value as the title (the name of a participant, the name of a course), then each value with the name of its column; the empty values are not shown; the tables Moodle reloads in place (filters and pages of the participants) are shown as cards again. Nothing to scroll sideways any more. On larger screens, nothing changes. No setting.
- On phones, the bar of the types of report no longer goes beyond the page.

## 0.42.0 (beta)

- Simplified view of the learner, a new setting (Navigation tab), for the site and for each IOMAD company, off by default. For whoever manages no activities (in a course: there; elsewhere: in no course): the navigation of a course reduced to « Course », « Grades » and « Badges », the other pages under « More »; in an activity, its other pages under « More »; the user menu without calendar, private files and reports (the items added by the administrator stay); the drawer of the blocks closed when a page opens; the help button discreet until pointed at. Nothing is removed: every page keeps its address and stays reachable with the keyboard. The help of the setting warns the teachers that their learners no longer see everything.
- With Épure, whatever the view: « Badges » is in the navigation of a course only when the course has an active badge (Moodle shows it even empty), or for whoever can create badges there.

## 0.41.0 (beta)

- The own profile starts with a summary: the courses in progress and completed (and those taught), the badges and the certificates as figures, each a link to its page; the previous login; « Edit profile » as a button in sight, the whole width on phones (instead of a small button in the corner of a card). On every profile, the cards that matter come first (user details, achievements, courses, administration); the others (privacy, miscellaneous, reports, login activity) are grouped under « More information », folded, none removed.
- Lessons read as a text: the title of each page as a heading rather than a fold of a form; its content at a reading width of about 70 characters, which follows the size of the text chosen in the display preferences, with room between paragraphs, lists and titles, the titles of the content under that of the page; images and wide tables kept within the page; the score so far as a discreet line.
- Lighter fonts: IBM Plex Sans, Inter, Source Sans 3, Figtree and Lexend are now variable fonts, one file for all their weights instead of four, about half the weight. Lato, Atkinson Hyperlegible and OpenDyslexic, which have no variable version, are unchanged. No setting.
- 0.39 (notifications by priority) is left out: the dashboard already shows what the learner has to do.

## 0.38.0 (beta)

- Useful empty states: an icon, what is empty in a clear sentence, what will show there, and the next step. « My courses » without courses: « No courses yet », with « Browse the catalogue »; the dashboard of a learner who completed all their courses: « You have completed all your courses », with the catalogue. Moodle's blocks: Timeline with nothing to hand in (« No activities require action », the next deadlines will show here, « See the calendar ») or without courses in progress (« My courses »), Recently accessed items (« My courses »), Recently accessed and Starred courses (creating a course when the user can, else the catalogue). The empty list of the notifications under a bell. These sentences take the vocabulary.
- The vocabulary is applied again after each upgrade of Épure, so that its new strings take it too. No setting.

## 0.37.1 (beta)

- IOMAD: each company chooses its words for « course », « student » and « teacher » too, in the Vocabulary section of its form, besides « company » and « department ». By default, those of the platform (Épure: vocabulary); a word chosen by the company replaces that of the platform, already written in the strings, for its users only. No new setting.
- Upgrade and installation: the message « Moodle is working », while the page loads, is centred at the bottom of the screen, under the progress, instead of a corner where it covered the help button.

## 0.37.0 (beta)

- My achievements. On the dashboard of the learner, a card « My achievements » under « Completed »: the latest badges they earned as thumbnails with their name (public or not, they are seen by the learner only), « All my badges » or how many more, then their latest certificates (Certificate, Custom certificate, IOMAD certificates of the completions tracked) with their date; the button « My certificates » moves there. Hidden when there is nothing to show.
- On their own profile, the same gallery in a card « My achievements », in place of the list of their public badges of Moodle. The profile of another user is unchanged: their public badges only. No setting.
- Vocabulary: the strings of Épure take the words chosen too (« Search my programs »), except those that describe the vocabulary itself (« Courses are called »); applied again on upgrade where a vocabulary is used. IOMAD's « My courses » block takes the title of Moodle's « My courses », translated and in the words of the vocabulary, instead of its own string, which the language packs often leave in English; its button « Download my certificates » is translated.
- Visitors: « Log in » in the header was in the brand colour, unreadable on a header in the brand colour; it is now a button outlined in the colour of the text of the header.

## 0.36.0 (beta)

- My grades (user report of the gradebook). Above the table, the course total in a card: the grade in large, out of its range, its percentage with a bar, and how many items are graded; its values are read from the table, so that what the gradebook hides stays hidden. The comment of the teacher in a bubble marked with the brand. On phones, each grade as a card with its values named by their column (weight, grade, range, percentage, comment, contribution), the empty values left out, the grade kept (« - » until graded): no more table to scroll sideways. No setting.

## 0.35.0 (beta)

- Reviewing a quiz attempt. At the top, its result when the marks can be seen: the grade in large, « Passed » or « Not passed » when the quiz has a grade to pass, a bar, and how many questions are right, partly right, wrong and not answered; on a page with several questions, « To look at again » shows only the questions not right. The details of the attempt (status, dates, duration, marks) as tiles instead of a table.
- In each question reviewed, its state as a chip in the colour of the result (right, partly right, wrong), the feedback in the same colour, the general feedback set apart, and the right answer highlighted. No setting.

## 0.34.0 (beta)

- Taking a quiz calmly. On the summary of the attempt, a block « Before submitting » at the top of the page: the questions not answered and flagged (when the learner can go back to them), with the buttons « Return to attempt » and « Submit all and finish », as at the bottom of the page, so that a long quiz can be submitted without scrolling down. The confirmation of the submission comes up at the bottom of the screen, near the button, above the navigation bar of the phones (no animation when the device asks for less motion).
- Each question as a card: its number, state, mark and flag in a band at the top instead of the grey column on the left, the text a little larger, the choices (multiple choice, true/false) as rows easy to hit, chosen by a click anywhere on the row and in the brand colour once chosen; in the review, the right and wrong answers in the colours of the states.
- The panel of the questions explains its marks: answered, not answered, this page, flagged.
- The timer stays in sight while scrolling the questions, as a calm chip with figures that do not jump; its last seconds, which Moodle paints red, take the colour of a deadline coming. On the summary, it is in the middle, under the button to go back. No setting.

## 0.33.1 (beta)

- IOMAD, a user of several companies: « My courses » and the dashboard showed the courses of all their companies, whatever the company they were logged in, and a course of another company opened in the company of the session (its colours, its activity counted for it). By default, as IOMAD's « My courses », only the courses of the company the user is logged in are shown. New setting « All the companies in My courses (IOMAD) » (Courses tab), off by default: a learner sees all their courses, those of their other companies with the name of the company, and a course opens in its company, the one they were enrolled in it through, as if they had logged in there. Not for the managers and the administrators, who choose their company in the IOMAD dashboard.

## 0.33.0 (beta)

- « This week » on the dashboard of the learner, in place of « Coming up »: from today to the same day next week, in all the courses they take, grouped by day (Today, Tomorrow, then the name of the day). The deadlines of the activities, with their state (due soon, in progress, done or passed once finished) and the name the calendar gives them (« Report is due »); the sessions and other events of the calendar of the courses, of the groups of the learner and their own, with their time. Above, the activities overdue still to do, the most recent first, with their date. When nothing is planned: « Nothing planned this week », with the link to the calendar. No setting.
- Moodle 5.0: the label of the state « Locked » of an activity was missing (a string of Moodle that 5.0 does not have); the theme now has its own.

## 0.32.0 (beta)

- Detail of the progress of a course, under its bar in the banner of the course and on the dashboard: « 3 completed · 1 in progress · 1 overdue · 1 not passed ».
- On phones, the button « Continue » of the course stays at the bottom of the screen, above the navigation bar, with the name of the activity, once the banner is scrolled away; the end of the page and the help buttons go above it.
- A site administrator enrolled in a course as a learner now sees it as a learner (« My courses », dashboard, course page): Moodle gives the administrators every capability everywhere, which made them teachers of all their courses. The roles in the course decide; a course they are not enrolled in as a learner is still shown to them as to a teacher, unless they switched to the role of a learner there (« Switch role to… »).

## 0.31.0 (beta)

- A smarter « Continue », the same on the dashboard, the banner of the course and its page: an activity due in the next two days comes first (the closest deadline); else the activity started and not finished; else the one after the last activity completed, rather than the first one left behind; else the first one still to do. Under it, what is left: « 4 activities left · due tomorrow » (due today, tomorrow, in a few days, or on a date).
- Deadlines in several courses: the dashboard resumes the course whose activity to continue is due the soonest, in the next two days, rather than the last one visited; the other courses tell their deadline, due soon or late, beside their name in the list of the courses in progress.
- « Start » only for a course never opened, where nothing was done yet: a course visited, or with an activity started, completed or failed, says « Continue », even at 0 %. The block of the dashboard says « Next deadline » rather than « Pick up where you left off » when it brings up a course for its deadline rather than for the last visit.

## 0.30.0 (beta)

- Progress of the sections: in the title of each section on the course page, a bar beside « 2/4 »; in the course index, a thin bar under the name of each section, green once all is done.
- The activity to continue, the first one still to do in the order of the course page (the « Next » of the banner), is highlighted on the course page (« Continue here », tinted with a band of the brand colour) and in the course index; its section, and its subsection, say « You are here ». When the learner marks an activity as done on the page, the highlight moves to the next one. On phones, the progress and « You are here » go under the name of the section.

## 0.29.0 (beta)

- States of the activities for the learner, the same everywhere: Moodle told « To do » or « Done », and a failed test showed « To do ». Each activity now has one state, with its label, icon and colour: overdue, due soon (in the two days before its deadline), in progress (a condition met, not all), not passed, passed, done, to do, locked, optional. On the course page, the states Moodle does not tell show under the name of the activity, with the date when it matters (« Overdue · 13 October »); the course index shows the icon of each state, in its colour; the next activity of a course, on the dashboard, « My courses » and the banner of the course, carries its state when it is late, due soon, started or not passed. The deadline is the closing date of the activity (due date, closing of a quiz…), else the date its completion is expected. A completion marked on the course page changes the state at once. Colours AA in light and dark mode. No setting.
- Dark mode: the activities not available yet in the course index were in a grey below the AA contrast.

## 0.28.12 (beta)

- IOMAD, a company whose address is that of the whole site (for a link with another software, for example): IOMAD gave its theme to every page, for the users of all the companies, and an administrator who chose another company in the IOMAD dashboard got it back on the next page (« My courses »...). The users of the other companies, and an administrator working on another company, now get the theme of their company; the users of the company of the address keep its theme, and IOMAD keeps using the address as before (company of new accounts, links).

## 0.28.11 (beta)

- Brand colour setting: the two squares next to the colour gradient kept showing the previous colour when a colour of the logo was chosen, a point of the logo picked, or a code typed in the field (Moodle only updates them on a click in the gradient). They now follow the field.
- Colours of the logo, when the settings page is shown under another theme (an IOMAD company with a theme of its own, for example): the colours were missing next to their codes, and the logo was shown full size. The swatches and the logo now carry their own sizes.
- « My courses » and the dashboard: the courses were read without their revision, which keys the progress kept in the caches. Since Moodle 5.2.4 and 5.3.1, which keep the progress of a course for the request, a progress read before a new activity was added in the same request could be shown again; the revision is now read with the courses.

## 0.28.10 (beta)

- IOMAD companies with a colour of their own: a small frame in the colour of the site stayed around a tab once clicked (the focus ring of Bootstrap, written at build time). The focus rings of the tabs, fields, buttons, pagination and badges, and the outlines of the edit mode, now follow the colours of the page, those of the company when it has its own. On phones, the active tab no longer gets Moodle's blue ring.

## 0.28.9 (beta)

- Display preferences panel (« Aa ») on phones in landscape and other short screens: the header, the navigation bar at the bottom, the title and the reset button left almost no room for the choices, which could hardly be reached. On screens under 500 pixels high the panel now scrolls as a whole, above the navigation bar.

## 0.28.8 (beta)

- IOMAD on phones and small tablets: with several companies, the company menu of the header pushed the user menu (preferences, logout) and the edit mode switch out of the screen. The header has no room for it there: it is left out below 768 pixels, and the company is changed from the IOMAD dashboard, which has its own selector.
- Notifications of the header (bell), in the colours of the theme: the unread ones were on a light grey background also in dark mode, under light text that could not be read; they are now on the soft brand colour, in light and dark mode. Under the pointer, a light background instead of white text on the brand colour.
- Dark mode: the Font Awesome 6 icons (fa-solid, fa-regular) were inverted like image icons and turned dark on the dark surface (the icons of the notifications, among others). They keep the colour of the text.
- Calendar: the eye of the filters of the event types, on their pastel labels, in dark grey instead of Moodle's blue, also in the block and in dark mode.

## 0.28.7 (beta)

- Dark mode, Moodle 4.5: the help bubbles of the forms (the « ? » buttons) and the other popovers showed dark text on a dark background, with a white arrow. Their text, title and arrow now follow the dark colours, on Moodle 4.5 and 5.x.

## 0.28.6 (beta)

- Error pages: instead of Moodle's red box, a card in the colours of the brand says in plain words what happened (page not found, access denied, content not available, session expired, other error), keeps Moodle's message and leads to the dashboard, or to the login page. Moodle's « page not found » page gets the same card.
- User tours: their steps in the colours of the theme, in light and dark mode, with the element shown outlined in the brand colour.
- Printed pages and their PDF: the logo and name of the site, or of the IOMAD company, over a line of the brand colour, then the title of the page (which Boost leaves out) and its content, without the menus, panels and buttons of the screen. Dark mode is now for screens only: printed pages stay light.

## 0.28.5 (beta)

- Corner style: the choices are named for what they do, « Slightly rounded (almost square corners) », « Moderately rounded » and « Very rounded », instead of « Sharp », « Soft » and « Round » (« Net », « Doux », « Arrondi » in French, where « Net » could be read as clearly rounded). A help text gives the size of the corners, in the settings of the site and in the form of the IOMAD companies.
- IOMAD: a company can use a font of its own, uploaded in its form (name, normal and bold files, woff2 or woff), or the font uploaded for the site, besides the 8 bundled fonts. Without a normal file, the font of the site is kept.

## 0.28.4 (beta)

- IOMAD: a company can set in its form (Edit company › Appearance) more of the settings of the site, each « As the site » by default:
  - identity: accent colour (with a colour picker) and corner style; on Moodle 4.5 the corners compiled into Bootstrap 4 keep those of the site;
  - e-mails in the colours of the brand, by the company of the recipient;
  - navigation: breadcrumb, quick search, activity pages, blocks and dashboard on phones;
  - pages: course catalogue, progress of the sections, My courses by role;
  - login page: layout, headline and supporting text.
- IOMAD login page of a company (its own address or its link login/index.php?id=…&code=…): it now takes the colours, logo, font, name and footer of the company, as its pages do once logged in, instead of those of the site.

## 0.28.3 (beta)

- Display preferences panel (« Aa ») on phones and small tablets: aligned on its button, which is not at the right of the screen there, it went out of the screen on the left. It now opens under the header with the same margin on both sides, and stops above the navigation bar at the bottom of the screen. Unchanged on computers.

## 0.28.2 (beta)

- Edit mode switch on phones: Moodle hides its label for lack of room, which left a switch without a word. A pencil, Moodle's icon to edit, now stands before it, in the brand colour once the edit mode is on; tapping it toggles the switch, and screen readers still read « Edit mode ». The header keeps fitting 360 pixels.
- Quick search button of the header (« Search Ctrl K »): it took the whole height of the header in a grey box that made it look disabled. It is now a search field at the height of the other controls of the header, on the surface with a light border, in light and dark mode and in the brand-coloured header.

## 0.28.1 (beta)

- Activity chooser, in the colours of the theme, in light and dark mode, on Moodle 4.5 (tabs and cards) and 5.x (categories and list):
  - the names of the activities are in the colour of the text, instead of a grey that could not be read in dark mode;
  - the active tab or category takes the brand colour instead of Moodle's blue, and the others are no longer white in dark mode;
  - the activity under the pointer or reached with the keyboard is outlined with the brand, the chosen one tinted with it;
  - the details of an activity and the footer of the window are no longer white in dark mode.
- Tabs on phones: Moodle turns them into buttons on a grey strip, the active one in its blue and the others white, also in dark mode. They take the colours of the theme, the active one the brand colour.
- Dark mode: the links of the dialogue windows (« More help »…) are readable, and the close button of the windows of Moodle 4.5 no longer disappears.
- Activity chooser of Moodle 4.5: the icon of the details of an activity follows the « Activity icons » setting, in the brand colour when it is chosen, light in dark mode otherwise.
- H5P icon: it follows the « Activity icons » setting as the other activities, instead of staying blue (Moodle leaves the logos of brands in their colours), in the activity chooser, on the course page and on the page of the activity. With the brand colour it takes it; with Moodle's colours it takes the one of the interactive contents, as the lessons and the IMS packages.
- Text editor (TinyMCE): the active buttons and menus, the chosen items, the frame of the text and the focus take the brand colour instead of TinyMCE's blue. The editor stays white in dark mode, so it takes the light version of the brand colour, of the company with IOMAD.
- Checked: on Moodle 4.5 and 5.1, about sixty pages (course, activities, calendar, messaging, profile, grades, reports, settings, forms, menus and drawers open), on computer and phone, light and dark, under the pointer and with the keyboard, no longer show Moodle's blue. The information messages and the colour of the user events of the calendar keep their own colours.

## 0.28.0 (beta)

- Messaging, on its page and in its drawer:
  - the messages are bubbles, mine in a tint of the brand on the right, the others' neutral on the left;
  - the days are small titles between two lines;
  - the conversation under the pointer or reached with the keyboard takes a tint of the brand instead of the brand colour;
  - the field to write is rounded and the send button takes the brand colour.
  On phones, the list of the conversations and the conversation open are shown one under the other, the conversation first, instead of two narrow columns side by side.
- Choice: each answer is a card that can be clicked as a whole, the chosen one marked with the brand, as the answers of the quizzes and lessons. The chart of the results keeps a readable size.
- Charts: the charts of the pages of Épure (results of a choice and others) are drawn in shades of the brand colour, of the user's company with IOMAD, readable on the light and the dark surfaces, instead of Moodle's yellow and purple. A site that sets its own colours for the charts (`$CFG->chart_colorset`) keeps them.
- Profile and preferences: the person is shown in a header on a tint of the brand. The links of the cards become the rows of a menu, with the whole row as the target and an arrow on the right, and « Edit profile » is a small button in the title of its card.
- Database: the entries are compact cards, with the names of the fields as small grey titles and the empty tags hidden. The search and sort options are grouped in a light box, and on phones the author and the dates of an entry stay readable.
- Wiki: the table of contents is a light box marked with the brand, the text keeps a readable width and the « edit » links of the sections are discreet.
- Feedback: each question is a numbered card, and the answers of a multiple choice are rows that can be clicked as a whole, the chosen one marked with the brand.
- Workshop in dark mode: the icons of the tasks (to do, done, failed, information) have light versions, readable on the dark surfaces.
- Accessibility (axe-core, WCAG 2.2 AA, light and dark): the « Clear all » link of the database search is underlined.

## 0.27.1 (beta)

- H5P: the older versions of the course presentation (before 1.26) and of the audio player (before 1.5.24), still installed on many sites, wrote their blue in their own style sheets and did not use the H5P theme colours. The progress bar of the slides, the buttons that open an element (image, text…) and the audio buttons now take the brand colour, of the company with IOMAD.

## 0.27.0 (beta)

- Corners: each level of the course page is a step less rounded than the one holding it. Sections have the large radius, their activities and subsections the medium one, and the activities of a subsection the small one. Chips, counters, badges and the search field follow the corner style too: pills with « Soft » and « Round », rounded rectangles with « Sharp » (they kept fixed corners before).
- Calendar: the events of the month are labels in a tint of the colour of their type (site, course, category, group, user) over two lines, instead of a name cut after a few letters behind a small circle. The day numbers keep the colour of the text in dark mode, and the weekends are tinted. On phones, the names of the previous and next months stay on one line and the dots under the days take the brand colour. The cards of the day and upcoming events are marked with the colour of their type, with a smaller title and the details next to their icons.
- Settings forms, lighter: the help question marks are grey instead of Moodle's teal and take the brand colour under the pointer. Section titles are smaller and their fold button has no grey square. The five lists of a date are narrower. The items chosen in an autocomplete field are labels tinted with the brand, outlined only while the list has the focus.
- Workshop: the phases in the colours of the theme, the current one in a tint of the brand instead of lime green, with task links large enough to tap. Feedback: the titles of the overview are smaller and set apart. Messaging page: a single rounded frame instead of a grey box inside the card. Profile: the titles of the cards are in bold.
- Dark mode: the user report and the gradebook setup no longer show white rows and headers. The light badges and the plugin counters are readable.
- Accessibility (axe-core, WCAG 2.2 AA, light and dark): the class names of the scheduled tasks have enough contrast. So does the highlighted cell of the quiz results, now in a tint of the brand instead of light blue. The check box next to a field of the same group (« Enable » of the word limit) is a target of 24 pixels.

## 0.26.0 (beta)

- Theme settings grouped by subject: **Identity** (logos, colours, e-mails, vocabulary), **Navigation** (main bar, quick search, breadcrumb, user menu), **Courses** (cards, progress, activities), **Accessibility** (display preferences, accessibility statement), **Appearance** (typography, shapes and density, dark mode), **Mobile** (phones, applications), then the login page, footer and advanced tabs. The names of the settings do not change: the values already saved are kept, there is nothing to migrate. The main bar and the user menu link to Moodle's custom menu items and user menu items.
- New settings: a logo for phones, shown in the phone header where Moodle shows no logo; a favicon; an accent colour for the progress bars and the completed sections (empty: the brand colour; an IOMAD company with its own colour keeps it everywhere); the breadcrumb (shown, on large screens only, or hidden); the progress of the sections, which was part of the course banner and now also shows without it; the density (comfortable or compact); the blocks on phones (in their drawer or hidden) and the dashboard on phones (overview and blocks, or overview only).
- Accessibility: the button « Aa » can be turned off, and the display by default of the site can be set for visitors and for users who did not choose theirs: text size, reading font, more text spacing, enhanced contrast, underlined links, reduced motion.
- Installable web app (Mobile tab, off by default): the platform can be added to the home screen of phones and computers from the browser, with its name, short name, brand colour (of the user's company with IOMAD) and icon (uploaded, or the initial of the site on the brand colour). A service worker only keeps a page « You are offline », shown when a page cannot load; nothing else is cached, Moodle's pages always come from the network. Turned off, or when the user no longer sees Épure, the service worker removes itself and its cache.
- Subsections (Moodle 4.5 and later): the activities of a subsection come at the place of the subsection in the course order, for the next activity (banner, My courses, dashboard), the position « Activity n of N » and the previous and next activities, which show « Section › Subsection ». A section counts the activities of its subsections in its progress, and each subsection gets its own progress; the outline of the course introduction counts them in their section. On the course page, subsections are set apart by a tinted background and a band of the brand colour, in light and dark mode.
- Performance: the progress, next activity and next deadline of the courses of a learner, and their next deadlines, are kept 5 minutes in a cache, forgotten at once when an activity or a course is completed, an assignment submitted or a quiz attempt submitted, and when the activities or the completion of the course change. On Moodle 4.5 with 3 courses, the learner overview goes from about 60–80 ms to about 5 ms once cached.
- IOMAD 5.1 moved the completion tracking from local_iomad_track into local_iomad: the frames of the certificates of the companies that left Épure are now also given back on the pages of local/iomad, local/report_users, admin/tool/redocerts and the « My courses » blocks, and in command-line scripts (scheduled tasks).
- Tests: Behat now also runs on IOMAD 4.5, 5.1 and 5.2, without two IOMAD Behat contexts that stop Behat (auth_iomadsaml2's, incompatible on IOMAD 4.5, and tool_iomadpolicy's, which defines again a step of tool_policy). A scenario checks that a learner of a company sees the colour and logo of their company, that a user without company keeps the site colour, and that IOMAD's « My courses » is Épure's page by role, with axe-core. The IOMAD scenarios (tag @theme_epure_iomad) run on IOMAD, the others on Moodle.

## 0.25.0 (beta)

- IOMAD 5.1 and 5.2: IOMAD 5.1 renamed its tables and classes, and Épure did not see IOMAD on it at all. Everything Épure uses of IOMAD now goes through one class, which knows IOMAD before and after 5.1; IOMAD's « My courses » block of 5.1 (block_iomad_mycourses) gets the page by role too. Verified on IOMAD 4.5 and 5.1; the continuous integration tests IOMAD 4.5, 5.1 and 5.2.
- Moodle 5.3: the button of the side drawer of the blocks was drawn over the content, on the left (Moodle 5.3 places the drawers from the width of the content, which Épure set to « none »). The drawers and their buttons are against the edges of the screen again.
- Format « Single activity »: no strip nor previous and next activities, as the activity is the course (« Back to the course » led to the same page).
- With IOMAD, today in the calendars and the chosen company of the selector take the colour of the company.
- Unexpected errors (theme of a company, loading of a theme) are reported in developer debugging mode instead of being silent.
- Code: the styles are split by subject in scss/epure/ (the compiled style sheet is the same).
- Tests: Behat scenarios of the course formats Topics, Weeks with a subsection, Single activity and Social, with axe-core. Performance measured against Boost (wiki, Développement).

## 0.24.0 (beta)

- Activity icons can be hidden, for the site and, with IOMAD, for each company: no icons on the course page, the dashboard blocks, the calendar and the activity pages; the activity chooser of the teachers keeps them.
- Moodle app in the colours of the brand: a setting (Pages and navigation) gives the app the style sheet of the theme, with the brand colour, the header and the font, in light and dark mode; with IOMAD, those of the company of the user. The theme sets Moodle's « CSS » of the mobile appearance and gives it a new address at each change of the appearance, for the apps to download it again.
- Forums (posts as cards, the thread shown by a line), glossaries (index as buttons, entries as cards), assignments (status as a card), SCORM (description and information as boxes, table of contents of the player in the brand colour), books and pages (current chapter, chapter arrows and quotations in the brand colour, text at a readable length).
- The sections and activities of the course page, and the squares of the activity icons, follow the corner style of the theme (Moodle gave them fixed corners).
- IOMAD certificates: in the company form, a frame in the brand colour of the company can be used for its certificates. When the company (or the site) leaves Épure, the frame it had before and its « Use border » setting come back.
- Badges: the badges of the user as cards, the page of a badge with its image on a tint of the brand.
- Reports: the row under the pointer highlighted in the grader report, the completion report and the IOMAD reports; IOMAD's tree of departments as a box of the theme.
- With IOMAD, the pages and initials of the tables, the pills, the active items of the lists and the buttons that expand the sections of the forms take the colour of the company (they kept the colour of the site).
- Accessibility: the links among text of the completion report and of the badges page are underlined, and the downloads of the completion report are large enough targets.

## 0.23.0 (beta)

- Colours of the activity icons: in the brand colour (the default) or in Moodle's colours by kind of activity, for the site and, with IOMAD, for each company.
- H5P in the colours of the brand (of the company with IOMAD): buttons, chosen answers, score and progress bars, for the recent content types (H5P theme variables) and the older ones; the green and red of the answers are kept.
- Quizzes: question on a light tint of the brand, feedback in a neutral box, clearer quiz navigation. Lessons: answers as cards one under the other, progress bar in the brand colour. Radio buttons and check boxes in the brand colour. The summary of a quiz attempt is readable in dark mode, and the progress bar of the lessons has a name for screen readers.

## 0.22.4 (beta)

- Header: on computers too, the quick search replaces Moodle's search button (two magnifying glasses side by side). When Moodle's global search is enabled, the results of the quick search end with « Search … in the whole site », which opens it.

## 0.22.3 (beta)

- IOMAD: the pages take the theme of the company being worked on, for administrators too. An administrator who selects a company in IOMAD sees the pages as its users see them, in its theme (from the page where the company is chosen); without a company, the theme of the site. A theme that IOMAD sets from the address of a company is kept.

## 0.22.2 (beta)

- IOMAD: a company can choose Épure whatever the theme of the site. When the site uses another theme (Iomad, for example), the company form now shows the Épure settings as soon as Épure is chosen for the company, with their own styles.
- A change of theme of an IOMAD company applies at once to its users already logged in: IOMAD writes the new theme on them, but Moodle kept the former one in their session until they logged in again, so they kept seeing Épure (dashboards, course pages…).
- Phones: the quick search button is a round icon like the others, and replaces Moodle's search in the header (two magnifying glasses side by side); a long company name is cut instead of pushing the user menu out.
- Mobile navigation bar: labels on up to two lines instead of being cut (« Tableau de bord », « Mes formations »), and « Messages » as a short label.
- Another theme stays as it is without Épure. In the IOMAD company form, choosing another theme for the company shows IOMAD's form exactly as IOMAD shows it (order, fields, note), without any Épure field; choosing Épure again restores the steps. The Épure settings of the company are kept for a return to Épure.
- The words of the IOMAD companies (vocabulary) only apply to the users who see the pages with Épure: with another theme (for the site, the company or the session), the words of the language pack are kept.
- The e-mails in the colours of the brand are not sent to the users of a company that uses another theme: they get the e-mails of Moodle.

## 0.22.0 (beta)

- Theme settings in a clearer order: **Brand identity** (the logos first, then the brand colour, which proposes their colours, and the header colour), **Typography and display** (font, corners, dark mode), **Pages and navigation** (what the theme adds to Moodle's pages, grouped by Navigation, Pages, Vocabulary, E-mails), then the login page, footer, accessibility and advanced tabs. The values already saved are kept. A logo just uploaded proposes its colours before it is saved.
- « Moodle is working » indicator also on the pages of Moodle's maintenance layout: validation of a plugin ZIP file, plugins check and upgrade. While the upgrade runs, a message stays in a corner of the page until it is complete.
- IOMAD company form: the Appearance part is arranged in numbered steps, organised as the tabs of the theme settings (theme, brand identity with the logos then the colours, typography and display, pages and navigation, footer, vocabulary, advanced settings), each in its own card. IOMAD's own fields (theme, logos, favicon, custom CSS and menu) are moved into these steps: the logos now come before the colours, which are proposed from the logo.
- Supports Moodle 5.2 and 5.3 (PHP 8.3 and 8.4). Continuous integration on Moodle 4.5 to 5.3 with PostgreSQL (17 for Moodle 5.3), and on Moodle 4.5 and 5.3 with MariaDB 11.4. No change in the theme code was needed.

## 0.21.0 (beta)

- Accessibility pre-audit (axe-core, WCAG 2.2 A/AA) on 240 pages of Moodle 4.5, Moodle 5.1 and IOMAD 4.5, by role, in light and dark mode, on desktop and phone; every issue found is fixed. Report (in French): [wiki](https://github.com/ericfalcon/moodle-theme-iomad/wiki/Pré-audit-d’accessibilité).
- Keyboard focus outline of the theme takes precedence over the pale rings of Bootstrap and Moodle (buttons, menus, fields); white in the brand-coloured header.
- Targets of at least 24 × 24 px for the sorting and hiding of table columns, the initials of the lists of users, the links of the administration search, the action menus and the help icons of table headers.
- Dark mode for the grader report, the grading table of assignments and the "More" menu of the course tabs.
- Theme settings tabs: valid structure for assistive technologies.
- Messages page: no longer hidden from screen readers (a Moodle issue), and named region.
- Quick search button: AA contrast in a brand-coloured company header.
- English documentation (theme README) and French documentation (GitHub wiki).
- Maturity: beta.

## 0.20.0

- E-mails in the colours of the brand: logo, brand band, footer and a link to the notification preferences; per recipient's company with IOMAD.

## 0.19.0

- Quick search (Ctrl+K / ⌘K): menu pages, my courses, activities of my courses, catalogue, administration pages.

## 0.18.0

- Mobile navigation bar: dashboard, my courses, catalogue, messages (unread count), profile; per company with IOMAD.
- IOMAD: category column on the "Manage IOMAD course settings" page.

## 0.17.0

- Course catalogue: subcategories as chips, courses as cards, search results as cards; course introduction on the enrolment page.

## 0.16.0

- Activity pages: previous and next activities as cards, strip with course, position and progress, reading mode, more visible "Mark as done".

## 0.15.0

- "Moodle is working…" indicator during installation and upgrade steps.

## 0.14.x

- Footer on every page, per company with IOMAD; key figures of the site; dark mode fixes.

## 0.13.0

- IOMAD: key figures of the company on the IOMAD dashboard.

## 0.12.0

- Dark mode: never, automatic or always, for the site, per IOMAD company and per user.

## 0.11.0

- Learner overview on the dashboard: course to resume, courses in progress, deadlines, completed courses and certificates.

## 0.10.0

- Course page: banner with image, progress, next activity, deadline and "Continue" button; figures and direct links for teachers; progress of each section.

## 0.9.0

- Accessibility: display preferences (Aa button), skip link, focus, targets, accessibility statement (RGAA), axe-core audit in continuous integration.
- IOMAD: direct access to the course categories of the company.

## 0.7.0

- My courses by role: "I teach" and "I take" sections with suited cards.

## 0.6.0

- IOMAD: appearance and vocabulary of each company in its form.

## 0.5.0

- IOMAD dashboard layout: company header, tabs, actions grouped by intent.

## 0.4.0

- Vocabulary per IOMAD company (company, department).

## 0.3.0

- Platform vocabulary (course, student, teacher), applied to the whole of Moodle.

## 0.2.x

- Logo colours in the settings, modern login page, colour and logo per IOMAD company.

## 0.1.0

- First version: Boost child theme, accessible palette computed from the brand colour, bundled fonts.
