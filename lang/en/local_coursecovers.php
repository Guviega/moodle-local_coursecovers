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
 * Strings (en).
 *
 * @package    local_coursecovers
 * @copyright  2026 IFRS Campus Osório
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'Course covers';
$string['privacy:metadata'] = 'The Course covers plugin does not store any personal data.';
$string['covers'] = 'Covers';
$string['covers_desc'] = 'Folders <code>Course name/any subfolder/Subject name.jpg</code>. The course folder must match the name of the course category in Moodle or of any of its parent categories (e.g. <code>Matemática - Licenciatura</code> for <code>Matemática - Licenciatura / 2026/2 / 2º Semestre</code>); the file name must match the subject name. Accents, case, punctuation and text in parentheses are ignored. You can upload a ZIP and extract it here, then delete the ZIP.';
$string['applied'] = 'Covers applied: {$a}.';
$string['applyall'] = 'Apply the {$a} covers found (only to courses without an image)';
$string['nocover'] = 'No cover found';
$string['nothing'] = 'Every course has a course image.';
$string['program'] = 'Category';
$string['report'] = 'Courses without a cover';
$string['report_desc'] = 'Courses with no course image. For those without a cover, compare the program and subject with the folder and file names of the covers.';
$string['subject'] = 'Subject (file)';
