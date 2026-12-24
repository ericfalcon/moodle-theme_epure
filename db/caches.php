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
 * Cache definitions for theme_epure.
 *
 * @package    theme_epure
 * @copyright  2026 Eric Falcon
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$definitions = [
    // Strings rewritten with the words of an IOMAD company, by company, language and component.
    'companystrings' => [
        'mode' => cache_store::MODE_APPLICATION,
        'simplekeys' => true,
        'simpledata' => false,
        'staticacceleration' => true,
        'staticaccelerationsize' => 30,
    ],
    // Progress, next activity and next deadline of the courses of a learner, by user and course, and the next
    // deadlines of a learner: the slowest part of the dashboard. A completion or a submission forgets them at once.
    'learnerprogress' => [
        'mode' => cache_store::MODE_APPLICATION,
        'simplekeys' => true,
        'simpledata' => true,
        'ttl' => 300,
        'staticacceleration' => true,
        'staticaccelerationsize' => 50,
    ],
    // What the guide « Accessibility of the course » reads of a course without a person, by course: forgotten when the
    // course changes; within the hour for what changes without an event of the course (the questions of a quiz).
    'courseaccessibility' => [
        'mode' => cache_store::MODE_APPLICATION,
        'simplekeys' => true,
        'simpledata' => true,
        'ttl' => 3600,
        'staticacceleration' => true,
        'staticaccelerationsize' => 5,
    ],
    // Whether a PDF file has a structure (tagged), by its content: a content does not change.
    'pdftagged' => [
        'mode' => cache_store::MODE_APPLICATION,
        'simplekeys' => true,
        'simpledata' => true,
    ],
    // The results of the quick search of the visitors, by language, kind of visitor and query: five minutes, so that
    // the same query asked again and again costs a read of the cache rather than a search.
    'publicsearch' => [
        'mode' => cache_store::MODE_APPLICATION,
        'simplekeys' => true,
        'simpledata' => true,
        'ttl' => 300,
    ],
    // The codes of « My summary » not found on the page of verification, by address: ten minutes to forget them.
    'verifyattempts' => [
        'mode' => cache_store::MODE_APPLICATION,
        'simplekeys' => true,
        'simpledata' => true,
        'ttl' => 600,
    ],
    // What is found in a document of an office suite or a PDF file (images without a text alternative, titles…), by
    // its content.
    'documentcheck' => [
        'mode' => cache_store::MODE_APPLICATION,
        'simplekeys' => true,
        'simpledata' => true,
    ],
    // The text of a document of an office suite, for the preview of the files, by its content.
    'documenttext' => [
        'mode' => cache_store::MODE_APPLICATION,
        'simplekeys' => true,
        'simpledata' => true,
    ],
];
