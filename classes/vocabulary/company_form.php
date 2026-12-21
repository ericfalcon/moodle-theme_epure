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

namespace theme_epure\vocabulary;

/**
 * The Épure fields added to the IOMAD company form (Create company and Edit company): appearance
 * (brand colour, header, font) and vocabulary.
 *
 * IOMAD's form has no extension point: the fields are rendered at the end of the page and moved
 * into the Appearance section by the AMD module theme_epure/company_vocabulary. They are posted
 * with IOMAD's form, prefixed with « epure_ » so that IOMAD ignores them, and saved when IOMAD
 * reports that the company was created or updated (see {@see \theme_epure\observer}).
 *
 * @package    theme_epure
 * @copyright  2026 Eric Falcon
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class company_form {
    /** @var string Prefix of the fields in IOMAD's form. */
    public const PREFIX = 'epure_';

    /** @var string Field telling that the vocabulary fields were posted. */
    public const MARKER = 'epure_vocab';

    /**
     * Context of the template theme_epure/company_vocabulary_fields.
     *
     * @param int $companyid Company edited, 0 for a new company.
     * @return array
     */
    public static function context(int $companyid): array {
        $values = $companyid ? company::values($companyid) : [];
        $platform = company::values(0);
        $presets = terms::presets();
        $translations = get_string_manager()->get_list_of_translations(true);
        $languages = [];
        foreach (manager::languages() as $lang) {
            $concepts = [];
            foreach (array_merge(terms::CONCEPTS, terms::IOMAD_CONCEPTS) as $concept) {
                $name = terms::setting($lang, $concept);
                $current = self::posted($name, $values[$name] ?? '');
                // Course, student, teacher: the word of the platform, chosen in Épure: vocabulary.
                $inherited = (in_array($concept, terms::CONCEPTS, true)
                        ? terms::chosen($lang, $concept) : terms::chosen($lang, $concept, $platform))
                    ?? $presets[$lang][$concept][terms::DEFAULTS[$lang][$concept]];
                $options = [['value' => '', 'label' => get_string('vocabplatform', 'theme_epure', $inherited['plural']),
                    'selected' => $current === '']];
                foreach ($presets[$lang][$concept] as $key => $term) {
                    $options[] = ['value' => $key, 'label' => $term['singular'] . ' / ' . $term['plural'],
                        'selected' => $current === (string) $key];
                }
                $options[] = ['value' => terms::CUSTOM, 'label' => get_string('vocabcustom', 'theme_epure'),
                    'selected' => $current === terms::CUSTOM];
                $field = fn(string $suffix) => self::posted(
                    terms::setting($lang, $concept, $suffix),
                    $values[terms::setting($lang, $concept, $suffix)] ?? ''
                );
                $gender = $field('gender') ?: 'm';
                $concepts[] = [
                    'name' => self::PREFIX . $name,
                    'label' => get_string('vocab_' . $concept, 'theme_epure'),
                    'options' => $options,
                    'custom' => $current === terms::CUSTOM,
                    'singular' => $field('singular'),
                    'plural' => $field('plural'),
                    'hasgender' => $lang === 'fr',
                    'masculine' => $gender !== 'f',
                    'feminine' => $gender === 'f',
                ];
            }
            $languages[] = ['lang' => $lang, 'name' => $translations[$lang], 'concepts' => $concepts];
        }
        return ['marker' => self::MARKER, 'languages' => $languages] + self::appearance_context($companyid);
    }

    /**
     * Context of the Épure appearance fields: brand colour, colours of the logo, header, font, course banner.
     *
     * @param int $companyid Company edited, 0 for a new company.
     * @return array
     */
    protected static function appearance_context(int $companyid): array {
        // A new company has the settings of the site everywhere: the empty values.
        $settings = \theme_epure\company_style::settings($companyid);
        $brand = self::posted('brandcolor', $settings['brandcolor']);
        $header = self::posted('headerstyle', $settings['headerstyle']);
        $font = self::posted('font', $settings['font']);
        $banner = self::posted('coursebanner', $settings['coursebanner']);
        $dashboard = self::posted('learnerdashboard', $settings['learnerdashboard']);
        $mobilenav = self::posted('mobilenav', $settings['mobilenav']);
        $darkmode = self::posted('darkmode', $settings['darkmode']);
        $icons = self::posted('activityicons', $settings['activityicons'] ?? '');
        $accent = self::posted('accentcolor', $settings['accentcolor']);
        $logo = $companyid ? \theme_epure\company_style::logo_url($companyid) : null;

        $sitebrand = \theme_epure\palette::normalise(get_config('theme_epure', 'brandcolor'))
            ?? \theme_epure\palette::DEFAULT_BRAND;
        $sitestyle = (string) get_config('theme_epure', 'headerstyle');
        $siteheader = get_string(
            'headerstyle' . (in_array($sitestyle, ['brand', 'gradient'], true) ? $sitestyle : 'light'),
            'theme_epure'
        );
        $sitecustom = trim((string) get_config('theme_epure', 'customfontname')) ?: get_string('fontcustom', 'theme_epure');
        $sitefont = get_config('theme_epure', 'font') === \theme_epure\fonts::CUSTOM ? $sitecustom
            : \theme_epure\fonts::get(get_config('theme_epure', 'font') ?: null)['family'];

        $option = fn(string $value, string $label, string $current) => ['value' => $value, 'label' => $label,
            'selected' => $value === $current];
        $headers = [$option('', get_string('companysite', 'theme_epure', $siteheader), $header),
            $option('light', get_string('headerstylelight', 'theme_epure'), $header),
            $option('brand', get_string('headerstylebrand', 'theme_epure'), $header),
            $option('gradient', get_string('headerstylegradient', 'theme_epure'), $header)];
        $sitebanner = get_string(
            get_config('theme_epure', 'coursebanner') !== '0' ? 'coursebannershow' : 'coursebannerhide',
            'theme_epure'
        );
        $banners = [$option('', get_string('companysite', 'theme_epure', $sitebanner), $banner),
            $option('show', get_string('coursebannershow', 'theme_epure'), $banner),
            $option('hide', get_string('coursebannerhide', 'theme_epure'), $banner)];
        $sitedashboard = get_string(
            get_config('theme_epure', 'learnerdashboard') !== '0' ? 'coursebannershow' : 'coursebannerhide',
            'theme_epure'
        );
        $dashboards = [$option('', get_string('companysite', 'theme_epure', $sitedashboard), $dashboard),
            $option('show', get_string('coursebannershow', 'theme_epure'), $dashboard),
            $option('hide', get_string('coursebannerhide', 'theme_epure'), $dashboard)];
        $sitemobilenav = get_string(
            get_config('theme_epure', 'mobilenav') !== '0' ? 'coursebannershow' : 'coursebannerhide',
            'theme_epure'
        );
        $mobilenavs = [$option('', get_string('companysite', 'theme_epure', $sitemobilenav), $mobilenav),
            $option('show', get_string('coursebannershow', 'theme_epure'), $mobilenav),
            $option('hide', get_string('coursebannerhide', 'theme_epure'), $mobilenav)];
        $sitedark = (string) get_config('theme_epure', 'darkmode');
        $sitedark = get_string('darkmode' . (in_array($sitedark, ['auto', 'dark'], true) ? $sitedark : 'light'), 'theme_epure');
        $darkmodes = [$option('', get_string('companysite', 'theme_epure', $sitedark), $darkmode)];
        foreach (\theme_epure\company_style::DARK_MODES as $mode) {
            $darkmodes[] = $option($mode, get_string('darkmode' . $mode, 'theme_epure'), $darkmode);
        }
        $siteicons = get_string('activityicons' . \theme_epure\activity_icons::site(), 'theme_epure');
        $activityicons = [$option('', get_string('companysite', 'theme_epure', $siteicons), $icons)];
        foreach (\theme_epure\activity_icons::CHOICES as $choice) {
            $activityicons[] = $option($choice, get_string('activityicons' . $choice, 'theme_epure'), $icons);
        }
        $fonts = [$option('', get_string('companysite', 'theme_epure', $sitefont), $font)];
        foreach (\theme_epure\fonts::all() as $key => $definition) {
            $fonts[] = $option($key, $definition['family'], $font);
        }
        // The fonts uploaded: the one of the site when it has one, the one of the company.
        if (get_config('theme_epure', 'customfontregular')) {
            $fonts[] = $option(\theme_epure\fonts::CUSTOM, get_string('companyfontsite', 'theme_epure', $sitecustom), $font);
        }
        $fonts[] = $option(\theme_epure\company_style::COMPANY_FONT, get_string('companyfontown', 'theme_epure'), $font);
        // The other settings of the site a company can set instead: « As the site (…) », then the choices of the site.
        $select = function (string $name, array $choices, string $site, string $label = '') use ($settings, $option) {
            $current = self::posted($name, $settings[$name]);
            $options = [$option('', get_string('companysite', 'theme_epure', $choices[$site] ?? $site), $current)];
            foreach ($choices as $value => $text) {
                $options[] = $option((string) $value, $text, $current);
            }
            return ['name' => $name, 'label' => $label ?: get_string($name, 'theme_epure'), 'options' => $options];
        };
        $switch = fn(string $name, string $label = '') => $select($name, [
            'show' => get_string('companyswitchshow', 'theme_epure'),
            'hide' => get_string('companyswitchhide', 'theme_epure'),
        ], get_config('theme_epure', $name) !== '0' ? 'show' : 'hide', $label);
        $choices = function (string $name) use ($select) {
            $values = \theme_epure\company_style::CHOICES[$name];
            $site = (string) get_config('theme_epure', $name) ?: \theme_epure\company_style::CHOICE_DEFAULTS[$name];
            return $select($name, array_combine($values, array_map(
                fn($value) => get_string($name . $value, 'theme_epure'),
                $values
            )), $site);
        };
        $siteaccent = \theme_epure\palette::normalise(get_config('theme_epure', 'accentcolor'));

        // The status of the own accessibility statement of the company.
        $a11ystatus = \theme_epure\accessibility_statement::status($companyid) ?? 'unpublished';
        return [
            // What the saved custom CSS of the company does to the header, under IOMAD's field of the custom CSS.
            'cssreport' => self::css_report($companyid),
            // A site in another theme: its settings of Épure still apply to a company in Épure.
            'sitenotepure' => self::site_note(),
            // The palette of the colours of the company, in a live preview that follows them before they are saved.
            'palettelive' => \theme_epure\admin\palette_preview::live(
                'epure-palette-live',
                $brand ?: null,
                $accent ?: null,
                $header ?: ((string) get_config('theme_epure', 'headerstyle') ?: 'light'),
                ['brand' => '#id_epure_brandcolor', 'accent' => '#id_epure_accentcolor', 'header' => '#id_epure_headerstyle']
            ),
            'accentcolor' => $accent,
            'siteaccentcolor' => $siteaccent ?? ($brand ?: $sitebrand),
            'shapes' => [$choices('radius') + ['help' => get_string('radius_desc', 'theme_epure')]],
            'navigation' => [$choices('breadcrumb'), $switch('quicksearch'), $switch('activitynav'),
                $choices('mobileblocks'), $choices('mobiledashboard'),
                $choices('simpleview') + ['help' => get_string('simpleview_desc', 'theme_epure')]],
            'pages' => [$switch('catalogue'), $switch('sectionprogress'), $switch('mycoursesbyrole'),
                $switch('courseaccessibility')],
            'emails' => [$switch('emailbranding')],
            'login' => [$choices('loginlayout')],
            'logintexts' => array_map(fn($name) => [
                'name' => $name,
                'label' => get_string($name, 'theme_epure'),
                'value' => self::posted($name, $settings[$name]),
                'multiline' => $name === 'logintext',
                'placeholder' => trim((string) get_config('theme_epure', $name)),
            ], \theme_epure\company_style::LOGIN_FIELDS),
            'logoonbrand' => self::logo_onbrand_manager($companyid),
            'fontname' => self::posted('fontname', $settings['fontname']),
            'fontfiles' => [
                ['name' => 'fontregular', 'label' => get_string('customfontregular', 'theme_epure')]
                    + self::file_manager($companyid, 'fontregular', 'companyfontregular', self::FONT_OPTIONS),
                ['name' => 'fontbold', 'label' => get_string('customfontbold', 'theme_epure')]
                    + self::file_manager($companyid, 'fontbold', 'companyfontbold', self::FONT_OPTIONS),
            ],
            'brandcolor' => $brand,
            'sitebrandcolor' => $sitebrand,
            'headerstyles' => $headers,
            'fonts' => $fonts,
            'coursebanners' => $banners,
            'learnerdashboards' => $dashboards,
            'mobilenavs' => $mobilenavs,
            'darkmodes' => $darkmodes,
            'activityicons' => $activityicons,
            'certificateframe' => $companyid && \theme_epure\certificate_frame::available()
                ? ['preview' => \theme_epure\certificate_frame::preview($brand ?: $sitebrand)] : null,
            'footer' => array_map(fn($name) => [
                'name' => $name,
                'label' => get_string($name === 'footerlinks' ? 'footerlinksetting' : $name, 'theme_epure'),
                'value' => self::posted($name, $settings[$name]),
                'multiline' => in_array($name, ['footertext', 'footerlinks'], true),
                'editor' => $name === 'footertext',
                // The value of the site, used while the company has none.
                'placeholder' => trim((string) get_config('theme_epure', $name)),
            ], \theme_epure\company_style::FOOTER_FIELDS),
            // The own accessibility statement of the company, filled step by step on its page (an existing company).
            'a11ystatement' => $companyid ? [
                'url' => \theme_epure\accessibility_statement::edit_url(1, $companyid)->out(false),
                'status' => get_string('a11ystatus_' . $a11ystatus, 'theme_epure'),
            ] : null,
            'logocolours' => [
                'id' => 'epure-company-logocolours',
                'inputid' => 'id_epure_brandcolor',
                'logourl' => $logo ? $logo->out(false) : null,
                'help' => get_string('logocolours_company_help', 'theme_epure'),
                'none' => get_string('logocolours_company_none', 'theme_epure'),
            ],
        ];
    }

    /**
     * The value posted for a field, when the form is displayed again after an error.
     *
     * @param string $name Setting name, without prefix.
     * @param string $default Saved value.
     * @return string
     */
    protected static function posted(string $name, string $default): string {
        // The text of the footer is written in the editor: in HTML, cleaned when shown.
        return trim(optional_param(self::PREFIX . $name, $default, $name === 'footertext' ? PARAM_RAW : PARAM_TEXT));
    }

    /**
     * The note shown when the site does not use Épure: its settings of Épure still give the values of the fields left
     * to the site, and those this form does not offer.
     *
     * @return array|null The address of the settings of Épure of the site, empty for who cannot change them; null when
     *     the site uses Épure.
     */
    protected static function site_note(): ?array {
        global $CFG;
        if (\theme_epure\theme_use::is_epure($CFG->theme ?? '')) {
            return null;
        }
        $url = has_capability('moodle/site:config', \context_system::instance())
            ? (new \moodle_url('/admin/settings.php', ['section' => 'themesettingepure']))->out(false) : '';
        return ['url' => $url];
    }

    /**
     * The check of the contrast of the header painted by the saved custom CSS of the company.
     *
     * @param int $companyid Company edited, 0 for a new company.
     * @return string Plain text, empty when there is nothing to check.
     */
    protected static function css_report(int $companyid): string {
        // The theme does not add the custom CSS of the companies: then it paints nothing.
        if (get_config('theme_epure', 'iomadcompanycss') === '0') {
            return '';
        }
        // The table of the companies, whose name changed in IOMAD 5.1.
        $css = (string) (\theme_epure\iomad::company($companyid)->customcss ?? '');
        return $css === '' ? '' : \theme_epure\custom_header::report($css, true);
    }

    /** @var array Options of the file area of the logo for the brand-coloured header. */
    protected const LOGO_OPTIONS = ['subdirs' => 0, 'maxfiles' => 1, 'accepted_types' => ['.svg', '.png', '.webp', '.jpg']];

    /** @var array Options of the file areas of the font uploaded for the company. */
    protected const FONT_OPTIONS = ['subdirs' => 0, 'maxfiles' => 1, 'accepted_types' => ['.woff2', '.woff']];

    /**
     * File manager of the logo for the brand-coloured header, with the logo saved for the company.
     *
     * @param int $companyid Company edited, 0 for a new company.
     * @return array HTML of the file manager, and the draft area posted with the form.
     */
    protected static function logo_onbrand_manager(int $companyid): array {
        return self::file_manager($companyid, 'logoonbrand', 'companylogoonbrand', self::LOGO_OPTIONS);
    }

    /**
     * File manager of a file of the company (logo, font), with the file saved for it.
     *
     * @param int $companyid Company edited, 0 for a new company.
     * @param string $field Field of the draft area, without prefix.
     * @param string $area File area of the theme.
     * @param array $fileoptions Options of the file area.
     * @return array HTML of the file manager, and the draft area posted with the form.
     */
    protected static function file_manager(int $companyid, string $field, string $area, array $fileoptions): array {
        global $CFG, $PAGE;
        require_once($CFG->libdir . '/filelib.php');
        require_once($CFG->dirroot . '/repository/lib.php');
        require_once($CFG->libdir . '/form/filemanager.php');
        $context = \context_system::instance();

        // Displayed again after an error: the draft area posted keeps the files chosen.
        $draftid = optional_param(self::PREFIX . $field, 0, PARAM_INT);
        if (!$draftid) {
            // Without a draft area, Moodle creates one and copies the saved file into it.
            file_prepare_draft_area($draftid, $context->id, 'theme_epure', $area, $companyid ?: null, $fileoptions);
        }
        $options = (object) ($fileoptions + [
            'itemid' => $draftid,
            'maxbytes' => 0,
            'context' => $context,
            'return_types' => FILE_INTERNAL,
            'target' => 'id_epure_' . $field,
            'mainfile' => false,
        ]);
        $manager = new \form_filemanager($options);
        return ['html' => $PAGE->get_renderer('core', 'files')->render($manager), 'draftid' => $draftid];
    }

    /**
     * Saves the vocabulary posted with IOMAD's company form.
     *
     * @param int $companyid Company created or updated.
     * @return bool Whether vocabulary fields were posted and saved.
     */
    public static function save_from_request(int $companyid): bool {
        if (!$companyid || !optional_param(self::MARKER, 0, PARAM_BOOL) || !confirm_sesskey()) {
            return false;
        }
        $values = [];
        foreach (terms::LANGUAGES as $lang) {
            foreach (terms::company_concepts($companyid) as $concept) {
                $name = terms::setting($lang, $concept);
                $choice = optional_param(self::PREFIX . $name, '', PARAM_ALPHANUMEXT);
                if ($choice === '') {
                    continue;
                }
                $values[$name] = $choice;
                foreach (['singular', 'plural', 'gender'] as $suffix) {
                    $field = terms::setting($lang, $concept, $suffix);
                    $value = optional_param(self::PREFIX . $field, '', PARAM_TEXT);
                    $values[$field] = $suffix === 'gender' ? ($value === 'f' ? 'f' : 'm') : terms::clean_word($value);
                }
            }
        }
        company::save($companyid, $values);
        foreach (
            [
                'logoonbrand' => ['companylogoonbrand', self::LOGO_OPTIONS],
                'fontregular' => ['companyfontregular', self::FONT_OPTIONS],
                'fontbold' => ['companyfontbold', self::FONT_OPTIONS],
            ] as $field => [$area, $options]
        ) {
            if ($draftid = optional_param(self::PREFIX . $field, 0, PARAM_INT)) {
                $contextid = \context_system::instance()->id;
                file_save_draft_area_files($draftid, $contextid, 'theme_epure', $area, $companyid, $options);
                // Only the types of the area are kept (see company_style::allowed_file()).
                foreach (get_file_storage()->get_area_files($contextid, 'theme_epure', $area, $companyid, '', false) as $file) {
                    if (!\theme_epure\company_style::allowed_file($area, $file->get_filename())) {
                        $file->delete();
                    }
                }
            }
        }
        $posted = fn(array $names, string $type) => array_combine($names, array_map(
            fn($name) => optional_param(self::PREFIX . $name, '', $type),
            $names
        ));
        \theme_epure\company_style::save_settings($companyid, [
            'brandcolor' => optional_param(self::PREFIX . 'brandcolor', '', PARAM_TEXT),
            'accentcolor' => optional_param(self::PREFIX . 'accentcolor', '', PARAM_TEXT),
            'headerstyle' => optional_param(self::PREFIX . 'headerstyle', '', PARAM_ALPHA),
            'font' => optional_param(self::PREFIX . 'font', '', PARAM_ALPHANUMEXT),
            'fontname' => optional_param(self::PREFIX . 'fontname', '', PARAM_TEXT),
            'darkmode' => optional_param(self::PREFIX . 'darkmode', '', PARAM_ALPHA),
            'activityicons' => optional_param(self::PREFIX . 'activityicons', '', PARAM_ALPHA),
        ] + $posted(\theme_epure\company_style::SWITCHES, PARAM_ALPHA)
            + $posted(array_keys(\theme_epure\company_style::CHOICES), PARAM_ALPHA)
            + $posted(\theme_epure\company_style::LOGIN_FIELDS, PARAM_TEXT)
            + $posted(\theme_epure\company_style::FOOTER_FIELDS, PARAM_RAW));
        // Frame of the IOMAD certificates in the colour of the company, when asked for.
        if (optional_param(self::PREFIX . 'certificateframe', 0, PARAM_BOOL) && \theme_epure\certificate_frame::available()) {
            $brand = \theme_epure\palette::normalise(optional_param(self::PREFIX . 'brandcolor', '', PARAM_TEXT))
                ?? \theme_epure\palette::normalise(get_config('theme_epure', 'brandcolor'));
            \theme_epure\certificate_frame::install_after_request($companyid, $brand);
        }
        return true;
    }
}
