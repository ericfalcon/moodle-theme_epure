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

/**
 * Builds the demonstration site of Épure on a new Moodle: the theme and its settings, the accounts of the demo shown
 * on the login page, two entities, three courses with their activities and a learner already on the way, and the
 * locks that keep the visitors from breaking the demo between two resets.
 *
 * Usage, from the folder of this repository:
 *     php demo/setup.php --moodle=/var/www/moodle
 *
 * Then save the state of reference with demo/snapshot.sh, and reset it every hour with demo/reset.sh (demo/README.md).
 *
 * @package    theme_epure
 * @copyright  2026 Eric Falcon
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

define('CLI_SCRIPT', true);

// The folder of Moodle is an option of the script: it is read before config.php is included.
// phpcs:ignore moodle.Files.MoodleInternal.MoodleInternalGlobalState
$options = getopt('', ['moodle:', 'password::', 'texts', 'submissions', 'logo', 'admin', 'help']);
if (isset($options['help']) || empty($options['moodle'])) {
    echo "Builds the demonstration site of Épure on a new Moodle (4.5 to 5.3).\n\n"
        . "  php demo/setup.php --moodle=/path/to/moodle [--password=Demo-2026!]\n"
        . "  php demo/setup.php --moodle=/path/to/moodle --logo    (the logo of Épure and its blue only)\n"
        . "  php demo/setup.php --moodle=/path/to/moodle --texts   (the banner, the texts of the login page and the navigation)\n"
        . "  php demo/setup.php --moodle=/path/to/moodle --admin   (the account admin and its role, then --texts)\n"
        . "  php demo/setup.php --moodle=/path/to/moodle --submissions   (the work to grade of a demo built before 4 December)\n";
    exit(isset($options['help']) ? 0 : 1);
}
require(rtrim($options['moodle'], '/') . '/config.php');
require_once($CFG->libdir . '/clilib.php');
// The generators of the tests, which build the courses and the activities (Moodle 4.5 does not load testing_util by
// itself).
require_once($CFG->libdir . '/testing/generator/lib.php');
if (!class_exists('testing_util') && file_exists($CFG->libdir . '/testing/classes/util.php')) {
    require_once($CFG->libdir . '/testing/classes/util.php');
}
require_once($CFG->libdir . '/completionlib.php');
require_once($CFG->dirroot . '/cohort/lib.php');
require_once($CFG->dirroot . '/course/lib.php');

global $DB;

// Password of the accounts of the demo, shown on the login page.
$password = (string) ($options['password'] ?? 'Demo-2026!');

if (!core_component::get_component_directory('theme_epure') || !is_dir($CFG->dirroot . '/theme/epure')) {
    cli_error('Épure is not installed in this Moodle: install it first (Site administration › Notifications).');
}

// The texts that tell the visitors how to try the demo: the banner of every page, at every width of screen (the
// accounts there too: the login page shows its text beside the form on a computer only), clear of the button « Aa »
// at its right; the text of the login page, a plain text (format_string).
// Under the fixed header of the pages after the login (60 px, as Moodle places its messages of debugging there); the
// login page has no header. It stays fixed there while the page scrolls, whatever element of the page scrolls (Moodle
// 5.3 changed them), and the page keeps its height free: a script measures it, again when the text wraps or grows
// (« Aa »). The elements the keyboard focuses stay clear of it (WCAG 2.4.11). On phones, a shorter text. On a computer,
// it stays between the course index and the drawer of the blocks when they are open (they would hide its ends). On the
// login page, the banner is as high as the button « Aa » fixed in its corner, which stays inside it. On phones with a
// large text chosen in « Aa » (150 % and more), it scrolls with the page: fixed, it covered half of the screen.
$banner = '<style>body:not(.pagelayout-login) .epure-demo-banner { position: fixed; top: 60px; left: 0; right: 0; '
    . 'z-index: 998; } body:not(.pagelayout-login) { padding-top: var(--epure-demo-banner, 0px); } '
    . 'html:has(body:not(.pagelayout-login) .epure-demo-banner) { scroll-padding-top: calc(76px + '
    . 'var(--epure-demo-banner, 0px)); } @media (min-width: 992px) { body:has(#page.show-drawer-left) '
    . '.epure-demo-banner { left: 285px; } body:has(#page.show-drawer-right) .epure-demo-banner { right: 315px; } }'
    . 'body.pagelayout-login .epure-demo-banner { display: flex; align-items: center; justify-content: center; '
    . 'min-height: 4.25rem; }'
    . '@media (max-width: 767.98px) { html:is(.epure-a11y-text-150, .epure-a11y-text-175, .epure-a11y-text-200) '
    . 'body:not(.pagelayout-login) .epure-demo-banner { position: static; margin-top: 60px !important; '
    . 'padding-right: 1rem !important; } }'
    . '</style>'
    . '<div class="epure-demo-banner alert alert-info text-center m-0 rounded-0" role="note" '
    . 'style="padding: .5rem 4.5rem .5rem 1rem">'
    . '<span class="d-md-none"><strong>Demo:</strong> <strong>learner</strong>, <strong>teacher</strong>, '
    . '<strong>manager</strong> or <strong>admin</strong>, password <strong>' . s($password) . '</strong></span>'
    . '<span class="d-none d-md-inline"><strong>Demonstration of the Épure theme.</strong> Log in as '
    . '<strong>learner</strong>, <strong>teacher</strong>, <strong>manager</strong> or <strong>admin</strong>, password '
    . '<strong>' . s($password)
    . '</strong>. Everything is reset every hour, on the hour. '
    . '<a href="https://moodle.org/plugins/theme_epure">Get Épure on moodle.org</a></span></div>'
    . '<script>(() => { const banner = document.querySelector(".epure-demo-banner"); const root = document.documentElement;'
    . ' const fit = () => root.style.setProperty("--epure-demo-banner", '
    . 'getComputedStyle(banner).position === "fixed" ? banner.offsetHeight + "px" : "0px");'
    . ' fit(); new ResizeObserver(fit).observe(banner); window.addEventListener("resize", fit); })();</script>';

// The navigation: Home and My courses beside the Dashboard (off on a new Moodle 5.3), and a home page that presents
// the courses of the demo.
$navigation = [
    'enablemyhome' => 1,
    'enabledashboard' => 1,
    'enablemycourses' => 1,
    'frontpage' => (string) FRONTPAGEALLCOURSELIST,
    'frontpageloggedin' => FRONTPAGEENROLLEDCOURSELIST . ',' . FRONTPAGEALLCOURSELIST,
];
$sitesummary = '<p>Welcome to the demonstration of <strong>Épure</strong>, a modern and accessible theme for Moodle and '
    . 'IOMAD. Log in as a learner, a teacher or a manager to try it, and use « Aa » to change the display.</p>';
$logintext = 'Demo accounts: learner (a course to continue, a deadline), teacher (edit mode, the guide « Accessibility '
    . 'of the course », work to grade), manager (the management dashboard) and admin (the settings of Épure), password '
    . $password . '. Try « Aa » at '
    . 'the top right of each page: text size, fonts, dark mode, yellow on black, reading aloud.';
// The logo of Épure (the one of its page in the Moodle Plugins directory), in the header, on the login page, on phones
// and as the icon of the tab; the brand colour is its blue (#2a62b5: 6.0:1 with white, as the former #0b6e75).
$brandcolor = '#2a62b5';
$installlogo = function () use ($DB, $brandcolor): void {
    $fs = get_file_storage();
    $context = context_system::instance();
    foreach (['logo', 'logoonbrand', 'logomobile', 'favicon'] as $setting) {
        $fs->delete_area_files($context->id, 'theme_epure', $setting);
        $fs->create_file_from_pathname(['contextid' => $context->id, 'component' => 'theme_epure', 'filearea' => $setting,
            'itemid' => 0, 'filepath' => '/', 'filename' => 'epure.png'], __DIR__ . '/logo.png');
        set_config($setting, '/epure.png', 'theme_epure');
    }
    set_config('brandcolor', $brandcolor, 'theme_epure');
    // The entity « Health and safety » keeps the colours of the site.
    $health = $DB->get_record('course_categories', ['idnumber' => 'DEMO-HS']);
    if ($health) {
        \theme_epure\entity::save((int) $health->id, ['brandcolor' => $brandcolor]
            + \theme_epure\entity::settings((int) $health->id));
    }
};
// The locks of the demo, by role (applied by the build, and by --admin to the role of the account admin).
$locks = [
    // Nobody changes a password, a profile or private files, nor writes a script in a text (only the administrators of
    // the site keep moodle/site:trustcontent: the texts of the visitors are cleaned).
    'user' => ['moodle/user:changeownpassword', 'moodle/user:editownprofile', 'moodle/user:manageownfiles',
        'moodle/site:trustcontent'],
    'manager' => ['moodle/user:update', 'moodle/user:create', 'moodle/user:delete', 'moodle/user:loginas',
        'moodle/course:delete', 'moodle/role:assign', 'moodle/role:manage', 'moodle/role:override',
        'moodle/site:uploadusers', 'moodle/cohort:manage', 'moodle/restore:restorecourse', 'moodle/course:reset'],
    'editingteacher' => ['moodle/course:reset', 'moodle/restore:restorecourse', 'moodle/restore:restoretargetimport',
        'moodle/course:changefullname', 'moodle/course:changeshortname', 'moodle/course:changecategory'],
];
$lock = function (string $role) use ($DB, $locks): void {
    $roleid = (int) $DB->get_field('role', 'id', ['shortname' => $role], MUST_EXIST);
    $system = context_system::instance();
    foreach ($locks[$role === 'demoadmin' ? 'manager' : $role] as $capability) {
        if (get_capability_info($capability)) {
            assign_capability($capability, CAP_PROHIBIT, $roleid, $system->id, true);
        }
    }
};
// The account admin of the visitors: not an administrator of the site, but a role of its own, « Demo administrator »,
// at the level of the site: what the manager can, with the same locks, and the settings of Épure
// (theme/epure:configure: the appearance, the vocabulary, the entities, the statement of accessibility). The rest of the
// administration (the server, the plugins, the roles, the accounts) stays out of reach. An account admin of the site
// that is not the one of the demo (the administrator who installed Moodle) is never touched: its password would be
// shown to everybody.
$installadmin = function () use ($DB, $CFG, $password, $lock): void {
    if (!get_capability_info('theme/epure:configure')) {
        cli_error('This version of Épure has no capability theme/epure:configure: update Épure (1.59.0 or later) first.');
    }
    $admin = $DB->get_record('user', ['username' => 'admin', 'deleted' => 0, 'mnethostid' => $CFG->mnet_localhost_id]);
    if ($admin && ($admin->idnumber !== 'epure-demo-admin' || is_siteadmin($admin))) {
        cli_error('The account admin of this site is not the one of the demo (the administrator who installed Moodle?): '
            . 'its password would be shown to everybody. Rename it (Site administration › Users), then run this again.');
    }
    if (!$admin) {
        $admin = testing_util::get_data_generator()->create_user(['username' => 'admin', 'password' => $password,
            'idnumber' => 'epure-demo-admin', 'firstname' => 'Demo', 'lastname' => 'Administrator',
            'email' => 'admin@demo.invalid', 'city' => 'Lyon', 'country' => 'FR']);
    } else {
        update_internal_user_password($admin, $password);
    }
    $system = context_system::instance();
    $roleid = (int) $DB->get_field('role', 'id', ['shortname' => 'demoadmin']);
    if (!$roleid) {
        $roleid = create_role('Demo administrator', 'demoadmin', 'The account admin of the demonstration: what the '
            . 'manager can, and the settings of Épure.', 'manager');
        foreach (get_default_capabilities('manager') as $capability => $permission) {
            assign_capability($capability, $permission, $roleid, $system->id, true);
        }
        set_role_contextlevels($roleid, [CONTEXT_SYSTEM]);
    }
    assign_capability('theme/epure:configure', CAP_ALLOW, $roleid, $system->id, true);
    $lock('demoadmin');
    $lock('user');
    role_assign($roleid, $admin->id, $system->id);
};
if (isset($options['admin'])) {
    \core\session\manager::set_user(get_admin());
    $installadmin();
    purge_all_caches();
    mtrace('The account admin and its role are ready (password ' . $password . '). Update the texts (--texts), then '
        . 'save the state of reference again: demo/snapshot.sh.');
    exit(0);
}
// The work to grade of a demo built before 4 December 2026, whose submissions stayed empty: made again, submitted.
if (isset($options['submissions'])) {
    \core\session\manager::set_user(get_admin());
    require_once($CFG->dirroot . '/mod/assign/locallib.php');
    $assigns = testing_util::get_data_generator()->get_plugin_generator('mod_assign');
    $learners = $DB->get_records_list('user', 'username', ['learner2', 'learner3', 'learner4', 'learner5', 'learner6']);
    foreach (['Risk assessment of your workplace', 'Plan a team meeting'] as $name) {
        $assign = $DB->get_record('assign', ['name' => $name], '*', IGNORE_MULTIPLE);
        if (!$assign) {
            continue;
        }
        $DB->set_field('assign', 'submissiondrafts', 0, ['id' => $assign->id]);
        $DB->delete_records('assignsubmission_onlinetext', ['assignment' => $assign->id]);
        $DB->delete_records('assign_submission', ['assignment' => $assign->id]);
        $cm = get_coursemodule_from_instance('assign', $assign->id, 0, false, MUST_EXIST);
        foreach ($learners as $user) {
            $assigns->create_submission(['userid' => $user->id, 'cmid' => $cm->id,
                'onlinetext' => '<p>My answer, ready to be graded.</p>', 'status' => ASSIGN_SUBMISSION_STATUS_SUBMITTED]);
        }
    }
    purge_all_caches();
    mtrace('The submissions to grade are made again. Save the state of reference again: demo/snapshot.sh.');
    exit(0);
}
if (isset($options['logo'])) {
    $installlogo();
    theme_reset_all_caches();
    purge_all_caches();
    mtrace('The logo of Épure and its blue are set. Save the state of reference again: demo/snapshot.sh.');
    exit(0);
}
if (isset($options['texts'])) {
    set_config('additionalhtmltopofbody', $banner);
    set_config('logintext', $logintext, 'theme_epure');
    foreach ($navigation as $name => $value) {
        set_config($name, $value);
    }
    $DB->set_field('course', 'summary', $sitesummary, ['id' => SITEID]);
    purge_all_caches();
    mtrace('The banner, the texts of the login page and the navigation are updated. Save the state of reference again: '
        . 'demo/snapshot.sh.');
    exit(0);
}
if ($DB->record_exists('course', ['shortname' => 'DEMO-SAFETY'])) {
    cli_error('The demo is already built on this site. Reset it with demo/reset.sh, or start again from a new Moodle.');
}

\core\session\manager::set_user(get_admin());
$gen = testing_util::get_data_generator();
$system = context_system::instance();
$sectiontabs = (bool) core_component::get_component_directory('format_sectiontabs');
$everyelement = file_get_contents(__DIR__ . '/../tests/fixtures/every_element.html');
$step = fn(string $text) => mtrace('- ' . $text);

// The site: Épure, completion, no self-registration; the banner of the resets on every page.
$step('Site settings');
$DB->set_field('course', 'fullname', 'Épure — demo', ['id' => SITEID]);
$DB->set_field('course', 'shortname', 'Épure demo', ['id' => SITEID]);
$DB->set_field('course', 'summary', $sitesummary, ['id' => SITEID]);
foreach ($navigation as $name => $value) {
    set_config($name, $value);
}
foreach (
    [
        'theme' => 'epure',
        'enablecompletion' => 1,
        'enableavailability' => 1,
        'registerauth' => '',
        'guestloginbutton' => 0,
        'allowuserthemes' => 0,
        'allowcoursethemes' => 0,
        'maxbytes' => 2 * 1024 * 1024,
        'additionalhtmltopofbody' => $banner,
    ] as $name => $value
) {
    set_config($name, $value);
}

// The theme: a brand colour, the features that show it best, the statement of accessibility.
$step('Settings of Épure');
foreach (
    [
        'brandcolor' => $brandcolor,
        'accentcolor' => '#c2410c',
        'headerstyle' => 'brand',
        'loginlayout' => 'split',
        'logintagline' => 'A modern, accessible theme for Moodle and IOMAD.',
        'logintext' => $logintext,
        'mysummary' => 1,
        'courseaccessibility' => 1,
        'a11ystatus' => 'partial',
        'a11yentity' => 'Épure demo',
        'footertext' => 'Demonstration of the Épure theme. Reset every hour.',
    ] as $name => $value
) {
    set_config($name, $value, 'theme_epure');
}
$installlogo();

// The locks: nobody changes a password, a profile or another account, nor deletes or empties a course.
$step('Locks of the demo');
$roles = $DB->get_records_menu('role', null, '', 'shortname, id');
foreach (array_keys($locks) as $role) {
    $lock($role);
}

// The accounts of the demo, and learners to fill the participants, the grades and the work to grade.
$step('Accounts');
$account = fn(string $username, string $firstname, string $lastname) => $gen->create_user([
    'username' => $username, 'password' => $password, 'firstname' => $firstname, 'lastname' => $lastname,
    'email' => $username . '@demo.invalid', 'city' => 'Lyon', 'country' => 'FR',
]);
$learner = $account('learner', 'Camille', 'Martin');
$teacher = $account('teacher', 'Paul', 'Durand');
$manager = $account('manager', 'Sophie', 'Bernard');
role_assign($roles['manager'], $manager->id, $system->id);
$installadmin();
$others = [];
foreach (
    [['Léa', 'Petit'], ['Hugo', 'Moreau'], ['Inès', 'Lefebvre'], ['Lucas', 'Garcia'], ['Chloé', 'Roux'],
        ['Nathan', 'Fournier'], ['Emma', 'Girard'], ['Tom', 'Bonnet']] as $index => [$firstname, $lastname]
) {
    $others[] = $account('learner' . ($index + 2), $firstname, $lastname);
}

// Two entities: a category with an appearance of its own, the learners of its cohort in its colours elsewhere.
$step('Entities');
$health = $gen->create_category(['name' => 'Health and safety', 'idnumber' => 'DEMO-HS']);
$management = $gen->create_category(['name' => 'Management', 'idnumber' => 'DEMO-MG']);
$cohort = $gen->create_cohort(['contextid' => $system->id, 'name' => 'Health and safety staff', 'idnumber' => 'DEMO-HS']);
foreach (array_merge([$learner], $others) as $user) {
    cohort_add_member($cohort->id, $user->id);
}
\theme_epure\entity::save((int) $health->id, ['brandcolor' => $brandcolor, 'cohorts' => [$cohort->id],
    'logintagline' => 'Health and safety training']);
\theme_epure\entity::save((int) $management->id, ['brandcolor' => '#6d28d9', 'accentcolor' => '#b45309',
    'headerstyle' => 'gradient']);

// The courses: Topics, Section tabs (else Topics) and Weeks.
$step('Courses' . ($sectiontabs ? ' (Section tabs installed)' : ' (Section tabs not installed: Topics instead)'));
$summary = '<p>A course of the demonstration of Épure.</p>';
$safety = $gen->create_course(['category' => $health->id, 'fullname' => 'Safety at work', 'shortname' => 'DEMO-SAFETY',
    'format' => 'topics', 'numsections' => 4, 'enablecompletion' => 1, 'summary' => $summary . '<p>Risks, protective '
    . 'equipment and what to do in an emergency.</p>', 'showcompletionconditions' => 1]);
$firstaid = $gen->create_course(['category' => $health->id, 'fullname' => 'First aid', 'shortname' => 'DEMO-FIRSTAID',
    'format' => $sectiontabs ? 'sectiontabs' : 'topics', 'numsections' => 4, 'enablecompletion' => 1,
    'summary' => $summary . '<p>' . ($sectiontabs ? 'In the course format Section tabs: a tab for each section.'
    : 'The actions that save a life.') . '</p>']);
$team = $gen->create_course(['category' => $management->id, 'fullname' => 'Managing a team', 'shortname' => 'DEMO-TEAM',
    'format' => 'weeks', 'numsections' => 4, 'startdate' => strtotime('monday this week'), 'enablecompletion' => 1,
    'summary' => $summary . '<p>In the colours of the entity Management.</p>']);

$sections = [
    $safety->id => ['Before you start', 'The risks', 'Protective equipment', 'In an emergency'],
    $firstaid->id => ['Assess the situation', 'Protect and alert', 'The actions that save', 'Final assessment'],
    $team->id => [],
];
foreach ($sections as $courseid => $names) {
    foreach ($names as $number => $name) {
        $DB->set_field('course_sections', 'name', $name, ['course' => $courseid, 'section' => $number + 1]);
    }
}
$DB->set_field('course_sections', 'summary', '<p>Each section ends with a short activity: tick it when it is done, '
    . 'or let the activity tick it for you.</p>', ['course' => $safety->id, 'section' => 1]);

foreach ([$safety, $firstaid, $team] as $course) {
    $gen->enrol_user($teacher->id, $course->id, 'editingteacher');
    foreach (array_merge([$learner], $others) as $user) {
        $gen->enrol_user($user->id, $course->id, 'student');
    }
}

// The activities.
$step('Activities');
$module = fn(string $name, stdClass $course, int $section, array $fields = []) => $gen->create_module(
    $name,
    ['course' => $course->id, 'section' => $section, 'completion' => COMPLETION_TRACKING_MANUAL] + $fields
);
$welcome = $module('page', $safety, 1, ['name' => 'Welcome', 'intro' => '<p>How this course works.</p>',
    'content' => '<p>Welcome to this course. Each section takes about twenty minutes.</p>']);
$formatting = $module('page', $safety, 1, ['name' => 'Formatting examples', 'intro' => '',
    'content' => $everyelement]);
$risks = $module('book', $safety, 2, ['name' => 'The risks of the workplace']);
$equipment = $module('url', $safety, 3, ['name' => 'Protective equipment (video)',
    'externalurl' => 'https://moodle.org/', 'completion' => COMPLETION_TRACKING_MANUAL]);
$forum = $module('forum', $safety, 3, ['name' => 'Questions about the equipment', 'intro' => '<p>Ask here.</p>']);
$assessment = $module('assign', $safety, 4, ['name' => 'Risk assessment of your workplace',
    'intro' => '<p>Describe three risks of your workplace and how you reduce them.</p>',
    'duedate' => strtotime('+3 days 17:00'), 'assignsubmission_onlinetext_enabled' => 1, 'submissiondrafts' => 0, 'grade' => 20]);
$quiz = $module('quiz', $safety, 4, ['name' => 'Final quiz', 'intro' => '<p>Five minutes, as many tries as you need.</p>',
    'grade' => 10]);
$module('page', $firstaid, 1, ['name' => 'The three steps', 'content' => '<p>Protect, alert, rescue.</p>']);
$module('glossary', $firstaid, 2, ['name' => 'Words of first aid']);
$module('lesson', $firstaid, 3, ['name' => 'The recovery position']);
$module('quiz', $firstaid, 4, ['name' => 'First aid quiz']);
$module('page', $team, 1, ['name' => 'Your role as a manager', 'content' => '<p>What your team expects from you.</p>']);
$teamwork = $module('assign', $team, 2, ['name' => 'Plan a team meeting', 'intro' => '<p>An agenda of five points.</p>',
    'duedate' => strtotime('-2 days 17:00'), 'assignsubmission_onlinetext_enabled' => 1, 'submissiondrafts' => 0, 'grade' => 10]);
$module('forum', $team, 3, ['name' => 'Share a good practice']);

// The questions of the final quiz, when the generator of the questions can make them on this version of Moodle.
try {
    // By the type of question itself: the generator of the questions needs PHPUnit, absent from a site.
    require_once($CFG->dirroot . '/mod/quiz/locallib.php');
    require_once($CFG->libdir . '/questionlib.php');
    $context = context_module::instance($quiz->cmid);
    // Created when missing: by question_get_default_category() from Moodle 5.0, by question_make_default_categories()
    // on Moodle 4.5.
    $category = question_get_default_category($context->id, true) ?: question_make_default_categories([$context]);
    $quizrecord = $DB->get_record('quiz', ['id' => $quiz->id], '*', MUST_EXIST);
    $truefalse = question_bank::get_qtype('truefalse');
    foreach (
        [
        ['Gloves', 'Protective gloves are needed to handle cleaning products.', 1],
        ['Exits', 'An emergency exit may be locked during working hours.', 0],
        ['Alarm', 'When the fire alarm rings, you leave by the nearest exit without your belongings.', 1],
        ] as [$name, $text, $answer]
    ) {
        $question = (object) ['category' => $category->id, 'qtype' => 'truefalse', 'createdby' => get_admin()->id];
        $form = (object) [
            'category' => $category->id . ',' . $context->id, 'name' => $name, 'defaultmark' => 1, 'penalty' => 1,
            'questiontext' => ['text' => '<p>' . $text . '</p>', 'format' => FORMAT_HTML],
            'generalfeedback' => ['text' => '', 'format' => FORMAT_HTML], 'correctanswer' => $answer,
            'feedbacktrue' => ['text' => '', 'format' => FORMAT_HTML],
            'feedbackfalse' => ['text' => '', 'format' => FORMAT_HTML],
            'showstandardinstruction' => 0, 'status' => \core_question\local\bank\question_version_status::QUESTION_STATUS_READY,
        ];
        $question = $truefalse->save_question($question, $form);
        quiz_add_quiz_question($question->id, $quizrecord);
    }
    \mod_quiz\quiz_settings::create($quiz->id)->get_grade_calculator()->recompute_quiz_sumgrades();
} catch (Throwable $e) {
    // The saving of a question works in a transaction: undone, for the rest of the demo to be saved.
    if ($DB->is_transaction_started()) {
        $DB->force_transaction_rollback();
    }
    $step('Questions of the quiz not made (' . $e->getMessage() . '): add them by hand.');
}

// The life of the courses: the learner on the way, the others too, posts, work to grade.
$step('Progress, posts and submissions');
$cm = fn(stdClass $module) => get_fast_modinfo($module->course)->get_cm($module->cmid);
$completion = new completion_info($safety);
foreach ([$welcome, $formatting, $risks] as $done) {
    $completion->update_state($cm($done), COMPLETION_COMPLETE, $learner->id);
}
foreach ($others as $index => $user) {
    foreach (array_slice([$welcome, $formatting, $risks, $equipment], 0, 1 + $index % 4) as $done) {
        $completion->update_state($cm($done), COMPLETION_COMPLETE, $user->id);
    }
}
$now = time();
foreach (
    [
        [$learner, $safety, $now - HOURSECS],
        [$learner, $firstaid, $now - 3 * DAYSECS],
        [$teacher, $safety, $now],
    ] as [$user, $course, $time]
) {
    $DB->insert_record('user_lastaccess', ['userid' => $user->id, 'courseid' => $course->id, 'timeaccess' => $time]);
}
try {
    $forums = $gen->get_plugin_generator('mod_forum');
    $forums->create_discussion(['course' => $safety->id, 'forum' => $forum->id, 'userid' => $others[0]->id,
        'name' => 'Gloves for chemicals?', 'message' => '<p>Which gloves should we wear for cleaning products?</p>']);
    $forums->create_discussion(['course' => $safety->id, 'forum' => $forum->id, 'userid' => $teacher->id,
        'name' => 'Welcome to the forum', 'message' => '<p>Ask your questions here: I answer within a day.</p>']);
} catch (Throwable $e) {
    $step('Posts not made (' . $e->getMessage() . ').');
}
try {
    require_once($CFG->dirroot . '/mod/assign/locallib.php');
    $assigns = $gen->get_plugin_generator('mod_assign');
    foreach (array_slice($others, 0, 5) as $user) {
        foreach ([$assessment, $teamwork] as $assign) {
            $assigns->create_submission(['userid' => $user->id, 'cmid' => $assign->cmid,
                'onlinetext' => '<p>My answer, ready to be graded.</p>', 'status' => ASSIGN_SUBMISSION_STATUS_SUBMITTED]);
        }
    }
} catch (Throwable $e) {
    $step('Submissions not made (' . $e->getMessage() . ').');
}

foreach ([$safety, $firstaid, $team] as $course) {
    rebuild_course_cache($course->id, true);
}
purge_all_caches();
mtrace("\nThe demo is built. Accounts: learner, teacher, manager, admin (password {$password}).");
mtrace('Now save its state of reference: demo/snapshot.sh (see demo/README.md).');
