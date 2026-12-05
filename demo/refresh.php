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
 * The dates of the demo set again from today, after each reset (demo/reset.sh): the state of reference keeps the dates
 * of the day it was saved, and a deadline « in three days » would be overdue a week later. The deadlines of the two
 * assignments, the week of the course in weeks and the last visits of the learner follow today.
 *
 *     php demo/refresh.php --moodle=/var/www/moodle
 *
 * @package    theme_epure
 * @copyright  2026 Eric Falcon
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

define('CLI_SCRIPT', true);

// The folder of Moodle is an option of the script: it is read before config.php is included.
// phpcs:ignore moodle.Files.MoodleInternal.MoodleInternalGlobalState
$options = getopt('', ['moodle:']);
if (empty($options['moodle'])) {
    echo "php demo/refresh.php --moodle=/path/to/moodle\n";
    exit(1);
}
require(rtrim($options['moodle'], '/') . '/config.php');
require_once($CFG->dirroot . '/mod/assign/lib.php');

global $DB;

$courses = $DB->get_records_list('course', 'shortname', ['DEMO-SAFETY', 'DEMO-FIRSTAID', 'DEMO-TEAM'], '', 'shortname, id');
if (count($courses) < 3) {
    exit(0);
}

// The deadlines: one in three days for the learner, one past (work to grade for the teacher).
foreach (
    [
        ['DEMO-SAFETY', 'Risk assessment of your workplace', strtotime('+3 days 17:00')],
        ['DEMO-TEAM', 'Plan a team meeting', strtotime('-2 days 17:00')],
    ] as [$shortname, $name, $due]
) {
    $assign = $DB->get_record('assign', ['course' => $courses[$shortname]->id, 'name' => $name]);
    if ($assign) {
        $DB->update_record('assign', (object) ['id' => $assign->id, 'duedate' => $due, 'gradingduedate' => 0,
            'cutoffdate' => 0, 'allowsubmissionsfromdate' => 0]);
        assign_refresh_events($courses[$shortname]->id, $assign);
    }
}

// The course in weeks starts this week.
$DB->set_field('course', 'startdate', strtotime('monday this week'), ['id' => $courses['DEMO-TEAM']->id]);

// The last visits of the learner and of the teacher.
$learner = $DB->get_field('user', 'id', ['username' => 'learner']);
$teacher = $DB->get_field('user', 'id', ['username' => 'teacher']);
foreach (
    [[$learner, 'DEMO-SAFETY', time() - HOURSECS], [$learner, 'DEMO-FIRSTAID', time() - 3 * DAYSECS],
        [$teacher, 'DEMO-SAFETY', time()]] as [$userid, $shortname, $time]
) {
    if ($userid) {
        $DB->set_field('user_lastaccess', 'timeaccess', $time, ['userid' => $userid, 'courseid' => $courses[$shortname]->id]);
    }
}

foreach ($courses as $course) {
    rebuild_course_cache($course->id, true);
}
