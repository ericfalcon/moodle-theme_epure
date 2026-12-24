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

use core_course\external\course_summary_exporter;

/**
 * Data of the « My courses » page of Épure: the courses of the user split by role.
 *
 * In the courses the user teaches (they can see all the grades), the card shows the participants,
 * the assignments to grade, the learners active this week, and links to the participants, the
 * grades and the settings. In the courses the user takes, the card shows the progress, the next
 * activity to do (« Continue »), the next deadline, and whether the course is completed.
 *
 * @package    theme_epure
 * @copyright  2026 Eric Falcon
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class mycourses {
    /** @var string Role of a user who teaches a course. */
    public const TEACHING = 'teaching';

    /** @var string User preference: the courses the user teaches as cards or as a table. */
    public const VIEW_PREFERENCE = 'theme_epure_mycourses_view';

    /** @var bool Whether the page by role is drawn on the page already. */
    protected static bool $drawn = false;

    /**
     * Whether the page by role may be drawn here: once per page. Several blocks « My courses » can be on the page (IOMAD
     * adds its own, sometimes twice); the first one draws it, the others stay empty, and Moodle does not show them.
     *
     * @return bool
     */
    public static function claim(): bool {
        if (self::$drawn && !(defined('PHPUNIT_TEST') && PHPUNIT_TEST)) {
            return false;
        }
        self::$drawn = true;
        return true;
    }

    /** @var int Without opening the course for this long, a learner is to follow up (two weeks). */
    public const FOLLOW_UP = 2 * WEEKSECS;

    /** @var string Role of a user who takes a course. */
    public const LEARNING = 'learning';

    /**
     * Whether the user teaches a course: their roles let them see the grades of all the participants.
     *
     * A site administrator has every capability everywhere: they teach a course unless they take it as a learner, so
     * that an administrator enrolled as a learner, or who switched to the role of a learner, sees the course as the
     * learners do.
     *
     * @param \context_course $context Course context.
     * @param int $userid User.
     * @return bool
     */
    public static function is_teaching(\context_course $context, int $userid): bool {
        global $USER;
        if (has_capability('moodle/grade:viewall', $context, $userid, false)) {
            return true;
        }
        // A role switched to in the course (« Switch role to… ») is the role of the user there, as it is for Moodle.
        if ((int) $USER->id === $userid && is_role_switched($context->instanceid)) {
            return false;
        }
        return is_siteadmin($userid) && !is_enrolled($context, $userid, '', true);
    }

    /**
     * Context of the template theme_epure/mycourses.
     *
     * @param \renderer_base $output Renderer, for the generated course images.
     * @param int|null $userid User, the current one by default.
     * @param array $iomad With IOMAD's « My courses » block: available (courses the user can start,
     *     each with id, fullname, url, image) and downloadcerts (address to download the certificates).
     * @return array
     */
    public static function export(\renderer_base $output, ?int $userid = null, array $iomad = []): array {
        global $USER, $DB;
        $userid = $userid ?? (int) $USER->id;
        $user = \core_user::get_user($userid);

        // The revision of the course keys the progress kept in the caches, that of Épure and that of Moodle; whether
        // the completion is tracked, for the table of the courses the user teaches.
        $courses = enrol_get_all_users_courses($userid, true, 'cacherev, enablecompletion, format');
        $favourites = [];
        $service = \core_favourites\service_factory::get_service_for_user_context(\context_user::instance($userid));
        foreach ($service->find_favourites_by_type('core_course', 'courses') as $favourite) {
            $favourites[(int) $favourite->itemid] = true;
        }
        $lastaccess = $DB->get_records_menu('user_lastaccess', ['userid' => $userid], '', 'courseid, timeaccess');
        // IOMAD: the courses of the company the user works in, as IOMAD's « My courses »; or, with the setting « All
        // the companies », all their courses, those of their other companies with the name of the company, where
        // they open ({@see hook_callbacks::follow_course_company()}).
        $companyid = (int) $USER->id === $userid ? iomad::my_companyid() : 0;
        $othercompanies = array_flip(iomad::other_company_courses($userid, array_keys($courses), $companyid));
        $allcompanies = (bool) get_config('theme_epure', 'iomadallcourses');
        $companynames = [];

        $sections = [self::TEACHING => [], self::LEARNING => []];
        $a11ycourses = [];
        foreach ($courses as $course) {
            // Courses the user hid from « My courses » stay hidden.
            if (
                get_user_preferences('block_myoverview_hidden_course_' . $course->id, 0, $userid)
                || (isset($othercompanies[$course->id]) && !$allcompanies)
            ) {
                continue;
            }
            $context = \context_course::instance($course->id);
            // A hidden course stays hidden to whoever cannot see hidden courses, as in Moodle's « My courses ».
            if (!$course->visible && !has_capability('moodle/course:viewhiddencourses', $context, $userid)) {
                continue;
            }
            $teaching = self::is_teaching($context, $userid);
            $card = self::card($course, $context, $output, $user, $teaching);
            // The courses whose guide « Accessibility of the course » the user can open: their score in the table.
            if ($teaching && course_accessibility::can_use($context)) {
                $a11ycourses[] = (int) $course->id;
            }
            $card['favourite'] = isset($favourites[$course->id]);
            $card['lastaccess'] = (int) ($lastaccess[$course->id] ?? 0);
            if (isset($othercompanies[$course->id])) {
                $other = iomad::course_company($userid, (int) $course->id);
                $companynames[$other] ??= ($company = iomad::company($other)) ? format_string($company->name) : null;
                $card['company'] = $companynames[$other];
            }
            $sections[$teaching ? self::TEACHING : self::LEARNING][] = $card;
        }

        // The scores of accessibility of the courses taught, as the management dashboard keeps them: read in the
        // background ({@see accessibility_scores}), never at the display of the page.
        $scores = accessibility_scores::of_courses($a11ycourses);
        foreach ($sections[self::TEACHING] as $i => $card) {
            $sections[self::TEACHING][$i] += self::accessibility($card, $scores, in_array((int) $card['id'], $a11ycourses, true));
        }

        // Starred courses first, then the most recently visited, then by name.
        $sort = fn($a, $b) => [$b['favourite'], $b['lastaccess'], $a['sortname']]
            <=> [$a['favourite'], $a['lastaccess'], $b['sortname']];
        $coursesword = get_string('courses');
        $result = [];
        foreach ([self::TEACHING, self::LEARNING] as $role) {
            if (!$sections[$role]) {
                continue;
            }
            usort($sections[$role], $sort);
            $section = [
                'role' => $role,
                'title' => get_string('mycourses_' . $role, 'theme_epure', $coursesword),
                'courses' => $sections[$role],
                'count' => count($sections[$role]),
            ];
            // The courses the user teaches: as cards or as a table, the choice of the user, which they can download.
            if ($role === self::TEACHING) {
                $table = get_user_preferences(self::VIEW_PREFERENCE, 'cards', $userid) === 'table';
                $section += [
                    'teachingview' => true,
                    'tableview' => $table,
                    'cardsview' => !$table,
                    'hascompletioncolumn' => (bool) array_filter(array_column($sections[$role], 'hascompletion')),
                    'hasa11ycolumn' => (bool) array_filter(array_column($sections[$role], 'a11yguide')),
                    'downloadselector' => $output->download_dataformat_selector(
                        get_string('mycourses_download', 'theme_epure'),
                        new \moodle_url('/theme/epure/mycourses_download.php')
                    ),
                ];
            }
            $result[] = $section;
        }
        // The role of the user on each card only when they have several: a learner who teaches no course does not read
        // « Student » on each of their cards, which tells nothing apart.
        if (count($result) < 2) {
            foreach ($result as $i => $section) {
                foreach ($section['courses'] as $j => $card) {
                    $result[$i]['courses'][$j]['rolename'] = '';
                }
            }
        }
        // IOMAD: the courses the user can start (company courses, licences), not enrolled yet.
        $available = [];
        foreach ($iomad['available'] ?? [] as $course) {
            $course = (object) $course;
            $name = format_string($course->fullname);
            $available[] = [
                'id' => (int) $course->id,
                'name' => $name,
                'sortname' => \core_text::strtolower($name),
                'url' => (string) $course->url,
                'image' => (string) $course->image,
                'category' => (string) ($course->coursecategory ?? ''),
                'status' => 'available',
                'available' => true,
                'rolename' => get_string('mycourses_availablebadge', 'theme_epure'),
            ];
        }
        if ($available) {
            $result[] = [
                'role' => 'available',
                'title' => get_string('mycourses_available', 'theme_epure', $coursesword),
                'courses' => $available,
                'count' => count($available),
            ];
        }

        return [
            'downloadcerts' => $iomad['downloadcerts'] ?? null,
            'sections' => $result,
            'showheadings' => count($result) > 1,
            'hascourses' => !empty($result),
            'catalogueurl' => (new \moodle_url('/course/index.php'))->out(false),
            'filters' => [
                ['value' => 'all', 'label' => get_string('all', 'block_myoverview'), 'selected' => true],
                ['value' => 'inprogress', 'label' => get_string('inprogress', 'block_myoverview'), 'selected' => false],
                ['value' => 'future', 'label' => get_string('future', 'block_myoverview'), 'selected' => false],
                ['value' => 'past', 'label' => get_string('past', 'block_myoverview'), 'selected' => false],
            ],
        ];
    }

    /**
     * The score of accessibility of a course taught, for its column in the table: its percentage and its blocking
     * mistakes, linked to its guide; not read yet, said so.
     *
     * @param array $card Card of the course.
     * @param \stdClass[] $scores Scores by course ({@see accessibility_scores::of_courses()}).
     * @param bool $guide Whether the user can open its guide.
     * @return array a11yguide, a11yscore (null when not read), a11yblocking, a11ytext, a11yurl, a11ysort.
     */
    protected static function accessibility(array $card, array $scores, bool $guide): array {
        $score = $scores[(int) $card['id']] ?? null;
        $text = '';
        if ($guide) {
            $text = $score ? get_string('mycourses_a11y_score', 'theme_epure', (object) [
                'score' => (int) $score->score,
                'blocking' => (int) $score->blocking,
            ]) : get_string('mycourses_a11y_none', 'theme_epure');
        }
        return [
            'a11yguide' => $guide,
            'a11yscore' => $score ? (int) $score->score : null,
            'hasa11yscore' => $guide && $score,
            'a11yblocking' => $score ? (int) $score->blocking : 0,
            'hasa11yblocking' => $score && (int) $score->blocking > 0,
            'a11ytext' => $text,
            'a11yurl' => $guide ? course_accessibility::url((int) $card['id'])->out(false) : '',
            'a11ysort' => $score ? (int) $score->score : -1,
        ];
    }

    /**
     * Data of the card of a course.
     *
     * @param \stdClass $course Course.
     * @param \context_course $context Its context.
     * @param \renderer_base $output Renderer.
     * @param \stdClass $user User.
     * @param bool $teaching Whether the user teaches the course.
     * @return array
     */
    public static function card(
        \stdClass $course,
        \context_course $context,
        \renderer_base $output,
        \stdClass $user,
        bool $teaching
    ): array {
        global $CFG;
        require_once($CFG->dirroot . '/course/lib.php');
        $image = course_summary_exporter::get_course_image($course) ?: $output->get_generated_image_for_id($course->id);
        $category = \core_course_category::get($course->category, IGNORE_MISSING, true);
        $name = format_string($course->fullname, true, ['context' => $context]);
        $card = [
            'id' => (int) $course->id,
            'name' => $name,
            'sortname' => \core_text::strtolower($name),
            'url' => (new \moodle_url('/course/view.php', ['id' => $course->id]))->out(false),
            'image' => $image instanceof \moodle_url ? $image->out(false) : (string) $image,
            'category' => $category ? $category->get_formatted_name() : '',
            'status' => course_classify_for_timeline($course, $user),
            'hidden' => empty($course->visible),
            'teaching' => $teaching,
            'rolename' => $teaching ? get_string('defaultcourseteacher') : get_string('defaultcoursestudent'),
        ];
        return $card + ($teaching ? self::teacher_data($course, $context) : self::learner_data($course, $user));
    }

    /**
     * The groups whose members the current user may see in a course, or in one of its activities: in separate groups,
     * without the capability to see all of them, their own groups (of the grouping of the activity); else null, for
     * all the users. An empty list means no one.
     *
     * @param \stdClass $course Course.
     * @param \cm_info|null $cm Activity, or null for the course.
     * @return int[]|null
     */
    public static function visible_groups(\stdClass $course, ?\cm_info $cm = null): ?array {
        global $USER;
        if (!isset($course->groupmode, $course->groupmodeforce)) {
            $course = get_course($course->id);
        }
        $context = $cm ? $cm->context : \context_course::instance($course->id);
        $mode = $cm ? groups_get_activity_groupmode($cm, $course) : groups_get_course_groupmode($course);
        if ((int) $mode !== SEPARATEGROUPS || has_capability('moodle/site:accessallgroups', $context)) {
            return null;
        }
        return array_map('intval', array_keys(groups_get_all_groups($course->id, $USER->id, $cm ? $cm->groupingid : 0, 'g.id')));
    }

    /**
     * The activities of a course with something to grade by the user: the submissions of the assignments, the
     * attempts of the quizzes with answers to grade by hand (essays…).
     *
     * @param \stdClass $course Course.
     * @return array[] Each with name, count and url (its grading page), in the order of the course.
     */
    public static function to_grade(\stdClass $course): array {
        global $CFG, $DB;
        $items = [];
        $modinfo = get_fast_modinfo($course);
        $quizzes = [];
        foreach ($modinfo->get_cms() as $cm) {
            if (!$cm->uservisible || !in_array($cm->modname, ['assign', 'quiz'], true)) {
                continue;
            }
            // In separate groups, only the learners of the groups of the teacher.
            $groups = self::visible_groups($course, $cm);
            if ($cm->modname === 'assign' && has_capability('mod/assign:grade', $cm->context)) {
                require_once($CFG->dirroot . '/mod/assign/locallib.php');
                try {
                    $assign = new \assign($cm->context, $cm, $course);
                    if ($groups === []) {
                        $count = 0;
                    } else if (
                        $groups !== null && !$assign->get_instance()->teamsubmission
                        && method_exists($assign, 'count_submissions_need_grading_with_groups')
                    ) {
                        // From Moodle 5.1, count_submissions_need_grading() only takes one group.
                        $count = $assign->count_submissions_need_grading_with_groups($groups);
                    } else {
                        $count = $assign->count_submissions_need_grading($groups ?? 0);
                    }
                } catch (\Throwable $e) {
                    debugging('Épure: could not count the submissions to grade: ' . $e->getMessage(), DEBUG_DEVELOPER);
                    $count = 0;
                }
                $items[$cm->id] = ['name' => $cm->get_formatted_name(), 'count' => $count,
                    'url' => (new \moodle_url('/mod/assign/view.php', ['id' => $cm->id, 'action' => 'grader']))->out(false)];
            } else if ($cm->modname === 'quiz' && has_capability('mod/quiz:grade', $cm->context)) {
                $quizzes[$cm->instance] = [$cm, $groups];
                $items[$cm->id] = ['name' => $cm->get_formatted_name(), 'count' => 0,
                    'url' => (new \moodle_url('/mod/quiz/report.php', ['id' => $cm->id, 'mode' => 'grading']))->out(false)];
            }
        }
        // The quizzes seen for all the learners at once, those in separate groups each with its groups.
        $all = array_keys(array_filter($quizzes, fn($quiz) => $quiz[1] === null));
        $batches = $all ? [[$all, null]] : [];
        foreach ($quizzes as $quizid => [$cm, $groups]) {
            if ($groups) {
                $batches[] = [[$quizid], $groups];
            }
        }
        foreach ($batches as [$quizids, $groups]) {
            // Finished attempts (not previews) whose last step of a question is « needs grading ».
            [$insql, $params] = $DB->get_in_or_equal($quizids, SQL_PARAMS_NAMED);
            $ingroups = '';
            if ($groups) {
                [$groupsql, $groupparams] = $DB->get_in_or_equal($groups, SQL_PARAMS_NAMED, 'grp');
                $ingroups = "AND quiza.userid IN (SELECT gm.userid FROM {groups_members} gm WHERE gm.groupid $groupsql)";
                $params += $groupparams;
            }
            $counts = $DB->get_records_sql_menu(
                "SELECT quiza.quiz, COUNT(DISTINCT quiza.id)
                   FROM {quiz_attempts} quiza
                   JOIN {question_attempts} qa ON qa.questionusageid = quiza.uniqueid
                   JOIN {question_attempt_steps} qas ON qas.questionattemptid = qa.id
                  WHERE quiza.quiz $insql AND quiza.state = :finished AND quiza.preview = 0 $ingroups
                    AND qas.state = :needsgrading
                    AND qas.sequencenumber = (SELECT MAX(last.sequencenumber) FROM {question_attempt_steps} last
                                               WHERE last.questionattemptid = qa.id)
               GROUP BY quiza.quiz",
                $params + ['finished' => 'finished', 'needsgrading' => 'needsgrading']
            );
            foreach ($counts as $quizid => $count) {
                $items[$quizzes[$quizid][0]->id]['count'] = (int) $count;
            }
        }
        return array_values(array_filter($items, fn($item) => $item['count'] > 0));
    }

    /**
     * Figures and links of a course the user teaches.
     *
     * @param \stdClass $course Course.
     * @param \context_course $context Its context.
     * @return array
     */
    protected static function teacher_data(\stdClass $course, \context_course $context): array {
        global $CFG, $DB;
        require_once($CFG->libdir . '/completionlib.php');
        // Learners: the users whose progress is followed in the course; in separate groups, those of the groups of
        // the teacher.
        $groups = self::visible_groups($course);
        $participants = $active = $recent = $completed = 0;
        if ($groups !== []) {
            $learners = get_enrolled_sql($context, 'moodle/course:isincompletionreports', $groups ?? 0, true);
            $participants = (int) $DB->count_records_sql("SELECT COUNT(1) FROM ($learners[0]) l", $learners[1]);
            $accessed = fn(int $since) => (int) $DB->count_records_sql(
                "SELECT COUNT(1) FROM {user_lastaccess} la JOIN ($learners[0]) l ON l.id = la.userid
                  WHERE la.courseid = :courseid AND la.timeaccess > :since",
                $learners[1] + ['courseid' => $course->id, 'since' => $since]
            );
            $active = $accessed(time() - WEEKSECS);
            // To follow up: the learners who did not open the course for two weeks, or never.
            $recent = $accessed(time() - self::FOLLOW_UP);
            if ($participants && !empty($course->enablecompletion) && \completion_info::is_enabled_for_site()) {
                $completed = (int) $DB->count_records_sql(
                    "SELECT COUNT(1) FROM {course_completions} cc JOIN ($learners[0]) l ON l.id = cc.userid
                      WHERE cc.course = :courseid AND cc.timecompleted IS NOT NULL",
                    $learners[1] + ['courseid' => $course->id]
                );
            }
        }
        $hascompletion = $participants && !empty($course->enablecompletion) && \completion_info::is_enabled_for_site();

        // What waits for a grade: the submissions of the assignments, the answers of the quizzes graded by hand.
        $items = self::to_grade($course);
        $tograde = array_sum(array_column($items, 'count'));

        $link = fn(string $label, string $path, string $icon) => [
            'label' => $label,
            'url' => (new \moodle_url($path, ['id' => $course->id]))->out(false),
            'icon' => $icon,
        ];
        $links = [
            $link(get_string('participants'), '/user/index.php', 'fa-users'),
            $link(get_string('grades'), '/grade/report/index.php', 'fa-table'),
        ];
        if (has_capability('moodle/course:update', $context)) {
            $links[] = $link(get_string('settings'), '/course/edit.php', 'fa-gear');
        }
        $deadline = self::course_deadline($course);
        return [
            'participants' => $participants,
            'active' => $active,
            'followup' => $participants - $recent,
            'hasfollowup' => $participants > $recent,
            'followupurl' => (new \moodle_url('/user/index.php', ['id' => $course->id]))->out(false),
            'hascompletion' => $hascompletion,
            'completionrate' => $hascompletion ? (int) round($completed / $participants * 100) : null,
            'deadline' => $deadline,
            'deadlinetime' => $deadline['time'] ?? PHP_INT_MAX,
            'tograde' => $tograde,
            'hastograde' => $tograde > 0,
            // One activity: its grading page; several: their list, under the figures of the course page.
            'gradeurl' => count($items) === 1 ? $items[0]['url']
                : (new \moodle_url('/course/view.php', ['id' => $course->id], 'epure-tograde'))->out(false),
            'togradeitems' => count($items) > 1 ? $items : [],
            'hastogradeitems' => count($items) > 1,
            'links' => $links,
        ];
    }

    /**
     * The courses a user teaches, as rows of the table of « My courses », for its download: name, short name,
     * category, learners, active this week, to follow up, completion, to grade, next deadline, accessibility (empty
     * where the user cannot open the guide).
     *
     * @param int $userid User.
     * @return array[]
     */
    public static function teaching_rows(int $userid): array {
        global $PAGE;
        $rows = [];
        // The renderer of the page: before the page is output, $OUTPUT is only Moodle's bootstrap renderer.
        foreach (self::export($PAGE->get_renderer('core'), $userid)['sections'] as $section) {
            if ($section['role'] !== self::TEACHING) {
                continue;
            }
            foreach ($section['courses'] as $course) {
                $rows[] = [
                    'course' => $course['name'],
                    'category' => $course['category'],
                    'learners' => $course['participants'],
                    'active' => $course['active'],
                    'followup' => $course['followup'],
                    'completion' => $course['completionrate'] === null ? '' : $course['completionrate'] . ' %',
                    'tograde' => $course['tograde'],
                    'deadline' => $course['deadline'] ? $course['deadline']['name'] . ' – ' . $course['deadline']['date'] : '',
                    'accessibility' => $course['a11ytext'],
                ];
            }
        }
        return $rows;
    }

    /**
     * The next deadline of a course, for its teachers: the closest due or closing date of its activities to come
     * (assignments, quizzes, forums…), from the events of the calendar.
     *
     * @param \stdClass $course Course.
     * @return array|null Name, date, time and address of the activity, or null.
     */
    public static function course_deadline(\stdClass $course): ?array {
        global $DB;
        $events = $DB->get_records_select(
            'event',
            "courseid = :courseid AND modulename <> '' AND instance > 0 AND visible = 1 AND timestart > :now
                AND eventtype IN ('due', 'close', 'expectcompletionon')",
            ['courseid' => $course->id, 'now' => time()],
            'timestart ASC',
            'id, modulename, instance, timestart',
            0,
            10
        );
        $modinfo = get_fast_modinfo($course);
        foreach ($events as $event) {
            $instances = $modinfo->get_instances_of($event->modulename);
            $cm = $instances[$event->instance] ?? null;
            if (!$cm || !$cm->uservisible) {
                continue;
            }
            return [
                'name' => $cm->get_formatted_name(),
                'url' => $cm->url ? $cm->url->out(false) : '',
                'time' => (int) $event->timestart,
                'date' => userdate($event->timestart, get_string('strftimedatefullshort', 'langconfig')),
            ];
        }
        return null;
    }

    /**
     * Progress, next activity and next deadline of a course the user takes.
     *
     * They are kept a few minutes in the cache learnerprogress, as reading them takes most of the time of the
     * dashboard and of « My courses »: the completion of an activity or of the course, and a submission, forget
     * them at once ({@see observer::learner_progress_changed()}); a change of the activities or of the completion
     * of the course too ({@see observer::course_changed()}).
     *
     * @param \stdClass $course Course.
     * @param \stdClass $user User.
     * @return array
     */
    protected static function learner_data(\stdClass $course, \stdClass $user): array {
        global $USER;
        $cache = \cache::make('theme_epure', 'learnerprogress');
        $key = $user->id . '_' . $course->id;
        $version = ($course->cacherev ?? 0) . '_' . ($cache->get('course_' . $course->id) ?: 0) . '_' . current_language();
        $data = $cache->get($key);
        if (!is_array($data) || ($data['version'] ?? null) !== $version) {
            $data = ['version' => $version] + self::read_learner_data($course, $user);
            $cache->set($key, $data);
        }
        ['progress' => $progress, 'completed' => $completed, 'next' => $next, 'deadline' => $deadline] = $data;
        // A deadline passed since it was read is not shown.
        if ($deadline && $deadline['time'] < time()) {
            $deadline = null;
        }
        if ($deadline) {
            $deadline['date'] = userdate($deadline['time'], get_string('strftimedatefullshort', 'langconfig'));
        }
        $urgent = null;
        if ($next) {
            $state = !empty($next['base']) ? activity_state::at($next['base'], $next['due'] ?? null) : null;
            $next['state'] = $state && activity_state::notable($state)
                ? activity_state::export($state, $next['due'] ?? null) : null;
            // Due in the next two days: the dashboard resumes the course whose deadline is the closest.
            $urgent = $state === 'soon' ? (int) $next['due'] : null;
            unset($next['base'], $next['due']);
        }

        $place = $next ? null : self::place($course, (int) $user->id);

        // Start only for a course never opened, where nothing was done yet.
        // Continue as soon as the learner visited it or did something in it, even with a progress of 0 %.
        $begun = $progress || !empty($data['started']) || self::visited((int) $user->id, (int) $course->id);
        if ($completed) {
            $action = get_string('mycourses_review', 'theme_epure');
        } else if ($begun) {
            $action = get_string('mycourses_continue', 'theme_epure');
        } else {
            $action = get_string('mycourses_start', 'theme_epure');
        }
        $detail = activity_state::detail_parts((int) ($data['completedcount'] ?? 0), $data['pending'] ?? []);
        return [
            'hasprogress' => $progress !== null,
            'progress' => (int) $progress,
            'completed' => $completed,
            'next' => $next,
            'deadline' => $deadline,
            // What is left to do (« 3 activities left · due tomorrow »), under the activity to continue.
            'summary' => activity_state::summary((int) ($data['remaining'] ?? 0), $data['due'] ?? null),
            // Detail of the progress (« 8 completed · 2 in progress · 1 overdue »), under its bar: as a text, and in
            // parts for the templates, which show the activities late in the colour of their state.
            'detail' => implode(' · ', array_column($detail, 'text')),
            'detailparts' => $detail,
            // Nothing completed, nothing in progress, late or failed: a text rather than an empty bar at 0 %, which reads as
            // late. « Not started yet » only for a course never opened; once the learner opened it or viewed activities
            // in it, « No activity completed yet », which stays true.
            'progressnone' => $progress !== null && !$progress && !$completed && !$detail
                ? get_string($begun ? 'mycourses_nonecompleted' : 'mycourses_notstarted', 'theme_epure') : '',
            'urgent' => $urgent,
            // Deadlines and activities finished, for the week of the dashboard ({@see learner_dashboard::week()}).
            'dated' => $data['dated'] ?? [],
            'finished' => $data['finished'] ?? [],
            // The state of the activity to continue when it is due soon or late, for the lists of courses.
            'urgentstate' => in_array($next['state']['state'] ?? '', ['soon', 'late'], true) ? $next['state'] : null,
            'action' => $action,
            'actionurl' => $next['url'] ?? $place['url']
                ?? (new \moodle_url('/course/view.php', ['id' => $course->id]))->out(false),
            // Without an activity to continue, the place where the learner left off in a course of Section tabs.
            'place' => $next ? null : ($place['name'] ?? null),
            // The activities added since the previous visit (« 2 new activities since your last visit »).
            'newtext' => (int) $user->id === (int) $USER->id
                ? new_activities::count_text(count(new_activities::course($course))) : null,
        ];
    }

    /**
     * Where a user left off in a course of the format Section tabs (format_sectiontabs 1.4 and later): the last section
     * they consulted, and its last subsection opened, as the format remembers it for its button « Resume where I left
     * off ». Read at each display, out of the cache of the progress: it changes at each visit.
     *
     * @param \stdClass $course Course.
     * @param int $userid User.
     * @return array|null With url and name (« Section › Subsection »); null in another format or with nothing to resume.
     */
    protected static function place(\stdClass $course, int $userid): ?array {
        if (($course->format ?? '') !== 'sectiontabs') {
            return null;
        }
        try {
            $format = course_get_format($course);
            $resume = method_exists($format, 'get_resume') ? $format->get_resume($userid) : null;
        } catch (\Throwable $e) {
            debugging('Épure: could not read where the user left off in Section tabs: ' . $e->getMessage(), DEBUG_DEVELOPER);
            return null;
        }
        if (!$resume) {
            return null;
        }
        $name = $resume['subname'] === null ? $resume['sectionname'] : $resume['sectionname'] . ' › ' . $resume['subname'];
        return ['url' => $resume['url']->out(false), 'name' => $name];
    }

    /**
     * Whether a user already opened a course.
     *
     * @param int $userid User.
     * @param int $courseid Course.
     * @return bool
     */
    protected static function visited(int $userid, int $courseid): bool {
        global $DB;
        return $DB->record_exists('user_lastaccess', ['userid' => $userid, 'courseid' => $courseid]);
    }

    /**
     * Reads the progress, the next activity and the next deadline of a course the user takes.
     *
     * @param \stdClass $course Course.
     * @param \stdClass $user User.
     * @return array With progress (null without completion), completed, next and deadline (with a time).
     */
    protected static function read_learner_data(\stdClass $course, \stdClass $user): array {
        global $CFG;
        require_once($CFG->libdir . '/completionlib.php');
        $completion = new \completion_info($course);
        $progress = null;
        $completed = false;
        if ($completion->is_enabled()) {
            $percentage = \core_completion\progress::get_course_progress_percentage($course, $user->id);
            $progress = $percentage === null ? null : (int) floor($percentage);
            $completed = $completion->is_course_complete($user->id);
        }

        // The activity to continue ({@see activity_state::next()}) and what is left to do.
        // Its state is kept without the time: late or due soon is told when it is shown.
        $next = null;
        $remaining = ['remaining' => 0, 'due' => null];
        $started = false;
        $completedcount = 0;
        $pending = [];
        $dated = [];
        $finished = [];
        if ($completion->is_enabled() && !$completed) {
            $items = activity_state::items($course, (int) $user->id);
            $remaining = activity_state::remaining($items);
            $started = (bool) array_filter($items, fn($item) => !in_array($item['base'], ['todo', 'locked', 'optional'], true));
            // The activities completed, and those still to do with their deadline, for the detail of the progress.
            $completedcount = count(array_filter($items, fn($item) => in_array($item['base'], ['done', 'passed'], true)));
            foreach ($items as $item) {
                if (in_array($item['base'], ['todo', 'progress', 'failed'], true)) {
                    $pending[] = [$item['base'], $item['due']];
                }
                // For the week of the dashboard: the deadlines of the activities left to do, and the activities
                // finished, whose deadline in the calendar shows them finished.
                if ($item['due']) {
                    $dated[] = ['cmid' => (int) $item['cm']->id, 'name' => $item['cm']->get_formatted_name(),
                        'url' => $item['cm']->url ? $item['cm']->url->out(false) : null,
                        'icon' => $item['cm']->get_icon_url()->out(false), 'base' => $item['base'], 'due' => $item['due']];
                } else if (in_array($item['base'], ['done', 'passed', 'failed'], true)) {
                    $finished[(int) $item['cm']->id] = $item['base'];
                }
            }
            if (($key = activity_state::next($items)) !== null) {
                $cm = $items[$key]['cm'];
                $next = ['name' => $cm->get_formatted_name(), 'url' => $cm->url->out(false), 'base' => $items[$key]['base'],
                    'due' => $items[$key]['due']];
            }
        }

        // The next deadline of the course (assignment due, quiz closing…).
        $deadline = null;
        require_once($CFG->dirroot . '/calendar/lib.php');
        try {
            $events = \core_calendar\local\api::get_action_events_by_course($course, time(), null, null, 1);
            if ($event = reset($events)) {
                $deadline = [
                    'name' => format_string($event->get_name()),
                    'time' => $event->get_times()->get_sort_time()->getTimestamp(),
                    'url' => $event->get_action() && $event->get_action()->get_url()
                        ? $event->get_action()->get_url()->out(false) : null,
                ];
            }
        } catch (\Throwable $e) {
            debugging('Épure: could not read the deadlines: ' . $e->getMessage(), DEBUG_DEVELOPER);
        }
        return ['progress' => $progress, 'completed' => $completed, 'next' => $next, 'deadline' => $deadline,
            'started' => $started, 'completedcount' => $completedcount, 'pending' => $pending, 'dated' => $dated,
            'finished' => $finished] + $remaining;
    }
}
