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
 * The style sheet of the accessibility of the Moodle app (theme_epure\mobile_app::accessibility_css()): the repairs and
 * the display preferences of « Aa », the same for every user, given to the app by the site plugin of the theme
 * (db/mobile.php). The app downloads it with the site plugin, in every Moodle app plan.
 *
 * @package    theme_epure
 * @copyright  2026 Eric Falcon
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

define('NO_DEBUG_DISPLAY', true);
define('NO_MOODLE_COOKIES', true);

require(__DIR__ . '/../../../config.php');
require_once($CFG->libdir . '/filelib.php');

send_file(
    \theme_epure\mobile_app::accessibility_css(),
    'styles.css',
    DAYSECS,
    0,
    true,
    false,
    'text/css',
    false,
    ['cacheability' => 'public']
);
