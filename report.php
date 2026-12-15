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
 * Courses without a course image, the cover found for each, and a button to apply them.
 *
 * @package    local_coursecovers
 * @copyright  2026 IFRS Campus Osório
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use local_coursecovers\cover;

require(__DIR__ . '/../../config.php');
require_once($CFG->libdir . '/adminlib.php');

admin_externalpage_setup('local_coursecovers_report');

$apply = optional_param('apply', 0, PARAM_BOOL);
if ($apply) {
    require_sesskey();
}

$files = cover::files();
$table = new html_table();
$table->head = [get_string('course'), get_string('program', 'local_coursecovers'),
    get_string('subject', 'local_coursecovers'), get_string('covers', 'local_coursecovers')];
$applied = 0;
$found = 0;
// shortcut: one pass over every course; fine for a campus (thousands), paginate if it gets slow.
foreach (get_courses('all', 'c.fullname ASC', 'c.id, c.fullname, c.category') as $course) {
    if ($course->id == SITEID || cover::has_image($course->id)) {
        continue;
    }
    $file = cover::find($course, $files);
    if ($apply && $file && cover::apply($course, $file)) {
        $applied++;
        continue;
    }
    $found += $file ? 1 : 0;
    $table->data[] = [
        html_writer::link(new moodle_url('/course/view.php', ['id' => $course->id]), format_string($course->fullname)),
        s(core_course_category::get($course->category, IGNORE_MISSING, true)?->get_nested_name(false) ?? ''),
        s(cover::subject($course->fullname)),
        $file ? s($file->get_filepath() . $file->get_filename()) : get_string('nocover', 'local_coursecovers'),
    ];
}

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('report', 'local_coursecovers'));
if ($apply) {
    echo $OUTPUT->notification(get_string('applied', 'local_coursecovers', $applied), 'success');
}
echo html_writer::tag('p', get_string('report_desc', 'local_coursecovers'));
if ($found) {
    echo $OUTPUT->single_button(new moodle_url($PAGE->url, ['apply' => 1]),
        get_string('applyall', 'local_coursecovers', $found), 'post');
}
echo empty($table->data) ? $OUTPUT->notification(get_string('nothing', 'local_coursecovers'), 'info') : html_writer::table($table);
echo $OUTPUT->footer();
