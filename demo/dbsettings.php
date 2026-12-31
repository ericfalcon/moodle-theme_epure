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
 * The settings of the database and of moodledata of a Moodle, as shell variables, for demo/snapshot.sh and
 * demo/reset.sh: read from its config.php without starting Moodle (ABORT_AFTER_CONFIG), so that they work while the
 * database is being restored.
 *
 *     php demo/dbsettings.php /var/www/moodle
 *
 * @package    theme_epure
 * @copyright  2026 Eric Falcon
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

define('CLI_SCRIPT', true);
define('ABORT_AFTER_CONFIG', true);
require(rtrim($argv[1] ?? '', '/') . '/config.php');

$values = [
    'dbtype' => $CFG->dbtype,
    'dbhost' => $CFG->dbhost,
    'dbport' => (string) ($CFG->dboptions['dbport'] ?? ''),
    'dbname' => $CFG->dbname,
    'dbuser' => $CFG->dbuser,
    'dbpass' => $CFG->dbpass,
    'dataroot' => $CFG->dataroot,
];
foreach ($values as $name => $value) {
    echo $name . '=' . escapeshellarg((string) $value) . "\n";
}
