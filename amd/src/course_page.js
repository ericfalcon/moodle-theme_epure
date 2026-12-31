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
 * Progress of each section of a course, as a bar and « 3/5 » at the end of its title and under its name in the course
 * index, with a tick once all is done; the state of each activity for the learner (late, due soon, in progress,
 * passed…), under its name and in the course index; and the activity to continue, with its section, highlighted.
 *
 * @module     theme_epure/course_page
 * @copyright  2026 Eric Falcon
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Bar of the progress of a section.
 *
 * @param {{done: number, total: number}} section Progress of the section.
 * @returns {HTMLElement}
 */
const progressBar = (section) => {
    const bar = document.createElement('span');
    bar.className = 'epure-section-bar';
    bar.setAttribute('aria-hidden', 'true');
    const fill = document.createElement('span');
    fill.style.width = `${Math.round(100 * section.done / section.total)}%`;
    bar.append(fill);
    return bar;
};

/**
 * Adds the progress to the title of a section on the course page.
 *
 * @param {{id: number, done: number, total: number, label: string}} section Progress of the section.
 */
const addBadge = (section) => {
    const title = document.querySelector(`#region-main [data-for="section"][data-id="${section.id}"] [data-for="section_title"]`)
        || document.querySelector(`[data-for="section"][data-id="${section.id}"] [data-for="section_title"]`);
    if (!title || title.querySelector('.epure-section-progress')) {
        return;
    }
    const badge = document.createElement('span');
    const complete = section.done === section.total;
    badge.className = 'epure-section-progress' + (complete ? ' epure-section-progress-complete' : '');
    badge.title = section.label;
    if (complete) {
        badge.innerHTML = '<i class="fa fa-check" aria-hidden="true"></i>';
    } else {
        badge.append(progressBar(section));
    }
    const count = document.createElement('span');
    count.setAttribute('aria-hidden', 'true');
    count.textContent = `${section.done}/${section.total}`;
    const label = document.createElement('span');
    label.className = 'sr-only visually-hidden';
    label.textContent = section.label;
    badge.append(count, label);
    title.append(badge);
};

/**
 * Adds the bar of the progress under the name of a section in the course index, whose lines Moodle renders again.
 *
 * @param {{id: number, done: number, total: number, label: string}} section Progress of the section.
 */
const addIndexBar = (section) => {
    const item = document.querySelector(`#courseindex [data-for="section"][data-id="${section.id}"] [data-for="section_item"]`);
    if (!item || item.querySelector('.epure-section-bar')) {
        return;
    }
    const bar = progressBar(section);
    bar.classList.toggle('epure-section-bar-complete', section.done === section.total);
    bar.title = section.label;
    item.append(bar);
};

/** States of an activity still to do: the first one of the course is the activity to continue. */
const PENDING = ['late', 'soon', 'failed', 'progress', 'todo'];

/**
 * The activity to continue: the one chosen for the page (see \theme_epure\activity_state::next(), the same as on the
 * dashboard), as long as it is still to do; once marked as done on the page, the next one still to do after it.
 *
 * @param {Array} states States of the activities, in the order of the page.
 * @param {Map} current Current state of each activity.
 * @param {number|null} chosen Activity chosen for the page.
 * @returns {Object|undefined}
 */
const nextState = (states, current, chosen) => {
    const pending = (state) => PENDING.includes(current.get(state.cmid)?.state);
    const index = states.findIndex((state) => state.cmid === chosen);
    if (index >= 0 && pending(states[index])) {
        return states[index];
    }
    return states.slice(index + 1).find(pending) || states.find(pending);
};

/**
 * Highlights the activity to continue and its section (and subsection), on the course page and in the course index.
 *
 * @param {Object|undefined} next State of the activity to continue.
 * @param {{activity: string, section: string}} labels Labels of the activity and of its section.
 */
const showCurrent = (next, labels) => {
    document.querySelectorAll('.epure-current-label').forEach((label) => label.remove());
    document.querySelectorAll('.epure-current, .epure-current-section').forEach((element) => {
        element.classList.remove('epure-current', 'epure-current-section');
    });
    if (!next) {
        return;
    }
    const label = (text) => {
        const element = document.createElement('span');
        element.className = 'epure-current-label';
        element.textContent = text;
        return element;
    };
    document.querySelectorAll(`[data-for="cmitem"][data-id="${next.cmid}"]`).forEach((item) => {
        item.classList.add('epure-current');
        item.querySelector('.activity-name-area, .activity-instance')?.prepend(label(labels.activity));
    });
    document.querySelector(`#courseindex [data-for="cm"][data-id="${next.cmid}"]`)?.classList.add('epure-current');
    (next.sections || []).forEach((id) => {
        document.querySelector(`#courseindex [data-for="section"][data-id="${id}"] [data-for="section_item"]`)
            ?.classList.add('epure-current-section');
        const header = document.querySelector(`#region-main [data-for="section"][data-id="${id}"] .course-section-header`)
            || document.querySelector(`#region-main [data-for="section"][data-id="${id}"] [data-for="section_title"]`);
        header?.append(label(labels.section));
    });
};

/**
 * Badge « New » beside the name of the activities added since the previous visit of the learner, with « since your
 * last visit » for screen readers.
 *
 * @param {number[]} cmids Activities.
 * @param {{new: string, newsince: string}} labels Texts of the badge.
 */
const showNew = (cmids, labels) => {
    cmids.forEach((cmid) => {
        document.querySelectorAll(`[data-for="cmitem"][data-id="${cmid}"]`).forEach((item) => {
            const name = item.querySelector('.activity-name-area, .activity-instance');
            if (!name || name.querySelector('.epure-new')) {
                return;
            }
            const badge = document.createElement('span');
            badge.className = 'epure-new';
            const hint = document.createElement('span');
            hint.className = 'sr-only visually-hidden';
            hint.textContent = ` ${labels.newsince}`;
            badge.append(document.createTextNode(labels.new), hint);
            name.append(badge);
        });
    });
};

/** Completion of an activity in the course index (data-value), and the state it gives. */
const COMPLETION_STATES = {'1': 'done', '2': 'passed', '3': 'failed'};

/**
 * Element of a state: icon and text, as the template theme_epure/activity_state.
 *
 * @param {{state: string, icon: string, text: string}} state State.
 * @returns {HTMLElement}
 */
const stateElement = (state) => {
    const element = document.createElement('span');
    element.className = `epure-state epure-state-${state.state}`;
    const icon = document.createElement('i');
    icon.className = `icon ${state.icon} fa-fw`;
    icon.setAttribute('aria-hidden', 'true');
    element.append(icon, document.createTextNode(state.text));
    return element;
};

/**
 * Shows the state of an activity on the course page: under its name when it tells more than Moodle's completion
 * button, and as the icon of its line in the course index.
 *
 * @param {number} cmid Activity.
 * @param {{state: string, icon: string, text: string, label: string, notable: boolean}} state State.
 */
const showState = (cmid, state) => {
    document.querySelectorAll(`[data-for="cmitem"][data-id="${cmid}"]`).forEach((item) => {
        item.dataset.epureState = state.state;
        item.querySelector(':scope .epure-state')?.remove();
        const name = item.querySelector('.activity-name-area, .activity-instance');
        if (state.notable && name) {
            name.append(stateElement(state));
        }
    });
    showIndexState(cmid, state);
};

/**
 * Icon of the state of an activity in the course index, whose lines Moodle renders again when they change.
 *
 * @param {number} cmid Activity.
 * @param {{state: string, icon: string, label: string}} state State.
 */
const showIndexState = (cmid, state) => {
    const item = document.querySelector(`#courseindex [data-for="cm"][data-id="${cmid}"]`);
    const place = item?.querySelector('[data-for="cm_completion"]');
    if (!place) {
        return;
    }
    item.dataset.epureState = state.state;
    const current = place.querySelector('.icon');
    if (current?.dataset.epureState === state.state) {
        return;
    }
    const icon = document.createElement('i');
    icon.className = `icon ${state.icon} fa-fw`;
    icon.dataset.epureState = state.state;
    icon.setAttribute('role', 'img');
    icon.title = state.label;
    icon.setAttribute('aria-label', state.label);
    place.replaceChildren(icon);
};

/**
 * On phones, the button « Continue » at the bottom of the screen shows only once the one of the banner is scrolled
 * away, so that the page never shows both.
 */
const followStickyContinue = () => {
    const sticky = document.querySelector('[data-region="epure-continue-sticky"]');
    const action = document.querySelector('.epure-course-banner-action');
    if (!sticky || !action || !window.IntersectionObserver) {
        return;
    }
    new IntersectionObserver(([entry]) => {
        sticky.classList.toggle('epure-hidden', entry.isIntersecting);
    }).observe(action);
};

/**
 * A text with its values: {done}, {total}, {percent}.
 *
 * @param {string} text Text.
 * @param {Object} values Values.
 * @returns {string}
 */
const fill = (text, values) => text.replace(/\{(\w+)\}/g, (match, key) => String(values[key] ?? match));

/**
 * The progress of a section shown again, after an activity of it was marked or unmarked on the page.
 *
 * @param {{id: number, done: number, total: number, label: string}} section Progress of the section.
 */
const refreshSection = (section) => {
    document.querySelectorAll(`[data-for="section"][data-id="${section.id}"] .epure-section-progress`)
        .forEach((badge) => badge.remove());
    document.querySelectorAll(`#courseindex [data-for="section"][data-id="${section.id}"] .epure-section-bar`)
        .forEach((bar) => bar.remove());
    addBadge(section);
    addIndexBar(section);
};

/**
 * The progress of the course in its banner, after an activity was marked or unmarked on the page, announced.
 *
 * @param {number} percent Progress, in percent.
 * @param {Object} labels Texts.
 */
const refreshBanner = (percent, labels) => {
    const box = document.querySelector('.epure-course-banner-progress');
    if (!box) {
        return;
    }
    // « No activity completed » gives way to the bar once an activity is marked.
    if (box.hidden && percent > 0) {
        box.hidden = false;
        box.parentElement.querySelector('.epure-progress-none')?.remove();
    }
    const value = box.querySelector('.epure-course-banner-progress-label span:last-child');
    if (value) {
        value.textContent = percent === 100 ? labels.completed : `${percent} %`;
    }
    box.querySelector('.progress')?.setAttribute('aria-valuenow', String(percent));
    const bar = box.querySelector('.progress-bar');
    if (bar) {
        bar.style.width = `${percent}%`;
    }
    let status = box.querySelector('.epure-course-progress-status');
    if (!status) {
        status = document.createElement('p');
        status.className = 'sr-only visually-hidden epure-course-progress-status';
        status.setAttribute('role', 'status');
        box.append(status);
    }
    status.textContent = fill(labels.courseprogress, {percent});
};

/**
 * Starts the progress of the sections and the states of the activities, from the data in the page (script
 * epure-course-page-data): sections, the progress of each section with completion; states, the state of each
 * activity (cmid, state, icon, label, text, notable); all, all the states without dates, for an activity whose
 * completion changes on the page; added, the activities added since the previous visit of the learner. A completion
 * marked or unmarked on the page (« Mark as done », or the course index) updates the state of the activity, the
 * activity to continue, the progress of its sections and of the banner, announced.
 */
export const init = () => {
    followStickyContinue();
    const data = document.getElementById('epure-course-page-data');
    if (!data) {
        return;
    }
    const {sections = [], states = [], all = {}, labels = {}, next = null, added = []} = JSON.parse(data.textContent);
    showNew(added, labels);
    sections.forEach(addBadge);
    sections.forEach(addIndexBar);
    const initial = new Map(states.map((state) => [state.cmid, state]));
    const current = new Map(initial);
    initial.forEach((state, cmid) => showState(cmid, state));
    showCurrent(nextState(states, current, next), labels);

    // Whether each activity followed by the progress is done; the sections that count it.
    const done = new Map();
    sections.forEach((section) => (section.cms || []).forEach((cm) => done.set(cm.id, cm.done)));
    const progress = (cmid, isdone) => {
        if (!done.has(cmid) || done.get(cmid) === isdone) {
            return;
        }
        done.set(cmid, isdone);
        sections.filter((section) => (section.cms || []).some((cm) => cm.id === cmid)).forEach((section) => {
            section.done = section.cms.filter((cm) => done.get(cm.id)).length;
            section.label = fill(labels.sectionprogress || section.label, {done: section.done, total: section.total});
            refreshSection(section);
        });
        refreshBanner(Math.round(100 * [...done.values()].filter(Boolean).length / done.size), labels);
    };
    // A completion that changed on the page: the state of the activity, the activity to continue, the progress.
    // Unmarked, an activity that was completed when the page was shown is to do; another gets back its state.
    const changed = (cmid, completed) => {
        progress(cmid, completed === 'done' || completed === 'passed');
        if (!current.has(cmid)) {
            return;
        }
        const before = initial.get(cmid);
        const reset = Object.values(COMPLETION_STATES).includes(before.state) ? all.todo : before;
        const after = completed ? all[completed] : reset;
        if (after && after.state !== current.get(cmid).state) {
            current.set(cmid, after);
            showState(cmid, after);
            showCurrent(nextState(states, current, next), labels);
        }
    };
    // « Mark as done » on the page, whatever the format of the course and with or without the course index.
    document.addEventListener('core_course:manualcompletiontoggled', (event) => {
        changed(Number(event.detail?.cmid), event.detail?.completed ? 'done' : null);
    });

    const index = document.getElementById('courseindex');
    if (!index || (!current.size && !sections.length)) {
        return;
    }
    // The index renders its lines again when they change, and tells the completion of each activity.
    new MutationObserver((mutations) => {
        mutations.forEach((mutation) => {
            if (mutation.type === 'attributes') {
                const cmid = Number(mutation.target.closest('[data-for="cm"]')?.dataset.id);
                changed(cmid, COMPLETION_STATES[mutation.target.dataset.value] || null);
                return;
            }
            const items = new Set();
            [mutation.target, ...mutation.addedNodes].forEach((node) => {
                if (node.nodeType !== Node.ELEMENT_NODE) {
                    return;
                }
                const item = node.closest('[data-for="cm"]');
                if (item) {
                    items.add(item);
                }
                node.querySelectorAll('[data-for="cm"]').forEach((child) => items.add(child));
            });
            items.forEach((item) => {
                const cmid = Number(item.dataset.id);
                if (current.has(cmid)) {
                    showIndexState(cmid, current.get(cmid));
                }
            });
        });
        // Lines rendered again lose the bars and the highlight: they are added again, once for all the changes.
        sections.forEach(addIndexBar);
        const continued = nextState(states, current, next);
        if (continued && !index.querySelector(`[data-for="cm"][data-id="${continued.cmid}"].epure-current`)) {
            showCurrent(continued, labels);
        }
    }).observe(index, {childList: true, subtree: true, attributes: true, attributeFilter: ['data-value']});
};
