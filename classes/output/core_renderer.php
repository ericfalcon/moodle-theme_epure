<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

namespace theme_epure\output;

/**
 * Core renderer for Épure: uses the theme logos when they are set.
 *
 * @package    theme_epure
 * @copyright  2026 Eric Falcon
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class core_renderer extends \theme_boost\output\core_renderer {
    use email_renderer;

    /** @var string[] The pages where the users write a text, whose session is kept open while they are shown. */
    protected const WRITING_PAGES = ['mod-assign-editsubmission', 'mod-forum-post', 'mod-data-edit', 'mod-glossary-edit',
        'mod-wiki-edit', 'mod-workshop-submission', 'mod-forum-discuss', 'mod-lesson-view', 'mod-feedback-complete'];

    /** @var string Tables read as cards on phones ({@see full_header()}). */
    public const CARD_TABLES = '#participants, #overview-grade, table.reportlog, #outlinereport, table.reportbuilder-table, '
        . '.path-local-report_users table.generaltable, .path-local-report_completion_overview table.generaltable, '
        . 'table.epure-mycourses-table';

    /** @var string Code of the error being shown by fatal_error(), for its card. */
    protected $epureerrorcode = '';

    /**
     * Logo shown in the header.
     *
     * When the header uses the brand colour, the logo for coloured backgrounds is preferred.
     * Falls back to the compact logo set in Appearance > Logos.
     *
     * @param int $maxwidth Maximum width, used by the core logo only.
     * @param int $maxheight Maximum height, used by the core logo only.
     * @return \moodle_url|false
     */
    public function get_compact_logo_url($maxwidth = 300, $maxheight = 300) {
        // The logo of the user's IOMAD company comes first: its version for the brand-coloured header when it applies.
        $company = \theme_epure\company_style::current_company();
        if (
            $company && \theme_epure\company_style::header_style() === 'brand'
                && ($url = \theme_epure\company_style::logo_onbrand_url((int) $company->id))
        ) {
            return $url;
        }
        // The logo of the entity of the page on Moodle: its version for the brand-coloured header when it applies.
        if ($url = $this->entity_logo_url()) {
            return $url;
        }
        if ($url = $this->company_logo_url(['logocompact', 'logo'])) {
            return $url;
        }
        $settings = \theme_epure\company_style::header_style() === 'brand' ? ['logoonbrand', 'logo'] : ['logo'];
        foreach ($settings as $setting) {
            if ($url = $this->theme_file_url($setting)) {
                return $url;
            }
        }
        return parent::get_compact_logo_url($maxwidth, $maxheight);
    }

    /**
     * The logo for a light background, when the header is brand-coloured and shows another version: that of the user's
     * IOMAD company, else that of the theme. Null when it is the one of the header anyway.
     *
     * @return \moodle_url|null
     */
    public function light_logo_url(): ?\moodle_url {
        $url = $this->company_logo_url(['logocompact', 'logo']) ?: $this->theme_file_url('logo');
        $header = $this->get_compact_logo_url();
        return $url && (!$header || $url->out(false) !== $header->out(false)) ? $url : null;
    }

    /**
     * Logo shown on the login page and the site home.
     *
     * Falls back to the logo set in Appearance > Logos.
     *
     * @param int|null $maxwidth Maximum width, used by the core logo only.
     * @param int $maxheight Maximum height, used by the core logo only.
     * @return \moodle_url|false
     */
    public function get_logo_url($maxwidth = null, $maxheight = 200) {
        if ($url = $this->company_logo_url(['logo', 'logocompact'])) {
            return $url;
        }
        if ($url = $this->theme_file_url('logo')) {
            return $url;
        }
        return parent::get_logo_url($maxwidth, $maxheight);
    }

    /**
     * Head of the page, with the appearance of the user's IOMAD company when there is one.
     *
     * The company styles depend on the user, so they are added to the page rather than to
     * the cached theme stylesheet, as IOMAD's own theme does.
     *
     * @return string HTML
     */
    public function standard_head_html() {
        $output = parent::standard_head_html();
        $company = \theme_epure\company_style::current_company();
        if ($company && ($css = \theme_epure\company_style::css($company)) !== '') {
            $output .= \html_writer::tag('style', $css, ['id' => 'epure-company-style']);
        } else if (!$company && ($css = \theme_epure\entity::current_css()) !== '') {
            // On Moodle, the appearance of the entity of the page: its category, or the cohorts of the user.
            $output .= \html_writer::tag('style', $css, ['id' => 'epure-entity-style']);
        }
        // The colour chosen for the active tab of the course format Section tabs, readable in every display.
        if (($css = \theme_epure\format_colours::css($this->page->course ?? null)) !== '') {
            $output .= \html_writer::tag('style', $css, ['id' => 'epure-format-colours']);
        }
        // The installable web app: its manifest and its service worker; once turned off, the service worker is removed.
        if (\theme_epure\web_app::enabled()) {
            $output .= \theme_epure\web_app::head_html();
        }
        if (!during_initial_install() && ($js = \theme_epure\web_app::register_js()) !== '') {
            $output .= \html_writer::script($js);
        }
        // The drawer of the navigation on phones is white: there, the logo for a light background, not the version for
        // the brand-coloured header that the header gives it.
        if (\theme_epure\company_style::header_style() === 'brand' && ($url = $this->light_logo_url())) {
            $output .= \html_writer::tag('style', '.drawer-primary .drawerheader .logo { content: url("'
                . $url->out(false) . '"); }', ['id' => 'epure-drawer-logo']);
        }
        // The logo for the phones, in place of the logo of the header (Boost shows no logo on phones).
        if (!$this->company_logo_url(['logocompact', 'logo']) && ($url = \theme_epure\logos::url('logomobile'))) {
            $output .= \html_writer::tag('style', '@media (max-width: 767.98px) {'
                . '.navbar .navbar-brand .logo { content: url("' . $url->out(false) . '"); } }', ['id' => 'epure-mobile-logo']);
        }
        return $output;
    }

    /**
     * Icon of the site in the tabs of the browsers: the one of the theme, else the one of Moodle.
     *
     * @return \moodle_url
     */
    public function favicon() {
        if (!during_initial_install() && ($url = \theme_epure\logos::url('favicon'))) {
            return $url;
        }
        return parent::favicon();
    }

    /**
     * A block; IOMAD's « My courses » takes the name of the page, « My courses » of Moodle, translated and in the words
     * of the vocabulary, instead of its own string, often left in English or out of the vocabulary.
     *
     * @param \block_contents $bc Contents of the block.
     * @param string $region Region of the block.
     * @return string HTML.
     */
    public function block(\block_contents $bc, $region) {
        $type = $bc->attributes['data-block'] ?? '';
        if (
            in_array($type, ['mycourses', 'iomad_mycourses'], true)
                && (string) $bc->title === get_string('title', 'block_' . $type)
        ) {
            $bc = clone($bc);
            $bc->title = get_string('mycourses');
        }
        return parent::block($bc, $region);
    }

    /**
     * The menu of the colour modes of Boost (Moodle 5.3, experimental setting theme_boost/enablecolourmodes): none.
     * The colour scheme of a page of Épure is chosen in its panel « Aa »; two menus would compete.
     *
     * @return string
     */
    public function colour_mode_menu(): string {
        return '';
    }

    /**
     * Header of the page; on the page of a course, inside a banner with the image of the course and,
     * depending on the role of the user, their progress or the figures of the course; on the dashboard,
     * followed by the overview of the learner.
     *
     * @return string HTML.
     */
    public function full_header() {
        global $CFG, $USER;
        $header = parent::full_header();
        if (\theme_epure\iomad_figures::site_applies($this->page)) {
            $header .= \html_writer::div($this->render_from_template('theme_epure/figures', [
                'label' => get_string('sitefigures', 'theme_epure'),
                'figures' => \theme_epure\iomad_figures::site(),
            ]), 'epure-site-figures');
        }
        if (\theme_epure\iomad_courses::applies($this->page)) {
            $this->page->requires->js_call_amd('theme_epure/iomad_courses', 'init', [get_string('category')]);
            $header .= \html_writer::tag(
                'script',
                json_encode(\theme_epure\iomad_courses::data(), JSON_HEX_TAG | JSON_HEX_AMP),
                ['type' => 'application/json', 'id' => 'epure-iomad-course-categories']
            );
        }
        // Focus never hidden under the bars fixed at the top and at the bottom of the screen.
        $this->page->requires->js_call_amd('theme_epure/focus_clear', 'init');
        // Light logos, made for a coloured header, put on the brand colour where the background is light.
        $this->page->requires->js_call_amd('theme_epure/light_logos', 'init');
        // The main menu of the header on one line, when what the header shows after the page takes its room.
        $this->page->requires->js_call_amd('theme_epure/menu_fit', 'init');
        $this->aria_repair();
        // The course index scrolls the page back to itself when its drawer does not scroll on its own (styles turned off).
        $this->page->requires->js_call_amd('theme_epure/courseindex_scroll', 'init');
        // Moodle 5.0 nests the tree items of the subsections in the course index; Moodle 5.1 corrected it.
        if ($CFG->branch == 500) {
            $this->page->requires->js_call_amd('theme_epure/courseindex_tree', 'init');
        }
        // Tables read as cards on phones: participants, grades overview, logs, outline, the reports of the report builder.
        if (isloggedin()) {
            $this->page->requires->js_call_amd('theme_epure/table_cards', 'init', [self::CARD_TABLES]);
        }
        // The user report of the gradebook: the course total first, the comments of the teachers set apart, cards on phones.
        if ($this->page->pagetype === 'grade-report-user-index') {
            $this->page->requires->js_call_amd('theme_epure/grade_user_report', 'init', [[
                'total' => get_string('coursetotal', 'grades'),
                'graded' => get_string('gradesgraded', 'theme_epure', (object) ['graded' => '{graded}', 'total' => '{total}']),
            ]]);
        }
        // Long settings forms: the buttons to save at the bottom of the screen, the list of the sections beside the form.
        if (\theme_epure\long_form::applies($this->page)) {
            $this->page->requires->js_call_amd('theme_epure/long_form', 'init');
        }
        // The text of the document of a resource shown in its page (a PDF embedded…): to read, and to hear read aloud.
        if ($this->page->pagetype === 'mod-resource-view' && $this->page->cm) {
            $file = \theme_epure\file_preview::main_file($this->page->cm);
            if ($file && \theme_epure\document_text::supported((string) $file->get_mimetype())) {
                $this->page->requires->js_call_amd('theme_epure/resource_text', 'init', [(int) $this->page->cm->id]);
            }
        }
        if (\theme_epure\course_presentation::applies($this->page)) {
            return $this->render_from_template(
                'theme_epure/course_presentation',
                \theme_epure\course_presentation::export($this->page->course, $this, $header)
            );
        }
        if (\theme_epure\activity_page::applies($this->page)) {
            $this->page->requires->js_call_amd('theme_epure/activity_page', 'init');
            return $header . $this->render_from_template(
                'theme_epure/activity_strip',
                \theme_epure\activity_page::strip($this->page->cm, (int) $USER->id)
            );
        }
        if (\theme_epure\admin_home::applies($this->page)) {
            return $header . $this->render_from_template('theme_epure/admin_home', \theme_epure\admin_home::export());
        }
        if (\theme_epure\learner_dashboard::applies($this->page)) {
            $data = \theme_epure\learner_dashboard::export($this);
            return $data ? $header . $this->render_from_template('theme_epure/learner_dashboard', $data) : $header;
        }
        // In edit mode, a bar under the header of the course to leave it.
        $editbar = \theme_epure\course_page::edit_bar($this->page);
        if (!empty($editbar['accessibility']['cms'])) {
            // The points of accessibility of each activity, beside its name: their data in the page.
            $this->page->requires->js_call_amd('theme_epure/course_accessibility', 'init');
            $header .= \html_writer::tag(
                'script',
                json_encode(['cms' => $editbar['accessibility']['cms']], JSON_HEX_TAG | JSON_HEX_AMP),
                ['type' => 'application/json', 'id' => 'epure-course-accessibility-data']
            );
        }
        if (!empty($editbar['accessibility']['url'])) {
            // A button to the guide above the content of the course, beside those of the plugins (ABC Learning Design).
            $this->page->requires->js_call_amd(
                'theme_epure/course_a11y_button',
                'init',
                [$editbar['accessibility']['url'], get_string('courseaccessibility', 'theme_epure')]
            );
        }
        $editbar = $editbar ? $this->render_from_template('theme_epure/edit_bar', $editbar) : '';
        // The progress of the sections and the state of the activities, with or without the banner.
        if (\theme_epure\course_page::learner_applies($this->page, (int) $USER->id)) {
            $sections = \theme_epure\course_page::section_progress_applies($this->page, (int) $USER->id)
                ? \theme_epure\course_page::sections($this->page->course, (int) $USER->id) : [];
            $items = \theme_epure\activity_state::items($this->page->course, (int) $USER->id);
            $states = \theme_epure\activity_state::course($items);
            $next = \theme_epure\activity_state::next($items);
            // The activities added since the previous visit of the learner.
            $new = \theme_epure\new_activities::course($this->page->course);
            if ($sections || $states || $new) {
                // A course has many activities: their data goes in the page, not in the call of the script.
                $this->page->requires->js_call_amd('theme_epure/course_page', 'init');
                $header .= \html_writer::tag(
                    'script',
                    json_encode(
                        ['sections' => $sections, 'states' => $states, 'all' => \theme_epure\activity_state::all(),
                            'next' => $next === null ? null : (int) $items[$next]['cm']->id,
                            'labels' => [
                                'activity' => get_string('currentactivity', 'theme_epure'),
                                'section' => get_string('currentsection', 'theme_epure'),
                                'new' => get_string('new_badge', 'theme_epure'),
                                'newsince' => get_string('new_badge_since', 'theme_epure'),
                                // The progress once an activity is marked on the page: {done}, {total}, {percent}.
                                'sectionprogress' => get_string(
                                    'coursesectionprogress',
                                    'theme_epure',
                                    (object) ['done' => '{done}', 'total' => '{total}']
                                ),
                                'completed' => get_string('mycourses_completed', 'theme_epure'),
                                'courseprogress' => get_string('courseprogressnow', 'theme_epure', '{percent}'),
                            ],
                            'added' => $new],
                        JSON_HEX_TAG | JSON_HEX_AMP
                    ),
                    ['type' => 'application/json', 'id' => 'epure-course-page-data']
                );
            }
        }
        // The files of the resources that open in the preview, without leaving the course.
        if (\theme_epure\file_preview::applies($this->page) && ($files = \theme_epure\file_preview::items($this->page->course))) {
            $this->page->requires->js_call_amd('theme_epure/file_preview', 'init');
            $header .= \html_writer::tag(
                'script',
                json_encode(['files' => $files], JSON_HEX_TAG | JSON_HEX_AMP),
                ['type' => 'application/json', 'id' => 'epure-file-preview-data']
            );
        }
        if (!\theme_epure\course_page::applies($this->page)) {
            return $header . $editbar;
        }
        $data = \theme_epure\course_page::export($this, $this->page->course, $header);
        return $this->render_from_template('theme_epure/course_banner', $data) . $editbar;
    }

    /**
     * Previous and next activities at the bottom of the page of an activity, as cards.
     *
     * Moodle shows none when the course index is there; Épure always shows them, without the menu
     * to jump to an activity, which the course index replaces, and with the button « Mark as done » of a manual
     * completion. From Moodle 5.3, Moodle's own bar at the bottom of the page does the same: Épure shows nothing then.
     *
     * @return string HTML.
     */
    public function activity_navigation() {
        // The page of one section: its previous and next sections, which Moodle leaves to the course index.
        if (\theme_epure\activity_page::section_applies($this->page)) {
            $sectionid = (int) course_get_format($this->page->course)->get_sectionid();
            $data = $sectionid ? \theme_epure\activity_page::section_navigation($this->page->course, $sectionid) : null;
            return $data ? $this->render_from_template('theme_epure/activity_navigation', $data) : '';
        }
        if (!\theme_epure\activity_page::applies($this->page)) {
            return parent::activity_navigation();
        }
        // Moodle 5.3 and later: its own bar at the bottom of the page goes to the same activities, with « Mark as done ».
        if (\theme_epure\activity_page::core_footer($this->page)) {
            return '';
        }
        $data = \theme_epure\activity_page::navigation($this->page->cm);
        return $data ? $this->render_from_template('theme_epure/activity_navigation', $data) : '';
    }

    /**
     * Top of the page; on the pages that install or upgrade Moodle and its plugins, a message while the
     * server sends the page. Kept here and not in a hook: the hooks of the plugins are not all read while Moodle
     * installs or upgrades them. The rest of the top of the page comes from a hook
     * ({@see \theme_epure\hook_callbacks::before_standard_top_of_body_html_generation()}).
     *
     * @return string HTML.
     */
    public function standard_top_of_body_html() {
        // The login page has no header of the site: its repairs (the error of the form told) are started here.
        if ($this->page->pagelayout === 'login') {
            $this->aria_repair();
        }
        return parent::standard_top_of_body_html() . \theme_epure\busy::top_of_body($this->page);
    }

    /**
     * The repairs of the page (the module theme_epure/aria_repair): the ARIA attributes that Moodle and IOMAD write wrongly,
     * the fields of IOMAD with an empty label, the names of the menus and of the navigations, the mark of the required
     * fields, the notes of the lists that update the page; the status messages told to the screen readers.
     */
    protected function aria_repair(): void {
        // ARIA attributes that Moodle and IOMAD write wrongly; the fields of IOMAD with an empty label; the names of the menus.
        $names = \theme_epure\iomad::installed()
            ? ['deptid' => get_string('department', 'block_iomad_company_admin')] : [];
        $menus = ['site' => get_string('menusite', 'theme_epure'), 'page' => get_string('menupage', 'theme_epure')];
        // The mark of the required fields, the names of the navigations of Moodle that have none.
        $texts = [
            'required' => get_string('requiredmark', 'theme_epure'),
            'paging' => get_string('navpaging', 'theme_epure'),
            'choice' => get_string('navchoice', 'theme_epure'),
            'courseindex' => get_string('courseindex', 'courseformat'),
            // The notes of the lists that update the page as soon as a choice is made (RGAA 7.4).
            'updates' => get_string('repairupdates', 'theme_epure'),
            'changes' => get_string('repairchanges', 'theme_epure'),
            // The time left of a quiz, the links to a new window, the frames of H5P, the charts.
            'fiveminutes' => get_string('repairfiveminutes', 'theme_epure'),
            'oneminute' => get_string('repaironeminute', 'theme_epure'),
            'newwindow' => get_string('repairnewwindow', 'theme_epure'),
            'h5p' => get_string('repairh5p', 'theme_epure'),
            'chart' => get_string('repairchart', 'theme_epure', 'TITLE'),
            'editorpath' => get_string('repaireditorpath', 'theme_epure'),
            'editorframe' => get_string('repaireditorframe', 'theme_epure'),
            'gradesummary' => get_string('repairgradesummary', 'theme_epure', 'COLUMNS'),
            // The repairs of the pages of other plugins.
            'collapseall' => get_string('collapseall'),
            'expandall' => get_string('expandall'),
            'scrolltable' => get_string('repairscrolltable', 'theme_epure'),
            'progress' => get_string('progress'),
            'selectall' => get_string('selectall'),
        ];
        // The abbreviations of the interface, explained (WCAG 3.1.4).
        $texts['abbreviations'] = [];
        foreach (['h5p', 'scorm', 'aicc', 'lti', 'ai'] as $abbreviation) {
            $texts['abbreviations'][get_string('repairabbr_' . $abbreviation . '_word', 'theme_epure')] =
                get_string('repairabbr_' . $abbreviation, 'theme_epure');
        }
        // The session kept open while the user writes (RGAA 13.1): Moodle does it on the quizzes, not on these pages.
        // Elsewhere, the forms say how long it lasts without activity (WCAG 2.2.6).
        global $CFG;
        $texts['session'] = '';
        if (in_array($this->page->pagetype, self::WRITING_PAGES, true)) {
            \core\session\manager::keepalive();
        } else if (
            isloggedin() && !isguestuser() && !empty($CFG->sessiontimeout)
                && !str_starts_with($this->page->pagetype, 'mod-quiz-')
        ) {
            $texts['session'] = get_string('repairsession', 'theme_epure', format_time((int) $CFG->sessiontimeout));
        }
        // Started inline, not with js_call_amd: the texts of the repairs are longer than the 1024 characters past which
        // js_call_amd writes a debugging message, before the page, in developer mode (the page then loses its doctype).
        $json = fn($value) => json_encode($value, JSON_HEX_TAG | JSON_UNESCAPED_UNICODE);
        $arguments = implode(', ', array_map($json, [$names, $menus, $texts]));
        $this->page->requires->js_amd_inline("require(['theme_epure/aria_repair'], (repair) => repair.init({$arguments}));");
        // The display preferences of « Aa » in the frames of the page: the editors, H5P, SCORM, the files shown.
        $this->page->requires->js_call_amd('theme_epure/frame_preferences', 'init');
    }

    /**
     * The title of the page; when a page leaves it empty (some plugins do), its heading and the name of the site, as
     * every page needs a title (RGAA 8.5).
     *
     * @return string
     */
    public function page_title() {
        $title = parent::page_title();
        if (trim((string) $title) !== '') {
            return $title;
        }
        global $SITE;
        $heading = trim(strip_tags((string) $this->page->heading));
        $site = format_string($SITE->shortname, true, ['context' => \context_system::instance()]);
        return $heading !== '' && $heading !== $site ? $heading . ' | ' . $site : $site;
    }

    /**
     * Header of the printed pages and of their PDF: the logo and the name of the site, or of the user's IOMAD
     * company, above a line of the brand colour. Hidden on screen.
     *
     * @return string HTML.
     */
    public function epure_print_header(): string {
        global $SITE;
        if (in_array($this->page->pagelayout, ['embedded', 'redirect', 'popup'], true)) {
            return '';
        }
        $company = \theme_epure\company_style::current_company();
        $name = format_string($company->name ?? $SITE->fullname, true, ['context' => \context_system::instance()]);
        $logo = $this->get_logo_url();
        $output = '';
        if ($logo) {
            $output .= \html_writer::empty_tag('img', ['src' => $logo->out(false), 'alt' => '', 'class' => 'epure-print-logo']);
        }
        $output .= \html_writer::span($name, 'epure-print-name');
        return \html_writer::div($output, 'epure-print-header', ['aria-hidden' => 'true']);
    }

    /**
     * End of the page; on the pages that install or upgrade Moodle and its plugins, an indicator that Moodle
     * is working once a step is started, as the server can take minutes to answer. Kept here, as the top of the page.
     *
     * @return string HTML.
     */
    public function standard_end_of_body_html() {
        return parent::standard_end_of_body_html() . \theme_epure\busy::end_of_body($this->page);
    }

    /**
     * Output of the plugins in the header, with the button of the quick search and the button « Aa » of the
     * display preferences first.
     *
     * @return string HTML.
     */
    public function navbar_plugin_output() {
        $output = parent::navbar_plugin_output();
        // The animated images stopped (a display preference, or the display of the site), on every page.
        if (!during_initial_install()) {
            $this->page->requires->js_call_amd('theme_epure/still_images', 'init');
        }
        // The preferences are saved in the profile, or in a cookie of the browser for the visitors.
        if (!during_initial_install() && \theme_epure\a11y::panel_enabled()) {
            $this->page->requires->js_call_amd('theme_epure/a11y_panel', 'init');
            $output = $this->render_from_template('theme_epure/a11y_panel', \theme_epure\a11y::panel_context()) . $output;
        }
        if (\theme_epure\quick_search::enabled() && !during_initial_install()) {
            $this->page->requires->js_call_amd('theme_epure/quick_search', 'init');
            $output = $this->render_from_template(
                'theme_epure/quick_search',
                ['shortcut' => 'Ctrl K', 'public' => \theme_epure\quick_search::visitor()]
            ) . $output;
        }
        return $output;
    }

    /**
     * Attributes of the body element, with the class of the brand-coloured header when it applies.
     *
     * The header style is the one of the IOMAD company of the user, else the theme setting.
     *
     * @param string|array $additionalclasses Extra classes.
     * @return string
     */
    public function body_attributes($additionalclasses = []) {
        if (!is_array($additionalclasses)) {
            $additionalclasses = explode(' ', (string) $additionalclasses);
        }
        // A header in the brand colour or in a gradient: the same text and controls on the colour.
        $headerstyle = \theme_epure\company_style::header_style();
        if ($headerstyle !== 'light') {
            $additionalclasses[] = 'epure-header-brand';
        }
        if ($headerstyle === 'gradient') {
            $additionalclasses[] = 'epure-header-gradient';
        }
        if (\theme_epure\activity_page::applies($this->page)) {
            $additionalclasses[] = 'epure-activity';
        }
        if (\theme_epure\mobile_nav::applies($this->page)) {
            $additionalclasses[] = 'epure-has-mobilenav';
        }
        if (\theme_epure\quick_search::enabled() && !during_initial_install()) {
            $additionalclasses[] = 'epure-has-quicksearch';
        }
        if (!during_initial_install() && \theme_epure\activity_icons::current() !== 'moodle') {
            $additionalclasses[] = 'epure-icons-' . \theme_epure\activity_icons::current();
        }
        if (!during_initial_install()) {
            $additionalclasses = array_merge($additionalclasses, $this->epure_display_classes());
        }
        return parent::body_attributes($additionalclasses);
    }

    /**
     * Classes of the body for the settings of the display: breadcrumb, logo, blocks and dashboard of the phones.
     *
     * @return string[]
     */
    protected function epure_display_classes(): array {
        $classes = [];
        $breadcrumb = \theme_epure\company_style::choice('breadcrumb');
        if ($breadcrumb === 'hide' || $breadcrumb === 'desktop') {
            $classes[] = 'epure-breadcrumb-' . $breadcrumb;
        }
        if ($this->company_logo_url(['logocompact', 'logo']) || \theme_epure\logos::url('logomobile')) {
            $classes[] = 'epure-has-mobilelogo';
        }
        // A header painted by the custom CSS of the IOMAD company: its text and its icons in the colour that reads on it.
        if ($on = \theme_epure\custom_header::company_on(\theme_epure\company_style::current_company())) {
            $classes[] = 'epure-header-custom-' . $on;
        }
        if (\theme_epure\company_style::choice('mobileblocks') === 'hidden') {
            $classes[] = 'epure-mobile-noblocks';
        }
        if (
            \theme_epure\company_style::choice('mobiledashboard') === 'overview'
                && \theme_epure\learner_dashboard::applies($this->page)
        ) {
            $classes[] = 'epure-mobile-overview';
        }
        return $classes;
    }

    /**
     * Logo of the user's IOMAD company, stored by IOMAD as core_admin/logo<id> and logocompact<id>.
     *
     * Resolved from the user's company, so it also works for company users, not only for
     * administrators who selected a company.
     *
     * @param string[] $settings Settings to try, in order.
     * @return \moodle_url|null
     */
    public function company_logo_url(array $settings): ?\moodle_url {
        $company = \theme_epure\company_style::current_company();
        if (!$company) {
            // On Moodle, the logo of the entity of the page ({@see \theme_epure\entity}).
            $entity = \theme_epure\entity::current();
            return $entity ? \theme_epure\entity::logo_url($entity->id) : null;
        }
        return \theme_epure\company_style::logo_url((int) $company->id, $settings);
    }

    /**
     * Logo of the entity of the page on Moodle ({@see \theme_epure\entity}): its version for the brand-coloured header
     * when it applies and it has one, else its logo.
     *
     * @return \moodle_url|null
     */
    public function entity_logo_url(): ?\moodle_url {
        $entity = \theme_epure\entity::current();
        if (!$entity) {
            return null;
        }
        $areas = \theme_epure\company_style::header_style() === 'brand' ? ['entitylogoonbrand', 'entitylogo'] : ['entitylogo'];
        foreach ($areas as $area) {
            if ($url = \theme_epure\entity::logo_url($entity->id, $area)) {
                return $url;
            }
        }
        return null;
    }

    /**
     * Footer of the login page, which has no main region hook: the same as on the other pages.
     *
     * @return string HTML.
     */
    public function epure_footer(): string {
        if (\theme_epure\footer::enabled()) {
            return $this->render_from_template('theme_epure/footer', \theme_epure\footer::export());
        }
        if (\theme_epure\accessibility_statement::enabled()) {
            return $this->render_from_template('theme_epure/a11y_mention', \theme_epure\accessibility_statement::mention());
        }
        return '';
    }

    /**
     * The button « Aa » on the login page, which has no header: the visitors choose their display before logging in,
     * kept in their browser.
     *
     * @return string HTML, empty without the button.
     */
    public function epure_login_a11y(): string {
        if (during_initial_install() || !\theme_epure\a11y::panel_enabled()) {
            return '';
        }
        $this->page->requires->js_call_amd('theme_epure/a11y_panel', 'init');
        return $this->render_from_template('theme_epure/a11y_panel', \theme_epure\a11y::panel_context());
    }

    /**
     * Whether the login page uses the split layout, with the brand visual beside the form.
     *
     * @return bool
     */
    public function epure_login_split(): bool {
        return \theme_epure\company_style::choice('loginlayout') !== 'centered';
    }

    /**
     * Full name of the site, shown beside the logo on the login visual: the name of the IOMAD company on its login page.
     *
     * @return string
     */
    public function epure_login_sitename(): string {
        global $SITE;
        $company = \theme_epure\company_style::current_company();
        // The name of the entity of its login page, on Moodle ({@see \theme_epure\entity}).
        $entity = $company ? null : \theme_epure\entity::current();
        return format_string($company->name ?? $entity->name ?? $SITE->fullname, true, ['context' => \context_system::instance()]);
    }

    /**
     * Headline shown on the login visual.
     *
     * @return string
     */
    public function epure_login_tagline(): string {
        $tagline = \theme_epure\company_style::footer_setting('logintagline');
        if ($tagline === '') {
            return get_string('logintagline_default', 'theme_epure');
        }
        return format_string($tagline, true, ['context' => \context_system::instance()]);
    }

    /**
     * Supporting text shown under the headline, or an empty string.
     *
     * @return string
     */
    public function epure_login_text(): string {
        $text = \theme_epure\company_style::footer_setting('logintext');
        return $text === '' ? '' : format_string($text, true, ['context' => \context_system::instance()]);
    }

    /**
     * URL of the login background image, or an empty string.
     *
     * @return string
     */
    public function epure_login_image_url(): string {
        $url = $this->theme_file_url('loginimage');
        return $url ? $url->out(false) : '';
    }

    /**
     * Logo shown on the brand-coloured login visual, or an empty string.
     *
     * The logo for coloured backgrounds is preferred; otherwise the main logo is shown on a white backing.
     *
     * @return string
     */
    public function epure_login_logo_url(): string {
        $url = $this->entity_login_logo()[0] ?? $this->theme_file_url('logoonbrand') ?? \theme_epure\logos::main_url();
        return $url ? $url->out(false) : '';
    }

    /**
     * Logo of the entity on the login visual ({@see \theme_epure\entity}): its version for coloured backgrounds, else its
     * logo, which then needs the white backing.
     *
     * @return array{0: \moodle_url, 1: bool}|null The logo and whether it needs the backing; null without one.
     */
    protected function entity_login_logo(): ?array {
        $entity = \theme_epure\entity::current();
        if (!$entity) {
            return null;
        }
        if ($url = \theme_epure\entity::logo_url($entity->id, 'entitylogoonbrand')) {
            return [$url, false];
        }
        $url = \theme_epure\entity::logo_url($entity->id);
        return $url ? [$url, true] : null;
    }

    /**
     * Whether the login logo needs a white backing, because it is not made for coloured backgrounds.
     *
     * @return bool
     */
    public function epure_login_logo_backing(): bool {
        if ($logo = $this->entity_login_logo()) {
            return $logo[1];
        }
        return $this->theme_file_url('logoonbrand') === null;
    }

    /**
     * Error page: keeps the code of the error for the card shown by box().
     *
     * @param string $message The message to output.
     * @param string $moreinfourl URL where more info can be found about the error.
     * @param string $link Link for the Continue button.
     * @param array $backtrace The execution backtrace.
     * @param null|string $debuginfo Debugging information.
     * @param string $errorcode Code of the error.
     * @return string HTML.
     */
    public function fatal_error($message, $moreinfourl, $link, $backtrace, $debuginfo = null, $errorcode = "") {
        $this->epureerrorcode = (string) $errorcode;
        return parent::fatal_error($message, $moreinfourl, $link, $backtrace, $debuginfo, $errorcode);
    }

    /**
     * Box: the message of an error page is shown in a card in the colours of the theme, which says what happened.
     *
     * @param string $contents The contents of the box.
     * @param string $classes A space-separated list of CSS classes.
     * @param string $id An optional ID.
     * @param array $attributes An array of other attributes to give the box.
     * @return string HTML.
     */
    public function box($contents, $classes = 'generalbox', $id = null, $attributes = []) {
        if (($attributes['data-rel'] ?? '') === 'fatalerror') {
            $kind = \theme_epure\error_page::kind($this->epureerrorcode);
            $contents = $this->render_from_template('theme_epure/error_card', \theme_epure\error_page::export($kind, $contents));
            $classes = 'errorbox epure-error';
        }
        return parent::box($contents, $classes, $id, $attributes);
    }

    /**
     * Notification: the message of the « page not found » page is shown in the card of the error pages.
     *
     * @param string $message The message to print out.
     * @param string $type The type of notification.
     * @param bool $closebutton Whether to show a close icon to remove the notification.
     * @param string|null $title The title of the notification.
     * @param string|null $titleicon if the title should have an icon you can give the icon name with the component.
     * @return string HTML.
     */
    public function notification($message, $type = null, $closebutton = true, ?string $title = null, ?string $titleicon = null) {
        if ($type === 'error' && \theme_epure\error_page::is_not_found_page($this->page)) {
            $card = \theme_epure\error_page::export('notfound', \html_writer::tag('p', $message, ['class' => 'errormessage']));
            return \html_writer::div($this->render_from_template('theme_epure/error_card', $card), 'errorbox epure-error');
        }
        return parent::notification($message, $type, $closebutton, $title, $titleicon);
    }

    /**
     * URL of a file uploaded in a theme setting, where the file area has the setting name.
     *
     * @param string $setting Setting name.
     * @return \moodle_url|null Null when no file is set.
     */
    protected function theme_file_url(string $setting): ?\moodle_url {
        return \theme_epure\logos::url($setting);
    }
}
