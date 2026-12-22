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

namespace theme_epure;

use theme_epure\vocabulary\company;

/**
 * Hook callbacks of theme_epure.
 *
 * @package    theme_epure
 * @copyright  2026 Eric Falcon
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class hook_callbacks {
    /**
     * Follows the theme of the IOMAD company of the user, and enables the string manager that applies the
     * IOMAD vocabulary, when words were chosen.
     *
     * Moodle reads the custom string manager from config.php; the plugin sets it for the request
     * instead, so that the administrator does not have to edit config.php. A string manager
     * already set in config.php is kept.
     *
     * @param \core\hook\after_config $hook The hook.
     */
    public static function after_config(\core\hook\after_config $hook): void {
        global $CFG;
        self::follow_course_company();
        self::follow_company_theme();
        self::give_back_certificate_frames();
        if (
            during_initial_install() || !empty($CFG->config_php_settings['customstringmanager'])
                || !((company_style::iomad_installed() && company::active()) || entity::vocabulary_active())
        ) {
            return;
        }
        $CFG->config_php_settings['customstringmanager'] = string_manager::class;
        get_string_manager(true);
    }

    /**
     * On the pages of IOMAD that make certificates, and in the scripts run from the command line (the scheduled
     * tasks issue certificates too), gives back their frame to the companies that left Épure: the theme of the site
     * can change without any event to follow.
     *
     * The pages are those of IOMAD 4.5 and of IOMAD 5.1, which moved the tracking of the completions
     * (local_iomad_track) into local_iomad and renamed its « My courses » block.
     */
    protected static function give_back_certificate_frames(): void {
        global $SCRIPT;
        $pages = '~^/(mod/iomadcertificate|local/(iomad|iomad_track|report_completion|report_users)|admin/tool/redocerts'
            . '|blocks/(iomad_)?mycourses)/~';
        if (during_initial_install() || (!CLI_SCRIPT && !preg_match($pages, (string) $SCRIPT))) {
            return;
        }
        try {
            if (certificate_frame::in_use()) {
                certificate_frame::clean_up();
            }
        } catch (\Throwable $e) {
            debugging('Épure could not give back the frames of the certificates: ' . $e->getMessage(), DEBUG_DEVELOPER);
        }
    }

    /**
     * Whether the vocabulary of the companies can be applied on this site.
     *
     * @return bool False when config.php sets another custom string manager.
     */
    public static function string_manager_available(): bool {
        global $CFG;
        $custom = ltrim((string) ($CFG->config_php_settings['customstringmanager'] ?? ''), '\\');
        return $custom === '' || $custom === string_manager::class;
    }

    /**
     * The warning of the theme settings when the vocabulary of the companies cannot be applied: with IOMAD, when
     * config.php sets another custom string manager.
     *
     * @return string|null HTML, or null when there is nothing to say.
     */
    public static function string_manager_warning(): ?string {
        if (!company_style::iomad_installed() || self::string_manager_available()) {
            return null;
        }
        return \html_writer::div(get_string('companyvocabunavailable', 'theme_epure'), 'alert alert-warning', ['role' => 'alert']);
    }

    /**
     * With the setting « All the companies » (« My courses » shows the courses of all the companies of a learner):
     * a course of another company of the learner opens in that company, as if they had logged in there, with its
     * theme, and its events go to that company. The company they open it in is the one they were enrolled in it
     * through. Not for the managers and the administrators, who choose the company they work on in the IOMAD
     * dashboard.
     *
     * The course is that of the page of a course or of an activity.
     */
    protected static function follow_course_company(): void {
        global $DB, $SESSION, $USER;
        if (
            during_initial_install() || empty($USER->id) || isguestuser() || !company_style::iomad_installed()
                || !get_config('theme_epure', 'iomadallcourses')
        ) {
            return;
        }
        try {
            $script = (string) ($_SERVER['SCRIPT_NAME'] ?? '');
            $courseid = 0;
            if (str_ends_with($script, '/course/view.php')) {
                $courseid = optional_param('id', 0, PARAM_INT);
            } else if (preg_match('~/mod/[a-z0-9_]+/view\.php$~', $script) && ($cmid = optional_param('id', 0, PARAM_INT))) {
                $courseid = (int) $DB->get_field('course_modules', 'course', ['id' => $cmid]);
            }
            $current = (int) ($SESSION->currenteditingcompany ?? 0);
            if (
                !$courseid || $courseid === SITEID || !$current || is_siteadmin()
                    || !iomad::other_company_courses((int) $USER->id, [$courseid], $current)
                    || iomad::is_manager((int) $USER->id)
            ) {
                return;
            }
            $companyid = iomad::course_company((int) $USER->id, $courseid);
            if ($companyid && $companyid !== $current) {
                // As IOMAD changes the company in its dashboard.
                $SESSION->currenteditingcompany = $companyid;
                unset($SESSION->company);
                $DB->set_field(
                    iomad::table('company_users'),
                    'lastused',
                    time(),
                    ['userid' => $USER->id, 'companyid' => $companyid]
                );
            }
        } catch (\Throwable $e) {
            debugging('Épure could not open the course in its IOMAD company: ' . $e->getMessage(), DEBUG_DEVELOPER);
        }
    }

    /**
     * Shows the pages in the theme of the IOMAD company being worked on.
     *
     * The company selected in IOMAD (the company of the user, or the one an administrator chose in the
     * header) gives its theme to the pages, for its users and for the administrators alike: an
     * administrator sees each company as its users see it, and the theme of the site without a company.
     * The theme is set for the session, as IOMAD does for the address of a company, whose theme is kept for
     * that company only: its address can be that of the whole site.
     *
     * When the theme of a company changes, IOMAD also writes it on its users, but a user already logged in
     * kept the theme of their session until they logged in again: it is read again here.
     */
    protected static function follow_company_theme(): void {
        global $CFG, $DB, $SESSION, $USER;
        if (during_initial_install() || empty($USER->id) || isguestuser() || !company_style::iomad_installed()) {
            return;
        }
        try {
            if (!empty($CFG->allowuserthemes)) {
                $theme = $DB->get_field('user', 'theme', ['id' => $USER->id]);
                if ($theme !== false && (string) $theme !== (string) ($USER->theme ?? '')) {
                    $USER->theme = (string) $theme;
                }
            }
            $ours = $SESSION->epure_companytheme ?? null;
            $companyid = (int) ($SESSION->currenteditingcompany ?? 0);
            // A theme set by IOMAD from the address of a company is kept for that company. When the address of the
            // site is that of one company (often for a link with another software), the users of the other companies,
            // and an administrator working on another company, get the theme of their own company.
            $fromhost = false;
            if (!empty($SESSION->theme) && $SESSION->theme !== $ours) {
                $host = self::hostname_company();
                if (!$host || $SESSION->theme !== (string) $host->theme) {
                    return;
                }
                $companyid = self::company_of_user($companyid, (int) $host->id);
                if ($companyid === (int) $host->id) {
                    return;
                }
                $fromhost = true;
            }
            // The IOMAD dashboard records the company chosen in its selector after the theme is set: the
            // page that changes the company already gets its theme. IOMAD checks the permission only later in
            // the page: the company is followed only for whoever may choose it (all companies, or one of theirs).
            if (str_ends_with((string) ($_SERVER['SCRIPT_NAME'] ?? ''), iomad::PAGES['dashboard'])) {
                $chosen = optional_param('company', 0, PARAM_INT);
                if (
                    $chosen && (
                        iomad::has_capability('block/iomad_company_admin:company_add', \context_system::instance())
                        || $DB->record_exists(iomad::table('company_users'), ['userid' => $USER->id, 'companyid' => $chosen])
                    )
                ) {
                    $companyid = $chosen;
                }
            }
            $theme = $companyid ? (string) $DB->get_field(iomad::table('company'), 'theme', ['id' => $companyid]) : '';
        } catch (\Throwable $e) {
            // The page keeps its theme; a change of IOMAD shows here, for the developers.
            debugging('Épure could not follow the theme of the IOMAD company: ' . $e->getMessage(), DEBUG_DEVELOPER);
            return;
        }
        if ($theme !== '' && \core_component::get_component_directory('theme_' . $theme)) {
            $SESSION->theme = $theme;
            $SESSION->epure_companytheme = $theme;
        } else if ($ours !== null && !$fromhost) {
            unset($SESSION->theme, $SESSION->epure_companytheme);
        }
    }

    /**
     * The IOMAD company whose address is that of this page, as IOMAD finds it to set its theme.
     *
     * @return \stdClass|null With id and theme.
     */
    protected static function hostname_company(): ?\stdClass {
        global $DB;
        $hostname = (string) ($_SERVER['SERVER_NAME'] ?? '');
        if ($hostname === '') {
            return null;
        }
        return $DB->get_record(iomad::table('company'), ['hostname' => $hostname], 'id, theme', IGNORE_MULTIPLE) ?: null;
    }

    /**
     * The company the user works in, when the address of the site gave the company of its address.
     *
     * IOMAD selects the company of the address for a session that has none, also for the users of another
     * company, until a page checks their company: their own company, the one they used last, is taken.
     *
     * @param int $companyid Company selected in the session.
     * @param int $hostid Company of the address.
     * @return int
     */
    protected static function company_of_user(int $companyid, int $hostid): int {
        global $DB, $USER;
        if ($companyid !== $hostid) {
            return $companyid;
        }
        $table = iomad::table('company_users');
        $member = $DB->record_exists($table, ['userid' => $USER->id, 'companyid' => $hostid]);
        if ($member || !$DB->record_exists($table, ['userid' => $USER->id])) {
            return $hostid;
        }
        $last = $DB->get_records($table, ['userid' => $USER->id], 'lastused DESC, id DESC', 'id, companyid', 0, 1);
        return (int) reset($last)->companyid;
    }

    /**
     * The charts of the pages of Épure (results of a choice, reports...) in shades of the brand colour, of the user's
     * company with IOMAD, instead of Moodle's yellow and purple. Only for this page, and only when the site sets no
     * colours of its own for the charts ($CFG->chart_colorset).
     */
    protected static function chart_colours(): void {
        global $CFG;
        if (!empty($CFG->chart_colorset) || !self::epure_page()) {
            return;
        }
        // A shade of the brand that stands out on the light and the dark surfaces: the charts are drawn once, for both.
        [$main] = palette::towards(palette::derive(company_style::page_brand())['text'], '#FFFFFF', palette::SURFACE_DARK, 3);
        if (palette::contrast($main, palette::SURFACE_LIGHT) < 3) {
            [$main] = palette::towards($main, '#000000', palette::SURFACE_LIGHT, 3);
        }
        // Moodle gives a chart's first series the second colour of the set.
        $CFG->chart_colorset = [
            palette::mix($main, '#FFFFFF', 0.45),
            $main,
            palette::mix($main, '#000000', 0.35),
            palette::mix($main, '#FFFFFF', 0.65),
            palette::mix($main, '#000000', 0.55),
            palette::mix($main, '#FFFFFF', 0.25),
        ];
    }

    /**
     * On the IOMAD company form shown with another theme (the theme of the site is IOMAD, for example), the
     * styles of the Épure fields, which the styles of Épure do not bring there: a company can choose Épure
     * whatever the theme of the site.
     *
     * @param \core\hook\output\before_standard_head_html_generation $hook The hook.
     */
    public static function before_standard_head_html_generation(
        \core\hook\output\before_standard_head_html_generation $hook
    ): void {
        global $CFG, $PAGE;
        if (during_initial_install()) {
            return;
        }
        self::chart_colours();
        if (
            $PAGE->pagetype !== 'blocks-iomad_company_admin-company_edit_form'
                || !company_style::iomad_installed() || self::epure_page()
        ) {
            return;
        }
        $url = new \moodle_url('/theme/epure/css/company_form.css', ['v' => get_config('theme_epure', 'version')]);
        $hook->add_html(\html_writer::empty_tag('link', ['rel' => 'stylesheet', 'href' => $url->out(false)]));
    }

    /**
     * Top of the page of Épure: the filters that tint the icons of the activities, and the header of the printed pages.
     *
     * @param \core\hook\output\before_standard_top_of_body_html_generation $hook The hook.
     */
    public static function before_standard_top_of_body_html_generation(
        \core\hook\output\before_standard_top_of_body_html_generation $hook
    ): void {
        if (during_initial_install() || !self::epure_page() || !$hook->renderer instanceof output\core_renderer) {
            return;
        }
        $hook->add_html(activity_icons::filters() . $hook->renderer->epure_print_header());
    }

    /**
     * Links of the footer of Épure: the help of the keyboard shortcuts, and the accessibility statement when it is
     * published and the footer of Épure, which has the link, is off.
     *
     * @param \core\hook\output\before_standard_footer_html_generation $hook The hook.
     */
    public static function before_standard_footer_html_generation(
        \core\hook\output\before_standard_footer_html_generation $hook
    ): void {
        if (during_initial_install() || !self::epure_page()) {
            return;
        }
        // A link, as the window of the footer is a copy that Bootstrap cleans of its buttons and of their data attributes.
        $hook->add_html(\html_writer::div(\html_writer::link(
            '#epure-shortcuts',
            get_string('shortcuts_footer', 'theme_epure'),
            ['class' => 'epure-shortcuts-link']
        ), 'epure-shortcuts-footer'));
        if (accessibility_statement::enabled() && !footer::enabled()) {
            $hook->add_html(\html_writer::div(\html_writer::link(
                accessibility_statement::url(),
                get_string('a11ystatement', 'theme_epure')
            ), 'epure-a11y-footer-link'));
        }
    }

    /**
     * Adds the vocabulary fields to the IOMAD company form (Create company and Edit company).
     *
     * @param \core\hook\output\before_footer_html_generation $hook The hook.
     */
    public static function before_footer_html_generation(\core\hook\output\before_footer_html_generation $hook): void {
        global $CFG, $PAGE, $OUTPUT;
        // The page of the messages reuses the template of the drawer, hidden from assistive technologies
        // (aria-hidden) although the page shows it: the theme shows it to them too, and names the region.
        if ($PAGE->pagetype === 'message-index' && !during_initial_install() && self::epure_page()) {
            $PAGE->requires->js_init_code('document.querySelectorAll(\'[data-region="message-index"]\').forEach(function(e) {'
                . 'e.removeAttribute("aria-hidden"); e.removeAttribute("aria-expanded"); e.setAttribute("aria-label", '
                . json_encode(get_string('messages', 'message')) . '); });');
        }
        // The help of the keyboard shortcuts, opened with « ? », from the footer and from the panel « Aa ».
        if (!during_initial_install() && self::epure_page() && $PAGE->pagelayout !== 'maintenance') {
            $hook->add_html($OUTPUT->render_from_template('theme_epure/shortcuts', shortcuts::export()));
            $PAGE->requires->js_call_amd('theme_epure/shortcuts', 'init');
        }
        // The teachers: the contents of the editors checked for the common mistakes of accessibility when a form is saved,
        // with the guide « Accessibility of the course » (its setting, or the choice of the IOMAD company): not all
        // organisations must meet the criteria of the RGAA.
        if (
            !during_initial_install() && isloggedin() && !isguestuser() && self::epure_page()
                && course_accessibility::enabled()
                && has_capability('moodle/course:manageactivities', $PAGE->context)
        ) {
            // With the guide of the whole course, for its teachers.
            $guide = null;
            if (!empty($PAGE->course->id) && (int) $PAGE->course->id !== (int) SITEID) {
                $context = \context_course::instance($PAGE->course->id);
                $guide = course_accessibility::can_use($context)
                    ? course_accessibility::url((int) $PAGE->course->id)->out(false) : null;
            }
            $PAGE->requires->js_call_amd('theme_epure/content_check', 'init', [$guide]);
        }
        // Grading of an assignment: a button back to the course, at the top of its header.
        if ($PAGE->pagetype === 'mod-assign-grader' && !during_initial_install() && self::epure_page()) {
            $hook->add_html(\html_writer::link(
                new \moodle_url('/course/view.php', ['id' => $PAGE->course->id]),
                $OUTPUT->pix_icon('i/previous', '') . get_string('activityback', 'theme_epure'),
                ['class' => 'btn btn-outline-secondary btn-sm epure-grader-back', 'id' => 'epure-grader-back',
                    'title' => format_string($PAGE->course->fullname, true, ['context' => $PAGE->context])]
            ));
            // Its title of level 1, which Moodle does not give it (RGAA 9.1): the assignment graded, for screen readers.
            $name = $PAGE->cm ? format_string($PAGE->cm->name, true, ['context' => $PAGE->context]) : '';
            $hook->add_html(\html_writer::tag(
                'h1',
                get_string('gradertitle', 'theme_epure', $name),
                ['class' => 'visually-hidden', 'id' => 'epure-grader-title']
            ));
            $PAGE->requires->js_amd_inline("var back = document.getElementById('epure-grader-back'),
                title = document.getElementById('epure-grader-title'),
                info = document.querySelector('[data-region=\"assignment-info\"]');
                if (back && info) { info.prepend(back); }
                if (title && info) { info.prepend(title); }");
            return;
        }
        if (
            $PAGE->pagetype !== 'blocks-iomad_company_admin-company_edit_form' || !company_style::iomad_installed()
                || during_initial_install()
        ) {
            return;
        }
        $companyid = 0;
        if (!optional_param('createnew', 0, PARAM_INT)) {
            $companyid = iomad::my_companyid();
        }
        $context = $companyid ? iomad::company_context($companyid) : \context_system::instance();
        if (!iomad::has_capability('block/iomad_company_admin:company_edit_appearance', $context)) {
            return;
        }
        // The getting started of the company: its sections of Épure one after the other.
        $guided = $companyid && optional_param(company_setup::PARAM, 0, PARAM_BOOL)
            && company_setup::allowed(iomad::company($companyid));
        $hook->add_html($OUTPUT->render_from_template(
            'theme_epure/company_vocabulary_fields',
            \theme_epure\vocabulary\company_form::context($companyid) + ['guided' => $guided,
                'setupfield' => company_setup::DONE_FIELD]
        ));
        $PAGE->requires->js_call_amd('theme_epure/company_vocabulary', 'init', [$guided]);
        // The text of the footer of the company in the editor of Moodle, as the one of the site. Started after the
        // fields are moved into the form of IOMAD: the editor loads its files first.
        global $CFG;
        require_once($CFG->libdir . '/editorlib.php');
        editors_get_preferred_editor(FORMAT_HTML)->use_editor('id_epure_footertext', ['context' => $context,
            'autosave' => false, 'maxfiles' => 0]);
    }

    /**
     * Adds the classes of the display preferences of the user to the html element.
     *
     * @param \core\hook\output\before_html_attributes $hook The hook.
     */
    public static function before_html_attributes(\core\hook\output\before_html_attributes $hook): void {
        if (during_initial_install() || !self::epure_page()) {
            return;
        }
        if ($classes = a11y::html_classes()) {
            $hook->add_attribute('class', $classes);
        }
        // Moodle 5.3: the colour modes of Boost (experimental setting theme_boost/enablecolourmodes) apply to the child
        // themes of Boost. Their dark mode, on a page of Épure in its light palette, mixed the two palettes (light text
        // on light surfaces). The colour scheme of Épure (its setting, the panel « Aa ») decides: Bootstrap stays light,
        // and the script of Boost that resolves « auto » finds light too. This callback runs after the one of Boost
        // (db/hooks.php, a lower priority).
        $attributes = $hook->get_attributes();
        if (isset($attributes['data-colourmode']) || isset($attributes['data-bs-theme'])) {
            $hook->add_attribute('data-bs-theme', 'light');
            $hook->add_attribute('data-colourmode', 'light');
        }
    }

    /**
     * Adds the footer under the page: the site, the legal links and the accessibility mention
     * (« Accessibility: partially compliant »), which French law (RGAA) asks for on every page;
     * and the navigation bar of the phones.
     *
     * @param \core\hook\output\after_standard_main_region_html_generation $hook The hook.
     */
    public static function after_standard_main_region_html_generation(
        \core\hook\output\after_standard_main_region_html_generation $hook
    ): void {
        global $OUTPUT, $PAGE;
        if (during_initial_install() || !self::epure_page()) {
            return;
        }
        // The navigation bar of the phones, fixed at the bottom of the screen.
        if (mobile_nav::applies($PAGE)) {
            $hook->add_html($OUTPUT->render_from_template('theme_epure/mobile_nav', mobile_nav::export($PAGE)));
            if (mobile_nav::steps_applies($PAGE)) {
                $PAGE->requires->js_call_amd('theme_epure/mobile_steps', 'init');
            }
        }
        if (footer::enabled()) {
            $hook->add_html($OUTPUT->render_from_template('theme_epure/footer', footer::export()));
        } else if (accessibility_statement::enabled()) {
            $hook->add_html($OUTPUT->render_from_template('theme_epure/a11y_mention', accessibility_statement::mention()));
        }
    }

    /**
     * Before the header of a page: the navigation and the user menu of the simplified view of the learner, the badges
     * of a course in its navigation only when it has some ({@see simple_view}), « My summary » in the user menu.
     *
     * @param \core\hook\output\before_http_headers $hook The hook.
     */
    public static function before_http_headers(\core\hook\output\before_http_headers $hook): void {
        global $PAGE;
        if (during_initial_install() || !self::epure_page()) {
            return;
        }
        simple_view::prepare($PAGE);
        learner_summary::add_to_user_menu();
    }

    /**
     * Whether the page is displayed with Épure (the hooks also run for the other themes).
     *
     * @return bool
     */
    public static function epure_page(): bool {
        global $PAGE;
        try {
            return $PAGE->theme->name === 'epure' || in_array('epure', $PAGE->theme->parents ?? [], true);
        } catch (\Throwable $e) {
            // Expected: the theme of the page is not chosen yet (early pages, errors before the page is set up).
            return false;
        }
    }

    /**
     * Before the filters of the user tours are read: the filter by audience of Épure, used by the tours of
     * getting started ({@see onboarding}).
     *
     * @param \tool_usertours\hook\before_serverside_filter_fetch $hook The hook.
     */
    public static function before_serverside_filter_fetch(\tool_usertours\hook\before_serverside_filter_fetch $hook): void {
        $hook->add_filter_by_classname(usertours\audience_filter::class);
    }
}
