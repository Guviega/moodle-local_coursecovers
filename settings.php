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
 * Admin settings: the file area where the covers are stored.
 *
 * @package    local_coursecovers
 * @copyright  2026 IFRS Campus Osório
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    $settings = new admin_settingpage('local_coursecovers', new lang_string('pluginname', 'local_coursecovers'));
    // Files live in moodledata, system context, component local_coursecovers, filearea covers.
    $settings->add(new admin_setting_configstoredfile(
        'local_coursecovers/covers',
        new lang_string('covers', 'local_coursecovers'),
        new lang_string('covers_desc', 'local_coursecovers'),
        'covers',
        0,
        ['maxfiles' => -1, 'subdirs' => 1, 'maxbytes' => 0, 'accepted_types' => ['web_image', '.zip']]
    ));
    $ADMIN->add('localplugins', $settings);
    $ADMIN->add('localplugins', new admin_externalpage('local_coursecovers_report',
        new lang_string('report', 'local_coursecovers'), new moodle_url('/local/coursecovers/report.php')));
}
