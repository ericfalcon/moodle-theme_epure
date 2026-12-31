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
 * The display preferences « Aa » in the Moodle app: the app itself (the image moodlehq/moodleapp, served on https),
 * connected to the site of the tests, on a phone. For each set of preferences, saved for the learner by the web service
 * as the page « Display preferences » does: its classes and its style sheet in the app, and on each page (dashboard, my
 * courses, the course, « More », « Display preferences », the settings of the app) nothing cut at the end of a line
 * at the large sizes, no colour under the contrast of the WCAG (axe) in yellow on black, the reading guide drawn; an
 * image of each page in EPURE_APP.
 *
 * Run by the continuous integration (.github/workflows/ci.yml), after tests/browsers/setup.php:
 * node check.js <url of the app> <wwwroot>, with playwright and axe-core in NODE_PATH.
 *
 * @copyright  2026 Eric Falcon
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/* eslint-disable no-console */
const {chromium, devices} = require('playwright');
const fs = require('fs');
const path = require('path');

const [appurl, wwwroot] = process.argv.slice(2);
const out = process.env.EPURE_APP;
const axe = fs.readFileSync(require.resolve('axe-core/axe.min.js'), 'utf8');
fs.mkdirSync(out, {recursive: true});
const username = 'learner';
const password = 'Browsers-2026!';

// The preferences of each run: the names of theme_epure_a11y_*, the others back to their default.
const defaults = {text: '100', font: '', scheme: '', guide: '', spacing: '0', lines: '0', underline: '0', motion: '0',
    focusring: '0'};
const runs = [
    {name: 'default', preferences: {}},
    {name: 'text200', preferences: {text: '200', spacing: '1', lines: '1'}, wrap: true},
    {name: 'yellow', preferences: {scheme: 'yellow', underline: '1', focusring: '1'}, contrast: true},
    {name: 'yellow200', preferences: {scheme: 'yellow', text: '200'}, contrast: true, wrap: true},
    {name: 'cream', preferences: {scheme: 'cream'}},
    {name: 'ruler', preferences: {guide: 'ruler'}, guide: ['ruler']},
    {name: 'mask', preferences: {guide: 'mask', font: 'atkinson'}, guide: ['top', 'bottom']},
];
/**
 * Opens a tab of the app. Its icon, in the light DOM, covers the link of the tab in its shadow root: Playwright sees
 * another element on top and refuses to click. A click of the mouse at its place, as a finger, until it is selected.
 *
 * @param {Page} page The page of the app.
 * @param {RegExp} name The name of the tab.
 */
const tab = async(page, name) => {
    const link = page.getByRole('tab', {name});
    await link.waitFor({state: 'visible'});
    for (let attempt = 0; attempt < 5; attempt++) {
        const box = await link.boundingBox();
        await page.mouse.click(box.x + box.width / 2, box.y + box.height / 2);
        try {
            await page.waitForFunction((element) => element.getAttribute('aria-selected') === 'true',
                await link.elementHandle(), {timeout: 4000});
            return;
        } catch (error) {
            // The app was not ready to listen yet: again.
        }
    }
    throw new Error(`the tab ${name} cannot be selected`);
};
/**
 * Whether the app has a tab: the tabs at the bottom depend on the site.
 *
 * @param {Page} page The page of the app.
 * @param {RegExp} name The name of the tab.
 * @returns {Promise<boolean>}
 */
const hastab = async(page, name) => (await page.getByRole('tab', {name}).count()) > 0;

// The pages: how to reach each one from the dashboard.
const pages = [
    {name: 'dashboard', open: async(page) => tab(page, /^Home/)},
    // Not on every site (the app shows it with the block « Course overview » out of the dashboard): left aside.
    {name: 'mycourses', open: async(page) => ((await hastab(page, /^My courses/)) ? tab(page, /^My courses/) : false)},
    {name: 'course', open: async(page) => {
        // From « My courses », or the dashboard without the tab, where the block « Course overview » lists it.
        if (await hastab(page, /^My courses/)) {
            await tab(page, /^My courses/);
        }
        await page.getByText('First aid essentials').first().click();
    }},
    {name: 'more', open: async(page) => tab(page, /^More/)},
    {name: 'preferences', open: async(page) => {
        await tab(page, /^More/);
        await page.getByText('Display preferences', {exact: true}).click();
    }},
    {name: 'settings', open: async(page) => {
        await tab(page, /^More/);
        await page.getByText('App settings', {exact: true}).click();
    }},
];
const failures = [];

/**
 * Call a web service of the site with the token of the learner.
 *
 * @param {string} token The token.
 * @param {string} name The function.
 * @param {Object} args Its arguments, flat (name[0][type]...).
 * @returns {Promise<*>} The answer.
 */
const ws = async(token, name, args) => {
    const body = new URLSearchParams({wstoken: token, wsfunction: name, moodlewsrestformat: 'json', ...args});
    const response = await fetch(wwwroot + '/webservice/rest/server.php', {method: 'POST', body});
    const data = await response.json();
    if (data && data.exception) {
        throw new Error(`${name}: ${data.message}`);
    }
    return data;
};

/**
 * The page of the app on screen, and what it contains: the texts cut at the end of a line, through the shadow roots
 * of the components (the names of the switches and of the lists are in them), but not in the bar of the title, which
 * the app shortens on purpose.
 *
 * @param {import('playwright').Page} page The page.
 * @returns {Promise<string[]>} A description of each text cut.
 */
const cuttexts = (page) => page.evaluate(() => {
    const active = [...document.querySelectorAll('.ion-page:not(.ion-page-hidden) ion-content')].pop();
    const cut = [];
    const visit = (root) => {
        for (const element of root.querySelectorAll('*')) {
            if (element.shadowRoot) {
                visit(element.shadowRoot);
            }
            // The bar of the title, and the texts for the screen readers only (.sr-only, one pixel wide).
            if (element.closest('ion-header, ion-title, ion-toolbar, .sr-only')) {
                continue;
            }
            const own = [...element.childNodes].some((node) => node.nodeType === 3 && node.textContent.trim() !== '');
            if (!own || !element.getClientRects().length) {
                continue;
            }
            const style = window.getComputedStyle(element);
            const hides = style.textOverflow === 'ellipsis' || ['hidden', 'clip'].includes(style.overflowX);
            if (hides && element.scrollWidth > element.clientWidth + 1) {
                cut.push(`${element.localName}.${element.className}: « ${element.textContent.trim().slice(0, 60)} »`);
            }
        }
    };
    if (active) {
        visit(active.shadowRoot || active);
        visit(active);
    }
    return [...new Set(cut)];
});

/**
 * The texts of the page of the app on screen under the contrast of the WCAG (4.5:1, 3:1 for a large text), their
 * colour against the colours behind them, transparent ones mixed, through the shadow roots: axe leaves aside the texts
 * on the ground of a component (the chips), which it cannot measure.
 *
 * @param {import('playwright').Page} page The page.
 * @returns {Promise<string[]>} A description of each text.
 */
const lowcontrast = (page, yellow) => page.evaluate((yellow) => {
    const rgba = (value) => {
        const m = value.match(/rgba?\(([^)]+)\)/);
        if (!m) {
            return null;
        }
        const [r, g, b, a] = m[1].split(/[ ,/]+/).filter(Boolean).map(Number);
        return [r, g, b, a === undefined ? 1 : a];
    };
    const over = (top, bottom) => top.slice(0, 3).map((c, i) => c * top[3] + bottom[i] * (1 - top[3])).concat(1);
    const luminance = (c) => {
        const [r, g, b] = c.slice(0, 3).map((v) => {
            v /= 255;
            return v <= 0.03928 ? v / 12.92 : Math.pow((v + 0.055) / 1.055, 2.4);
        });
        return 0.2126 * r + 0.7152 * g + 0.0722 * b;
    };
    const parent = (element) => element.parentElement || (element.getRootNode() && element.getRootNode().host) || null;
    // The colour behind an element: its grounds and those of its ancestors, down to the first one opaque; none if an
    // image is behind it.
    const ground = (element) => {
        const layers = [];
        for (let node = element; node; node = parent(node)) {
            const style = window.getComputedStyle(node);
            if (style.backgroundImage !== 'none' && !style.backgroundImage.startsWith('linear-gradient')) {
                return null;
            }
            const colour = rgba(style.backgroundColor);
            if (colour && colour[3] > 0) {
                layers.push(colour);
                if (colour[3] === 1) {
                    break;
                }
            }
        }
        return layers.reverse().reduce((bottom, top) => over(top, bottom), [255, 255, 255, 1]);
    };
    const active = [...document.querySelectorAll('.ion-page:not(.ion-page-hidden) ion-content')].pop();
    const found = [];
    const visit = (root) => {
        for (const element of root.querySelectorAll('*')) {
            if (element.shadowRoot) {
                visit(element.shadowRoot);
            }
            const own = [...element.childNodes].find((node) => node.nodeType === 3 && node.textContent.trim() !== '');
            if (!own || element.closest('.sr-only')) {
                continue;
            }
            // The size of the text itself: some components show their content without a box of their own
            // (display: contents).
            const range = document.createRange();
            range.selectNodeContents(own);
            const rect = range.getBoundingClientRect();
            if (rect.width < 2 || rect.height < 2) {
                continue;
            }
            const style = window.getComputedStyle(element);
            if (style.visibility === 'hidden' || Number(style.opacity) === 0) {
                continue;
            }
            const back = ground(element);
            const text = rgba(style.color);
            if (!back || !text) {
                continue;
            }
            const front = over(text, back);
            const [light, dark] = [luminance(front), luminance(back)].sort((a, b) => b - a);
            const ratio = (light + 0.05) / (dark + 0.05);
            const size = parseFloat(style.fontSize);
            const large = size >= 24 || (size >= 18.66 && Number(style.fontWeight) >= 700);
            if (ratio < (large ? 3 : 4.5)) {
                found.push(`${element.localName}: « ${element.textContent.trim().slice(0, 40)} » ${ratio.toFixed(2)}:1`);
            }
        }
    };
    // In yellow on black, the texts and the icons are yellow, or black on yellow, or the blue of the links: one left
    // white or grey (the colours of the app) is said.
    const yellowish = (c) => (c[0] >= 200 && c[1] >= 200 && c[2] <= 90) || (c[0] + c[1] + c[2] <= 60)
        || (c[0] === 143 && c[1] === 217 && c[2] === 255);
    const colours = (root) => {
        for (const element of root.querySelectorAll('*')) {
            if (element.shadowRoot) {
                colours(element.shadowRoot);
            }
            const icon = element.localName === 'ion-icon';
            const own = [...element.childNodes].find((node) => node.nodeType === 3 && node.textContent.trim() !== '');
            if ((!icon && !own) || element.closest('.sr-only')) {
                continue;
            }
            const rect = element.getBoundingClientRect();
            const style = window.getComputedStyle(element);
            if ((icon && (rect.width < 2 || rect.height < 2)) || style.visibility === 'hidden' || Number(style.opacity) === 0) {
                continue;
            }
            const colour = rgba(style.color);
            if (colour && colour[3] > 0.5 && !yellowish(colour)) {
                const name = icon ? `ion-icon ${element.getAttribute('name') || element.getAttribute('src') || ''}`
                    : `${element.localName}: « ${element.textContent.trim().slice(0, 40)} »`;
                found.push(`${name} in ${style.color}, not yellow`);
            }
        }
    };
    if (active) {
        visit(active);
        if (yellow) {
            colours(active);
        }
    }
    return [...new Set(found)];
}, yellow);

(async() => {
    // The app answers the site from its own address: the browser lets it, as the app does on a phone.
    const browser = await chromium.launch({args: ['--disable-web-security']});
    const context = await browser.newContext({...devices['Galaxy S8'], ignoreHTTPSErrors: true});
    const page = await context.newPage();
    page.setDefaultTimeout(60000);

    const token = (await (await fetch(wwwroot + '/login/token.php', {method: 'POST', body: new URLSearchParams(
        {username, password, service: 'moodle_mobile_app'})})).json()).token;
    if (!token) {
        throw new Error('No token for the learner: are the web services of the app enabled?');
    }

    // The site, then the learner, in the app.
    await page.goto(appurl);
    await page.locator('input').first().fill(wwwroot);
    await page.locator('input').first().press('Enter');
    await page.locator('input[name="username"]').fill(username);
    await page.locator('input[name="password"]').fill(password);
    await page.getByRole('button', {name: /^Log in$/}).click();
    await page.getByRole('tab', {name: /^More/}).waitFor();

    // EPURE_APP_RUNS: some runs only, by their names separated by commas, to look into one.
    const only = (process.env.EPURE_APP_RUNS || '').split(',').filter(Boolean);
    for (const run of runs.filter((run) => !only.length || only.includes(run.name))) {
        const preferences = {...defaults, ...run.preferences};
        const args = {};
        Object.entries(preferences).forEach(([name, value], index) => {
            args[`preferences[${index}][type]`] = 'theme_epure_a11y_' + name;
            args[`preferences[${index}][value]`] = value;
        });
        await ws(token, 'core_user_update_user_preferences', args);
        // The app started again takes the classes of the learner (mobile/init.js).
        await page.goto(appurl);
        await page.getByRole('tab', {name: /^More/}).waitFor();
        // Its classes (a11y::html_classes()): epure-a11y-<name>-<value> for a choice, epure-a11y-<name> for a switch.
        const wanted = Object.entries(run.preferences).map(([name, value]) => (value === '1' ? `epure-a11y-${name}`
            : `epure-a11y-${name}-${value}`));
        try {
            await page.waitForFunction((classes) => classes.every((name) => !name
                || document.documentElement.classList.contains(name)), wanted, {timeout: 30000});
        } catch (error) {
            failures.push(`${run.name}: the classes ${wanted.join(' ')} not on the page of the app `
                + `(${await page.evaluate(() => document.documentElement.className)})`);
        }
        try {
            await page.locator('style[id="siteplugin-theme_epure_displaypreferences"]').waitFor({state: 'attached',
                timeout: 30000});
        } catch (error) {
            failures.push(`${run.name}: no style sheet of the theme in the app`);
        }

        for (const target of pages) {
            // Each page from the start of the app: the course hides the tabs.
            await page.goto(appurl);
            await page.getByRole('tab', {name: /^More/}).waitFor({state: 'visible'});
            try {
                if (await target.open(page) === false) {
                    continue;
                }
            } catch (error) {
                failures.push(`${run.name} ${target.name}: the page could not be opened (${error.message.split('\n')[0]})`);
                await page.screenshot({path: path.join(out, `${run.name}-${target.name}-failed.png`)});
                continue;
            }
            await page.waitForTimeout(2500);
            await page.screenshot({path: path.join(out, `${run.name}-${target.name}.png`)});
            if (run.wrap) {
                for (const text of await cuttexts(page)) {
                    failures.push(`${run.name} ${target.name}: cut ${text}`);
                }
            }
            if (run.contrast) {
                await page.addScriptTag({content: axe});
                const result = await page.evaluate(async() => {
                    const active = [...document.querySelectorAll('.ion-page:not(.ion-page-hidden)')].pop();
                    // eslint-disable-next-line no-undef
                    return axe.run(active, {runOnly: ['color-contrast']});
                });
                if (process.env.EPURE_APP_DEBUG) {
                    console.log(run.name, target.name, await page.evaluate(() => document.documentElement.className));
                }
                for (const text of await lowcontrast(page, run.preferences.scheme === 'yellow')) {
                    failures.push(`${run.name} ${target.name}: contrast ${text}`);
                }
                for (const violation of result.violations) {
                    for (const node of violation.nodes) {
                        failures.push(`${run.name} ${target.name}: contrast ${node.target.join(' > ')}: `
                            + node.any.map((check) => check.message).join(' '));
                    }
                }
            }
            if (target.name === 'preferences') {
                // The page shows the choices of the learner, though the app had it in its cache from the run before.
                const shown = {text: preferences.text, scheme: preferences.scheme, guide: preferences.guide,
                    switches: ['spacing', 'lines', 'underline', 'motion', 'focusring'].map((name) => preferences[name] === '1')};
                try {
                    await page.waitForFunction((shown) => {
                        const active = [...document.querySelectorAll('.ion-page:not(.ion-page-hidden)')].pop();
                        const selects = [...active.querySelectorAll('ion-select')];
                        const toggles = [...active.querySelectorAll('ion-toggle')].map((toggle) => toggle.checked === true);
                        return selects.length >= 4 && selects[0].value === shown.text && selects[2].value === shown.scheme
                            && selects[3].value === shown.guide && JSON.stringify(toggles) === JSON.stringify(shown.switches);
                    }, shown, {timeout: 20000});
                } catch (error) {
                    failures.push(`${run.name} preferences: the page does not show the choices ${JSON.stringify(shown)}`);
                }
            }
            if (run.guide) {
                for (const part of run.guide) {
                    if (!await page.locator('.epure-a11y-reader-' + part).count()) {
                        failures.push(`${run.name} ${target.name}: no reading guide (${part})`);
                    }
                }
            }
        }
    }
    await browser.close();

    console.log(failures.length ? failures.join('\n') : 'The display preferences in the Moodle app: no failure.');
    process.exit(failures.length ? 1 : 0);
})().catch((error) => {
    console.error(error);
    process.exit(1);
});
