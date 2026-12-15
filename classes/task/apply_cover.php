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
namespace local_coursecovers\task;

use local_coursecovers\cover;

/**
 * Applies the cover to a newly created course.
 *
 * @package    local_coursecovers
 * @copyright  2026 IFRS Campus Osório
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class apply_cover extends \core\task\adhoc_task {
    /**
     * Runs the task.
     */
    public function execute(): void {
        global $DB;
        $course = $DB->get_record('course', ['id' => $this->get_custom_data()->courseid], 'id, fullname, category');
        if (!$course) {
            return; // Deleted in the meantime.
        }
        if (cover::apply($course)) {
            mtrace("local_coursecovers: capa aplicada ao curso {$course->id} ({$course->fullname}).");
        } else if (!cover::has_image($course->id)) {
            mtrace("local_coursecovers: nenhuma capa para o curso {$course->id} ({$course->fullname}).");
        }
    }
}
