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
 * The Moodle app, when it opens the site: the display preferences of « Aa » of the user, as classes of its html element,
 * which the style sheet of the theme for the app applies (theme_epure\mobile_app). Again when the app comes back to the
 * front, and after a change in the page « Display preferences » of the app (window.theme_epure_display).
 *
 * Run by the app (Site plugins, init), with this as the context of the plugin.
 *
 * @copyright  2026 Eric Falcon
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

(function(context) {
    var PREFERENCE = /^epure-(a11y-|dark$)/;
    var sites = context.CoreSitesProvider;

    /**
     * Puts the classes on the html element of the app, and its dark mode with the dark colours and yellow on black.
     *
     * @param {string} classes Classes separated by spaces.
     */
    var apply = function(classes) {
        var html = document.documentElement;
        Array.prototype.slice.call(html.classList).forEach(function(name) {
            if (PREFERENCE.test(name)) {
                html.classList.remove(name);
            }
        });
        var wanted = (classes || '').split(/\s+/).filter(Boolean);
        wanted.forEach(function(name) {
            html.classList.add(name);
        });
        guide(['ruler', 'mask'].filter(function(name) {
            return wanted.indexOf('epure-a11y-guide-' + name) !== -1;
        })[0] || '');
        if (wanted.indexOf('epure-dark') !== -1) {
            html.classList.add('dark');
        } else if (wanted.indexOf('epure-a11y-scheme-light') !== -1 || wanted.indexOf('epure-a11y-scheme-cream') !== -1) {
            html.classList.remove('dark');
        }
    };

    /**
     * Reads the classes of the user from the site, never from the cache of the app.
     *
     * @returns {Promise}
     */
    var refresh = function() {
        var site = sites && sites.getCurrentSite();
        if (!site) {
            return Promise.resolve();
        }
        return site.read('theme_epure_display_classes', {}, {getFromCache: false, saveToCache: false})
            .then(function(result) {
                apply(result.classes);
            }).catch(function() {
                // Without the site (offline), the app keeps the display it has.
            });
    };

    /**
     * On iOS, the size of the text chosen in the settings of the phone (Dynamic Type), which the app does not follow
     * (MOBILE-4586): measured on the font of the system for the body text, 17 px at the size by default, and given to the
     * style sheet of the theme as a ratio (--epure-system-text), between 0.8 and 2.
     */
    var systemText = function() {
        var html = document.documentElement;
        // Without the font of the system, the probe would take the size of the page, already enlarged.
        if (!html.classList.contains('ios') || !document.body || !window.CSS || !CSS.supports('font', '-apple-system-body')) {
            return;
        }
        var probe = document.createElement('span');
        probe.setAttribute('aria-hidden', 'true');
        probe.style.cssText = 'font:-apple-system-body;position:absolute;visibility:hidden;zoom:1;';
        probe.textContent = 'A';
        document.body.appendChild(probe);
        var size = parseFloat(window.getComputedStyle(probe).fontSize);
        document.body.removeChild(probe);
        if (size > 0) {
            var ratio = Math.min(Math.max(size / 17, 0.8), 2);
            html.style.setProperty('--epure-system-text', String(Math.round(ratio * 100) / 100));
        }
    };

    /**
     * The reading guide of « Aa » (as amd/src/reading_guide.js on the site): a ruler under the line read, or a mask that
     * darkens all but a few lines around it. On a touch screen, it rests at a third of the screen and goes to the line
     * touched (a tap, not a scroll), or to the field reached with a keyboard; every touch goes through it.
     */
    var guide = (function() {
        var mode = '';
        var parts = [];
        var line = null;
        var touched = null;
        var pending = false;

        var lineHeight = function() {
            return parseFloat(window.getComputedStyle(document.body).fontSize) * 1.5;
        };

        var place = function() {
            pending = false;
            if (line === null || !parts.length) {
                return;
            }
            if (mode === 'ruler') {
                parts[0].style.top = Math.round(line - parts[0].offsetHeight / 2) + 'px';
                return;
            }
            var open = lineHeight() * 2.5;
            parts[0].style.height = Math.max(0, Math.round(line - open)) + 'px';
            parts[1].style.height = Math.max(0, Math.round(window.innerHeight - line - open)) + 'px';
        };

        var later = function() {
            if (!pending) {
                pending = true;
                window.requestAnimationFrame(place);
            }
        };

        var down = function(e) {
            touched = {x: e.clientX, y: e.clientY};
        };

        var up = function(e) {
            if (touched && Math.abs(e.clientX - touched.x) < 10 && Math.abs(e.clientY - touched.y) < 10) {
                line = e.clientY;
                later();
            }
            touched = null;
        };

        var focus = function(e) {
            if (e.target instanceof Element && e.target.matches(':focus-visible')) {
                var rect = e.target.getBoundingClientRect();
                line = rect.top + Math.min(rect.height, lineHeight()) / 2;
                later();
            }
        };

        var resize = function() {
            if (line !== null && line > window.innerHeight) {
                line = Math.round(window.innerHeight / 3);
            }
            later();
        };

        var part = function(name) {
            var element = document.createElement('div');
            element.className = 'epure-a11y-reader epure-a11y-reader-' + name;
            element.setAttribute('aria-hidden', 'true');
            document.body.appendChild(element);
            return element;
        };

        return function(next) {
            if (next === mode || !document.body) {
                return;
            }
            parts.forEach(function(element) {
                element.remove();
            });
            parts = [];
            mode = next;
            if (!mode) {
                document.removeEventListener('pointerdown', down);
                document.removeEventListener('pointerup', up);
                document.removeEventListener('focusin', focus);
                window.removeEventListener('resize', resize);
                return;
            }
            parts = mode === 'ruler' ? [part('ruler')] : [part('top'), part('bottom')];
            document.addEventListener('pointerdown', down, {passive: true});
            document.addEventListener('pointerup', up, {passive: true});
            document.addEventListener('focusin', focus);
            window.addEventListener('resize', resize);
            if (line === null) {
                line = Math.round(window.innerHeight / 3);
            }
            place();
        };
    })();

    window.theme_epure_display = refresh;
    apply(INITIAL_CLASSES);
    systemText();
    refresh();
    document.addEventListener('resume', function() {
        systemText();
        refresh();
    });
})(this);
