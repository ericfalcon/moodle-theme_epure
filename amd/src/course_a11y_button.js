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
 * In edit mode, a button above the content of the course to the guide « Accessibility of the course ». The buttons
 * that plugins put at the same place (ABC Learning Design) join it on the same line.
 *
 * @module     theme_epure/course_a11y_button
 * @copyright  2026 Eric Falcon
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/** @var {string[]} The bars of buttons that plugins insert above the content of the course. */
const OTHERS = ['.local-abcld-button'];

/**
 * Moves the buttons of the bars of the plugins into the bar of the theme.
 *
 * @param {HTMLElement} bar The bar of the theme.
 */
const gather = (bar) => {
    document.querySelectorAll(OTHERS.join(',')).forEach((other) => {
        if (other === bar) {
            return;
        }
        [...other.children].forEach((button) => bar.appendChild(button));
        other.remove();
    });
};

/**
 * Inserts the button.
 *
 * @param {string} url Address of the guide.
 * @param {string} label Text of the button.
 */
export const init = (url, label) => {
    const content = document.querySelector('.course-content');
    if (!content || document.querySelector('.epure-course-buttons')) {
        return;
    }
    const bar = document.createElement('div');
    bar.className = 'epure-course-buttons';
    const link = document.createElement('a');
    link.className = 'btn btn-primary';
    link.href = url;
    const icon = document.createElement('i');
    icon.className = 'fa fa-universal-access me-2';
    icon.setAttribute('aria-hidden', 'true');
    link.append(icon, label);
    bar.appendChild(link);
    content.parentNode.insertBefore(bar, content);
    gather(bar);
    // The plugins may insert their bar after this one: it joins it when it comes.
    new MutationObserver(() => gather(bar)).observe(content.parentNode, {childList: true});
};
