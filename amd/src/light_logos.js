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
 * Light logos on light backgrounds: a logo made for a coloured header, often white on a transparent background,
 * disappears on the white of the navigation drawer of phones or of the card of the IOMAD dashboard. Such a logo gets
 * the class epure-logo-light, which puts it on the brand colour.
 *
 * @module     theme_epure/light_logos
 * @copyright  2026 Eric Falcon
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * @var {string} Logos shown on a light background: the drawer of phones, the card and the menu of the companies, the
 * white backing of the login page.
 */
const LOGOS = '.drawer-primary .drawerheader .logo, .epure-iomad-company-logo, .companymenu img, .epure-login-logo.has-backing';

/** @var {number} Size of the sample, in pixels. */
const SAMPLE_SIZE = 64;

/** @var {Map<string, Promise<boolean>>} Result by address of the image. */
const results = new Map();

/**
 * Whether the visible pixels of an image are almost all light, on a transparent background.
 *
 * A logo with a background of its own (a JPEG, a white rectangle) is never light: it reads on any background.
 *
 * @param {HTMLImageElement} img Loaded image.
 * @returns {boolean}
 */
export const isLight = (img) => {
    const width = img.naturalWidth || SAMPLE_SIZE;
    const height = img.naturalHeight || SAMPLE_SIZE;
    const ratio = Math.min(1, SAMPLE_SIZE / Math.max(width, height));
    const canvas = document.createElement('canvas');
    canvas.width = Math.max(1, Math.round(width * ratio));
    canvas.height = Math.max(1, Math.round(height * ratio));
    const context = canvas.getContext('2d', {willReadFrequently: true});
    context.drawImage(img, 0, 0, canvas.width, canvas.height);
    const data = context.getImageData(0, 0, canvas.width, canvas.height).data;
    let opaque = 0;
    let light = 0;
    let transparent = 0;
    for (let i = 0; i < data.length; i += 4) {
        if (data[i + 3] < 40) {
            transparent++;
            continue;
        }
        if (data[i + 3] < 160) {
            continue;
        }
        opaque++;
        const lightness = (Math.max(data[i], data[i + 1], data[i + 2]) + Math.min(data[i], data[i + 1], data[i + 2])) / 510;
        if (lightness > 0.85) {
            light++;
        }
    }
    const pixels = data.length / 4;
    return transparent >= pixels * 0.1 && opaque >= pixels * 0.02 && light >= opaque * 0.85;
};

/**
 * Address of the image shown: the one of the stylesheet when it replaces the image (content: url()).
 *
 * @param {HTMLImageElement} img Image.
 * @returns {string}
 */
const shownUrl = (img) => {
    const content = window.getComputedStyle(img).content || '';
    const match = content.match(/^url\(["']?(.*?)["']?\)$/);
    return match ? match[1] : img.currentSrc || img.src;
};

/**
 * Whether the image at an address is light, read once per address.
 *
 * @param {string} url Address of the image.
 * @returns {Promise<boolean>}
 */
const lightUrl = (url) => {
    if (!results.has(url)) {
        results.set(url, new Promise((resolve) => {
            const img = new Image();
            img.onload = () => {
                try {
                    resolve(isLight(img));
                } catch (error) {
                    // An image the browser cannot read (from another site) stays as it is.
                    resolve(false);
                }
            };
            img.onerror = () => resolve(false);
            img.src = url;
        }));
    }
    return results.get(url);
};

/**
 * Marks the light logos of the page.
 */
export const init = () => {
    document.querySelectorAll(LOGOS).forEach(async(img) => {
        const url = shownUrl(img);
        if (url && await lightUrl(url)) {
            img.classList.add('epure-logo-light');
        }
    });
};
