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
 * The keys of the Moodle app kept through each reset (demo/reset.sh): the state of reference has the keys of the day it
 * was saved, so a visitor logged in to the app would lose theirs at the next reset, and the app, which keeps showing the
 * courses from its cache, could reach the site no more (display preferences not saved, style sheet not downloaded).
 * Before the restore, the permanent keys (web services, the app) are saved in a file; after it, those of the accounts
 * that are still there are put back.
 *
 *     php demo/tokens.php --moodle=/var/www/moodle --save=/tmp/tokens.json
 *     php demo/tokens.php --moodle=/var/www/moodle --restore=/tmp/tokens.json
 *
 * @package    theme_epure
 * @copyright  2026 Eric Falcon
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

define('CLI_SCRIPT', true);

// The folder of Moodle is an option of the script: it is read before config.php is included.
// phpcs:ignore moodle.Files.MoodleInternal.MoodleInternalGlobalState
$options = getopt('', ['moodle:', 'save:', 'restore:']);
if (empty($options['moodle']) || (empty($options['save']) === empty($options['restore']))) {
    echo "php demo/tokens.php --moodle=/path/to/moodle --save=<file> | --restore=<file>\n";
    exit(1);
}
require(rtrim($options['moodle'], '/') . '/config.php');

global $DB;

if (!empty($options['save'])) {
    $tokens = array_values($DB->get_records('external_tokens', ['tokentype' => EXTERNAL_TOKEN_PERMANENT]));
    file_put_contents($options['save'], json_encode($tokens));
    chmod($options['save'], 0600);
    exit(0);
}

$tokens = is_readable($options['restore']) ? json_decode((string) file_get_contents($options['restore'])) : null;
$kept = 0;
foreach ((array) $tokens as $token) {
    if (
        !is_object($token) || empty($token->token)
        || $DB->record_exists('external_tokens', ['token' => $token->token])
        || !$DB->record_exists('user', ['id' => $token->userid, 'deleted' => 0])
        || !$DB->record_exists('external_services', ['id' => $token->externalserviceid])
    ) {
        continue;
    }
    unset($token->id);
    $DB->insert_record('external_tokens', $token);
    $kept++;
}
echo "- Keys of the app kept: {$kept}\n";
