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
 * Tests for the cover matching.
 *
 * @package    local_coursecovers
 * @copyright  2026 IFRS Campus Osório
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_coursecovers\cover
 */
final class cover_test extends \advanced_testcase {
    public function test_normalize(): void {
        $this->assertSame('introducao a informatica', cover::normalize('Introdução À Informática'));
        $this->assertSame('lingua brasileira de sinais', cover::normalize('Língua Brasileira de Sinais (LIBRAS)'));
        $this->assertSame(cover::normalize('Arte e Cultura aplicadas ao Turismo Regional/RS'),
            cover::normalize('Arte e Cultura aplicadas ao Turismo Regional-RS'));
    }

    public function test_subject(): void {
        $this->assertSame('Introdução À Informática', cover::subject('2027/1 - Introdução À Informática - OSO-ADS101'));
        $this->assertSame('Prática de Guiamento - Regional', cover::subject('2027/1 - Prática de Guiamento - Regional - OSO-1'));
        $this->assertSame('Libras', cover::subject('Libras'));
        $this->assertSame('PRÁTICA DE GUIAMENTO REGIONAL/RS II',
            cover::subject('PRÁTICA DE GUIAMENTO REGIONAL/RS II / GUIA DE TURISMO / 2º semestre / 2026/2'));
    }

    public function test_find_and_apply(): void {
        $this->resetAfterTest();
        // Layout on IFRS Osório: Program / Year-period / Semester.
        $program = $this->getDataGenerator()->create_category(['name' => 'Tecnologia em Análise e Desenvolvimento de Sistemas']);
        $period = $this->getDataGenerator()->create_category(['name' => '2027/1', 'parent' => $program->id]);
        $semester = $this->getDataGenerator()->create_category(['name' => '1º Semestre', 'parent' => $period->id]);
        get_file_storage()->create_file_from_string([
            'contextid' => \context_system::instance()->id, 'component' => 'local_coursecovers', 'filearea' => 'covers',
            'itemid' => 0, 'filepath' => '/Tecnologia em Análise e Desenvolvimento de Sistemas/1º Semestre/',
            'filename' => 'Introdução à Informática.png',
        ], base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg=='));

        $course = $this->getDataGenerator()->create_course(
            ['category' => $semester->id,
            'fullname' => 'INTRODUÇÃO À INFORMÁTICA / TECNOLOGIA EM ANÁLISE E DESENVOLVIMENTO DE SISTEMAS / 1º semestre / 2027/1']);
        $other = $this->getDataGenerator()->create_course(['category' => $semester->id, 'fullname' => 'Sem capa']);

        // Another category tree (e.g. "Superior / Análise e Desenvolvimento de Sistemas"): the program comes from the name.
        $othertree = $this->getDataGenerator()->create_category(['name' => 'Análise e Desenvolvimento de Sistemas']);
        $moved = $this->getDataGenerator()->create_course(['category' => $othertree->id,
            'fullname' => 'INTRODUÇÃO À INFORMÁTICA / TECNOLOGIA EM ANÁLISE E DESENVOLVIMENTO DE SISTEMAS / 1º semestre / 2027/1']);
        $this->assertNotNull(cover::find($moved));

        // Prime the course image cache with "no image", as the dashboard would, before applying.
        $this->assertEmpty(\cache::make('core', 'course_image')->get($course->id));
        $this->assertNotNull(cover::find($course));
        $this->assertNull(cover::find($other));
        $this->assertTrue(cover::apply($course));
        $this->assertTrue(cover::has_image($course->id));
        $this->assertNotEmpty(\cache::make('core', 'course_image')->get($course->id), 'The cached image is refreshed.');
        $this->assertFalse(cover::apply($course), 'An existing image is never replaced.');
    }

    public function test_course_created_queues_task(): void {
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $tasks = \core\task\manager::get_adhoc_tasks(task\apply_cover::class);
        $this->assertCount(1, $tasks);
        $this->assertEquals($course->id, reset($tasks)->get_custom_data()->courseid);
    }
}
