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
namespace local_coursecovers;

/**
 * Event observer.
 *
 * @package    local_coursecovers
 * @copyright  2026 IFRS Campus Osório
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class observer {
    /**
     * Queues the cover for later, so restores and imports finish first and keep their own image.
     *
     * @param \core\event\course_created $event
     */
    public static function course_created(\core\event\course_created $event): void {
        try {
            $task = new task\apply_cover();
            $task->set_custom_data(['courseid' => $event->objectid]);
            \core\task\manager::queue_adhoc_task($task);
        } catch (\Throwable $e) {
            // Creating a course (SIGAA, manual, restore) must never fail because of a cover.
            debugging('local_coursecovers: ' . $e->getMessage(), DEBUG_DEVELOPER);
        }
    }
}
