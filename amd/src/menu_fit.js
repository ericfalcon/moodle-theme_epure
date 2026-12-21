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
 * The main menu of the header kept on one line. Moodle moves the links that do not fit into « More » when the page
 * loads and when the window is resized only (core/moremenu). What the header shows after, a logo of a company that
 * loads later for example, can take their room: the last link then went to a second line, below the header, fixed
 * over the page. When the menu runs on two lines, Moodle is asked to fit it again.
 *
 * @module     theme_epure/menu_fit
 * @copyright  2026 Eric Falcon
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/** @var {string} The menu of the links of the header. */
const MENU = '.navbar.fixed-top .primary-navigation .moremenu .more-nav';

/**
 * Watches the main menu of the header.
 */
export const init = () => {
    const menu = document.querySelector(MENU);
    if (!menu || !menu.parentNode || typeof ResizeObserver === 'undefined') {
        return;
    }
    let pending = false;
    new ResizeObserver(() => {
        // The test of core/moremenu: the menu is higher than its place when its links run on two lines.
        if (pending || menu.offsetHeight <= menu.parentNode.offsetHeight + 1) {
            return;
        }
        pending = true;
        requestAnimationFrame(() => {
            pending = false;
            window.dispatchEvent(new Event('resize'));
        });
    }).observe(menu);
};
