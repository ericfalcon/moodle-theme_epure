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
 * On phones, the logo next to the menu button gives way to the buttons of the header, down to nothing if it must: a
 * link narrower than 24 pixels is too small to reach (WCAG 2.5.8). It then leaves the header, until there is room
 * again (the home page stays in the menu of the navigation).
 *
 * @module     theme_epure/menu_fit
 * @copyright  2026 Eric Falcon
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/** @var {string} The menu of the links of the header. */
const MENU = '.navbar.fixed-top .primary-navigation .moremenu .more-nav';

/** @var {string} The logo of the header. */
const BRAND = '.navbar.fixed-top .navbar-brand';

/** @var {string} The class of the logo left out for want of room. */
const SQUEEZED = 'epure-brand-squeezed';

/** @var {number} The smallest width of a target, in pixels (WCAG 2.5.8). */
const TARGET = 24;

/**
 * Leaves the logo out of the header when it would be narrower than a target, and brings it back when there is room.
 */
const fitBrand = () => {
    const navbar = document.querySelector('.navbar.fixed-top');
    const brand = document.querySelector(BRAND);
    if (!navbar || !brand || typeof ResizeObserver === 'undefined') {
        return;
    }
    const fit = () => {
        brand.classList.remove(SQUEEZED);
        const width = brand.getBoundingClientRect().width;
        if (width > 0 && width < TARGET) {
            brand.classList.add(SQUEEZED);
        }
    };
    new ResizeObserver(() => requestAnimationFrame(fit)).observe(navbar);
};

/**
 * Watches the main menu and the logo of the header.
 */
export const init = () => {
    fitBrand();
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
