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
 * Finds the cover of a course and copies it to the course image.
 *
 * @package    local_coursecovers
 * @copyright  2026 IFRS Campus Osório
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class cover {
    /**
     * Normalises a name so that accents, case, punctuation and text in parentheses do not matter.
     *
     * @param string $name
     * @return string
     */
    public static function normalize(string $name): string {
        $name = preg_replace('/\(.*?\)/u', ' ', $name);
        $name = \core_text::strtolower(\core_text::specialtoascii($name));
        return trim(preg_replace('/[^a-z0-9]+/', ' ', $name));
    }

    /**
     * Subject name: SIGAA courses are named "2027/1 - Subject - CODE"; other courses use the whole name.
     *
     * @param string $fullname
     * @return string
     */
    public static function subject(string $fullname): string {
        $parts = explode(' - ', $fullname);
        return count($parts) >= 3 ? implode(' - ', array_slice($parts, 1, -1)) : $fullname;
    }

    /**
     * Program name: the course category, or its parent when the category is "Semestre N" (SIGAA layout).
     *
     * @param \stdClass $course
     * @return string
     */
    public static function program(\stdClass $course): string {
        $category = \core_course_category::get($course->category, IGNORE_MISSING, true);
        if ($category && $category->parent && preg_match('/^semestre \d+$/', self::normalize($category->name))) {
            $category = \core_course_category::get($category->parent, IGNORE_MISSING, true);
        }
        return $category ? $category->name : '';
    }

    /**
     * All uploaded cover images.
     *
     * @return \stored_file[]
     */
    public static function files(): array {
        $files = get_file_storage()->get_area_files(\context_system::instance()->id,
            'local_coursecovers', 'covers', 0, 'filepath, filename', false);
        return array_filter($files, fn($file) => strpos($file->get_mimetype(), 'image/') === 0);
    }

    /**
     * Finds the cover for a course.
     *
     * @param \stdClass $course needs id, fullname and category
     * @param \stored_file[]|null $files from files(), to avoid reading them again in loops
     * @return \stored_file|null
     */
    public static function find(\stdClass $course, ?array $files = null): ?\stored_file {
        $program = self::normalize(self::program($course));
        $subject = self::normalize(self::subject($course->fullname));
        if ($program === '' || $subject === '') {
            return null;
        }
        // shortcut: the first file wins when a program has two subjects with the same name in different folders.
        foreach ($files ?? self::files() as $file) {
            $folder = explode('/', trim($file->get_filepath(), '/'))[0];
            $name = pathinfo($file->get_filename(), PATHINFO_FILENAME);
            if (self::normalize($folder) === $program && self::normalize($name) === $subject) {
                return $file;
            }
        }
        return null;
    }

    /**
     * Whether the course already has a course image.
     *
     * @param int $courseid
     * @return bool
     */
    public static function has_image(int $courseid): bool {
        return !get_file_storage()->is_area_empty(\context_course::instance($courseid)->id, 'course', 'overviewfiles', 0);
    }

    /**
     * Copies the cover to the course image, only when the course has no image yet.
     *
     * @param \stdClass $course needs id, fullname and category
     * @param \stored_file|null $file cover already found, or null to look for it
     * @return bool whether a cover was applied
     */
    public static function apply(\stdClass $course, ?\stored_file $file = null): bool {
        if (self::has_image($course->id)) {
            return false;
        }
        $file = $file ?? self::find($course);
        if (!$file) {
            return false;
        }
        get_file_storage()->create_file_from_storedfile([
            'contextid' => \context_course::instance($course->id)->id,
            'component' => 'course',
            'filearea' => 'overviewfiles',
            'itemid' => 0,
            'filepath' => '/',
        ], $file);
        return true;
    }
}
